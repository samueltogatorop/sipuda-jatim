<?php
require_once 'config/database.php';
require_once 'config/auth.php';

// Require user to be logged in
requireLogin();

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input
    $year = date('Y');
    $stmt = $pdo->prepare("SELECT MAX(CAST(SUBSTRING(nomor_usulan, 5, 3) AS UNSIGNED)) AS max_number FROM usulan_penghapusan WHERE nomor_usulan LIKE 'USL/%/$year'");
    $stmt->execute();
    $max_number = $stmt->fetchColumn();
    $new_number = $max_number ? $max_number + 1 : 1;
    $nomor_usulan = 'USL/' . str_pad($new_number, 3, '0', STR_PAD_LEFT) . "/$year";

    // Get SKPD ID from user's SKPD name
    $user_skpd_name = $_SESSION['user_skpd'] ?? '';
    $stmt = $pdo->prepare("SELECT id FROM skpd WHERE nama_skpd = ?");
    $stmt->execute([$user_skpd_name]);
    $skpd_id = $stmt->fetchColumn();

    if (!$skpd_id) {
        die("Error: SKPD tidak ditemukan untuk pengguna ini.");
    }

    $jenis_aset_id = 'B'; // KIB B corresponds to ID B
    $tanggal_usulan = date('Y-m-d');

    // Get sub_jenis_aset from jenisPeralatan
    $jenisPeralatan = trim($_POST['jenisPeralatan'] ?? '');

    // Debug: Log the received value
    error_log("DEBUG: Received jenisPeralatan = '$jenisPeralatan'");

    $sub_jenis_aset = '';
    if ($jenisPeralatan === 'kendaraan') {
        $sub_jenis_aset = 'kendaraan_bermotor';
    } elseif ($jenisPeralatan === 'selain_kendaraan') {
        $sub_jenis_aset = 'selain_kendaraan_bermotor';
    }

    // Debug: Log the assigned sub_jenis_aset
    error_log("DEBUG: Assigned sub_jenis_aset = '$sub_jenis_aset'");

    // Prepare SQL for usulan_penghapusan
    $stmt = $pdo->prepare("INSERT INTO usulan_penghapusan (nomor_usulan, skpd_id, jenis_aset_id, tanggal_usulan, sub_jenis_aset) VALUES (?, ?, ?, ?, ?)");

    // Set initial status
    $status_usulan = 'sedang_proses_validasi';
    if ($stmt->execute([$nomor_usulan, $skpd_id, $jenis_aset_id, $tanggal_usulan, $sub_jenis_aset])) {
        $usulan_id = $pdo->lastInsertId(); // Get the last inserted ID for dokumen_usulan

        // Handle file uploads
        $uploaded_files = [];
        // Mapping jenis dokumen field ke nama lengkap
        $jenisDokumenMapping = [
            'ba_pengecekan' => 'Berita Acara Pengecekan BMD (Reklas dari AT ke AL)',
            'lampiran_barang' => 'Lampiran Daftar Barang (Wajib dari SIMAS)',
            'dokumentasi' => 'Dokumentasi Fisik',
            'dok_pendukung' => 'Dokumen Pendukung',
            'stnk' => 'Dokumen STNK',
            'bpkb' => 'Dokumen Kepemilikan Kendaraan Bermotor (BPKB)',
            'penaksiran_dishub' => 'Hasil Penaksiran dari Dinas Perhubungan (untuk kendaraan)',
            'pemeriksaan_alat_besar' => 'Hasil Pemeriksaan Teknis untuk alat besar darat dan alat besar bantu (untuk Rumah Sakit)'
        ];

        foreach ($_FILES as $field_name => $file_data) {
            // Handle single file uploads
            if (!is_array($file_data['error'])) {
                if ($file_data['error'] === UPLOAD_ERR_OK) {
                    $file_path = 'uploads/' . time() . '_' . basename($file_data['name']);
                    if (move_uploaded_file($file_data['tmp_name'], $file_path)) {
                        $uploaded_files[] = $file_path;

                        // Tentukan nama dokumen lengkap
                        $nama_dokumen_lengkap = $jenisDokumenMapping[$field_name] ?? $file_data['name'];

                        // Insert document data into dokumen_usulan
                        $stmt_doc = $pdo->prepare("INSERT INTO dokumen_usulan (usulan_id, nama_dokumen, jenis_dokumen, file_path) VALUES (?, ?, ?, ?)");
                        $stmt_doc->execute([$usulan_id, $nama_dokumen_lengkap, $field_name, $file_path]);
                    }
                }
            } else {
                // Handle multiple file uploads
                foreach ($file_data['error'] as $key => $error) {
                    if ($error === UPLOAD_ERR_OK) {
                        $file_path = 'uploads/' . time() . '_' . basename($file_data['name'][$key]);
                        if (move_uploaded_file($file_data['tmp_name'][$key], $file_path)) {
                            $uploaded_files[] = $file_path;

                            // Tentukan nama dokumen lengkap
                            $nama_dokumen_lengkap = $jenisDokumenMapping[$field_name] ?? $file_data['name'][$key];

                            // Insert document data into dokumen_usulan
                            $stmt_doc = $pdo->prepare("INSERT INTO dokumen_usulan (usulan_id, nama_dokumen, jenis_dokumen, file_path) VALUES (?, ?, ?, ?)");
                            $stmt_doc->execute([$usulan_id, $nama_dokumen_lengkap, $field_name, $file_path]);
                        }
                    }
                }
            }
        }

        // Set the initial status
        $stmt_status = $pdo->prepare("UPDATE usulan_penghapusan SET status_usulan = ? WHERE id = ?");
        $stmt_status->execute([$status_usulan, $usulan_id]);

        // Redirect to status-usulan.php
        header('Location: status-usulan.php');
        exit;
    } else {
        echo "Gagal mengirim usulan penghapusan.";
    }
}
?>
