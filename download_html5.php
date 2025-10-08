<?php
$url = 'https://github.com/Masterminds/html5-php/archive/refs/tags/2.8.1.zip';
$zipFile = 'lib/masterminds-html5.zip';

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
    rename('lib/html5-php-2.8.1', 'lib/masterminds-html5');
} else {
    echo "Failed to extract\n";
    exit(1);
}
?>
