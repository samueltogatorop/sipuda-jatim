<?php
header('Content-Type: application/json');
require_once '../../../config/database.php';

// Ambil parameter filter dari URL
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';
$role = $_GET['role'] ?? '';

try {
    // Siapkan query dasar
    $sql = "SELECT
                u.id,
                u.username,
                u.role,
                u.status,
                u.updated_at AS last_login,
                COUNT(up.admin_verifikator) AS usulan_diverifikasi
            FROM
                users u
            LEFT JOIN
                usulan_penghapusan up ON u.id = up.admin_verifikator
            WHERE
                u.role IN ('admin', 'superadmin')";

    $params = [];

    // Tambahkan kondisi WHERE berdasarkan filter
    if ($search) {
        $sql .= " AND u.username LIKE :search";
        $params[':search'] = '%' . $search . '%';
    }

    if ($status) {
        $sql .= " AND u.status = :status";
        $params[':status'] = $status;
    }

    if ($role) {
        $sql .= " AND u.role = :role";
        $params[':role'] = $role;
    }

    // Tambahkan GROUP BY dan ORDER BY
    $sql .= " GROUP BY
                u.id, u.username, u.role, u.status, u.updated_at
            ORDER BY
                u.role DESC, u.username ASC";
                
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $adminUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'message' => 'Data admin berhasil dimuat.',
        'data' => $adminUsers
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>