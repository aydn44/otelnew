<?php
// admin/currency_debug.php - Para birimi sistemi test sayfası
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h1>💱 Para Birimi Sistemi Debug</h1>";

// 1. Config dosyasını test et
echo "<h2>1. Config Testi:</h2>";
try {
    require_once __DIR__ . '/../config.php';
    echo "✅ config.php yüklendi<br>";
    
    if (isset($pdo) && $pdo) {
        echo "✅ PDO bağlantısı var<br>";
    } else {
        echo "❌ PDO bağlantısı yok<br>";
        exit;
    }
} catch (Exception $e) {
    echo "❌ Config hatası: " . $e->getMessage() . "<br>";
    exit;
}

// 2. Veritabanı tablolarını kontrol et
echo "<h2>2. Veritabanı Tabloları:</h2>";

try {
    // currency_rates tablosu
    $stmt = $pdo->query("SHOW TABLES LIKE 'currency_rates'");
    if ($stmt->rowCount() > 0) {
        echo "✅ currency_rates tablosu mevcut<br>";
        
        // Tablo içeriğini kontrol et
        $stmt = $pdo->query("SELECT COUNT(*) FROM currency_rates");
        $count = $stmt->fetchColumn();
        echo "📊 currency_rates kayıt sayısı: $count<br>";
        
        if ($count == 0) {
            echo "<strong style='color: orange;'>⚠️ currency_rates tablosu boş! Veri eklenmeli.</strong><br>";
        }
    } else {
        echo "❌ currency_rates tablosu bulunamadı<br>";
        echo "<strong style='color: red;'>SORUN: currency_rates tablosu oluşturulmalı!</strong><br>";
    }

    // system_settings tablosu
    $stmt = $pdo->query("SHOW TABLES LIKE 'system_settings'");
    if ($stmt->rowCount() > 0) {
        echo "✅ system_settings tablosu mevcut<br>";
        
        $stmt = $pdo->query("SELECT COUNT(*) FROM system_settings");
        $count = $stmt->fetchColumn();
        echo "📊 system_settings kayıt sayısı: $count<br>";
    } else {
        echo "❌ system_settings tablosu bulunamadı<br>";
        echo "<strong style='color: red;'>SORUN: system_settings tablosu oluşturulmalı!</strong><br>";
    }

} catch (Exception $e) {
    echo "❌ Veritabanı hatası: " . $e->getMessage() . "<br>";
}

// 3. CurrencyConverter dosyasını test et
echo "<h2>3. CurrencyConverter Testi:</h2>";
if (file_exists(__DIR__ . '/../lib/CurrencyConverter.php')) {
    echo "✅ CurrencyConverter.php dosyası mevcut<br>";
    
    try {
        require_once __DIR__ . '/../lib/CurrencyConverter.php';
        echo "✅ CurrencyConverter.php yüklendi<br>";
        
        $converter = new App\Lib\CurrencyConverter($pdo);
        echo "✅ CurrencyConverter instance oluşturuldu<br>";
        
        // Test conversions
        $rates = $converter->getRates();
        echo "📊 Yüklenen kurlar: " . count($rates) . " adet<br>";
        
        if (empty($rates)) {
            echo "<strong style='color: red;'>SORUN: Hiç kur verisi yok!</strong><br>";
        } else {
            echo "📋 Mevcut kurlar:<br>";
            foreach ($rates as $currency => $data) {
                echo "- $currency: " . $data['rate'] . ($data['is_base'] ? ' (Ana para birimi)' : '') . "<br>";
            }
        }
        
        // Test conversion
        if (!empty($rates)) {
            $base = $converter->getBaseCurrency();
            echo "🏦 Ana para birimi: $base<br>";
            
            // Sample conversion test
            $test_amount = 100;
            if (isset($rates['EUR']) && isset($rates['TL'])) {
                $converted = $converter->convert($test_amount, 'EUR', 'TL');
                echo "💱 Test dönüşüm: $test_amount EUR = $converted TL<br>";
            }
        }
        
    } catch (Exception $e) {
        echo "❌ CurrencyConverter hatası: " . $e->getMessage() . "<br>";
        echo "<pre>" . $e->getTraceAsString() . "</pre>";
    }
} else {
    echo "❌ CurrencyConverter.php dosyası bulunamadı<br>";
    echo "<strong style='color: red;'>SORUN: CurrencyConverter.php dosyası eklenmeli!</strong><br>";
}

