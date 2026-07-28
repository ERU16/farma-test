<?php
/**
 * API Client sederhana berbasis cURL untuk komunikasi dengan
 * REST API Farmagitechs.
 */

require_once __DIR__ . '/config.php';

/**
 * Melakukan HTTP request ke API Farmagitechs.
 *
 * @param string      $method       GET, POST, PUT, dll.
 * @param string      $path         Path endpoint, contoh: '/api/request/list'
 * @param array|null  $body         Body request (akan di-encode JSON), null jika tidak ada body.
 * @param bool        $withAuth     Sertakan header Authorization Bearer atau tidak.
 * @param array       $queryParams  Query string parameters (akan di-append ke URL).
 *
 * @return array{status:int, body:array|null, raw:string, error:?string}
 */
function api_request(
    string $method,
    string $path,
    ?array $body = null,
    bool $withAuth = true,
    array $queryParams = []
): array {
    $url = rtrim(API_BASE_URL, '/') . $path;

    if (!empty($queryParams)) {
        // http_build_query otomatis skip value null; kita filter dulu
        $filtered = array_filter($queryParams, static fn($v) => $v !== null && $v !== '');
        if (!empty($filtered)) {
            $url .= '?' . http_build_query($filtered);
        }
    }

    $headers = ['Content-Type: application/json'];

    if ($withAuth) {
        $token = get_access_token();
        if ($token) {
            // Pastikan token tidak double-quoted saat dikirim di header
            $headers[] = 'Authorization: Bearer ' . $token;
        }
    }

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => strtoupper($method),
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_CONNECTTIMEOUT => 10,
    ]);

    if ($body !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    }

    $raw       = curl_exec($ch);
    $curlError = curl_error($ch);
    $status    = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($raw === false) {
        return [
            'status' => 0,
            'body'   => null,
            'raw'    => '',
            'error'  => $curlError ?: 'Tidak dapat terhubung ke server API.',
        ];
    }

    $decoded = json_decode($raw, true);

    return [
        'status' => (int) $status,
        'body'   => is_array($decoded) ? $decoded : null,
        'raw'    => $raw,
        'error'  => null,
    ];
}

/**
 * Ambil pesan (message) dari response API dengan aman.
 * Message API kadang berupa string, kadang array of string.
 */
function api_message(array $response, string $fallback = 'Terjadi kesalahan.'): string
{
    $message = $response['body']['message'] ?? null;

    if (is_array($message)) {
        return implode(' ', $message);
    }

    if (is_string($message) && $message !== '') {
        return $message;
    }

    if ($response['error']) {
        return $response['error'];
    }

    return $fallback;
}
