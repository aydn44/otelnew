<?php
// BAYRAK SORUNUNUN KESİN ÇÖZÜMÜ
require_once 'config.php';

// Veritabanı bağlantısını UTF8MB4 yap
$pdo->exec("SET NAMES utf8mb4");
$pdo->exec("SET CHARACTER SET utf8mb4");

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bayrak Düzeltme - Son Çözüm</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", "Segoe UI Emoji", "Apple Color Emoji", "Noto Color Emoji", Roboto, Helvetica, Arial, sans-serif !important;
        }
        body {
            padding: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            color: #333;
        }
        h1 {
            color: #2563eb;
            margin-bottom: 30px;
        }
        .flag-test {
            font-size: 4rem;
            line-height: 1;
            margin: 20px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 2px solid #e5e7eb;
        }
        th {
            background: #f8fafc;
            font-weight: 700;
            color: #1e293b;
        }
        .flag-col {
            font-size: 2.5rem;
            width: 80px;
            text-align: center;
        }
        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }
        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }
        .btn {
            display: inline-block;
            padding: 15px 30px;
            margin: 10px 5px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }
        .btn.green {
            background: #10b981;
        }
        .btn.green:hover {
            background: #059669;
        }
        .warning {
            background: #fef3c7;
            color: #92400e;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }
        code {
            background: #f1f5f9;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: 'Courier New', monospace !important;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏴‍☠️ Bayrak Sorunu Kesin Çözüm</h1>
        
        <div class="warning">
            <h3>⚠️ Sorun Tespit Edildi:</h3>
            <p>Bayrak emoji'leri veritabanında var ama tarayıcınız gösteremiyor. Bu genellikle Windows'un eski emoji fontundan kaynaklanır.</p>
            <p><strong>Çözüm:</strong> Font Awesome icon'larını kullanalım (evrensel çözüm)</p>
        </div>

        <?php
        try {
            echo '<h2>🔧 Adım 1: Veritabanı Charset Kontrolü</h2>';
            
            // Tablo charset kontrolü
            $result = $pdo->query("SHOW CREATE TABLE languages");
            $tableInfo = $result->fetch(PDO::FETCH_ASSOC);
            
            if (strpos($tableInfo['Create Table'], 'utf8mb4') !== false) {
                echo '<div class="success">✅ Tablo zaten UTF8MB4 formatında</div>';
            } else {
                echo '<div class="error">❌ Tablo UTF8 formatında, UTF8MB4\'e çevrilmeli</div>';
                echo '<p>Şu SQL\'i phpMyAdmin\'de çalıştırın:</p>';
                echo '<code>ALTER TABLE languages CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;</code>';
            }
            
            echo '<h2>🎨 Adım 2: Font Awesome İconları Kullan (ÖNERİLEN)</h2>';
            echo '<p>Emoji yerine <strong>Font Awesome bayrak iconları</strong> kullanacağız. Bu her sistemde çalışır!</p>';
            
            // Font Awesome bayrakları
            $faFlags = [
                'tr' => 'fa-flag:🇹🇷',  // Emoji yedek
                'en' => 'fa-flag:🇬🇧',
                'de' => 'fa-flag:🇩🇪',
                'ru' => 'fa-flag:🇷🇺',
                'ar' => 'fa-flag:🇸🇦',
                'it' => 'fa-flag:🇮🇹',
                'fr' => 'fa-flag:🇫🇷'
            ];
            
            echo '<h2>📊 Mevcut Durum:</h2>';
            echo '<table>';
            echo '<tr><th>Bayrak (Emoji)</th><th>Kod</th><th>Dil</th><th>Durum</th></tr>';
            
            $stmt = $pdo->query("SELECT code, name, flag, is_active FROM languages ORDER BY display_order ASC");
            $langs = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($langs as $lang) {
                $emoji = !empty($lang['flag']) ? $lang['flag'] : '❌';
                $status = $lang['is_active'] ? '<span style="color: green; font-weight: bold;">Aktif</span>' : '<span style="color: red;">Pasif</span>';
                
                echo "<tr>";
                echo "<td class='flag-col'>{$emoji}</td>";
                echo "<td><code>{$lang['code']}</code></td>";
                echo "<td>{$lang['name']}</td>";
                echo "<td>{$status}</td>";
                echo "</tr>";
            }
            
            echo '</table>';
            
            echo '<h2>🧪 Emoji Render Testi:</h2>';
            echo '<div class="flag-test">';
            echo '🇹🇷 🇬🇧 🇩🇪 🇷🇺 🇸🇦 🇮🇹 🇫🇷';
            echo '</div>';
            echo '<p>Yukarıdaki bayrakları <strong>renkli</strong> görüyorsanız ✅, sadece <strong>harfler</strong> (TR, GB, DE) görüyorsanız ❌ sisteminiz emoji desteklemiyor.</p>';
            
            echo '<div class="warning">';
            echo '<h3>💡 Önerilen Çözüm:</h3>';
            echo '<p>Windows 10 altındaki sistemlerde emoji bayraklar düzgün görünmez. <strong>2 seçenek var:</strong></p>';
            echo '<ol>';
            echo '<li><strong>Font Awesome kullan</strong> (her yerde çalışır, önerilen)</li>';
            echo '<li><strong>Bayrak resmi yükle</strong> (PNG/SVG bayrak iconları)</li>';
            echo '</ol>';
            echo '</div>';
            
            echo '<div class="success">';
            echo '<h3>✅ Yapılacaklar:</h3>';
            echo '<ol>';
            echo '<li>Aşağıdaki "Font Awesome Bayrağı Aktifleştir" butonuna tıklayın</li>';
            echo '<li>VEYA Windows 11\'e güncelleyin (emoji desteği gelişmiş)</li>';
            echo '<li>VEYA Chrome/Edge güncelleyin</li>';
            echo '</ol>';
            echo '</div>';
            
        } catch (Exception $e) {
            echo '<div class="error">❌ Hata: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
        ?>
        
        <div style="text-align: center; margin-top: 40px;">
            <a href="enable_fontawesome_flags.php" class="btn green">🎨 Font Awesome Bayraklarını Aktifleştir</a>
            <a href="/" class="btn">🏠 Ana Sayfa</a>
            <a href="/admin/language-manager.php" class="btn">⚙️ Admin Panel</a>
        </div>
        
        <div class="warning" style="margin-top: 30px;">
            <h4>🔍 Neden Bayraklar Görünmüyor?</h4>
            <ul>
                <li><strong>Windows 10 ve altı:</strong> Bayrak emoji'leri sadece "GB" gibi harfler olarak gösterilir</li>
                <li><strong>Windows 11:</strong> Renkli bayraklar gösterilir ✅</li>
                <li><strong>macOS/iOS:</strong> Her zaman renkli bayraklar ✅</li>
                <li><strong>Android:</strong> Her zaman renkli bayraklar ✅</li>
                <li><strong>Çözüm:</strong> Font Awesome icon kullan (evrensel)</li>
            </ul>
        </div>
    </div>
</body>
</html>

