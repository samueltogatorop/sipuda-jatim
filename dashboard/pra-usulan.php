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
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {
        error_log("Error fetching Jenis Aset list: " . $e->getMessage());
        return [];
    }
}

// Function to get usulan data (matching daftar-pra-usulan.php)
function getPraUsulanList($pdo, $filters = []) {
    $sql = "SELECT u.*, s.nama_skpd, j.nama_jenis
            FROM usulan_penghapusan u
            LEFT JOIN skpd s ON u.skpd_id = s.id
            LEFT JOIN jenis_aset j ON u.jenis_aset_id = j.kode_jenis
            WHERE 1=1";

    $params = [];

    if (!empty($filters['skpd'])) {
        $sql .= " AND s.nama_skpd LIKE ?";
        $params[] = '%' . $filters['skpd'] . '%';
    }

    if (!empty($filters['jenis_aset'])) {
        $sql .= " AND j.nama_jenis LIKE ?";
        $params[] = '%' . $filters['jenis_aset'] . '%';
    }

    if (!empty($filters['status'])) {
        $status_map = [
            'sedang_proses_validasi' => 'sedang_proses_validasi',
            'diterima' => 'diterima',
            'revisi' => 'revisi',

        ];
        if (isset($status_map[$filters['status']])) {
            $sql .= " AND u.status_usulan = ?";
            $params[] = $status_map[$filters['status']];
        }
    }

    if (!empty($filters['tanggal_dari'])) {
        $sql .= " AND u.tanggal_usulan >= ?";
        $params[] = $filters['tanggal_dari'];
    }

    if (!empty($filters['tanggal_sampai'])) {
        $sql .= " AND u.tanggal_usulan <= ?";
        $params[] = $filters['tanggal_sampai'];
    }

    $sql .= " ORDER BY u.tanggal_usulan DESC";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching usulan data: " . $e->getMessage());
        return [];
    }
}

// Get filter parameters
$filter_skpd = $_GET['skpd'] ?? '';
$filter_jenis_aset = $_GET['jenis_aset'] ?? '';
$filter_status = $_GET['status'] ?? '';
$filter_tanggal_dari = $_GET['tanggal_dari'] ?? '';
$filter_tanggal_sampai = $_GET['tanggal_sampai'] ?? '';

$filters = [
    'skpd' => $filter_skpd,
    'jenis_aset' => $filter_jenis_aset,
    'status' => $filter_status,
    'tanggal_dari' => $filter_tanggal_dari,
    'tanggal_sampai' => $filter_tanggal_sampai
];

// Fetch filter data on page load
$skpdList = getSKPDList($pdo);
$jenisAsetList = getJenisAsetList($pdo);

