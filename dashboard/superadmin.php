<?php
require_once '../config/auth.php';
require_once '../config/database.php';
requireRole(['superadmin']);

// Query to get dynamic counts for the cards
try {
    $stmt = $pdo->query("SELECT
        COUNT(CASE WHEN status_usulan = 'diterima' THEN 1 END) as diterima,
        COUNT(CASE WHEN status_usulan = 'revisi' THEN 1 END) as revisi,
        COUNT(CASE WHEN status_usulan = 'sedang_proses_validasi' THEN 1 END) as proses_berjalan,
        COUNT(*) as total_masuk
        FROM usulan_penghapusan");
    $counts = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error fetching usulan counts: " . $e->getMessage());
    $counts = ['diterima' => 0, 'revisi' => 0, 'proses_berjalan' => 0, 'total_masuk' => 0];
}

// Query for pending verifications and overdue usulan
try {
    $stmt = $pdo->query("SELECT
        COUNT(CASE WHEN status_usulan = 'sedang_proses_validasi' THEN 1 END) as pending_verifications,
        COUNT(CASE WHEN DATEDIFF(CURDATE(), tanggal_usulan) > 30 AND status_usulan = 'sedang_proses_validasi' THEN 1 END) as overdue_usulan
        FROM usulan_penghapusan");
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error fetching stats: " . $e->getMessage());
    $stats = ['pending_verifications' => 0, 'overdue_usulan' => 0];
}

// Query for admin monitoring data
try {
    $stmt = $pdo->query("SELECT
        u.username,
        u.skpd,
        COUNT(up.id) as verified_count
        FROM users u
        LEFT JOIN usulan_penghapusan up ON u.id = up.admin_verifikator
        WHERE u.role = 'admin' AND u.status = 'aktif'
        GROUP BY u.id, u.username, u.skpd
        ORDER BY verified_count DESC");
    $adminStats = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error fetching admin stats: " . $e->getMessage());
    $adminStats = [];
}

// Query for document verification table data
try {
    $stmt = $pdo->query("SELECT
        up.nomor_usulan,
        s.nama_skpd,
        ja.nama_jenis as jenis_aset,
        up.status_usulan,
        u.username as admin_verifikator,
        up.tanggal_usulan
        FROM usulan_penghapusan up
        LEFT JOIN skpd s ON up.skpd_id = s.id
        LEFT JOIN jenis_aset ja ON up.jenis_aset_id = ja.kode_jenis
        LEFT JOIN users u ON up.admin_verifikator = u.id
        ORDER BY up.tanggal_usulan DESC");
    $usulanData = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error fetching usulan data: " . $e->getMessage());
    $usulanData = [];
}

// Helper function to get status badge
function getStatusBadge($status) {
    switch ($status) {
        case 'diterima':
            return '<span class="badge bg-success">Diterima</span>';
        case 'revisi':
            return '<span class="badge bg-danger">Revisi</span>';
        case 'sedang_proses_validasi':
            return '<span class="badge bg-warning">Proses</span>';

        default:
            return '<span class="badge bg-secondary">Unknown</span>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPUDA JATIM - Dashboard Superadmin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/chart.js/3.9.1/chart.min.css" rel="stylesheet">
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            background-color: #f8f9fa;
        }
        #wrapper {
            display: flex;
            transition: all 0.3s ease;
        }
        #sidebar-wrapper {
            min-width: 250px;
            max-width: 250px;
            background-color: #0d6efd;
            color: white;
            transition: all 0.3s ease;
            position: fixed;
            height: 100%;
            z-index: 1000;
        }
        #wrapper.toggled #sidebar-wrapper {
            margin-left: -250px;
        }
        #page-content-wrapper {
            flex-grow: 1;
            margin-left: 250px;
            transition: all 0.3s ease;
            padding: 20px;
        }
        #wrapper.toggled #page-content-wrapper {
            margin-left: 0;
        }
        .sidebar-heading {
            padding: 20px 15px;
            font-size: 1.2rem;
            font-weight: bold;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
        }
        .sidebar-heading .btn-toggle {
            color: white;
        }
        .sidebar-list .list-group-item {
            background-color: transparent;
            color: white;
            border: none;
            padding: 15px 20px;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
        }
        .sidebar-list .list-group-item:hover,
        .sidebar-list .list-group-item.active {
            background-color: rgba(255, 255, 255, 0.2);
            font-weight: bold;
        }
        .sidebar-list .list-group-item i {
            font-size: 1.2rem;
            width: 30px;
        }
        .sidebar-footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.9rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .sidebar-footer a {
            color: white;
            text-decoration: none;
        }
        @media (max-width: 992px) {
            #sidebar-wrapper {
                margin-left: -250px;
            }
            #wrapper.toggled #sidebar-wrapper {
                margin-left: 0;
            }
            #page-content-wrapper {
                margin-left: 0;
            }
            #wrapper.toggled #page-content-wrapper {
                margin-left: 250px;
            }
        }
    </style>
