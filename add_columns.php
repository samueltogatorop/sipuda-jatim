<?php
require_once 'config/database.php';
try {
    $pdo->exec('ALTER TABLE usulan_penghapusan ADD COLUMN nilai_perolehan DECIMAL(15,2) DEFAULT 0');
    $pdo->exec('ALTER TABLE usulan_penghapusan ADD COLUMN alasan_penghapusan TEXT');
    echo 'Columns added successfully.';
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>
