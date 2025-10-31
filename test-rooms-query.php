<?php
require_once 'config.php';
$pdo = $GLOBALS['pdo'];

$stmt = $pdo->prepare("
    SELECT 
        r.id, 
        r.room_number,
        r.status,
        CONCAT('/uploads/', rt.featured_image) as image_url,
        rt.base_price as price_per_night,
        rt.currency,
        rt.capacity,
        COALESCE(rtt.name, 'Oda Tipi') as room_type_name
    FROM rooms r
    JOIN room_types rt ON r.room_type_id = rt.id
    LEFT JOIN room_type_translations rtt ON rt.id = rtt.room_type_id AND rtt.language_code = 'tr'
    WHERE r.status = 'available' 
    AND rt.featured_image NOT LIKE '%placeholder%'
    ORDER BY r.id ASC
");
$stmt->execute();
$rooms = $stmt->fetchAll();

echo "<h2>Ana Sayfada Çıkması Gereken Odalar:</h2>";
echo "<pre>";
print_r($rooms);
echo "</pre>";

// Tüm müsait odaları göster
$stmt2 = $pdo->query("SELECT id, room_number, status FROM rooms WHERE status = 'available'");
$allRooms = $stmt2->fetchAll();
echo "<h2>Tüm Müsait Odalar:</h2>";
echo "<pre>";
print_r($allRooms);
echo "</pre>";
?>