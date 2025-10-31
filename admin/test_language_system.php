<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../helpers/LanguageHelper.php';

$pdo = $GLOBALS['pdo'];
$langHelper = new LanguageHelper($pdo);

echo "<h1>Dil Sistemi Test</h1>";
echo "<hr>";

// 1. Dil Tablosu Kontrolü
echo "<h2>1. Dil Tablosu Yapısı:</h2>";
try {
    $stmt = $pdo->query("DESCRIBE languages");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Alan</th><th>Tip</th><th>Null</th><th>Default</th></tr>";
    foreach ($columns as $col) {
        echo "<tr>";
        echo "<td>" . $col['Field'] . "</td>";
        echo "<td>" . $col['Type'] . "</td>";
        echo "<td>" . $col['Null'] . "</td>";
        echo "<td>" . ($col['Default'] ?? 'NULL') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // display_order var mı kontrol et
    $hasDisplayOrder = false;
    foreach ($columns as $col) {
        if ($col['Field'] === 'display_order') {
            $hasDisplayOrder = true;
            break;
        }
    }
    
    if (!$hasDisplayOrder) {
        echo "<p style='color: red; font-weight: bold;'>❌ HATA: display_order alanı YOK! SQL çalıştırın!</p>";
    } else {
        echo "<p style='color: green; font-weight: bold;'>✅ display_order alanı var</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>HATA: " . $e->getMessage() . "</p>";
}

// 2. Mevcut Diller
echo "<hr><h2>2. Veritabanındaki Diller:</h2>";
try {
    $stmt = $pdo->query("SELECT * FROM languages ORDER BY display_order ASC");
    $languages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($languages)) {
        echo "<p style='color: red;'>❌ Hiç dil yok!</p>";
    } else {
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>Kod</th><th>İsim</th><th>Bayrak</th><th>Aktif</th><th>Varsayılan</th><th>Sıra</th></tr>";
        foreach ($languages as $lang) {
            echo "<tr>";
            echo "<td>" . $lang['code'] . "</td>";
            echo "<td>" . $lang['name'] . "</td>";
            echo "<td>" . ($lang['flag'] ?? '❌') . "</td>";
            echo "<td>" . ($lang['is_active'] ? '✅' : '❌') . "</td>";
            echo "<td>" . ($lang['is_default'] ? '⭐' : '-') . "</td>";
            echo "<td>" . ($lang['display_order'] ?? 'NULL') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>HATA: " . $e->getMessage() . "</p>";
}

// 3. Aktif Diller (LanguageHelper)
echo "<hr><h2>3. Aktif Diller (LanguageHelper::getActiveLanguages()):</h2>";
try {
    $activeLanguages = $langHelper->getActiveLanguages();
    
    if (empty($activeLanguages)) {
        echo "<p style='color: red;'>❌ Hiç aktif dil yok!</p>";
    } else {
        echo "<p style='color: green;'>✅ Aktif Dil Sayısı: " . count($activeLanguages) . "</p>";
        echo "<ul>";
        foreach ($activeLanguages as $lang) {
            echo "<li>" . ($lang['flag'] ?? '🌐') . " " . $lang['name'] . " (" . $lang['code'] . ")</li>";
        }
        echo "</ul>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>HATA: " . $e->getMessage() . "</p>";
}

// 4. Mevcut Dil
echo "<hr><h2>4. Mevcut Seçili Dil:</h2>";
try {
    $currentLang = $langHelper->getCurrentLanguage();
    echo "<p style='font-size: 20px; font-weight: bold;'>📍 " . $currentLang . "</p>";
    
    // Cookie kontrol
    if (isset($_COOKIE['lang'])) {
        echo "<p>🍪 Cookie'deki dil: " . $_COOKIE['lang'] . "</p>";
    } else {
        echo "<p>🍪 Cookie yok (tarayıcı dilinden algılanıyor)</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>HATA: " . $e->getMessage() . "</p>";
}

// 5. Öneriler
echo "<hr><h2>5. Durum ve Öneriler:</h2>";

// display_order kontrolü
if (!$hasDisplayOrder) {
    echo "<div style='background: #fee; padding: 15px; border-left: 4px solid red;'>";
    echo "<strong>❌ SORUN:</strong> display_order alanı eksik!<br>";
    echo "<strong>ÇÖZÜM:</strong> sql/fix_languages_table_urgent.sql dosyasını çalıştırın!";
    echo "</div>";
} else {
    echo "<div style='background: #efe; padding: 15px; border-left: 4px solid green;'>";
    echo "<strong>✅ display_order alanı mevcut</strong>";
    echo "</div>";
}

// Dil sayısı kontrolü
if (count($languages) < 5) {
    echo "<div style='background: #ffe; padding: 15px; border-left: 4px solid orange; margin-top: 10px;'>";
    echo "<strong>⚠️ UYARI:</strong> Sadece " . count($languages) . " dil var. 7 dil olmalı!<br>";
    echo "<strong>ÇÖZÜM:</strong> sql/fix_languages_table_urgent.sql dosyasını çalıştırın!";
    echo "</div>";
}

echo "<hr>";
echo "<p><a href='language-manager.php' style='background: blue; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Dil Yönetimi Sayfasına Git</a></p>";
echo "<p><a href='../' style='background: green; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Ana Sayfayı Test Et</a></p>";
?>

