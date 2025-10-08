<?php
require_once 'config/database.php';
require_once 'config/auth.php';

// Require user to be logged in
requireLogin();

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usulan_id = $_POST['usulan_id'] ?? '';

    if (empty($usulan_id)) {
        die("Error: ID Usulan tidak ditemukan.");
    }

    // Verify the proposal exists and is in revision status
    try {
        $stmt = $pdo->prepare("SELECT status_usulan FROM usulan_penghapusan WHERE id = ?");
        $stmt->execute([$usulan_id]);
        $proposal = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$proposal) {
            die("Error: Usulan tidak ditemukan.");
        }

        if ($proposal['status_usulan'] !== 'revisi') {
            die("Error: Usulan tidak dalam status revisi.");
        }

    } catch (PDOException $e) {
        error_log("Error verifying proposal: " . $e->getMessage());
        die("Error: Gagal memverifikasi usulan.");
    }

    // Handle file uploads
    $uploaded_files = [];
    $upload_success = true;
    $error_messages = [];

    // Mapping jenis dokumen field ke nama lengkap
    $jenisDokumenMapping = [
        'ba_pengecekan' => 'Berita Acara Pengecekan BMD (Reklas dari AT ke AL)',
        'lampiran_barang' => 'Lampiran Daftar Barang (Wajib dari SIMAS)',
        'dokumentasi' => 'Dokumentasi Fisik',
        'dok_pendukung' => 'Dokumen Pendukung',
        'surat_pernyataan' => 'Surat Pernyataan Pengguna Barang',
        'stnk' => 'Dokumen STNK',
        'bpkb' => 'Dokumen Kepemilikan Kendaraan Bermotor (BPKB)',
        'penaksiran_dishub' => 'Hasil Penaksiran dari Dinas Perhubungan (untuk kendaraan)',
        'pemeriksaan_alat_besar' => 'Hasil Pemeriksaan Teknis untuk alat besar darat dan alat besar bantu (untuk Rumah Sakit)'
    ];

    foreach ($_FILES as $field_name => $file_data) {
        // Skip if no file uploaded
        if ($file_data['error'] === UPLOAD_ERR_NO_FILE) {
            continue;
        }

        // Handle single file uploads
        if (!is_array($file_data['error'])) {
            if ($file_data['error'] === UPLOAD_ERR_OK) {
                $result = processSingleFile($file_data, $field_name, $usulan_id, $jenisDokumenMapping);
                if ($result['success']) {
                    $uploaded_files[] = $result['file_path'];
                } else {
                    $upload_success = false;
                    $error_messages[] = $result['message'];
                }
            } else {
                $upload_success = false;
                $error_messages[] = "Error uploading file for $field_name: " . getUploadErrorMessage($file_data['error']);
            }
        } else {
            // Handle multiple file uploads
            foreach ($file_data['error'] as $key => $error) {
                if ($error === UPLOAD_ERR_OK) {
                    $single_file_data = [
                        'name' => $file_data['name'][$key],
                        'type' => $file_data['type'][$key],
                        'tmp_name' => $file_data['tmp_name'][$key],
                        'error' => $file_data['error'][$key],
                        'size' => $file_data['size'][$key]
                    ];

                    $result = processSingleFile($single_file_data, $field_name, $usulan_id, $jenisDokumenMapping);
                    if ($result['success']) {
                        $uploaded_files[] = $result['file_path'];
                    } else {
                        $upload_success = false;
                        $error_messages[] = $result['message'];
                    }
                } else {
                    $upload_success = false;
                    $error_messages[] = "Error uploading file $key for $field_name: " . getUploadErrorMessage($error);
                }
            }
        }
    }

    if ($upload_success && count($uploaded_files) > 0) {
        // Update proposal status back to validation process
        try {
            $stmt_update_status = $pdo->prepare("UPDATE usulan_penghapusan SET status_usulan = 'sedang_proses_validasi', updated_at = NOW() WHERE id = ?");
            $stmt_update_status->execute([$usulan_id]);

            // Log the status change
            $user_id = $_SESSION['user_id'] ?? 1;
            $stmt_log = $pdo->prepare("INSERT INTO log_aktivitas (user_id, aktivitas, deskripsi) VALUES (?, ?, ?)");
            $stmt_log->execute([$user_id, 'Upload Dokumen Revisi', "Upload dokumen revisi untuk usulan ID: $usulan_id - Status diubah ke 'Sedang Proses Validasi'"]);

            // Log the status change for admin notification
            $stmt_admin_log = $pdo->prepare("INSERT INTO log_aktivitas (user_id, aktivitas, deskripsi) VALUES (?, ?, ?)");
            $stmt_admin_log->execute([1, 'Usulan Kembali ke Validasi', "Usulan ID: $usulan_id telah direvisi dan dikembalikan ke proses validasi oleh user ID: $user_id"]);

        } catch (PDOException $e) {
            error_log("Error updating proposal status: " . $e->getMessage());
            // Don't fail the entire process if logging fails
        }

        // Redirect back with success message
        header("Location: upload-tambahan.php?id=$usulan_id&success=1");
        exit;
    } else {
        // Redirect back with error message
        $error_msg = urlencode(implode('; ', $error_messages));
        header("Location: upload-tambahan.php?id=$usulan_id&error=$error_msg");
        exit;
    }
}

