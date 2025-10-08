<?php
// File: dashboard/api/admin/add_admin.php

header('Content-Type: application/json');
require_once '../../../config/database.php';

$response = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $role = $_POST['role'] ?? '';
    $password = $_POST['password'] ?? '';
    $skpd = $_POST['skpd'] ?? null;

    if (empty($username) || empty($role) || empty($password) || empty($skpd)) {
        $response['success'] = false;
        $response['message'] = 'Semua field wajib diisi.';
    } else {
        try {
            // Cek apakah username sudah ada
            $checkSql = "SELECT COUNT(*) FROM users WHERE username = ?";
            $checkStmt = $pdo->prepare($checkSql);
            $checkStmt->execute([$username]);
            if ($checkStmt->fetchColumn() > 0) {
                $response['success'] = false;
                $response['message'] = 'Username sudah digunakan. Silakan pilih username lain.';
            } else {
                // Enkripsi password
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                // Query INSERT tanpa menyebutkan kolom 'id'
                $sql = "INSERT INTO users (username, password, role, skpd, status, created_at, updated_at) VALUES (?, ?, ?, ?, 'aktif', NOW(), NOW())";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$username, $hashedPassword, $role, $skpd]);

                if ($stmt->rowCount()) {
                    $response['success'] = true;
                    $response['message'] = 'Admin baru berhasil ditambahkan.';
                } else {
                    $response['success'] = false;
                    $response['message'] = 'Gagal menambahkan admin baru.';
                }
            }
        } catch (PDOException $e) {
            $response['success'] = false;
            $response['message'] = 'Error: ' . $e->getMessage();
        }
    }
} else {
    $response['success'] = false;
    $response['message'] = 'Invalid request method.';
}

echo json_encode($response);
?>