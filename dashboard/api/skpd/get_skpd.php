<?php
// File: dashboard/api/skpd/get_skpd.php

header('Content-Type: application/json');
require_once '../../../config/database.php';

$response = array();

try {
    $search = $_GET['search'] ?? '';
    $status = $_GET['status'] ?? '';
    $jenis = $_GET['jenis'] ?? '';
    
    $sql = "SELECT s.*, u.username 
    FROM skpd s 
    LEFT JOIN users u ON s.nama_skpd = u.skpd AND u.role = 'user' 
    WHERE 1=1";
    $params = [];
    
    if (!empty($search)) {
        $sql .= " AND nama_skpd LIKE ?";
        $params[] = '%' . $search . '%';
    }
    
    if (!empty($status)) {
        $sql .= " AND status = ?";
        $params[] = $status;
    }
    
    if (!empty($jenis)) {
        $sql .= " AND jenis_skpd = ?";
        $params[] = $jenis;
    }
    
    // PERBAAIKAN: Mengubah pengurutan dari DESC menjadi ASC
    $sql .= " ORDER BY s.id ASC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $skpd = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'data' => $skpd
    ]);
} catch(PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>