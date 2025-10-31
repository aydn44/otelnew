<?php
/**
 * Ana Sayfa Görüntüleme Testi
 * Hangi dosyanın yüklendiğini ve dil sisteminin çalışıp çalışmadığını kontrol et
 */
require_once 'config.php';
require_once 'helpers/LanguageHelper.php';

$pdo = $GLOBALS['pdo'];
$langHelper = new LanguageHelper($pdo);
$currentLang = $langHelper->getCurrentLanguage();

echo "<h1>Ana Sayfa Test Sonuçları</h1>";
echo "<hr>";

// 1. Dil Sistemi Kontrolü
echo "<h2>1. Dil Sistemi Durumu</h2>";
echo "<p>Mevcut Dil: <strong style='color: green; font-size: 20px;'>" . strtoupper($currentLang) . "</strong></p>";

$activeLanguages = $langHelper->getActiveLanguages();
echo "<p>Aktif Diller (" . count($activeLanguages) . "):</p>";
echo "<ul>";
foreach ($activeLanguages as $lang) {
    $isCurrent = $lang['code'] === $currentLang ? '← MEVCUT' : '';
    echo "<li>{$lang['flag_icon']} {$lang['native_name']} ({$lang['code']}) $isCurrent</li>";
}
echo "</ul>";

echo "<hr>";

// 2. Slider Kontrolü
echo "<h2>2. Slider Verileri</h2>";
$sliders = $pdo->query("SELECT * FROM homepage_sliders WHERE is_active = 1")->fetchAll();
echo "<p>Toplam Aktif Slider: <strong>" . count($sliders) . "</strong></p>";

if (count($sliders) > 0) {
    foreach ($sliders as $slider) {
        echo "<div style='border: 1px solid #ddd; padding: 15px; margin: 10px 0; background: #f9f9f9;'>";
        echo "<p><strong>Slider #{$slider['id']}</strong></p>";
        
        // Çevirileri kontrol et
        $trans = $langHelper->getSliderTranslation($slider['id'], $currentLang);
        
        if ($trans) {
            echo "<p style='color: green;'>✅ Çeviri MEVCUT ($currentLang)</p>";
            echo "<p>Başlık: <em>{$trans['title']}</em></p>";
            echo "<p>Alt Başlık: <em>{$trans['subtitle']}</em></p>";
            echo "<p>Buton: <em>{$trans['button_text']}</em></p>";
        } else {
            echo "<p style='color: orange;'>⚠️ Çeviri EKSİK ($currentLang)</p>";
            echo "<p><small>Bu slider için $currentLang dilinde içerik girilmemiş.</small></p>";
        }
        
        echo "</div>";
    }
} else {
    echo "<p style='color: orange;'>⚠️ Henüz slider eklenmemiş.</p>";
    echo "<p><a href='admin/homepage-management.php'>Admin panelden slider ekleyin →</a></p>";
}

echo "<hr>";

// 3. index.php Kontrolü
echo "<h2>3. Routing Kontrolü</h2>";
$indexContent = file_get_contents('index.php');

if (strpos($indexContent, "anasayfa.php") !== false) {
    echo "<p style='color: green;'>✅ index.php <strong>anasayfa.php</strong> kullanıyor (DOĞRU)</p>";
} elseif (strpos($indexContent, "anasayfa_modern.php") !== false) {
    echo "<p style='color: red;'>❌ index.php hala <strong>anasayfa_modern.php</strong> kullanıyor (YANLIŞ)</p>";
    echo "<p><strong>ÇÖZÜM:</strong> index.php dosyasını tekrar yükleyin!</p>";
} else {
    echo "<p style='color: orange;'>⚠️ index.php routing tespit edilemedi</p>";
}

echo "<hr>";

