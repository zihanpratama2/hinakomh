<?php
require_once __DIR__ . '/config.php';
zoro_security_headers();
zoro_start_session();

$action = (string)($_GET['action'] ?? '');
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$config = zoro_load_config();
$hasAdmin = !empty($config['adminUsername']) && !empty($config['adminPasswordHash']);

if ($action === 'state' && $method === 'GET') {
    zoro_json_response([
        'setupRequired' => !$hasAdmin,
        'csrfToken' => $_SESSION['csrf_token']
    ]);
}

if (!zoro_same_origin()) {
    zoro_json_response(['message' => 'Permintaan lintas origin ditolak.'], 403);
}
if (in_array($method, ['POST', 'PUT', 'DELETE'], true)) {
    zoro_check_csrf();
}
$body = zoro_read_json();

switch ($action) {
    case 'setup':
        if ($method !== 'POST') zoro_json_response(['message' => 'Metode tidak diizinkan.'], 405);
        if ($hasAdmin) zoro_json_response(['message' => 'Admin sudah dibuat. Silakan login.'], 409);
        $username = trim((string)($body['username'] ?? ''));
        $password = (string)($body['password'] ?? '');
        $licenseKey = trim((string)($body['licenseKey'] ?? ''));
        $qrId = trim((string)($body['qrId'] ?? ''));
        if (strlen($username) < 3 || strlen($username) > 32) zoro_json_response(['message' => 'Username harus 3–32 karakter.'], 400);
        if (strlen($password) < 10) zoro_json_response(['message' => 'Password admin minimal 10 karakter.'], 400);
        if ($licenseKey === '' || strlen($licenseKey) < 8 || $qrId === '') zoro_json_response(['message' => 'License Key dan QRIS ID wajib diisi dengan benar.'], 400);
        $config['licenseKey'] = $licenseKey;
        $config['qrId'] = $qrId;
        $config['adminUsername'] = $username;
        $config['adminPasswordHash'] = password_hash($password, PASSWORD_DEFAULT);
        if (!zoro_save_config($config)) zoro_json_response(['message' => 'Gagal menyimpan konfigurasi. Pastikan folder storage dapat ditulis oleh PHP.'], 500);
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        $_SESSION['login_failures'] = 0;
        zoro_json_response(['ok' => true, 'message' => 'Admin berhasil dibuat.']);

    case 'login':
        if ($method !== 'POST') zoro_json_response(['message' => 'Metode tidak diizinkan.'], 405);
        if (!$hasAdmin) zoro_json_response(['message' => 'Selesaikan setup admin terlebih dahulu.'], 409);
        $lockedUntil = (int)($_SESSION['login_locked_until'] ?? 0);
        if ($lockedUntil > time()) {
            zoro_json_response(['message' => 'Terlalu banyak percobaan login. Coba lagi dalam ' . ($lockedUntil - time()) . ' detik.'], 429);
        }
        $username = trim((string)($body['username'] ?? ''));
        $password = (string)($body['password'] ?? '');
        if (!hash_equals((string)$config['adminUsername'], $username) || !password_verify($password, (string)$config['adminPasswordHash'])) {
            $_SESSION['login_failures'] = (int)($_SESSION['login_failures'] ?? 0) + 1;
            if ($_SESSION['login_failures'] >= 8) {
                $_SESSION['login_locked_until'] = time() + 900;
                $_SESSION['login_failures'] = 0;
            }
            zoro_json_response(['message' => 'Username atau password salah.'], 401);
        }
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        $_SESSION['login_failures'] = 0;
        unset($_SESSION['login_locked_until']);
        zoro_json_response(['ok' => true, 'message' => 'Login berhasil.']);

    case 'logout':
        if ($method !== 'POST') zoro_json_response(['message' => 'Metode tidak diizinkan.'], 405);
        zoro_require_admin();
        unset($_SESSION['admin_logged_in'], $_SESSION['admin_username']);
        session_regenerate_id(true);
        zoro_json_response(['ok' => true]);

    case 'config':
        zoro_require_admin();
        if ($method === 'GET') {
            $license = (string)($config['licenseKey'] ?? '');
            $masked = $license !== '' ? str_repeat('*', max(0, strlen($license) - 4)) . substr($license, -4) : '';
            zoro_json_response([
                'username' => $config['adminUsername'],
                'licenseKeyMasked' => $masked,
                'qrId' => $config['qrId'],
                'packageIds' => $config['packageIds'],
                'useUniqueCode' => (bool)$config['useUniqueCode'],
                'expiredInMinutes' => (int)$config['expiredInMinutes'],
                'prefix' => $config['prefix']
            ]);
        }
        if ($method === 'PUT') {
            $qrId = trim((string)($body['qrId'] ?? ''));
            $licenseKey = trim((string)($body['licenseKey'] ?? ''));
            $packageIds = zoro_normalize_package_ids($body['packageIds'] ?? []);
            $expired = (int)($body['expiredInMinutes'] ?? 15);
            $expired = min(1440, max(1, $expired));
            $prefix = substr(trim((string)($body['prefix'] ?? 'ZORO')), 0, 8);
            if ($qrId === '') zoro_json_response(['message' => 'QRIS ID wajib diisi.'], 400);
            if (!$packageIds) zoro_json_response(['message' => 'Pilih minimal satu aplikasi sumber notifikasi.'], 400);
            if ($licenseKey !== '' && strlen($licenseKey) < 8) zoro_json_response(['message' => 'License Key tampaknya terlalu pendek.'], 400);
            $config['licenseKey'] = $licenseKey !== '' ? $licenseKey : $config['licenseKey'];
            $config['qrId'] = $qrId;
            $config['packageIds'] = $packageIds;
            $config['useUniqueCode'] = !empty($body['useUniqueCode']);
            $config['expiredInMinutes'] = $expired;
            $config['prefix'] = $prefix !== '' ? $prefix : 'ZORO';
            if (!zoro_save_config($config)) zoro_json_response(['message' => 'Gagal menyimpan konfigurasi. Periksa izin tulis folder storage.'], 500);
            zoro_json_response(['ok' => true, 'message' => 'Pengaturan berhasil disimpan.']);
        }
        zoro_json_response(['message' => 'Metode tidak diizinkan.'], 405);

    case 'test':
        if ($method !== 'POST') zoro_json_response(['message' => 'Metode tidak diizinkan.'], 405);
        zoro_require_admin();
        if (empty($config['licenseKey'])) zoro_json_response(['message' => 'Isi License Key terlebih dahulu.'], 400);
        try {
            $profile = zoro_casaku_request('/api/profile', 'GET');
            zoro_json_response(['ok' => true, 'message' => 'Koneksi Casaku berhasil.', 'profile' => $profile['data'] ?? $profile]);
        } catch (Throwable $error) {
            zoro_api_exception($error);
        }

    default:
        zoro_json_response(['message' => 'Endpoint tidak ditemukan.'], 404);
}
