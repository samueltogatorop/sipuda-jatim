<?php
require_once 'config/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_logout'])) {
    require_once 'config/auth.php';

    // Debug: Log current session and cookie tokens before logout
    error_log("Logout requested. Session token: " . ($_SESSION['session_token'] ?? 'NULL'));
    error_log("Logout requested. Cookie token: " . ($_COOKIE['session_token'] ?? 'NULL'));

    // Destroy user session in database and PHP session
    $result = destroyUserSession();

    // Debug: Log result of destroyUserSession
    error_log("destroyUserSession result: " . ($result ? 'SUCCESS' : 'FAILURE'));

    // Redirect to login with success message
    header('Location: login.php?message=logout_success');
    exit();
}

// If not logged in, redirect to login
if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPUDA JATIM - Logout</title>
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
                            <i class="bi bi-question-circle text-warning" style="font-size: 4rem;"></i>
                        </div>
                        
                        <h4 class="fw-bold mb-3">Konfirmasi Logout</h4>
                        <p class="text-muted mb-4">
                            Apakah Anda yakin ingin keluar dari sistem?<br>
                            <small>Anda akan diarahkan kembali ke halaman login.</small>
                        </p>

                        <div class="d-grid gap-2">
                            <form method="POST" action="" class="d-inline">
                                <button type="submit" name="confirm_logout" class="btn btn-danger w-100">
                                    <i class="bi bi-box-arrow-right me-2"></i>Ya, Keluar
                                </button>
                            </form>
                            
                            <button onclick="history.back()" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Batal
                            </button>
                        </div>

                        <div class="mt-4">
                            <small class="text-muted">
                                Login sebagai: <strong><?= htmlspecialchars(getUserName()) ?></strong><br>
                                Role: <strong><?= ucfirst(getUserRole()) ?></strong>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
