<?php
/**
 * HIZLI TEST - Düzeltme Çalıştı mı?
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers/LanguageHelper.php';

$pdo = $GLOBALS['pdo'];
$langHelper = new LanguageHelper($pdo);
$activeLanguages = $langHelper->getActiveLanguages();

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>✅ Düzeltme Testi</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .container {
            max-width: 800px;
            background: white;
            border-radius: 20px;
            padding: 50px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.3);
            text-align: center;
        }
        h1 {
            font-size: 3em;
            margin-bottom: 20px;
        }
        .success {
            color: #059669;
        }
        .error {
            color: #dc2626;
        }
        .count {
            font-size: 5em;
            font-weight: bold;
            margin: 30px 0;
        }
        table {
            width: 100%;
            margin: 30px 0;
            text-align: left;
        }
        th {
            background: #059669;
            color: white;
            padding: 12px;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        .btn {
            display: inline-block;
            background: #059669;
            color: white;
            padding: 15px 40px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            font-size: 1.2em;
            margin: 10px;
        }
        .btn:hover {
            background: #047857;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if (count($activeLanguages) >= 7): ?>
            <h1 class="success">✅ BAŞARILI!</h1>
            <div class="count success"><?php echo count($activeLanguages); ?></div>
            <p style="font-size: 1.5em;">Dil sistemi artık çalışıyor! 🎉</p>
            
            <table>
                <tr>
                    <th>Bayrak</th>
                    <th>Kod</th>
                    <th>Dil</th>
                </tr>
                <?php foreach ($activeLanguages as $lang): ?>
                    <tr>
                        <td style="font-size: 24px;"><?php echo $lang['flag'] ?? '🌐'; ?></td>
                        <td><code><?php echo $lang['code']; ?></code></td>
                        <td><?php echo htmlspecialchars($lang['native_name'] ?? $lang['name']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
            
            <div style="margin-top: 40px;">
                <a href="index.php?lang=tr" class="btn">🏠 Ana Sayfa (Dil Seçici Var mı?)</a>
                <a href="admin/page_form.php" class="btn">📝 Sayfa Formu (7 Sekme Var mı?)</a>
            </div>
            
            <div style="background: #d1fae5; padding: 20px; border-radius: 10px; margin-top: 30px;">
                <h3>🎯 Şimdi Kontrol Edin:</h3>
                <p style="text-align: left; line-height: 2;">
                    ✅ Ana sayfada sağ üstte dil seçici görünmeli<br>
                    ✅ Admin panelde 7 dil sekmesi görünmeli<br>
                    ✅ Her dilde farklı içerik girebilmelisiniz
                </p>
            </div>
            
        <?php else: ?>
            <h1 class="error">❌ HALA SORUN VAR</h1>
            <div class="count error"><?php echo count($activeLanguages); ?></div>
            <p style="font-size: 1.5em;">Sadece <?php echo count($activeLanguages); ?> dil görünüyor</p>
            
            <div style="background: #fee; padding: 20px; border-radius: 10px; margin-top: 30px;">
                <h3>🔧 Debug Bilgisi:</h3>
                <pre style="text-align: left; background: #1f2937; color: white; padding: 15px; border-radius: 5px; overflow-x: auto;">
<?php print_r($activeLanguages); ?>
                </pre>
            </div>
            
            <a href="debug_language_helper.php" class="btn">🔍 Detaylı Debug</a>
        <?php endif; ?>
    </div>
</body>
</html>

