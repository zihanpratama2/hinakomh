<?php
/**
 * Zoro Pay - shared PHP helpers.
 * This file contains no credentials. Secrets are stored in /storage/config.json.
 */
if (!defined('ZORO_BOOTSTRAPPED')) {
    define('ZORO_BOOTSTRAPPED', true);
}

define('ZORO_API_BASE', 'https://api.casaku.id');
define('ZORO_STORAGE_DIR', __DIR__ . DIRECTORY_SEPARATOR . 'storage');
define('ZORO_CONFIG_FILE', ZORO_STORAGE_DIR . DIRECTORY_SEPARATOR . 'config.json');

class ZoroApiException extends RuntimeException {
    public array $apiPayload;
    public int $httpStatus;
    public function __construct(string $message, int $httpStatus, array $apiPayload) {
        parent::__construct($message);
        $this->httpStatus = $httpStatus;
        $this->apiPayload = $apiPayload;
    }
}

function zoro_default_config(): array {
    return [
        'licenseKey' => '',
        'qrId' => '',
        'packageIds' => [
            'id.dana', 'com.gojek.gopay', 'com.shopeepay.id', 'ovo.id',
            'com.telkom.mwallet', 'com.isaku.app', 'com.ada.astrapay',
            'com.bca', 'com.bca.mybca.omni.android', 'id.co.bri.brimo',
            'id.bni.wondr', 'id.bmri.livin', 'com.bsm.activity2',
            'com.btpn.dc', 'id.co.cimbniaga.mobile.android',
            'com.jago.digitalBank', 'id.co.bankbkemobile.digital',
            'com.bcadigital.blu', 'com.dbank.mobile', 'com.alloapp.yump'
        ],
        'useUniqueCode' => true,
        'expiredInMinutes' => 15,
        'prefix' => 'ZORO',
        'adminUsername' => '',
        'adminPasswordHash' => ''
    ];
}

function zoro_ensure_storage(): void {
    if (!is_dir(ZORO_STORAGE_DIR)) {
        @mkdir(ZORO_STORAGE_DIR, 0755, true);
    }
    $denyFile = ZORO_STORAGE_DIR . DIRECTORY_SEPARATOR . '.htaccess';
    if (is_dir(ZORO_STORAGE_DIR) && !file_exists($denyFile)) {
        @file_put_contents($denyFile, "Require all denied\n");
    }
    $indexFile = ZORO_STORAGE_DIR . DIRECTORY_SEPARATOR . 'index.html';
    if (is_dir(ZORO_STORAGE_DIR) && !file_exists($indexFile)) {
        @file_put_contents($indexFile, '');
    }
}

function zoro_load_config(): array {
    zoro_ensure_storage();
    $defaults = zoro_default_config();
    if (!is_file(ZORO_CONFIG_FILE)) {
        return $defaults;
    }
    $raw = @file_get_contents(ZORO_CONFIG_FILE);
    $saved = is_string($raw) ? json_decode($raw, true) : null;
    return is_array($saved) ? array_merge($defaults, $saved) : $defaults;
}

