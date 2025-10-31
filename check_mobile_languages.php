<?php
require_once 'config.php';
require_once 'helpers/LanguageHelper.php';

$langHelper = new LanguageHelper($pdo);
$activeLanguages = $langHelper->getActiveLanguages();

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobil Dil Kontrolü</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", "Segoe UI Emoji", Roboto, Arial, sans-serif;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .status {
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
        }
        .success { background: #d1fae5; color: #065f46; }
        .warning { background: #fef3c7; color: #92400e; }
        .error { background: #fee2e2; color: #991b1b; }
        .flag { font-size: 2rem; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            padding: 12px;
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
            margin: 5px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📱 Mobil Dil Sistemi Kontrolü</h1>
        
        <?php
        $totalLanguages = $pdo->query("SELECT COUNT(*) FROM languages")->fetchColumn();
        $activeCount = count($activeLanguages);
        
        if ($activeCount == 1) {
            echo '<div class="status warning">';
            echo '<h3>⚠️ Sadece 1 Dil Aktif!</h3>';
            echo '<p>Sadece <strong>Türkçe</strong> aktif olduğu için dil seçici görünmüyor.</p>';
            echo '<p><strong>Çözüm:</strong> Admin panelden diğer dilleri aktif edin.</p>';
            echo '</div>';
        } elseif ($activeCount > 1) {
            echo '<div class="status success">';
            echo "<h3>✅ {$activeCount} Dil Aktif!</h3>";
            echo '<p>Dil seçici mobilde görünmeli.</p>';
            echo '</div>';
        }
        ?>
        
        <h2>📊 Dil Durumları:</h2>
        <table>
            <tr>
                <th>Bayrak</th>
                <th>Kod</th>
                <th>Dil</th>
                <th>Durum</th>
            </tr>
            <?php
            $allLangs = $pdo->query("SELECT code, name, flag, is_active FROM languages ORDER BY display_order ASC")->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($allLangs as $lang) {
                $flag = $lang['flag'] ?? '🌐';
                $status = $lang['is_active'] 
                    ? '<span style="color: green; font-weight: bold;">✅ Aktif</span>'
                    : '<span style="color: red;">❌ Pasif</span>';
                
                echo "<tr>";
                echo "<td class='flag'>{$flag}</td>";
                echo "<td><code>{$lang['code']}</code></td>";
                echo "<td>{$lang['name']}</td>";
                echo "<td>{$status}</td>";
                echo "</tr>";
            }
            ?>
        </table>
        
        <?php if ($activeCount == 1): ?>
        <div class="status error">
            <h3>🔧 Hızlı Çözüm:</h3>
            <p>Diğer dilleri aktif yapmak için admin panelden:</p>
            <ol>
                <li>Admin Panel → Dil Yönetimi</li>
                <li>Her dilin yanındaki "Pasif" butonuna tıklayın</li>
                <li>Dil "Aktif" olacak</li>
                <li>Mobilde tekrar kontrol edin</li>
            </ol>
            <p><strong>VEYA</strong> aşağıdaki butona tıklayın:</p>
            <a href="activate_all_languages_quick.php" class="button">🚀 Tüm Dilleri Aktif Et</a>
        </div>
        <?php else: ?>
        <div class="status success">
            <h3>✅ Diller Aktif!</h3>
            <p>Mobilde dil seçici görünmeli. Eğer görmüyorsanız:</p>
            <ol>
                <li>Sayfayı yenileyin (mobilde aşağı çekin)</li>
                <li>Cache'i temizleyin</li>
                <li>Sağ üst köşede dil seçici olmalı</li>
            </ol>
        </div>
        <?php endif; ?>
        
        <h2>🧪 Test Alanı:</h2>
        <div class="status" style="background: #f0f9ff;">
            <h4>Aktif Diller (<?php echo $activeCount; ?>):</h4>
            <?php foreach ($activeLanguages as $lang): ?>
                <div style="padding: 10px; margin: 5px 0; background: white; border-radius: 5px;">
                    <span class="flag"><?php echo htmlspecialchars($lang['flag'] ?? '🌐'); ?></span>
                    <strong><?php echo htmlspecialchars($lang['code']); ?></strong> - 
                    <?php echo htmlspecialchars($lang['name']); ?>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div style="margin-top: 30px; text-align: center;">
            <a href="/" class="button" style="background: green;">🏠 Ana Sayfaya Dön</a>
            <a href="/admin/language-manager.php" class="button">⚙️ Dil Yönetimi</a>
        </div>
    </div>
</body>
</html>

