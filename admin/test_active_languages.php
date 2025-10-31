<?php
/**
 * DEBUG: Admin panelde kaç dil görünüyor?
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../helpers/LanguageHelper.php';

$pdo = $GLOBALS['pdo'];
$langHelper = new LanguageHelper($pdo);
$activeLanguages = $langHelper->getActiveLanguages();

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>🔍 Admin Dil Debug</title>
    <style>
        body { font-family: monospace; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
        h1 { color: #2563eb; }
        .success { color: #059669; font-weight: bold; }
        .error { color: #dc2626; font-weight: bold; }
        .warning { color: #d97706; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th { background: #2563eb; color: white; padding: 12px; text-align: left; }
        td { padding: 10px; border-bottom: 1px solid #ddd; }
        pre { background: #1f2937; color: #f9fafb; padding: 15px; border-radius: 5px; overflow-x: auto; }
        .box { background: #f0f9ff; border-left: 4px solid #2563eb; padding: 15px; margin: 20px 0; }
    </style>
</head>
<body>
<div class="container">
    <h1>🔍 Admin Panel - Aktif Diller Debug</h1>
    <p><em><?php echo date('d.m.Y H:i:s'); ?></em></p>
    
    <div class="box">
        <h2>Sonuç:</h2>
        <p style="font-size: 24px;">
            Toplam Aktif Dil: 
            <strong style="background: #2563eb; color: white; padding: 5px 15px; border-radius: 5px;">
                <?php echo count($activeLanguages); ?>
            </strong>
        </p>
        
        <?php if (count($activeLanguages) >= 7): ?>
            <p class="success">✅ MÜKEMMEL! 7 dil var, hepsi görünmeli.</p>
        <?php elseif (count($activeLanguages) > 1): ?>
            <p class="warning">⚠️ <?php echo count($activeLanguages); ?> dil var, ama 7 olmalıydı!</p>
        <?php else: ?>
            <p class="error">❌ SORUN! Sadece <?php echo count($activeLanguages); ?> dil var!</p>
        <?php endif; ?>
    </div>
    
    <h2>Dil Listesi:</h2>
    <table>
        <tr>
            <th>Sıra</th>
            <th>Bayrak</th>
            <th>Kod</th>
            <th>İsim</th>
            <th>Yerel İsim</th>
            <th>Aktif</th>
            <th>Varsayılan</th>
        </tr>
        <?php foreach ($activeLanguages as $index => $lang): ?>
            <tr>
                <td><strong><?php echo $index + 1; ?></strong></td>
                <td style="font-size: 24px;"><?php echo $lang['flag'] ?? '❌'; ?></td>
                <td><code><?php echo $lang['code']; ?></code></td>
                <td><?php echo htmlspecialchars($lang['name'] ?? 'N/A'); ?></td>
                <td><?php echo htmlspecialchars($lang['native_name'] ?? 'N/A'); ?></td>
                <td>
                    <?php if (isset($lang['is_active']) && $lang['is_active']): ?>
                        <span class="success">✅ Aktif</span>
                    <?php else: ?>
                        <span class="error">❌ Pasif</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if (isset($lang['is_default']) && $lang['is_default']): ?>
                        <span class="success">⭐ Varsayılan</span>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    
    <h2>Raw Array (Debug):</h2>
    <pre><?php print_r($activeLanguages); ?></pre>
    
    <div style="margin-top: 30px; text-align: center;">
        <a href="page_form.php" style="display: inline-block; background: #2563eb; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; font-weight: bold;">
            📝 Sayfa Formunu Aç
        </a>
        <a href="language-manager.php" style="display: inline-block; background: #059669; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; font-weight: bold; margin-left: 10px;">
            ⚙️ Dil Yönetimi
        </a>
    </div>
    
    <?php if (count($activeLanguages) < 7): ?>
        <div style="background: #fee; border: 2px solid #dc2626; padding: 20px; margin-top: 30px; border-radius: 5px;">
            <h3 class="error">⚠️ SORUN TESPİT EDİLDİ!</h3>
            <p>Sadece <?php echo count($activeLanguages); ?> dil aktif görünüyor, ama 7 olmalı!</p>
            <p><strong>Çözüm:</strong></p>
            <ol>
                <li>phpMyAdmin → languages tablosu</li>
                <li>SQL çalıştır: <code>UPDATE languages SET is_active = 1;</code></li>
                <li>Veya <a href="language-manager.php">Dil Yönetimi</a> sayfasından aktif yapın</li>
            </ol>
        </div>
    <?php endif; ?>
</div>
</body>
</html>

