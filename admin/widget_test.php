<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Widget Test</h1>";

// Config test
try {
    require_once __DIR__ . '/../config.php';
    echo "<p>✅ Config yüklendi</p>";
    
    if (isset($pdo)) {
        echo "<p>✅ PDO mevcut</p>";
        
        // Database test
        $stmt = $pdo->query("SELECT 1");
        echo "<p>✅ Database bağlantısı çalışıyor</p>";
        
        // Widget settings tablosu var mı?
        $stmt = $pdo->query("SHOW TABLES LIKE 'widget_settings'");
        if ($stmt->rowCount() > 0) {
            echo "<p>✅ widget_settings tablosu mevcut</p>";
        } else {
            echo "<p>❌ widget_settings tablosu yok - oluşturuluyor...</p>";
            
            // Tabloyu oluştur
            $sql = "CREATE TABLE IF NOT EXISTS widget_settings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                setting_key VARCHAR(100) UNIQUE NOT NULL,
                setting_value TEXT,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )";
            $pdo->exec($sql);
            echo "<p>✅ Tablo oluşturuldu</p>";
        }
        
        // WidgetSettings sınıfını test et
        require_once __DIR__ . '/../lib/WidgetSettings.php';
        $widgetSettings = new App\Lib\WidgetSettings($pdo);
        echo "<p>✅ WidgetSettings sınıfı yüklendi</p>";
        
        // Ayarları test et
        $settings = $widgetSettings->getAllSettings();
        echo "<p>✅ " . count($settings) . " ayar bulundu</p>";
        
        echo "<h3>Test başarılı! Ana widget sayfasına dönebilirsiniz.</h3>";
        echo "<a href='widget_management.php'>Widget Management'a git</a>";
        
    } else {
        echo "<p>❌ PDO bulunamadı</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Hata: " . $e->getMessage() . "</p>";
}
?>