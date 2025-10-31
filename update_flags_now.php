<?php
// BAYRAKLARI HEMEN GÜNCELLE
require_once 'config.php';

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bayrak Güncelleme</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", "Segoe UI Emoji", Roboto, Arial, sans-serif;
            padding: 40px;
            background: #f5f5f5;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 { color: #2563eb; }
        .success { color: #10b981; font-size: 1.5rem; }
        .error { color: #ef4444; }
        .flag { font-size: 3rem; line-height: 1; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        th {
            background: #f9fafb;
            font-weight: 600;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            margin: 10px 5px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
        }
        .button:hover {
            background: #1d4ed8;
        }
        .button.green {
            background: #10b981;
        }
        .button.green:hover {
            background: #059669;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎌 Bayrak Güncelleme İşlemi</h1>
        
        <?php
        try {
            // Bayrak emoji'leri - Unicode karakterler
            $flags = [
                'tr' => '🇹🇷',
                'en' => '🇬🇧',
                'de' => '🇩🇪',
                'ru' => '🇷🇺',
                'ar' => '🇸🇦',
                'it' => '🇮🇹',
                'fr' => '🇫🇷'
            ];
            
            echo '<div class="success">✅ Bayraklar güncelleniyor...</div>';
            echo '<br>';
            
            // Her dil için bayrak güncelle
            $stmt = $pdo->prepare("UPDATE languages SET flag = ? WHERE code = ?");
            
            foreach ($flags as $code => $flag) {
                $stmt->execute([$flag, $code]);
                echo "<p>✅ <span class='flag'>{$flag}</span> {$code} güncellendi</p>";
            }
            
            echo '<hr>';
            echo '<h2>📊 Güncel Durum:</h2>';
            echo '<table>';
            echo '<tr><th>Bayrak</th><th>Kod</th><th>Dil Adı</th><th>Durum</th></tr>';
            
            $result = $pdo->query("SELECT code, name, flag, is_active FROM languages ORDER BY display_order ASC");
            $languages = $result->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($languages as $lang) {
                $flagDisplay = !empty($lang['flag']) ? $lang['flag'] : '❌';
                $status = $lang['is_active'] ? '<span style="color: green;">Aktif</span>' : '<span style="color: red;">Pasif</span>';
                echo "<tr>";
                echo "<td class='flag'>{$flagDisplay}</td>";
                echo "<td><code>{$lang['code']}</code></td>";
                echo "<td>{$lang['name']}</td>";
                echo "<td>{$status}</td>";
                echo "</tr>";
            }
            
            echo '</table>';
            
            echo '<div class="success" style="margin-top: 30px; padding: 20px; background: #d1fae5; border-radius: 8px;">';
            echo '<h2 style="margin-top: 0;">🎉 BAŞARILI!</h2>';
            echo '<p>Tüm bayraklar başarıyla güncellendi!</p>';
            echo '<p><strong>Şimdi yapmanız gerekenler:</strong></p>';
            echo '<ol>';
            echo '<li>Tarayıcınızı <strong>CTRL+F5</strong> ile yenileyin (cache temizleme)</li>';
            echo '<li>Ana sayfayı kontrol edin</li>';
            echo '<li>Admin paneli kontrol edin</li>';
            echo '</ol>';
            echo '</div>';
            
        } catch (Exception $e) {
            echo '<div class="error">❌ HATA: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
        ?>
        
        <div style="margin-top: 30px; text-align: center;">
            <a href="/" class="button green">🏠 Ana Sayfayı Test Et</a>
            <a href="/admin/language-manager.php" class="button">⚙️ Admin Dil Yönetimi</a>
        </div>
        
        <div style="margin-top: 20px; padding: 15px; background: #fef3c7; border-radius: 8px;">
            <strong>💡 Not:</strong> Bayrakları görmek için tarayıcınızda emoji desteği olmalı. Windows 10+, macOS, modern Android/iOS cihazlarda sorun olmaz.
        </div>
    </div>
</body>
</html>

