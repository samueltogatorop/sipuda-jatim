<?php
require_once 'config/auth.php';
require_once 'config/database.php';
requireLogin(); // Require login for all users

// If admin or superadmin tries to access user page, redirect to their dashboard
if (in_array(getUserRole(), ['admin', 'superadmin'])) {
    redirectBasedOnRole();
}

// Get all active templates
try {
    $stmt = $pdo->query("SELECT dt.*, u.username as uploader_name FROM document_templates dt LEFT JOIN users u ON dt.uploaded_by = u.id WHERE dt.status = 'aktif' ORDER BY dt.kib_type, dt.created_at DESC");
    $templates = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $templates = [];
    $error = "Error mengambil data template: " . $e->getMessage();
}

// Group templates by KIB type and sub_type
$grouped_templates = [];
foreach ($templates as $template) {
    if ($template['kib_type'] === 'B') {
        // For KIB B, use sub_type to differentiate
        if ($template['sub_type'] === 'kendaraan') {
            $grouped_templates['B_kendaraan'][] = $template;
        } elseif ($template['sub_type'] === 'selain_kendaraan') {
            $grouped_templates['B_selain_kendaraan'][] = $template;
        } else {
            // Fallback for old templates without sub_type
            if (stripos($template['document_name'], 'kendaraan') !== false || stripos($template['document_name'], 'motor') !== false) {
                $grouped_templates['B_kendaraan'][] = $template;
            } else {
                $grouped_templates['B_selain_kendaraan'][] = $template;
            }
        }
    } else {
        // For other KIB types, use the kib_type directly
        $grouped_templates[$template['kib_type']][] = $template;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPUDA JATIM - Template Dokumen</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .template-card {
            transition: all 0.3s ease;
        }
        .template-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

    </style>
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
                                    <a class="nav-link" href="proses.php">Proses</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="status-usulan.php">Daftar Usulan</a>
                                </li>

                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle text-success" href="#" role="button" data-bs-toggle="dropdown">
<i class="bi bi-person-circle me-1"></i><?= htmlspecialchars(strlen(getUserName()) > 25 ? substr(getUserName(), 0, 25) . '...' : getUserName()) ?>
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

    <!-- Main Content -->
    <section class="py-5">
        <div class="container">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="penghapusan.php" class="text-decoration-none">Pra Usulan</a></li>
                    <li class="breadcrumb-item"><a href="daftar-barang.php" class="text-decoration-none">Daftar Barang Milik Daerah</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Template Dokumen</li>
                </ol>
            </nav>

            <!-- Page Header -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="page-header text-center">
                        <div class="page-icon mb-3">
                            <i class="bi bi-file-earmark-text text-primary fs-1"></i>
                        </div>
                        <h1 class="fw-bold text-primary mb-2">Template Dokumen</h1>
                        <p class="text-muted">Download template dokumen yang diperlukan untuk proses usulan penghapusan aset</p>
                    </div>
                </div>
            </div>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i><?php echo htmlspecialchars($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Templates List -->
            <div class="card">
                <div class="card-header bg-primary">
                    <h5 class="mb-0 text-white">
                        <i class="bi bi-file-earmark-text me-2"></i>Daftar Template Dokumen
                    </h5>
                </div>
                <div class="card-body">
                    <?php
                    $kib_types = [
                        'B_kendaraan' => 'KIB B - Peralatan & Mesin (Kendaraan Bermotor)',
                        'B_selain_kendaraan' => 'KIB B - Peralatan & Mesin (Selain Kendaraan Bermotor)',
                        'C & D' => 'KIB C & D - Bangunan, Jalan, Jembatan dan Irigasi',
                        'E' => 'KIB E - Hewan Ternak Mati',
                        'F' => 'KIB F - KDP & ATB',
                        'Persediaan' => 'Persediaan - Obat-obatan & Barang Medis'
                    ];

                    foreach ($kib_types as $kib_code => $kib_name):
                        $templates_for_kib = $grouped_templates[$kib_code] ?? [];
                    ?>
                        <div class="mb-4">
                            <h6 class="fw-bold text-primary mb-3">
                                <i class="bi bi-folder me-2"></i><?php echo htmlspecialchars($kib_name); ?>
                                <span class="badge bg-secondary ms-2"><?php echo count($templates_for_kib); ?> template</span>
                            </h6>

                            <?php if (empty($templates_for_kib)): ?>
                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle me-2"></i>Belum ada template untuk <?php echo htmlspecialchars($kib_name); ?>.
                                </div>
                            <?php else: ?>
                                <div class="row g-3">
                                    <?php foreach ($templates_for_kib as $template): ?>
                                        <div class="col-md-6 col-lg-4">
                                            <div class="card template-card h-100">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                                        <h6 class="card-title mb-1"><?php echo htmlspecialchars($template['document_name']); ?></h6>
                                                    </div>
                                                    <?php if (!empty($template['description'])): ?>
                                                        <p class="card-text text-muted small mb-2"><?php echo htmlspecialchars($template['description']); ?></p>
                                                    <?php endif; ?>
                                                    <div class="mb-2">
                                                        <small class="text-muted">
                                                            <i class="bi bi-person me-1"></i><?php echo htmlspecialchars($template['uploader_name'] ?? 'Unknown'); ?><br>
                                                            <i class="bi bi-calendar me-1"></i><?php echo date('d-m-Y H:i', strtotime($template['created_at'])); ?><br>
                                                            <i class="bi bi-file-earmark me-1"></i><?php echo number_format($template['file_size'] / 1024, 1); ?> KB
                                                        </small>
                                                    </div>
                                                    <div class="d-flex gap-1">
<?php
$cleanPath = str_replace('../', '', $template['file_path']);
if (strpos($cleanPath, 'uploads/') !== 0 && strpos($cleanPath, 'templates/') !== 0) {
    $cleanPath = 'uploads/' . $cleanPath;
}
?>
<a href="download_file.php?path=<?php echo urlencode($cleanPath); ?>&action=download" class="btn btn-sm btn-primary w-100">
    <i class="bi bi-download me-1"></i>Download
</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
