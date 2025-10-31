<?php
require_once 'config.php';
$pdo = $GLOBALS['pdo'];

$stmt = $pdo->query("DESCRIBE rooms");
$columns = $stmt->fetchAll();

echo "<h2>Rooms Tablosu Yapısı:</h2>";
echo "<pre>";
print_r($columns);
echo "</pre>";

// İlk 5 odayı göster
echo "<h2>Örnek Odalar:</h2>";
$stmt = $pdo->query("SELECT * FROM rooms LIMIT 5");
$rooms = $stmt->fetchAll();
echo "<pre>";
print_r($rooms);
echo "</pre>";
?>