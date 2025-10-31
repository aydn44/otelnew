<?php
require_once 'config.php';
$pdo = $GLOBALS['pdo'];

$stmt = $pdo->query("SHOW TABLES");
$tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

echo "<h2>Veritabanındaki Tablolar:</h2>";
echo "<pre>";
print_r($tables);
echo "</pre>";

// Room ile ilgili tabloları ara
$roomTables = array_filter($tables, function($t) {
    return stripos($t, 'room') !== false;
});

echo "<h2>Room ile ilgili tablolar:</h2>";
echo "<pre>";
print_r($roomTables);
echo "</pre>";
?>