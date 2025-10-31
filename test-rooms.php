<?php
require_once 'config.php';
$pdo = $GLOBALS['pdo'];

$stmt = $pdo->query("DESCRIBE room_types");
$columns = $stmt->fetchAll();

echo "<pre>";
print_r($columns);
echo "</pre>";
?>