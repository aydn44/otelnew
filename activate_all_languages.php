<?php
/**
 * TÜM DİLLERİ OTOMATİK AKTİF ET
 * Bu script tüm dilleri aktif hale getirir ve eksik dilleri ekler
 */

require_once __DIR__ . '/config.php';

$pdo = $GLOBALS['pdo'];

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>🚀 Dilleri Aktif Et</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            margin: 0;
        }
        .container {
            max-width: 900px;
            margin: 50px auto;
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 {
            color: #2563eb;
            text-align: center;
            font-size: 2.5em;
            margin-bottom: 30px;
        }
        .step {
            background: #f0f9ff;
            border-left: 5px solid #2563eb;
            padding: 20px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .success {
            background: #d1fae5;
            border-left-color: #059669;
        }
        .error {
            background: #fee;
            border-left-color: #dc2626;
        }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 40px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            font-size: 1.2em;
            margin: 10px 5px;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.6);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th {
            background: #2563eb;
            color: white;
            padding: 12px;
            text-align: left;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
        }
        tr:hover {
            background: #f9fafb;
        }
        .center {
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>🚀 Dilleri Otomatik Aktif Et</h1>
    
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['activate'])) {
        echo '<div class="step">';
        echo '<h2>🔄 İşlemler Başlatıldı...</h2>';
        
        try {
            // 1. Mevcut dilleri kontrol et
            $existingLangs = $pdo->query("SELECT code FROM languages")->fetchAll(PDO::FETCH_COLUMN);
            echo '<p>✅ Veritabanında ' . count($existingLangs) . ' dil bulundu.</p>';
            
            // 2. Eksik dilleri ekle
            $requiredLanguages = [
                ['code' => 'tr', 'name' => 'Turkish', 'native_name' => 'Türkçe', 'flag' => '🇹🇷', 'order' => 1],
                ['code' => 'en', 'name' => 'English', 'native_name' => 'English', 'flag' => '🇬🇧', 'order' => 2],
                ['code' => 'de', 'name' => 'German', 'native_name' => 'Deutsch', 'flag' => '🇩🇪', 'order' => 3],
                ['code' => 'ru', 'name' => 'Russian', 'native_name' => 'Русский', 'flag' => '🇷🇺', 'order' => 4],
                ['code' => 'ar', 'name' => 'Arabic', 'native_name' => 'العربية', 'flag' => '🇸🇦', 'order' => 5],
                ['code' => 'it', 'name' => 'Italian', 'native_name' => 'Italiano', 'flag' => '🇮🇹', 'order' => 6],
                ['code' => 'fr', 'name' => 'French', 'native_name' => 'Français', 'flag' => '🇫🇷', 'order' => 7]
            ];
            
            $added = 0;
            foreach ($requiredLanguages as $lang) {
                if (!in_array($lang['code'], $existingLangs)) {
                    $stmt = $pdo->prepare("
                        INSERT INTO languages (code, name, native_name, flag, is_active, is_default, display_order, sort_order)
                        VALUES (:code, :name, :native_name, :flag, 1, 0, :order, :order)
                    ");
                    $stmt->execute([
                        ':code' => $lang['code'],
                        ':name' => $lang['name'],
                        ':native_name' => $lang['native_name'],
                        ':flag' => $lang['flag'],
                        ':order' => $lang['order']
                    ]);
                    echo '<p>➕ <strong>' . $lang['name'] . '</strong> eklendi.</p>';
                    $added++;
                }
            }
            
            if ($added > 0) {
                echo '<p class="success">✅ ' . $added . ' yeni dil eklendi!</p>';
            } else {
                echo '<p>ℹ️ Tüm diller zaten mevcut.</p>';
            }
            
            // 3. Tüm dilleri aktif yap
            $updated = $pdo->exec("UPDATE languages SET is_active = 1");
            echo '<p>✅ Tüm diller aktif yapıldı! (' . $updated . ' güncelleme)</p>';
            
            // 4. Bayrakları güncelle (eksik olanlar için)
            $flagUpdates = [
                ['code' => 'tr', 'flag' => '🇹🇷'],
                ['code' => 'en', 'flag' => '🇬🇧'],
                ['code' => 'de', 'flag' => '🇩🇪'],
                ['code' => 'ru', 'flag' => '🇷🇺'],
                ['code' => 'ar', 'flag' => '🇸🇦'],
                ['code' => 'it', 'flag' => '🇮🇹'],
                ['code' => 'fr', 'flag' => '🇫🇷']
            ];
            
            $flagsUpdated = 0;
            foreach ($flagUpdates as $update) {
                $stmt = $pdo->prepare("UPDATE languages SET flag = :flag WHERE code = :code AND (flag IS NULL OR flag = '')");
                $result = $stmt->execute([':flag' => $update['flag'], ':code' => $update['code']]);
                if ($stmt->rowCount() > 0) {
                    $flagsUpdated++;
                }
            }
            
            if ($flagsUpdated > 0) {
                echo '<p>✅ ' . $flagsUpdated . ' bayrak güncellendi!</p>';
            }
            
            // 5. TR'yi varsayılan yap
            $pdo->exec("UPDATE languages SET is_default = 0");
            $pdo->exec("UPDATE languages SET is_default = 1 WHERE code = 'tr'");
            echo '<p>✅ Türkçe varsayılan dil olarak ayarlandı.</p>';
            
            echo '</div>';
            
            // 6. Sonuçları göster
            echo '<div class="step success">';
            echo '<h2>✅ İŞLEM TAMAMLANDI!</h2>';
            
            $languages = $pdo->query("
                SELECT code, name, native_name, flag, is_active, is_default, display_order
                FROM languages 
                WHERE is_active = 1
                ORDER BY display_order ASC
            ")->fetchAll(PDO::FETCH_ASSOC);
            
            echo '<p style="font-size: 1.5em;"><strong>Toplam Aktif Dil: ' . count($languages) . '</strong></p>';
            
            echo '<table>';
            echo '<tr><th>Bayrak</th><th>Kod</th><th>İsim</th><th>Yerel İsim</th><th>Durum</th></tr>';
            foreach ($languages as $lang) {
                echo '<tr>';
                echo '<td style="font-size: 24px;">' . $lang['flag'] . '</td>';
                echo '<td><code>' . $lang['code'] . '</code></td>';
                echo '<td>' . htmlspecialchars($lang['name']) . '</td>';
                echo '<td>' . htmlspecialchars($lang['native_name']) . '</td>';
                echo '<td>';
                echo '<span style="color: #059669; font-weight: bold;">✅ Aktif</span>';
                if ($lang['is_default']) {
                    echo ' <span style="color: #fbbf24;">⭐ Varsayılan</span>';
                }
                echo '</td>';
                echo '</tr>';
            }
            echo '</table>';
            
            echo '</div>';
            
            // Test linkleri
            echo '<div class="center" style="margin-top: 30px;">';
            echo '<h3>🎉 Başarılı! Şimdi Test Edin:</h3>';
            echo '<a href="admin/test_active_languages.php" class="btn">🔍 Tekrar Test Et</a>';
            echo '<a href="admin/page_form.php" class="btn">📝 Sayfa Formu (7 Sekme)</a>';
            echo '<a href="index.php?lang=tr" class="btn">🏠 Ana Sayfa</a>';
            echo '</div>';
            
        } catch (Exception $e) {
            echo '<div class="step error">';
            echo '<h2>❌ HATA OLUŞTU!</h2>';
            echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
            echo '</div>';
        }
        
    } else {
        // İlk açılış - onay formu
        echo '<div class="step">';
        echo '<h2>📋 Mevcut Durum</h2>';
        
        try {
            $languages = $pdo->query("SELECT code, name, flag, is_active FROM languages ORDER BY code")->fetchAll(PDO::FETCH_ASSOC);
            $activeCount = count(array_filter($languages, function($l) { return $l['is_active']; }));
            
            echo '<table>';
            echo '<tr><th>Bayrak</th><th>Kod</th><th>İsim</th><th>Durum</th></tr>';
            foreach ($languages as $lang) {
                echo '<tr>';
                echo '<td style="font-size: 24px;">' . ($lang['flag'] ?: '❌') . '</td>';
                echo '<td><code>' . $lang['code'] . '</code></td>';
                echo '<td>' . htmlspecialchars($lang['name']) . '</td>';
                echo '<td>';
                if ($lang['is_active']) {
                    echo '<span style="color: #059669;">✅ Aktif</span>';
                } else {
                    echo '<span style="color: #dc2626;">❌ Pasif</span>';
                }
                echo '</td>';
                echo '</tr>';
            }
            echo '</table>';
            
            echo '<p><strong>Toplam:</strong> ' . count($languages) . ' dil</p>';
            echo '<p><strong>Aktif:</strong> ' . $activeCount . ' dil</p>';
            echo '<p><strong>Pasif:</strong> ' . (count($languages) - $activeCount) . ' dil</p>';
            
        } catch (Exception $e) {
            echo '<p class="error">Hata: ' . htmlspecialchars($e->getMessage()) . '</p>';
        }
        
        echo '</div>';
        
        echo '<div class="step success">';
        echo '<h2>🚀 Ne Yapılacak?</h2>';
        echo '<p>Bu işlem:</p>';
        echo '<ul>';
        echo '<li>✅ Eksik dilleri ekleyecek (IT, FR)</li>';
        echo '<li>✅ Tüm dilleri aktif yapacak</li>';
        echo '<li>✅ Bayrakları güncelleyecek</li>';
        echo '<li>✅ Türkçe\'yi varsayılan yapacak</li>';
        echo '</ul>';
        echo '<p><strong>Sonuç:</strong> Admin panelde 7 dil sekmesi görünecek!</p>';
        echo '</div>';
        
        echo '<form method="POST" class="center" style="margin-top: 30px;">';
        echo '<button type="submit" name="activate" class="btn" style="font-size: 1.5em;">🚀 TÜM DİLLERİ AKTİF ET</button>';
        echo '</form>';
    }
    ?>
</div>
</body>
</html>

