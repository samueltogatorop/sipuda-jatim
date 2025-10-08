<?php
// File: dashboard/api/admin/reset_admin_password.php

header('Content-Type: application/json');
require_once '../../../config/database.php';
require_once '../../../config/auth.php'; // Sertakan file auth untuk otorisasi
requireRole(['superadmin']); // Hanya superadmin yang diizinkan mereset password admin/superadmin

$response = array();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Metode permintaan tidak valid.']);
    exit;
}

$id = $_POST['id'] ?? null;

if (empty($id) || !is_numeric($id)) {
    $response['success'] = false;
    $response['message'] = 'ID pengguna tidak valid.';
} else {
    try {
        // Password default yang baru
        $defaultPassword = 'Jatim123';
        // Enkripsi password baru
        $hashedPassword = password_hash($defaultPassword, PASSWORD_DEFAULT);

        // Siapkan query UPDATE untuk mereset password berdasarkan ID
        $sql = "UPDATE users SET password = ?, updated_at = NOW() WHERE id = ? AND role IN ('admin', 'superadmin')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$hashedPassword, $id]);

        if ($stmt->rowCount()) {
            $response['success'] = true;
            $response['message'] = 'Password berhasil direset.';
        } else {
            $response['success'] = false;
            $response['message'] = 'Gagal mereset password atau ID tidak ditemukan.';
        }
    } catch (PDOException $e) {
        $response['success'] = false;
        $response['message'] = 'Error: ' . $e->getMessage();
    }
}

echo json_encode($response);
?>