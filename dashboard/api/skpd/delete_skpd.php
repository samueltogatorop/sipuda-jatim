<?php
require_once '../../../config/database.php';
require_once '../../../config/auth.php';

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

    // Cek apakah SKPD masih memiliki user terkait
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM users WHERE skpd = (SELECT nama_skpd FROM skpd WHERE id = ?)");
    $stmt->execute([$id]);
    $result = $stmt->fetch();
    
    if ($result['total'] > 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Tidak dapat menghapus SKPD yang masih memiliki user terkait'
        ]);
        exit;
    }

    // Delete SKPD
    $stmt = $pdo->prepare("DELETE FROM skpd WHERE id = ?");
    $stmt->execute([$id]);

    echo json_encode([
        'success' => true,
        'message' => 'SKPD berhasil dihapus'
    ]);
} catch(PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>
