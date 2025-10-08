<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPUDA JATIM - Penghapusan Aset</title>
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
                <div class="col-6 col-md-6">
                    <div class="d-flex align-items-center">
                        <!-- <div class="logo-container me-3">
                            <div class="logo-placeholder bg-primary text-white d-flex align-items-center justify-content-center">
                                <i class="bi bi-building fs-4"></i>
                            </div>
                        </div> -->
                        <div>
                            <h4 class="mb-0 fw-bold text-primary">SIPUDA JATIM</h4>
                            <p class="mb-0 text-primary small d-none d-sm-block">Sistem Informasi Proses Usulan Penghapusan Aset Daerah Jawa Timur</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-6">
                    <nav class="navbar navbar-expand-md p-0 justify-content-end">
                        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="mainNav">
                            <ul class="navbar-nav ms-auto">
                                <li class="nav-item">
                                    <a class="nav-link" href="index.php">Beranda</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link fw-semibold text-primary" href="penghapusan.php">Pra Usulan</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="proses.php">Proses</a>
                                </li>
                                <li class="nav-item">
                                    <!-- Updated Daftar Usulan link to point to status-usulan.php -->
                                    <a class="nav-link" href="status-usulan.php">Daftar Usulan</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-danger" href="logout.php" data-bs-toggle="tooltip" title="Keluar">
                                        <i class="bi bi-box-arrow-right fs-5"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="py-5">
        <div class="container">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pra Usulan</li>
                </ol>
            </nav>

            <!-- Page Header -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="page-header text-center">
                        <div class="page-icon mb-3">
                            <i class="bi bi-trash3 text-primary"></i>
                        </div>
                        <h1 class="fw-bold text-primary mb-3">Penghapusan Aset</h1>
                        <p class="lead text-muted">Pilih sumber daftar barang untuk memulai proses usulan penghapusan aset</p>
                    </div>
                </div>
            </div>

            <!-- Selection Cards -->
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="row g-4">
                        <!-- Option 1 -->
                        <div class="col-md-4">
                            <div class="selection-card h-100">
                                <div class="card-body text-center p-4">
                                    <div class="selection-icon mb-3">
                                        <i class="bi bi-person-check"></i>
                                    </div>
                                    <h5 class="fw-bold mb-3">Dari Daftar Barang Pengguna</h5>
                                    <p class="text-muted mb-4">Pilih barang dari daftar yang dikelola oleh pengguna SKPD</p>
                                    <button class="btn btn-outline-primary btn-lg w-100" onclick="selectSource(1)">
                                        <i class="bi bi-arrow-right me-2"></i>Pilih
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Option 2 -->
                        <div class="col-md-4">
                            <div class="selection-card h-100">
                                <div class="card-body text-center p-4">
                                    <div class="selection-icon mb-3">
                                        <i class="bi bi-gear"></i>
                                    </div>
                                    <h5 class="fw-bold mb-3">Dari Daftar Barang Pengelola</h5>
                                    <p class="text-muted mb-4">Pilih barang dari daftar yang dikelola oleh pengelola barang</p>
                                    <button class="btn btn-outline-primary btn-lg w-100" onclick="selectSource(2)">
                                        <i class="bi bi-arrow-right me-2"></i>Pilih
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Option 3 -->
                        <div class="col-md-4">
                            <div class="selection-card h-100 selected">
                                <div class="card-body text-center p-4">
                                    <div class="selection-icon mb-3">
                                        <i class="bi bi-building"></i>
                                    </div>
                                    <h5 class="fw-bold mb-3">Dari Daftar Barang Milik Daerah</h5>
                                    <p class="text-muted mb-4">Pilih barang dari daftar barang milik daerah resmi</p>
                                    <a href="daftar-barang.php" class="btn btn-primary btn-lg w-100">
                                        <i class="bi bi-arrow-right me-2"></i>Pilih
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Information Alert -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="alert alert-info d-flex align-items-center" role="alert">
                        <i class="bi bi-info-circle-fill me-3 fs-4"></i>
                        <div>
                            <h6 class="alert-heading mb-1">Informasi Penting</h6>
                            <p class="mb-0">Pastikan Anda memilih sumber daftar barang yang sesuai dengan kewenangan dan tanggung jawab SKPD Anda. Setiap pilihan memiliki prosedur verifikasi yang berbeda.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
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
    <script>
        function selectSource(option) {
            alert('Fitur untuk opsi ' + option + ' akan segera tersedia');
        }
    </script>
</body>
</html>
