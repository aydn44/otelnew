<?php
// admin/reservations_debug.php - Hata ayıklama için
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h1>🔍 Debug Test</h1>";

// 1. Config dosyasını test et
echo "<h2>1. Config Testi:</h2>";
if (file_exists(__DIR__ . '/../config.php')) {
    echo "✅ config.php dosyası mevcut<br>";
    try {
        require_once __DIR__ . '/../config.php';
        echo "✅ config.php başarıyla yüklendi<br>";
        
        if (isset($pdo)) {
            echo "✅ PDO değişkeni mevcut<br>";
            echo "📊 PDO Bağlantı Durumu: " . ($pdo ? "Bağlı" : "Bağlı değil") . "<br>";
        } else {
            echo "❌ PDO değişkeni bulunamadı<br>";
        }
    } catch (Exception $e) {
        echo "❌ Config yüklenirken hata: " . $e->getMessage() . "<br>";
    }
} else {
    echo "❌ config.php dosyası bulunamadı<br>";
}

// 2. Auth check testi
echo "<h2>2. Auth Check Testi:</h2>";
if (file_exists(__DIR__ . '/auth_check.php')) {
    echo "✅ auth_check.php dosyası mevcut<br>";
    try {
        require_once __DIR__ . '/auth_check.php';
        echo "✅ auth_check.php başarıyla yüklendi<br>";
    } catch (Exception $e) {
        echo "❌ Auth check hata: " . $e->getMessage() . "<br>";
    }
} else {
    echo "❌ auth_check.php dosyası bulunamadı<br>";
}

// 3. BookingRepository testi
echo "<h2>3. BookingRepository Testi:</h2>";
if (file_exists(__DIR__ . '/../lib/BookingRepository.php')) {
    echo "✅ BookingRepository.php dosyası mevcut<br>";
    try {
        require_once __DIR__ . '/../lib/BookingRepository.php';
        echo "✅ BookingRepository.php başarıyla yüklendi<br>";
        
        if (isset($pdo) && $pdo) {
            $bookingRepo = new App\Lib\BookingRepository($pdo);
            echo "✅ BookingRepository instance oluşturuldu<br>";
            
            // Basit test sorgusu
            try {
                $count = $bookingRepo->getFilteredBookingsCount();
                echo "✅ Toplam rezervasyon sayısı: " . $count . "<br>";
            } catch (Exception $e) {
                echo "❌ BookingRepository method hatası: " . $e->getMessage() . "<br>";
            }
        } else {
            echo "❌ PDO bağlantısı yok, BookingRepository test edilemiyor<br>";
        }
    } catch (Exception $e) {
        echo "❌ BookingRepository yüklenirken hata: " . $e->getMessage() . "<br>";
    }
} else {
    echo "❌ BookingRepository.php dosyası bulunamadı<br>";
}

// 4. Veritabanı tablosu testi
echo "<h2>4. Veritabanı Testi:</h2>";
if (isset($pdo) && $pdo) {
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE 'bookings'");
        $table_exists = $stmt->rowCount() > 0;
        
        if ($table_exists) {
            echo "✅ 'bookings' tablosu mevcut<br>";
            
            // Tablo yapısını kontrol et
            $stmt = $pdo->query("DESCRIBE bookings");
            $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo "📊 Tablo sütunları: ";
            foreach ($columns as $col) {
                echo $col['Field'] . ", ";
            }
            echo "<br>";
            
            // Rezervasyon sayısını kontrol et
            $stmt = $pdo->query("SELECT COUNT(*) FROM bookings");
            $count = $stmt->fetchColumn();
            echo "📊 Toplam rezervasyon: " . $count . "<br>";
            
        } else {
            echo "❌ 'bookings' tablosu bulunamadı<br>";
        }
    } catch (Exception $e) {
        echo "❌ Veritabanı hatası: " . $e->getMessage() . "<br>";
    }
} else {
    echo "❌ PDO bağlantısı yok<br>";
}

// 5. Sidebar dosyası testi
echo "<h2>5. Sidebar Testi:</h2>";
if (file_exists(__DIR__ . '/../includes/admin_sidebar.php')) {
    echo "✅ admin_sidebar.php dosyası mevcut<br>";
} else {
    echo "❌ admin_sidebar.php dosyası bulunamadı<br>";
}

echo "<hr>";
echo "<h2>✅ Test Tamamlandı</h2>";
echo "<p><a href='reservations.php'>Rezervasyonlar sayfasını dene</a></p>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Debug Test</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        h1 { color: #333; }
        h2 { color: #666; border-bottom: 1px solid #ddd; }
    </style>
</head>
<body>
<!-- Yukarıdaki PHP kodu burada çalışacak -->
</body>
</html>