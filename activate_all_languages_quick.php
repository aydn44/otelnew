<?php
require_once 'config.php';

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tüm Dilleri Aktif Et</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .success { 
            background: #d1fae5; 
            color: #065f46; 
            padding: 20px; 
            border-radius: 8px;
            margin: 20px 0;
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
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 Tüm Dilleri Aktif Et</h1>
        
        <?php
        try {
            // Tüm dilleri aktif yap
            $pdo->exec("UPDATE languages SET is_active = 1");
            
            // Sonucu kontrol et
            $result = $pdo->query("SELECT code, name, flag FROM languages WHERE is_active = 1 ORDER BY display_order ASC");
            $activeLanguages = $result->fetchAll(PDO::FETCH_ASSOC);
            
            echo '<div class="success">';
            echo '<h2>✅ Başarılı!</h2>';
            echo '<p><strong>' . count($activeLanguages) . ' dil</strong> aktif edildi!</p>';
            echo '<ul>';
            foreach ($activeLanguages as $lang) {
                $flag = $lang['flag'] ?? '🌐';
                echo "<li style='font-size: 1.2rem; margin: 10px 0;'>";
                echo "<span style='font-size: 2rem;'>{$flag}</span> ";
                echo htmlspecialchars($lang['name']) . " (" . htmlspecialchars($lang['code']) . ")";
                echo "</li>";
            }
            echo '</ul>';
            echo '</div>';
            
            echo '<div style="background: #fef3c7; padding: 15px; border-radius: 8px; margin: 20px 0;">';
            echo '<p><strong>📱 Şimdi yapmanız gerekenler:</strong></p>';
            echo '<ol>';
            echo '<li>Ana sayfaya gidin</li>';
            echo '<li>Sağ üstte dil seçiciye bakın</li>';
            echo '<li>Mobilde görünmüyorsa sayfayı yenileyin</li>';
            echo '<li>Tüm diller görünmeli!</li>';
            echo '</ol>';
            echo '</div>';
            
        } catch (Exception $e) {
            echo '<div style="background: #fee2e2; color: #991b1b; padding: 20px; border-radius: 8px;">';
            echo '<h3>❌ Hata:</h3>';
            echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
            echo '</div>';
        }
        ?>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="/" class="button" style="background: green;">📱 Mobilde Test Et</a>
            <a href="/admin/language-manager.php" class="button">⚙️ Dil Yönetimi</a>
        </div>
    </div>
</body>
</html>

