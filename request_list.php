<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/request_api.php';

require_login();

// --- Ambil parameter filter dari query string ---
$page       = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$startDate  = trim($_GET['start_date'] ?? '');
$endDate    = trim($_GET['end_date'] ?? '');
$productId  = trim($_GET['product_id'] ?? '');

// --- Ambil data product untuk dropdown filter ---
$productsResult = fetch_all_products();
$products       = $productsResult['list'];
$productError   = $productsResult['error'];

// --- Ambil data request sesuai filter ---
$requestResult = fetch_request_list(
    $page,
    $startDate !== '' ? $startDate : null,
    $endDate !== '' ? $endDate : null,
    $productId !== '' ? $productId : null
);

$requests     = $requestResult['data'];
$totalData    = $requestResult['total'];
$limitPerPage = max(1, $requestResult['limit']);
$totalPages   = (int) max(1, ceil($totalData / $limitPerPage));
$loadError    = $requestResult['error'];

// Flash message dari halaman lain (add/update/delete)
$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError   = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

/**
 * Helper untuk membangun URL query dengan filter yang sedang aktif,
 * dipakai untuk link pagination.
 */
function build_page_url(int $targetPage, string $startDate, string $endDate, string $productId): string
{
    $params = [
        'page'       => $targetPage,
        'start_date' => $startDate,
        'end_date'   => $endDate,
        'product_id' => $productId,
    ];
    $params = array_filter($params, static fn($v) => $v !== '' && $v !== null);
    return 'request_list.php?' . http_build_query($params);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>List Request - Farmagitechs</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php include __DIR__ . '/includes/navbar.php'; ?>

<div class="container pb-5">

    <?php if ($flashSuccess): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= h($flashSuccess) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($flashError): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= h($flashError) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($productError): ?>
        <div class="alert alert-warning py-2">
            Peringatan: <?= h($productError) ?> (dropdown filter product mungkin kosong)
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h4 class="mb-0 fw-bold">List Request</h4>
                <a href="request_add.php" class="btn btn-primary">+ Tambah Request</a>
            </div>

            <!-- Filter -->
            <form method="GET" action="request_list.php" class="row g-2 align-items-end mb-4">
                <div class="col-auto">
                    <label class="form-label mb-1 small">Start Date</label>
                    <input type="date" name="start_date" class="form-control form-control-sm" value="<?= h($startDate) ?>">
                </div>
                <div class="col-auto">
                    <label class="form-label mb-1 small">End Date</label>
                    <input type="date" name="end_date" class="form-control form-control-sm" value="<?= h($endDate) ?>">
                </div>
                <div class="col-auto">
                    <label class="form-label mb-1 small">Product</label>
                    <select name="product_id" class="form-select form-select-sm">
                        <option value="">Semua Product</option>
                        <?php foreach ($products as $product): ?>
                            <option
                                value="<?= h((string) $product['product_id']) ?>"
                                <?= (string) $productId === (string) $product['product_id'] ? 'selected' : '' ?>
                            >
                                <?= h($product['product_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                    <a href="request_list.php" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </form>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Title</th>
                            <th>Hospital Name</th>
                            <th>Product</th>
                            <th style="width: 110px;">Status</th>
                            <th style="width: 150px;">Request Time</th>
                            <th style="width: 150px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($loadError): ?>
                            <tr>
                                <td colspan="7" class="text-center text-danger py-4">
                                    <?= h($loadError) ?>
                                </td>
                            </tr>
                        <?php elseif (empty($requests)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Tidak ada data request untuk filter yang dipilih.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $rowNumber = ($page - 1) * $limitPerPage + 1; ?>
                            <?php foreach ($requests as $item): ?>
                                <tr>
                                    <td><?= $rowNumber++ ?></td>
                                    <td>
                                        <?= h($item['request_title'] ?? '-') ?>
                                        <div class="text-muted small">
                                            <?= h(content_preview($item['content'] ?? null)) ?>
                                        </div>
                                    </td>
                                    <td><?= h($item['hospital']['hospital_name'] ?? '-') ?></td>
                                    <td><?= h($item['product']['product_name'] ?? '-') ?></td>
                                    <td>
                                        <span class="badge <?= status_badge_class($item['status'] ?? '') ?>">
                                            <?= h($item['status'] ?? '-') ?>
                                        </span>
                                    </td>
                                    <td><?= h(format_request_time($item['request_time'] ?? null)) ?></td>
                                    <td>
                                        <a
                                            href="request_detail.php?uuid=<?= urlencode($item['request_uuid'] ?? '') ?>"
                                            class="btn btn-info btn-sm text-white"
                                        >Lihat</a>
                                        <a
                                            href="request_update.php?uuid=<?= urlencode($item['request_uuid'] ?? '') ?>"
                                            class="btn btn-warning btn-sm"
                                        >Edit</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if (!$loadError && $totalData > 0): ?>
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <a
                        href="<?= h(build_page_url(max(1, $page - 1), $startDate, $endDate, $productId)) ?>"
                        class="btn btn-outline-secondary btn-sm <?= $page <= 1 ? 'disabled' : '' ?>"
                    >&laquo; Previous</a>

                    <span class="text-muted small">
                        Page <?= $page ?> of <?= $totalPages ?> (<?= $totalData ?> total)
                    </span>

                    <a
                        href="<?= h(build_page_url(min($totalPages, $page + 1), $startDate, $endDate, $productId)) ?>"
                        class="btn btn-outline-secondary btn-sm <?= $page >= $totalPages ? 'disabled' : '' ?>"
                    >Next &raquo;</a>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