// 4. Layout Kontrolü
echo "<h2>4. Layout Dosyası Kontrolü</h2>";
if (file_exists('includes/layout.php')) {
    $layoutContent = file_get_contents('includes/layout.php');
    
    if (strpos($layoutContent, 'LanguageHelper') !== false) {
        echo "<p style='color: green;'>✅ layout.php dil desteği içeriyor (DOĞRU)</p>";
    } else {
        echo "<p style='color: red;'>❌ layout.php dil desteği içermiyor (YANLIŞ)</p>";
        echo "<p><strong>ÇÖZÜM:</strong> includes/layout.php dosyasını tekrar yükleyin!</p>";
    }
    
    if (strpos($layoutContent, 'language_selector.php') !== false) {
        echo "<p style='color: green;'>✅ layout.php dil seçiciyi include ediyor (DOĞRU)</p>";
    } else {
        echo "<p style='color: red;'>❌ layout.php dil seçiciyi include etmiyor (YANLIŞ)</p>";
    }
    
    if (strpos($layoutContent, 'mobileMenuBtn') !== false) {
        echo "<p style='color: green;'>✅ layout.php mobil menü içeriyor (DOĞRU)</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ layout.php mobil menü içermiyor</p>";
    }
} else {
    echo "<p style='color: red;'>❌ includes/layout.php dosyası bulunamadı!</p>";
}

echo "<hr>";

// 5. Final Durum
echo "<h2>5. Genel Durum</h2>";

$allOk = true;
$errors = [];
$warnings = [];

// Kontroller
if (count($sliders) === 0) {
    $warnings[] = "Henüz slider eklenmemiş - Admin panelden içerik ekleyin";
}

if (strpos($indexContent, "anasayfa_modern.php") !== false) {
    $errors[] = "index.php yanlış dosyayı kullanıyor - Tekrar yükleyin!";
    $allOk = false;
}

if (!strpos($layoutContent, 'LanguageHelper')) {
    $errors[] = "layout.php güncel değil - Tekrar yükleyin!";
    $allOk = false;
}

if ($allOk) {
    echo "<div style='background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 20px; border-radius: 5px;'>";
    echo "<h3>✅ SİSTEM ÇALIŞIYOR!</h3>";
    echo "<p>Tüm kontroller başarılı. Ana sayfanızı kontrol edin:</p>";
    echo "<p><a href='index.php' style='display: inline-block; padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; margin-top: 10px;'>🏠 Ana Sayfayı Aç</a></p>";
    echo "<p style='margin-top: 20px;'><small>Not: Dil seçiciyi sağ üstte göreceksiniz. Eğer görmüyorsanız CTRL+F5 ile cache'i temizleyin.</small></p>";
    echo "</div>";
    
    if (count($warnings) > 0) {
        echo "<div style='background: #fff3cd; border: 1px solid #ffc107; color: #856404; padding: 15px; border-radius: 5px; margin-top: 15px;'>";
        echo "<h4>⚠️ Uyarılar:</h4>";
        echo "<ul>";
        foreach ($warnings as $warning) {
            echo "<li>$warning</li>";
        }
        echo "</ul>";
        echo "</div>";
    }
} else {
    echo "<div style='background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 20px; border-radius: 5px;'>";
    echo "<h3>❌ SORUNLAR TESPİT EDİLDİ</h3>";
    echo "<ul>";
    foreach ($errors as $error) {
        echo "<li style='color: red; font-weight: bold;'>$error</li>";
    }
    echo "</ul>";
    echo "<p style='margin-top: 15px;'><strong>Yapmanız gerekenler:</strong></p>";
    echo "<ol>";
    echo "<li>FTP ile aşağıdaki dosyaları TEKRAR yükleyin (üzerine yazın):</li>";
    echo "<ul>";
    echo "<li>index.php</li>";
    echo "<li>includes/layout.php</li>";
    echo "<li>pages/anasayfa.php</li>";
    echo "</ul>";
    echo "<li>Bu sayfayı yenileyin</li>";
    echo "<li>Tüm kontroller yeşil olunca ana sayfayı test edin</li>";
    echo "</ol>";
    echo "</div>";
}

echo "<hr>";
echo "<p><small>Test tarihi: " . date('Y-m-d H:i:s') . " | Dil: $currentLang</small></p>";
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
        background: #e9ecef;
        padding: 10px;
        border-left: 4px solid #007bff;
    }
    hr {
        margin: 30px 0;
        border: none;
        border-top: 2px solid #ddd;
    }
    a {
        color: #007bff;
        text-decoration: none;
    }
    a:hover {
        text-decoration: underline;
    }
</style>


