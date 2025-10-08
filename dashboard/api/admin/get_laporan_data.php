<?php
require_once '../../../config/auth.php';
require_once '../../../config/database.php';
requireRole(['admin', 'superadmin']);

header('Content-Type: application/json');

try {
    // Get filter parameters from GET
    $filter_skpd = $_GET['skpd'] ?? '';
    $filter_jenis_aset = $_GET['jenis_aset'] ?? '';
    $filter_tanggal_dari = $_GET['tanggal_dari'] ?? '';
    $filter_tanggal_sampai = $_GET['tanggal_sampai'] ?? '';
    $filter_status_verifikasi = $_GET['status_verifikasi'] ?? '';

    // Base query with joins
    $sql = "SELECT
                up.id,
                up.nomor_usulan,
                up.tanggal_usulan,
                sk.nama_skpd AS skpd,
                COUNT(du.id) AS jumlah_dokumen,
                ja.nama_jenis AS jenis_aset,
                up.status_usulan,
                u.username AS verifikator,
                up.tanggal_verifikasi,
                DATEDIFF(up.tanggal_verifikasi, up.tanggal_usulan) AS lama_proses_hari
            FROM usulan_penghapusan up
            LEFT JOIN skpd sk ON up.skpd_id = sk.id
            LEFT JOIN jenis_aset ja ON up.jenis_aset_id = ja.kode_jenis
            LEFT JOIN dokumen_usulan du ON up.id = du.usulan_id
            LEFT JOIN users u ON up.admin_verifikator = u.id
            WHERE 1=1";

    $params = [];

    // Apply filters
    if (!empty($filter_skpd)) {
        $sql .= " AND sk.nama_skpd = :skpd";
        $params[':skpd'] = $filter_skpd;
    }
    if (!empty($filter_jenis_aset)) {
        $sql .= " AND ja.nama_jenis = :jenis_aset";
        $params[':jenis_aset'] = $filter_jenis_aset;
    }
    if (!empty($filter_tanggal_dari)) {
        $sql .= " AND up.tanggal_usulan >= :tanggal_dari";
        $params[':tanggal_dari'] = $filter_tanggal_dari;
    }
    if (!empty($filter_tanggal_sampai)) {
        $sql .= " AND up.tanggal_usulan <= :tanggal_sampai";
        $params[':tanggal_sampai'] = $filter_tanggal_sampai;
    }
    if (!empty($filter_status_verifikasi)) {
        $sql .= " AND up.status_usulan = :status_verifikasi";
        $params[':status_verifikasi'] = $filter_status_verifikasi;
    }

    $sql .= " GROUP BY up.id ORDER BY up.tanggal_verifikasi DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Status mapping
    $status_mapping = [
        'sedang_proses_validasi' => 'Menunggu Divalidasi',
        'diterima' => 'Diterima',
        'revisi' => 'Revisi'
    ];

    // Format data for frontend
    $data = [];
    $no = 1;
    foreach ($results as $row) {
        $data[] = [
            'no' => $no++,
            'tanggal_usulan' => $row['tanggal_usulan'],
            'nomor_usulan' => $row['nomor_usulan'],
            'skpd' => $row['skpd'],
            'jumlah_dokumen' => $row['jumlah_dokumen'],
            'jenis_aset' => $row['jenis_aset'],
            'status_verifikasi' => $status_mapping[$row['status_usulan']] ?? $row['status_usulan'],
            'verifikator' => $row['verifikator'] ?? '-',
            'tanggal_verifikasi' => $row['tanggal_verifikasi'],
            'lama_proses_hari' => $row['lama_proses_hari'] ?? '-'
        ];
    }

    echo json_encode(['success' => true, 'data' => $data]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
