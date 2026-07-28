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

$productsResult = fetch_all_products();
$products       = $productsResult['list'];
$productError   = $productsResult['error'];

$formError = $_SESSION['form_error'] ?? null;
$oldInput  = $_SESSION['old_input'] ?? null;
unset($_SESSION['form_error'], $_SESSION['old_input']);

// Kalau ada old input (habis submit gagal), pakai itu. Kalau belum pernah submit, ambil dari Detail API.
if ($oldInput === null) {
    $detailResult = fetch_request_detail($requestUuid);
    $detailData   = $detailResult['data'];
    $detailError  = $detailResult['error'];

    if ($detailError || !$detailData) {
        $_SESSION['flash_error'] = $detailError ?: 'Data request tidak ditemukan.';
        header('Location: request_list.php');
        exit;
    }

    $oldInput = [
        'request_id'    => $detailData['request_id'] ?? '',
        'product_id'    => $detailData['product']['product_id'] ?? '',
        'request_title' => $detailData['request_title'] ?? '',
        'content'       => $detailData['content'] ?? '',
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Request - Farmagitechs</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php include __DIR__ . '/includes/navbar.php'; ?>

<div class="container pb-5">
    <div class="d-flex align-items-center mb-3 gap-2">
        <a href="request_list.php" class="btn btn-outline-secondary btn-sm">&laquo; Kembali</a>
        <h4 class="mb-0 fw-bold">Edit Request</h4>
    </div>

    <?php if ($formError): ?>
        <div class="alert alert-danger"><?= h($formError) ?></div>
    <?php endif; ?>

    <?php if ($productError): ?>
        <div class="alert alert-warning py-2">
            Peringatan: <?= h($productError) ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="request_update_process.php" method="POST" novalidate>
                <input type="hidden" name="request_id" value="<?= h((string) $oldInput['request_id']) ?>">
                <input type="hidden" name="request_uuid" value="<?= h($requestUuid) ?>">

                <div class="mb-3">
                    <label for="product_id" class="form-label">Product <span class="text-danger">*</span></label>
                    <select id="product_id" name="product_id" class="form-select" required>
                        <option value="" disabled>-- Pilih Product --</option>
                        <?php foreach ($products as $product): ?>
                            <option
                                value="<?= h((string) $product['product_id']) ?>"
                                <?= (string) $oldInput['product_id'] === (string) $product['product_id'] ? 'selected' : '' ?>
                            >
                                <?= h($product['product_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="request_title" class="form-label">Title <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        id="request_title"
                        name="request_title"
                        class="form-control"
                        required
                        maxlength="255"
                        value="<?= h($oldInput['request_title']) ?>"
                    >
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label">Content <span class="text-danger">*</span></label>
                    <textarea
                        id="content"
                        name="content"
                        class="form-control"
                        rows="6"
                        required
                    ><?= h($oldInput['content']) ?></textarea>
                    <div class="form-text">Boleh berisi teks biasa atau HTML.</div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="request_list.php" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
