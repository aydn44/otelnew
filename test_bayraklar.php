<?php
/**
 * BAYRAK TEST SAYFASI
 * Bayrakların doğru görünüp görünmediğini test eder
 */
require_once 'config.php';

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎌 Bayrak Test</title>
    <style>
        body {
            font-family: "Segoe UI", "Segoe UI Emoji", "Apple Color Emoji", "Noto Color Emoji", system-ui, -apple-system, BlinkMacSystemFont, Roboto, Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px;
            margin: 0;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        h1 {
            text-align: center;
            color: #1f2937;
            margin-bottom: 30px;
        }
        
        .test-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        
        .test-card {
            background: #f9fafb;
            border: 3px solid #e5e7eb;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s;
        }
        
        .test-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            border-color: #3b82f6;
        }
        
        .flag {
            font-size: 4rem;
            line-height: 1;
            display: block;
            margin-bottom: 15px;
        }
        
        .code {
            font-size: 1.5rem;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 8px;
        }
        
        .name {
            color: #6b7280;
            font-size: 0.95rem;
        }
        
        .warning {
            background: #fef3c7;
            border: 2px solid #f59e0b;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            color: #92400e;
        }
        
        .success {
            background: #d1fae5;
            border: 2px solid #10b981;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            color: #065f46;
        }
        
        .button {
            display: inline-block;
            padding: 15px 30px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            margin: 10px;
            transition: all 0.3s;
        }
        
        .button:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }
        
        .comparison {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 30px 0;
        }
        
        .comparison-box {
            background: #f9fafb;
            padding: 20px;
            border-radius: 10px;
            border: 2px solid #e5e7eb;
        }
        
        .comparison-box h3 {
            margin-top: 0;
            color: #1f2937;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎌 Bayrak Görünürlük Testi</h1>
        
        <div class="warning">
            <h3 style="margin-top: 0;">⚠️ Önemli Bilgi:</h3>
            <p>Bu sayfada bayrakları <strong>DOĞRU</strong> şekilde görüyorsanız, font desteğiniz var demektir.</p>
            <p>Eğer bayrakları görmüyorsanız, tarayıcınız/işletim sisteminiz emoji desteği sunmuyor.</p>
        </div>
        
        <h2 style="text-align: center; margin-top: 40px;">📊 Veritabanından Gelen Bayraklar:</h2>
        
        <div class="test-grid">
            <?php
            $stmt = $pdo->query("SELECT code, name, native_name, flag FROM languages ORDER BY display_order ASC");
            $languages = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($languages as $lang):
                $flag = $lang['flag'] ?? '🌐';
                $isEmpty = empty($lang['flag']);
            ?>
            <div class="test-card" style="<?php echo $isEmpty ? 'border-color: #ef4444;' : ''; ?>">
                <div class="flag">
                    <?php 
                    // KRİTİK: htmlspecialchars KULLANMA!
                    echo $flag; 
                    ?>
                </div>
                <div class="code"><?php echo htmlspecialchars($lang['code']); ?></div>
                <div class="name"><?php echo htmlspecialchars($lang['native_name'] ?? $lang['name']); ?></div>
                <?php if ($isEmpty): ?>
                <div style="color: #ef4444; margin-top: 10px; font-size: 0.85rem;">
                    ⚠️ Bayrak eksik!
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="comparison">
            <div class="comparison-box" style="border-color: #ef4444;">
                <h3>❌ YANLIŞ (htmlspecialchars ile):</h3>
                <div style="font-size: 3rem; margin: 20px 0;">
                    <?php echo htmlspecialchars('🇹🇷'); ?>
                </div>
                <p style="font-size: 0.9rem; color: #6b7280;">
                    Emoji bozulur, bayrak görünmez
                </p>
            </div>
            
            <div class="comparison-box" style="border-color: #10b981;">
                <h3>✅ DOĞRU (direkt echo ile):</h3>
                <div style="font-size: 3rem; margin: 20px 0;">
                    <?php echo '🇹🇷'; ?>
                </div>
                <p style="font-size: 0.9rem; color: #6b7280;">
                    Emoji doğru görünür
                </p>
            </div>
        </div>
        
        <?php
        $allHaveFlags = true;
        foreach ($languages as $lang) {
            if (empty($lang['flag'])) {
                $allHaveFlags = false;
                break;
            }
        }
        
        if ($allHaveFlags):
        ?>
        <div class="success">
            <h3 style="margin-top: 0;">✅ Başarılı!</h3>
            <p style="margin-bottom: 0;">Tüm dillerin bayrakları veritabanında mevcut ve doğru görünüyor.</p>
        </div>
        <?php else: ?>
        <div class="warning">
            <h3 style="margin-top: 0;">⚠️ Uyarı!</h3>
            <p>Bazı dillerin bayrakları eksik. Aşağıdaki butona tıklayarak ekleyebilirsiniz.</p>
        </div>
        <?php endif; ?>
        
        <div style="text-align: center; margin-top: 40px;">
            <a href="SISTEM_ANALIZ_VE_DUZELTME.php?auto_fix=1" class="button" style="background: #10b981;">
                🔧 Bayrakları Otomatik Düzelt
            </a>
            <a href="/" class="button">
                🏠 Ana Sayfayı Test Et
            </a>
            <a href="/admin/language-manager.php" class="button" style="background: #6b7280;">
                ⚙️ Admin Panel
            </a>
        </div>
        
        <div style="margin-top: 40px; padding: 20px; background: #f3f4f6; border-radius: 10px;">
            <h3 style="margin-top: 0;">🔍 Sorun Giderme:</h3>
            <ul style="margin: 15px 0; padding-left: 25px; line-height: 1.8;">
                <li><strong>Windows:</strong> Windows 10+ gerekli (Segoe UI Emoji)</li>
                <li><strong>macOS:</strong> Tüm versiyonlar destekler (Apple Color Emoji)</li>
                <li><strong>Linux:</strong> <code>fonts-noto-color-emoji</code> paketi yükleyin</li>
                <li><strong>Mobil:</strong> iOS 5+ ve Android 4.1+ destekler</li>
            </ul>
            <p style="margin-top: 15px; color: #6b7280; font-size: 0.9rem;">
                <strong>Not:</strong> Bayrakları bu sayfada görüyorsanız ama sitede görmüyorsanız, 
                kod tarafında htmlspecialchars() kullanılıyor olabilir. Bu düzeltildi.
            </p>
        </div>
    </div>
</body>
</html>

