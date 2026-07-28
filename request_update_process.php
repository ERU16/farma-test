<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/request_api.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: request_list.php');
    exit;
}

$requestId    = trim($_POST['request_id'] ?? '');
$requestUuid  = trim($_POST['request_uuid'] ?? '');
$productId    = trim($_POST['product_id'] ?? '');
$title        = trim($_POST['request_title'] ?? '');
$content      = trim($_POST['content'] ?? '');

$redirectBack = 'request_update.php?uuid=' . urlencode($requestUuid);

if ($requestUuid === '') {
    $_SESSION['flash_error'] = 'Request UUID tidak valid.';
    header('Location: request_list.php');
    exit;
}

// Validasi minimal
if ($productId === '' || $title === '' || $content === '') {
    $_SESSION['form_error'] = 'Product, Title, dan Content wajib diisi.';
    $_SESSION['old_input']  = [
        'request_id'    => $requestId,
        'product_id'    => $productId,
        'request_title' => $title,
        'content'       => $content,
    ];
    header('Location: ' . $redirectBack);
    exit;
}

$result = update_request(
    (int) $requestId,
    $requestUuid,
    (int) $productId,
    $title,
    $content
);

if ($result['success']) {
    $_SESSION['flash_success'] = $result['message'];
    header('Location: request_list.php');
    exit;
}

$_SESSION['form_error'] = $result['message'];
$_SESSION['old_input']  = [
    'request_id'    => $requestId,
    'product_id'    => $productId,
    'request_title' => $title,
    'content'       => $content,
];
header('Location: ' . $redirectBack);
exit;
