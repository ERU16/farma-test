<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/request_api.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: request_add.php');
    exit;
}

$productId = trim($_POST['product_id'] ?? '');
$title     = trim($_POST['request_title'] ?? '');
$content   = trim($_POST['content'] ?? '');

// Validasi minimal
if ($productId === '' || $title === '' || $content === '') {
    $_SESSION['form_error'] = 'Product, Title, dan Content wajib diisi.';
    $_SESSION['old_input']  = $_POST;
    header('Location: request_add.php');
    exit;
}

$result = create_request((int) $productId, $title, $content);

if ($result['success']) {
    $_SESSION['flash_success'] = $result['message'];
    header('Location: request_list.php');
    exit;
}

$_SESSION['form_error'] = $result['message'];
$_SESSION['old_input']  = $_POST;
header('Location: request_add.php');
exit;
