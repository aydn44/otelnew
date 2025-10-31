<?php
// setup_currency_tables.php
// Bu dosyayı /admin/ klasörüne yükleyin ve tarayıcıdan çalıştırın

require_once __DIR__ . '/../config.php';

try {
    $pdo = $GLOBALS['pdo'];
    
    // currency_rates tablosunu oluştur
    $sql1 = "CREATE TABLE IF NOT EXISTS `currency_rates` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `code` varchar(3) NOT NULL,
      `name` varchar(50) NOT NULL,
      `symbol` varchar(5) NOT NULL,
      `rate_to_base` decimal(10,4) NOT NULL DEFAULT '1.0000',
      `is_base` tinyint(1) NOT NULL DEFAULT '0',
      `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      UNIQUE KEY `code` (`code`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($sql1);
    echo "✅ currency_rates tablosu oluşturuldu<br>";
    
    // Varsayılan para birimlerini ekle
    $sql2 = "INSERT IGNORE INTO `currency_rates` (`code`, `name`, `symbol`, `rate_to_base`, `is_base`) VALUES
    ('TL', 'Türk Lirası', '₺', 1.0000, 1),
    ('USD', 'Amerikan Doları', '$', 33.2000, 0),
    ('EUR', 'Euro', '€', 35.5000, 0),
    ('GBP', 'İngiliz Sterlini', '£', 42.3000, 0)";
    
    $pdo->exec($sql2);
    echo "✅ Varsayılan para birimleri eklendi<br>";
    
    // system_settings tablosu (eğer yoksa)
    $sql3 = "CREATE TABLE IF NOT EXISTS `system_settings` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `setting_key` varchar(100) NOT NULL,
      `setting_value` text,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      UNIQUE KEY `setting_key` (`setting_key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($sql3);
    echo "✅ system_settings tablosu oluşturuldu<br>";
    
    // Ana para birimi ayarını ekle
    $sql4 = "INSERT INTO `system_settings` (`setting_key`, `setting_value`) VALUES
    ('base_currency', 'TL'),
    ('currency_decimal_places', '2'),
    ('currency_format', 'symbol_after')
    ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`)";
    
    $pdo->exec($sql4);
    echo "✅ Sistem ayarları eklendi<br>";
    
    // Opsiyonel: Kur değişiklik logları için tablo
    $sql5 = "CREATE TABLE IF NOT EXISTS `currency_logs` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `currency_code` varchar(3) DEFAULT NULL,
      `rate` decimal(10,4) DEFAULT NULL,
      `action` varchar(50) DEFAULT NULL,
      `user_id` int(11) DEFAULT NULL,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      KEY `idx_currency` (`currency_code`),
      KEY `idx_date` (`created_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($sql5);
    echo "✅ currency_logs tablosu oluşturuldu<br>";
    
    echo "<br><h2 style='color: green;'>✅ TÜM TABLOLAR BAŞARIYLA OLUŞTURULDU!</h2>";
    echo "<p>Şimdi <a href='currency-management.php'>Döviz Kuru Yönetimi</a> sayfasına gidebilirsiniz.</p>";
    
} catch (PDOException $e) {
    echo "<h2 style='color: red;'>❌ HATA:</h2>";
    echo "<pre>" . $e->getMessage() . "</pre>";
}
?>