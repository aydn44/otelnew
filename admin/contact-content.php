/* ============================================
   1. YENİ DOSYA: admin/contact-content.php
   DÜZELTİLMİŞ VERSİYON
   ============================================ */

<?php
// admin/contact-content.php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../lib/PageRepository.php';

$pdo = $GLOBALS['pdo'];
$pageRepo = new App\Lib\PageRepository($pdo);

// Dil listesi
$languages = [
    'tr' => ['name' => 'Türkçe', 'flag' => '🇹🇷'],
    'en' => ['name' => 'English', 'flag' => '🇬🇧'],
    'de' => ['name' => 'Deutsch', 'flag' => '🇩🇪'],
    'ru' => ['name' => 'Русский', 'flag' => '🇷🇺'],
    'ar' => ['name' => 'العربية', 'flag' => '🇸🇦'],
    'it' => ['name' => 'Italiano', 'flag' => '🇮🇹'],
    'fr' => ['name' => 'Français', 'flag' => '🇫🇷']
];

$success = '';
$error = '';

// İletişim sayfasını slug'a göre bul
$stmt = $pdo->prepare("SELECT id FROM pages WHERE slug IN ('iletisim', 'contact') LIMIT 1");
$stmt->execute();
$page_id_result = $stmt->fetch(PDO::FETCH_ASSOC);

$contact_page = null;
if ($page_id_result) {
    $contact_page = $pageRepo->getPageById($page_id_result['id']);
}

if (!$contact_page) {
    // İletişim sayfası yoksa oluştur
    $contact_page_id = $pageRepo->createPage([
        'slug' => 'iletisim',
        'is_published' => 1,
        'is_in_menu' => 1,
        'menu_order' => 99,
        'background_type' => 'none',
        'background_value' => '',
        'translations' => [
            'tr' => [
                'title' => 'İletişim',
                'content' => '<p class="text-center text-gray-600 mb-12">Bizimle iletişime geçin.</p>'
            ],
            'en' => [
                'title' => 'Contact',
                'content' => '<p class="text-center text-gray-600 mb-12">Get in touch with us.</p>'
            ],
            'de' => [
                'title' => 'Kontakt',
                'content' => '<p class="text-center text-gray-600 mb-12">Kontaktieren Sie uns.</p>'
            ],
            'ru' => [
                'title' => 'Контакт',
                'content' => '<p class="text-center text-gray-600 mb-12">Свяжитесь с нами.</p>'
            ],
            'ar' => [
                'title' => 'اتصل',
                'content' => '<p class="text-center text-gray-600 mb-12">تواصل معنا.</p>'
            ],
            'it' => [
                'title' => 'Contatto',
                'content' => '<p class="text-center text-gray-600 mb-12">Contattaci.</p>'
            ],
            'fr' => [
                'title' => 'Contact',
                'content' => '<p class="text-center text-gray-600 mb-12">Contactez-nous.</p>'
            ]
        ]
    ]);
    
    $contact_page = $pageRepo->getPageById($contact_page_id);
}

// Form gönderimi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Çevirileri topla
        $translations = [];
        foreach ($languages as $lang_code => $lang_info) {
            $title = $_POST["title_{$lang_code}"] ?? '';
            $content = $_POST["content_{$lang_code}"] ?? '';
            
            if (!empty($title)) {
                $translations[$lang_code] = [
                    'title' => $title,
                    'content' => $content
                ];
            }
        }
        
        // Güncelleme verisi
        $update_data = [
            'slug' => $contact_page['slug'],
            'is_published' => $contact_page['is_published'],
            'is_in_menu' => $contact_page['is_in_menu'],
            'menu_order' => $contact_page['menu_order'],
            'background_type' => $contact_page['background_type'],
            'background_value' => $contact_page['background_value'],
            'translations' => $translations
        ];
        
        if ($pageRepo->updatePage($contact_page['id'], $update_data)) {
            $success = 'İletişim sayfası içeriği başarıyla güncellendi!';
            // Sayfayı yeniden yükle
            $contact_page = $pageRepo->getPageById($contact_page['id']);
        } else {
            $error = 'Güncelleme sırasında bir hata oluştu.';
        }
    } catch (Exception $e) {
        $error = 'Güncelleme sırasında hata: ' . $e->getMessage();
    }
}

