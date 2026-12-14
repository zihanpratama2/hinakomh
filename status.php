<?php
require_once __DIR__ . '/config.php';
zoro_security_headers();
if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Allow: POST');
    zoro_json_response(['message' => 'Metode tidak diizinkan.'], 405);
}
if (!zoro_same_origin()) zoro_json_response(['message' => 'Permintaan lintas origin ditolak.'], 403);
$body = zoro_read_json();
$transactionId = trim((string)($body['transactionId'] ?? ''));
if ($transactionId === '' || strlen($transactionId) > 150) {
    zoro_json_response(['message' => 'transactionId tidak valid.'], 400);
}
$config = zoro_load_config();
if (empty($config['licenseKey'])) {
    zoro_json_response(['message' => 'License Key belum diatur di Admin Panel.'], 500);
}
try {
    $payload = zoro_casaku_request('/api/generate/check-status', 'POST', [
        'transactionId' => $transactionId
    ]);
    zoro_json_response($payload);
} catch (Throwable $error) {
    zoro_api_exception($error);
}
