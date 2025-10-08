<?php
// File: dashboard/api/skpd/get_skpd_by_id.php

header('Content-Type: application/json');
require_once '../../../config/database.php';

$response = array();
$id = $_GET['id'] ?? null;

if (empty($id)) {
    $response['success'] = false;
    $response['message'] = 'ID SKPD tidak valid.';
} else {
    try {
        $sql = "SELECT
                    s.id,
                    s.kode_skpd,
                    s.nama_skpd,
                    s.jenis_skpd,
                    s.alamat,
                    s.status,
                    s.created_at,
                    u.username 
                FROM
                    skpd s
                LEFT JOIN
                    users u ON s.nama_skpd = u.skpd AND u.role = 'user' 
                WHERE
                    s.id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $skpd = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($skpd) {
            $response['success'] = true;
            $response['data'] = $skpd;
        } else {
            $response['success'] = false;
            $response['message'] = 'Data SKPD tidak ditemukan.';
        }
    } catch (PDOException $e) {
        $response['success'] = false;
        $response['message'] = 'Error: ' . $e->getMessage();
    }
}

echo json_encode($response);
?>