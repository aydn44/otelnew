<?php
/**
 * ÇEVİRİ TABLOLARININ SÜTUNLARINI KONTROL ET
 */
require_once __DIR__ . '/config.php';

$pdo = $GLOBALS['pdo'];

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>🔍 Tablo Yapısı Kontrolü</title>
    <style>
        body { font-family: monospace; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
        h1 { color: #dc2626; }
        h2 { color: #2563eb; margin-top: 30px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th { background: #2563eb; color: white; padding: 12px; text-align: left; }
        td { padding: 10px; border-bottom: 1px solid #ddd; }
        .error { color: #dc2626; font-weight: bold; }
        .success { color: #059669; font-weight: bold; }
        pre { background: #1f2937; color: #f9fafb; padding: 15px; border-radius: 5px; overflow-x: auto; }
    </style>
</head>
<body>
<div class="container">
    <h1>🔍 Çeviri Tablolarının Yapısı</h1>
    
    <?php
    $tables = [
        'homepage_sliders_translations',
        'homepage_sections_translations',
        'homepage_features_translations',
        'homepage_stats_translations',
        'homepage_cta_translations'
    ];
    
    foreach ($tables as $table) {
        echo "<h2>📋 $table</h2>";
        
        try {
            $columns = $pdo->query("SHOW COLUMNS FROM $table")->fetchAll(PDO::FETCH_ASSOC);
            
            if (empty($columns)) {
                echo "<p class='error'>❌ Tablo bulunamadı!</p>";
                continue;
            }
            
            echo "<table>";
            echo "<tr><th>Sütun Adı</th><th>Tip</th><th>Null</th><th>Varsayılan</th></tr>";
            foreach ($columns as $col) {
                echo "<tr>";
                echo "<td><strong>" . $col['Field'] . "</strong></td>";
                echo "<td>" . $col['Type'] . "</td>";
                echo "<td>" . $col['Null'] . "</td>";
                echo "<td>" . ($col['Default'] ?? 'NULL') . "</td>";
                echo "</tr>";
            }
            echo "</table>";
            
            // Örnek veri varsa göster
            $sample = $pdo->query("SELECT * FROM $table LIMIT 1")->fetch(PDO::FETCH_ASSOC);
            if ($sample) {
                echo "<h3>Örnek Satır:</h3>";
                echo "<pre>" . print_r($sample, true) . "</pre>";
            } else {
                echo "<p class='error'>⚠️ Tabloda veri yok</p>";
            }
            
        } catch (Exception $e) {
            echo "<p class='error'>❌ HATA: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    }
    ?>
    
    <h2>💡 ÖNERİLER</h2>
    <p>Yukarıdaki sütun isimlerine göre sorguları güncelleyeceğim.</p>
</div>
</body>
</html>


