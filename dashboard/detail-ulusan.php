<?php
require_once '../config/auth.php';
requireRole(['admin', 'superadmin']);

$id = $_GET['id'] ?? $_GET['nomor'] ?? '';
if (empty($id)) {
    header('Location: pra-usulan.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPUDA JATIM - Detail Usulan</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-building me-2"></i>SIPUDA JATIM
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars(getUserName()) ?>
                </span>
                <a class="nav-link text-light" href="../logout.php">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="fw-bold text-primary mb-0">Detail Usulan Penghapusan Aset</h2>
                    <div>
                        <a href="javascript:history.back()" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                        <button class="btn btn-primary" onclick="printDetail()">
                            <i class="bi bi-printer me-2"></i>Cetak
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Usulan Info -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-info-circle me-2"></i>Informasi Usulan
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="40%"><strong>Nomor Usulan:</strong></td>
                                        <td>001/PU/2025</td>
                                    </tr>
                                    <tr>
                                        <td><strong>SKPD:</strong></td>
                                        <td>Dinas Pendidikan Provinsi Jawa Timur</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Jenis Aset:</strong></td>
                                        <td>KIB B - Kendaraan Bermotor</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tanggal Usulan:</strong></td>
                                        <td>02 Agustus 2025</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Status:</strong></td>
                                        <td><span class="badge bg-warning fs-6">Dalam Verifikasi</span></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="40%"><strong>Jumlah Item:</strong></td>
                                        <td>3 unit kendaraan</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Total Nilai:</strong></td>
                                        <td>Rp 450.000.000</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Admin Verifikator:</strong></td>
                                        <td>Admin 2 (Ahmad Fauzi, S.Kom)</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Prioritas:</strong></td>
                                        <td><span class="badge bg-danger">Tinggi</span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Estimasi Selesai:</strong></td>
                                        <td>12 Agustus 2025</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Progress Timeline -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-clock-history me-2"></i>Timeline Proses
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="progress mb-3" style="height: 25px;">
                            <div class="progress-bar bg-warning" role="progressbar" style="width: 60%" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100">
                                60% - Dalam Verifikasi
                            </div>
                        </div>
                        
                        <div class="timeline">
                            <div class="timeline-item completed">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Usulan Diterima</h6>
                                    <p class="timeline-text">Usulan berhasil diterima sistem dan menunggu assignment admin</p>
                                    <small class="text-muted">02 Agustus 2025, 09:30 WIB</small>
                                </div>
                            </div>
                            <div class="timeline-item completed">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Admin Ditugaskan</h6>
                                    <p class="timeline-text">Admin 2 ditugaskan untuk memverifikasi usulan ini</p>
                                    <small class="text-muted">02 Agustus 2025, 14:15 WIB</small>
                                </div>
                            </div>
                            <div class="timeline-item active">
                                <div class="timeline-marker bg-warning"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Sedang Diverifikasi</h6>
                                    <p class="timeline-text">Admin sedang memeriksa kelengkapan dokumen usulan</p>
                                    <small class="text-muted">03 Agustus 2025, 10:00 WIB</small>
                                </div>
                            </div>
                            <div class="timeline-item pending">
                                <div class="timeline-marker bg-secondary"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Menunggu Approval</h6>
                                    <p class="timeline-text">Menunggu persetujuan dari superadmin</p>
                                    <small class="text-muted">Belum dimulai</small>
                                </div>
                            </div>
                            <div class="timeline-item pending">
                                <div class="timeline-marker bg-secondary"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Selesai</h6>
                                    <p class="timeline-text">Proses verifikasi selesai dan hasil dikirim ke SKPD</p>
                                    <small class="text-muted">Belum dimulai</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Document List -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-file-earmark-check me-2"></i>Dokumen Usulan
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-dark">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Dokumen</th>
                                        <th>Status Verifikasi</th>
                                        <th>Catatan Admin</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Berita Acara Pengecekan Barang Inventaris</td>
                                        <td><span class="badge bg-success">Sesuai</span></td>
                                        <td>Dokumen lengkap dan sesuai format</td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" onclick="previewDoc('ba_pengecekan.pdf')">
                                                <i class="bi bi-eye"></i> Lihat
                                            </button>
                                            <button class="btn btn-sm btn-success" onclick="downloadDoc('ba_pengecekan.pdf')">
                                                <i class="bi bi-download"></i> Download
                                            </button>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>3</td>
                                        <td>Lampiran Daftar Barang (SIMAS)</td>
                                        <td><span class="badge bg-warning">Sedang Diperiksa</span></td>
                                        <td>Sedang diverifikasi dengan database SIMAS</td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" onclick="previewDoc('daftar_barang.xlsx')">
                                                <i class="bi bi-eye"></i> Lihat
                                            </button>
                                            <button class="btn btn-sm btn-success" onclick="downloadDoc('daftar_barang.xlsx')">
                                                <i class="bi bi-download"></i> Download
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td>Dokumentasi Fisik</td>
                                        <td><span class="badge bg-secondary">Belum Diperiksa</span></td>
                                        <td>-</td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" onclick="previewDoc('dokumentasi.zip')">
                                                <i class="bi bi-eye"></i> Lihat
                                            </button>
                                            <button class="btn btn-sm btn-success" onclick="downloadDoc('dokumentasi.zip')">
                                                <i class="bi bi-download"></i> Download
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td>Hasil Penaksiran Dinas Perhubungan</td>
                                        <td><span class="badge bg-secondary">Belum Diperiksa</span></td>
                                        <td>-</td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" onclick="previewDoc('penaksiran_dishub.pdf')">
                                                <i class="bi bi-eye"></i> Lihat
                                            </button>
                                            <button class="btn btn-sm btn-success" onclick="downloadDoc('penaksiran_dishub.pdf')">
                                                <i class="bi bi-download"></i> Download
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Asset Details -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="bi bi-list-ul me-2"></i>Detail Aset yang Diusulkan
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Aset</th>
                                        <th>Kode Barang</th>
                                        <th>Tahun Perolehan</th>
                                        <th>Kondisi</th>
                                        <th>Nilai Perolehan</th>
                                        <th>Nilai Buku</th>
                                        <th>Alasan Penghapusan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>Toyota Avanza 1.3 G MT</td>
                                        <td>5.01.02.01.001</td>
                                        <td>2015</td>
                                        <td>Rusak Berat</td>
                                        <td>Rp 150.000.000</td>
                                        <td>Rp 45.000.000</td>
                                        <td>Kerusakan mesin tidak dapat diperbaiki</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Honda Civic 1.8 AT</td>
                                        <td>5.01.02.01.002</td>
                                        <td>2014</td>
                                        <td>Rusak Berat</td>
                                        <td>Rp 200.000.000</td>
                                        <td>Rp 50.000.000</td>
                                        <td>Kecelakaan berat, tidak ekonomis diperbaiki</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Suzuki APV GX MT</td>
                                        <td>5.01.02.01.003</td>
                                        <td>2013</td>
                                        <td>Rusak Berat</td>
                                        <td>Rp 100.000.000</td>
                                        <td>Rp 25.000.000</td>
                                        <td>Usia ekonomis habis, biaya perawatan tinggi</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons for Admin/Superadmin -->
        <?php if (getUserRole() === 'admin' || getUserRole() === 'superadmin'): ?>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-gear me-2"></i>Aksi Verifikasi
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex gap-3 justify-content-center">
                            <button class="btn btn-success btn-lg" onclick="approveUsulan()">
                                <i class="bi bi-check-circle me-2"></i>Setujui Usulan
                            </button>
                            <button class="btn btn-warning btn-lg" onclick="requestRevision()">
                                <i class="bi bi-pencil-square me-2"></i>Minta Revisi
                            </button>
                            <button class="btn btn-danger btn-lg" onclick="rejectUsulan()">
                                <i class="bi bi-x-circle me-2"></i>Tolak Usulan
                            </button>
                            <button class="btn btn-info btn-lg" onclick="addComment()">
                                <i class="bi bi-chat-dots me-2"></i>Tambah Komentar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <style>
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #dee2e6;
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 30px;
        }
        
        .timeline-marker {
            position: absolute;
            left: -22px;
            top: 0;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 2px solid #fff;
        }
        
        .timeline-content {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border-left: 3px solid #007bff;
        }
        
        .timeline-item.completed .timeline-content {
            border-left-color: #28a745;
        }
        
        .timeline-item.active .timeline-content {
            border-left-color: #ffc107;
        }
        
        .timeline-item.pending .timeline-content {
            border-left-color: #6c757d;
            opacity: 0.7;
        }
        
        .timeline-title {
            margin-bottom: 5px;
            color: #495057;
        }
        
        .timeline-text {
            margin-bottom: 5px;
            color: #6c757d;
        }
    </style>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        function previewDoc(filename) {
            alert(`Preview dokumen: ${filename}`);
        }

        function downloadDoc(filename) {
            alert(`Download dokumen: ${filename}`);
        }

        function printDetail() {
            window.print();
        }

        function approveUsulan() {
            if (confirm('Apakah Anda yakin ingin menyetujui usulan ini?')) {
                alert('Usulan berhasil disetujui!');
            }
        }

        function requestRevision() {
            const reason = prompt('Masukkan alasan permintaan revisi:');
            if (reason) {
                alert('Permintaan revisi berhasil dikirim ke SKPD');
            }
        }

        function rejectUsulan() {
            const reason = prompt('Masukkan alasan penolakan:');
            if (reason) {
                alert('Usulan berhasil direvisi');
            }
        }

        function addComment() {
            const comment = prompt('Masukkan komentar:');
            if (comment) {
                alert('Komentar berhasil ditambahkan');
            }
        }
    </script>
</body>
</html>
