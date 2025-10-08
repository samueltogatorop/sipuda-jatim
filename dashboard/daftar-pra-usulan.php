<?php
require_once '../config/auth.php';
require_once '../config/database.php';
requireRole(['superadmin', 'admin']);

// Functions to fetch dynamic filter data
function getSKPDList($pdo) {
    try {
        $sql = "SELECT nama_skpd FROM skpd ORDER BY nama_skpd ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {
        error_log("Error fetching SKPD list: " . $e->getMessage());
        return [];
    }
}

function getJenisAsetList($pdo) {
    try {
        $sql = "SELECT nama_jenis FROM jenis_aset ORDER BY nama_jenis ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $jenisAsetList = $stmt->fetchAll(PDO::FETCH_COLUMN);

        // Custom mapping for display names
        $customMapping = [
            'KIB C' => 'KIB C & D Bangunan, Jalan, Jembatan dan Irigasi',
            'KIB D' => 'Persediaan'
        ];

        // Apply custom mapping and reorder
        $customList = [];
        foreach ($jenisAsetList as $jenis) {
            if (isset($customMapping[$jenis])) {
                $customList[] = $customMapping[$jenis];
            } else {
                $customList[] = $jenis;
            }
        }

        // Reorder: move "Persediaan" after KIB F
        $reorderedList = [];
        $persediaan = null;
        foreach ($customList as $item) {
            if ($item === 'Persediaan') {
                $persediaan = $item;
            } elseif ($item === 'KIB F') {
                $reorderedList[] = $item;
                if ($persediaan) {
                    $reorderedList[] = $persediaan;
                    $persediaan = null;
                }
            } else {
                $reorderedList[] = $item;
            }
        }
        if ($persediaan) {
            $reorderedList[] = $persediaan;
        }

        return $reorderedList;
    } catch (PDOException $e) {
        error_log("Error fetching Jenis Aset list: " . $e->getMessage());
        return [];
    }
}

// Fetch filter data on page load
$skpdList = getSKPDList($pdo);
$jenisAsetList = getJenisAsetList($pdo);

// Function to map jenis aset display names for table
function mapJenisAsetDisplay($nama_jenis) {
    $mapping = [
        'KIB C' => 'KIB C & D Bangunan, Jalan, Jembatan dan Irigasi',
        'KIB D' => 'Persediaan'
    ];
    return isset($mapping[$nama_jenis]) ? $mapping[$nama_jenis] : $nama_jenis;
}

// Get filters from GET
$filter_skpd = $_GET['skpd'] ?? '';
$filter_jenis_aset = $_GET['jenis_aset'] ?? '';
$filter_status = $_GET['status'] ?? '';
$filter_tanggal_dari = $_GET['tanggal_dari'] ?? '';
$filter_tanggal_sampai = $_GET['tanggal_sampai'] ?? '';

// Get sorting parameters
$sort_by = $_GET['sort_by'] ?? 'tanggal_usulan';
$sort_dir = $_GET['sort_dir'] ?? 'asc';

// Validate sort_by
$valid_sort_columns = ['id', 'nama_skpd', 'nomor_usulan', 'nama_jenis', 'tanggal_usulan', 'status_usulan'];
if (!in_array($sort_by, $valid_sort_columns)) {
    $sort_by = 'tanggal_usulan';
}

// Validate sort_dir
if (!in_array($sort_dir, ['asc', 'desc'])) {
    $sort_dir = 'asc';
}

// Function to build sort URL
function buildSortUrl($column, $current_sort_by, $current_sort_dir) {
    $params = $_GET;
    $params['sort_by'] = $column;
    if ($current_sort_by == $column) {
        $params['sort_dir'] = $current_sort_dir == 'asc' ? 'desc' : 'asc';
    } else {
        $params['sort_dir'] = 'asc';
    }
    return '?' . http_build_query($params);
}

// Function to get sort indicator
function getSortIndicator($column, $current_sort_by, $current_sort_dir) {
    if ($current_sort_by == $column) {
        return $current_sort_dir == 'asc' ? ' <i class="bi bi-sort-up text-white fs-5"></i>' : ' <i class="bi bi-sort-down text-white fs-5"></i>';
    }
    return ' <i class="bi bi-sort text-white fs-5"></i>';
}

