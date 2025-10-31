<?php
/**
 * Çok Dilli Sistem Test ve Kontrol Sayfası
 */
require_once 'config.php';

$pdo = $GLOBALS['pdo'];

echo "<h1>Çok Dilli Sistem Durum Kontrolü</h1>";
echo "<hr>";

// 1. Gerekli Tabloları Kontrol Et
echo "<h2>1. Veritabanı Tabloları Kontrolü</h2>";

$requiredTables = [
    'languages',
    'homepage_sliders_translations',
    'homepage_sections_translations',
    'homepage_features_translations',
    'homepage_stats_translations',
    'homepage_cta_translations'
];

$missingTables = [];
$existingTables = [];

foreach ($requiredTables as $table) {
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            $existingTables[] = $table;
            echo "<p style='color: green;'>✅ $table - MEVCUT</p>";
        } else {
            $missingTables[] = $table;
            echo "<p style='color: red;'>❌ $table - EKSİK!</p>";
        }
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ $table - HATA: " . $e->getMessage() . "</p>";
        $missingTables[] = $table;
    }
}

echo "<hr>";

// 2. Dosya Kontrolü
echo "<h2>2. Dosya Kontrolü</h2>";

$requiredFiles = [
    'helpers/LanguageHelper.php',
    'includes/language_selector.php',
    'sql/homepage_multilang_setup.sql'
];

foreach ($requiredFiles as $file) {
    if (file_exists($file)) {
        echo "<p style='color: green;'>✅ $file - MEVCUT</p>";
    } else {
        echo "<p style='color: red;'>❌ $file - EKSİK!</p>";
    }
}

echo "<hr>";

// 3. Sonuç ve Çözüm
if (count($missingTables) > 0) {
    echo "<h2 style='color: red;'>❌ SORUN TESPİT EDİLDİ!</h2>";
    echo "<p><strong>Eksik tablolar:</strong></p>";
    echo "<ul>";
    foreach ($missingTables as $table) {
        echo "<li>$table</li>";
    }
    echo "</ul>";
    
    echo "<hr>";
    echo "<h2>🔧 HIZLI ÇÖZÜM:</h2>";
    echo "<p><strong>Aşağıdaki SQL komutlarını phpMyAdmin'de çalıştırın:</strong></p>";
    echo "<ol>";
    echo "<li>cPanel → phpMyAdmin</li>";
    echo "<li>Sol taraftan 'u226523160_marina' veritabanını seçin</li>";
    echo "<li>Üstte 'SQL' sekmesine tıklayın</li>";
    echo "<li>Aşağıdaki SQL kodunu kopyalayıp yapıştırın:</li>";
    echo "</ol>";
    
    echo "<textarea style='width: 100%; height: 400px; font-family: monospace; padding: 10px;'>";
    echo file_get_contents('sql/homepage_multilang_setup.sql');
    echo "</textarea>";
    
    echo "<p><button onclick='copySQL()' style='padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer;'>📋 SQL Kodunu Kopyala</button></p>";
    
    echo "<script>
    function copySQL() {
        const textarea = document.querySelector('textarea');
        textarea.select();
        document.execCommand('copy');
        alert('SQL kodu kopyalandı! phpMyAdmin SQL sekmesine yapıştırabilirsiniz.');
    }
    </script>";
    
} else {
    echo "<h2 style='color: green;'>✅ TÜM TABLOLAR MEVCUT!</h2>";
    
    // Dil sayısını kontrol et
    $stmt = $pdo->query("SELECT COUNT(*) FROM languages WHERE is_active = 1");
    $langCount = $stmt->fetchColumn();
    
    echo "<p>Aktif dil sayısı: <strong>$langCount</strong></p>";
    
    if ($langCount > 0) {
        echo "<p style='color: green;'>✅ Dil sistemi çalışıyor!</p>";
        echo "<p><a href='index.php' style='padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 5px;'>🏠 Ana Sayfayı Test Et</a></p>";
    } else {
        echo "<p style='color: orange;'>⚠️ Dil tablosunda kayıt yok. SQL scripti tekrar çalıştırılmalı.</p>";
    }
}

echo "<hr>";
echo "<p><small>Test tarihi: " . date('Y-m-d H:i:s') . "</small></p>";
?>

<style>
    body {
        font-family: Arial, sans-serif;
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
        background: #f5f5f5;
    }
    h1 {
        color: #333;
        border-bottom: 3px solid #007bff;
        padding-bottom: 10px;
    }
    h2 {
        color: #555;
        margin-top: 20px;
    }
    hr {
        margin: 30px 0;
        border: none;
        border-top: 2px solid #ddd;
    }
</style>


