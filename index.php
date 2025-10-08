<?php
require_once 'config/auth.php';
requireLogin(); // Require login for all users

// If admin or superadmin tries to access user page, redirect to their dashboard
if (in_array(getUserRole(), ['admin', 'superadmin'])) {
    redirectBasedOnRole();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPUDA JATIM - Beranda</title>
    
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="styles.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="bg-white shadow-sm border-bottom">
        <div class="container py-3">
            <div class="row align-items-center">
                <!-- Fixed navbar layout to keep toggle button on the right side -->
                <div class="col-6 col-md-5">
                    <div class="d-flex align-items-center">
                        <!-- <div class="logo-container me-3">
                            <div class="logo-placeholder bg-primary text-white d-flex align-items-center justify-content-center">
                                <i class="bi bi-building fs-4"></i>
                            </div>
                        </div> -->
                        <div>
                            <h4 class="mb-0 fw-bold text-primary">SIPUDA JATIM</h4>
                            <p class="mb-0 text-primary small d-none d-lg-block">Sistem Informasi Proses Usulan Penghapusan Aset Daerah Jawa Timur</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-6">
                    <nav class="navbar navbar-expand-xl p-0 justify-content-end">
                        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse" id="mainNav">
                            <ul class="navbar-nav ms-auto">
                                <li class="nav-item flex-grow-1">
                                    <!-- Fixed link to use index.php instead of index.html for consistency -->
                                    <a class="nav-link fw-semibold text-primary" href="index.php">Beranda</a>
                                </li>
                                <li class="nav-item flex-grow-1">
                                    <a class="nav-link" href="penghapusan.php">Pra Usulan</a>
                                </li>
                                <li class="nav-item flex-grow-1">
                                    <a class="nav-link" href="proses.php">Proses</a>
                                </li>
                                <li class="nav-item flex-grow-1">
                                    <!-- Updated Daftar Usulan link to point to status-usulan.php -->
                                    <a class="nav-link" href="status-usulan.php">Daftar Usulan</a>
                                </li>
                                <!-- Added user info and logout with confirmation -->
                                <li class="nav-item dropdown w-25 flex-shrink-0">
                                    <a class="nav-link dropdown-toggle text-success" href="#" role="button" data-bs-toggle="dropdown">
<i class="bi bi-person-circle me-1"></i><?= htmlspecialchars(strlen(getUserName()) > 20 ? substr(getUserName(), 0, 20) . '...' : getUserName()) ?>
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><span class="dropdown-item-text small">
                                            <strong>Role:</strong> <?= ucfirst(getUserRole()) ?><br>
<strong>SKPD:</strong> <?= htmlspecialchars($_SESSION['user_skpd']) ?>
                                        </span></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item text-danger" href="logout.php">
                                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                        </a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-bg py-5">
        <div class="hero-overlay"></div>
        <div class="container position-relative">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center text-white">
                    <div class="hero-content">
                        <!-- Personalized welcome message -->
                        <h1 class="display-4 fw-bold mb-4">Selamat Datang, <?= htmlspecialchars(getUserName()) ?>!</h1>
                        <p class="lead mb-4 fs-5">Platform resmi untuk mengelola proses usulan penghapusan aset daerah secara transparan dan efisien di Provinsi Jawa Timur</p>
                        <div class="hero-badge">
                            <i class="bi bi-shield-check me-2"></i>
                            <span>Sistem Terintegrasi BPKAD Provinsi Jawa Timur</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Services -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3">Layanan Utama</h2>
                <p class="text-muted">Akses fitur utama sistem SIPUDA JATIM</p>
            </div>
            
            <!-- Reorganized services section with 3 cards and improved layout -->
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="service-card p-4 text-center h-100">
                        <div class="service-icon mb-4">
                            <i class="bi bi-file-earmark-plus"></i>
                        </div>
                        <div class="service-content">
                            <h4 class="fw-bold mb-3">Pra Usulan</h4>
                            <p class="text-muted mb-4">Ajukan usulan penghapusan aset secara online dan terintegrasi dengan sistem</p>
                            <a href="penghapusan.php" class="btn btn-primary btn-lg w-100">
                                <i class="bi bi-plus-circle me-2"></i>Mulai Usulan
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="service-card p-4 text-center h-100">
                        <div class="service-icon bg-success mb-4">
                            <i class="bi bi-list-check"></i>
                        </div>
                        <div class="service-content">
                            <h4 class="fw-bold mb-3">Proses</h4>
                            <p class="text-muted mb-4">Pantau status dan perkembangan usulan penghapusan aset secara real-time</p>
                            <a href="proses.php" class="btn btn-success btn-lg w-100">
                                <i class="bi bi-eye me-2"></i>Cek Status
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mx-auto">
                    <div class="service-card p-4 text-center h-100">
                        <div class="service-icon mb-4" style="background: var(--warning-color);">
                            <i class="bi bi-journal-text"></i>
                        </div>
                        <div class="service-content">
                            <h4 class="fw-bold mb-3">Daftar Usulan</h4>
                            <p class="text-muted mb-4">Lihat daftar lengkap usulan penghapusan aset yang telah diajukan</p>
                            <a href="status-usulan.php" class="btn btn-warning btn-lg w-100">
                                <i class="bi bi-list-ul me-2"></i>Lihat Daftar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Flow -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3">Alur Penghapusan Aset</h2>
                <p class="text-muted">Proses yang mudah dan transparan</p>
            </div>
            
            <div class="row">
                <div class="col-md-4 text-center mb-4">
                    <div class="process-item">
                        <div class="process-number">1</div>
                        <h5 class="fw-bold mt-3 mb-2">Pengajuan Pra Usulan</h5>
                        <p class="text-muted">Ajukan usulan melalui salah satu dari tiga pilihan daftar barang</p>
                    </div>
                </div>
                
                <div class="col-md-4 text-center mb-4">
                    <div class="process-item">
                        <div class="process-number">2</div>
                        <h5 class="fw-bold mt-3 mb-2">Proses Verifikasi dan Persetujuan</h5>
                        <p class="text-muted">Proses verifikasi dilakukan oleh pihak terkait</p>
                    </div>
                </div>
                
                <div class="col-md-4 text-center mb-4">
                    <div class="process-item">
                        <div class="process-number">3</div>
                        <h5 class="fw-bold mt-3 mb-2">Pasca Proses</h5>
                        <p class="text-muted">Tindak lanjut akhir sesuai hasil verifikasi dan persetujuan</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Important Information -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="text-center mb-4">
                <h3 class="fw-bold">
                    <i class="bi bi-info-circle me-2"></i>
                    Informasi Penting
                </h3>
            </div>
            
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="bi bi-clock"></i>
                        </div>
                        <div class="info-content">
                            <h6 class="fw-bold">Jam Operasional</h6>
                            <p class="mb-0">Proses verifikasi pengajuan dilakukan setiap hari kerja Senin-Sabtu pukul 08.00–16.00 WIB</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                        <div class="info-content">
                            <h6 class="fw-bold">Dokumen Wajib</h6>
                            <p class="mb-0">Lampirkan Berita Acara Pemeriksaan dan Foto Barang untuk setiap pengajuan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <div class="footer-logo me-3">
                            <i class="bi bi-building text-white"></i>
                        </div>
                        <div>
                            <p class="mb-0 fw-semibold">© 2025 BPKAD Provinsi Jawa Timur</p>
                            <small class="text-white-50">Semua hak dilindungi undang-undang</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <a href="#" class="text-white-50 text-decoration-none me-3">Kebijakan Privasi</a>
                    <a href="#" class="text-white-50 text-decoration-none me-3">Panduan Penggunaan</a>
                    <a href="#" class="text-white-50 text-decoration-none">Kontak</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    
    <!-- Initialize tooltips -->
    <script>
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    </script>
</body>
</html>
