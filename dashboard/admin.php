<?php
require_once '../config/auth.php';
require_once '../config/database.php';
requireRole(['admin', 'superadmin']);

// Get user information from session
$user_name = isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Admin';
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : 'admin';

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

// Query for recent activities
try {
    $stmt = $pdo->query("SELECT
        u.nomor_usulan,
        u.tanggal_usulan,
        u.updated_at,
        u.status_usulan,
        s.nama_skpd
        FROM usulan_penghapusan u
        LEFT JOIN skpd s ON u.skpd_id = s.id
        ORDER BY u.updated_at DESC, u.tanggal_usulan DESC
        LIMIT 10");
    $recent_activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error fetching recent activities: " . $e->getMessage());
    $recent_activities = [];
}

// Query for usulan per SKPD chart data
try {
    $stmt = $pdo->query("SELECT
        s.nama_skpd,
        COUNT(u.id) as jumlah_usulan
        FROM skpd s
        LEFT JOIN usulan_penghapusan u ON s.id = u.skpd_id
        GROUP BY s.id, s.nama_skpd
        ORDER BY jumlah_usulan DESC
        LIMIT 10");
    $skpd_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error fetching SKPD data: " . $e->getMessage());
    $skpd_data = [];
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

$skpd_labels = [];
$skpd_counts = [];
foreach ($skpd_data as $skpd) {
    $skpd_labels[] = $skpd['nama_skpd'];
    $skpd_counts[] = (int)$skpd['jumlah_usulan'];
}
?>
<script id="skpd-data" type="application/json">
{
    "labels": <?php echo json_encode($skpd_labels); ?>,
    "counts": <?php echo json_encode($skpd_counts); ?>
}
</script>
<?php
// Debug output for chart data
error_log('DEBUG: SKPD Labels: ' . print_r($skpd_labels, true));
error_log('DEBUG: SKPD Counts: ' . print_r($skpd_counts, true));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPUDA JATIM - Dashboard Admin</title>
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
        }
        #chartUsulanSKPD {
            width: 100% !important;
            height: 300px !important;
            display: block !important;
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
                <a href="admin.php" class="list-group-item list-group-item-action active">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>
                <a href="daftar-pra-usulan.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-list-check me-2"></i>Daftar Pra Usulan
                </a>
                <a href="proses-usulan-admin.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-gear me-2"></i>Proses Usulan
                </a>
                <a href="laporan-admin.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-graph-up me-2"></i>Laporan
                </a>
            </div>
            <div class="sidebar-footer">
                <div class="text-white">
                    <i class="bi bi-person-circle me-1"></i><?php echo htmlspecialchars($user_name); ?>
                    <br><small class="text-white-50"><?php echo htmlspecialchars(ucfirst($user_role)); ?></small>
                </div>
                <a href="../logout.php" class="btn btn-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
        <div id="page-content-wrapper">
            <nav class="navbar navbar-light bg-light border-bottom sticky-top">
                <button class="btn btn-primary" id="menu-toggle">
                    <i class="bi bi-list"></i>
                </button>
            </nav>
            <div class="container-fluid">
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="alert alert-warning">
                            <h4><i class="bi bi-check-circle me-2"></i>Selamat Datang, Admin!</h4>
                            <p class="mb-0">Anda dapat mengelola usulan dan verifikasi dokumen penghapusan aset.</p>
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
                                        <i class="bi bi-x-circle fs-1"></i>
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
                                        <i class="bi bi-clock fs-1"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row g-4 mb-4">
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <h6 class="mb-0">
                                    <i class="bi bi-bar-chart me-3"></i>Usulan per SKPD
                                </h6>
                            </div>
                            <div class="card-body">
                                <canvas id="chartUsulanSKPD" width="400" height="200" style="border:1px solid #ccc;"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header bg-warning text-dark">
                                <h6 class="mb-0">
                                    <i class="bi bi-exclamation-circle me-2"></i>Pengumuman Penting
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-warning mb-3">
                                    <small><strong><?php echo htmlspecialchars($stats['pending_verifications']); ?></strong> usulan belum diperiksa dan diverifikasi.</small>
                                </div>
                                <div class="alert alert-danger mb-0">
                                    <small>Mohon segera lakukan pengecekan dokumen untuk mempercepat proses penghapusan aset dan prioritaskan usulan yang sudah melebihi <strong>30 hari</strong> sejak diajukan. Saat ini ada <strong><?php echo htmlspecialchars($stats['overdue_usulan']); ?></strong> usulan yang sudah melewati batas waktu tersebut.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-secondary text-white">
                                <h5 class="mb-0">
                                    <i class="bi bi-clock-history me-2"></i>Aktivitas Terbaru
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Waktu</th>
                                                <th>SKPD</th>
                                                <th>Nomor Usulan</th>
                                                <th>Aktivitas</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($recent_activities)): ?>
                                            <tr>
                                                <td colspan="6" class="text-center text-muted">Belum ada aktivitas terbaru</td>
                                            </tr>
                                            <?php else: ?>
                                                <?php foreach ($recent_activities as $activity): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars(date('d-m-Y H:i', strtotime($activity['updated_at']))); ?> WIB</td>
                                                    <td><?php echo htmlspecialchars($activity['nama_skpd'] ?? 'N/A'); ?></td>
                                                    <td><?php echo htmlspecialchars($activity['nomor_usulan']); ?></td>
                                                    <td>
                                                        <?php
                                                        $status_text = '';
                                                        switch ($activity['status_usulan']) {
                                                            case 'diterima':
                                                                $status_text = 'Dokumen diverifikasi';
                                                                break;
                                                            case 'revisi':
                                                                $status_text = 'Dokumen perlu revisi';
                                                                break;
                                                            case 'sedang_proses_validasi':
                                                                $status_text = 'Menunggu verifikasi';
                                                                break;
                                                            default:
                                                                $status_text = 'Status tidak diketahui';
                                                        }
                                                        echo htmlspecialchars($status_text);
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        $badge_class = '';
                                                        switch ($activity['status_usulan']) {
                                                            case 'diterima':
                                                                $badge_class = 'bg-success';
                                                                break;
                                                            case 'revisi':
                                                                $badge_class = 'bg-danger';
                                                                break;
                                                            case 'sedang_proses_validasi':
                                                                $badge_class = 'bg-warning';
                                                                break;
                                                            default:
                                                                $badge_class = 'bg-secondary';
                                                        }
                                                        ?>
                                                        <span class="badge <?php echo $badge_class; ?>">
                                                            <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $activity['status_usulan']))); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-sm btn-primary" onclick="verifyDocument('<?php echo htmlspecialchars($activity['nomor_usulan']); ?>')">
                                                            <i class="bi bi-eye"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        function verifyDocument(nomorUsulan) {
            window.location.href = `verifikasi-usulan.php?nomor=${nomorUsulan}`;
        }

        document.addEventListener('DOMContentLoaded', function () {
            // Fungsionalitas sidebar
            document.getElementById("menu-toggle").addEventListener("click", function(e) {
                e.preventDefault();
                document.getElementById("wrapper").classList.toggle("toggled");
            });

            try {
                // Bar chart for usulan per SKPD
                const ctxBar = document.getElementById('chartUsulanSKPD').getContext('2d');
                const skpdDataScript = document.getElementById('skpd-data');
                const skpdData = JSON.parse(skpdDataScript.textContent);
                const skpdLabels = skpdData.labels;
                const skpdCounts = skpdData.counts;

                if (skpdLabels.length === 0 || skpdCounts.length === 0) {
                    console.warn('SKPD data arrays are empty. Using placeholder data.');
                }

                new Chart(ctxBar, {
                    type: 'bar',
                    data: {
                        labels: skpdLabels.length ? skpdLabels : ['Test A', 'Test B', 'Test C'],
                        datasets: [{
                            label: 'Jumlah Usulan',
                            data: skpdCounts.length ? skpdCounts : [5, 10, 3],
                            backgroundColor: [
                                'rgba(54, 162, 235, 0.8)',
                                'rgba(255, 99, 132, 0.8)',
                                'rgba(255, 205, 86, 0.8)',
                                'rgba(75, 192, 192, 0.8)',
                                'rgba(153, 102, 255, 0.8)',
                                'rgba(255, 159, 64, 0.8)',
                                'rgba(201, 203, 207, 0.8)',
                                'rgba(100, 149, 237, 0.8)',
                                'rgba(60, 179, 113, 0.8)',
                                'rgba(238, 130, 238, 0.8)'
                            ].slice(0, skpdLabels.length || 3)
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            } catch (error) {
                console.error('Error initializing chart:', error);
            }
        });
    </script>
</body>
</html>