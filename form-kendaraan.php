<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPUDA JATIM - Form Kendaraan Bermotor</title>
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
                                <!-- Added missing menu items to match index.php -->
                                <li class="nav-item">
                                    <a class="nav-link" href="proses.php">Proses</a>
                                </li>
                                <li class="nav-item">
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
                    <li class="breadcrumb-item"><a href="penghapusan.php" class="text-decoration-none">Pra Usulan</a></li>
                    <li class="breadcrumb-item"><a href="daftar-barang.php" class="text-decoration-none">Daftar Barang</a></li>
                    <li class="breadcrumb-item"><a href="form-kib-b.php" class="text-decoration-none">KIB B</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Form Kendaraan Bermotor</li>
                </ol>
            </nav>

            <!-- Page Header -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="page-header text-center">
                        <div class="page-icon mb-3">
                            <i class="bi bi-car-front text-primary"></i>
                        </div>
                        <h1 class="fw-bold text-primary mb-2">Usulan Penghapusan KIB B - Kendaraan Bermotor</h1>
                        <p class="text-muted">Lengkapi formulir berikut untuk mengajukan usulan penghapusan kendaraan bermotor</p>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <form id="kendaraanForm" method="POST" enctype="multipart/form-data">
                <!-- Section 1: BA Pengecekan BMD -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-file-earmark-check me-2"></i>1. BA Pengecekan BMD
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="tanggalBA" class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggalBA" name="tanggal_ba" required>
                            </div>
                            <div class="col-md-6">
                                <label for="nomorBA" class="form-label fw-semibold">Nomor <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nomorBA" name="nomor_ba" placeholder="Masukkan nomor BA" required>
                            </div>
                            <div class="col-12">
                                <label for="dokumenBA" class="form-label fw-semibold">Upload Dokumen <span class="text-danger">*</span></label>
                                <div class="file-upload-container">
                                    <input type="file" class="form-control" id="dokumenBA" name="dokumen_ba" accept=".pdf,.doc,.docx" required>
                                    <div class="file-upload-actions mt-2">
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearFile('dokumenBA')">
                                            <i class="bi bi-trash me-1"></i>Hapus
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-info" onclick="previewFile('dokumenBA')">
                                            <i class="bi bi-eye me-1"></i>Lihat/Pratinjau
                                        </button>
                                    </div>
                                    <small class="text-muted">Format: PDF, DOC, DOCX (Max: 5MB)</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Data Barang -->
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-table me-2"></i>2. Data Barang
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="jumlahBarang" class="form-label fw-semibold">Jumlah Barang <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="jumlahBarang" name="jumlah_barang" min="1" required>
                            </div>
                            <div class="col-md-6">
                                <label for="totalHarga" class="form-label fw-semibold">Total Harga Perolehan <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" id="totalHarga" name="total_harga" min="0" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="akumulasiPenyusutan" class="form-label fw-semibold">Akumulasi Penyusutan <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" id="akumulasiPenyusutan" name="akumulasi_penyusutan" min="0" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="nilaiBuku" class="form-label fw-semibold">Nilai Buku <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" id="nilaiBuku" name="nilai_buku" min="0" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="excelData" class="form-label fw-semibold">Upload Excel <span class="text-danger">*</span></label>
                                <div class="file-upload-container">
                                    <input type="file" class="form-control" id="excelData" name="excel_data" accept=".xlsx,.xls" required>
                                    <div class="file-upload-actions mt-2">
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearFile('excelData')">
                                            <i class="bi bi-trash me-1"></i>Hapus
                                        </button>
                                    </div>
                                    <small class="text-muted">Format: XLSX, XLS (Max: 10MB)</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Foto Pendukung -->
                <div class="card mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="bi bi-camera me-2"></i>3. Foto Pendukung
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="fotoPendukung" class="form-label fw-semibold">Upload Foto <span class="text-danger">*</span></label>
                                <div class="file-upload-container">
                                    <input type="file" class="form-control" id="fotoPendukung" name="foto_pendukung" accept=".jpg,.jpeg,.png" multiple required>
                                    <div class="file-upload-actions mt-2">
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearFile('fotoPendukung')">
                                            <i class="bi bi-trash me-1"></i>Hapus
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-info" onclick="showImages('fotoPendukung')">
                                            <i class="bi bi-images me-1"></i>Tampilkan
                                        </button>
                                    </div>
                                    <small class="text-muted">Format: JPG, JPEG, PNG (Max: 5MB per file, maksimal 5 foto)</small>
                                </div>
                                <div id="imagePreview" class="mt-3"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 4: Penilaian Teknis -->
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-clipboard-check me-2"></i>4. Penilaian Teknis
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info" role="alert">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Khusus untuk kendaraan bermotor:</strong> Diperlukan dokumen penilaian teknis dari ahli yang kompeten.
                        </div>
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="penilaianTeknis" class="form-label fw-semibold">Upload Dokumen Penilaian Teknis <span class="text-danger">*</span></label>
                                <div class="file-upload-container">
                                    <input type="file" class="form-control" id="penilaianTeknis" name="penilaian_teknis" accept=".pdf,.doc,.docx" required>
                                    <div class="file-upload-actions mt-2">
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearFile('penilaianTeknis')">
                                            <i class="bi bi-trash me-1"></i>Hapus
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-info" onclick="previewFile('penilaianTeknis')">
                                            <i class="bi bi-eye me-1"></i>Lihat
                                        </button>
                                    </div>
                                    <small class="text-muted">Format: PDF, DOC, DOCX (Max: 5MB)</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex gap-3 justify-content-center">
                            <a href="form-kib-b.php" class="btn btn-outline-secondary btn-lg px-4">
                                <i class="bi bi-arrow-left me-2"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg px-4">
                                <i class="bi bi-save me-2"></i>Simpan Usulan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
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
                    <!-- Updated footer links to match index.php -->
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
        function clearFile(inputId) {
            document.getElementById(inputId).value = '';
            if (inputId === 'fotoPendukung') {
                document.getElementById('imagePreview').innerHTML = '';
            }
        }

        function previewFile(inputId) {
            const file = document.getElementById(inputId).files[0];
            if (file) {
                if (file.type === 'application/pdf') {
                    window.open(URL.createObjectURL(file), '_blank');
                } else {
                    alert('Preview hanya tersedia untuk file PDF');
                }
            } else {
                alert('Tidak ada file yang dipilih');
            }
        }

        function showImages(inputId) {
            const files = document.getElementById(inputId).files;
            const preview = document.getElementById('imagePreview');
            preview.innerHTML = '';

            if (files.length > 0) {
                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    if (file.type.startsWith('image/')) {
                        const img = document.createElement('img');
                        img.src = URL.createObjectURL(file);
                        img.className = 'img-thumbnail me-2 mb-2';
                        img.style.maxWidth = '150px';
                        img.style.maxHeight = '150px';
                        preview.appendChild(img);
                    }
                }
            }
        }

        document.getElementById('kendaraanForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Usulan penghapusan kendaraan bermotor berhasil disimpan!');
        });
    </script>
</body>
</html>
