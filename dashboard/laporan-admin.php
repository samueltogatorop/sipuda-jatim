<?php
require_once '../config/auth.php';
require_once '../config/database.php';
requireRole(['admin', 'superadmin']);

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

// Fetch filter data on page load
$skpdList = getSKPDList($pdo);
$jenisAsetList = getJenisAsetList($pdo);

// Get filters from GET
$filter_skpd = $_GET['skpd'] ?? '';
$filter_jenis_aset = $_GET['jenis_aset'] ?? '';
$filter_tanggal_dari = $_GET['tanggal_dari'] ?? '';
$filter_tanggal_sampai = $_GET['tanggal_sampai'] ?? '';
$filter_status_verifikasi = $_GET['status_verifikasi'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPUDA JATIM - Laporan Admin</title>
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
                <a href="admin.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>
                <a href="daftar-pra-usulan.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-list-check me-2"></i>Daftar Pra Usulan
                </a>
                <a href="proses-usulan-admin.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-gear me-2"></i>Proses Usulan
                </a>
                <a href="laporan-admin.php" class="list-group-item list-group-item-action active">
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
                        <h2 class="fw-bold text-primary mb-3">Laporan Verifikasi dan Approval</h2>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">
                                    <i class="bi bi-funnel me-2"></i>Filter Laporan
                                </h5>
                            </div>
                            <div class="card-body">
                                <form id="filterForm">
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
                                            <label class="form-label" for="tanggalDariInput">Tanggal Dari</label>
                                            <input type="date" id="tanggalDariInput" name="tanggal_dari" class="form-control" value="<?= htmlspecialchars($filter_tanggal_dari) ?>" />
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label" for="tanggalSampaiInput">Tanggal Sampai</label>
                                            <input type="date" id="tanggalSampaiInput" name="tanggal_sampai" class="form-control" value="<?= htmlspecialchars($filter_tanggal_sampai) ?>" />
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label" for="statusSelect">Status Verifikasi</label>
                                            <select id="statusSelect" name="status_verifikasi" class="form-select">
                                                <option value="">Semua Status</option>
                                                <option value="sedang_proses_validasi" <?= $filter_status_verifikasi == 'sedang_proses_validasi' ? 'selected' : '' ?>>Menunggu Divalidasi</option>
                                                <option value="diterima" <?= $filter_status_verifikasi == 'diterima' ? 'selected' : '' ?>>Diterima</option>
                                                <option value="revisi" <?= $filter_status_verifikasi == 'revisi' ? 'selected' : '' ?>>Revisi</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <button type="button" class="btn btn-primary me-2" onclick="generateReport()">
                                                <i class="bi bi-search me-2"></i>Filter
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary" onclick="resetFilter()">
                                                <i class="bi bi-arrow-clockwise me-2"></i>Reset
                                            </button>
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
                                    <i class="bi bi-table me-2"></i>Detail Laporan Verifikasi
                                </h5>
                                <div>
                                    <button class="btn btn-success btn-sm" onclick="exportExcelAdmin()">
                                        <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
                                    </button>
                                    <button class="btn btn-danger btn-sm me-2" onclick="exportPDFAdmin()">
                                        <i class="bi bi-printer me-1"></i>Export PDF
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>No</th>
                                                <th>Tanggal Usulan</th>
                                                <th>Nomor Usulan</th>
                                                <th>SKPD</th>
                                                <th>Jumlah Dokumen</th>
                                                <th>Jenis Aset</th>
                                                <th>Status Verifikasi</th>
                                                <th>Verifikator</th>
                                                <th>Tanggal Verifikasi</th>
                                                <th>Lama Proses (hari)</th>
                                            </tr>
                                        </thead>
                                        <tbody id="laporanTableBody">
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

            // Load initial report data
            generateReport();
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

        // Fungsi untuk generate report
        function generateReport() {
            const params = new URLSearchParams({
                skpd: document.querySelector('input[name="skpd"]').value,
                jenis_aset: document.querySelector('select[name="jenis_aset"]').value,
                tanggal_dari: document.querySelector('input[name="tanggal_dari"]').value,
                tanggal_sampai: document.querySelector('input[name="tanggal_sampai"]').value,
                status_verifikasi: document.querySelector('select[name="status_verifikasi"]').value
            });

            fetch('api/admin/get_laporan_data.php?' + params.toString())
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        populateTable(data.data);
                        showToast('Laporan berhasil di-generate', 'success');
                    } else {
                        showToast('Error: ' + data.message, 'danger');
                    }
                })
                .catch(error => {
                    showToast('Error fetching data: ' + error.message, 'danger');
                });
        }

        // Fungsi untuk populate table
        function populateTable(data) {
            const tbody = document.getElementById('laporanTableBody');
            tbody.innerHTML = '';

            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="10" class="text-center">Tidak ada data ditemukan</td></tr>';
                return;
            }

            data.forEach(row => {
                const tr = document.createElement('tr');
                // Konversi tanggal ke format d-m-Y
                const tanggalUsulanFormatted = row.tanggal_usulan ? new Date(row.tanggal_usulan).toLocaleDateString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric' }).replace(/\//g, '-') : '-';
                const tanggalVerifikasiFormatted = row.tanggal_verifikasi ? new Date(row.tanggal_verifikasi).toLocaleDateString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric' }).replace(/\//g, '-') : '-';

                tr.innerHTML = `
                    <td>${row.no}</td>
                    <td>${tanggalUsulanFormatted}</td>
                    <td>${row.nomor_usulan}</td>
                    <td>${row.skpd}</td>
                    <td>${row.jumlah_dokumen}</td>
                    <td>${row.jenis_aset}</td>
                    <td>${row.status_verifikasi}</td>
                    <td>${row.verifikator}</td>
                    <td>${tanggalVerifikasiFormatted}</td>
                    <td>${row.lama_proses_hari}</td>
                `;
                tbody.appendChild(tr);
            });
        }

        function exportExcelAdmin() {
            const params = new URLSearchParams({
                skpd: document.querySelector('input[name="skpd"]').value,
                jenis_aset: document.querySelector('select[name="jenis_aset"]').value,
                tanggal_dari: document.querySelector('input[name="tanggal_dari"]').value,
                tanggal_sampai: document.querySelector('input[name="tanggal_sampai"]').value,
                status_verifikasi: document.querySelector('select[name="status_verifikasi"]').value
            }).toString();
            window.location.href = 'export_excel.php?' + params;
        }

        function exportPDFAdmin() {
            const params = new URLSearchParams({
                skpd: document.querySelector('input[name="skpd"]').value,
                jenis_aset: document.querySelector('select[name="jenis_aset"]').value,
                tanggal_dari: document.querySelector('input[name="tanggal_dari"]').value,
                tanggal_sampai: document.querySelector('input[name="tanggal_sampai"]').value,
                status_verifikasi: document.querySelector('select[name="status_verifikasi"]').value
            }).toString();
            window.open('export_pdf.php?' + params, '_blank');
        }

        // Fungsi untuk reset filter
        function resetFilter() {
            document.querySelector('input[name="skpd"]').value = '';
            document.querySelector('select[name="jenis_aset"]').value = '';
            document.querySelector('input[name="tanggal_dari"]').value = '';
            document.querySelector('input[name="tanggal_sampai"]').value = '';
            document.querySelector('select[name="status_verifikasi"]').value = '';
            generateReport();
        }
    </script>
</body>
</html>