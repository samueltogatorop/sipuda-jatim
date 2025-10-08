<?php
require_once '../config/auth.php';
require_once '../config/database.php';
requireRole(['admin', 'superadmin']);

$nomor_usulan = $_GET['nomor'] ?? '';
if (empty($nomor_usulan)) {
    header('Location: daftar-pra-usulan.php');
    exit;
}

// Asumsi: Fungsi untuk mengambil data usulan dan dokumen dari database
function getUsulanData($pdo, $nomor_usulan) {
    try {
        $sql = "SELECT
                    up.id,
                    up.nomor_usulan,
                    up.tanggal_usulan,
                    up.status_usulan,
                    s.nama_skpd,
                    ja.nama_jenis
                FROM usulan_penghapusan up
                LEFT JOIN skpd s ON up.skpd_id = s.id
                LEFT JOIN jenis_aset ja ON up.jenis_aset_id = ja.kode_jenis
                WHERE up.nomor_usulan = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nomor_usulan]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching usulan data: " . $e->getMessage());
        return null;
    }
}
$usulanData = getUsulanData($pdo, $nomor_usulan);

function getUsulanDocuments($pdo, $usulan_id) {
    try {
        $sql = "SELECT id, nama_dokumen, jenis_dokumen, file_path, status_validasi, catatan_validasi as catatan_admin FROM dokumen_usulan WHERE usulan_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$usulan_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching usulan documents: " . $e->getMessage());
        return [];
    }
}


