<?php
require_once 'config/database.php';
require_once 'config/auth.php';

// Require user to be logged in
requireLogin();

// Get user ID and SKPD from session
$user_id = getUserId();
$user_skpd = getUserName();

// Get filter parameters from URL
$sort_by = $_GET['sort'] ?? 'newest';
$status_filter = $_GET['status'] ?? '';
$category_filter = $_GET['category'] ?? '';
$search_filter = $_GET['search'] ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';

// Build the SQL query with filters
$where_conditions = ["s.nama_skpd = ?"];
$params = [$user_skpd];
$param_types = "s";

if (!empty($status_filter)) {
    $where_conditions[] = "up.status_usulan = ?";
    $params[] = $status_filter;
    $param_types .= "s";
}

if (!empty($category_filter)) {
    $where_conditions[] = "up.jenis_aset_id = ?";
    $params[] = $category_filter;
    $param_types .= "s";
}

if (!empty($search_filter)) {
    $where_conditions[] = "up.nomor_usulan LIKE ?";
    $params[] = "%$search_filter%";
    $param_types .= "s";
}

if (!empty($date_from)) {
    $where_conditions[] = "up.tanggal_usulan >= ?";
    $params[] = $date_from;
    $param_types .= "s";
}

if (!empty($date_to)) {
    $where_conditions[] = "up.tanggal_usulan <= ?";
    $params[] = $date_to;
    $param_types .= "s";
}

// Set sorting order based on nomor_usulan number
// Extract number from format like USL/001/2025, USL/002/2025, etc.
$sort_order = ($sort_by === 'oldest') ? 'ASC' : 'DESC';
$order_by = "CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(up.nomor_usulan, '/', 2), '/', -1) AS UNSIGNED) $sort_order, up.tanggal_usulan DESC";

// Fetch user's submissions from database with filters
try {
    $sql = "
        SELECT up.*, ja.nama_jenis, s.nama_skpd
        FROM usulan_penghapusan up
        LEFT JOIN jenis_aset ja ON up.jenis_aset_id = ja.kode_jenis
        LEFT JOIN skpd s ON up.skpd_id = s.id
        WHERE " . implode(" AND ", $where_conditions) . "
        ORDER BY $order_by
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $usulan_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Count statuses for summary
    $status_counts = [
        'sedang_proses_validasi' => 0,
        'diterima' => 0,
        'revisi' => 0
    ];

    foreach ($usulan_data as $usulan) {
        $status = $usulan['status_usulan'];
        if (isset($status_counts[$status])) {
            $status_counts[$status]++;
        }
    }

    $total_usulan = count($usulan_data);

} catch (PDOException $e) {
    $usulan_data = [];
    $status_counts = [
        'sedang_proses_validasi' => 0,
        'diterima' => 0,
        'revisi' => 0
    ];
    $total_usulan = 0;
}

// Get categories for filter dropdown
try {
    $stmt = $pdo->prepare("SELECT kode_jenis, nama_jenis FROM jenis_aset WHERE status = 'aktif' ORDER BY kode_jenis");
    $stmt->execute();
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $categories = [];
}

// Function to get status display information
function getStatusInfo($status) {
    $status_info = [
        'sedang_proses_validasi' => [
            'class' => 'warning',
            'text' => 'Sedang Proses Validasi',
            'icon' => 'bi-clock',
            'badge_class' => 'bg-light text-warning'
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
            'badge_class' => 'bg-light text-danger'
        ],

    ];

    return $status_info[$status] ?? $status_info['sedang_proses_validasi'];
}

// Function to format date
function formatDate($date) {
    if (!$date) return '-';
    $dateObj = new DateTime($date);
    return $dateObj->format('d F Y');
}

// Function to extract number from nomor_usulan for display
function getNomorUrut($nomor_usulan) {
    // Extract the number from format like USL/001/2025
    $parts = explode('/', $nomor_usulan);
    return isset($parts[1]) ? $parts[1] : '000';
}

