<?php
// currency_test.php - /admin/ klasörüne yükleyin
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';

$pdo = $GLOBALS['pdo'];

echo "<h2>🔍 Para Birimi Sistemi Kontrolü</h2>";

// 1. Kurları kontrol et
echo "<h3>1️⃣ Mevcut Kurlar:</h3>";
$stmt = $pdo->query("SELECT * FROM currency_rates ORDER BY code");
$rates = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Kod</th><th>İsim</th><th>Kur (TL)</th><th>Ana Birim</th></tr>";
foreach ($rates as $rate) {
    echo "<tr>";
    echo "<td>{$rate['code']}</td>";
    echo "<td>{$rate['name']}</td>";
    echo "<td><strong>{$rate['rate_to_base']}</strong></td>";
    echo "<td>" . ($rate['is_base'] ? 'EVET' : 'Hayır') . "</td>";
    echo "</tr>";
}
echo "</table>";

// 2. Test rezervasyon ekle
echo "<h3>2️⃣ Test Rezervasyonu:</h3>";

// Önce mevcut EUR rezervasyonu var mı kontrol et
$checkStmt = $pdo->query("SELECT * FROM bookings WHERE currency = 'EUR' ORDER BY id DESC LIMIT 1");
$eurBooking = $checkStmt->fetch(PDO::FETCH_ASSOC);

if ($eurBooking) {
    echo "<p>Mevcut EUR rezervasyon bulundu:</p>";
    echo "<ul>";
    echo "<li>ID: {$eurBooking['id']}</li>";
    echo "<li>Fiyat: {$eurBooking['total_price']} {$eurBooking['currency']}</li>";
    echo "<li>Durum: {$eurBooking['status']}</li>";
    echo "</ul>";
    
    // TL karşılığını hesapla
    $eurRate = 1;
    foreach ($rates as $rate) {
        if ($rate['code'] == 'EUR') {
            $eurRate = $rate['rate_to_base'];
            break;
        }
    }
    
    $tlValue = $eurBooking['total_price'] * $eurRate;
    echo "<p><strong>📊 Hesaplama:</strong></p>";
    echo "<p>{$eurBooking['total_price']} EUR × {$eurRate} = <strong>{$tlValue} TL</strong></p>";
} else {
    echo "<p>EUR rezervasyon bulunamadı.</p>";
}

// 3. BookingRepository kontrolü
echo "<h3>3️⃣ BookingRepository Kontrolü:</h3>";

// BookingRepository'yi test et
if (file_exists(__DIR__ . '/../lib/BookingRepository.php')) {
    require_once __DIR__ . '/../lib/BookingRepository.php';
    
    $bookingRepo = new \App\Lib\BookingRepository($pdo);
    
    // getDashboardStats metodunu test et
    echo "<p>getDashboardStats() çağrılıyor...</p>";
    
    // EUR bazında istatistikler
    $statsEUR = $bookingRepo->getDashboardStats('EUR');
    echo "<p><strong>EUR bazında gelir:</strong> " . ($statsEUR['today_income'] ?? 0) . " EUR</p>";
    
    // TL bazında istatistikler
    $statsTL = $bookingRepo->getDashboardStats('TL');
    echo "<p><strong>TL bazında gelir:</strong> " . ($statsTL['today_income'] ?? 0) . " TL</p>";
    
    // Default (TL) istatistikler
    $statsDefault = $bookingRepo->getDashboardStats();
    echo "<p><strong>Default gelir:</strong> " . ($statsDefault['today_income'] ?? 0) . "</p>";
    
} else {
    echo "<p>❌ BookingRepository.php bulunamadı!</p>";
}

// 4. CurrencyConverter kontrolü
echo "<h3>4️⃣ CurrencyConverter Kontrolü:</h3>";

