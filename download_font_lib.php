<?php
$url = 'https://github.com/dompdf/php-font-lib/archive/refs/tags/0.5.6.zip';
$zipFile = 'lib/php-font-lib.zip';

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

// Extract the zip
$zip = new ZipArchive;
if ($zip->open($zipFile) === TRUE) {
    $zip->extractTo('lib/');
    $zip->close();
    echo "Extracted successfully\n";
    rename('lib/php-font-lib-0.5.6', 'lib/php-font-lib');
} else {
    echo "Failed to extract\n";
    exit(1);
}
?>
