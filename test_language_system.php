<?php
/**
 * DİL SİSTEMİ KAPSAMLI TEST
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers/LanguageHelper.php';

$pdo = $GLOBALS['pdo'];

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>🔍 Dil Sistemi Tam Test</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; padding: 30px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #2563eb; border-bottom: 3px solid #2563eb; padding-bottom: 10px; }
        h2 { color: #1e40af; margin-top: 30px; background: #eff6ff; padding: 10px; border-radius: 5px; }
        .test-section { margin: 20px 0; padding: 20px; background: #f9fafb; border-left: 4px solid #3b82f6; }
        .success { color: #059669; font-weight: bold; }
        .error { color: #dc2626; font-weight: bold; }
        .warning { color: #d97706; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th { background: #1e40af; color: white; padding: 12px; text-align: left; }
        td { padding: 10px; border-bottom: 1px solid #e5e7eb; }
        tr:hover { background: #f3f4f6; }
        pre { background: #1f2937; color: #f9fafb; padding: 15px; border-radius: 5px; overflow-x: auto; }
        .flag { font-size: 24px; }
        .count { background: #3b82f6; color: white; padding: 5px 10px; border-radius: 15px; font-weight: bold; }
        .btn { display: inline-block; padding: 10px 20px; background: #2563eb; color: white; text-decoration: none; border-radius: 5px; margin: 5px; }
        .btn:hover { background: #1e40af; }
    </style>
</head>
<body>
<div class="container">
    <h1>🔍 Dil Sistemi Kapsamlı Test</h1>
    <p><em>Tarih: <?php echo date('d.m.Y H:i:s'); ?></em></p>

    <?php
    // 1. Veritabanı Dil Listesi
    echo '<div class="test-section">';
    echo '<h2>1️⃣ Veritabanı - Dil Tablosu (languages)</h2>';
    
    try {
        $stmt = $pdo->query("
            SELECT 
                code, 
                name, 
                native_name,
                flag,
                is_active,
                is_default,
                display_order,
                sort_order
            FROM languages 
            ORDER BY display_order ASC, code ASC
        ");
        $dbLanguages = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo '<p>Toplam Dil: <span class="count">' . count($dbLanguages) . '</span></p>';
        echo '<table>';
        echo '<tr><th>Kod</th><th>Bayrak</th><th>İsim</th><th>Yerel İsim</th><th>Aktif</th><th>Varsayılan</th><th>Sıra</th></tr>';
        
        foreach ($dbLanguages as $lang) {
            $active = $lang['is_active'] ? '<span class="success">✅ Aktif</span>' : '<span class="error">❌ Pasif</span>';
            $default = $lang['is_default'] ? '<span class="success">⭐ Varsayılan</span>' : '';
            $flag = !empty($lang['flag']) ? '<span class="flag">' . htmlspecialchars($lang['flag']) . '</span>' : '<span class="error">❌ YOK</span>';
            
            echo '<tr>';
            echo '<td><strong>' . htmlspecialchars($lang['code']) . '</strong></td>';
            echo '<td>' . $flag . '</td>';
            echo '<td>' . htmlspecialchars($lang['name']) . '</td>';
            echo '<td>' . htmlspecialchars($lang['native_name']) . '</td>';
            echo '<td>' . $active . '</td>';
            echo '<td>' . $default . '</td>';
            echo '<td>' . htmlspecialchars($lang['display_order'] ?? $lang['sort_order'] ?? 0) . '</td>';
            echo '</tr>';
        }
        
        echo '</table>';
        
    } catch (Exception $e) {
        echo '<p class="error">❌ HATA: ' . htmlspecialchars($e->getMessage()) . '</p>';
    }
    echo '</div>';

    // 2. LanguageHelper Test
    echo '<div class="test-section">';
    echo '<h2>2️⃣ LanguageHelper - Aktif Diller</h2>';
    
    try {
        $langHelper = new LanguageHelper($pdo);
        $activeLanguages = $langHelper->getActiveLanguages();
        $currentLang = $langHelper->getCurrentLanguage();
        
        echo '<p>Mevcut Seçili Dil: <span class="count">' . htmlspecialchars($currentLang) . '</span></p>';
        echo '<p>Aktif Dil Sayısı: <span class="count">' . count($activeLanguages) . '</span></p>';
        
        if (count($activeLanguages) > 0) {
            echo '<table>';
            echo '<tr><th>Kod</th><th>Bayrak</th><th>İsim</th><th>Yerel İsim</th><th>Sıra</th></tr>';
            
            foreach ($activeLanguages as $lang) {
                $flag = isset($lang['flag']) ? '<span class="flag">' . htmlspecialchars($lang['flag']) . '</span>' : '<span class="error">❌ flag yok</span>';
                $flagIcon = isset($lang['flag_icon']) ? '<span class="flag">' . htmlspecialchars($lang['flag_icon']) . '</span>' : '<span class="warning">⚠️ flag_icon yok</span>';
                
                echo '<tr>';
                echo '<td><strong>' . htmlspecialchars($lang['code']) . '</strong></td>';
                echo '<td>' . $flag . ' / ' . $flagIcon . '</td>';
                echo '<td>' . htmlspecialchars($lang['name'] ?? 'N/A') . '</td>';
                echo '<td>' . htmlspecialchars($lang['native_name'] ?? 'N/A') . '</td>';
                echo '<td>' . htmlspecialchars($lang['display_order'] ?? $lang['sort_order'] ?? 0) . '</td>';
                echo '</tr>';
            }
            
            echo '</table>';
            
            if (count($activeLanguages) <= 1) {
                echo '<p class="warning">⚠️ UYARI: Sadece 1 dil aktif! Dil seçici görünmeyecek.</p>';
            } else {
                echo '<p class="success">✅ Birden fazla dil aktif. Dil seçici görünmeli!</p>';
            }
        } else {
            echo '<p class="error">❌ HATA: Hiç aktif dil yok!</p>';
        }
        
        // Debug: Raw array
        echo '<h3>Debug - $activeLanguages Array:</h3>';
        echo '<pre>' . print_r($activeLanguages, true) . '</pre>';
        
    } catch (Exception $e) {
        echo '<p class="error">❌ HATA: ' . htmlspecialchars($e->getMessage()) . '</p>';
    }
    echo '</div>';

    // 3. Session ve Cookie Kontrolü
    echo '<div class="test-section">';
    echo '<h2>3️⃣ Session ve Cookie Durumu</h2>';
    
    echo '<table>';
    echo '<tr><th>Kaynak</th><th>Değer</th></tr>';
    echo '<tr><td>$_SESSION[\'language\']</td><td>' . (isset($_SESSION['language']) ? '<strong>' . htmlspecialchars($_SESSION['language']) . '</strong>' : '<span class="warning">Yok</span>') . '</td></tr>';
    echo '<tr><td>$_COOKIE[\'language\']</td><td>' . (isset($_COOKIE['language']) ? '<strong>' . htmlspecialchars($_COOKIE['language']) . '</strong>' : '<span class="warning">Yok</span>') . '</td></tr>';
    echo '<tr><td>$_GET[\'lang\']</td><td>' . (isset($_GET['lang']) ? '<strong>' . htmlspecialchars($_GET['lang']) . '</strong>' : '<span class="warning">Yok</span>') . '</td></tr>';
    echo '<tr><td>Browser Accept-Language</td><td>' . htmlspecialchars($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? 'Yok') . '</td></tr>';
    echo '</table>';
    echo '</div>';

    // 4. Öneriler
    echo '<div class="test-section">';
    echo '<h2>4️⃣ Öneriler ve Çözümler</h2>';
    
    $problems = [];
    $solutions = [];
    
    // Problem tespiti
    if (count($activeLanguages) <= 1) {
        $problems[] = 'Sadece ' . count($activeLanguages) . ' dil aktif. Dil seçici görünmeyecek.';
        $solutions[] = '<a class="btn" href="admin/language-manager.php">Dil Yönetimi</a> sayfasından diğer dilleri aktif yapın.';
    }
    
    $flagMissing = false;
    foreach ($dbLanguages as $lang) {
        if ($lang['is_active'] && empty($lang['flag'])) {
            $flagMissing = true;
            $problems[] = $lang['code'] . ' dilinin bayrağı eksik!';
        }
    }
    
    if ($flagMissing) {
        $solutions[] = 'SQL dosyasını çalıştırın: <code>sql/fix_flags_and_languages_final.sql</code>';
    }
    
    if ($currentLang !== 'tr') {
        $problems[] = 'Mevcut dil Türkçe değil: ' . $currentLang;
        $solutions[] = '<a class="btn" href="set_turkish.php">Türkçe\'ye Geç</a>';
    }
    
    if (empty($problems)) {
        echo '<p class="success">✅ Herhangi bir sorun tespit edilmedi!</p>';
    } else {
        echo '<h3 class="error">⚠️ Tespit Edilen Sorunlar:</h3>';
        echo '<ul>';
        foreach ($problems as $problem) {
            echo '<li>' . $problem . '</li>';
        }
        echo '</ul>';
        
        echo '<h3 class="success">✅ Önerilen Çözümler:</h3>';
        echo '<div>';
        foreach ($solutions as $solution) {
            echo '<p>' . $solution . '</p>';
        }
        echo '</div>';
    }
    
    echo '</div>';
    ?>

    <div style="margin-top: 30px; text-align: center; padding: 20px; background: #eff6ff; border-radius: 5px;">
        <h3>🚀 Hızlı Bağlantılar</h3>
        <a class="btn" href="set_turkish.php">🇹🇷 Türkçe'ye Geç</a>
        <a class="btn" href="admin/language-manager.php">⚙️ Dil Yönetimi</a>
        <a class="btn" href="admin/debug_page_form.php">🔧 Admin Debug</a>
        <a class="btn" href="index.php">🏠 Ana Sayfa</a>
    </div>
</div>
</body>
</html>

