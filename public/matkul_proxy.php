<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-API-KEY');

// Menangani CORS preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// =====================================
// VALIDASI HTTP METHOD
// =====================================

$allowedMethods = ['GET', 'POST', 'PUT', 'DELETE'];

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

if (!in_array($method, $allowedMethods, true)) {
    http_response_code(405);

    echo json_encode([
        'status'  => false,
        'message' => 'Metode HTTP tidak diizinkan'
    ]);

    exit;
}

// =====================================
// VALIDASI ENDPOINT
// =====================================

$endpoint = $_GET['path'] ?? 'matkul';

if (!preg_match('#^matkul(?:/[a-zA-Z0-9_-]+)*$#', $endpoint)) {
    http_response_code(400);

    echo json_encode([
        'status'  => false,
        'message' => 'Endpoint tidak valid'
    ]);

    exit;
}

// =====================================
// URL API KELOMPOK 3
// =====================================

$targetUrl = 'https://api-matkul-trpl.rakashahdy.workers.dev/api/' . $endpoint;

// =====================================
// MENGAMBIL BODY REQUEST
// =====================================

$body = file_get_contents('php://input');

// =====================================
// FUNGSI REQUEST API
// =====================================

function fetchMatkulApi(
    string $url,
    string $method = 'GET',
    ?string $body = null
) {
    $ch = curl_init($url);

    $headers = [
        'Accept: application/json',
        'User-Agent: TRPL-API-Explorer/1.0'
    ];

    if (
        in_array($method, ['POST', 'PUT'], true) &&
        $body !== null &&
        $body !== ''
    ) {
        $headers[] = 'Content-Type: application/json';
    }

    $options = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => $method,
        CURLOPT_HTTPHEADER     => $headers,

        // Batas waktu koneksi
        CURLOPT_CONNECTTIMEOUT => 12,

        // Batas waktu keseluruhan request
        CURLOPT_TIMEOUT        => 35,

        // Mengikuti redirect dari server tujuan
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS      => 3,

        // Verifikasi SSL tetap aktif
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,

        // Jangan mengubah hasil error HTTP menjadi error cURL
        CURLOPT_FAILONERROR    => false,
    ];

    if (
        in_array($method, ['POST', 'PUT'], true) &&
        $body !== null &&
        $body !== ''
    ) {
        $options[CURLOPT_POSTFIELDS] = $body;
    }

    curl_setopt_array($ch, $options);

    $response = curl_exec($ch);
    $curlError = curl_error($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    if ($response === false) {
        return [
            'success' => false,
            'http_code' => 502,
            'body' => json_encode([
                'status'  => false,
                'message' => 'Koneksi ke API Kelompok 3 gagal.',
                'detail'  => $curlError
            ])
        ];
    }

    return [
        'success'   => true,
        'http_code' => $httpCode,
        'body'      => $response
    ];
}

// =====================================
// KIRIM REQUEST KE API KELOMPOK 3
// =====================================

$result = fetchMatkulApi(
    $targetUrl,
    $method,
    $body
);

// =====================================
// RESPONSE
// =====================================

http_response_code($result['http_code']);

echo $result['body'];
