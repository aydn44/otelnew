<?php
// test_price_debug.php - Bu dosyayı public_html klasörüne koyun
require_once __DIR__ . '/config.php';

echo "<h1>🔍 Fiyat Debug Test</h1>";

// URL parametrelerini al
$oda_id = isset($_GET['oda_id']) ? intval($_GET['oda_id']) : 19;

echo "<h2>Test Edilen Oda ID: " . $oda_id . "</h2>";

// Test 1: Doğrudan PDO ile
echo "<h3>Test 1: PDO ile Doğrudan Sorgu</h3>";
try {
    $pdo = $GLOBALS['pdo'];
    $stmt = $pdo->prepare("SELECT * FROM room_types WHERE id = ?");
    $stmt->execute([$oda_id]);
    $room = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($room) {
        echo "✅ Oda bulundu!<br>";
        echo "Oda Adı: " . htmlspecialchars($room['name']) . "<br>";
        echo "Base Price: " . $room['base_price'] . "<br>";
        echo "Currency: " . $room['currency'] . "<br>";
        echo "<pre>";
        print_r($room);
        echo "</pre>";
    } else {
        echo "❌ Oda bulunamadı!";
    }
} catch (Exception $e) {
    echo "❌ Hata: " . $e->getMessage();
}

// Test 2: RoomRepository ile
echo "<h3>Test 2: RoomRepository ile</h3>";
try {
    require_once __DIR__ . '/lib/RoomRepository.php';
    $roomRepo = new RoomRepository($GLOBALS['pdo']);
    $room_type = $roomRepo->getRoomTypeById($oda_id);
    
    if ($room_type) {
        echo "✅ RoomRepository çalıştı!<br>";
        echo "Base Price: " . $room_type['base_price'] . "<br>";
        echo "<pre>";
        print_r($room_type);
        echo "</pre>";
    } else {
        echo "❌ RoomRepository boş döndü!";
    }
} catch (Exception $e) {
    echo "❌ Hata: " . $e->getMessage();
}

// Test 3: Tüm odaları listele
echo "<h3>Test 3: Tüm Oda Tipleri</h3>";
try {
    $stmt = $pdo->query("SELECT id, name, base_price, currency FROM room_types");
    $all_rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Ad</th><th>Fiyat</th><th>Para Birimi</th></tr>";
    foreach ($all_rooms as $r) {
        echo "<tr>";
        echo "<td>" . $r['id'] . "</td>";
        echo "<td>" . htmlspecialchars($r['name']) . "</td>";
        echo "<td><strong>" . $r['base_price'] . "</strong></td>";
        echo "<td>" . $r['currency'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} catch (Exception $e) {
    echo "❌ Hata: " . $e->getMessage();
}

?>