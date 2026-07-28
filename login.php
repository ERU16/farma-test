<?php
require_once __DIR__ . '/includes/config.php';

// Kalau sudah login, langsung lempar ke list request
if (!empty($_SESSION['access_token'])) {
    header('Location: request_list.php');
    exit;
}

$errorMessage   = $_SESSION['login_error'] ?? null;
$successMessage = null; // hanya dipakai kalau ada flash message sukses sebelum redirect (jarang terjadi)
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Farmagitechs</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="col-12 col-sm-8 col-md-5 col-lg-4">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h3 class="card-title mb-4 fw-bold">Login</h3>

                    <?php if ($errorMessage): ?>
                        <div class="alert alert-danger py-2" role="alert">
                            <?= h($errorMessage) ?>
                        </div>
                    <?php endif; ?>

                    <form action="login_process.php" method="POST" novalidate>
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input
                                type="text"
                                class="form-control"
                                id="username"
                                name="username"
                                required
                                autofocus
                                autocomplete="username"
                            >
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input
                                type="password"
                                class="form-control"
                                id="password"
                                name="password"
                                required
                                autocomplete="current-password"
                            >
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
