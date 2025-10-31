<?php
// setup_currency_tables_fixed.php
// Bu dosyayı /admin/ klasörüne yükleyin ve tarayıcıdan çalıştırın

require_once __DIR__ . '/../config.php';

try {
    $pdo = $GLOBALS['pdo'];
    
    echo "<h2>Döviz Kuru Tabloları Kurulumu</h2>";
    
    // Önce mevcut tabloları kontrol et ve varsa sil
    echo "📋 Mevcut tablolar kontrol ediliyor...<br>";
    
    // currency_rates tablosunu sil (eğer varsa)
    $pdo->exec("DROP TABLE IF EXISTS `currency_rates`");
    echo "✅ Eski currency_rates tablosu temizlendi<br>";
    
    // currency_rates tablosunu yeniden oluştur
    $sql1 = "CREATE TABLE `currency_rates` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `code` varchar(3) NOT NULL,
      `name` varchar(50) NOT NULL,
      `symbol` varchar(5) NOT NULL,
      `rate_to_base` decimal(10,4) NOT NULL DEFAULT '1.0000',
      `is_base` tinyint(1) NOT NULL DEFAULT '0',
      `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      UNIQUE KEY `unique_code` (`code`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql1);
    echo "✅ currency_rates tablosu oluşturuldu<br>";
    
    // Tabloyu kontrol et
    $check = $pdo->query("DESCRIBE currency_rates");
    $columns = $check->fetchAll(PDO::FETCH_COLUMN);
    echo "📊 Tablo sütunları: " . implode(", ", $columns) . "<br>";
    
    // Varsayılan para birimlerini tek tek ekle
    echo "<br>💱 Para birimleri ekleniyor...<br>";
    
    $currencies = [
        ['TL', 'Türk Lirası', '₺', 1.0000, 1],
        ['USD', 'Amerikan Doları', '$', 33.2000, 0],
        ['EUR', 'Euro', '€', 35.5000, 0],
        ['GBP', 'İngiliz Sterlini', '£', 42.3000, 0]
    ];
    
    $stmt = $pdo->prepare("INSERT INTO currency_rates (code, name, symbol, rate_to_base, is_base) VALUES (?, ?, ?, ?, ?)");
    
    foreach ($currencies as $currency) {
        try {
            $stmt->execute($currency);
            echo "✅ {$currency[0]} - {$currency[1]} eklendi<br>";
        } catch (Exception $e) {
            echo "⚠️ {$currency[0]} eklenirken hata: " . $e->getMessage() . "<br>";
        }
    }
    
    // system_settings tablosu
    echo "<br>⚙️ Sistem ayarları tablosu oluşturuluyor...<br>";
    
    $pdo->exec("DROP TABLE IF EXISTS `system_settings`");
    
    $sql3 = "CREATE TABLE `system_settings` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `setting_key` varchar(100) NOT NULL,
      `setting_value` text,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      UNIQUE KEY `unique_key` (`setting_key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql3);
    echo "✅ system_settings tablosu oluşturuldu<br>";
    
    // Sistem ayarlarını ekle
    $settings = [
        ['base_currency', 'TL'],
        ['currency_decimal_places', '2'],
        ['currency_format', 'symbol_after']
    ];
    
    $stmt = $pdo->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
    
    foreach ($settings as $setting) {
        $stmt->execute($setting);
        echo "✅ Ayar eklendi: {$setting[0]} = {$setting[1]}<br>";
    }
    
    // Opsiyonel: Log tablosu
    echo "<br>📝 Log tablosu oluşturuluyor...<br>";
    
    $pdo->exec("DROP TABLE IF EXISTS `currency_logs`");
    
    $sql5 = "CREATE TABLE `currency_logs` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `currency_code` varchar(3) DEFAULT NULL,
      `rate` decimal(10,4) DEFAULT NULL,
      `action` varchar(50) DEFAULT NULL,
      `user_id` int(11) DEFAULT NULL,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      KEY `idx_currency` (`currency_code`),
      KEY `idx_date` (`created_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql5);
    echo "✅ currency_logs tablosu oluşturuldu<br>";
    
    // Test - Verileri kontrol et
    echo "<br><h3>📊 Eklenen Veriler:</h3>";
    $test = $pdo->query("SELECT * FROM currency_rates");
    $results = $test->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Kod</th><th>İsim</th><th>Sembol</th><th>Kur</th><th>Ana Birim</th></tr>";
    foreach ($results as $row) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['code']}</td>";
        echo "<td>{$row['name']}</td>";
        echo "<td>{$row['symbol']}</td>";
        echo "<td>{$row['rate_to_base']}</td>";
        echo "<td>" . ($row['is_base'] ? 'Evet' : 'Hayır') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<br><h2 style='color: green;'>✅ TÜM İŞLEMLER BAŞARIYLA TAMAMLANDI!</h2>";
    echo "<p><a href='currency-management.php' style='background: blue; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Döviz Kuru Yönetimine Git</a></p>";
    
} catch (PDOException $e) {
    echo "<h2 style='color: red;'>❌ HATA OLUŞTU:</h2>";
    echo "<pre style='background: #f5f5f5; padding: 10px; border: 1px solid #ddd;'>";
    echo "Hata Mesajı: " . $e->getMessage() . "\n";
    echo "Hata Kodu: " . $e->getCode() . "\n";
    echo "Dosya: " . $e->getFile() . "\n";
    echo "Satır: " . $e->getLine() . "\n";
    echo "</pre>";
    
    // Debug için
    echo "<h3>Debug Bilgileri:</h3>";
    echo "<pre>";
    var_dump($pdo);
    echo "</pre>";
}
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
}
table th {
    background: #4CAF50;
    color: white;
    padding: 10px;
}
table td {
    padding: 8px;
}
table tr:nth-child(even) {
    background: #f2f2f2;
}
</style>