// Map sort_by to actual column
$sort_column_map = [
    'id' => 'u.id',
    'nama_skpd' => 's.nama_skpd',
    'nomor_usulan' => 'u.nomor_usulan',
    'nama_jenis' => 'j.nama_jenis',
    'tanggal_usulan' => 'u.tanggal_usulan',
    'status_usulan' => 'u.status_usulan'
];
$sort_column = $sort_column_map[$sort_by] ?? 'u.tanggal_usulan';

// Build query for data
$sql = "SELECT u.*, s.nama_skpd, j.nama_jenis
        FROM usulan_penghapusan u
        LEFT JOIN skpd s ON u.skpd_id = s.id
        LEFT JOIN jenis_aset j ON u.jenis_aset_id = j.kode_jenis
        WHERE 1=1";

$params = [];

if (!empty($filter_skpd)) {
    $sql .= " AND s.nama_skpd LIKE ?";
    $params[] = '%' . $filter_skpd . '%';
}

if (!empty($filter_jenis_aset)) {
    // Custom filter for KIB C & D and KIB D renamed and repositioned
    if ($filter_jenis_aset === 'KIB C & D Bangunan, Jalan, Jembatan dan Irigasi') {
        // Filter for KIB C & D - handle both 'C & D' in jenis_aset table and separate 'C'/'D' in usulan_penghapusan
        $sql .= " AND (j.kode_jenis = ? OR u.jenis_aset_id IN ('C', 'D'))";
        $params[] = 'C & D';
    } elseif ($filter_jenis_aset === 'Persediaan') {
        // Filter for KIB D as "Persediaan"
        $sql .= " AND j.kode_jenis = ?";
        $params[] = 'Persediaan';
    } else {
        $sql .= " AND j.nama_jenis LIKE ?";
        $params[] = '%' . $filter_jenis_aset . '%';
    }
}

if (!empty($filter_status)) {
    $status_map = [
        'sedang_proses_validasi' => 'sedang_proses_validasi',
        'diterima' => 'diterima',
        'revisi' => 'revisi'
    ];
    if (isset($status_map[$filter_status])) {
        $sql .= " AND u.status_usulan = ?";
        $params[] = $status_map[$filter_status];
    }
}

if (!empty($filter_tanggal_dari)) {
    $sql .= " AND u.tanggal_usulan >= ?";
    $params[] = $filter_tanggal_dari;
}

if (!empty($filter_tanggal_sampai)) {
    $sql .= " AND u.tanggal_usulan <= ?";
    $params[] = $filter_tanggal_sampai;
}

