<?php

/**
 * API Holt-Winters – Entry point.
 * Base URL: http://localhost/API_Holt-Winters/ atau http://localhost/API_Holt-Winters/index.php
 *
 * Endpoint:
 *   POST predict  – Body JSON: { "data": [float,...], "alpha": 0.3, "beta": 0.4, "gamma": 0.1, "use_fixed_params": false }
 *   GET  health   – Cek status API
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/src/HoltWinters.php';

$hw = new HoltWinters();

// Routing sederhana
$path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
$base = 'API_Holt-Winters';
$path = preg_replace('#^' . preg_quote($base, '#') . '/?#', '', $path);
if ($path === '') {
    $path = ($_SERVER['REQUEST_METHOD'] === 'GET') ? 'health' : 'predict';
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($path === 'health' || $path === '')) {
    echo json_encode([
        'success' => true,
        'message' => 'API Holt-Winters OK',
        'version' => '1.0',
        'endpoints' => [
            'POST /predict' => 'Body: { "data": [float,...], "alpha?", "beta?", "gamma?", "use_fixed_params?": false }',
            'GET /health' => 'Status API',
        ],
    ], JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $path === 'predict') {
    $input = file_get_contents('php://input');
    $body = json_decode($input, true);
    if (!is_array($body)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Body harus JSON dengan key "data" (array number)']);
        exit;
    }
    $data = $body['data'] ?? null;
    if (!is_array($data)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Field "data" wajib dan harus array angka']);
        exit;
    }
    $alpha = isset($body['alpha']) ? (float) $body['alpha'] : null;
    $beta = isset($body['beta']) ? (float) $body['beta'] : null;
    $gamma = isset($body['gamma']) ? (float) $body['gamma'] : null;
    $useFixedParams = !empty($body['use_fixed_params']);

    try {
        $result = $hw->predict($data, $alpha, $beta, $gamma, $useFixedParams);
        if (empty($result['success'])) {
            http_response_code(422);
        }
        echo json_encode($result, JSON_UNESCAPED_SLASHES);
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage(),
        ], JSON_UNESCAPED_SLASHES);
    }
    exit;
}

http_response_code(404);
echo json_encode(['success' => false, 'message' => 'Endpoint tidak ditemukan. Gunakan POST /predict atau GET /health']);
