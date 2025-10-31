<?php
// setup_homepage_tables.php - Admin klasörüne yükleyin ve çalıştırın
require_once __DIR__ . '/../config.php';

$pdo = $GLOBALS['pdo'];

echo "<h2>📋 Ana Sayfa Tabloları Kurulumu</h2>";

try {
    // 1. homepage_sliders tablosu
    $sql1 = "CREATE TABLE IF NOT EXISTS `homepage_sliders` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `title` varchar(255) NOT NULL,
      `subtitle` text,
      `image_url` varchar(500) NOT NULL,
      `button_text` varchar(100) DEFAULT NULL,
      `button_url` varchar(255) DEFAULT NULL,
      `display_order` int(11) DEFAULT 0,
      `is_active` tinyint(1) DEFAULT 1,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($sql1);
    echo "✅ homepage_sliders tablosu oluşturuldu<br>";
    
    // Örnek veri ekle
    $check = $pdo->query("SELECT COUNT(*) FROM homepage_sliders")->fetchColumn();
    if ($check == 0) {
        $pdo->exec("INSERT INTO `homepage_sliders` (`title`, `subtitle`, `image_url`, `button_text`, `button_url`, `display_order`) VALUES
        ('Hotel Marina City\'e Hoş Geldiniz', 'Konfor ve lüksün buluştuğu nokta', '/uploads/slider/slider1.jpg', 'Rezervasyon Yap', '/rezervasyon', 1),
        ('Muhteşem Deniz Manzarası', 'Her odadan eşsiz İstanbul manzarası', '/uploads/slider/slider2.jpg', 'Odaları Görüntüle', '/odalar', 2),
        ('Özel Spa & Wellness', 'Kendinizi şımartın', '/uploads/slider/slider3.jpg', 'Spa Hizmetleri', '/hizmetler', 3)");
        echo "✅ Örnek slider verileri eklendi<br>";
    }
    
    // 2. homepage_sections tablosu
    $sql2 = "CREATE TABLE IF NOT EXISTS `homepage_sections` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `section_key` varchar(50) NOT NULL UNIQUE,
      `section_title` varchar(255) NOT NULL,
      `section_subtitle` text,
      `section_content` longtext,
      `section_image` varchar(500),
      `display_order` int(11) DEFAULT 0,
      `is_active` tinyint(1) DEFAULT 1,
      `section_type` enum('hero','about','features','cta','services','testimonials','gallery','custom') DEFAULT 'custom',
      `custom_css` text,
      `custom_js` text,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($sql2);
    echo "✅ homepage_sections tablosu oluşturuldu<br>";
    
    // Örnek bölümler ekle
    $check = $pdo->query("SELECT COUNT(*) FROM homepage_sections")->fetchColumn();
    if ($check == 0) {
        $pdo->exec("INSERT INTO `homepage_sections` (`section_key`, `section_title`, `section_subtitle`, `section_content`, `display_order`, `section_type`) VALUES
        ('welcome', 'Hoş Geldiniz', 'Hotel Marina City', '<p>İstanbul\'un kalbinde, eşsiz deniz manzaralı lüks otelimize hoş geldiniz. 2010 yılından beri misafirlerimize unutulmaz konaklama deneyimi sunuyoruz.</p>', 1, 'about'),
        ('features', 'Neden Bizi Tercih Etmelisiniz?', 'Ayrıcalıklarımız', NULL, 2, 'features'),
        ('rooms_preview', 'Odalarımız', 'Konfor ve Lüksün Adresi', '<p>Farklı ihtiyaçlara göre tasarlanmış odalarımızla konforlu bir konaklama deneyimi yaşayın.</p>', 3, 'custom')");
        echo "✅ Örnek bölümler eklendi<br>";
    }
    
    // 3. homepage_features tablosu
    $sql3 = "CREATE TABLE IF NOT EXISTS `homepage_features` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `icon` varchar(100) NOT NULL,
      `title` varchar(255) NOT NULL,
      `description` text,
      `display_order` int(11) DEFAULT 0,
      `is_active` tinyint(1) DEFAULT 1,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($sql3);
    echo "✅ homepage_features tablosu oluşturuldu<br>";
    
    // Örnek özellikler ekle
    $check = $pdo->query("SELECT COUNT(*) FROM homepage_features")->fetchColumn();
    if ($check == 0) {
        $pdo->exec("INSERT INTO `homepage_features` (`icon`, `title`, `description`, `display_order`) VALUES
        ('fa-wifi', 'Ücretsiz Wi-Fi', 'Tüm alanlarda yüksek hızlı internet', 1),
        ('fa-parking', 'Ücretsiz Otopark', 'Güvenli vale ve self-park hizmeti', 2),
        ('fa-spa', 'Spa & Wellness', 'Profesyonel masaj ve bakım hizmetleri', 3),
        ('fa-utensils', 'Restoran & Bar', '24 saat oda servisi ve alakart restoran', 4),
        ('fa-swimming-pool', 'Yüzme Havuzu', 'Açık ve kapalı yüzme havuzları', 5),
        ('fa-dumbbell', 'Fitness Center', 'Modern ekipmanlarla donatılmış spor salonu', 6)");
        echo "✅ Örnek özellikler eklendi<br>";
    }
    
    // 4. homepage_stats tablosu
    $sql4 = "CREATE TABLE IF NOT EXISTS `homepage_stats` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `stat_icon` varchar(100),
      `stat_number` varchar(50) NOT NULL,
      `stat_label` varchar(100) NOT NULL,
      `stat_suffix` varchar(20),
      `display_order` int(11) DEFAULT 0,
      `is_active` tinyint(1) DEFAULT 1,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($sql4);
    echo "✅ homepage_stats tablosu oluşturuldu<br>";
    
    // Örnek istatistikler ekle
    $check = $pdo->query("SELECT COUNT(*) FROM homepage_stats")->fetchColumn();
    if ($check == 0) {
        $pdo->exec("INSERT INTO `homepage_stats` (`stat_icon`, `stat_number`, `stat_label`, `stat_suffix`, `display_order`) VALUES
        ('fa-bed', '150', 'Lüks Oda', '+', 1),
        ('fa-users', '50000', 'Mutlu Misafir', '+', 2),
        ('fa-award', '15', 'Ödül', '+', 3),
        ('fa-star', '14', 'Yıllık Deneyim', '', 4)");
        echo "✅ Örnek istatistikler eklendi<br>";
    }
    
    // 5. homepage_seo tablosu
    $sql5 = "CREATE TABLE IF NOT EXISTS `homepage_seo` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `meta_title` varchar(255),
      `meta_description` text,
      `meta_keywords` text,
      `og_title` varchar(255),
      `og_description` text,
      `og_image` varchar(500),
      `schema_markup` text,
      `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($sql5);
    echo "✅ homepage_seo tablosu oluşturuldu<br>";
    
    // Varsayılan SEO ayarları ekle
    $check = $pdo->query("SELECT COUNT(*) FROM homepage_seo")->fetchColumn();
    if ($check == 0) {
        $pdo->exec("INSERT INTO `homepage_seo` (`meta_title`, `meta_description`, `meta_keywords`) VALUES
        ('Hotel Marina City - İstanbul\'da Lüks Konaklama', 'İstanbul\'un kalbinde deniz manzaralı lüks otel. Spa, restoran, toplantı salonları ve daha fazlası.', 'otel, istanbul otel, lüks otel, deniz manzaralı otel, spa otel, istanbul konaklama')");
        echo "✅ Varsayılan SEO ayarları eklendi<br>";
    }
    
    // 6. homepage_cta tablosu
    $sql6 = "CREATE TABLE IF NOT EXISTS `homepage_cta` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `cta_title` varchar(255) NOT NULL,
      `cta_subtitle` text,
      `cta_button_text` varchar(100),
      `cta_button_url` varchar(255),
      `cta_background_image` varchar(500),
      `cta_background_color` varchar(7),
      `display_order` int(11) DEFAULT 0,
      `is_active` tinyint(1) DEFAULT 1,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($sql6);
    echo "✅ homepage_cta tablosu oluşturuldu<br>";
    
    // Örnek CTA ekle
    $check = $pdo->query("SELECT COUNT(*) FROM homepage_cta")->fetchColumn();
    if ($check == 0) {
        $pdo->exec("INSERT INTO `homepage_cta` (`cta_title`, `cta_subtitle`, `cta_button_text`, `cta_button_url`, `cta_background_color`, `display_order`) VALUES
        ('Özel Fırsatları Kaçırmayın!', 'Erken rezervasyon yapanlara %30 indirim', 'Hemen Rezervasyon Yap', '/rezervasyon', '#1e40af', 1),
        ('Kurumsal Etkinlikler İçin', 'Toplantı ve organizasyonlarınız için ideal mekan', 'Teklif Alın', '/iletisim', '#059669', 2)");
        echo "✅ Örnek CTA\'lar eklendi<br>";
    }
    
    // 7. google_reviews_settings tablosu
    $sql7 = "CREATE TABLE IF NOT EXISTS `google_reviews_settings` (
      `id` int(11) NOT NULL DEFAULT 1,
      `google_place_id` varchar(255) DEFAULT NULL,
      `google_api_key` varchar(255) DEFAULT NULL,
      `reviews_display` tinyint(1) DEFAULT 0,
      `reviews_count` int(11) DEFAULT 5,
      `reviews_title` varchar(255) DEFAULT 'Müşteri Yorumları',
      `reviews_subtitle` varchar(255) DEFAULT 'Misafirlerimizin deneyimleri',
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    $pdo->exec($sql7);
    echo "✅ google_reviews_settings tablosu oluşturuldu<br>";
    
    // Varsayılan tek satırı garanti altına al
    $pdo->exec("INSERT IGNORE INTO `google_reviews_settings` (id, reviews_display, reviews_count, reviews_title, reviews_subtitle) VALUES (1, 0, 5, 'Müşteri Yorumları', 'Misafirlerimizin deneyimleri')");

    // 8. homepage_faq tablosu
    $sql8 = "CREATE TABLE IF NOT EXISTS `homepage_faq` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `question` varchar(255) NOT NULL,
      `answer` text NOT NULL,
      `display_order` int(11) DEFAULT 0,
      `is_active` tinyint(1) DEFAULT 1,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    $pdo->exec($sql8);
    echo "✅ homepage_faq tablosu oluşturuldu<br>";
    
    // Örnek SSS ekle
    $checkFaq = $pdo->query("SELECT COUNT(*) FROM homepage_faq")->fetchColumn();
    if ($checkFaq == 0) {
        $pdo->exec("INSERT INTO `homepage_faq` (`question`, `answer`, `display_order`) VALUES
        ('Check-in ve check-out saatleri nedir?', 'Check-in 14:00, check-out 12:00. Uygunluk durumuna göre esneklik sağlanabilir.', 1),
        ('Ücretsiz iptal var mı?', 'Seçtiğiniz oda ve fiyat politikasına bağlıdır. Detayları rezervasyon sayfasında görebilirsiniz.', 2),
        ('Otopark hizmetiniz var mı?', 'Evet, ücretsiz otopark mevcuttur.', 3)");
        echo "✅ Örnek SSS eklendi<br>";
    }
    
    echo "<br><h3 style='color: green;'>✅ TÜM TABLOLAR BAŞARIYLA OLUŞTURULDU!</h3>";
    echo "<p>Şimdi <a href='homepage-management.php'>Ana Sayfa Yönetimi</a>'ne gidebilirsiniz.</p>";
    echo "<p>Veya <a href='../index.php' target='_blank'>Ana Sayfayı Görüntüle</a></p>";
    
} catch (PDOException $e) {
    echo "<h3 style='color: red;'>❌ HATA:</h3>";
    echo "<pre>" . $e->getMessage() . "</pre>";
}
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 50px auto;
    padding: 20px;
    background: #f5f5f5;
}
h2 {
    color: #333;
    border-bottom: 2px solid #4CAF50;
    padding-bottom: 10px;
}
h3 {
    margin-top: 20px;
}
a {
    display: inline-block;
    margin: 5px;
    padding: 10px 20px;
    background: #4CAF50;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}
a:hover {
    background: #45a049;
}
</style>