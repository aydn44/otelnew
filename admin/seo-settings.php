<?php
require_once 'auth_check.php';
require_once '../config.php';
require_once '../lib/SEORepository.php';

$seoRepo = new \App\Lib\SEORepository($pdo);

$message = '';
$error = '';

// Form gönderildiğinde
if ($_POST) {
    $page = $_POST['page'] ?? 'default';
    $language = $_POST['language'] ?? 'tr';
    
    $data = [
        'title' => $_POST['title'] ?? '',
        'meta_description' => $_POST['meta_description'] ?? '',
        'meta_keywords' => $_POST['meta_keywords'] ?? '',
        'og_title' => $_POST['og_title'] ?? '',
        'og_description' => $_POST['og_description'] ?? '',
        'og_image' => $_POST['og_image'] ?? ''
    ];
    
    if ($seoRepo->updateSEOSettings($page, $language, $data)) {
        $message = 'SEO ayarları başarıyla güncellendi!';
    } else {
        $error = 'SEO ayarları güncellenirken bir hata oluştu!';
    }
}

// Mevcut ayarları getir
$current_page = $_GET['page'] ?? 'default';
$current_language = $_GET['language'] ?? 'tr';
$current_settings = $seoRepo->getSEOSettings($current_page, $current_language);

// Tüm SEO ayarlarını listele
$all_settings = $seoRepo->getAllSEOSettings();

$pages = [
    'default' => 'Varsayılan',
    'anasayfa' => 'Ana Sayfa',
    'hizmetler' => 'Hizmetler',
    'galeri' => 'Galeri',
    'etkinlikler' => 'Etkinlikler',
    'iletisim' => 'İletişim',
    'rezervasyon' => 'Rezervasyon'
];

