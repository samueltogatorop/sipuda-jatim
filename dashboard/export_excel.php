<?php
require_once '../config/auth.php';
require_once '../config/database.php';
requireRole(['superadmin', 'admin']);

// Get filters
$skpd = $_GET['skpd'] ?? '';
$jenis_aset = $_GET['jenis_aset'] ?? '';
$status = $_GET['status'] ?? '';
$tanggal_dari = $_GET['tanggal_dari'] ?? '';
$tanggal_sampai = $_GET['tanggal_sampai'] ?? '';

// Function to map jenis aset display names for export
function mapJenisAsetDisplay($nama_jenis) {
    $mapping = [
        'KIB C' => 'KIB C & D Bangunan, Jalan, Jembatan dan Irigasi',
        'KIB D' => 'Persediaan'
    ];
    return isset($mapping[$nama_jenis]) ? $mapping[$nama_jenis] : $nama_jenis;
}

// Build query
$sql = "SELECT u.id, u.nomor_usulan, u.tanggal_usulan, s.nama_skpd, COUNT(du.id) AS jumlah_dokumen, j.nama_jenis, u.status_usulan, usr.username AS verifikator, u.tanggal_verifikasi, DATEDIFF(u.tanggal_verifikasi, u.tanggal_usulan) AS lama_proses_hari
        FROM usulan_penghapusan u
        LEFT JOIN skpd s ON u.skpd_id = s.id
        LEFT JOIN jenis_aset j ON u.jenis_aset_id = j.kode_jenis
        LEFT JOIN dokumen_usulan du ON u.id = du.usulan_id
        LEFT JOIN users usr ON u.admin_verifikator = usr.id
        WHERE 1=1";

$params = [];

if (!empty($skpd)) {
    $sql .= " AND s.nama_skpd LIKE ?";
    $params[] = '%' . $skpd . '%';
}

if (!empty($jenis_aset)) {
    // Custom filter for KIB C & D and KIB D renamed and repositioned
    if ($jenis_aset === 'KIB C & D Bangunan, Jalan, Jembatan dan Irigasi') {
        // Filter for KIB C & D - handle both 'C & D' in jenis_aset table and separate 'C'/'D' in usulan_penghapusan
        $sql .= " AND (j.kode_jenis = ? OR u.jenis_aset_id IN ('C', 'D'))";
        $params[] = 'C & D';
    } elseif ($jenis_aset === 'Persediaan') {
        // Filter for KIB D as "Persediaan"
        $sql .= " AND j.kode_jenis = ?";
        $params[] = 'Persediaan';
    } else {
        $sql .= " AND j.nama_jenis LIKE ?";
        $params[] = '%' . $jenis_aset . '%';
    }
}

if (!empty($status)) {
    $status_map = [
        'sedang_proses_validasi' => 'sedang_proses_validasi',
        'diterima' => 'diterima',
        'revisi' => 'revisi'
    ];
    if (isset($status_map[$status])) {
        $sql .= " AND u.status_usulan = ?";
        $params[] = $status_map[$status];
    }
}

if (!empty($tanggal_dari)) {
    $sql .= " AND u.tanggal_usulan >= ?";
    $params[] = $tanggal_dari;
}

if (!empty($tanggal_sampai)) {
    $sql .= " AND u.tanggal_usulan <= ?";
    $params[] = $tanggal_sampai;
}

$sql .= " GROUP BY u.id ORDER BY u.tanggal_usulan DESC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $data = $stmt->fetchAll();

    // Output CSV
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="laporan_verifikasi_' . date('Y-m-d') . '.csv"');

    $output = fopen('php://output', 'w');

    // Header
    fputcsv($output, ['No', 'Tanggal Usulan', 'Nomor Usulan', 'SKPD', 'Jumlah Dokumen', 'Jenis Aset', 'Status Verifikasi', 'Verifikator', 'Tanggal Verifikasi', 'Lama Proses (hari)']);

    // Data
    $no = 1;
    foreach ($data as $row) {
        $status_display = '';
        switch ($row['status_usulan']) {
            case 'sedang_proses_validasi': $status_display = 'Menunggu Divalidasi'; break;
            case 'diterima': $status_display = 'Diterima'; break;
            case 'revisi': $status_display = 'Revisi'; break;
            default: $status_display = $row['status_usulan'];
        }

        // Calculate processing time in days
        $lama_proses_hari = '';
        if (!empty($row['tanggal_verifikasi']) && !empty($row['tanggal_usulan'])) {
            $tanggal_usulan = new DateTime($row['tanggal_usulan']);
            $tanggal_verifikasi = new DateTime($row['tanggal_verifikasi']);
            $interval = $tanggal_usulan->diff($tanggal_verifikasi);
            $lama_proses_hari = $interval->days;
        }

        fputcsv($output, [
            $no++,
            $row['tanggal_usulan'] ?? '',
            $row['nomor_usulan'] ?? '',
            $row['nama_skpd'] ?? '',
            $row['jumlah_dokumen'] ?? '',
            mapJenisAsetDisplay($row['nama_jenis'] ?? ''),
            $status_display,
            $row['verifikator'] ?? '',
            $row['tanggal_verifikasi'] ?? '',
            $lama_proses_hari
        ]);
    }

    fclose($output);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
