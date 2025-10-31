<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>
<html>
<head>
    <title>Widget Settings - Simple</title>
    <script src='https://cdn.tailwindcss.com'></script>
</head>
<body class='bg-gray-100 p-8'>
    <div class='max-w-4xl mx-auto bg-white p-6 rounded-lg shadow'>
        <h1 class='text-2xl font-bold mb-6'>🎨 Widget Settings</h1>";

// Config dosyasını yükle
try {
    require_once __DIR__ . '/../config.php';
    echo "<div class='bg-green-100 p-3 rounded mb-4'>✅ Config yüklendi</div>";
} catch (Exception $e) {
    echo "<div class='bg-red-100 p-3 rounded mb-4'>❌ Config hatası: " . $e->getMessage() . "</div>";
    exit;
}

// WidgetSettings sınıfını yükle
try {
    require_once __DIR__ . '/../lib/WidgetSettings.php';
    $widgetSettings = new App\Lib\WidgetSettings($pdo);
    echo "<div class='bg-green-100 p-3 rounded mb-4'>✅ WidgetSettings yüklendi</div>";
} catch (Exception $e) {
    echo "<div class='bg-red-100 p-3 rounded mb-4'>❌ WidgetSettings hatası: " . $e->getMessage() . "</div>";
    exit;
}

// Ayarları göster
try {
    $settings = $widgetSettings->getAllSettings();
    echo "<div class='bg-blue-100 p-3 rounded mb-4'>✅ " . count($settings) . " ayar bulundu</div>";
    
    echo "<h3 class='text-lg font-bold mb-3'>Mevcut Ayarlar:</h3>";
    echo "<div class='bg-gray-50 p-4 rounded'>";
    foreach ($settings as $key => $value) {
        echo "<div class='mb-2'><strong>$key:</strong> $value</div>";
    }
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='bg-red-100 p-3 rounded mb-4'>❌ Ayar okuma hatası: " . $e->getMessage() . "</div>";
}

// Test formu
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $widgetSettings->updateSetting('widget_position', $_POST['position'] ?? 'right');
        echo "<div class='bg-green-100 p-3 rounded mt-4'>✅ Ayar güncellendi!</div>";
    } catch (Exception $e) {
        echo "<div class='bg-red-100 p-3 rounded mt-4'>❌ Güncelleme hatası: " . $e->getMessage() . "</div>";
    }
}

echo "
        <form method='POST' class='mt-6'>
            <div class='mb-4'>
                <label class='block mb-2 font-bold'>Widget Position:</label>
                <select name='position' class='border p-2 rounded'>
                    <option value='right'>Right</option>
                    <option value='left'>Left</option>
                </select>
            </div>
            <button type='submit' class='bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700'>
                Test Update
            </button>
        </form>
        
        <div class='mt-6'>
            <a href='../admin' class='text-blue-600 hover:underline'>← Admin Paneline Dön</a>
        </div>
    </div>
</body>
</html>";
?>