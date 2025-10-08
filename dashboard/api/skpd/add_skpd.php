<?php
require_once '../../../config/database.php';
require_once '../../../config/auth.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

try {
    $kode_skpd = $_POST['kode_skpd'] ?? '';
    $nama_skpd = $_POST['nama_skpd'] ?? '';
    $jenis_skpd = $_POST['jenis_skpd'] ?? '';
    $alamat = $_POST['alamat_skpd'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Validasi input
    if (empty($kode_skpd) || empty($nama_skpd) || empty($jenis_skpd) || empty($username) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi']);
        exit;
    }

    // Cek kode SKPD sudah ada
    $stmt = $pdo->prepare("SELECT id FROM skpd WHERE kode_skpd = ?");
    $stmt->execute([$kode_skpd]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Kode SKPD sudah ada']);
        exit;
    }

    // Cek username sudah ada
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Username sudah ada']);
        exit;
    }

    // Insert SKPD
    $stmt = $pdo->prepare("INSERT INTO skpd (kode_skpd, nama_skpd, jenis_skpd, alamat, status) VALUES (?, ?, ?, ?, 'aktif')");
    $stmt->execute([$kode_skpd, $nama_skpd, $jenis_skpd, $alamat]);
    $skpd_id = $pdo->lastInsertId();

    // Insert user untuk SKPD
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, password, role, skpd, status) VALUES (?, ?, 'user', ?, 'aktif')");
    $stmt->execute([$username, $hashed_password, $nama_skpd]);

    echo json_encode([
        'success' => true,
        'message' => 'SKPD berhasil ditambahkan'
    ]);
} catch(PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>
