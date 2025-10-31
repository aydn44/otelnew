<?php
/**
 * KAPSAMLI SİSTEM ANALİZİ VE TEST ARACI
 * Tüm sistemi test eder ve raporlar
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../helpers/LanguageHelper.php';

$pdo = $GLOBALS['pdo'];
$langHelper = new LanguageHelper($pdo);

// Dilleri güvenli şekilde çek
$languages = [];
try {
    $languages = $pdo->query("
        SELECT 
            code, 
            name, 
            native_name,
            flag,
            is_active,
            is_default,
            display_order
        FROM languages 
        ORDER BY is_default DESC, display_order ASC, name ASC
    ")->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error = "Veritabanı hatası: " . $e->getMessage();
}

// Test sonuçları
$testResults = [];
$totalTests = 0;
$passedTests = 0;
$failedTests = 0;
$warnings = [];

// Yardımcı fonksiyonlar
function addTest($name, $status, $message = '', $details = '') {
    global $testResults, $totalTests, $passedTests, $failedTests;
    
    $totalTests++;
    if ($status) {
        $passedTests++;
    } else {
        $failedTests++;
    }
    
    $testResults[] = [
        'name' => $name,
        'status' => $status,
        'message' => $message,
        'details' => $details
    ];
}

function addWarning($message) {
    global $warnings;
    $warnings[] = $message;
}

// ===========================================
// 1. VERİTABANI TABLOALRI KONTROLÜ
// ===========================================
echo "<h2>🔍 1. VERITABANIDATABASE TABLO KONTROLÜ</h2>";

$requiredTables = [
    'languages',
    'homepage_sliders',
    'homepage_sliders_translations',
    'homepage_sections',
    'homepage_sections_translations',
    'homepage_features',
    'homepage_features_translations',
    'homepage_stats',
    'homepage_stats_translations',
    'homepage_cta',
    'homepage_cta_translations',
    'pages',
    'page_translations',
    'widgets',
    'widget_translations',
    'settings',
    'users'
];

foreach ($requiredTables as $table) {
    try {
        $result = $pdo->query("SELECT 1 FROM `$table` LIMIT 1");
        addTest("Tablo: $table", true, "Mevcut");
    } catch (Exception $e) {
        addTest("Tablo: $table", false, "EKSIK!", $e->getMessage());
    }
}

// ===========================================
// 2. DİL SİSTEMİ KONTROLÜ
// ===========================================
echo "<h2>🌐 2. DİL SİSTEMİ KONTROLÜ</h2>";

if (count($languages) > 0) {
    addTest("Dil Listesi", true, count($languages) . " dil bulundu");
    
    $activeCount = 0;
    $defaultCount = 0;
    $missingFlagCount = 0;
    
    foreach ($languages as $l) {
        if ($l['is_active']) $activeCount++;
        if ($l['is_default']) $defaultCount++;
        if (empty($l['flag']) || $l['flag'] == '🌐') $missingFlagCount++;
    }
    
    addTest("Aktif Diller", $activeCount > 0, "$activeCount aktif dil");
    addTest("Varsayılan Dil", $defaultCount == 1, $defaultCount == 1 ? "1 varsayılan dil (doğru)" : "HATA: $defaultCount varsayılan dil");
    
    if ($missingFlagCount > 0) {
        addWarning("$missingFlagCount dilin bayrağı eksik");
    }
    
    // LanguageHelper kontrolü
    try {
        $currentLang = $langHelper->getCurrentLanguage();
        addTest("LanguageHelper", !empty($currentLang), "Mevcut dil: $currentLang");
    } catch (Exception $e) {
        addTest("LanguageHelper", false, "HATA!", $e->getMessage());
    }
} else {
    addTest("Dil Listesi", false, "DİL BULUNAMADI!", "languages tablosu boş veya erişilemiyor");
}

// ===========================================
// 3. ANA SAYFA İÇERİK KONTROLÜ
// ===========================================
echo "<h2>🏠 3. ANA SAYFA İÇERİK KONTROLÜ</h2>";

try {
    // Slider
    $sliders = $pdo->query("SELECT COUNT(*) as count FROM homepage_sliders WHERE is_active = 1")->fetch();
    addTest("Aktif Sliderlar", $sliders['count'] > 0, $sliders['count'] . " slider");
    
    // Sections
    $sections = $pdo->query("SELECT COUNT(*) as count FROM homepage_sections WHERE is_active = 1")->fetch();
    addTest("Aktif Bölümler", $sections['count'] > 0, $sections['count'] . " bölüm");
    
    // Features
    $features = $pdo->query("SELECT COUNT(*) as count FROM homepage_features WHERE is_active = 1")->fetch();
    addTest("Aktif Özellikler", $features['count'] > 0, $features['count'] . " özellik");
    
    // CTA
    $ctas = $pdo->query("SELECT COUNT(*) as count FROM homepage_cta WHERE is_active = 1")->fetch();
    addTest("Aktif CTA", $ctas['count'] > 0, $ctas['count'] . " CTA");
    
} catch (Exception $e) {
    addTest("Ana Sayfa İçeriği", false, "HATA!", $e->getMessage());
}

// ===========================================
// 4. ÇOK DİLLİ ÇEVİRİLER KONTROLÜ
// ===========================================
echo "<h2>🔤 4. ÇOK DİLLİ ÇEVİRİLER KONTROLÜ</h2>";

if (count($languages) > 0) {
    try {
        // Her dil için çeviri sayısını kontrol et
        foreach ($languages as $lang) {
            $langCode = $lang['code'];
            
            // Slider çevirileri
            $sliderTrans = $pdo->prepare("SELECT COUNT(*) as count FROM homepage_sliders_translations WHERE language_code = ?");
            $sliderTrans->execute([$langCode]);
            $count = $sliderTrans->fetch()['count'];
            addTest("Slider çevirileri ($langCode)", $count > 0, "$count çeviri", $count == 0 ? "Bu dilde slider çevirisi yok" : "");
            
            // Sayfa çevirileri
            $pageTrans = $pdo->prepare("SELECT COUNT(*) as count FROM page_translations WHERE language_code = ?");
            $pageTrans->execute([$langCode]);
            $count = $pageTrans->fetch()['count'];
            addTest("Sayfa çevirileri ($langCode)", $count > 0, "$count çeviri", $count == 0 ? "Bu dilde sayfa çevirisi yok" : "");
        }
    } catch (Exception $e) {
        addTest("Çeviri Kontrolü", false, "HATA!", $e->getMessage());
    }
} else {
    addTest("Çeviri Kontrolü", false, "ATLA", "Dil listesi boş, çeviri kontrolü yapılamadı");
}

// ===========================================
// 5. WIDGET SİSTEMİ KONTROLÜ
// ===========================================
echo "<h2>🧩 5. WIDGET SİSTEMİ KONTROLÜ</h2>";

try {
    $widgets = $pdo->query("SELECT COUNT(*) as count FROM widgets WHERE is_active = 1")->fetch();
    addTest("Aktif Widget'lar", $widgets['count'] >= 0, $widgets['count'] . " widget");
    
    $widgetTrans = $pdo->query("SELECT COUNT(*) as count FROM widget_translations")->fetch();
    addTest("Widget Çevirileri", $widgetTrans['count'] >= 0, $widgetTrans['count'] . " çeviri");
    
    // Widget tipleri kontrolü
    $widgetTypes = $pdo->query("SELECT DISTINCT widget_type FROM widgets")->fetchAll();
    addTest("Widget Tipleri", count($widgetTypes) > 0, count($widgetTypes) . " farklı tip");
    
} catch (Exception $e) {
    addTest("Widget Sistemi", false, "HATA!", $e->getMessage());
}

// ===========================================
// 6. SAYFA SİSTEMİ KONTROLÜ
// ===========================================
echo "<h2>📄 6. SAYFA SİSTEMİ KONTROLÜ</h2>";

try {
    require_once __DIR__ . '/../lib/PageRepository.php';
    $pageRepo = new App\Lib\PageRepository($pdo);
    
    $menuPages = $pageRepo->getMenuPages('tr');
    addTest("Menü Sayfaları", count($menuPages) > 0, count($menuPages) . " sayfa");
    
    // Her dilde menü kontrolü
    if (count($languages) > 0) {
        foreach ($languages as $lang) {
            if ($lang['is_active']) {
                $langPages = $pageRepo->getMenuPages($lang['code']);
                addTest("Menü ({$lang['code']})", count($langPages) > 0, count($langPages) . " sayfa");
            }
        }
    }
    
} catch (Exception $e) {
    addTest("Sayfa Sistemi", false, "HATA!", $e->getMessage());
}

// ===========================================
// 7. DOSYA SİSTEMİ KONTROLÜ
// ===========================================
echo "<h2>📁 7. DOSYA SİSTEMİ KONTROLÜ</h2>";

$criticalFiles = [
    'config.php',
    'index.php',
    'helpers/LanguageHelper.php',
    'lib/PageRepository.php',
    'lib/WidgetRenderer.php',
    'includes/layout.php',
    'includes/language_selector.php',
    'admin/homepage-management.php',
    'admin/page-management.php',
    'admin/page_form.php',
    'admin/widget-manager.php',
    'admin/language-manager.php'
];

foreach ($criticalFiles as $file) {
    $fullPath = __DIR__ . '/../' . $file;
    $exists = file_exists($fullPath);
    addTest("Dosya: $file", $exists, $exists ? "Mevcut" : "EKSIK!");
}

// ===========================================
// 8. AYARLAR KONTROLÜ
// ===========================================
echo "<h2>⚙️ 8. AYARLAR KONTROLÜ</h2>";

try {
    $settings = $pdo->query("SELECT COUNT(*) as count FROM settings")->fetch();
    addTest("Site Ayarları", $settings['count'] > 0, $settings['count'] . " ayar");
    
    // Önemli ayarlar
    $importantSettings = ['site_name', 'contact_email', 'contact_phone'];
    foreach ($importantSettings as $key) {
        $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $value = $stmt->fetchColumn();
        addTest("Ayar: $key", !empty($value), !empty($value) ? "Ayarlanmış" : "Boş");
    }
    
} catch (Exception $e) {
    addTest("Ayarlar", false, "HATA!", $e->getMessage());
}

// ===========================================
// 9. GÜVENLİK KONTROLÜ
// ===========================================
echo "<h2>🔒 9. GÜVENLİK KONTROLÜ</h2>";

// Error reporting kontrolü
if (ini_get('display_errors')) {
    addWarning("display_errors AÇIK! Production'da KAPALI olmalı!");
}

// PDO error mode
try {
    $errorMode = $pdo->getAttribute(PDO::ATTR_ERRMODE);
    addTest("PDO Error Mode", $errorMode == PDO::ERRMODE_EXCEPTION, "Exception mode");
} catch (Exception $e) {
    addTest("PDO Error Mode", false, "Kontrol edilemedi");
}

// Upload klasörü yazılabilir mi?
$uploadDir = __DIR__ . '/../uploads/';
addTest("Upload Klasörü", is_writable($uploadDir), is_writable($uploadDir) ? "Yazılabilir" : "YAZILAMA YOK!");

// ===========================================
// RAPOR OLUŞTUR
// ===========================================
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Analiz Raporu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    <style>
        .test-pass { color: #10b981; }
        .test-fail { color: #ef4444; }
        .test-warning { color: #f59e0b; }
    </style>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
            <h1 class="text-4xl font-bold mb-4">
                <i class="fas fa-clipboard-check text-blue-600"></i>
                Sistem Analiz Raporu
            </h1>
            <p class="text-gray-600">Tarih: <?php echo date('d.m.Y H:i:s'); ?></p>
        </div>

        <!-- Özet -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-3xl font-bold text-blue-600"><?php echo $totalTests; ?></div>
                <div class="text-gray-600">Toplam Test</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-3xl font-bold text-green-600"><?php echo $passedTests; ?></div>
                <div class="text-gray-600">Başarılı</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-3xl font-bold text-red-600"><?php echo $failedTests; ?></div>
                <div class="text-gray-600">Başarısız</div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-3xl font-bold text-yellow-600"><?php echo count($warnings); ?></div>
                <div class="text-gray-600">Uyarılar</div>
            </div>
        </div>

        <!-- Uyarılar -->
        <?php if (count($warnings) > 0): ?>
        <div class="bg-yellow-50 border-l-4 border-yellow-500 p-6 mb-8 rounded">
            <h3 class="text-lg font-bold mb-4">
                <i class="fas fa-exclamation-triangle text-yellow-600"></i>
                Uyarılar
            </h3>
            <ul class="space-y-2">
                <?php foreach ($warnings as $warning): ?>
                    <li class="text-yellow-800">⚠️ <?php echo htmlspecialchars($warning); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <!-- Test Sonuçları -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="p-6 bg-gray-50 border-b">
                <h2 class="text-2xl font-bold">Detaylı Test Sonuçları</h2>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-4 text-left">#</th>
                            <th class="p-4 text-left">Test Adı</th>
                            <th class="p-4 text-center">Durum</th>
                            <th class="p-4 text-left">Mesaj</th>
                            <th class="p-4 text-left">Detaylar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($testResults as $index => $test): ?>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-4"><?php echo $index + 1; ?></td>
                                <td class="p-4 font-medium"><?php echo htmlspecialchars($test['name']); ?></td>
                                <td class="p-4 text-center">
                                    <?php if ($test['status']): ?>
                                        <i class="fas fa-check-circle test-pass text-2xl"></i>
                                    <?php else: ?>
                                        <i class="fas fa-times-circle test-fail text-2xl"></i>
                                    <?php endif; ?>
                                </td>
                                <td class="p-4 <?php echo $test['status'] ? 'test-pass' : 'test-fail'; ?>">
                                    <?php echo htmlspecialchars($test['message']); ?>
                                </td>
                                <td class="p-4 text-sm text-gray-600">
                                    <?php echo htmlspecialchars($test['details']); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Sonuç -->
        <div class="mt-8 p-6 rounded-lg <?php echo $failedTests == 0 ? 'bg-green-50 border-green-500' : 'bg-red-50 border-red-500'; ?> border-l-4">
            <?php if ($failedTests == 0): ?>
                <h3 class="text-2xl font-bold text-green-800 mb-2">
                    <i class="fas fa-check-circle"></i>
                    Tüm Testler Başarılı!
                </h3>
                <p class="text-green-700">Sistem tamamen çalışır durumda. Tüm testler başarıyla geçti.</p>
            <?php else: ?>
                <h3 class="text-2xl font-bold text-red-800 mb-2">
                    <i class="fas fa-exclamation-circle"></i>
                    Dikkat! <?php echo $failedTests; ?> Test Başarısız
                </h3>
                <p class="text-red-700">Lütfen yukarıdaki hataları düzeltin ve sistemi tekrar test edin.</p>
            <?php endif; ?>
        </div>

        <!-- İşlemler -->
        <div class="mt-8 flex gap-4">
            <a href="dashboard.php" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg">
                <i class="fas fa-home mr-2"></i>Dashboard'a Dön
            </a>
            <button onclick="window.location.reload()" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-3 px-6 rounded-lg">
                <i class="fas fa-sync-alt mr-2"></i>Testi Yenile
            </button>
            <button onclick="window.print()" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg">
                <i class="fas fa-print mr-2"></i>Raporu Yazdır
            </button>
        </div>
    </div>
</body>
</html>

