<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/request_api.php';

require_login();

$requestUuid = trim($_GET['uuid'] ?? '');

if ($requestUuid === '') {
    $_SESSION['flash_error'] = 'Request UUID tidak valid.';
    header('Location: request_list.php');
    exit;
}

$detailResult = fetch_request_detail($requestUuid);
$detail       = $detailResult['data'];
$loadError    = $detailResult['error'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Request - Farmagitechs</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php include __DIR__ . '/includes/navbar.php'; ?>

<div class="container pb-5">
    <div class="d-flex align-items-center mb-3 gap-2">
        <a href="request_list.php" class="btn btn-outline-secondary btn-sm">&laquo; Kembali</a>
        <h4 class="mb-0 fw-bold">Detail Request</h4>
    </div>

    <?php if ($loadError): ?>
        <div class="alert alert-danger"><?= h($loadError) ?></div>
    <?php elseif ($detail): ?>
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small">Request Title</div>
                        <div class="fw-semibold"><?= h($detail['request_title'] ?? '-') ?></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small">Status</div>
                        <span class="badge <?= status_badge_class($detail['status'] ?? '') ?>">
                            <?= h($detail['status'] ?? '-') ?>
                        </span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small">Hospital Name</div>
                        <div><?= h($detail['hospital']['hospital_name'] ?? '-') ?></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small">Product Name</div>
                        <div><?= h($detail['product']['product_name'] ?? '-') ?></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small">Request Time</div>
                        <div><?= h(format_request_time($detail['request_time'] ?? null)) ?></div>
                    </div>
                </div>

                <hr>

                <div class="mb-2 text-muted small">Content</div>
                <div class="border rounded p-3 bg-white">
                    <?= $detail['content'] ?? '<span class="text-muted">Tidak ada content.</span>' ?>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">Data request tidak ditemukan.</div>
    <?php endif; ?>
</div>

</body>
</html>