if (file_exists(__DIR__ . '/../helpers/CurrencyConverter.php')) {
    require_once __DIR__ . '/../helpers/CurrencyConverter.php';
    
    $converter = new \App\Helpers\CurrencyConverter($pdo);
    
    // Test dönüşümler
    echo "<p><strong>Test Dönüşümler:</strong></p>";
    echo "<ul>";
    echo "<li>50 EUR = " . $converter->convert(50, 'EUR', 'TL') . " TL</li>";
    echo "<li>100 USD = " . $converter->convert(100, 'USD', 'TL') . " TL</li>";
    echo "<li>1000 TL = " . $converter->convert(1000, 'TL', 'EUR') . " EUR</li>";
    echo "</ul>";
} else {
    echo "<p>❌ CurrencyConverter.php bulunamadı!</p>";
}

// 5. SQL Sorgu Testi
echo "<h3>5️⃣ SQL Sorgu Testi:</h3>";

$testQuery = "
    SELECT 
        b.*,
        CASE 
            WHEN b.currency != 'TL' THEN b.total_price * COALESCE(cr.rate_to_base, 1)
            ELSE b.total_price
        END as price_in_tl
    FROM bookings b
    LEFT JOIN currency_rates cr ON b.currency = cr.code
    WHERE b.status = 'confirmed'
    ORDER BY b.id DESC
    LIMIT 5
";

$result = $pdo->query($testQuery);
$bookings = $result->fetchAll(PDO::FETCH_ASSOC);

echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Orijinal Fiyat</th><th>Para Birimi</th><th>TL Karşılığı</th></tr>";
foreach ($bookings as $booking) {
    echo "<tr>";
    echo "<td>{$booking['id']}</td>";
    echo "<td>{$booking['total_price']}</td>";
    echo "<td>{$booking['currency']}</td>";
    echo "<td><strong>" . number_format($booking['price_in_tl'], 2) . " TL</strong></td>";
    echo "</tr>";
}
echo "</table>";

// 6. Çözüm önerisi
echo "<h3>✅ Çözüm Önerileri:</h3>";
echo "<div style='background: #f0f8ff; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
echo "<p><strong>Eğer kurlar doğru ama dashboard'da yanlış görünüyorsa:</strong></p>";
echo "<ol>";
echo "<li>BookingRepository.php dosyasında getDashboardStats() metodunu kontrol edin</li>";
echo "<li>Dashboard.php dosyasında para birimi dönüşümünün yapıldığından emin olun</li>";
echo "<li>Rezervasyon eklerken currency alanının doğru kaydedildiğini kontrol edin</li>";
echo "</ol>";
echo "</div>";

// Debug bilgileri
echo "<h3>🐛 Debug Bilgileri:</h3>";
echo "<pre style='background: #f5f5f5; padding: 10px; border: 1px solid #ddd;'>";

// Session bilgileri
echo "Session User ID: " . ($_SESSION['user_id'] ?? 'YOK') . "\n";
echo "Session Admin ID: " . ($_SESSION['admin_id'] ?? 'YOK') . "\n";

// Toplam rezervasyon sayısı
$countStmt = $pdo->query("SELECT COUNT(*) as total, COUNT(DISTINCT currency) as currencies FROM bookings");
$counts = $countStmt->fetch(PDO::FETCH_ASSOC);
echo "Toplam Rezervasyon: " . $counts['total'] . "\n";
echo "Farklı Para Birimi Sayısı: " . $counts['currencies'] . "\n";

// Para birimi dağılımı
$distStmt = $pdo->query("SELECT currency, COUNT(*) as count, SUM(total_price) as total FROM bookings GROUP BY currency");
$distribution = $distStmt->fetchAll(PDO::FETCH_ASSOC);
echo "\nPara Birimi Dağılımı:\n";
foreach ($distribution as $dist) {
    echo "- {$dist['currency']}: {$dist['count']} rezervasyon, Toplam: {$dist['total']}\n";
}

echo "</pre>";
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 1200px;
    margin: 20px auto;
    padding: 20px;
    background: #f0f0f0;
}
h2, h3 {
    color: #333;
}
table {
    background: white;
    width: 100%;
    border-collapse: collapse;
    margin: 10px 0;
}
table th {
    background: #4CAF50;
    color: white;
    padding: 10px;
}
table td {
    padding: 8px;
    border: 1px solid #ddd;
}
table tr:nth-child(even) {
    background: #f2f2f2;
}
pre {
    white-space: pre-wrap;
    word-wrap: break-word;
}
</style>