</head>
<body>
    <div class="d-flex" id="wrapper">
        <div id="sidebar-wrapper">
            <div class="sidebar-heading">
                <i class="bi bi-building me-2"></i>SIPUDA JATIM
            </div>
            <div class="list-group list-group-flush sidebar-list">
                <a href="superadmin.php" class="list-group-item list-group-item-action active">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>
                <a href="data-skpd.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-building me-2"></i>Data SKPD
                </a>
                <a href="data-admin.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-people me-2"></i>Data Admin
                </a>
                <a href="manage-templates.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-file-earmark-text me-2"></i>Kelola Template
                </a>
                <a href="pra-usulan.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-file-earmark-text me-2"></i>Pra Usulan
                </a>
                <a href="proses-usulan.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-gear me-2"></i>Proses Usulan
                </a>
                <a href="laporan.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-graph-up me-2"></i>Laporan
                </a>
            </div>
            <div class="sidebar-footer">
                <div class="text-white">
                    <i class="bi bi-person-circle me-1"></i>Superadmin
                </div>
                <a href="../logout.php" class="btn btn-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom sticky-top">
                <button class="btn btn-primary" id="menu-toggle">
                    <i class="bi bi-list"></i>
                </button>
            </nav>
            <div class="container-fluid">
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="alert alert-success">
                            <h4><i class="bi bi-check-circle me-2"></i>Selamat Datang, Superadmin!</h4>
                            <p class="mb-0">Anda memiliki akses penuh ke semua fitur sistem SIPUDA JATIM.</p>
                        </div>
                    </div>
                </div>
                <div class="row g-4 mb-4">
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Total Pra Usulan Masuk</h6>
                                        <h2 class="mb-0"><?php echo htmlspecialchars($counts['total_masuk']); ?></h2>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-file-earmark-plus fs-1"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Usulan Diterima</h6>
                                        <h2 class="mb-0"><?php echo htmlspecialchars($counts['diterima']); ?></h2>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-check-circle fs-1"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-danger text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Usulan Revisi</h6>
                                        <h2 class="mb-0"><?php echo htmlspecialchars($counts['revisi']); ?></h2>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-clock fs-1"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Proses Berjalan</h6>
                                        <h2 class="mb-0"><?php echo htmlspecialchars($counts['proses_berjalan']); ?></h2>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-x-circle fs-1"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h5 class="mb">
                                    <i class="bi bi-table me-2"></i>Tabel Verifikasi Dokumen
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>SKPD</th>
                                                <th>Nomor Usulan</th>
                                                <th>Jenis Aset</th>
                                                <th>Admin Verifikator</th>
                                                <th>Status</th>
                                                <th>Tanggal</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($usulanData)): ?>
                                                <tr>
                                                    <td colspan="8" class="text-center">Tidak ada data usulan ditemukan.</td>
                                                </tr>
                                            <?php else: ?>
                                                <?php foreach ($usulanData as $index => $usulan): ?>
                                                    <tr>
                                                        <td><?php echo $index + 1; ?></td>
                                                        <td><?php echo htmlspecialchars($usulan['nama_skpd'] ?? '-'); ?></td>
                                                        <td><?php echo htmlspecialchars($usulan['nomor_usulan']); ?></td>
                                                        <td><?php echo htmlspecialchars($usulan['jenis_aset'] ?? '-'); ?></td>
                                                        <td><?php echo htmlspecialchars($usulan['admin_verifikator'] ?? '-'); ?></td>
                                                        <td><?php echo getStatusBadge($usulan['status_usulan']); ?></td>
                                                        <td><?php echo htmlspecialchars(date('d-m-Y', strtotime($usulan['tanggal_usulan']))); ?></td>
                                                        <td><button class="btn btn-sm btn-primary" onclick="viewDetail('<?php echo htmlspecialchars($usulan['nomor_usulan']); ?>')"><i class="bi bi-eye"></i></button></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card mb-4">
                            <div class="card-header bg-warning text-dark">
                                <h6 class="mb-0">
                                    <i class="bi bi-exclamation-triangle me-2"></i>Pengumuman Penting
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-warning mb-3">
                                    <small><strong><?php echo htmlspecialchars($stats['pending_verifications']); ?> usulan</strong> belum diproses dan memerlukan verifikasi segera.</small>
                                </div>
                                <div class="alert alert-danger mb-3">
                                    <small><strong><?php echo htmlspecialchars($stats['overdue_usulan']); ?> usulan</strong> sudah melebihi 30 hari sejak diajukan.</small>
                                </div>
                                <div class="alert alert-info mb-0">
                                    <small>Mohon segera lakukan pengecekan dokumen untuk mempercepat proses.</small>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <h6 class="mb-0">
                                    <i class="bi bi-graph-up me-2"></i>Monitoring Admin
                                </h6>
                            </div>
                            <div class="card-body">
                                <?php if (empty($adminStats)): ?>
                                    <div class="text-center text-muted">
                                        <i class="bi bi-info-circle fs-4 mb-2"></i>
                                        <p class="mb-0">Belum ada data verifikasi admin</p>
                                    </div>
                                <?php else: ?>
                                    <?php
                                    $maxCount = max(array_column($adminStats, 'verified_count'));
                                    $colors = ['bg-success', 'bg-warning', 'bg-info', 'bg-primary', 'bg-secondary'];
                                    $colorIndex = 0;
                                    ?>
                                    <?php foreach ($adminStats as $admin): ?>
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between">
                                                <span><?php echo htmlspecialchars($admin['username']); ?> (<?php echo htmlspecialchars($admin['skpd']); ?>)</span>
                                                <span class="badge <?php echo $colors[$colorIndex % count($colors)]; ?>"><?php echo htmlspecialchars($admin['verified_count']); ?> usulan</span>
                                            </div>
                                            <div class="progress mt-1">
                                                <?php
                                                $percentage = $maxCount > 0 ? ($admin['verified_count'] / $maxCount) * 100 : 0;
                                                ?>
                                                <div class="progress-bar <?php echo $colors[$colorIndex % count($colors)]; ?>" style="width: <?php echo $percentage; ?>%"></div>
                                            </div>
                                        </div>
                                        <?php $colorIndex++; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chart.js/3.9.1/chart.min.js"></script>
    <script>
        document.getElementById("menu-toggle").addEventListener("click", function(e) {
            e.preventDefault();
            document.getElementById("wrapper").classList.toggle("toggled");
        });
    
        function viewDetail(nomorUsulan) {
            window.location.href = `verifikasi-usulan-superadmin.php?nomor=${nomorUsulan}`;
        }
    
        function downloadMassal() {
            alert('Fitur download massal dokumen akan segera tersedia');
        }
    
        function laporanOtomatis() {
            window.location.href = 'laporan.php';
        }
    </script>
</body>
</html>