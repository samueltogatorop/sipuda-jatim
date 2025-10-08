<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
ob_start();
require_once 'config/database.php';
require_once 'config/auth.php';



// Require user to be logged in
requireLogin();

// Get the ID from the URL
$id = $_GET['id'] ?? '';

if (empty($id)) {
    header('HTTP/1.0 404 Not Found');
    exit('File tidak ditemukan');
}

// Fetch submission details from database
try {
    $stmt = $pdo->prepare("
        SELECT up.*, ja.nama_jenis, s.nama_skpd
        FROM usulan_penghapusan up
        LEFT JOIN jenis_aset ja ON up.jenis_aset_id = ja.kode_jenis
        LEFT JOIN skpd s ON up.skpd_id = s.id
        WHERE up.id = ?
    ");
    $stmt->execute([$id]);
    $submission = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$submission) {
        header('HTTP/1.0 404 Not Found');
        exit('Usulan tidak ditemukan');
    }
} catch (PDOException $e) {
    header('HTTP/1.0 500 Internal Server Error');
    exit('Terjadi kesalahan sistem');
}

// Determine letter type based on status
$letter_type = '';
$letter_title = '';
$filename = '';

if ($submission['status_usulan'] === 'diterima') {
    $letter_type = 'persetujuan';
    $letter_title = 'Surat Persetujuan Penghapusan Aset';
$filename = 'surat_persetujuan_' . str_replace('/', '_', $submission['nomor_usulan']) . '.pdf';
} elseif ($submission['status_usulan'] === 'revisi') {
    $letter_type = 'revisi';
    $letter_title = 'Surat Revisi Usulan Penghapusan';
    $filename = 'surat_revisi_' . str_replace('/', '_', $submission['nomor_usulan']) . '.pdf';
} else {
    header('HTTP/1.0 400 Bad Request');
    exit('Surat belum tersedia untuk status ini');
}

// Autoloader for Dompdf classes
spl_autoload_register(function ($class) {
    if (strpos($class, 'Dompdf\\') === 0) {
        $class = str_replace('Dompdf\\', '', $class);
        $fileSrc = 'lib/dompdf/dompdf-3.0.0/src/' . str_replace('\\', '/', $class) . '.php';
        $fileLib = 'lib/dompdf/dompdf-3.0.0/lib/' . str_replace('\\', '/', $class) . '.php';
        if (file_exists($fileSrc)) {
            require_once $fileSrc;
        } elseif (file_exists($fileLib)) {
            require_once $fileLib;
        }
    }
});

// Autoloader for Masterminds classes
spl_autoload_register(function ($class) {
    if (strpos($class, 'Masterminds\\') === 0) {
        $class = str_replace('Masterminds\\', '', $class);
        $file = 'lib/masterminds-html5/src/' . str_replace('\\', '/', $class) . '.php';
        if (file_exists($file)) {
            require_once $file;
        }
    }
});

// Autoloader for FontLib classes
spl_autoload_register(function ($class) {
    if (strpos($class, 'FontLib\\') === 0) {
        $class = str_replace('FontLib\\', '', $class);
        $file = 'lib/php-font-lib/src/' . str_replace('\\', '/', $class) . '.php';
        if (file_exists($file)) {
            require_once $file;
        }
    }
});

// Autoloader for Svg classes
spl_autoload_register(function ($class) {
    if (strpos($class, 'Svg\\') === 0) {
        $class = str_replace('Svg\\', '', $class);
        $file = 'lib/php-svg-lib/src/Svg/' . str_replace('\\', '/', $class) . '.php';
        if (file_exists($file)) {
            require_once $file;
        }
    }
});

require_once 'lib/dompdf/dompdf-3.0.0/src/Dompdf.php';

if ($submission['status_usulan'] !== 'diterima') {
    header('HTTP/1.0 400 Bad Request');
    exit('Surat hanya tersedia untuk status diterima');
}

// Ambil data dokumen terkait usulan
try {
    $stmt_docs = $pdo->prepare("SELECT nama_dokumen, status_validasi, catatan_validasi FROM dokumen_usulan WHERE usulan_id = ?");
    $stmt_docs->execute([$id]);
    $dokumen_list = $stmt_docs->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $dokumen_list = [];
}

$nomor_usulan_formatted = str_replace('/', '_', $submission['nomor_usulan']);
$nomor_usulan_parts = explode('_', $nomor_usulan_formatted);
$sequence_number = isset($nomor_usulan_parts[1]) ? $nomor_usulan_parts[1] : '000';
$nomor_surat = "000.2.4/{$sequence_number}/203.5/2025";

// Path kop surat untuk Dompdf - embed sebagai base64
$kop_path = 'data:image/png;base64,' . base64_encode(file_get_contents(realpath(__DIR__ . '/img/kop.png')));
// Path tanda tangan untuk Dompdf - embed base64
$ttd_path = 'data:image/png;base64,' . base64_encode(file_get_contents(realpath(__DIR__ . '/img/ttd.png')));



