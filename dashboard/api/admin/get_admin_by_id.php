<?php
// File: dashboard/api/admin/get_admin_by_id.php

header('Content-Type: application/json');
require_once '../../../config/database.php';

$response = array();
$id = $_GET['id'] ?? null;

if (empty($id)) {
    $response['success'] = false;
    $response['message'] = 'ID admin tidak valid.';
} else {
    try {
        $sql = "SELECT
                    u.id,
                    u.username,
                    u.role,
                    u.skpd,
                    u.status
                FROM
                    users u
                WHERE
                    u.id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin) {
            $response['success'] = true;
            $response['data'] = $admin;
        } else {
            $response['success'] = false;
            $response['message'] = 'Data admin tidak ditemukan.';
        }
    } catch (PDOException $e) {
        $response['success'] = false;
        $response['message'] = 'Error: ' . $e->getMessage();
    }
}

echo json_encode($response);
?>