// 4. BookingRepository'yi test et
echo "<h2>4. BookingRepository Testi:</h2>";
if (file_exists(__DIR__ . '/../lib/BookingRepository.php')) {
    echo "✅ BookingRepository.php dosyası mevcut<br>";
    
    try {
        require_once __DIR__ . '/../lib/BookingRepository.php';
        $bookingRepo = new App\Lib\BookingRepository($pdo);
        echo "✅ BookingRepository instance oluşturuldu<br>";
        
        // Test currency converter access
        $converter = $bookingRepo->getCurrencyConverter();
        if ($converter) {
            echo "✅ BookingRepository'den CurrencyConverter'a erişim var<br>";
        } else {
            echo "❌ BookingRepository'den CurrencyConverter'a erişim yok<br>";
        }
        
        // Test dashboard stats
        try {
            $stats = $bookingRepo->getDashboardStats('EUR');
            echo "✅ Dashboard stats EUR bazında alındı<br>";
            echo "📊 Today income: " . ($stats['today_income'] ?? 'N/A') . "<br>";
        } catch (Exception $e) {
            echo "❌ Dashboard stats hatası: " . $e->getMessage() . "<br>";
        }
        
    } catch (Exception $e) {
        echo "❌ BookingRepository hatası: " . $e->getMessage() . "<br>";
    }
} else {
    echo "❌ BookingRepository.php dosyası bulunamadı<br>";
}

echo "<hr>";
echo "<h2>🔧 Çözüm Önerileri:</h2>";

// Sorun çözme önerileri
$stmt = $pdo->query("SHOW TABLES LIKE 'currency_rates'");
if ($stmt->rowCount() == 0) {
    echo "<div style='background: #fee; padding: 15px; border-radius: 8px; margin: 10px 0;'>";
    echo "<h3>❌ Kritik Sorun: currency_rates tablosu yok</h3>";
    echo "<p>Aşağıdaki SQL kodunu çalıştırın:</p>";
    echo "<textarea style='width: 100%; height: 200px; font-family: monospace;'>";
    echo "CREATE TABLE IF NOT EXISTS currency_rates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    currency_code VARCHAR(3) NOT NULL,
    currency_name VARCHAR(50) NOT NULL,
    rate_to_base DECIMAL(10,4) NOT NULL DEFAULT 1.0000,
    is_base_currency BOOLEAN DEFAULT FALSE,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_currency (currency_code)
);

INSERT INTO currency_rates (currency_code, currency_name, rate_to_base, is_base_currency) VALUES
('TL', 'Türk Lirası', 1.0000, TRUE),
('EUR', 'Euro', 35.50, FALSE),
('USD', 'Amerikan Doları', 33.20, FALSE),
('GBP', 'İngiliz Sterlini', 42.30, FALSE)
ON DUPLICATE KEY UPDATE
rate_to_base = VALUES(rate_to_base),
last_updated = CURRENT_TIMESTAMP;";
    echo "</textarea>";
    echo "</div>";
}

if (!file_exists(__DIR__ . '/../lib/CurrencyConverter.php')) {
    echo "<div style='background: #fef; padding: 15px; border-radius: 8px; margin: 10px 0;'>";
    echo "<h3>❌ Dosya Eksik: CurrencyConverter.php</h3>";
    echo "<p>lib/CurrencyConverter.php dosyasını oluşturun.</p>";
    echo "</div>";
}

echo "<div style='background: #efe; padding: 15px; border-radius: 8px; margin: 10px 0;'>";
echo "<h3>✅ Test Tamamlandı</h3>";
echo "<p>Sorunları çözdükten sonra <a href='reservations.php'>rezervasyonlar sayfasını</a> tekrar test edin.</p>";
echo "</div>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Currency Debug</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            padding: 20px; 
            background: #f5f5f5; 
            max-width: 1200px;
            margin: 0 auto;
        }
        h1 { color: #2a5298; }
        h2 { 
            color: #666; 
            border-bottom: 2px solid #ddd; 
            padding-bottom: 10px;
            margin-top: 30px;
        }
        pre { 
            background: #f8f8f8; 
            padding: 15px; 
            border-radius: 5px; 
            overflow-x: auto;
        }
    </style>
</head>
<body>
<!-- PHP içerik yukarıda -->
</body>
</html>