$userName = $_SESSION['user_name'] ?? 'Yönetici';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <title>İletişim Sayfası İçerik Düzenleyici</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js"></script>
    <style>.sidebar-link.active { background-color: #1D4ED8; }</style>
</head>
<body class="bg-gray-200">
    <div class="flex min-h-screen">
        <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
        
        <div class="flex-1 p-10">
            <div class="container mx-auto">
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <!-- Başlık -->
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-3xl font-bold text-gray-800">
                            <i class="fas fa-envelope mr-2 text-blue-600"></i>
                            İletişim Sayfası İçerik Düzenleyici
                        </h1>
                        <a href="site-settings.php" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">
                            <i class="fas fa-cog mr-2"></i>
                            SMTP ve Harita Ayarları
                        </a>
                    </div>

                    <!-- Bilgilendirme -->
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
                        <div class="flex items-start">
                            <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                            <div>
                                <p class="text-blue-800 font-semibold">Bu sayfa hakkında:</p>
                                <ul class="text-blue-700 text-sm mt-2 space-y-1">
                                    <li>• <strong>İletişim sayfası SABİTTİR</strong> - Silinemez, slug değiştirilemez</li>
                                    <li>• Sayfa içerikleri (başlık, açıklama metni) burada düzenlenir</li>
                                    <li>• <strong>SMTP ayarları, telefon, e-posta, adres ve harita</strong> için → <a href="site-settings.php" class="underline font-semibold">Site Ayarları</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <?php if ($success): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        <i class="fas fa-check-circle mr-2"></i><?php echo $success; ?>
                    </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
                    </div>
                    <?php endif; ?>

                    <!-- Form -->
                    <form method="POST" class="space-y-6">
                        <!-- Dil Sekmeleri -->
                        <div class="border-b border-gray-200">
                            <nav class="flex space-x-2 overflow-x-auto">
                                <?php foreach ($languages as $lang_code => $lang_info): ?>
                                <button type="button" 
                                        onclick="switchLangTab('<?php echo $lang_code; ?>')"
                                        class="lang-tab px-6 py-3 font-medium text-gray-600 hover:text-gray-800 hover:border-gray-300 border-b-2 border-transparent whitespace-nowrap transition"
                                        data-lang="<?php echo $lang_code; ?>">
                                    <span class="text-2xl mr-2"><?php echo $lang_info['flag']; ?></span>
                                    <?php echo $lang_info['name']; ?>
                                </button>
                                <?php endforeach; ?>
                            </nav>
                        </div>

                        <!-- Dil İçerikleri -->
                        <?php foreach ($languages as $lang_code => $lang_info): ?>
                        <div class="lang-content hidden" data-lang="<?php echo $lang_code; ?>">
                            <div class="bg-gray-50 p-6 rounded-lg space-y-4">
                                <h3 class="text-xl font-bold text-gray-700 mb-4">
                                    <span class="text-3xl mr-2"><?php echo $lang_info['flag']; ?></span>
                                    <?php echo $lang_info['name']; ?> İçerik
                                </h3>

                                <!-- Başlık -->
                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">
                                        Sayfa Başlığı <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" 
                                           name="title_<?php echo $lang_code; ?>" 
                                           value="<?php echo htmlspecialchars($contact_page['translations'][$lang_code]['title'] ?? ''); ?>"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                           placeholder="<?php echo $lang_code === 'tr' ? 'İletişim' : 'Contact'; ?>"
                                           required>
                                    <p class="text-sm text-gray-500 mt-1">Bu başlık menüde ve sayfa başlığında görünür</p>
                                </div>

                                <!-- İçerik -->
                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">
                                        Sayfa Açıklama Metni
                                    </label>
                                    <textarea id="content_<?php echo $lang_code; ?>" 
                                              name="content_<?php echo $lang_code; ?>" 
                                              rows="6"
                                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent tinymce-editor"><?php echo htmlspecialchars($contact_page['translations'][$lang_code]['content'] ?? ''); ?></textarea>
                                    <p class="text-sm text-gray-500 mt-1">İletişim formu üstünde gösterilecek açıklama metni</p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>

                        <!-- Kaydet Butonu -->
                        <div class="flex justify-end space-x-3 pt-4 border-t">
                            <a href="dashboard.php" class="px-6 py-3 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                                <i class="fas fa-times mr-2"></i>İptal
                            </a>
                            <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                <i class="fas fa-save mr-2"></i>Değişiklikleri Kaydet
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- TinyMCE ve JavaScript -->
    <script>
    // Dil sekmesi değiştirme
    function switchLangTab(langCode) {
        // Tüm sekmeleri gizle
        document.querySelectorAll('.lang-tab').forEach(tab => {
            tab.classList.remove('border-blue-500', 'text-blue-600');
            tab.classList.add('border-transparent', 'text-gray-600');
        });
        document.querySelectorAll('.lang-content').forEach(content => {
            content.classList.add('hidden');
        });
        
        // Seçili sekmeyi göster
        const activeTab = document.querySelector(`.lang-tab[data-lang="${langCode}"]`);
        const activeContent = document.querySelector(`.lang-content[data-lang="${langCode}"]`);
        
        activeTab.classList.remove('border-transparent', 'text-gray-600');
        activeTab.classList.add('border-blue-500', 'text-blue-600');
        activeContent.classList.remove('hidden');
    }

    // Sayfa yüklendiğinde Türkçe sekmesini aç
    document.addEventListener('DOMContentLoaded', function() {
        switchLangTab('tr');
        
        // TinyMCE başlat
        tinymce.init({
            selector: '.tinymce-editor',
            height: 300,
            menubar: false,
            plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table code help wordcount',
            toolbar: 'undo redo | formatselect | bold italic forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
            content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; font-size: 14px; }',
            language: 'tr_TR'
        });
    });
    </script>
</body>
</html>