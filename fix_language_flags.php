<?php
require_once 'config.php';

echo "<h2>Dil Bayraklarını Güncelleme</h2>";
echo "<pre>";

// Bayrak emoji'leri - doğru Unicode karakterler
$flags = [
    'tr' => '🇹🇷',
    'en' => '🇬🇧',
    'de' => '🇩🇪',
    'ru' => '🇷🇺',
    'ar' => '🇸🇦',
    'it' => '🇮🇹',
    'fr' => '🇫🇷'
];

try {
    // Her dil için bayrak güncelle
    $stmt = $pdo->prepare("UPDATE languages SET flag = ? WHERE code = ?");
    
    foreach ($flags as $code => $flag) {
        $stmt->execute([$flag, $code]);
        echo "✅ {$code} → {$flag} güncellendi\n";
    }
    
    echo "\n=== KONTROL ===\n";
    $result = $pdo->query("SELECT code, name, flag FROM languages ORDER BY display_order ASC");
    $languages = $result->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($languages as $lang) {
        $flagDisplay = !empty($lang['flag']) ? $lang['flag'] : '❌ BOŞ';
        echo "{$lang['code']} | {$lang['name']} | {$flagDisplay}\n";
    }
    
    echo "\n✅ BAŞARILI! Tarayıcıyı yenileyin (CTRL+F5)\n";
    
} catch (Exception $e) {
    echo "❌ HATA: " . $e->getMessage() . "\n";
}

echo "</pre>";
?>
<br>
<a href="/" style="padding: 10px 20px; background: blue; color: white; text-decoration: none; border-radius: 5px;">Ana Sayfayı Test Et</a>
&nbsp;
<a href="/admin/language-manager.php" style="padding: 10px 20px; background: green; color: white; text-decoration: none; border-radius: 5px;">Admin Dil Yönetimi</a>

