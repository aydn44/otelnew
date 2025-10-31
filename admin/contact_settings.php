<?php
// admin/contact_settings.php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../lib/SettingsRepository.php';
require_once __DIR__ . '/../lib/PageRepository.php';

$pdo = $GLOBALS['pdo'];
$settingsRepo = new App\Lib\SettingsRepository($pdo);
$pageRepo = new App\Lib\PageRepository($pdo);

$success_message = '';
$error_message = '';

// Form gönderildiğinde
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contact_phone = trim($_POST['contact_phone'] ?? '');
    $contact_email = trim($_POST['contact_email'] ?? '');
    $contact_address = trim($_POST['contact_address'] ?? '');
    $whatsapp_number = trim($_POST['whatsapp_number'] ?? '');
    $contact_map_iframe = trim($_POST['contact_map_iframe'] ?? '');
    
    // Validation
    if (empty($contact_email) || !filter_var($contact_email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Geçerli bir e-posta adresi giriniz.";
    } else {
        try {
            // Ayarları güncelle
            $settingsRepo->updateSetting('contact_phone', $contact_phone);
            $settingsRepo->updateSetting('contact_email', $contact_email);
            $settingsRepo->updateSetting('contact_address', $contact_address);
            $settingsRepo->updateSetting('whatsapp_number', $whatsapp_number);
            $settingsRepo->updateSetting('contact_map_iframe', $contact_map_iframe);
            
            $success_message = "İletişim ayarları başarıyla güncellendi!";
        } catch (\Exception $e) {
            $error_message = "Ayarlar güncellenirken bir hata oluştu: " . $e->getMessage();
        }
    }
}

// Mevcut ayarları çek
$contact_settings = $settingsRepo->getContactSettings();
$menu_pages = $pageRepo->getMenuPages();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İletişim Ayarları</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>.sidebar-link.active { background-color: #1D4ED8; }</style>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
        
        <div class="flex-1 p-10">
            <div class="max-w-4xl mx-auto">
                <h1 class="text-3xl font-bold text-gray-800 mb-8">
                    <i class="fas fa-phone-alt text-blue-600 mr-3"></i>İletişim Ayarları
                </h1>

                <?php if ($success_message): ?>
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded" role="alert">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-3"></i>
                            <p><?php echo htmlspecialchars($success_message); ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded" role="alert">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle mr-3"></i>
                            <p><?php echo htmlspecialchars($error_message); ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="POST" class="bg-white rounded-lg shadow-lg p-8 space-y-6">
                    
                    <!-- Telefon Numarası -->
                    <div>
                        <label for="contact_phone" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-phone text-blue-600 mr-2"></i>Telefon Numarası
                        </label>
                        <input type="text" 
                               id="contact_phone" 
                               name="contact_phone" 
                               value="<?php echo htmlspecialchars($contact_settings['contact_phone'] ?? ''); ?>" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="+90 (212) 555 12 34">
                        <p class="text-sm text-gray-500 mt-1">Format: +90 (212) 555 12 34</p>
                    </div>

                    <!-- E-posta Adresi -->
                    <div>
                        <label for="contact_email" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-envelope text-blue-600 mr-2"></i>E-posta Adresi *
                        </label>
                        <input type="email" 
                               id="contact_email" 
                               name="contact_email" 
                               value="<?php echo htmlspecialchars($contact_settings['contact_email'] ?? ''); ?>" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="info@hotel.com"
                               required>
                    </div>

                    <!-- WhatsApp Numarası -->
                    <div>
                        <label for="whatsapp_number" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fab fa-whatsapp text-green-600 mr-2"></i>WhatsApp Numarası
                        </label>
                        <input type="text" 
                               id="whatsapp_number" 
                               name="whatsapp_number" 
                               value="<?php echo htmlspecialchars($contact_settings['whatsapp_number'] ?? ''); ?>" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="+905551234567">
                        <p class="text-sm text-gray-500 mt-1">Sadece rakamlar ve + işareti (örn: +905551234567)</p>
                    </div>

                    <!-- Adres -->
                    <div>
                        <label for="contact_address" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-map-marker-alt text-red-600 mr-2"></i>Adres
                        </label>
                        <textarea id="contact_address" 
                                  name="contact_address" 
                                  rows="3" 
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="İstanbul, Türkiye"><?php echo htmlspecialchars($contact_settings['contact_address'] ?? ''); ?></textarea>
                    </div>

                    <!-- Google Maps Iframe -->
                    <div>
                        <label for="contact_map_iframe" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-map text-purple-600 mr-2"></i>Google Maps Embed Kodu
                        </label>
                        <textarea id="contact_map_iframe" 
                                  name="contact_map_iframe" 
                                  rows="4" 
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 font-mono text-sm"
                                  placeholder='<iframe src="https://www.google.com/maps/embed?..." width="600" height="450" ... ></iframe>'><?php echo htmlspecialchars($contact_settings['contact_map_iframe'] ?? ''); ?></textarea>
                        <p class="text-sm text-gray-500 mt-1">Google Maps'ten "Embed a map" kodunu buraya yapıştırın</p>
                    </div>

                    <!-- Kaydet Butonu -->
                    <div class="flex justify-end pt-6 border-t">
                        <button type="submit" 
                                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-8 rounded-lg transition duration-200 flex items-center">
                            <i class="fas fa-save mr-2"></i>
                            Değişiklikleri Kaydet
                        </button>
                    </div>
                </form>

                <!-- Yardım Kartı -->
                <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
                    <h3 class="font-semibold text-blue-900 mb-3 flex items-center">
                        <i class="fas fa-info-circle mr-2"></i>Nasıl Kullanılır?
                    </h3>
                    <ul class="space-y-2 text-sm text-blue-800">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-600 mr-2 mt-1"></i>
                            <span>Bu bilgiler web sitenizdeki iletişim sayfasında otomatik olarak görünecektir.</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-600 mr-2 mt-1"></i>
                            <span>WhatsApp numarasını uluslararası formatta giriniz (örn: +905551234567).</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-600 mr-2 mt-1"></i>
                            <span>Google Maps haritası için: Google Maps'te konumunuzu bulun → Paylaş → Haritayı Göm → Kodu kopyalayıp yapıştırın.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>
</html>