<?php
// admin/contact-page-management.php - İletişim Sayfası Tam Yönetim
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config.php';

$pdo = $GLOBALS['pdo'];

$success = '';
$error = '';

// Diller
$languages = [
    'tr' => ['name' => 'Türkçe', 'flag' => '🇹🇷'],
    'en' => ['name' => 'English', 'flag' => '🇬🇧'],
    'de' => ['name' => 'Deutsch', 'flag' => '🇩🇪'],
    'ru' => ['name' => 'Русский', 'flag' => '🇷🇺'],
    'ar' => ['name' => 'العربية', 'flag' => '🇸🇦'],
    'it' => ['name' => 'Italiano', 'flag' => '🇮🇹'],
    'fr' => ['name' => 'Français', 'flag' => '🇫🇷']
];

// Ayarları yükle
function getSettings() {
    global $pdo;
    $stmt = $pdo->query("SELECT setting_key, setting_value, is_active FROM contact_page_settings");
    $settings = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $settings[$row['setting_key']] = [
            'value' => $row['setting_value'],
            'is_active' => $row['is_active']
        ];
    }
    return $settings;
}

// Çevirileri yükle
function getTranslations() {
    global $pdo;
    $stmt = $pdo->query("SELECT setting_key, language_code, value FROM contact_page_translations");
    $translations = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $translations[$row['setting_key']][$row['language_code']] = $row['value'];
    }
    return $translations;
}

$settings = getSettings();
$translations = getTranslations();

