<?php
require_once '../config/auth.php';
require_once '../config/database.php';
requireRole(['superadmin', 'admin']);

// Asumsi: Fungsi untuk mengambil data dinamis untuk filter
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

function getAdminVerificators($pdo) {
    try {
        $sql = "SELECT id, username FROM users WHERE role IN ('admin', 'superadmin') ORDER BY username ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching Admin list: " . $e->getMessage());
        return [];
    }
}

$skpdList = getSKPDList($pdo);
$jenisAsetList = getJenisAsetList($pdo);
$adminList = getAdminVerificators($pdo);

// Asumsi: Anda memiliki endpoint API yang sama untuk mengambil data usulan
// Kita akan menggunakan AJAX untuk memuat data ini secara dinamis.
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPUDA JATIM - Proses Usulan</title>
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
                <a href="proses-usulan-admin.php" class="list-group-item list-group-item-action active">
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
                        <h2 class="fw-bold text-primary mb-3">Proses Usulan</h2>
                    </div>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-xl-2 col-md-4">
                        <div class="card bg-secondary text-white">
                            <div class="card-body text-center">
                                <i class="bi bi-hourglass-split fs-1 mb-2"></i>
                                <h6 class="card-title">Menunggu</h6>
                                <h3 class="mb-0">12</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-4">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <i class="bi bi-eye fs-1 mb-2"></i>
                                <h6 class="card-title">Sedang Diperiksa</h6>
                                <h3 class="mb-0">8</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-4">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center">
                                <i class="bi bi-gear fs-1 mb-2"></i>
                                <h6 class="card-title">Dalam Verifikasi</h6>
                                <h3 class="mb-0">15</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-4">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <i class="bi bi-check-square fs-3 mb-3"></i>
                                <h6 class="card-title">Menunggu Approval</h6>
                                <h3 class="mb-0">6</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-4">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <i class="bi bi-check-circle fs-1 mb-2"></i>
                                <h6 class="card-title">Selesai</h6>
                                <h3 class="mb-0">95</h3>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="bi bi-list-check me-2"></i>Monitoring Proses Usulan
                                </h5>
                                <div>
                                    <button class="btn btn-light btn-sm me-2" onclick="exportExcel()">
                                        <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
                                    </button>
                                    <button class="btn btn-light btn-sm" onclick="exportPDF()">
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
                                                <th>Nomor Usulan</th>
                                                <th>SKPD</th>
                                                <th>Jenis Aset</th>
                                                <th>Jumlah Item</th>
                                                <th>Total Nilai</th>
                                                <th>Tanggal Usulan</th>
                                                <th>Admin Verifikator</th>
                                                <th>Status Proses</th>
                                                <th>Progress</th>
                                                <th>Prioritas</th>
                                                <th>Estimasi Selesai</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="prosesUsulanTableBody">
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
        document.addEventListener('DOMContentLoaded', function() {
            // Fungsionalitas sidebar
            const wrapper = document.getElementById("wrapper");
            const menuToggle = document.getElementById("menu-toggle");
            if (menuToggle) {
                menuToggle.addEventListener("click", function(e) {
                    e.preventDefault();
                    wrapper.classList.toggle("toggled");
                });
            }
            loadProsesUsulanData();
        });
        
        // Fungsi Toast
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

        // Fungsionalitas data dan filter
        function loadProsesUsulanData(filters = {}) {
            let url = 'api/get_proses_usulan.php';
            let params = new URLSearchParams(filters).toString();
            if (params) {
                url += '?' + params;
            }

            fetch(url)
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        displayProsesUsulanTable(data.data);
                    } else {
                        console.error('Failed to load usulan data:', data.message);
                        showToast('Gagal memuat data usulan: ' + data.message, 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Terjadi kesalahan saat mengambil data.', 'danger');
                });
        }

        function displayProsesUsulanTable(usulanData) {
            const tbody = document.getElementById('prosesUsulanTableBody');
            tbody.innerHTML = '';
            
            if (usulanData.length === 0) {
                tbody.innerHTML = `<tr><td colspan="13" class="text-center">Tidak ada data usulan yang ditemukan.</td></tr>`;
                return;
            }

            usulanData.forEach((usulan, index) => {
                let statusBadge = '';
                let progressColor = '';
                switch (usulan.status_proses) {
                    case 'menunggu':
                        statusBadge = `<span class="badge bg-secondary">Menunggu</span>`;
                        progressColor = 'bg-secondary';
                        break;
                    case 'diperiksa':
                        statusBadge = `<span class="badge bg-info">Sedang Diperiksa</span>`;
                        progressColor = 'bg-info';
                        break;
                    case 'verifikasi':
                        statusBadge = `<span class="badge bg-warning">Dalam Verifikasi</span>`;
                        progressColor = 'bg-warning';
                        break;
                    case 'approval':
                        statusBadge = `<span class="badge bg-primary">Menunggu Approval</span>`;
                        progressColor = 'bg-primary';
                        break;
                    case 'selesai':
                        statusBadge = `<span class="badge bg-success">Selesai</span>`;
                        progressColor = 'bg-success';
                        break;
                    case 'revisi':
                        statusBadge = `<span class="badge bg-danger">Revisi</span>`;
                        progressColor = 'bg-danger';
                        break;
                    default:
                        statusBadge = `<span class="badge bg-secondary">${usulan.status_proses}</span>`;
                        progressColor = 'bg-secondary';
                }

                let prioritasBadge = '';
                switch (usulan.prioritas) {
                    case 'tinggi': prioritasBadge = `<span class="badge bg-danger">Tinggi</span>`; break;
                    case 'normal': prioritasBadge = `<span class="badge bg-success">Normal</span>`; break;
                    case 'rendah': prioritasBadge = `<span class="badge bg-primary">Rendah</span>`; break;
                    default: prioritasBadge = `<span class="badge bg-secondary">-</span>`;
                }
                
                const actions = `
                    <div class="btn-group" role="group">
                        <button class="btn btn-sm btn-primary" onclick="viewProcessDetail(${usulan.id})" title="Detail Proses">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button class="btn btn-sm btn-info" onclick="sendReminder(${usulan.id})" title="Kirim Reminder">
                            <i class="bi bi-bell"></i>
                        </button>
                        <button class="btn btn-sm btn-warning" onclick="escalate(${usulan.id})" title="Escalate">
                            <i class="bi bi-arrow-up"></i>
                        </button>
                        <button class="btn btn-sm btn-success" onclick="downloadResult(${usulan.id})" title="Download Hasil">
                            <i class="bi bi-download"></i>
                        </button>
                    </div>
                `;
                
                const row = `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${usulan.nomor_usulan}</td>
                        <td>${usulan.nama_skpd}</td>
                        <td>${usulan.nama_jenis}</td>
                        <td>${usulan.jumlah_item || '-'}</td>
                        <td>Rp ${parseFloat(usulan.total_nilai).toLocaleString('id-ID')}</td>
                        <td>${usulan.tanggal_usulan}</td>
                        <td>${usulan.admin_verifikator || '-'}</td>
                        <td>${statusBadge}</td>
                        <td>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar ${progressColor}" role="progressbar" style="width: ${usulan.progress}%" aria-valuenow="${usulan.progress}" aria-valuemin="0" aria-valuemax="100">${usulan.progress}%</div>
                            </div>
                        </td>
                        <td>${prioritasBadge}</td>
                        <td>${usulan.estimasi_selesai || '-'}</td>
                        <td>${actions}</td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        }

        function applyProcessFilter() {
            const filters = {};
            filters.skpd = document.getElementById('filterProsesSKPD').value;
            filters.jenis_aset = document.getElementById('filterProsesJenisAset').value;
            filters.status = document.getElementById('filterProsesStatus').value;
            filters.tanggal_dari = document.getElementById('filterProsesTanggalDari').value;
            filters.tanggal_sampai = document.getElementById('filterProsesTanggalSampai').value;
            
            loadProsesUsulanData(filters);
            showToast('Filter diterapkan', 'info');
        }

        function resetProcessFilter() {
            document.getElementById('filterProsesSKPD').value = '';
            document.getElementById('filterProsesJenisAset').value = '';
            document.getElementById('filterProsesStatus').value = '';
            document.getElementById('filterProsesTanggalDari').value = '';
            document.getElementById('filterProsesTanggalSampai').value = '';
            loadProsesUsulanData();
            showToast('Filter direset', 'info');
        }

        function viewProcessDetail(id) {
            showToast(`Melihat detail proses usulan dengan ID: ${id}`, 'info');
            // Logika untuk menampilkan detail
        }

        function sendReminder(id) {
            if (confirm('Kirim reminder ke admin yang menangani usulan ini?')) {
                showToast(`Reminder berhasil dikirim untuk usulan ID: ${id}`, 'success');
            }
        }

        function escalate(id) {
            if (confirm('Escalate usulan ini ke level yang lebih tinggi?')) {
                showToast(`Usulan ID ${id} berhasil di-escalate`, 'success');
            }
        }

        function downloadResult(id) {
            showToast(`Download hasil verifikasi usulan ID: ${id}`, 'info');
        }

        function reassignProcess(id) {
            showToast(`Reassign proses usulan ID: ${id}`, 'info');
        }

        function requestRevision(id) {
            showToast(`Request revisi untuk usulan ID: ${id}`, 'info');
        }
        
        function exportExcel() {
            showToast('Export ke Excel...', 'info');
        }
        function exportPDF() {
            showToast('Export ke PDF...', 'info');
        }
    </script>
</body>
</html>