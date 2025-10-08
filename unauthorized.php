<?php
require_once 'config/auth.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPUDA JATIM - Akses Ditolak</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container-fluid d-flex align-items-center justify-content-center min-vh-100">
        <div class="row w-100 justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow">
                    <div class="card-body text-center p-5">
                        <div class="mb-4">
                            <i class="bi bi-shield-exclamation text-danger" style="font-size: 4rem;"></i>
                        </div>
                        
                        <h4 class="fw-bold mb-3 text-danger">Akses Ditolak</h4>
                        <p class="text-muted mb-4">
                            Maaf, Anda tidak memiliki izin untuk mengakses halaman ini.<br>
                            <small>Silakan hubungi administrator jika Anda merasa ini adalah kesalahan.</small>
                        </p>

                        <div class="d-grid gap-2">
                            <?php if (isLoggedIn()): ?>
                                <button onclick="history.back()" class="btn btn-primary">
                                    <i class="bi bi-arrow-left me-2"></i>Kembali
                                </button>
                                <a href="<?= getUserRole() === 'user' ? 'index.php' : 'dashboard/' . getUserRole() . '.php' ?>" class="btn btn-secondary">
                                    <i class="bi bi-house me-2"></i>Ke Beranda
                                </a>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-primary">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