// Function to format admin notes as numbered list
function formatAdminNotes($usulan_id) {
    global $pdo;

    try {
        // Query catatan_validasi from dokumen_usulan table where status_validasi is 'tidak_sesuai'
        $sql = "SELECT catatan_validasi FROM dokumen_usulan
                WHERE usulan_id = ? AND status_validasi = 'tidak_sesuai' AND catatan_validasi IS NOT NULL
                AND catatan_validasi != '' AND TRIM(catatan_validasi) != ''";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$usulan_id]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // If no admin notes found, return default message
        if (empty($results)) {
            return 'Tidak ada alasan revisi yang tersedia';
        }

        // Collect all non-empty notes
        $all_notes = [];
        foreach ($results as $row) {
            $notes = preg_split('/[\r\n]+/', $row['catatan_validasi']);
            $notes = array_map('trim', $notes);
            $notes = array_filter($notes); // Remove empty entries

            foreach ($notes as $note) {
                if (!empty($note)) {
                    $all_notes[] = $note;
                }
            }
        }

        // If no valid notes after cleaning, return default message
        if (empty($all_notes)) {
            return 'Tidak ada alasan revisi yang tersedia';
        }

        // Format as numbered list
        $formatted_notes = '';
        foreach ($all_notes as $index => $note) {
            $formatted_notes .= ($index + 1) . '. ' . htmlspecialchars($note) . '<br>';
        }

        return $formatted_notes;

    } catch (PDOException $e) {
        // If database error, return default message
        return 'Tidak ada alasan revisi yang tersedia';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPUDA JATIM - Daftar Usulan</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" rel="stylesheet">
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
                    <li class="breadcrumb-item active" aria-current="page">Daftar Usulan</li>
                </ol>
            </nav>

            <!-- Page Header -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="page-header text-center">
                        <div class="page-icon mb-3">
                            <i class="bi bi-list-check text-primary fs-1"></i>
                        </div>
                        <h1 class="fw-bold text-primary mb-2">Status Usulan Penghapusan</h1>
                        <p class="text-muted">Pantau perkembangan usulan penghapusan aset Anda</p>
                    </div>
                </div>
            </div>

            <!-- Filter Controls -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="bi bi-funnel me-2"></i>Filter & Pencarian
                            </h5>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="" id="filterForm">
                                <div class="row g-3">
                                    <!-- Search Input -->
                                    <div class="col-md-3">
                                        <label for="search" class="form-label">Cari Nomor Usulan</label>
                                        <input type="text" class="form-control" id="search" name="search"
                                               value="<?php echo htmlspecialchars($search_filter); ?>"
                                               placeholder="Masukkan nomor usulan...">
                                    </div>

                                    <!-- Status Filter -->
                                    <div class="col-md-2">
                                        <label for="status" class="form-label">Status</label>
                                        <select class="form-select" id="status" name="status">
                                            <option value="">Semua Status</option>
                                            <option value="sedang_proses_validasi" <?php echo $status_filter === 'sedang_proses_validasi' ? 'selected' : ''; ?>>
                                                Sedang Proses Validasi
                                            </option>
                                            <option value="diterima" <?php echo $status_filter === 'diterima' ? 'selected' : ''; ?>>
                                                Diterima
                                            </option>
                                            <option value="revisi" <?php echo $status_filter === 'revisi' ? 'selected' : ''; ?>>
                                                Revisi
                                            </option>

                                        </select>
                                    </div>

                                    <!-- Category Filter -->
                                    <div class="col-md-2">
                                        <label for="category" class="form-label">Kategori</label>
                                        <select class="form-select" id="category" name="category">
                                            <option value="">Semua Kategori</option>
                                            <?php foreach ($categories as $category): ?>
                                                <option value="<?php echo htmlspecialchars($category['kode_jenis']); ?>"
                                                        <?php echo $category_filter === $category['kode_jenis'] ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($category['nama_jenis']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <!-- Date From -->
                                    <div class="col-md-2">
                                        <label for="date_from" class="form-label">Dari Tanggal</label>
                                        <input type="date" class="form-control" id="date_from" name="date_from"
                                               value="<?php echo htmlspecialchars($date_from); ?>">
                                    </div>

                                    <!-- Date To -->
                                    <div class="col-md-2">
                                        <label for="date_to" class="form-label">Sampai Tanggal</label>
                                        <input type="date" class="form-control" id="date_to" name="date_to"
                                               value="<?php echo htmlspecialchars($date_to); ?>">
                                    </div>

                                    <!-- Sort By -->
                                    <div class="col-md-1">
                                        <label for="sort" class="form-label">Urutkan</label>
                                        <select class="form-select" id="sort" name="sort">
                                            <option value="newest" <?php echo $sort_by === 'newest' ? 'selected' : ''; ?>>
                                                Terbaru
                                            </option>
                                            <option value="oldest" <?php echo $sort_by === 'oldest' ? 'selected' : ''; ?>>
                                                Terlama
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-12">
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="bi bi-funnel me-1"></i>Terapkan Filter
                                            </button>
                                            <a href="status-usulan.php" class="btn btn-outline-secondary">
                                                <i class="bi bi-x-circle me-1"></i>Reset Filter
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Cards -->
            <div class="col-12">
                <div class="cards-container">
                    <div class="row g-4 mb-5">
                        <?php if (empty($usulan_data)): ?>
                            <div class="col-12">
                                <div class="card text-center py-5">
                                    <div class="card-body">
                                        <i class="bi bi-inbox text-muted fs-1 mb-3"></i>
                                        <h5 class="text-muted">
                                            <?php if (!empty($search_filter) || !empty($status_filter) || !empty($category_filter) || !empty($date_from) || !empty($date_to)): ?>
                                                Tidak ada usulan yang sesuai dengan filter
                                            <?php else: ?>
                                                Belum ada usulan penghapusan
                                            <?php endif; ?>
                                        </h5>
                                        <p class="text-muted">
                                            <?php if (!empty($search_filter) || !empty($status_filter) || !empty($category_filter) || !empty($date_from) || !empty($date_to)): ?>
                                                Coba ubah kriteria filter atau reset filter untuk melihat semua usulan
                                            <?php else: ?>
                                                Silakan ajukan usulan penghapusan aset terlebih dahulu
                                            <?php endif; ?>
                                        </p>
                                        <?php if (!empty($search_filter) || !empty($status_filter) || !empty($category_filter) || !empty($date_from) || !empty($date_to)): ?>
                                            <a href="status-usulan.php" class="btn btn-primary me-2">
                                                <i class="bi bi-x-circle me-1"></i>Reset Filter
                                            </a>
                                        <?php endif; ?>
                                        <a href="penghapusan.php" class="btn btn-primary">
                                            <i class="bi bi-plus-circle me-1"></i>Ajukan Usulan Baru
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($usulan_data as $usulan): ?>
                                <?php $status_info = getStatusInfo($usulan['status_usulan']); ?>
                                <div class="col-lg-6">
                                    <div class="card border-<?php echo $status_info['class']; ?>">
                                        <a href="detail-usulan.php?id=<?php echo $usulan['id']; ?>" class="text-decoration-none">
                                            <div class="card-header bg-<?php echo $status_info['class']; ?> text-<?php echo $status_info['class'] === 'warning' ? 'dark' : 'white'; ?>">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h6 class="mb-0 fw-bold">
                                                        <i class="<?php echo $status_info['icon']; ?> me-2"></i>Usulan #<?php echo htmlspecialchars($usulan['nomor_usulan']); ?>
                                                    </h6>
                                                    <span class="badge <?php echo $status_info['badge_class']; ?>"><?php echo $status_info['text']; ?></span>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <small class="text-muted">Kategori:</small>
                                                        <p class="mb-0 fw-semibold"><?php echo htmlspecialchars($usulan['nama_jenis'] ?? 'KIB ' . $usulan['jenis_aset_id']); ?></p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <small class="text-muted">Tanggal Pengajuan:</small>
                                                        <p class="mb-0 fw-semibold"><?php echo formatDate($usulan['tanggal_usulan']); ?></p>
                                                    </div>
                                                </div>

                                                <?php if ($usulan['status_usulan'] === 'diterima'): ?>
                                                    <div class="mt-3">
                                                        <div class="progress" style="height: 8px;">
                                                            <div class="progress-bar bg-success" role="progressbar" style="width: 100%"></div>
                                                        </div>
                                                        <small class="text-success">Status: Usulan Disetujui</small>
                                                    </div>
                                                    <div class="mt-3">
                                                        <a href="download-surat.php?id=<?php echo $usulan['id']; ?>" class="btn btn-sm btn-success">
                                                            <i class="bi bi-download me-1"></i>Download Surat Persetujuan
                                                        </a>
                                                    </div>
                                                <?php elseif ($usulan['status_usulan'] === 'revisi'): ?>
                                                    <div class="mt-3">
                                                        <div class="alert alert-danger py-2 mb-2">
                                                            <small class="fw-bold">Alasan Revisi:</small><br>
                                                            <small><?php echo formatAdminNotes($usulan['id']); ?></small>
                                                        </div>
                                                        <a href="upload-tambahan.php?id=<?php echo $usulan['id']; ?>" class="btn btn-sm btn-danger">
                                                            <i class="bi bi-upload me-1"></i>Upload Dokumen Tambahan
                                                        </a>
                                                    </div>

                                                <?php else: ?>
                                                    <div class="mt-3">
                                                        <div class="progress" style="height: 8px;">
                                                            <div class="progress-bar bg-warning" role="progressbar" style="width: 60%"></div>
                                                        </div>
                                                        <small class="text-muted">Progress: 60% (Tahap Validasi Dokumen)</small>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Summary Statistics -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="bi bi-bar-chart me-2"></i>Ringkasan Usulan
                                <?php if (!empty($search_filter) || !empty($status_filter) || !empty($category_filter) || !empty($date_from) || !empty($date_to)): ?>
                                    <small class="text-muted">(dengan filter aktif)</small>
                                <?php endif; ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-md-3">
                                    <div class="stat-item">
                                        <h3 class="text-primary fw-bold"><?php echo $total_usulan; ?></h3>
                                        <p class="text-muted mb-0">Total Usulan</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="stat-item">
                                        <h3 class="text-warning fw-bold"><?php echo $status_counts['sedang_proses_validasi']; ?></h3>
                                        <p class="text-muted mb-0">Sedang Proses</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="stat-item">
                                        <h3 class="text-success fw-bold"><?php echo $status_counts['diterima']; ?></h3>
                                        <p class="text-muted mb-0">Diterima</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="stat-item">
                                        <h3 class="text-danger fw-bold"><?php echo $status_counts['revisi']; ?></h3>
                                        <p class="text-muted mb-0">Revisi</p>
                                    </div>
                                </div>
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

        // Auto-submit form when filter changes (optional - for better UX)
        document.addEventListener('DOMContentLoaded', function() {
            const filterForm = document.getElementById('filterForm');
            const filterInputs = filterForm.querySelectorAll('input, select');

            // Add change event listeners to all filter inputs
            filterInputs.forEach(function(input) {
                input.addEventListener('change', function() {
                    // Optional: Auto-submit on change for better UX
                    // filterForm.submit();
                });
            });
        });
    </script>
</body>
</html>
