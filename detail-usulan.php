<?php
require_once 'config/database.php';
require_once 'config/auth.php';

// Require user to be logged in
requireLogin();

// Get usulan ID from query parameter
$usulan_id = $_GET['id'] ?? '';
if (empty($usulan_id)) {
    header('Location: status-usulan.php');
    exit;
}

// Fetch usulan data for the user
try {
    $stmt = $pdo->prepare("
        SELECT up.*, ja.nama_jenis, s.nama_skpd 
        FROM usulan_penghapusan up 
        LEFT JOIN jenis_aset ja ON up.jenis_aset_id = ja.kode_jenis 
        LEFT JOIN skpd s ON up.skpd_id = s.id 
        WHERE up.id = ?
    ");
    $stmt->execute([$usulan_id]);
    $usulan = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$usulan) {
        header('Location: status-usulan.php');
        exit;
    }
} catch (PDOException $e) {
    header('Location: status-usulan.php');
    exit;
}

// Fetch documents with validation status sesuai or tidak_sesuai
try {
    $stmt = $pdo->prepare("
        SELECT id, nama_dokumen, jenis_dokumen, file_path, status_validasi, catatan_validasi 
        FROM dokumen_usulan 
        WHERE usulan_id = ? AND status_validasi IN ('sesuai', 'tidak_sesuai')
    ");
    $stmt->execute([$usulan_id]);
    $documents = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $documents = [];
}

// Function to format date
function formatDate($date) {
    if (!$date) return '-';
    $dateObj = new DateTime($date);
    return $dateObj->format('d F Y');
}

// Function to get status display info
function getStatusInfo($status) {
    $status_info = [
        'sedang_proses_validasi' => [
            'class' => 'warning',
            'text' => 'Sedang Proses Validasi',
            'icon' => 'bi-clock',
            'badge_class' => 'bg-warning text-dark'
        ],
        'diterima' => [
            'class' => 'success',
            'text' => 'Diterima',
            'icon' => 'bi-check-circle',
            'badge_class' => 'bg-light text-success'
        ],
        'revisi' => [
            'class' => 'danger',
            'text' => 'Revisi',
            'icon' => 'bi-pencil-square',
            'badge_class' => 'bg-danger text-white'
        ],

    ];
    return $status_info[$status] ?? $status_info['sedang_proses_validasi'];
}

$status_info = getStatusInfo($usulan['status_usulan']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Detail Usulan #<?= htmlspecialchars($usulan['nomor_usulan']) ?> - SIPUDA JATIM</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link href="styles.css" rel="stylesheet" />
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
                                    <a class="nav-link" href="penghapusan.php">Pra Usulan</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="daftar-barang.php">Proses</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link fw-semibold text-primary" href="status-usulan.php">Daftar Usulan</a>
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
                    <li class="breadcrumb-item"><a href="status-usulan.php" class="text-decoration-none">Daftar Usulan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detail Usulan</li>
                </ol>
            </nav>

            <!-- Page Header -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="page-header text-center">
                        <div class="page-icon mb-3">
                            <i class="bi bi-file-earmark-text text-primary fs-1"></i>
                        </div>
                        <h1 class="fw-bold text-primary mb-2">Detail Usulan #<?= htmlspecialchars($usulan['nomor_usulan']) ?></h1>
                        <p class="text-muted">Detail dokumen dan status verifikasi usulan</p>
                    </div>
                </div>
            </div>
            <div class="card mb-4 border-<?= $status_info['class'] ?>">
                <div class="card-header bg-<?= $status_info['class'] ?> text-white">
                    <h5 class="mb-0">
                        <i class="<?= $status_info['icon'] ?> me-2"></i>Status: <?= $status_info['text'] ?>
                    </h5>
                </div>
                <div class="card-body">
                    <p><strong>SKPD:</strong> <?= htmlspecialchars($usulan['nama_skpd']) ?></p>
                    <p><strong>Jenis Aset:</strong> <?= htmlspecialchars($usulan['nama_jenis'] ?? 'KIB ' . $usulan['jenis_aset_id']) ?></p>
                    <p><strong>Tanggal Usulan:</strong> <?= formatDate($usulan['tanggal_usulan']) ?></p>
                    <!-- Removed asset name display -->
                </div>
            </div>

            <?php if ($usulan['status_usulan'] === 'revisi'): ?>
                <div class="alert alert-danger">
                    <h5>Dokumen Tambahan Diperlukan</h5>
                    <p>Silakan upload dokumen tambahan yang diminta oleh admin untuk melanjutkan proses validasi.</p>
                    <a href="upload-tambahan.php?id=<?= urlencode($usulan['id']) ?>" class="btn btn-danger">
                        <i class="bi bi-upload me-1"></i>Upload Dokumen Tambahan
                    </a>
                </div>
            <?php elseif ($usulan['status_usulan'] === 'sedang_proses_validasi'): ?>
                <div class="alert alert-warning">
                    <h5>Usulan Sedang Dalam Proses Validasi</h5>
                    <p>Dokumen Anda sedang dalam proses verifikasi oleh admin. Harap tunggu konfirmasi selanjutnya.</p>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i>Dokumen Verifikasi</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($documents)): ?>
                        <p class="text-muted">Tidak ada dokumen yang telah diverifikasi.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Jenis Dokumen</th>
                                        <th>Nama Dokumen</th>
                                        <th>Lihat</th>
                                        <th>Download</th>
                                        <th>Status Validasi</th>
                                        <th>Catatan Admin</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($documents as $index => $doc): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><?= htmlspecialchars($doc['jenis_dokumen']) ?></td>
                                            <td><?= htmlspecialchars($doc['nama_dokumen']) ?></td>
                                            <td>
                                                <a href="download_file.php?path=<?= urlencode($doc['file_path']) ?>&action=view&name=<?= urlencode($doc['nama_dokumen']) ?>" target="_blank" class="btn btn-sm btn-info">
                                                    <i class="bi bi-eye"></i> Lihat
                                                </a>
                                            </td>
                                            <td>
                                                <a href="download_file.php?path=<?= urlencode($doc['file_path']) ?>&action=download&name=<?= urlencode($doc['nama_dokumen']) ?>" class="btn btn-sm btn-success">
                                                    <i class="bi bi-download"></i> Download
                                                </a>
                                            </td>
                                            <td>
                                                <?php if ($doc['status_validasi'] === 'sesuai'): ?>
                                                    <span class="badge bg-success">Sesuai</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">Tidak Sesuai</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= nl2br(htmlspecialchars($doc['catatan_validasi'] ?? '-')) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Back Button -->
            <div class="text-center mt-4">
                <a href="status-usulan.php" class="btn btn-outline-primary btn-lg">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar Usulan
                </a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; 2025 BPKAD Provinsi Jawa Timur. Semua hak dilindungi undang-undang.</p>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
