<?php
require_once 'config/database.php';
$stmt = $pdo->query('SELECT COUNT(*) as count FROM usulan_penghapusan');
$result = $stmt->fetch();
echo 'Total records: ' . $result['count'];
?>
