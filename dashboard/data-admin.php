<?php
require_once '../config/auth.php';
require_once '../config/database.php';
requireRole(['superadmin']);

// Fungsi untuk mengambil data admin dari database dengan filter
function getAdminUsers($pdo, $filters = []) {
    try {
        $sql = "SELECT
                    u.id,
                    u.username,
                    u.role,
                    u.skpd,
                    u.status,
                    u.updated_at AS last_login,
                    COUNT(up.admin_verifikator) AS usulan_diverifikasi
                FROM
                    users u
                LEFT JOIN
                    usulan_penghapusan up ON u.id = up.admin_verifikator
                WHERE
                    u.role IN ('admin', 'superadmin')";

        $params = [];

        // Tambahkan kondisi WHERE berdasarkan filter
        if (!empty($filters['search'])) {
            $sql .= " AND u.username LIKE ?";
            $params[] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['status'])) {
            $sql .= " AND u.status = ?";
            $params[] = $filters['status'];
        }

        if (!empty($filters['role'])) {
            $sql .= " AND u.role = ?";
            $params[] = $filters['role'];
        }

        $sql .= " GROUP BY
                    u.id, u.username, u.role, u.skpd, u.status, u.updated_at
                ORDER BY
                    u.role DESC, u.username ASC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        // error_log("Error fetching admin users: " . $e->getMessage());
        return [];
    }
}

// Handle filter parameters from GET request
$filters = [];
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $filters['search'] = $_GET['search'];
}
if (isset($_GET['status']) && !empty($_GET['status'])) {
    $filters['status'] = $_GET['status'];
}
if (isset($_GET['role']) && !empty($_GET['role'])) {
    $filters['role'] = $_GET['role'];
}

// Mengambil data admin dari database dengan filter
$adminUsers = getAdminUsers($pdo, $filters);

// Mengambil data admin tanpa filter untuk dropdown searchable
$allAdminUsers = getAdminUsers($pdo);