function zoro_save_config(array $config): bool {
    zoro_ensure_storage();
    if (!is_dir(ZORO_STORAGE_DIR) || !is_writable(ZORO_STORAGE_DIR)) {
        return false;
    }
    $json = json_encode($config, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($json === false) return false;
    $temp = ZORO_CONFIG_FILE . '.tmp';
    $written = @file_put_contents($temp, $json, LOCK_EX);
    if ($written === false) return false;
    @chmod($temp, 0600);
    if (!@rename($temp, ZORO_CONFIG_FILE)) {
        @unlink($temp);
        return false;
    }
    @chmod(ZORO_CONFIG_FILE, 0600);
    return true;
}

function zoro_json_response(array $payload, int $status = 200): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function zoro_security_headers(): void {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
}

function zoro_read_json(): array {
    $raw = file_get_contents('php://input');
    if (!is_string($raw) || $raw === '') return [];
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function zoro_same_origin(): bool {
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    if ($origin === '') return true;
    $originHost = parse_url($origin, PHP_URL_HOST);
    $originPort = parse_url($origin, PHP_URL_PORT);
    $requestHost = strtolower((string)($_SERVER['HTTP_HOST'] ?? ''));
    if (!$originHost || !$requestHost) return false;
    $expected = strtolower($originHost . ($originPort ? ':' . $originPort : ''));
    return hash_equals($requestHost, $expected);
}

function zoro_start_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_name('zoro_admin_session');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    session_start();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

function zoro_check_csrf(): void {
    $provided = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    $expected = $_SESSION['csrf_token'] ?? '';
    if (!$provided || !$expected || !hash_equals($expected, $provided)) {
        zoro_json_response(['message' => 'Token keamanan tidak valid. Muat ulang halaman admin.'], 403);
    }
}

function zoro_require_admin(): void {
    if (empty($_SESSION['admin_logged_in']) || empty($_SESSION['admin_username'])) {
        zoro_json_response(['message' => 'Sesi admin berakhir. Silakan login kembali.'], 401);
    }
}

function zoro_normalize_package_ids($value): array {
    if (!is_array($value)) return [];
    $result = [];
    foreach ($value as $item) {
        $id = trim((string)$item);
        if ($id !== '' && preg_match('/^[a-zA-Z0-9_.]+$/', $id)) {
            $result[$id] = true;
        }
        if (count($result) >= 100) break;
    }
    return array_keys($result);
}

function zoro_casaku_request(string $endpoint, string $method = 'GET', ?array $body = null): array {
    $config = zoro_load_config();
    if (empty($config['licenseKey'])) {
        throw new RuntimeException('License Key Casaku belum diatur di Admin Panel.');
    }

    $url = ZORO_API_BASE . $endpoint;
    $headers = [
        'Accept: application/json',
        'Content-Type: application/json',
        'x-license-key: ' . $config['licenseKey']
    ];
    $encoded = null;
    if ($body !== null) {
        $encoded = json_encode($body, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($encoded === false) {
            throw new RuntimeException('Gagal menyiapkan data request ke Casaku.');
        }
    }

    $responseBody = false;
    $httpCode = 0;
    $networkError = '';

    if (function_exists('curl_init')) {
        $curl = curl_init($url);
        if ($curl === false) throw new RuntimeException('Tidak dapat memulai koneksi cURL.');
        $options = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => strtoupper($method),
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_CONNECTTIMEOUT => 12,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_FOLLOWLOCATION => false
        ];
        if ($encoded !== null) $options[CURLOPT_POSTFIELDS] = $encoded;
        curl_setopt_array($curl, $options);
        $responseBody = curl_exec($curl);
        $networkError = curl_error($curl);
        $httpCode = (int)curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
    } else {
        // Fallback for shared hosts where the cURL extension is unavailable.
        $httpOptions = [
            'method' => strtoupper($method),
            'header' => implode("\r\n", $headers),
            'timeout' => 30,
            'ignore_errors' => true
        ];
        if ($encoded !== null) $httpOptions['content'] = $encoded;
        $context = stream_context_create([
            'http' => $httpOptions,
            'ssl' => ['verify_peer' => true, 'verify_peer_name' => true]
        ]);
        $responseBody = @file_get_contents($url, false, $context);
        $responseHeaders = $http_response_header ?? [];
        foreach ($responseHeaders as $responseHeader) {
            if (preg_match('/^HTTP\/\S+\s+(\d{3})/', $responseHeader, $matches)) {
                $httpCode = (int)$matches[1];
            }
        }
        if ($responseBody === false) {
            $lastError = error_get_last();
            $networkError = (string)($lastError['message'] ?? 'file_get_contents gagal.');
        }
    }

    if ($responseBody === false) {
        throw new RuntimeException('Koneksi ke Casaku gagal: ' . ($networkError ?: 'kesalahan jaringan.'));
    }
    $decoded = json_decode((string)$responseBody, true);
    if (!is_array($decoded)) {
        throw new RuntimeException('Respons Casaku tidak valid (HTTP ' . $httpCode . ').');
    }
    if ($httpCode < 200 || $httpCode >= 300) {
        $message = $decoded['message'] ?? $decoded['error'] ?? ('Casaku API error (HTTP ' . $httpCode . ').');
        throw new ZoroApiException((string)$message, $httpCode ?: 502, $decoded);
    }
    return $decoded;
}

function zoro_api_exception(Throwable $error): never {
    $status = $error instanceof ZoroApiException ? (int)$error->httpStatus : 502;
    $status = ($status >= 400 && $status <= 599) ? $status : 502;
    $response = ['message' => $error->getMessage() ?: 'Tidak dapat menghubungi Casaku API.'];
    if ($error instanceof ZoroApiException) {
        $response['details'] = $error->apiPayload;
    }
    error_log('[Zoro Pay] Casaku API: ' . $error->getMessage());
    zoro_json_response($response, $status);
}
