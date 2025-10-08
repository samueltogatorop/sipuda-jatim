<?php
// File: dashboard/api/admin/delete_admin.php

header('Content-Type: application/json');
require_once '../../../config/database.php';

$response = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;

    if (empty($id)) {
        $response['success'] = false;
        $response['message'] = 'ID admin tidak valid.';
    } else {
        try {
            // Siapkan query DELETE
            $sql = "DELETE FROM users WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id]);

            if ($stmt->rowCount()) {
                $response['success'] = true;
                $response['message'] = 'Admin berhasil dihapus.';
            } else {
                $response['success'] = false;
                $response['message'] = 'Gagal menghapus admin atau ID tidak ditemukan.';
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