<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../includes/app-config.php';

echo json_encode([
    'ok' => true,
    'sistema_activo' => (bool) app_cfg('sistema_activo', true),
    'tarjeta_activa' => (bool) app_cfg('tarjeta_activa', true),
    'bancos_pse_activos' => array_values(array_map('strval', (array) app_cfg('bancos_pse_activos', []))),
    'pagos' => [
        'api_url' => app_cfg('pagos.api_url', ''),
    ],
]);