$languages = [
    'tr' => 'Türkçe',
    'en' => 'English',
    'de' => 'Deutsch',
    'fr' => 'Français',
    'it' => 'Italiano'
];
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEO Ayarları - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex">
        <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
        
        <div class="flex-1 p-8">
            <div class="max-w-6xl mx-auto">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h1 class="text-2xl font-bold mb-6">
                        <i class="fas fa-search mr-2"></i>SEO Ayarları
                    </h1>

                    <?php if ($message): ?>
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <!-- Sayfa ve Dil Seçimi -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                        <h3 class="text-lg font-semibold mb-4">Düzenlenecek Sayfa ve Dil Seçin</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Sayfa</label>
                                <select id="pageSelect" class="w-full p-2 border border-gray-300 rounded-md">
                                    <?php foreach ($pages as $key => $name): ?>
                                        <option value="<?php echo $key; ?>" <?php echo $current_page === $key ? 'selected' : ''; ?>>
                                            <?php echo $name; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Dil</label>
                                <select id="languageSelect" class="w-full p-2 border border-gray-300 rounded-md">
                                    <?php foreach ($languages as $key => $name): ?>
                                        <option value="<?php echo $key; ?>" <?php echo $current_language === $key ? 'selected' : ''; ?>>
                                            <?php echo $name; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <button onclick="loadSettings()" class="mt-4 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                            <i class="fas fa-sync mr-2"></i>Ayarları Yükle
                        </button>
                    </div>

                    <!-- SEO Form -->
                    <form method="POST" class="space-y-6">
                        <input type="hidden" name="page" value="<?php echo htmlspecialchars($current_page); ?>">
                        <input type="hidden" name="language" value="<?php echo htmlspecialchars($current_language); ?>">

                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-heading mr-2"></i>Sayfa Başlığı (Title)
                                </label>
                                <input type="text" name="title" 
                                       value="<?php echo htmlspecialchars($current_settings['title'] ?? ''); ?>"
                                       class="w-full p-3 border border-gray-300 rounded-md"
                                       placeholder="Sayfa başlığını girin...">
                                <p class="text-sm text-gray-500 mt-1">Tarayıcı sekmesinde görünecek başlık (50-60 karakter önerilir)</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-align-left mr-2"></i>Meta Açıklama (Description)
                                </label>
                                <textarea name="meta_description" rows="3"
                                          class="w-full p-3 border border-gray-300 rounded-md"
                                          placeholder="Sayfa açıklamasını girin..."><?php echo htmlspecialchars($current_settings['meta_description'] ?? ''); ?></textarea>
                                <p class="text-sm text-gray-500 mt-1">Arama sonuçlarında görünecek açıklama (150-160 karakter önerilir)</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-tags mr-2"></i>Anahtar Kelimeler (Keywords)
                                </label>
                                <input type="text" name="meta_keywords"
                                       value="<?php echo htmlspecialchars($current_settings['meta_keywords'] ?? ''); ?>"
                                       class="w-full p-3 border border-gray-300 rounded-md"
                                       placeholder="anahtar, kelime, virgül, ile, ayırın">
                                <p class="text-sm text-gray-500 mt-1">Virgül ile ayırarak anahtar kelimeleri girin</p>
                            </div>

                            <div class="border-t pt-6">
                                <h3 class="text-lg font-semibold mb-4">
                                    <i class="fab fa-facebook mr-2"></i>Open Graph (Sosyal Medya) Ayarları
                                </h3>
                                
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">OG Başlık</label>
                                        <input type="text" name="og_title"
                                               value="<?php echo htmlspecialchars($current_settings['og_title'] ?? ''); ?>"
                                               class="w-full p-3 border border-gray-300 rounded-md"
                                               placeholder="Sosyal medyada görünecek başlık">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">OG Açıklama</label>
                                        <textarea name="og_description" rows="2"
                                                  class="w-full p-3 border border-gray-300 rounded-md"
                                                  placeholder="Sosyal medyada görünecek açıklama"><?php echo htmlspecialchars($current_settings['og_description'] ?? ''); ?></textarea>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">OG Resim URL</label>
                                        <input type="url" name="og_image"
                                               value="<?php echo htmlspecialchars($current_settings['og_image'] ?? ''); ?>"
                                               class="w-full p-3 border border-gray-300 rounded-md"
                                               placeholder="https://example.com/image.jpg">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end space-x-4">
                            <button type="submit" class="bg-green-500 text-white px-6 py-3 rounded-md hover:bg-green-600">
                                <i class="fas fa-save mr-2"></i>Kaydet
                            </button>
                        </div>
                    </form>

                    <!-- Mevcut Ayarlar Listesi -->
                    <div class="mt-8 border-t pt-6">
                        <h3 class="text-lg font-semibold mb-4">
                            <i class="fas fa-list mr-2"></i>Mevcut SEO Ayarları
                        </h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border border-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left">Sayfa</th>
                                        <th class="px-4 py-2 text-left">Dil</th>
                                        <th class="px-4 py-2 text-left">Başlık</th>
                                        <th class="px-4 py-2 text-left">İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($all_settings as $setting): ?>
                                        <tr class="border-t">
                                            <td class="px-4 py-2"><?php echo $pages[$setting['page_name']] ?? $setting['page_name']; ?></td>
                                            <td class="px-4 py-2"><?php echo $languages[$setting['language_code']] ?? $setting['language_code']; ?></td>
                                            <td class="px-4 py-2"><?php echo htmlspecialchars(substr($setting['title'], 0, 50)) . (strlen($setting['title']) > 50 ? '...' : ''); ?></td>
                                            <td class="px-4 py-2">
                                                <a href="?page=<?php echo $setting['page_name']; ?>&language=<?php echo $setting['language_code']; ?>" 
                                                   class="text-blue-500 hover:text-blue-700">
                                                    <i class="fas fa-edit"></i> Düzenle
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function loadSettings() {
            const page = document.getElementById('pageSelect').value;
            const language = document.getElementById('languageSelect').value;
            window.location.href = `?page=${page}&language=${language}`;
        }

        // Sayfa ve dil değiştiğinde otomatik yükle
        document.getElementById('pageSelect').addEventListener('change', loadSettings);
        document.getElementById('languageSelect').addEventListener('change', loadSettings);
    </script>
</body>
</html>