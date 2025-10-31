<?php
require_once 'config.php';
$pdo = $GLOBALS['pdo'];

$stmt = $pdo->query("
    SELECT 
        r.id, 
        r.room_number,
        rt.featured_image,
        rt.base_price,
        rt.currency
    FROM rooms r
    JOIN room_types rt ON r.room_type_id = rt.id
    WHERE r.status = 'available'
    LIMIT 3
");
$rooms = $stmt->fetchAll();

echo "<h2>Odalar ve Resimleri:</h2>";
echo "<pre>";
print_r($rooms);
echo "</pre>";

// Resim yollarını kontrol et
echo "<h2>Resim Yolları:</h2>";
foreach ($rooms as $room) {
    echo "Oda #" . $room['room_number'] . ": " . ($room['featured_image'] ?? 'NULL') . "<br>";
}
?>