$sql .= " ORDER BY $sort_column $sort_dir";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $usulanData = $stmt->fetchAll();
} catch (PDOException $e) {
    $usulanData = [];
    error_log("Error fetching usulan data: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>SIPUDA JATIM - Daftar Pra Usulan</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" rel="stylesheet" />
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
                <a href="admin.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>
                <a href="daftar-pra-usulan.php" class="list-group-item list-group-item-action active">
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
                    <i class="bi bi-person-circle me-1"></i>Admin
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
                    <div class="col-12">
                        <h2 class="fw-bold text-primary">Daftar Pra Usulan dari Semua SKPD</h2>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">
                                    <i class="bi bi-funnel me-2"></i>Filter Data Usulan
                                </h5>
                            </div>
                            <div class="card-body">
                                <form method="get" action="">
                                    <div class="row g-3">
                                        <div class="col-md-3 searchable-select">
                                            <label class="form-label" for="skpdInput">SKPD</label>
                                            <input type="text" id="skpdInput" name="skpd" class="form-control" autocomplete="off" placeholder="Ketik dan pilih SKPD" value="<?= htmlspecialchars($filter_skpd) ?>" />
                                            <div class="dropdown-menu" id="skpdDropdown" aria-labelledby="skpdInput">
                                                <?php foreach ($skpdList as $skpd): ?>
                                                    <div class="dropdown-item" data-value="<?= htmlspecialchars($skpd) ?>"><?= htmlspecialchars($skpd) ?></div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label" for="jenisAsetSelect">Jenis Aset</label>
                                            <select id="jenisAsetSelect" name="jenis_aset" class="form-select">
                                                <option value="">Semua Jenis</option>
                                                <?php foreach ($jenisAsetList as $jenis): ?>
                                                    <option value="<?= htmlspecialchars($jenis) ?>" <?= $filter_jenis_aset == $jenis ? 'selected' : '' ?>><?= htmlspecialchars($jenis) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label" for="statusSelect">Status</label>
                                            <select id="statusSelect" name="status" class="form-select">
                                                <option value="">Semua Status</option>
                                                <option value="sedang_proses_validasi" <?= $filter_status == 'sedang_proses_validasi' ? 'selected' : '' ?>>Menunggu Divalidasi</option>
                                                <option value="diterima" <?= $filter_status == 'diterima' ? 'selected' : '' ?>>Diterima</option>
                                                <option value="revisi" <?= $filter_status == 'revisi' ? 'selected' : '' ?>>Revisi</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label" for="tanggalDariInput">Tanggal Dari</label>
                                            <input type="date" id="tanggalDariInput" name="tanggal_dari" class="form-control" value="<?= htmlspecialchars($filter_tanggal_dari) ?>" />
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label" for="tanggalSampaiInput">Tanggal Sampai</label>
                                            <input type="date" id="tanggalSampaiInput" name="tanggal_sampai" class="form-control" value="<?= htmlspecialchars($filter_tanggal_sampai) ?>" />
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary me-2">
                                                <i class="bi bi-search me-2"></i>Filter
                                            </button>
                                            <a href="daftar-pra-usulan.php" class="btn btn-outline-secondary">
                                                <i class="bi bi-arrow-clockwise me-2"></i>Reset
                                            </a>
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
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="bi bi-table me-2"></i>Daftar Pra Usulan
                                </h5>
                                <div>
                                    <button class="btn btn-success btn-sm me-2" onclick="exportExcel()">
                                        <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
                                    </button>
                                    <button class="btn btn-danger btn-sm" onclick="exportPDF()">
                                        <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead class="table-dark">
                                            <tr>
                                                <th><a href="<?= buildSortUrl('id', $sort_by, $sort_dir) ?>" class="text-white text-decoration-none">No<?= getSortIndicator('id', $sort_by, $sort_dir) ?></a></th>
                                                <th><a href="<?= buildSortUrl('nama_skpd', $sort_by, $sort_dir) ?>" class="text-white text-decoration-none">SKPD<?= getSortIndicator('nama_skpd', $sort_by, $sort_dir) ?></a></th>
                                                <th><a href="<?= buildSortUrl('nomor_usulan', $sort_by, $sort_dir) ?>" class="text-white text-decoration-none">Nomor Usulan<?= getSortIndicator('nomor_usulan', $sort_by, $sort_dir) ?></a></th>
                                                <th><a href="<?= buildSortUrl('nama_jenis', $sort_by, $sort_dir) ?>" class="text-white text-decoration-none">Jenis Aset<?= getSortIndicator('nama_jenis', $sort_by, $sort_dir) ?></a></th>
                                                <th><a href="<?= buildSortUrl('tanggal_usulan', $sort_by, $sort_dir) ?>" class="text-white text-decoration-none">Tanggal Usulan<?= getSortIndicator('tanggal_usulan', $sort_by, $sort_dir) ?></a></th>
                                                <th><a href="<?= buildSortUrl('status_usulan', $sort_by, $sort_dir) ?>" class="text-white text-decoration-none">Status<?= getSortIndicator('status_usulan', $sort_by, $sort_dir) ?></a></th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($usulanData)): ?>
                                                <tr><td colspan="7" class="text-center">Tidak ada data pra-usulan yang ditemukan.</td></tr>
                                            <?php else: ?>
                                                <?php $no = 1; ?>
                                                <?php foreach ($usulanData as $usulan): ?>
                                                    <tr>
                                                        <td><?= $no++ ?></td>
                                                        <td><?= htmlspecialchars($usulan['nama_skpd']) ?></td>
                                                        <td><?= htmlspecialchars($usulan['nomor_usulan']) ?></td>
                                                        <td><?= htmlspecialchars(mapJenisAsetDisplay($usulan['nama_jenis'])) ?></td>
                                                        <td><?= htmlspecialchars(date('d-m-Y', strtotime($usulan['tanggal_usulan']))) ?></td>
                                                        <td>
                                                            <?php
                                                            $badgeColor = '';
                                                            switch ($usulan['status_usulan']) {
                                                                case 'sedang_proses_validasi': $badgeColor = 'bg-warning'; $statusText = 'Menunggu Divalidasi'; break;
                                                                case 'diterima': $badgeColor = 'bg-info'; $statusText = 'Diterima'; break;
                                                                case 'revisi': $badgeColor = 'bg-danger'; $statusText = 'Revisi'; break;
                                                                default: $badgeColor = 'bg-warning'; $statusText = 'Menunggu Divalidasi';
                                                            }
                                                            ?>
                                                            <span class="badge <?= $badgeColor ?>"><?= $statusText ?></span>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group" role="group">
                                                                <button class="btn btn-sm btn-primary" onclick="viewDetail('<?= htmlspecialchars($usulan['nomor_usulan']) ?>')" title="Lihat Detail">
                                                                    <i class="bi bi-eye"></i>
                                                                </button>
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

    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="2000">
            <div class="toast-header">
                <strong class="me-auto" id="toastHeader">Notifikasi</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body" id="toastBody"></div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Sidebar toggle functionality
            const wrapper = document.getElementById("wrapper");
            const menuToggle = document.getElementById("menu-toggle");
            if (menuToggle) {
                menuToggle.addEventListener("click", function (e) {
                    e.preventDefault();
                    wrapper.classList.toggle("toggled");
                });
            }

            // Initialize searchable SKPD filter
            initializeSearchableSelect();
        });

        // Toast function
        function showToast(message, type = 'success') {
            const toastElement = document.getElementById('liveToast');
            const toastHeader = toastElement.querySelector('.toast-header strong');
            const toastBody = toastElement.querySelector('.toast-body');

            toastElement.classList.remove('text-bg-success', 'text-bg-danger', 'text-bg-info');

            if (type === 'success') {
                toastHeader.textContent = 'Berhasil';
                toastElement.classList.add('text-bg-success');
            } else if (type === 'danger') {
                toastHeader.textContent = 'Error';
                toastElement.classList.add('text-bg-danger');
            } else if (type === 'info') {
                toastHeader.textContent = 'Info';
                toastElement.classList.add('text-bg-info');
            }

            toastBody.textContent = message;

            const toast = new bootstrap.Toast(toastElement);
            toast.show();
        }

        // Initialize searchable select functionality
        function initializeSearchableSelect() {
            const input = document.getElementById('skpdInput');
            const dropdown = document.getElementById('skpdDropdown');
            const items = dropdown.querySelectorAll('.dropdown-item');

            // Show dropdown on input focus
            input.addEventListener('focus', () => {
                dropdown.classList.add('show');
            });

            // Hide dropdown when clicking outside
            document.addEventListener('click', (e) => {
                if (!input.closest('.searchable-select').contains(e.target)) {
                    dropdown.classList.remove('show');
                }
            });

            // Filter dropdown items based on input
            input.addEventListener('input', () => {
                const filter = input.value.toLowerCase();
                let hasVisible = false;
                items.forEach(item => {
                    if (item.textContent.toLowerCase().includes(filter)) {
                        item.style.display = 'block';
                        hasVisible = true;
                    } else {
                        item.style.display = 'none';
                    }
                });
                if (hasVisible) {
                    dropdown.classList.add('show');
                } else {
                    dropdown.classList.remove('show');
                }
            });

            // Handle item selection
            items.forEach(item => {
                item.addEventListener('click', () => {
                    input.value = item.textContent;
                    dropdown.classList.remove('show');
                });
            });
        }

        // Placeholder action button functions
        function viewDetail(nomorUsulan) {
            window.location.href = `verifikasi-usulan.php?nomor=${nomorUsulan}`;
        }

        function exportExcel() {
            const params = new URLSearchParams({
                skpd: document.querySelector('input[name="skpd"]').value,
                jenis_aset: document.querySelector('select[name="jenis_aset"]').value,
                status: document.querySelector('select[name="status"]').value,
                tanggal_dari: document.querySelector('input[name="tanggal_dari"]').value,
                tanggal_sampai: document.querySelector('input[name="tanggal_sampai"]').value,
                sort_by: '<?= $sort_by ?>',
                sort_dir: '<?= $sort_dir ?>'
            }).toString();
            window.location.href = 'export_excel.php?' + params;
        }

        function exportPDF() {
            const params = new URLSearchParams({
                skpd: document.querySelector('input[name="skpd"]').value,
                jenis_aset: document.querySelector('select[name="jenis_aset"]').value,
                status: document.querySelector('select[name="status"]').value,
                tanggal_dari: document.querySelector('input[name="tanggal_dari"]').value,
                tanggal_sampai: document.querySelector('input[name="tanggal_sampai"]').value,
                sort_by: '<?= $sort_by ?>',
                sort_dir: '<?= $sort_dir ?>'
            }).toString();
            window.open('export_pdf.php?' + params, '_blank');
        }
    </script>
</body>
</html>