function processSingleFile($file_data, $field_name, $usulan_id, $jenisDokumenMapping) {
    global $pdo;

    // Validate file size (5MB limit)
    if ($file_data['size'] > 5 * 1024 * 1024) {
        return ['success' => false, 'message' => "File $field_name terlalu besar. Maksimal 5MB."];
    }

    // Validate file type based on field
    $allowed_types = getAllowedFileTypes($field_name);
    $file_extension = strtolower(pathinfo($file_data['name'], PATHINFO_EXTENSION));

    if (!in_array($file_extension, $allowed_types)) {
        return ['success' => false, 'message' => "Tipe file tidak diizinkan untuk $field_name. Tipe yang diizinkan: " . implode(', ', $allowed_types)];
    }

    // Generate unique filename
    $timestamp = time();
    $random_string = substr(md5(uniqid()), 0, 8);
    $new_filename = $timestamp . '_' . $random_string . '_' . basename($file_data['name']);
    $file_path = 'uploads/' . $new_filename;

    // Move uploaded file
    if (move_uploaded_file($file_data['tmp_name'], $file_path)) {
        // Determine document name
        $nama_dokumen_lengkap = $jenisDokumenMapping[$field_name] ?? $file_data['name'];

        // Check if document already exists
        try {
            $stmt_check = $pdo->prepare("SELECT id, file_path FROM dokumen_usulan WHERE usulan_id = ? AND jenis_dokumen = ?");
            $stmt_check->execute([$usulan_id, $field_name]);
            $existing_doc = $stmt_check->fetch(PDO::FETCH_ASSOC);

            if ($existing_doc) {
                // Delete old file
                if (file_exists($existing_doc['file_path'])) {
                    unlink($existing_doc['file_path']);
                }

                // Update existing document
                $stmt_update = $pdo->prepare("UPDATE dokumen_usulan SET nama_dokumen = ?, file_path = ?, file_size = ?, status_validasi = 'belum_divalidasi', catatan_validasi = NULL, uploaded_at = NOW() WHERE id = ?");
                $stmt_update->execute([$nama_dokumen_lengkap, $file_path, $file_data['size'], $existing_doc['id']]);

                return ['success' => true, 'file_path' => $file_path, 'action' => 'updated'];
            } else {
                // Insert new document
                $stmt_insert = $pdo->prepare("INSERT INTO dokumen_usulan (usulan_id, nama_dokumen, jenis_dokumen, file_path, file_size, status_validasi, catatan_validasi) VALUES (?, ?, ?, ?, ?, 'belum_divalidasi', NULL)");
                $stmt_insert->execute([$usulan_id, $nama_dokumen_lengkap, $field_name, $file_path, $file_data['size']]);

                return ['success' => true, 'file_path' => $file_path, 'action' => 'inserted'];
            }
        } catch (PDOException $e) {
            error_log("Error processing document $field_name: " . $e->getMessage());
            // Delete uploaded file if database operation failed
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            return ['success' => false, 'message' => "Gagal menyimpan dokumen $field_name ke database."];
        }
    } else {
        return ['success' => false, 'message' => "Gagal mengunggah file $field_name."];
    }
}

function getAllowedFileTypes($field_name) {
    $allowed_types_map = [
        'ba_pengecekan' => ['pdf', 'doc', 'docx'],
        'lampiran_barang' => ['xlsx', 'xls'],
        'dokumentasi' => ['jpg', 'jpeg', 'png'],
        'dok_pendukung' => ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'],
        'surat_pernyataan' => ['pdf', 'doc', 'docx'],
        'stnk' => ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'],
        'bpkb' => ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'],
        'penaksiran_dishub' => ['pdf', 'doc', 'docx'],
        'pemeriksaan_alat_besar' => ['pdf', 'doc', 'docx']
    ];

    return $allowed_types_map[$field_name] ?? ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
}

function getUploadErrorMessage($error_code) {
    switch ($error_code) {
        case UPLOAD_ERR_INI_SIZE:
            return "File terlalu besar (melebihi upload_max_filesize)";
        case UPLOAD_ERR_FORM_SIZE:
            return "File terlalu besar (melebihi MAX_FILE_SIZE)";
        case UPLOAD_ERR_PARTIAL:
            return "File hanya terunggah sebagian";
        case UPLOAD_ERR_NO_TMP_DIR:
            return "Folder temporary tidak ditemukan";
        case UPLOAD_ERR_CANT_WRITE:
            return "Gagal menulis file ke disk";
        case UPLOAD_ERR_EXTENSION:
            return "Upload file dihentikan oleh ekstensi";
        default:
            return "Error tidak dikenal";
    }
}
?>
