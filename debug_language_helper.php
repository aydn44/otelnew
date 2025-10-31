<?php
/**
 * LanguageHelper Debug - Neden Sadece 1 Dil Görünüyor?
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
    <title>🔍 LanguageHelper Debug</title>
    <style>
        body { font-family: monospace; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
        h1 { color: #dc2626; }
        h2 { color: #2563eb; margin-top: 30px; }
        .success { color: #059669; font-weight: bold; }
        .error { color: #dc2626; font-weight: bold; }
        .warning { color: #d97706; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th { background: #2563eb; color: white; padding: 12px; text-align: left; }
        td { padding: 10px; border-bottom: 1px solid #ddd; }
        pre { background: #1f2937; color: #f9fafb; padding: 15px; border-radius: 5px; overflow-x: auto; }
        .box { background: #fee; border: 2px solid #dc2626; padding: 20px; margin: 20px 0; border-radius: 5px; }
    </style>
</head>
<body>
<div class="container">
    <h1>🔍 LanguageHelper Debug</h1>
    <p><em><?php echo date('d.m.Y H:i:s'); ?></em></p>
    
    <?php
    // 1. Direkt SQL ile kontrol
    echo '<h2>1️⃣ Veritabanı - Direkt SQL Sorgusu</h2>';
    try {
        $stmt = $pdo->query("
            SELECT 
                code, 
                name, 
                native_name,
                flag,
                is_active,
                is_default,
                display_order
            FROM languages 
            WHERE is_active = 1
            ORDER BY display_order ASC, code ASC
        ");
        $directLanguages = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo '<p>Direkt SQL ile aktif diller: <strong>' . count($directLanguages) . '</strong></p>';
        echo '<table>';
        echo '<tr><th>Kod</th><th>İsim</th><th>Bayrak</th><th>is_active</th><th>Sıra</th></tr>';
        foreach ($directLanguages as $lang) {
            echo '<tr>';
            echo '<td><code>' . $lang['code'] . '</code></td>';
            echo '<td>' . htmlspecialchars($lang['name']) . '</td>';
            echo '<td>' . ($lang['flag'] ?: '❌') . '</td>';
            echo '<td>' . $lang['is_active'] . '</td>';
            echo '<td>' . ($lang['display_order'] ?? 'NULL') . '</td>';
            echo '</tr>';
        }
        echo '</table>';
        
        if (count($directLanguages) >= 7) {
            echo '<p class="success">✅ SQL doğru çalışıyor! 7 dil var.</p>';
        } else {
            echo '<p class="error">❌ SQL sadece ' . count($directLanguages) . ' dil döndü!</p>';
        }
        
    } catch (Exception $e) {
        echo '<p class="error">SQL Hatası: ' . htmlspecialchars($e->getMessage()) . '</p>';
    }
    
    // 2. LanguageHelper ile kontrol
    echo '<h2>2️⃣ LanguageHelper::getActiveLanguages()</h2>';
    try {
        $langHelper = new LanguageHelper($pdo);
        $activeLanguages = $langHelper->getActiveLanguages();
        
        echo '<p>LanguageHelper döndürdü: <strong>' . count($activeLanguages) . '</strong></p>';
        
        if (count($activeLanguages) >= 7) {
            echo '<p class="success">✅ LanguageHelper doğru çalışıyor!</p>';
        } else {
            echo '<p class="error">❌ LanguageHelper sadece ' . count($activeLanguages) . ' dil döndürdü!</p>';
        }
        
        echo '<h3>Dönen Array:</h3>';
        echo '<pre>' . print_r($activeLanguages, true) . '</pre>';
        
    } catch (Exception $e) {
        echo '<p class="error">LanguageHelper Hatası: ' . htmlspecialchars($e->getMessage()) . '</p>';
    }
    
    // 3. KARŞILAŞTIRMA
    echo '<h2>3️⃣ Karşılaştırma</h2>';
    if (count($directLanguages) !== count($activeLanguages)) {
        echo '<div class="box">';
        echo '<h3 class="error">⚠️ SORUN TESPİT EDİLDİ!</h3>';
        echo '<p>Direkt SQL: <strong>' . count($directLanguages) . '</strong> dil döndürdü.</p>';
        echo '<p>LanguageHelper: <strong>' . count($activeLanguages) . '</strong> dil döndürdü.</p>';
        echo '<p><strong>SEBEP:</strong> LanguageHelper içinde bir sorun var!</p>';
        echo '</div>';
        
        // LanguageHelper SQL'ini göster
        echo '<h3>LanguageHelper\'ın kullandığı SQL:</h3>';
        echo '<pre>';
        echo 'SELECT 
    code, 
    name, 
    native_name,
    COALESCE(flag, flag_icon) as flag,
    is_active,
    is_default,
    COALESCE(display_order, sort_order, 0) as display_order
FROM languages 
WHERE is_active = 1 
ORDER BY 
    CASE WHEN display_order IS NULL THEN 999 ELSE display_order END ASC, 
    name ASC';
        echo '</pre>';
        
        // Bu SQL'i test et
        try {
            $stmt = $pdo->query("
                SELECT 
                    code, 
                    name, 
                    native_name,
                    COALESCE(flag, flag_icon) as flag,
                    is_active,
                    is_default,
                    COALESCE(display_order, sort_order, 0) as display_order
                FROM languages 
                WHERE is_active = 1 
                ORDER BY 
                    CASE WHEN display_order IS NULL THEN 999 ELSE display_order END ASC, 
                    name ASC
            ");
            $testLanguages = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo '<h3>Bu SQL Test Sonucu:</h3>';
            echo '<p>Dönen dil sayısı: <strong>' . count($testLanguages) . '</strong></p>';
            echo '<pre>' . print_r($testLanguages, true) . '</pre>';
            
        } catch (Exception $e) {
            echo '<p class="error">SQL Test Hatası: ' . htmlspecialchars($e->getMessage()) . '</p>';
        }
        
    } else {
        echo '<p class="success">✅ Her iki yöntem de aynı sonucu verdi!</p>';
    }
    
    // 4. flag_icon kolonu var mı kontrol
    echo '<h2>4️⃣ Tablo Yapısı Kontrolü</h2>';
    try {
        $columns = $pdo->query("SHOW COLUMNS FROM languages")->fetchAll(PDO::FETCH_ASSOC);
        
        echo '<table>';
        echo '<tr><th>Kolon Adı</th><th>Tip</th><th>Null</th><th>Varsayılan</th></tr>';
        foreach ($columns as $col) {
            echo '<tr>';
            echo '<td><strong>' . $col['Field'] . '</strong></td>';
            echo '<td>' . $col['Type'] . '</td>';
            echo '<td>' . $col['Null'] . '</td>';
            echo '<td>' . ($col['Default'] ?? 'NULL') . '</td>';
            echo '</tr>';
        }
        echo '</table>';
        
        $hasFlag = false;
        $hasFlagIcon = false;
        foreach ($columns as $col) {
            if ($col['Field'] === 'flag') $hasFlag = true;
            if ($col['Field'] === 'flag_icon') $hasFlagIcon = true;
        }
        
        echo '<p>';
        echo $hasFlag ? '<span class="success">✅ flag kolonu VAR</span>' : '<span class="error">❌ flag kolonu YOK</span>';
        echo ' | ';
        echo $hasFlagIcon ? '<span class="warning">⚠️ flag_icon kolonu VAR (eski, kullanılmamalı)</span>' : '<span class="success">✅ flag_icon kolonu YOK (doğru)</span>';
        echo '</p>';
        
    } catch (Exception $e) {
        echo '<p class="error">Tablo yapısı kontrolü hatası: ' . htmlspecialchars($e->getMessage()) . '</p>';
    }
    
    // 5. PDO Fetch Mode
    echo '<h2>5️⃣ PDO Fetch Mode</h2>';
    try {
        $fetchMode = $pdo->getAttribute(PDO::ATTR_DEFAULT_FETCH_MODE);
        echo '<p>Varsayılan Fetch Mode: <strong>';
        switch($fetchMode) {
            case PDO::FETCH_ASSOC:
                echo 'PDO::FETCH_ASSOC (Doğru) ✅';
                break;
            case PDO::FETCH_BOTH:
                echo 'PDO::FETCH_BOTH (Varsayılan)';
                break;
            default:
                echo $fetchMode;
        }
        echo '</strong></p>';
    } catch (Exception $e) {
        echo '<p>Fetch mode kontrol edilemedi.</p>';
    }
    ?>
    
    <div style="margin-top: 40px; text-align: center; padding: 30px; background: #f0f9ff; border-radius: 10px;">
        <h3>🔧 Sonuç</h3>
        <?php if (count($activeLanguages) >= 7): ?>
            <p class="success" style="font-size: 1.5em;">✅ LanguageHelper ÇALIŞIYOR!</p>
            <p>Sorun başka bir yerde olmalı. Admin panel formunu kontrol edelim.</p>
            <a href="admin/page_form.php" style="display: inline-block; background: #2563eb; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin-top: 10px;">
                📝 Sayfa Formunu Aç
            </a>
        <?php else: ?>
            <p class="error" style="font-size: 1.5em;">❌ LanguageHelper HATA VERİYOR!</p>
            <p>LanguageHelper.php dosyasını düzeltmemiz gerekiyor.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>