// Form gönderimi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();
        
        // Bölüm durumları
        $sections = ['hero', 'cards', 'form', 'map'];
        foreach ($sections as $section) {
            $key = $section . '_enabled';
            $value = isset($_POST[$key]) ? '1' : '0';
            
            $stmt = $pdo->prepare("INSERT INTO contact_page_settings (setting_key, setting_value) 
                                   VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->execute([$key, $value, $value]);
        }
        
        // Diğer ayarlar
        if (isset($_POST['hero_bg_color'])) {
            $stmt = $pdo->prepare("INSERT INTO contact_page_settings (setting_key, setting_value) 
                                   VALUES ('hero_bg_color', ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->execute([$_POST['hero_bg_color'], $_POST['hero_bg_color']]);
        }
        
        // Çeviriler
        $translation_keys = [
            'hero_title', 'hero_subtitle',
            'card_phone_title', 'card_phone_desc',
            'card_email_title', 'card_email_desc',
            'card_address_title', 'card_address_desc',
            'form_title', 'form_description',
            'map_title'
        ];
        
        foreach ($translation_keys as $key) {
            foreach ($languages as $lang_code => $lang_data) {
                $post_key = $key . '_' . $lang_code;
                if (isset($_POST[$post_key])) {
                    $value = trim($_POST[$post_key]);
                    
                    $stmt = $pdo->prepare("INSERT INTO contact_page_translations (setting_key, language_code, value) 
                                          VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE value = ?");
                    $stmt->execute([$key, $lang_code, $value, $value]);
                }
            }
        }
        
        $pdo->commit();
        $success = 'İletişim sayfası başarıyla güncellendi!';
        
        // Ayarları yeniden yükle
        $settings = getSettings();
        $translations = getTranslations();
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = 'Hata: ' . $e->getMessage();
    }
}

?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İletişim Sayfası Yönetimi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex">
        <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
        
        <div class="flex-1 p-8">
            <div class="max-w-6xl mx-auto">
                <h1 class="text-3xl font-bold mb-8">İletişim Sayfası Yönetimi</h1>

                <?php if ($success): ?>
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6">
                        <i class="fas fa-check-circle mr-2"></i><?php echo $success; ?>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6">
                        <i class="fas fa-exclamation-triangle mr-2"></i><?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-8">
                    
                    <!-- BÖLÜM KONTROLLARI -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-xl font-bold mb-4">
                            <i class="fas fa-toggle-on mr-2"></i>Bölüm Kontrolleri
                        </h2>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <label class="flex items-center p-4 border rounded cursor-pointer hover:bg-gray-50">
                                <input type="checkbox" name="hero_enabled" value="1" 
                                       <?php echo ($settings['hero_enabled']['value'] ?? '1') == '1' ? 'checked' : ''; ?>
                                       class="mr-3">
                                <span class="font-medium">Hero Bölümü</span>
                            </label>
                            
                            <label class="flex items-center p-4 border rounded cursor-pointer hover:bg-gray-50">
                                <input type="checkbox" name="cards_enabled" value="1" 
                                       <?php echo ($settings['cards_enabled']['value'] ?? '1') == '1' ? 'checked' : ''; ?>
                                       class="mr-3">
                                <span class="font-medium">Bilgi Kartları</span>
                            </label>
                            
                            <label class="flex items-center p-4 border rounded cursor-pointer hover:bg-gray-50">
                                <input type="checkbox" name="form_enabled" value="1" 
                                       <?php echo ($settings['form_enabled']['value'] ?? '1') == '1' ? 'checked' : ''; ?>
                                       class="mr-3">
                                <span class="font-medium">İletişim Formu</span>
                            </label>
                            
                            <label class="flex items-center p-4 border rounded cursor-pointer hover:bg-gray-50">
                                <input type="checkbox" name="map_enabled" value="1" 
                                       <?php echo ($settings['map_enabled']['value'] ?? '1') == '1' ? 'checked' : ''; ?>
                                       class="mr-3">
                                <span class="font-medium">Harita</span>
                            </label>
                        </div>
                    </div>

                    <!-- HERO BÖLÜMÜ -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-xl font-bold mb-4">
                            <i class="fas fa-star mr-2"></i>Hero Bölümü
                        </h2>
                        
                        <div class="mb-4">
                            <label class="block font-bold mb-2">Arka Plan Rengi</label>
                            <input type="text" name="hero_bg_color" 
                                   value="<?php echo htmlspecialchars($settings['hero_bg_color']['value'] ?? 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)'); ?>"
                                   class="w-full border rounded px-4 py-2">
                            <p class="text-sm text-gray-500 mt-1">Örnek: linear-gradient(135deg, #667eea 0%, #764ba2 100%)</p>
                        </div>

                        <!-- Dil Sekmeleri -->
                        <div class="border-b mb-4">
                            <nav class="flex space-x-4">
                                <?php foreach ($languages as $code => $lang): ?>
                                    <button type="button" onclick="switchTab('hero', '<?php echo $code; ?>')" 
                                            data-tab="hero-<?php echo $code; ?>"
                                            class="tab-btn px-4 py-2 <?php echo $code === 'tr' ? 'border-b-2 border-blue-500 text-blue-600' : 'text-gray-500'; ?>">
                                        <?php echo $lang['flag']; ?> <?php echo $lang['name']; ?>
                                    </button>
                                <?php endforeach; ?>
                            </nav>
                        </div>

                        <?php foreach ($languages as $code => $lang): ?>
                            <div id="hero-<?php echo $code; ?>" class="lang-content <?php echo $code !== 'tr' ? 'hidden' : ''; ?>">
                                <div class="mb-4">
                                    <label class="block font-bold mb-2">Başlık (<?php echo $lang['name']; ?>)</label>
                                    <input type="text" name="hero_title_<?php echo $code; ?>" 
                                           value="<?php echo htmlspecialchars($translations['hero_title'][$code] ?? ''); ?>"
                                           class="w-full border rounded px-4 py-2">
                                </div>
                                <div class="mb-4">
                                    <label class="block font-bold mb-2">Alt Başlık (<?php echo $lang['name']; ?>)</label>
                                    <input type="text" name="hero_subtitle_<?php echo $code; ?>" 
                                           value="<?php echo htmlspecialchars($translations['hero_subtitle'][$code] ?? ''); ?>"
                                           class="w-full border rounded px-4 py-2">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- BİLGİ KARTLARI -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-xl font-bold mb-4">
                            <i class="fas fa-id-card mr-2"></i>Bilgi Kartları
                        </h2>

                        <?php 
                        $cards = [
                            ['key' => 'phone', 'title' => 'Telefon Kartı', 'icon' => 'fa-phone'],
                            ['key' => 'email', 'title' => 'E-posta Kartı', 'icon' => 'fa-envelope'],
                            ['key' => 'address', 'title' => 'Adres Kartı', 'icon' => 'fa-map-marker-alt']
                        ];
                        
                        foreach ($cards as $card): ?>
                            <div class="mb-6 p-4 border rounded">
                                <h3 class="font-bold mb-3"><?php echo $card['title']; ?></h3>
                                
                                <div class="border-b mb-4">
                                    <nav class="flex space-x-2">
                                        <?php foreach ($languages as $code => $lang): ?>
                                            <button type="button" onclick="switchTab('card_<?php echo $card['key']; ?>', '<?php echo $code; ?>')" 
                                                    data-tab="card_<?php echo $card['key']; ?>-<?php echo $code; ?>"
                                                    class="tab-btn text-sm px-3 py-1 <?php echo $code === 'tr' ? 'border-b-2 border-blue-500 text-blue-600' : 'text-gray-500'; ?>">
                                                <?php echo $lang['flag']; ?>
                                            </button>
                                        <?php endforeach; ?>
                                    </nav>
                                </div>

                                <?php foreach ($languages as $code => $lang): ?>
                                    <div id="card_<?php echo $card['key']; ?>-<?php echo $code; ?>" class="lang-content <?php echo $code !== 'tr' ? 'hidden' : ''; ?>">
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-sm font-bold mb-1">Başlık (<?php echo $lang['flag']; ?>)</label>
                                                <input type="text" name="card_<?php echo $card['key']; ?>_title_<?php echo $code; ?>" 
                                                       value="<?php echo htmlspecialchars($translations['card_' . $card['key'] . '_title'][$code] ?? ''); ?>"
                                                       class="w-full border rounded px-3 py-2 text-sm">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-bold mb-1">Açıklama (<?php echo $lang['flag']; ?>)</label>
                                                <input type="text" name="card_<?php echo $card['key']; ?>_desc_<?php echo $code; ?>" 
                                                       value="<?php echo htmlspecialchars($translations['card_' . $card['key'] . '_desc'][$code] ?? ''); ?>"
                                                       class="w-full border rounded px-3 py-2 text-sm">
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- İLETİŞİM FORMU -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-xl font-bold mb-4">
                            <i class="fas fa-envelope mr-2"></i>İletişim Formu
                        </h2>

                        <div class="bg-blue-50 p-4 rounded mb-4">
                            <p class="text-blue-700 text-sm">
                                <i class="fas fa-info-circle mr-2"></i>
                                Form alanları <a href="contact-form-fields.php" class="underline font-bold">İletişim Form Alanları</a> sayfasından yönetilir.
                                Buradan sadece form başlığı ve açıklaması düzenlenir.
                            </p>
                        </div>

                        <div class="border-b mb-4">
                            <nav class="flex space-x-4">
                                <?php foreach ($languages as $code => $lang): ?>
                                    <button type="button" onclick="switchTab('form', '<?php echo $code; ?>')" 
                                            data-tab="form-<?php echo $code; ?>"
                                            class="tab-btn px-4 py-2 <?php echo $code === 'tr' ? 'border-b-2 border-blue-500 text-blue-600' : 'text-gray-500'; ?>">
                                        <?php echo $lang['flag']; ?> <?php echo $lang['name']; ?>
                                    </button>
                                <?php endforeach; ?>
                            </nav>
                        </div>

                        <?php foreach ($languages as $code => $lang): ?>
                            <div id="form-<?php echo $code; ?>" class="lang-content <?php echo $code !== 'tr' ? 'hidden' : ''; ?>">
                                <div class="mb-4">
                                    <label class="block font-bold mb-2">Form Başlığı (<?php echo $lang['name']; ?>)</label>
                                    <input type="text" name="form_title_<?php echo $code; ?>" 
                                           value="<?php echo htmlspecialchars($translations['form_title'][$code] ?? ''); ?>"
                                           class="w-full border rounded px-4 py-2">
                                </div>
                                <div class="mb-4">
                                    <label class="block font-bold mb-2">Form Açıklaması (<?php echo $lang['name']; ?>)</label>
                                    <textarea name="form_description_<?php echo $code; ?>" rows="3"
                                              class="w-full border rounded px-4 py-2"><?php echo htmlspecialchars($translations['form_description'][$code] ?? ''); ?></textarea>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- HARİTA -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-xl font-bold mb-4">
                            <i class="fas fa-map-marked-alt mr-2"></i>Harita
                        </h2>

                        <div class="bg-yellow-50 p-4 rounded mb-4">
                            <p class="text-yellow-700 text-sm">
                                <i class="fas fa-info-circle mr-2"></i>
                                Harita iframe kodu <a href="site-settings.php" class="underline font-bold">Site Ayarları</a> sayfasından düzenlenir.
                                Buradan sadece harita başlığı düzenlenir.
                            </p>
                        </div>

                        <div class="border-b mb-4">
                            <nav class="flex space-x-4">
                                <?php foreach ($languages as $code => $lang): ?>
                                    <button type="button" onclick="switchTab('map', '<?php echo $code; ?>')" 
                                            data-tab="map-<?php echo $code; ?>"
                                            class="tab-btn px-4 py-2 <?php echo $code === 'tr' ? 'border-b-2 border-blue-500 text-blue-600' : 'text-gray-500'; ?>">
                                        <?php echo $lang['flag']; ?> <?php echo $lang['name']; ?>
                                    </button>
                                <?php endforeach; ?>
                            </nav>
                        </div>

                        <?php foreach ($languages as $code => $lang): ?>
                            <div id="map-<?php echo $code; ?>" class="lang-content <?php echo $code !== 'tr' ? 'hidden' : ''; ?>">
                                <div class="mb-4">
                                    <label class="block font-bold mb-2">Harita Başlığı (<?php echo $lang['name']; ?>)</label>
                                    <input type="text" name="map_title_<?php echo $code; ?>" 
                                           value="<?php echo htmlspecialchars($translations['map_title'][$code] ?? ''); ?>"
                                           class="w-full border rounded px-4 py-2">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- KAYDET BUTONU -->
                    <div class="flex justify-end">
                        <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 font-bold">
                            <i class="fas fa-save mr-2"></i>Tüm Değişiklikleri Kaydet
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    function switchTab(section, lang) {
        // Tüm tab butonlarını resetle
        document.querySelectorAll(`[data-tab^="${section}-"]`).forEach(btn => {
            btn.classList.remove('border-b-2', 'border-blue-500', 'text-blue-600');
            btn.classList.add('text-gray-500');
        });
        
        // Aktif tab'ı işaretle
        const activeBtn = document.querySelector(`[data-tab="${section}-${lang}"]`);
        if (activeBtn) {
            activeBtn.classList.add('border-b-2', 'border-blue-500', 'text-blue-600');
            activeBtn.classList.remove('text-gray-500');
        }
        
        // İçerikleri göster/gizle
        document.querySelectorAll(`#${section}-tr, #${section}-en, #${section}-de, #${section}-ru, #${section}-ar, #${section}-it, #${section}-fr`).forEach(content => {
            content.classList.add('hidden');
        });
        
        const activeContent = document.getElementById(`${section}-${lang}`);
        if (activeContent) {
            activeContent.classList.remove('hidden');
        }
    }
    </script>
</body>
</html>