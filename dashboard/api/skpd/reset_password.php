<?php
require_once '../../../config/auth.php';
require_once '../../../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

try {
    $id = $_POST['id_skpd'] ?? '';

    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'ID SKPD tidak valid']);
        exit;
    }

    // Get SKPD name
    $stmt = $pdo->prepare("SELECT nama_skpd FROM skpd WHERE id = ?");
    $stmt->execute([$id]);
    $skpd = $stmt->fetch();

    if (!$skpd) {
        echo json_encode(['success' => false, 'message' => 'SKPD tidak ditemukan']);
        exit;
    }

    // Reset password to default (same as username)
    $default_password = 'Jatim123';
    $hashed_password = password_hash($default_password, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE skpd = ?");
    $stmt->execute([$hashed_password, $skpd['nama_skpd']]);

    echo json_encode([
        'success' => true,
        'message' => 'Password berhasil direset ke: ' . $default_password
    ]);
} catch(PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>
