<?php
require_once 'config.php';
$pdo = $GLOBALS['pdo'];

$stmt = $pdo->query("DESCRIBE room_type_translations");
$columns = $stmt->fetchAll();
echo "<pre>";
print_r($columns);
echo "</pre>";

$stmt = $pdo->query("SELECT * FROM room_type_translations LIMIT 3");
$data = $stmt->fetchAll();
echo "<pre>";
print_r($data);
echo "</pre>";
?>