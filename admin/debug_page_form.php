<?php
/**
 * DEBUG: Admin panelde aktif dilleri kontrol et
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../helpers/LanguageHelper.php';

$pdo = $GLOBALS['pdo'];
$langHelper = new LanguageHelper($pdo);
$activeLanguages = $langHelper->getActiveLanguages();

?>
<!DOCTYPE html>
<html>
<head>
    <title>Dil Debug</title>
    <style>
        body { font-family: monospace; padding: 20px; }
        pre { background: #f5f5f5; padding: 10px; border: 1px solid #ddd; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <h1>🔍 Admin Panel Dil Debug</h1>
    
    <h2>Aktif Diller:</h2>
    <p>Toplam: <strong><?php echo count($activeLanguages); ?></strong></p>
    
    <pre><?php print_r($activeLanguages); ?></pre>
    
    <h2>Kontrol:</h2>
    <?php if (count($activeLanguages) > 1): ?>
        <p class="success">✅ Birden fazla dil var, sekmeler görünmeli!</p>
    <?php else: ?>
        <p class="error">❌ Sadece <?php echo count($activeLanguages); ?> dil var!</p>
    <?php endif; ?>
    
    <h2>Bayrak Kontrolü:</h2>
    <ul>
        <?php foreach ($activeLanguages as $lang): ?>
            <li>
                <strong><?php echo $lang['code']; ?></strong>: 
                <?php echo $lang['flag'] ?? '❌ YOK'; ?> 
                - <?php echo $lang['name']; ?>
                <?php if (empty($lang['flag'])): ?>
                    <span class="error">(Bayrak eksik!)</span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
    
    <hr>
    <a href="page_form.php">← Sayfa Formuna Dön</a>
</body>
</html>