// Get data
$praUsulanList = getPraUsulanList($pdo, $filters);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPUDA JATIM - Pra Usulan</title>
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
                <a href="data-skpd.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-building me-2"></i>Data SKPD
                </a>
                <a href="data-admin.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-people me-2"></i>Data Admin
                </a>
                <a href="manage-templates.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-file-earmark-text me-2"></i>Kelola Template
                </a>
                <a href="pra-usulan.php" class="list-group-item list-group-item-action active">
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
                    <div class="col-12">
                        <h2 class="fw-bold text-primary">Pra Usulan - Melihat Semua Usulan dari Seluruh SKPD</h2>
                    </div>
                </div>

                <form method="GET" action="">
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">
                                    <i class="bi bi-funnel me-2"></i>Filter Data Usulan
                                </h5>
                            </div>
                            <div class="card-body">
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
                                        <a href="pra-usulan.php" class="btn btn-outline-secondary">
                                            <i class="bi bi-arrow-clockwise me-2"></i>Reset
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </form>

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
                                                <th>No</th>
                                                <th>SKPD</th>
                                                <th>Nomor Usulan</th>
                                                <th>Jenis Aset</th>
                                                <th>Tanggal Usulan</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="praUsulanTableBody">
                                            <?php if (empty($praUsulanList)) : ?>
                                                <tr>
                                                    <td colspan="7" class="text-center">Tidak ada data pra-usulan yang ditemukan.</td>
                                                </tr>
                                            <?php else : ?>
                                                <?php foreach ($praUsulanList as $index => $usulan) : ?>
                                                    <tr>
                                                        <td><?= $index + 1 ?></td>
                                                        <td><?= htmlspecialchars($usulan['nama_skpd']) ?></td>
                                                        <td><?= htmlspecialchars($usulan['nomor_usulan']) ?></td>
                                                        <td><?= htmlspecialchars($usulan['nama_jenis']) ?></td>
                                                        <td><?= htmlspecialchars(date('d/m/Y', strtotime($usulan['tanggal_usulan']))) ?></td>
                                                        <td>
                                                            <?php
                                                                $badgeColor = '';
                                                                switch ($usulan['status_usulan']) {
                                                                    case 'sedang_proses_validasi': $badgeColor = 'bg-warning'; break;
                                                                    case 'diterima': $badgeColor = 'bg-success'; break;
                                                                case 'revisi': $badgeColor = 'bg-danger'; break;

                                                                    default: $badgeColor = 'bg-secondary';
                                                                }
                                                            ?>
                                                            <span class="badge <?= $badgeColor ?>"><?= ucfirst(str_replace('_', ' ', $usulan['status_usulan'])) ?></span>
                                                        </td>
                                                        <td>
                                                            <a href="verifikasi-usulan-superadmin.php?nomor=<?= htmlspecialchars($usulan['nomor_usulan']) ?>" class="btn btn-sm btn-primary" title="Lihat Detail">
                                                                <i class="bi bi-eye"></i>
                                                            </a>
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
            <div class="toast-body" id="toastBody">
                </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        // Fungsionalitas sidebar
        document.getElementById("menu-toggle").addEventListener("click", function(e) {
            e.preventDefault();
            document.getElementById("wrapper").classList.toggle("toggled");
        });

        // Fungsionalitas reset filter
        function resetFilter() {
            document.getElementById('filterSKPD').value = '';
            document.getElementById('filterJenisAset').value = '';
            document.getElementById('filterStatus').value = '';
            document.getElementById('filterTanggalDari').value = '';
            document.getElementById('filterTanggalSampai').value = '';

            // Submit form untuk mereset filter
            document.querySelector('form').submit();
        }
        function exportExcel() {
            const params = new URLSearchParams({
                skpd: document.querySelector('input[name="skpd"]').value,
                jenis_aset: document.querySelector('select[name="jenis_aset"]').value,
                status: document.querySelector('select[name="status"]').value,
                tanggal_dari: document.querySelector('input[name="tanggal_dari"]').value,
                tanggal_sampai: document.querySelector('input[name="tanggal_sampai"]').value
            }).toString();
            window.location.href = 'export_excel.php?' + params;
        }

        function exportPDF() {
            const params = new URLSearchParams({
                skpd: document.querySelector('input[name="skpd"]').value,
                jenis_aset: document.querySelector('select[name="jenis_aset"]').value,
                status: document.querySelector('select[name="status"]').value,
                tanggal_dari: document.querySelector('input[name="tanggal_dari"]').value,
                tanggal_sampai: document.querySelector('input[name="tanggal_sampai"]').value
            }).toString();
            window.open('export_pdf.php?' + params, '_blank');
        }

        // Fungsi Toast yang sama seperti di halaman lain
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

        // Searchable SKPD filter functionality
        document.addEventListener('DOMContentLoaded', function() {
            const skpdInput = document.getElementById('skpdInput');
            const skpdDropdown = document.getElementById('skpdDropdown');
            const dropdownItems = skpdDropdown.querySelectorAll('.dropdown-item');

            // Show dropdown on input focus
            skpdInput.addEventListener('focus', function() {
                skpdDropdown.classList.add('show');
                filterDropdown('');
            });

            // Hide dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!skpdInput.contains(e.target) && !skpdDropdown.contains(e.target)) {
                    skpdDropdown.classList.remove('show');
                }
            });

            // Filter dropdown items based on input
            skpdInput.addEventListener('input', function() {
                const query = this.value.toLowerCase();
                filterDropdown(query);
                skpdDropdown.classList.add('show');
            });

            // Handle item selection
            dropdownItems.forEach(item => {
                item.addEventListener('click', function() {
                    skpdInput.value = this.getAttribute('data-value');
                    skpdDropdown.classList.remove('show');
                });
            });

            function filterDropdown(query) {
                let hasResults = false;
                dropdownItems.forEach(item => {
                    const text = item.textContent.toLowerCase();
                    if (text.includes(query)) {
                        item.style.display = 'block';
                        hasResults = true;
                    } else {
                        item.style.display = 'none';
                    }
                });

                // Show "No results" message if no items match
                let noResultsMsg = skpdDropdown.querySelector('.no-results');
                if (!hasResults) {
                    if (!noResultsMsg) {
                        noResultsMsg = document.createElement('div');
                        noResultsMsg.className = 'no-results';
                        noResultsMsg.textContent = 'Tidak ada hasil yang ditemukan';
                        skpdDropdown.appendChild(noResultsMsg);
                    }
                    noResultsMsg.style.display = 'block';
                } else {
                    if (noResultsMsg) {
                        noResultsMsg.style.display = 'none';
                    }
                }
            }
        });
    </script>
</body>
</html>