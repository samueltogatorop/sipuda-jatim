<?php
$url = 'https://github.com/dompdf/dompdf/archive/refs/tags/v3.0.0.zip';
$zipFile = 'lib/dompdf.zip';

$context = stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => 'User-Agent: PHP'
    ]
]);

$data = file_get_contents($url, false, $context);
if ($data === false) {
    echo "Failed to download\n";
    exit(1);
}

if (file_put_contents($zipFile, $data) === false) {
    echo "Failed to save\n";
    exit(1);
}

echo "Downloaded successfully\n";
?>
