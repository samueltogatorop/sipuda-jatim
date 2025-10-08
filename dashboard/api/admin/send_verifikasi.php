<?php
require_once '../../../config/auth.php';
require_once '../../../config/database.php';
requireRole(['admin', 'superadmin']);

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['usulan_id']) || !isset($input['validations']) || !isset($input['status_usulan'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid input data']);
    exit;
}

$usulan_id = $input['usulan_id'];
$validations = $input['validations'];
$status_usulan = $input['status_usulan'];

// Check if session is properly set
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Session expired. Please login again.']);
    exit;
}

$admin_id = $_SESSION['user_id'];

try {
    $pdo->beginTransaction();

    // Update each document's validation status
    foreach ($validations as $doc_id => $validation) {
        // Fetch current status_validasi
        $stmt_current = $pdo->prepare("SELECT status_validasi FROM dokumen_usulan WHERE id = ? AND usulan_id = ?");
        $stmt_current->execute([$doc_id, $usulan_id]);
        $current_doc = $stmt_current->fetch(PDO::FETCH_ASSOC);

        $current_status = $current_doc['status_validasi'] ?? 'belum_divalidasi';
        $selected_status = $validation['status'] ?? 'belum_divalidasi';

        // If status_usulan is 'sedang_proses_validasi' and current status is 'tidak_sesuai', set to 'belum_divalidasi'
        if ($status_usulan === 'sedang_proses_validasi' && $current_status === 'tidak_sesuai') {
            $status_validasi = 'belum_divalidasi';
        } else {
            $status_validasi = $selected_status;
        }

        $catatan_admin = $validation['catatan'] ?? '';

        $stmt = $pdo->prepare("UPDATE dokumen_usulan SET
            status_validasi = ?,
            catatan_validasi = ?
            WHERE id = ? AND usulan_id = ?");
        $stmt->execute([$status_validasi, $catatan_admin, $doc_id, $usulan_id]);
    }

    // Update usulan status with the selected status
    $stmt = $pdo->prepare("UPDATE usulan_penghapusan SET
        status_usulan = ?,
        admin_verifikator = ?,
        tanggal_verifikasi = CURDATE(),
        updated_at = NOW()
        WHERE id = ?");
    $stmt->execute([$status_usulan, $admin_id, $usulan_id]);

    // Log the activity
    $stmt = $pdo->prepare("INSERT INTO log_aktivitas (user_id, aktivitas, deskripsi) VALUES (?, 'Verifikasi Usulan', ?)");
    $stmt->execute([$admin_id, "Admin memverifikasi usulan ID: $usulan_id dengan status: $status_usulan"]);

    $pdo->commit();

    echo json_encode(['success' => true, 'message' => 'Verifikasi berhasil dikirim ke user']);
} catch (PDOException $e) {
    $pdo->rollBack();
    error_log("Error sending verification: " . $e->getMessage());
    error_log("SQL Error Code: " . $e->getCode());
    error_log("SQL Error Info: " . json_encode($pdo->errorInfo()));

    // Return more specific error message
    $errorMessage = 'Terjadi kesalahan saat menyimpan verifikasi';
    if ($e->getCode() == 23000) {
        $errorMessage = 'Data tidak dapat disimpan karena konflik dengan data yang ada';
    } elseif ($e->getCode() == '42S02') {
        $errorMessage = 'Tabel database tidak ditemukan';
    } elseif ($e->getCode() == '42S22') {
        $errorMessage = 'Kolom database tidak ditemukan';
    }

    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $errorMessage, 'debug' => $e->getMessage()]);
}
?>
