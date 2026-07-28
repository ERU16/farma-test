<?php
/**
 * Konfigurasi global aplikasi
 */

// Base URL API Farmagitechs
define('API_BASE_URL', 'http://45.149.93.234:9006');

// Mulai session di semua halaman yang include file ini
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Cek apakah user sudah login (punya access_token di session).
 * Jika belum, redirect ke halaman login.
 */
function require_login(): void
{
    if (empty($_SESSION['access_token'])) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Ambil access token dari session.
 */
function get_access_token(): ?string
{
    return $_SESSION['access_token'] ?? null;
}

/**
 * Helper untuk escape output HTML (mencegah XSS pada teks biasa).
 */
function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
