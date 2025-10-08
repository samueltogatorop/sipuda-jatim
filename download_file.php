<?php
require_once 'config/auth.php';
require_once 'config/database.php';

// Require user to be logged in
requireLogin();

$path = $_GET['path'] ?? '';
$action = $_GET['action'] ?? 'view'; // view or download

if (empty($path)) {
    header('HTTP/1.0 400 Bad Request');
    exit('Path tidak valid');
}

// Sanitize path to prevent directory traversal
$path = str_replace(['../', '..\\'], '', $path);
$fullPath = __DIR__ . '/' . $path;

// Ensure file is within uploads or templates directory
if (strpos($fullPath, __DIR__ . '/uploads/') !== 0 && strpos($fullPath, __DIR__ . '/templates/') !== 0) {
    header('HTTP/1.0 403 Forbidden');
    exit('Akses ditolak');
}

if (!file_exists($fullPath)) {
    header('HTTP/1.0 404 Not Found');
    exit('File tidak ditemukan');
}

// Get file extension
$extension = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));

// Define MIME types
$mimeTypes = [
    'pdf' => 'application/pdf',
    'doc' => 'application/msword',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'xls' => 'application/vnd.ms-excel',
    'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'gif' => 'image/gif',
    'bmp' => 'image/bmp',
    'tiff' => 'image/tiff',
    'tif' => 'image/tiff',
    'webp' => 'image/webp',
    'svg' => 'image/svg+xml',
];

$mimeType = $mimeTypes[$extension] ?? 'application/octet-stream';

$filename = basename($fullPath);

if ($action === 'download') {
    header('Content-Type: ' . $mimeType);
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . filesize($fullPath));
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');
} else { // view
    header('Content-Type: ' . $mimeType);
    header('Content-Disposition: inline; filename="' . $filename . '"');
    header('Cache-Control: public, max-age=3600');
}

readfile($fullPath);
exit;
?>
