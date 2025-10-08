<?php
require_once '../config/auth.php';
require_once '../config/database.php';
requireRole(['superadmin']);

// Fungsi untuk mengambil data SKPD dari database
function getSKPDList($pdo) {
    try {
        $sql = "SELECT * FROM skpd ORDER BY nama_skpd ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching SKPD list: " . $e->getMessage());
        return [];
    }
}
$skpdData = getSKPDList($pdo);

// Fungsi untuk mengambil statistik
function getSKPDStatistics($pdo) {
    try {
        $sql = "SELECT
                    COUNT(*) AS total_skpd,
                    SUM(CASE WHEN status = 'aktif' THEN 1 ELSE 0 END) AS skpd_aktif,
                    SUM(CASE WHEN status = 'nonaktif' THEN 1 ELSE 0 END) AS skpd_nonaktif
                FROM skpd";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $stats = $stmt->fetch(PDO::FETCH_ASSOC);

        $sql_users = "SELECT COUNT(*) AS total_users FROM users WHERE role = 'user' AND skpd IS NOT NULL";
        $stmt_users = $pdo->prepare($sql_users);
        $stmt_users->execute();
        $users_stats = $stmt_users->fetch(PDO::FETCH_ASSOC);

        $stats['total_users'] = $users_stats['total_users'];
        return $stats;

    } catch (PDOException $e) {
        error_log("Error fetching SKPD statistics: " . $e->getMessage());
        return ['total_skpd' => 0, 'skpd_aktif' => 0, 'skpd_nonaktif' => 0, 'total_users' => 0];
    }
}
$skpdStats = getSKPDStatistics($pdo);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPUDA JATIM - Data SKPD</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" rel="stylesheet">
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

        /* Searchable SKPD filter styles */
        .searchable-select {
            position: relative;
        }
        .searchable-select input.form-control {
            width: 100%;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
        }
        .searchable-select .dropdown-menu {
            position: absolute;
            width: 100%;
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            background-color: white;
            z-index: 1050;
            padding: 0;
            margin-top: 0.25rem;
        }
        .searchable-select .dropdown-item {
            padding: 0.5rem 1rem;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }
        .searchable-select .dropdown-item:hover,
        .searchable-select .dropdown-item.active {
            background-color: #0d6efd;
            color: white;
        }
        .searchable-select .no-results {
            padding: 0.5rem 1rem;
            color: #6c757d;
            font-style: italic;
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
                <a href="superadmin.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>
                <a href="data-skpd.php" class="list-group-item list-group-item-action active">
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
            <nav class="navbar navbar-light bg-light border-bottom sticky-top">
                <button class="btn btn-primary" id="menu-toggle">
                    <i class="bi bi-list"></i>
                </button>
            </nav>
            <div class="container-fluid">
                <div class="row mt-4 mb-3">
                    <div class="col-12 d-flex justify-content-between align-items-center">
                        <h2 class="fw-bold text-primary mb-0">Manajemen Data SKPD</h2>
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addSKPDModal">
                            <i class="bi bi-plus-circle me-2"></i>Tambah SKPD
                        </button>
                    </div>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Total SKPD</h6>
                                        <h2 class="mb-0" id="totalSKPD"><?= $skpdStats['total_skpd'] ?></h2>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-building fs-1"></i>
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
                                        <h6 class="card-title">SKPD Aktif</h6>
                                        <h2 class="mb-0" id="activeSKPD"><?= $skpdStats['skpd_aktif'] ?></h2>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-check-circle fs-1"></i>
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
                                        <h6 class="card-title">SKPD Non-Aktif</h6>
                                        <h2 class="mb-0" id="inactiveSKPD"><?= $skpdStats['skpd_nonaktif'] ?></h2>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-pause-circle fs-1"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Total User SKPD</h6>
                                        <h2 class="mb-0" id="totalUsers"><?= $skpdStats['total_users'] ?></h2>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-people fs-1"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">
                                    <i class="bi bi-funnel me-2"></i>Filter Data SKPD
                                </h5>
                            </div>
                            <div class="card-body">
                                <form method="get" action="">
                                    <div class="row g-3 align-items-end">
                                        <div class="col-md-4">
                                            <div class="searchable-select">
                                                <label class="form-label" for="skpdInput">SKPD</label>
                                                <input type="text" id="skpdInput" name="search" class="form-control" autocomplete="off" placeholder="Ketik dan pilih SKPD" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" />
                                                <div class="dropdown-menu" id="skpdDropdown" aria-labelledby="skpdInput">
                                                    <?php foreach ($skpdData as $skpd): ?>
                                                        <div class="dropdown-item" data-value="<?= htmlspecialchars($skpd['nama_skpd']) ?>"><?= htmlspecialchars($skpd['nama_skpd']) ?></div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label" for="filterStatus">Status</label>
                                            <select id="filterStatus" name="status" class="form-select">
                                                <option value="">Semua Status</option>
                                                <option value="aktif" <?= ($_GET['status'] ?? '') == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                                <option value="nonaktif" <?= ($_GET['status'] ?? '') == 'nonaktif' ? 'selected' : '' ?>>Non-Aktif</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label" for="filterJenis">Jenis SKPD</label>
                                            <select id="filterJenis" name="jenis" class="form-select">
                                                <option value="">Semua Jenis</option>
                                                <option value="sekretariat/badan/biro" <?= ($_GET['jenis'] ?? '') == 'sekretariat/badan/biro' ? 'selected' : '' ?>>Sekretariat/Badan/Biro</option>
                                                <option value="dinas" <?= ($_GET['jenis'] ?? '') == 'dinas' ? 'selected' : '' ?>>Dinas</option>
                                                <option value="instansi_pelayanan" <?= ($_GET['jenis'] ?? '') == 'instansi_pelayanan' ? 'selected' : '' ?>>Instansi Pelayanan</option>
                                            </select>
                                        </div>
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary me-2">
                                                <i class="bi bi-search me-2"></i>Filter
                                            </button>
                                            <a href="data-skpd.php" class="btn btn-outline-secondary">
                                                <i class="bi bi-arrow-clockwise me-2"></i>Reset
                                            </a>
                                        </div>
                                    </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">
                                    <i class="bi bi-table me-2"></i>Daftar SKPD
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover" id="skpdTable">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>No</th>
                                                <th>Kode SKPD</th>
                                                <th>Nama SKPD</th>
                                                <th>Jenis</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="skpdTableBody">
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
    <div class="modal fade" id="addSKPDModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-plus-circle me-2"></i>Tambah SKPD Baru
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addSKPDForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Username<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="username" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kode SKPD <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="kode_skpd" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jenis SKPD <span class="text-danger">*</span></label>
                                <select class="form-select" name="jenis_skpd" required>
                                    <option value="sekretariat/badan/biro">Sekretariat/Badan/Biro</option>
                                    <option value="dinas">Dinas</option>
                                    <option value="instansi_pelayanan">Instansi Pelayanan</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Nama SKPD <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama_skpd" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Alamat SKPD</label>
                                <textarea class="form-control" name="alamat_skpd" id="add_alamat_skpd" rows="3"></textarea>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-success" onclick="saveSKPD()">
                        <i class="bi bi-save me-2"></i>Simpan SKPD
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="viewSKPDModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-eye me-2"></i>Detail Data SKPD
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Username:</strong> <span id="view_username"></span></p>
                            <p><strong>Kode SKPD:</strong> <span id="view_kode_skpd"></span></p>
                            <p><strong>Nama SKPD:</strong> <span id="view_nama_skpd"></span></p>
                            <p><strong>Jenis SKPD:</strong> <span id="view_jenis_skpd"></span></p>
                            <p><strong>Status:</strong> <span id="view_skpd_status"></span></p>
                            <p><strong>Alamat:</strong> <span id="view_alamat_skpd"></span></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editSKPDModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title">
                        <i class="bi bi-pencil me-2"></i>Edit Data SKPD
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editSKPDForm">
                        <input type="hidden" name="id_skpd" id="edit_id_skpd">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" name="username" id="edit_username">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" id="edit_password" placeholder="Kosongkan jika tidak ingin mengubah">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kode SKPD <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="kode_skpd" id="edit_kode_skpd" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jenis SKPD <span class="text-danger">*</span></label>
                                <select class="form-select" name="jenis_skpd" id="edit_jenis_skpd" required>
                                    <option value="sekretariat/badan/biro">Sekretariat/Badan/Biro</option>
                                    <option value="dinas">Dinas</option>
                                    <option value="instansi_pelayanan">Instansi Pelayanan</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Nama SKPD <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama_skpd" id="edit_nama_skpd" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Alamat SKPD</label>
                                <textarea class="form-control" name="alamat_skpd" id="edit_alamat_skpd" rows="3"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status" id="edit_status">
                                    <option value="aktif">Aktif</option>
                                    <option value="nonaktif">Non-Aktif</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-warning" onclick="updateSKPD()">
                        <i class="bi bi-save me-2"></i>Update SKPD
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="2000" style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
            <div class="toast-header">
                <strong class="me-auto" id="toastHeader">Notifikasi</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body" id="toastBody">
                </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadSKPD();
            initializeSearchableSelect();
        });

        function showToast(message, type = 'success') {
            const toastElement = document.getElementById('liveToast');
            const toastHeader = toastElement.querySelector('.toast-header strong');
            const toastBody = toastElement.querySelector('.toast-body');

            toastElement.classList.remove('text-bg-success', 'text-bg-danger');

            if (type === 'success') {
                toastHeader.textContent = 'Berhasil';
                toastElement.classList.add('text-bg-success');
            } else if (type === 'danger') {
                toastHeader.textContent = 'Error';
                toastElement.classList.add('text-bg-danger');
            }

            toastBody.textContent = message;

            const toast = new bootstrap.Toast(toastElement);
            toast.show();
        }

        function loadSKPD() {
            // Get current URL parameters for filtering
            const urlParams = new URLSearchParams(window.location.search);
            const params = new URLSearchParams();

            if (urlParams.get('search')) params.append('search', urlParams.get('search'));
            if (urlParams.get('status')) params.append('status', urlParams.get('status'));
            if (urlParams.get('jenis')) params.append('jenis', urlParams.get('jenis'));

            const apiUrl = params.toString() ? `api/skpd/get_skpd.php?${params.toString()}` : 'api/skpd/get_skpd.php';

            fetch(apiUrl)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        displaySKPD(data.data);
                        updateStatistics(data.data);
                    } else {
                        console.error('Failed to load SKPD data:', data.message);
                        // Show empty table for filtering scenarios
                        displaySKPD([]);
                        updateStatistics([]);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    // Show empty table on error
                    displaySKPD([]);
                    updateStatistics([]);
                    showToast('Terjadi kesalahan saat mengambil data. Menampilkan data kosong.', 'danger');
                });
        }

        function initializeSearchableSelect() {
            const skpdInput = document.getElementById('skpdInput');
            const skpdDropdown = document.getElementById('skpdDropdown');
            const dropdownItems = skpdDropdown.querySelectorAll('.dropdown-item');

            // Show dropdown on input focus
            skpdInput.addEventListener('focus', function() {
                skpdDropdown.classList.add('show');
            });

            // Hide dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!skpdInput.contains(e.target) && !skpdDropdown.contains(e.target)) {
                    skpdDropdown.classList.remove('show');
                }
            });

            // Filter dropdown items based on input
            skpdInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                let hasVisibleItems = false;

                dropdownItems.forEach(item => {
                    const text = item.textContent.toLowerCase();
                    if (text.includes(searchTerm)) {
                        item.style.display = 'block';
                        hasVisibleItems = true;
                    } else {
                        item.style.display = 'none';
                    }
                });

                // Show "no results" message if no items match
                let noResultsMsg = skpdDropdown.querySelector('.no-results');
                if (!hasVisibleItems && searchTerm.length > 0) {
                    if (!noResultsMsg) {
                        noResultsMsg = document.createElement('div');
                        noResultsMsg.className = 'no-results';
                        noResultsMsg.textContent = 'Tidak ada hasil yang ditemukan';
                        skpdDropdown.appendChild(noResultsMsg);
                    }
                    noResultsMsg.style.display = 'block';
                } else if (noResultsMsg) {
                    noResultsMsg.style.display = 'none';
                }

                skpdDropdown.classList.add('show');
            });

            // Handle item selection
            dropdownItems.forEach(item => {
                item.addEventListener('click', function() {
                    skpdInput.value = this.textContent;
                    skpdDropdown.classList.remove('show');
                });
            });
        }

        function displaySKPD(skpdData) {
            const tbody = document.getElementById('skpdTableBody');
            tbody.innerHTML = '';
            
            if (skpdData.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" class="text-center">Tidak ada data SKPD yang ditemukan.</td></tr>`;
                return;
            }

            skpdData.forEach((skpd, index) => {
                const row = `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${skpd.kode_skpd}</td>
                        <td>${skpd.nama_skpd}</td>
                        <td><span class="badge bg-info">${skpd.jenis_skpd}</span></td>
                        <td><span class="badge ${skpd.status === 'aktif' ? 'bg-success' : 'bg-danger'}">${skpd.status}</span></td>
                        <td>
                            <div class="btn-group" role="group">
                                <button class="btn btn-sm btn-primary" onclick="viewSKPD(${skpd.id})" title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-warning" onclick="editSKPD(${skpd.id})" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-info" onclick="resetPasswordSKPD(${skpd.id})" title="Reset Password">
                                    <i class="bi bi-key"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteSKPD(${skpd.id})" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        }

        function updateStatistics(skpdData) {
            const total = skpdData.length;
            const active = skpdData.filter(s => s.status === 'aktif').length;
            const inactive = skpdData.filter(s => s.status === 'nonaktif').length;
            
            document.getElementById('totalSKPD').textContent = total;
            document.getElementById('activeSKPD').textContent = active;
            document.getElementById('inactiveSKPD').textContent = inactive;
        }
        
        function saveSKPD() {
            const form = document.getElementById('addSKPDForm');
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }
            
            const formData = new FormData(form);

            fetch('api/skpd/add_skpd.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    const modal = bootstrap.Modal.getInstance(document.getElementById('addSKPDModal'));
                    if (modal) modal.hide();
                    form.reset();
                    loadSKPD();
                } else {
                    showToast(data.message, 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Terjadi kesalahan saat menambahkan SKPD.', 'danger');
            });
        }

        function updateSKPD() {
            const form = document.getElementById('editSKPDForm');
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }
            
            const formData = new FormData(form);

            fetch('api/skpd/update_skpd.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    const modal = bootstrap.Modal.getInstance(document.getElementById('editSKPDModal'));
                    if (modal) modal.hide();
                    loadSKPD();
                } else {
                    showToast(data.message, 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Terjadi kesalahan saat memperbarui SKPD.', 'danger');
            });
        }

        function deleteSKPD(id) {
            if (confirm('Apakah Anda yakin ingin menghapus SKPD ini? Tindakan ini tidak dapat dibatalkan.')) {
                const formData = new FormData();
                formData.append('id_skpd', id);

                fetch('api/skpd/delete_skpd.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        loadSKPD();
                    } else {
                        showToast(data.message, 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Terjadi kesalahan saat menghapus SKPD.', 'danger');
                });
            }
        }

        function viewSKPD(id) {
            fetch(`api/skpd/get_skpd_by_id.php?id=${id}`)
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        const skpd = data.data;
                        document.getElementById('view_kode_skpd').textContent = skpd.kode_skpd;
                        document.getElementById('view_nama_skpd').textContent = skpd.nama_skpd;
                        document.getElementById('view_jenis_skpd').textContent = skpd.jenis_skpd;
                        document.getElementById('view_skpd_status').textContent = skpd.status;
                        document.getElementById('view_alamat_skpd').textContent = skpd.alamat || '-';
                        document.getElementById('view_username').textContent = skpd.username || '-';
                        
                        const modal = new bootstrap.Modal(document.getElementById('viewSKPDModal'));
                        modal.show();
                    } else {
                        showToast('Gagal memuat detail SKPD.', 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Terjadi kesalahan saat mengambil data.', 'danger');
                });
        }

        function editSKPD(id) {
            fetch(`api/skpd/get_skpd_by_id.php?id=${id}`)
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        const skpd = data.data;
                        document.getElementById('edit_id_skpd').value = skpd.id;
                        document.getElementById('edit_kode_skpd').value = skpd.kode_skpd;
                        document.getElementById('edit_nama_skpd').value = skpd.nama_skpd;
                        document.getElementById('edit_jenis_skpd').value = skpd.jenis_skpd;
                        document.getElementById('edit_alamat_skpd').value = skpd.alamat || '';
                        document.getElementById('edit_status').value = skpd.status;
                        document.getElementById('edit_username').value = skpd.username || '';
                        document.getElementById('edit_password').value = ''; // Selalu kosongkan password field

                        const modal = new bootstrap.Modal(document.getElementById('editSKPDModal'));
                        modal.show();
                    } else {
                        showToast('Gagal memuat data SKPD.', 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Terjadi kesalahan saat mengambil data.', 'danger');
                });
        }
        
        function resetPasswordSKPD(id) {
            if (confirm('Apakah Anda yakin ingin mereset password akun SKPD ini?')) {
                const formData = new FormData();
                formData.append('id_skpd', id);

                fetch('api/skpd/reset_password.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        loadSKPD();
                    } else {
                        showToast(data.message, 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Terjadi kesalahan saat mereset password.', 'danger');
                });
            }
        }

        // Remove old applyFilter function and event listener as we now use form submission
        
        // JavaScript untuk fungsionalitas sidebar
        const wrapper = document.getElementById("wrapper");
        const menuToggle = document.getElementById("menu-toggle");

        if (menuToggle) {
            menuToggle.addEventListener("click", function(e) {
                e.preventDefault();
                wrapper.classList.toggle("toggled");
            });
        }
    </script>
</body>
</html>