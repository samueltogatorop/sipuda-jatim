<?php
require_once '../config/auth.php';
require_once '../config/database.php';
// 1. Perubahan: Hanya untuk superadmin
requireRole(['superadmin']);

$nomor_usulan = $_GET['nomor'] ?? '';
if (empty($nomor_usulan)) {
    header('Location: pra-usulan.php'); // Redirect ke halaman list superadmin
    exit;
}

// Fungsi untuk mengambil data usulan (sama seperti sebelumnya)
function getUsulanData($pdo, $nomor_usulan) {
    try {
        $sql = "SELECT
                    up.id, up.nomor_usulan, up.tanggal_usulan, up.status_usulan,
                    s.nama_skpd, ja.nama_jenis, up.catatan_verifikasi
                FROM usulan_penghapusan up
                LEFT JOIN skpd s ON up.skpd_id = s.id
                LEFT JOIN jenis_aset ja ON up.jenis_aset_id = ja.id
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

// Dari database Anda, nama tabelnya adalah 'dokumen_usulan', bukan 'usulan_dokumen'. Saya sesuaikan.
function getUsulanDocuments($pdo, $usulan_id) {
    try {
        // 2. Perubahan: Nama tabel disesuaikan dengan SQL dump ('dokumen_usulan')
        // dan kolom 'catatan_validasi' & 'status_validasi'
        $sql = "SELECT id, nama_dokumen, file_path, status_validasi, catatan_validasi FROM dokumen_usulan WHERE usulan_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$usulan_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching usulan documents: " . $e->getMessage());
        return [];
    }
}
$usulanDocuments = $usulanData ? getUsulanDocuments($pdo, $usulanData['id']) : [];

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPUDA JATIM - Persetujuan Usulan</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        /* CSS Anda bisa disalin penuh dari file sebelumnya, saya singkat di sini */
        body { font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; overflow-x: hidden; background-color: #f8f9fa; }
        #wrapper { display: flex; transition: all 0.3s ease; }
        #sidebar-wrapper { min-width: 250px; max-width: 250px; background-color: #0d6efd; color: white; transition: all 0.3s ease; position: fixed; height: 100%; z-index: 1000; }
        #wrapper.toggled #sidebar-wrapper { margin-left: -250px; }
        #page-content-wrapper { flex-grow: 1; margin-left: 250px; transition: all 0.3s ease; padding: 20px; }
        #wrapper.toggled #page-content-wrapper { margin-left: 0; }
        .sidebar-heading { padding: 20px 15px; font-size: 1.2rem; font-weight: bold; border-bottom: 1px solid rgba(255, 255, 255, 0.1); display: flex; align-items: center; }
        .sidebar-list .list-group-item { background-color: transparent; color: white; border: none; padding: 15px 20px; transition: all 0.2s ease; display: flex; align-items: center; }
        .sidebar-list .list-group-item:hover, .sidebar-list .list-group-item.active { background-color: rgba(255, 255, 255, 0.2); font-weight: bold; }
        .sidebar-list .list-group-item i { font-size: 1.2rem; width: 30px; }
        .sidebar-footer { position: absolute; bottom: 0; width: 100%; padding: 15px; border-top: 1px solid rgba(255, 255, 255, 0.1); font-size: 0.9rem; display: flex; justify-content: space-between; align-items: center; }
        .sidebar-footer a { color: white; text-decoration: none; }
    </style>
</head>
<body>
    <div class="d-flex" id="wrapper">
        <div id="sidebar-wrapper">
             <div class="sidebar-heading"><i class="bi bi-building me-2"></i>SIPUDA JATIM</div>
            <div class="list-group list-group-flush sidebar-list">
                <a href="superadmin.php" class="list-group-item list-group-item-action"> ... </a>
                <a href="pra-usulan.php" class="list-group-item list-group-item-action active">
                    <i class="bi bi-file-earmark-text me-2"></i>Pra Usulan
                </a>
                </div>
            <div class="sidebar-footer">
                <div class="text-white"><i class="bi bi-person-circle me-1"></i>Superadmin</div>
                <a href="../logout.php" class="btn btn-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </div>
        </div>
        <div id="page-content-wrapper">
            <nav class="navbar navbar-light bg-light border-bottom sticky-top">
                <button class="btn btn-primary" id="menu-toggle"><i class="bi bi-list"></i></button>
            </nav>
            <div class="container-fluid">
                <div class="row mb-4 mt-4">
                    <div class="col-12">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h3 class="fw-bold text-primary mb-3">Persetujuan Usulan - <?= htmlspecialchars($usulanData['nomor_usulan'] ?? '-') ?></h3>
                                <div class="row">
                                    <div class="col-md-3"><strong>SKPD:</strong> <?= htmlspecialchars($usulanData['nama_skpd'] ?? '-') ?></div>
                                    <div class="col-md-3"><strong>Jenis Aset:</strong> <?= htmlspecialchars($usulanData['nama_jenis'] ?? '-') ?></div>
                                    <div class="col-md-3"><strong>Tanggal Usulan:</strong> <?= htmlspecialchars($usulanData['tanggal_usulan'] ?? '-') ?></div>
                                    <div class="col-md-3"><strong>Status:</strong> <span class="badge bg-info"><?= htmlspecialchars($usulanData['status_usulan'] ?? '-') ?></span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="bi bi-file-check me-2"></i>Hasil Verifikasi Dokumen oleh Admin</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>No</th>
                                                <th>Nama Dokumen Wajib</th>
                                                <th>Preview</th>
                                                <th>Status Validasi (Admin)</th>
                                                <th>Catatan Admin</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($usulanDocuments as $index => $doc) : ?>
                                                <tr>
                                                    <td><?= $index + 1 ?></td>
                                                    <td><?= htmlspecialchars($doc['nama_dokumen']) ?></td>
                                                    <td>
                                                        <a href="<?= htmlspecialchars($doc['file_path']) ?>" target="_blank" class="btn btn-sm btn-info">
                                                            <i class="bi bi-eye"></i> Lihat
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="validasi-<?= $doc['id'] ?>" value="sesuai" <?= ($doc['status_validasi'] ?? '') === 'sesuai' ? 'checked' : '' ?> disabled>
                                                            <label class="form-check-label">Sesuai</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="validasi-<?= $doc['id'] ?>" value="tidak_sesuai" <?= ($doc['status_validasi'] ?? '') === 'tidak_sesuai' ? 'checked' : '' ?> disabled>
                                                            <label class="form-check-label">Tidak Sesuai</label>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <textarea class="form-control form-control-sm" rows="1" readonly><?= htmlspecialchars($doc['catatan_validasi'] ?? '') ?></textarea>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="bi bi-gavel me-2"></i>Keputusan Superadmin</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Ambil Keputusan:</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="keputusan" id="setujui" value="disetujui" required>
                                        <label class="form-check-label" for="setujui">
                                            <strong>Setujui</strong> - Usulan ini akan diproses lebih lanjut.
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="keputusan" id="revisi" value="revisi" required>
                                        <label class="form-check-label" for="revisi">
                                            <strong>Revisi</strong> - Usulan ini akan dikembalikan ke SKPD.
                                        </label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="catatanSuperadmin" class="form-label fw-bold">Catatan / Alasan Keputusan:</label>
                                    <textarea class="form-control" id="catatanSuperadmin" rows="3" placeholder="Berikan catatan atau alasan penolakan jika diperlukan..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="d-flex gap-3 justify-content-center">
                            <a href="pra-usulan.php" class="btn btn-outline-secondary btn-lg px-4">
                                <i class="bi bi-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="button" class="btn btn-success btn-lg px-4" onclick="simpanKeputusan()">
                                <i class="bi bi-send me-2"></i>Simpan Keputusan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        // Fungsi sidebar dan toast bisa disalin dari file sebelumnya

        // 5. Perubahan: Fungsi Javascript untuk menyimpan keputusan superadmin
        function simpanKeputusan() {
            const keputusan = document.querySelector('input[name="keputusan"]:checked');
            const catatan = document.getElementById('catatanSuperadmin').value;

            if (!keputusan) {
                showToast('Silakan pilih "Setujui" atau "Revisi" terlebih dahulu.', 'danger');
                return;
            }

            if (keputusan.value === 'revisi' && catatan.trim() === '') {
                 showToast('Catatan/alasan wajib diisi jika usulan direvisi.', 'danger');
                return;
            }

            if (confirm(`Anda yakin ingin ${keputusan.value === 'disetujui' ? 'MENYETUJUI' : 'MEREVISI'} usulan ini?`)) {
                
                // Di sini Anda akan mengirim data ke server via Fetch API
                // const usulanId = <?= $usulanData['id'] ?? 'null' ?>;
                // fetch('api/proses_persetujuan.php', {
                //     method: 'POST',
                //     headers: {'Content-Type': 'application/json'},
                //     body: JSON.stringify({
                //         usulan_id: usulanId,
                //         keputusan: keputusan.value,
                //         catatan: catatan
                //     })
                // })
                // .then(response => response.json())
                // .then(data => {
                //      if (data.success) {
                //          showToast('Keputusan berhasil disimpan!', 'success');
                //          setTimeout(() => window.location.href = 'pra-usulan.php', 2000);
                //      } else {
                //          showToast(data.message, 'danger');
                //      }
                // });

                // Placeholder untuk simulasi
                showToast('Keputusan berhasil disimpan!', 'success');
                setTimeout(() => {
                    window.location.href = 'pra-usulan.php';
                }, 2000);
            }
        }
    </script>
</body>
</html>