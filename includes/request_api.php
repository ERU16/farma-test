<?php
/**
 * Wrapper fungsi-fungsi API yang berkaitan dengan Product & Request.
 */

require_once __DIR__ . '/api_client.php';

/**
 * Ambil semua product (page=0 artinya tanpa pagination, semua data sekaligus).
 * Dipakai untuk dropdown filter maupun form add/update.
 *
 * @return array{list: array, error: ?string}
 */
function fetch_all_products(): array
{
    $response = api_request('GET', '/api/product/list', null, true, [
        'page'         => 0,
        'product_name' => '',
    ]);

    if ($response['status'] < 200 || $response['status'] >= 300 || !is_array($response['body']['data'] ?? null)) {
        return ['list' => [], 'error' => api_message($response, 'Gagal mengambil data product.')];
    }

    return ['list' => $response['body']['data'], 'error' => null];
}

/**
 * Ambil list request dengan filter & pagination.
 *
 * @param int         $page
 * @param string|null $startDate
 * @param string|null $endDate
 * @param string|null $productId
 *
 * @return array{data: array, page:int, limit:int, total:int, message:?string, error:?string}
 */
function fetch_request_list(int $page, ?string $startDate, ?string $endDate, ?string $productId): array
{
    $response = api_request('GET', '/api/request/list', null, true, [
        'page'         => max(1, $page),
        'start_date'   => $startDate,
        'end_date'     => $endDate,
        'product_id'   => $productId,
        'request_type' => 'feature',
    ]);

    if ($response['status'] < 200 || $response['status'] >= 300) {
        return [
            'data'    => [],
            'page'    => $page,
            'limit'   => 10,
            'total'   => 0,
            'message' => null,
            'error'   => api_message($response, 'Gagal mengambil data request.'),
        ];
    }

    $body = $response['body'] ?? [];

    return [
        'data'    => $body['data'] ?? [],
        'page'    => (int) ($body['page'] ?? $page),
        'limit'   => (int) ($body['limit'] ?? 10),
        'total'   => (int) ($body['total'] ?? 0),
        'message' => $body['message'] ?? null,
        'error'   => null,
    ];
}

/**
 * Ambil detail 1 request berdasarkan UUID.
 *
 * @return array{data: ?array, error: ?string}
 */
function fetch_request_detail(string $requestUuid): array
{
    $response = api_request('GET', '/api/request/get_by_uuid', null, true, [
        'request_uuid' => $requestUuid,
    ]);

    if ($response['status'] < 200 || $response['status'] >= 300 || !is_array($response['body']['data'] ?? null)) {
        return ['data' => null, 'error' => api_message($response, 'Gagal mengambil detail request.')];
    }

    return ['data' => $response['body']['data'], 'error' => null];
}

/**
 * Tambah request baru.
 *
 * @return array{success: bool, message: string, data: ?array}
 */
function create_request(int $productId, string $title, string $content, int $hospitalId = 1): array
{
    $response = api_request('POST', '/api/request/add', [
        'request_title' => $title,
        'product_id'    => $productId,
        'content'       => $content,
        'hospital_id'   => $hospitalId,
    ]);

    $success = $response['status'] >= 200 && $response['status'] < 300;

    return [
        'success' => $success,
        'message' => api_message($response, $success ? 'Request berhasil ditambahkan.' : 'Gagal menambahkan request.'),
        'data'    => $response['body']['data'] ?? null,
    ];
}

/**
 * Update request yang sudah ada.
 * Status selalu dikirim 'waiting' sesuai ketentuan API.
 *
 * @return array{success: bool, message: string, data: ?array}
 */
function update_request(
    int $requestId,
    string $requestUuid,
    int $productId,
    string $title,
    string $content,
    int $hospitalId = 1
): array {
    $response = api_request('PUT', '/api/request/update', [
        'request_id'    => $requestId,
        'request_uuid'  => $requestUuid,
        'request_title' => $title,
        'product_id'    => $productId,
        'content'       => $content,
        'status'        => 'waiting',
        'hospital_id'   => $hospitalId,
    ]);

    $success = $response['status'] >= 200 && $response['status'] < 300;

    return [
        'success' => $success,
        'message' => api_message($response, $success ? 'Request berhasil diperbarui.' : 'Gagal memperbarui request.'),
        'data'    => $response['body']['data'] ?? null,
    ];
}

/**
 * Buat preview singkat dari content HTML (strip tag, potong panjang).
 */
function content_preview(?string $htmlContent, int $maxLength = 80): string
{
    $plain = trim(strip_tags($htmlContent ?? ''));
    $plain = preg_replace('/\s+/', ' ', $plain) ?? '';

    if ($plain === '') {
        return '-';
    }

    if (mb_strlen($plain) > $maxLength) {
        return mb_substr($plain, 0, $maxLength) . '…';
    }

    return $plain;
}

/**
 * Format tanggal ISO ke format lokal singkat (dd/mm/yyyy).
 */
function format_request_time(?string $isoDate): string
{
    if (!$isoDate) {
        return '-';
    }

    try {
        $date = new DateTime($isoDate);
        return $date->format('d/m/Y H:i');
    } catch (Exception $e) {
        return $isoDate;
    }
}

/**
 * Badge class Bootstrap berdasarkan status.
 */
function status_badge_class(string $status): string
{
    return match (strtolower($status)) {
        'waiting'  => 'text-bg-warning',
        'accepted' => 'text-bg-success',
        'done'     => 'text-bg-primary',
        'rejected' => 'text-bg-danger',
        default    => 'text-bg-secondary',
    };
}