function getJenisAsetList($pdo) {
    try {
        $sql = "SELECT nama_jenis FROM jenis_aset ORDER BY nama_jenis";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {
        error_log("Error fetching jenis aset list: " . $e->getMessage());
        return [];
    }
}

$usulanDocuments = $usulanData ? getUsulanDocuments($pdo, $usulanData['id']) : [];
$jenisAsetList = getJenisAsetList($pdo);

// Function to map jenis aset display names
function mapJenisAsetDisplay($nama_jenis) {
    $mapping = [
        'KIB C' => 'KIB C & D Bangunan, Jalan, Jembatan dan Irigasi',
        'KIB D' => 'Persediaan'
    ];
    return isset($mapping[$nama_jenis]) ? $mapping[$nama_jenis] : $nama_jenis;
}



?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPUDA JATIM - Verifikasi Pra Usulan</title>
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
                <div class="row mb-4 mt-4">
                    <div class="col-12">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h3 class="fw-bold text-primary mb-3">Verifikasi Pra Usulan - <?= htmlspecialchars($usulanData['nomor_usulan'] ?? '-') ?></h3>
                                <div class="row">
                                    <div class="col-md-3">
                                        <strong>SKPD:</strong> <?= htmlspecialchars($usulanData['nama_skpd'] ?? '-') ?>
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Jenis Aset:</strong> <?= !empty($usulanData['nama_jenis']) ? htmlspecialchars(mapJenisAsetDisplay($usulanData['nama_jenis'])) : 'Tidak ada data' ?>
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Tanggal Usulan:</strong> <?= htmlspecialchars($usulanData['tanggal_usulan'] ?? '-') ?>
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Status:</strong>
                                        <select id="statusUsulanSelect" class="form-select form-select-sm" aria-label="Status Usulan">
                                            <option value="sedang_proses_validasi" <?= ($usulanData['status_usulan'] ?? '') === 'sedang_proses_validasi' ? 'selected' : '' ?>>Menunggu Divalidasi</option>
                                            <option value="diterima" <?= ($usulanData['status_usulan'] ?? '') === 'diterima' ? 'selected' : '' ?>>Diterima</option>
                                            <option value="revisi" <?= ($usulanData['status_usulan'] ?? '') === 'revisi' ? 'selected' : '' ?>>Revisi</option>

                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">
                                    <i class="bi bi-file-check me-2"></i>Dokumen Wajib Verifikasi
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>No</th>
                                                <th>Jenis Dokumen</th>
                                                <th>Nama Dokumen</th>
                                                <th>Lihat / Preview</th>
                                                <th>Download</th>
                                                <th>Status Validasi</th>
                                                <th>Catatan Admin</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($usulanDocuments)) : ?>
                                                <tr>
                                                    <td colspan="7" class="text-center">Tidak ada dokumen yang ditemukan.</td>
                                                </tr>
                                            <?php else : ?>
                                                <?php foreach ($usulanDocuments as $index => $doc) : ?>
                                                    <tr>
                                                        <td><?= $index + 1 ?></td>
                                                        <td><?= htmlspecialchars($doc['jenis_dokumen']) ?></td>
                                                        <td><?= htmlspecialchars($doc['nama_dokumen']) ?></td>
                                                        <td>
                                                            <button class="btn btn-sm btn-info" onclick="previewDocument('<?= htmlspecialchars($doc['file_path']) ?>', '<?= htmlspecialchars($doc['nama_dokumen']) ?>')">
                                                                <i class="bi bi-eye"></i> Lihat
                                                            </button>
                                                        </td>
                                                        <td>
                                                            <button class="btn btn-sm btn-success" onclick="downloadDocument('<?= htmlspecialchars($doc['file_path']) ?>', '<?= htmlspecialchars($doc['nama_dokumen']) ?>')">
                                                                <i class="bi bi-download"></i> Download
                                                            </button>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $isSedangProsesValidasi = ($usulanData['status_usulan'] ?? '') === 'sedang_proses_validasi';
                                                            $isTidakSesuai = ($doc['status_validasi'] ?? '') === 'tidak_sesuai';
                                                            $disableSesuai = $isSedangProsesValidasi && $isTidakSesuai;
                                                            ?>
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="radio" name="validasi-<?= $doc['id'] ?>" id="sesuai-<?= $doc['id'] ?>" value="sesuai" <?= ($doc['status_validasi'] ?? '') === 'sesuai' ? 'checked' : '' ?> <?= $disableSesuai ? 'disabled' : '' ?>>
                                                                <label class="form-check-label" for="sesuai-<?= $doc['id'] ?>">Sesuai</label>
                                                            </div>
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="radio" name="validasi-<?= $doc['id'] ?>" id="tidak_sesuai-<?= $doc['id'] ?>" value="tidak_sesuai" <?= ($doc['status_validasi'] ?? '') === 'tidak_sesuai' ? 'checked' : '' ?>>
                                                                <label class="form-check-label" for="tidak_sesuai-<?= $doc['id'] ?>">Tidak Sesuai</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <textarea class="form-control form-control-sm" id="catatan-<?= $doc['id'] ?>" rows="2" placeholder="Catatan admin..."><?= htmlspecialchars($doc['catatan_admin'] ?? '') ?></textarea>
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

                <div class="row">
                    <div class="col-12">
            <div class="d-flex gap-3 justify-content-center">
                <a href="daftar-pra-usulan.php" class="btn btn-outline-secondary btn-lg px-4">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
                <button type="button" class="btn btn-success btn-lg px-4" onclick="confirmStatusUpdate()">
                    <i class="bi bi-send me-2"></i>Kirim Verifikasi
                </button>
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

        function previewDocument(filename, nama) {
            window.open('../download_file.php?path=' + encodeURIComponent(filename) + '&action=view&name=' + encodeURIComponent(nama), '_blank');
        }

        function downloadDocument(filename, nama) {
            window.location.href = '../download_file.php?path=' + encodeURIComponent(filename) + '&action=download&name=' + encodeURIComponent(nama);
        }

        function confirmStatusUpdate() {
            const statusSelect = document.getElementById('statusUsulanSelect');
            const selectedStatus = statusSelect.value;
            let confirmMessage = 'Apakah Anda yakin ingin mengubah status usulan menjadi "' + statusSelect.options[statusSelect.selectedIndex].text + '"?';

            if (confirm(confirmMessage)) {
                kirimVerifikasi();
            }
        }

        function kirimVerifikasi() {
            // Validate that all documents have a selected validation status
            const radioGroups = {};
            const radios = document.querySelectorAll('input[type="radio"]');
            radios.forEach(radio => {
                const name = radio.name;
                if (!radioGroups[name]) {
                    radioGroups[name] = false;
                }
                if (radio.checked) {
                    radioGroups[name] = true;
                }
            });

            for (const group in radioGroups) {
                if (!radioGroups[group]) {
                    alert('Status validasi untuk semua dokumen harus dipilih (Sesuai/Tidak Sesuai).');
                    return;
                }
            }

            if (confirm('Apakah Anda yakin ingin mengirim hasil verifikasi ini?')) {
                // Collect validation data
                const validations = {};
                const radioButtons = document.querySelectorAll('input[type="radio"]:checked');
                const textareas = document.querySelectorAll('textarea');

                radioButtons.forEach(radio => {
                    const docId = radio.name.replace('validasi-', '');
                    if (!validations[docId]) {
                        validations[docId] = {};
                    }
                    validations[docId].status = radio.value;
                });

                textareas.forEach(textarea => {
                    const docId = textarea.id.replace('catatan-', '');
                    if (!validations[docId]) {
                        validations[docId] = {};
                    }
                    validations[docId].catatan = textarea.value;
                });

                // Send data to API
                console.log('Sending data:', {
                    usulan_id: <?php echo json_encode($usulanData['id'] ?? ''); ?>,
                    status_usulan: document.getElementById('statusUsulanSelect').value,
                    validations: validations
                });

                fetch('api/admin/send_verifikasi.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        usulan_id: <?php echo json_encode($usulanData['id'] ?? ''); ?>,
                        status_usulan: document.getElementById('statusUsulanSelect').value,
                        validations: validations
                    })
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Response data:', data);
                    if (data.success) {
                        showToast('Hasil verifikasi berhasil dikirim ke user SKPD!', 'success');
                        // Clear the form fields
                        document.querySelectorAll('input[type="radio"]').forEach(radio => radio.checked = false);
                        document.querySelectorAll('textarea').forEach(textarea => textarea.value = '');
                        setTimeout(() => {
                            window.location.href = 'daftar-pra-usulan.php';
                        }, 2000);
                    } else {
                        showToast(data.message + (data.debug ? ' (Debug: ' + data.debug + ')' : ''), 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Terjadi kesalahan saat mengirim verifikasi: ' + error.message, 'danger');
                });
            }
        }
    </script>
</body>
</html>