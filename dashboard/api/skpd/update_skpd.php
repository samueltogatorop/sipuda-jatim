<?php
// File: dashboard/api/skpd/update_skpd.php

header('Content-Type: application/json');
require_once '../../../config/database.php';

$response = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_skpd = $_POST['id_skpd'] ?? '';
    $kode_skpd = $_POST['kode_skpd'] ?? '';
    $nama_skpd = $_POST['nama_skpd'] ?? '';
    $jenis_skpd = $_POST['jenis_skpd'] ?? '';
    $alamat_skpd = $_POST['alamat_skpd'] ?? '';
    $status = $_POST['status'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? null;

    if (empty($id_skpd) || empty($kode_skpd) || empty($nama_skpd) || empty($jenis_skpd) || empty($status)) {
        $response['success'] = false;
        $response['message'] = 'Semua field wajib diisi.';
    } else {
        try {
            $pdo->beginTransaction();
            
            // Ambil nama_skpd lama dari database sebelum diupdate
            $stmt = $pdo->prepare("SELECT nama_skpd FROM skpd WHERE id = ?");
            $stmt->execute([$id_skpd]);
            $old_nama_skpd = $stmt->fetchColumn();

            // 1. Update data di tabel SKPD
            $sql_skpd = "UPDATE skpd SET kode_skpd = ?, nama_skpd = ?, jenis_skpd = ?, alamat = ?, status = ? WHERE id = ?";
            $stmt_skpd = $pdo->prepare($sql_skpd);
            $stmt_skpd->execute([$kode_skpd, $nama_skpd, $jenis_skpd, $alamat_skpd, $status, $id_skpd]);

            // 2. Update data di tabel users
            $sql_user = "UPDATE users SET username = ?, skpd = ?, updated_at = NOW()";
            $params_user = [$username, $nama_skpd];

            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $sql_user .= ", password = ?";
                $params_user[] = $hashed_password;
            }
            
            // Gunakan nama_skpd lama untuk kondisi WHERE
            $sql_user .= " WHERE skpd = ? AND role = 'user'";
            $params_user[] = $old_nama_skpd;
            
            $stmt_user = $pdo->prepare($sql_user);
            $stmt_user->execute($params_user);

            $pdo->commit();

            $response['success'] = true;
            $response['message'] = 'Data SKPD dan user berhasil diperbarui.';

        } catch (PDOException $e) {
            $pdo->rollBack();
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