// Fungsi untuk mengambil statistik
function getAdminStatistics($pdo) {
    try {
        $sql = "SELECT
                    COUNT(*) AS total_admin,
                    SUM(CASE WHEN status = 'aktif' THEN 1 ELSE 0 END) AS admin_aktif,
                    SUM(CASE WHEN status = 'nonaktif' THEN 1 ELSE 0 END) AS admin_nonaktif
                FROM users
                WHERE role IN ('admin', 'superadmin')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $stats = $stmt->fetch(PDO::FETCH_ASSOC);

        $sql_usulan = "SELECT COUNT(*) AS total_usulan_diverifikasi FROM usulan_penghapusan WHERE admin_verifikator IS NOT NULL";
        $stmt_usulan = $pdo->prepare($sql_usulan);
        $stmt_usulan->execute();
        $usulan_stats = $stmt_usulan->fetch(PDO::FETCH_ASSOC);

        $stats['usulan_diverifikasi'] = $usulan_stats['total_usulan_diverifikasi'];
        return $stats;

    } catch (PDOException $e) {
        // error_log("Error fetching admin statistics: " . $e->getMessage());
        return ['total_admin' => 0, 'admin_aktif' => 0, 'admin_nonaktif' => 0, 'usulan_diverifikasi' => 0];
    }
}
$adminStats = getAdminStatistics($pdo);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPUDA JATIM - Data Admin</title>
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

        /* Searchable admin filter styles */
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
                <a href="data-skpd.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-building me-2"></i>Data SKPD
                </a>
                <a href="data-admin.php" class="list-group-item list-group-item-action active">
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
                        <h2 class="fw-bold text-primary mb-0">Manajemen Data Admin</h2>
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addAdminModal">
                            <i class="bi bi-plus-circle me-2"></i>Tambah Admin
                        </button>
                    </div>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Total Admin</h6>
                                        <h2 class="mb-0" id="totalAdminCount"><?= $adminStats['total_admin'] ?></h2>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-people fs-1"></i>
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
                                        <h6 class="card-title">Admin Aktif</h6>
                                        <h2 class="mb-0" id="activeAdminCount"><?= $adminStats['admin_aktif'] ?></h2>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-person-check fs-1"></i>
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
                                        <h6 class="card-title">Admin Non-Aktif</h6>
                                        <h2 class="mb-0" id="inactiveAdminCount"><?= $adminStats['admin_nonaktif'] ?></h2>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-person-x fs-1"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Usulan Diverifikasi</h6>
                                        <h2 class="mb-0" id="verifiedUsulanCount"><?= $adminStats['usulan_diverifikasi'] ?></h2>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-file-check fs-1"></i>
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
                                    <i class="bi bi-funnel me-2"></i>Filter Data Admin
                                </h5>
                            </div>
                            <div class="card-body">
                                <form method="get" action="">
                                    <div class="row g-3 align-items-end">
                                        <div class="col-md-4">
                                            <div class="searchable-select">
                                                <label class="form-label" for="searchAdmin">Username Admin</label>
                                                <input type="text" id="searchAdmin" name="search" class="form-control" autocomplete="off" placeholder="Ketik dan pilih admin" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" />
                                                <div class="dropdown-menu" id="adminDropdown" aria-labelledby="searchAdmin">
                                                    <?php foreach ($allAdminUsers as $admin): ?>
                                                        <div class="dropdown-item" data-value="<?= htmlspecialchars($admin['username']) ?>"><?= htmlspecialchars($admin['username']) ?></div>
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
                                            <label class="form-label" for="filterRole">Role</label>
                                            <select id="filterRole" name="role" class="form-select">
                                                <option value="">Semua Role</option>
                                                <option value="admin" <?= ($_GET['role'] ?? '') == 'admin' ? 'selected' : '' ?>>Admin</option>
                                                <option value="superadmin" <?= ($_GET['role'] ?? '') == 'superadmin' ? 'selected' : '' ?>>Superadmin</option>
                                            </select>
                                        </div>
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary me-2">
                                                <i class="bi bi-search me-2"></i>Filter
                                            </button>
                                            <a href="data-admin.php" class="btn btn-outline-secondary">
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
                                    <i class="bi bi-table me-2"></i>Daftar Admin
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover" id="adminTable">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>No</th>
                                                <th>Username</th>
                                                <th>Role</th>
                                                <th>Usulan Diverifikasi</th>
                                                <th>Status</th>
                                                <th>Last Update</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="adminTableBody">
                                            <?php if (empty($adminUsers)) : ?>
                                                <tr>
                                                    <td colspan="7" class="text-center">Tidak ada data admin yang ditemukan.</td>
                                                </tr>
                                            <?php else : ?>
                                                <?php foreach ($adminUsers as $index => $admin) : ?>
                                                    <tr>
                                                        <td><?= $index + 1 ?></td>
                                                        <td><?= htmlspecialchars($admin['username']) ?></td>
                                                        <td>
                                                            <?php
                                                                $badgeColor = ($admin['role'] == 'superadmin') ? 'bg-danger' : 'bg-warning';
                                                                $roleDisplay = ucfirst($admin['role']);
                                                            ?>
                                                            <span class="badge <?= $badgeColor ?>"><?= $roleDisplay ?></span>
                                                        </td>
                                                        <td><?= htmlspecialchars($admin['usulan_diverifikasi']) ?></td>
                                                        <td>
                                                            <?php
                                                                $badgeColorStatus = ($admin['status'] == 'aktif' ? 'bg-success' : 'bg-danger');
                                                                $statusDisplay = ucfirst($admin['status']);
                                                            ?>
                                                            <span class="badge <?= $badgeColorStatus ?>"><?= $statusDisplay ?></span>
                                                        </td>
                                                        <td><?= htmlspecialchars(date('d-m-Y H:i', strtotime($admin['last_login']))) ?></td>
                                                        <td>
                                                            <div class="btn-group" role="group">
                                                                <button class="btn btn-sm btn-primary" onclick="viewAdmin(<?= $admin['id'] ?>)" title="Lihat Detail">
                                                                    <i class="bi bi-eye"></i>
                                                                </button>
                                                                <button class="btn btn-sm btn-warning" onclick="editAdmin(<?= $admin['id'] ?>)" title="Edit">
                                                                    <i class="bi bi-pencil"></i>
                                                                </button>
                                                                <button class="btn btn-sm btn-info" onclick="resetPassword(<?= $admin['id'] ?>)" title="Reset Password">
                                                                    <i class="bi bi-key"></i>
                                                                </button>
                                                                <?php if ($admin['role'] !== 'superadmin') : ?>
                                                                    <button class="btn btn-sm btn-danger" onclick="deleteAdmin(<?= $admin['id'] ?>)" title="Hapus">
                                                                        <i class="bi bi-trash"></i>
                                                                    </button>
                                                                <?php endif; ?>
                                                            </div>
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

    <div class="modal fade" id="addAdminModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Admin Baru
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addAdminForm">
                        <div class="mb-2">
                            <label class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="username" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">SKPD <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="skpd" value="BPKAD Provinsi Jawa Timur" readonly required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Role <span class="text-danger">*</span></label>
                            <select class="form-select" name="role" required>
                                <option value="admin">Admin</option>
                                <option value="superadmin">Superadmin</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-success" onclick="saveAdmin()">
                        <i class="bi bi-save me-2"></i>Simpan Admin
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="viewAdminModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-person-vcard me-2"></i>Detail Admin
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md">
                            <p><strong>Username:</strong> <span id="view_admin_username"></span></p>
                            <p><strong>Role:</strong> <span id="view_admin_role"></span></p>
                            <p><strong>SKPD:</strong> <span id="view_admin_skpd"></span></p>
                            <p><strong>Status:</strong> <span id="view_admin_status"></span></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="editAdminModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title">
                        <i class="bi bi-pencil me-2"></i>Edit Admin
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editAdminForm">
                        <input type="hidden" id="edit_admin_id" name="id">
                        <div class="mb-2">
                            <label class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="username" id="edit_admin_username" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" id="edit_admin_password" placeholder="Kosongkan jika tidak ingin mengubah">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">SKPD <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="skpd" id="edit_admin_skpd" readonly required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Role <span class="text-danger">*</span></label>
                            <select class="form-select" name="role" id="edit_admin_role" required>
                                <option value="admin">Admin</option>
                                <option value="superadmin">Superadmin</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" name="status" id="edit_admin_status" required>
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Non-Aktif</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-warning text-dark" onclick="updateAdmin()">
                        <i class="bi bi-save me-2"></i>Update Admin
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="2000">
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



    function saveAdmin() {
        const form = document.getElementById('addAdminForm');
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const formData = new FormData(form);

        fetch('api/admin/add_admin.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                const modal = bootstrap.Modal.getInstance(document.getElementById('addAdminModal'));
                if (modal) modal.hide();
                form.reset();
                loadAdminData();
            } else {
                showToast(data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Terjadi kesalahan saat menambahkan admin.', 'danger');
        });
    }
    
    function viewAdmin(id) {
        fetch(`api/admin/get_admin_by_id.php?id=${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const admin = data.data;
                    document.getElementById('view_admin_username').textContent = admin.username;
                    document.getElementById('view_admin_role').textContent = admin.role;
                    document.getElementById('view_admin_skpd').textContent = admin.skpd || '-';
                    document.getElementById('view_admin_status').textContent = admin.status;
                    
                    const modal = new bootstrap.Modal(document.getElementById('viewAdminModal'));
                    modal.show();
                } else {
                    showToast('Gagal memuat detail admin.', 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Terjadi kesalahan saat mengambil data.', 'danger');
            });
    }

    function editAdmin(id) {
        fetch(`api/admin/get_admin_by_id.php?id=${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const admin = data.data;
                    document.getElementById('edit_admin_id').value = admin.id;
                    document.getElementById('edit_admin_username').value = admin.username;
                    document.getElementById('edit_admin_role').value = admin.role;
                    document.getElementById('edit_admin_skpd').value = admin.skpd || '';
                    document.getElementById('edit_admin_status').value = admin.status;
                    document.getElementById('edit_admin_password').value = ''; // Selalu kosongkan password field

                    // Cek jika superadmin sedang mengedit akun mereka sendiri
                    const currentUserId = <?= getUserId() ?>;
                    const currentUserRole = '<?= getUserRole() ?>';
                    
                    const roleField = document.getElementById('edit_admin_role');
                    const roleLabel = roleField.previousElementSibling;
                    
                    if (admin.id == currentUserId && currentUserRole == 'superadmin') {
                        // Sembunyikan field role untuk superadmin yang mengedit akun sendiri
                        roleField.style.display = 'none';
                        roleLabel.style.display = 'none';
                        
                        // Tambahkan informasi bahwa role tidak dapat diubah
                        const infoText = document.createElement('p');
                        infoText.className = 'text-muted small mt-2';
                        infoText.innerHTML = '<i class="bi bi-info-circle"></i> Role Superadmin tidak dapat diubah untuk akun sendiri';
                        roleField.parentNode.appendChild(infoText);
                    } else {
                        // Pastikan field role ditampilkan untuk kasus lain
                        roleField.style.display = 'block';
                        roleLabel.style.display = 'block';
                        
                        // Hapus info text jika ada
                        const existingInfo = roleField.parentNode.querySelector('.text-muted.small');
                        if (existingInfo) {
                            existingInfo.remove();
                        }
                    }

                    const modal = new bootstrap.Modal(document.getElementById('editAdminModal'));
                    modal.show();
                } else {
                    showToast('Gagal memuat data admin.', 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Terjadi kesalahan saat mengambil data.', 'danger');
            });
    }

    function updateAdmin() {
        const form = document.getElementById('editAdminForm');
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const formData = new FormData(form);

        fetch('api/admin/update_admin.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                const modal = bootstrap.Modal.getInstance(document.getElementById('editAdminModal'));
                if (modal) modal.hide();
                loadAdminData();
            } else {
                showToast(data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Terjadi kesalahan saat memperbarui admin.', 'danger');
        });
    }
    
    function resetPassword(id) {
        if (confirm('Apakah Anda yakin ingin mereset password Admin ini?')) {
            fetch('api/admin/reset_admin_password.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `id=${id}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    loadAdminData();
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
    
    function deleteAdmin(id) {
        if (confirm('Apakah Anda yakin ingin menghapus admin ini? Tindakan ini tidak dapat dibatalkan.')) {
            fetch('api/admin/delete_admin.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `id=${id}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    loadAdminData();
                } else {
                    showToast(data.message, 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Terjadi kesalahan saat menghapus admin.', 'danger');
            });
        }
    }

    // Searchable admin dropdown functionality
    const searchAdminInput = document.getElementById('searchAdmin');
    const adminDropdown = document.getElementById('adminDropdown');

    function filterAdminDropdown(searchTerm) {
        let hasResults = false;
        const adminDropdownItems = adminDropdown.querySelectorAll('.dropdown-item');
        adminDropdownItems.forEach(item => {
            const text = item.textContent.toLowerCase();
            const isMatch = text.includes(searchTerm.toLowerCase());
            item.style.display = isMatch ? 'block' : 'none';
            if (isMatch) hasResults = true;
        });

        // Show/hide no results message
        let noResultsMsg = adminDropdown.querySelector('.no-results');
        if (!hasResults) {
            if (!noResultsMsg) {
                noResultsMsg = document.createElement('div');
                noResultsMsg.className = 'no-results';
                noResultsMsg.textContent = 'Tidak ada admin yang ditemukan';
                adminDropdown.appendChild(noResultsMsg);
            }
            noResultsMsg.style.display = 'block';
        } else if (noResultsMsg) {
            noResultsMsg.style.display = 'none';
        }
    }

    // Show dropdown when input is focused
    searchAdminInput.addEventListener('focus', function() {
        adminDropdown.style.display = 'block';
        filterAdminDropdown(this.value);
    });

    // Hide dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchAdminInput.contains(e.target) && !adminDropdown.contains(e.target)) {
            adminDropdown.style.display = 'none';
        }
    });

    // Filter dropdown items as user types
    searchAdminInput.addEventListener('input', function() {
        adminDropdown.style.display = 'block';
        filterAdminDropdown(this.value);
    });

    // Handle dropdown item selection
    adminDropdown.addEventListener('click', function(e) {
        if (e.target && e.target.classList.contains('dropdown-item')) {
            searchAdminInput.value = e.target.textContent;
            adminDropdown.style.display = 'none';
            // Remove active class from all items
            const adminDropdownItems = adminDropdown.querySelectorAll('.dropdown-item');
            adminDropdownItems.forEach(i => i.classList.remove('active'));
            // Add active class to selected item
            e.target.classList.add('active');
        }
    });

    // Initialize dropdown visibility
    adminDropdown.style.display = 'none';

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