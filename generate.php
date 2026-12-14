<?php
require_once __DIR__ . '/config.php';
zoro_security_headers();
if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Allow: POST');
    zoro_json_response(['message' => 'Metode tidak diizinkan.'], 405);
}
if (!zoro_same_origin()) zoro_json_response(['message' => 'Permintaan lintas origin ditolak.'], 403);
$body = zoro_read_json();
$amount = filter_var($body['amount'] ?? null, FILTER_VALIDATE_INT);
if ($amount === false || $amount < 1 || $amount > 2000000000) {
    zoro_json_response(['message' => 'Nominal harus berupa bilangan bulat lebih besar dari 0.'], 400);
}
$config = zoro_load_config();
if (empty($config['licenseKey']) || empty($config['qrId']) || empty($config['packageIds'])) {
    zoro_json_response(['message' => 'Konfigurasi Casaku belum lengkap. Buka admin.php untuk mengatur API.'], 500);
}
try {
    $payload = zoro_casaku_request('/api/generate/v2/qris', 'POST', [
        'paymentMethod' => 'qris',
        'qr_id' => $config['qrId'],
        'amount' => $amount,
        'packageIds' => array_values($config['packageIds']),
        'useUniqueCode' => (bool)$config['useUniqueCode'],
        'expiredInMinutes' => (int)$config['expiredInMinutes'],
        'qrType' => 'dynamic',
        'useQris' => true,
        'prefix' => (string)$config['prefix']
    ]);
    zoro_json_response($payload);
} catch (Throwable $error) {
    zoro_api_exception($error);
}