try {
    // Ambil lokasi dari tabel skpd berdasarkan nama_skpd
    $stmt_lokasi = $pdo->prepare("SELECT alamat FROM skpd WHERE nama_skpd = ?");
    $stmt_lokasi->execute([$submission['nama_skpd']]);
    $lokasi_data = $stmt_lokasi->fetch(PDO::FETCH_ASSOC);
    $lokasi = $lokasi_data['alamat'] ?? '-';
} catch (PDOException $e) {
    $lokasi = '-';
}

try {
    // Ambil tanggal_verifikasi dari tabel usulan_penghapusan berdasarkan id
    $stmt_tanggal = $pdo->prepare("SELECT tanggal_verifikasi FROM usulan_penghapusan WHERE id = ?");
    $stmt_tanggal->execute([$id]);
    $tanggal_data = $stmt_tanggal->fetch(PDO::FETCH_ASSOC);
    $tanggal_validasi = $tanggal_data['tanggal_verifikasi'] ?? '-';
    if ($tanggal_validasi !== '-') {
        $tanggal_validasi = date('d F Y', strtotime($tanggal_validasi));
    }
} catch (PDOException $e) {
    $tanggal_validasi = '-';
}

// Create HTML content for PDF
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; }
        .header { display: flex; flex-direction: row; align-items: center; margin-bottom: 20px; width: 100%; }
        .header-text { display: flex; flex-direction: column; justify-content: center; flex-grow: 1; }
        .title { font-size: 14px; margin: 0; text-align: center; }
        .subtitle { font-size: 16px; font-weight: bold; margin: 0; text-align: center; }
        .address { font-size: 10px; margin: 0; text-align: center; }
        .line { border-bottom: 1px solid black; margin: 10px 0; }
        .document-title { font-size: 16px; font-weight: bold; text-align: center; margin: 20px 0; }
        .number { font-size: 14px; font-weight: bold; text-align: center; margin: 10px 0; }
        .info {
    margin: 15px 0;
    width: 100%;
}

.info-row {
    display: flex;
    justify-content: space-between;
    margin: 5px 0;
    font-size: 13px;
}

.info-label {
    font-weight: bold;
    min-width: 150px; /* lebar tetap untuk label kiri */
    display: inline-block;
}

.info-value {
    flex: 1;
}

.info-right {
    text-align: right;
    min-width: 200px;
}


        table { 
    width: 100%; 
    border-collapse: collapse; 
    margin: 20px 0; 
    font-size: 13px; /* font tabel lebih besar sedikit */
}

th, td { 
    border: 1px solid black; 
    padding: 8px; 
    text-align: center; 
}

th { 
    background-color: #f0f0f0; 
}
        .signature { text-align: right; margin-top: 50px; }
        .signature div { margin: 5px 0; }
        .signature-group { display: inline-block; text-align: center; vertical-align: top; }
        .signature-center { text-align: center; }
.kop {
    width: 400mm;   /* sama dengan lebar A4 */
    height: auto;
}
    .signature {
    text-align: right;
    margin-top: 30px;
    margin-right: 5px; /* geser ke dalam dari kanan */
}

.signature img.ttd {
    width: 100px;  /* atur sesuai ukuran gambar */
    height: auto;
}

    </style>
</head>
<body>
    <div class="header">
    <img src="' . $kop_path . '" alt="Kop Surat" style="width:100%; height:auto;">
</div>

</div>
<div class="line"></div>
    <div class="document-title">
        HASIL VERIFIKASI DOKUMEN<br>
        PRA USULAN PENGHAPUSAN
    </div>
<div class="number">NO : ' . $nomor_surat . '</div> <br>
    <div class="info">
    <div class="info-row">
        <div>
            <span class="info-label">Nama SKPD :</span>
            <span class="info-value">' . htmlspecialchars($submission['nama_skpd']) . '</span>
        </div>
    </div>
    <div class="info-row">
        <div>
            <span class="info-label">Lokasi :</span>
            <span class="info-value">' . htmlspecialchars($lokasi) . '</span>
        </div>
    </div>
    <div class="info-row">
        <div>
            <span class="info-label">Tanggal Validasi :</span>
            <span class="info-value">' . htmlspecialchars($tanggal_validasi) . '</span>
        </div>
    </div>
</div>

</div>

</div>

    <table>
        <thead>
            <tr>
                <th>NO.</th>
                <th>DOKUMEN</th>
                <th>ADA</th>
                <th>KET</th>
            </tr>
        </thead>
        <tbody>';

$no = 1;
foreach ($dokumen_list as $dokumen) {
    $ada = ($dokumen['status_validasi'] === 'sesuai') ? 'Ya' : 'Tidak';
    $catatan_validasi = $dokumen['catatan_validasi'] ?? '';
    $html .= '
            <tr>
                <td>' . $no++ . '</td>
                <td>' . htmlspecialchars($dokumen['nama_dokumen']) . '</td>
                <td>' . $ada . '</td>
                <td>' . htmlspecialchars($catatan_validasi) . '</td>
            </tr>';
}

$html .= '
        </tbody>
    </table>
    <div class="signature">
    <img src="' . $ttd_path . '" alt="Tanda Tangan" class="ttd">
</div>

</body>
</html>';

// Generate PDF with Dompdf
$dompdf = new Dompdf\Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

ob_clean();
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: private, max-age=0, must-revalidate');
header('Pragma: public');

echo $dompdf->output();
exit;
?>
