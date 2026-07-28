<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/api_client.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = (string) ($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    $_SESSION['login_error'] = 'Username dan password wajib diisi.';
    header('Location: login.php');
    exit;
}

$response = api_request(
    'POST',
    '/api/keycloak_auth/login',
    ['username' => $username, 'password' => $password],
    false
);

// Sukses jika status 2xx dan token ada di response
$accessToken = $response['body']['data']['token']['access_token'] ?? null;

if ($response['status'] >= 200 && $response['status'] < 300 && $accessToken) {
    // Simpan token TANPA tambahan double quote
    $_SESSION['access_token'] = $accessToken;
    $_SESSION['username']     = $username;
    $_SESSION['login_success'] = api_message($response, 'Login berhasil.');

    header('Location: request_list.php');
    exit;
}

// Gagal login — tampilkan pesan dari API
$_SESSION['login_error'] = api_message($response, 'Login gagal. Periksa kembali username dan password Anda.');
header('Location: login.php');
exit;
