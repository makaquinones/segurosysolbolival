<?php
// Proxy script to forward requests to AWS API Gateway bypassing browser CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, x-api-key, X-Requested-With, __ek__");

require_once __DIR__ . '/includes/app-config.php';
require_once __DIR__ . '/includes/security.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if (!app_cfg('sistema_activo', true)) {
    http_response_code(503);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => false, 'message' => 'El sistema está temporalmente fuera de servicio. Intenta más tarde.']);
    exit();
}

sura_enforce_security(['rate_limit' => true, 'rate_limit_max' => 30, 'rate_limit_window' => 60]);

$api_type = $_GET['api_type'] ?? 'api';
$endpoint = $_GET['endpoint'] ?? '';

if ($api_type === 'step') {
    $base_url = "https://un9dm5cure.execute-api.us-east-1.amazonaws.com/prod";
} else {
    $base_url = "https://hsiq7a31r2.execute-api.us-east-1.amazonaws.com/prod";
}

$target_url = $base_url . '/' . ltrim($endpoint, '/');

// Append any query string parameters other than api_type and endpoint
$query_params = $_GET;
unset($query_params['api_type']);
unset($query_params['endpoint']);

if (!empty($query_params)) {
    $target_url .= (strpos($target_url, '?') === false ? '?' : '&') . http_build_query($query_params);
}

$ch = curl_init($target_url);

$headers = [
    'x-api-key: 8RMMqUGtMEL2agseVPfd7WcFSXUMBVr1EnLJIn4i',
    'Origin: https://recaudos.segurosbolivar.com',
    'Referer: https://recaudos.segurosbolivar.com/',
    'User-Agent: Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
    'Content-Type: application/json',
    'Accept: application/json, text/plain, */*'
];

// Forward Authorization or custom headers if present
foreach (getallheaders() as $name => $value) {
    $lower = strtolower($name);
    if (in_array($lower, ['authorization', '__ek__'])) {
        $headers[] = "$name: $value";
    }
}

curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    curl_setopt($ch, CURLOPT_POST, true);
    $input = file_get_contents('php://input');
    $decodedInput = json_decode($input, true);
    if (is_array($decodedInput) && isset($decodedInput['bank'])) {
        $bankCode = preg_replace('/[^0-9]/', '', (string) $decodedInput['bank']);
        $activeBanks = array_map('strval', (array) app_cfg('bancos_pse_activos', []));
        if ($bankCode !== '' && !in_array($bankCode, $activeBanks, true)) {
            http_response_code(403);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['ok' => false, 'message' => 'Este banco no está habilitado para PSE en este momento.']);
            curl_close($ch);
            exit();
        }
    }
    curl_setopt($ch, CURLOPT_POSTFIELDS, $input);
} elseif ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $_SERVER['REQUEST_METHOD']);
    $input = file_get_contents('php://input');
    if (!empty($input)) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, $input);
    }
}

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$content_type = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);


curl_close($ch);

// Intercept link_pago and urlGateway to keep checkout within local environment
if ($http_code >= 200 && $http_code < 300 && !empty($response)) {
    $decoded = json_decode($response, true);
    if (is_array($decoded)) {
        $modified = false;
        if (isset($decoded['link_pago'])) {
            $decoded['link_pago'] = '/emcali/SEGUROS_BOLIVAR/checkout-local.html';
            $modified = true;
        }
        if (isset($decoded['urlGateway'])) {
            $decoded['urlGateway'] = '/emcali/SEGUROS_BOLIVAR/checkout-local.html';
            $modified = true;
        }
        if ($modified) {
            $response = json_encode($decoded);
        }
    }
}

if ($content_type) {
    header("Content-Type: $content_type");
} else {
    header("Content-Type: application/json");
}

http_response_code($http_code ?: 200);
echo $response;
