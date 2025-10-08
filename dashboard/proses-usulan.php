<?php
require_once '../config/auth.php';
requireRole(['superadmin']);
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
                <a href="pra-usulan.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-file-earmark-text me-2"></i>Pra Usulan
                </a>
                <a href="proses-usulan.php" class="list-group-item list-group-item-action active">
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
                        <h2 class="fw-bold text-primary">Proses Usulan</h2>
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
                    <div class="col-xl-2 col-md-4">
                        <div class="card bg-danger text-white">
                            <div class="card-body text-center">
                                <i class="bi bi-x-circle fs-1 mb-2"></i>
                                <h6 class="card-title">Revisi</h6>
                                <h3 class="mb-0">16</h3>
                            </div>
                        </div>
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
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">SKPD</label>
                                        <select class="form-select" id="filterProsesSKPD">
                                            <option value="">Semua SKPD</option>
                                            <option value="dinas-pendidikan">Dinas Pendidikan</option>
                                            <option value="dinas-kesehatan">Dinas Kesehatan</option>
                                            <option value="dinas-pu">Dinas PU</option>
                                            <option value="dinas-sosial">Dinas Sosial</option>
                                            <option value="bpkad">BPKAD</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Jenis Aset</label>
                                        <select class="form-select" id="filterProsesJenisAset">
                                            <option value="">Semua Jenis</option>
                                            <option value="kib-a">KIB A - Tanah</option>
                                            <option value="kib-b">KIB B - Peralatan & Mesin</option>
                                            <option value="kib-c">KIB C - Bangunan</option>
                                            <option value="kib-d">KIB D - Obat-obatan</option>
                                            <option value="kib-e">KIB E - Hewan Ternak</option>
                                            <option value="kib-f">KIB F - KDP & ATB</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Status</label>
                                        <select class="form-select" id="filterProsesStatus">
                                            <option value="">Semua Status</option>
                                            <option value="menunggu">Menunggu</option>
                                            <option value="diperiksa">Sedang Diperiksa</option>
                                            <option value="verifikasi">Dalam Verifikasi</option>
                                            <option value="approval">Menunggu Approval</option>
                                            <option value="selesai">Selesai</option>
                                            <option value="revisi">Revisi</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Tanggal Dari</label>
                                        <input type="date" class="form-control" id="filterProsesTanggalDari">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Tanggal Sampai</label>
                                        <input type="date" class="form-control" id="filterProsesTanggalSampai">
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12">
                                        <button class="btn btn-primary me-2" onclick="applyProcessFilter()">
                                            <i class="bi bi-search me-2"></i>Filter
                                        </button>
                                        <button class="btn btn-outline-secondary" onclick="resetProcessFilter()">
                                            <i class="bi bi-arrow-clockwise me-2"></i>Reset
                                        </button>
                                    </div>
                                </div>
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
                                        <tbody>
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

        // Fungsionalitas placeholder untuk tombol aksi
        function viewProcessDetail(id) {
            showToast(`Melihat detail proses usulan dengan ID: ${id}`, 'info');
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

        function assignToAdmin(id) {
            showToast(`Assign usulan ID ${id} ke admin`, 'info');
        }

        function setPriority(id) {
            showToast(`Set prioritas untuk usulan ID: ${id}`, 'info');
        }

        function applyProcessFilter() {
            showToast('Filter proses diterapkan', 'info');
        }

        function resetProcessFilter() {
            document.getElementById('filterProsesSKPD').value = '';
            document.getElementById('filterProsesJenisAset').value = '';
            document.getElementById('filterProsesStatus').value = '';
            document.getElementById('filterProsesTanggalDari').value = '';
            document.getElementById('filterProsesTanggalSampai').value = '';
            showToast('Filter direset', 'info');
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