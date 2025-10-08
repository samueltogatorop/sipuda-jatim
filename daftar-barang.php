<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPUDA JATIM - Daftar Barang Milik Daerah</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="bg-white shadow-sm border-bottom">
        <div class="container py-3">
            <div class="row align-items-center">
                <!-- Updated navbar structure to match index.php with proper responsive layout -->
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
    <main class="py-4">
        <div class="container">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Beranda</a></li>
                    <!-- Added missing penghapusan.php breadcrumb step -->
                    <li class="breadcrumb-item"><a href="penghapusan.php" class="text-decoration-none">Pra Usulan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Daftar Barang Milik Daerah</li>
                </ol>
            </nav>

            <!-- Page Header -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="page-header text-center">
                        <div class="page-icon mb-3">
                            <i class="bi bi-clipboard-data text-primary fs-1"></i>
                        </div>
                        <h1 class="fw-bold text-primary mb-2">Daftar Barang Milik Daerah</h1>
                        <p class="text-muted">Pilih kategori barang untuk mengajukan usulan penghapusan aset</p>
                    </div>
                </div>
            </div>

            <!-- KIB Categories -->
            <div class="row g-4">
                <!-- KIB B -->
                <div class="col-lg-6 col-xl-4">
                    <div class="card h-100 border-primary shadow-sm hover-card">
                        <div class="card-header bg-primary text-white text-center py-3">
                            <i class="bi bi-gear-fill fs-1 mb-2"></i>
                            <h5 class="mb-0 fw-bold">KIB B</h5>
                            <small>Peralatan & Mesin</small>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <p class="text-muted mb-3">Kendaraan bermotor, alat-alat besar, dan peralatan mesin lainnya</p>
                            <div class="mb-3">
                                <h6 class="text-primary mb-2">Dokumen yang diperlukan:</h6>
                                <ul class="list-unstyled small text-muted">
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Berita Acara Pengecekan BMD (Reklas dari AT ke AL)</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Lampiran Daftar Barang (Wajib dari SIMAS)</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Dokumentasi Fisik</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Dokumen Pendukung</li>
                                    <li><i class="bi bi-check-circle text-warning me-2"></i>Dokumen STNK</li>
                                    <li><i class="bi bi-check-circle text-warning me-2"></i>Dokumen Kepemilikan Kendaraan Bermotor (BPKB)</li>
                                    <li><i class="bi bi-check-circle text-warning me-2"></i>Hasil Penaksiran dari Dinas Perhubungan (untuk kendaraan)</li>
                                    <li><i class="bi bi-check-circle text-warning me-2"></i>Hasil Pemeriksaan Teknis untuk alat besar darat dan alat besar bantu (untuk Rumah Sakit)</li>
                                </ul>
                            </div>
                            <div class="mt-auto">
                                <a href="form-kib-b.php" class="btn btn-primary w-100">
                                    <i class="bi bi-arrow-right me-2"></i>Pilih KIB B
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KIB C -->
                <div class="col-lg-6 col-xl-4">
                    <div class="card h-100 border-warning shadow-sm hover-card">
                        <div class="card-header bg-warning text-white text-center py-3">
                            <i class="bi bi-buildings fs-1 mb-2"></i>
                            <h5 class="mb-0 fw-bold">KIB C & D</h5>
                            <small>Bangunan, Jalan, Jembatan dan Irigasi</small>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <p class="text-muted mb-3">Gedung, bangunan, jalan, jembatan, jaringan irigasi dan konstruksi permanen lainnya</p>
                            <div class="mb-3">
                                <h6 class="text-warning mb-2">Dokumen yang diperlukan:</h6>
                                <ul class="list-unstyled small text-muted">
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Berita Acara Pengecekan BMD (Reklas dari AT ke AL)</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Lampiran Daftar Barang (Wajib dari SIMAS)</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Dokumentasi Fisik</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Dokumen Pendukung</li>
                                </ul>
                            </div>
                            <div class="mt-auto">
                                <a href="form-kib-c-d.php" class="btn btn-warning w-100 text-white">
                                    <i class="bi bi-arrow-right me-2"></i>Pilih KIB C & D
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KIB E -->
                <div class="col-lg-6 col-xl-4">
                    <div class="card h-100 border-info shadow-sm hover-card">
                        <div class="card-header bg-info text-white text-center py-3">
                            <i class="bi bi-heart fs-1 mb-2"></i>
                            <h5 class="mb-0 fw-bold">KIB E</h5>
                            <small>Hewan Ternak Mati</small>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <p class="text-muted mb-3">Hewan ternak yang telah mati dan perlu dihapuskan dari inventaris</p>
                            <div class="mb-3">
                                <h6 class="text-info mb-2">Dokumen yang diperlukan:</h6>
                                <ul class="list-unstyled small text-muted">
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Berita Acara Pengecekan BMD (Reklas dari AT ke AL)</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Lampiran Daftar Barang (Wajib dari SIMAS)</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Dokumentasi Fisik</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Berita Acara Kematian Ternak</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Surat Pernyataan Pengguna Barang</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Dokumen Pendukung</li>
                                </ul>
                            </div>
                            <div class="mt-auto">
                                <a href="form-kib-e.php" class="btn btn-info w-100 text-white">
                                    <i class="bi bi-arrow-right me-2"></i>Pilih KIB E
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KIB F -->
                <div class="col-lg-6 col-xl-4">
                    <div class="card h-100 border-secondary shadow-sm hover-card">
                        <div class="card-header bg-secondary text-white text-center py-3">
                            <i class="bi bi-cpu fs-1 mb-2"></i>
                            <h5 class="mb-0 fw-bold">KIB F</h5>
                            <small>KDP & ATB</small>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <p class="text-muted mb-3">Konstruksi Dalam Pengerjaan dan Aset Tak Berwujud</p>
                            <div class="mb-3">
                                <h6 class="text-secondary mb-2">Dokumen yang diperlukan:</h6>
                                <ul class="list-unstyled small text-muted">
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Lampiran Daftar Barang (Wajib dari SIMAS)</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Surat Pernyataan Pengguna Barang</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Hasil Pemeriksaan Teknis dari Dinas Kominfo/BRIDA</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Dokumen Pendukung</li>
                                </ul>
                            </div>
                            <div class="mt-auto">
                                <a href="form-kib-f.php" class="btn btn-secondary w-100">
                                    <i class="bi bi-arrow-right me-2"></i>Pilih KIB F
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                
                <!-- KIB D -->
                <div class="col-lg-6 col-xl-4">
                    <div class="card h-100 border-danger shadow-sm hover-card">
                        <div class="card-header bg-danger text-white text-center py-3">
                            <i class="bi bi-capsule fs-1 mb-2"></i>
                            <h5 class="mb-0 fw-bold">Persediaan</h5>
                            <small>Obat-obatan & Barang Medis</small>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <p class="text-muted mb-3">Obat-obatan, barang medis, dan pakai habis yang kedaluwarsa</p>
                            <div class="mb-3">
                                <h6 class="text-danger mb-2">Dokumen yang diperlukan:</h6>
                                <ul class="list-unstyled small text-muted">
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Lampiran Daftar Barang</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Dokumentasi Fisik</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Surat Pernyataan Pengguna Barang</li>
                                    <li><i class="bi bi-check-circle text-success me-2"></i>Dokumen Pendukung</li>
                                </ul>
                            </div>
                            <div class="mt-auto">
                                <a href="form-persediaan.php" class="btn btn-danger w-100">
                                    <i class="bi bi-arrow-right me-2"></i>Pilih Persediaan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Template Format Dokumen -->
                <div class="col-lg-6 col-xl-4">
                    <div class="card h-100 border-dark shadow-sm hover-card">
                        <div class="card-header bg-dark text-white text-center py-3">
                            <i class="bi bi-file-earmark-text fs-1 mb-2"></i>
                            <h5 class="mb-0 fw-bold">Template Format Dokumen</h5>
                            <small>Download Template</small>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <p class="text-muted mb-3">Download template format dokumen dari SIMAS yang diperlukan untuk pra usulan penghapusan aset</p>
                            <div class="mt-auto">
                                <a href="user-templates.php" class="btn btn-dark w-100 text-white">
                                    <i class="bi bi-download me-2"></i>Akses Template
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Information Card -->
                <div class="col-lg-6 col-xl-4">
                    <div class="card h-100 border-success shadow-sm">
                        <div class="card-header bg-success text-white text-center py-3">
                            <i class="bi bi-info-circle fs-1 mb-2"></i>
                            <h5 class="mb-0 fw-bold">Informasi Penting</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-light border-0 mb-3">
                                <h6 class="text-success mb-2"><i class="bi bi-exclamation-triangle me-2"></i>Perhatian!</h6>
                                <ul class="mb-0 small">
                                    <li>Pastikan semua dokumen dalam format yang benar</li>
                                    <li>Ukuran maksimal file 5MB per dokumen</li>
                                    <li>Tombol kirim hanya bisa jika semua dokumen wajib telah diupload</li>
                                    <li>Periksa kembali kelengkapan dokumen sebelum mengirim</li>
                                </ul>
                            </div>
                            <div class="text-center">
                                <a href="index.php" class="btn btn-outline-success">
                                    <i class="bi bi-house me-2"></i>Kembali ke Beranda
                                </a>
                            </div>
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
                    <!-- Added missing footer links to match index.php -->
                    <a href="#" class="text-white-50 text-decoration-none me-3">Kebijakan Privasi</a>
                    <a href="#" class="text-white-50 text-decoration-none me-3">Panduan Penggunaan</a>
                    <a href="#" class="text-white-50 text-decoration-none">Kontak</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Add hover effects
        document.querySelectorAll('.hover-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
                this.style.transition = 'transform 0.3s ease';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>

    <style>
        .hover-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .hover-card:hover {
            box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
        }
        
        .logo-placeholder {
            width: 50px;
            height: 50px;
            border-radius: 8px;
        }
    </style>
</body>
</html>
