<?php
// File: dashboard/api/admin/update_admin.php

header('Content-Type: application/json');
require_once '../../../config/database.php';
require_once '../../../config/auth.php';

$response = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $username = $_POST['username'] ?? '';
    $role = $_POST['role'] ?? '';
    $skpd = $_POST['skpd'] ?? null;
    $status = $_POST['status'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($id) || empty($username) || empty($role) || empty($status)) {
        $response['success'] = false;
        $response['message'] = 'Semua field wajib diisi.';
    } else {
        try {
            // Validasi: Cek jika superadmin mencoba mengubah role mereka sendiri menjadi admin
            $currentUserId = getUserId();
            $currentUserRole = getUserRole();
            
            if ($id == $currentUserId && $currentUserRole == 'superadmin' && $role == 'admin') {
                $response['success'] = false;
                $response['message'] = 'Superadmin tidak dapat mengubah role mereka sendiri menjadi admin.';
                echo json_encode($response);
                exit();
            }
            
            // Cek apakah username sudah ada untuk user lain
            $checkSql = "SELECT COUNT(*) FROM users WHERE username = ? AND id != ?";
            $checkStmt = $pdo->prepare($checkSql);
            $checkStmt->execute([$username, $id]);
            if ($checkStmt->fetchColumn() > 0) {
                $response['success'] = false;
                $response['message'] = 'Username sudah digunakan oleh user lain.';
            } else {
                // Prepare SQL based on whether password is provided
                if (!empty($password)) {
                    // Update with password
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $sql = "UPDATE users SET username = ?, password = ?, role = ?, skpd = ?, status = ?, updated_at = NOW() WHERE id = ?";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$username, $hashedPassword, $role, $skpd, $status, $id]);
                } else {
                    // Update without password
                    $sql = "UPDATE users SET username = ?, role = ?, skpd = ?, status = ?, updated_at = NOW() WHERE id = ?";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$username, $role, $skpd, $status, $id]);
                }

                if ($stmt->rowCount()) {
                    $response['success'] = true;
                    $response['message'] = 'Data admin berhasil diperbarui.';
                } else {
                    $response['success'] = false;
                    $response['message'] = 'Tidak ada perubahan data atau ID tidak ditemukan.';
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
