<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../lib/SettingsRepository.php';

$pdo = $GLOBALS['pdo'];
$settingsRepo = new App\Lib\SettingsRepository($pdo);
$message = '';
$message_type = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Token kontrolü (basit versiyon)
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        $message = 'Güvenlik hatası! Lütfen tekrar deneyin.';
        $message_type = 'error';
    } else {
        $settings_data = $_POST['settings'] ?? [];
        
        // Checkbox'lar için değer kontrolü
        $settings_data['header_transparent'] = $settings_data['header_transparent'] ?? 0;
        $settings_data['footer_transparent'] = $settings_data['footer_transparent'] ?? 0;
        $settings_data['reservation_bar_active'] = $settings_data['reservation_bar_active'] ?? 0;
        $settings_data['reservation_bar_transparent'] = $settings_data['reservation_bar_transparent'] ?? 0;

        // Logo yükleme
        if (isset($_FILES['site_logo']) && $_FILES['site_logo']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = __DIR__ . '/../uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $file_type = $_FILES['site_logo']['type'];
            
            if (in_array($file_type, $allowed_types)) {
                $file_extension = pathinfo($_FILES['site_logo']['name'], PATHINFO_EXTENSION);
                $new_filename = 'logo_' . time() . '.' . $file_extension;
                $upload_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($_FILES['site_logo']['tmp_name'], $upload_path)) {
                    // Eski logoyu sil
                    $current_logo = $settingsRepo->getSetting('site_logo');
                    if ($current_logo && file_exists($upload_dir . $current_logo)) {
                        @unlink($upload_dir . $current_logo);
                    }
                    $settings_data['site_logo'] = $new_filename;
                }
            }
        }

        // Ayarları güncelle
        if ($settingsRepo->updateSettings($settings_data)) {
            $message = 'Ayarlar başarıyla güncellendi.';
            $message_type = 'success';
        } else {
            $message = 'Ayarlar güncellenirken bir hata oluştu.';
            $message_type = 'error';
        }
    }
}

// CSRF token oluştur
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

$settings = $settingsRepo->getAllSettings();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Ayarları</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>.sidebar-link.active { background-color: #1D4ED8; }</style>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
        
        <div class="flex-1 p-10">
            <h1 class="text-3xl font-bold text-gray-800 mb-8">
                <i class="fas fa-cog text-blue-600 mr-3"></i>Site Ayarları
            </h1>
            
            <?php if ($message): ?>
            <div class="p-4 mb-6 rounded-lg <?php echo $message_type === 'success' ? 'bg-green-100 text-green-800 border-l-4 border-green-500' : 'bg-red-100 text-red-800 border-l-4 border-red-500'; ?>">
                <div class="flex items-center">
                    <i class="fas <?php echo $message_type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?> mr-3"></i>
                    <?php echo htmlspecialchars($message); ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="bg-white p-8 rounded-lg shadow-lg">
                <form method="POST" enctype="multipart/form-data" class="space-y-8">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                    <!-- GENEL SİTE VE HEADER AYARLARI -->
                    <div class="border-b pb-8">
                        <h2 class="text-2xl font-semibold mb-6 text-gray-700 flex items-center">
                            <i class="fas fa-globe text-blue-600 mr-3"></i>Genel Site ve Header Ayarları
                        </h2>
                        <div class="space-y-5">
                            <div>
                                <label for="site_name" class="block text-gray-700 font-bold mb-2">Otel Adı</label>
                                <input type="text" id="site_name" name="settings[site_name]" 
                                       value="<?php echo htmlspecialchars($settings['site_name'] ?? 'Otel Adı'); ?>" 
                                       class="w-full p-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                            </div>
                            
                            <div>
                                <label for="site_logo" class="block text-gray-700 font-bold mb-2">Site Logosu</label>
                                <?php if (!empty($settings['site_logo'])): ?>
                                <div class="mb-3">
                                    <img src="<?php echo BASE_URL . '/uploads/' . htmlspecialchars($settings['site_logo']); ?>" 
                                         alt="Mevcut Logo" class="h-16 bg-gray-200 p-2 rounded border-2 border-gray-300">
                                    <p class="text-sm text-gray-500 mt-1">Mevcut logo</p>
                                </div>
                                <?php endif; ?>
                                <input type="file" id="site_logo" name="site_logo" accept="image/*"
                                       class="w-full text-sm text-gray-500 file:mr-4 file:py-3 file:px-6 file:rounded-lg file:border-0 file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label for="header_bg_color" class="block text-gray-700 font-bold mb-2">Header Arka Plan Rengi</label>
                                    <input type="color" id="header_bg_color" name="settings[header_bg_color]" 
                                           value="<?php echo htmlspecialchars($settings['header_bg_color'] ?? '#374151'); ?>" 
                                           class="w-full h-12 p-1 border-2 border-gray-300 rounded-lg cursor-pointer">
                                </div>
                                
                                <div class="flex items-end">
                                    <label class="flex items-center cursor-pointer">
                                        <input type="checkbox" name="settings[header_transparent]" value="1" 
                                               <?php echo !empty($settings['header_transparent']) ? 'checked' : ''; ?> 
                                               class="form-checkbox h-6 w-6 text-blue-600 rounded">
                                        <span class="ml-3 text-gray-700 font-medium">Header Arka Planı Şeffaf Olsun</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- REZERVASYON MODÜLÜ AYARLARI -->
                    <div class="border-b pb-8">
                        <h2 class="text-2xl font-semibold mb-6 text-gray-700 flex items-center">
                            <i class="fas fa-calendar-check text-green-600 mr-3"></i>Rezervasyon Modülü Ayarları
                        </h2>
                        <div class="space-y-5">
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" name="settings[reservation_bar_active]" value="1" 
                                           <?php echo !empty($settings['reservation_bar_active']) ? 'checked' : ''; ?> 
                                           class="form-checkbox h-6 w-6 text-blue-600 rounded">
                                    <span class="ml-3 text-gray-900 font-bold text-lg">Rezervasyon Modülü Aktif</span>
                                </label>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label for="reservation_bar_bg_color" class="block text-gray-700 font-bold mb-2">Arka Plan Rengi</label>
                                    <input type="color" id="reservation_bar_bg_color" name="settings[reservation_bar_bg_color]" 
                                           value="<?php echo htmlspecialchars($settings['reservation_bar_bg_color'] ?? '#4a5568'); ?>" 
                                           class="w-full h-12 p-1 border-2 border-gray-300 rounded-lg cursor-pointer">
                                </div>
                                
                                <div>
                                    <label for="reservation_bar_text_color" class="block text-gray-700 font-bold mb-2">Yazı Rengi</label>
                                    <input type="color" id="reservation_bar_text_color" name="settings[reservation_bar_text_color]" 
                                           value="<?php echo htmlspecialchars($settings['reservation_bar_text_color'] ?? '#ffffff'); ?>" 
                                           class="w-full h-12 p-1 border-2 border-gray-300 rounded-lg cursor-pointer">
                                </div>
                            </div>
                            
                            <div>
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" name="settings[reservation_bar_transparent]" value="1" 
                                           <?php echo !empty($settings['reservation_bar_transparent']) ? 'checked' : ''; ?> 
                                           class="form-checkbox h-6 w-6 text-blue-600 rounded">
                                    <span class="ml-3 text-gray-700 font-medium">Arka Plan Şeffaf Olsun</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- İLETİŞİM VE FOOTER AYARLARI -->
                    <div class="border-b pb-8">
                        <h2 class="text-2xl font-semibold mb-6 text-gray-700 flex items-center">
                            <i class="fas fa-address-book text-purple-600 mr-3"></i>İletişim ve Footer Ayarları
                        </h2>
                        <div class="space-y-5">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label for="footer_bg_color" class="block text-gray-700 font-bold mb-2">Footer Arka Plan Rengi</label>
                                    <input type="color" id="footer_bg_color" name="settings[footer_bg_color]" 
                                           value="<?php echo htmlspecialchars($settings['footer_bg_color'] ?? '#1e2d3b'); ?>" 
                                           class="w-full h-12 p-1 border-2 border-gray-300 rounded-lg cursor-pointer">
                                </div>
                                
                                <div class="flex items-end">
                                    <label class="flex items-center cursor-pointer">
                                        <input type="checkbox" name="settings[footer_transparent]" value="1" 
                                               <?php echo !empty($settings['footer_transparent']) ? 'checked' : ''; ?> 
                                               class="form-checkbox h-6 w-6 text-blue-600 rounded">
                                        <span class="ml-3 text-gray-700 font-medium">Footer Arka Planı Şeffaf Olsun</span>
                                    </label>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label for="contact_phone" class="block text-gray-700 font-bold mb-2">İletişim Telefonu</label>
                                    <input type="text" id="contact_phone" name="settings[contact_phone]" 
                                           value="<?php echo htmlspecialchars($settings['contact_phone'] ?? ''); ?>" 
                                           class="w-full p-3 border-2 border-gray-300 rounded-lg focus:border-blue-500"
                                           placeholder="+90 (212) 555 12 34">
                                </div>
                                
                                <div>
                                    <label for="whatsapp_number" class="block text-gray-700 font-bold mb-2">WhatsApp Numarası</label>
                                    <input type="text" id="whatsapp_number" name="settings[whatsapp_number]" 
                                           value="<?php echo htmlspecialchars($settings['whatsapp_number'] ?? ''); ?>" 
                                           class="w-full p-3 border-2 border-gray-300 rounded-lg focus:border-blue-500"
                                           placeholder="905551234567">
                                </div>
                            </div>
                            
                            <div>
                                <label for="contact_email" class="block text-gray-700 font-bold mb-2">İletişim E-postası</label>
                                <input type="email" id="contact_email" name="settings[contact_email]" 
                                       value="<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>" 
                                       class="w-full p-3 border-2 border-gray-300 rounded-lg focus:border-blue-500"
                                       placeholder="info@hotel.com">
                            </div>
                            
                            <div>
                                <label for="contact_address" class="block text-gray-700 font-bold mb-2">Adres</label>
                                <textarea id="contact_address" name="settings[contact_address]" rows="3" 
                                          class="w-full p-3 border-2 border-gray-300 rounded-lg focus:border-blue-500"
                                          placeholder="İstanbul, Türkiye"><?php echo htmlspecialchars($settings['contact_address'] ?? ''); ?></textarea>
                            </div>
                            
                            <div>
                                <label for="contact_map_iframe" class="block text-gray-700 font-bold mb-2">Google Harita Gömme Kodu</label>
                                <textarea id="contact_map_iframe" name="settings[contact_map_iframe]" rows="4" 
                                          class="w-full p-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 font-mono text-sm"
                                          placeholder="<iframe src=...></iframe>"><?php echo htmlspecialchars($settings['contact_map_iframe'] ?? ''); ?></textarea>
                                <p class="text-sm text-gray-500 mt-1">Google Maps'ten "Haritayı Göm" kodunu buraya yapıştırın</p>
                            </div>
                            
                            <div>
                                <label for="footer_html" class="block text-gray-700 font-bold mb-2">Footer Özel HTML</label>
                                <textarea id="footer_html" name="settings[footer_html]" rows="4" 
                                          class="w-full p-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 font-mono text-sm"
                                          placeholder="<div>Özel içerik</div>"><?php echo htmlspecialchars($settings['footer_html'] ?? ''); ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- SOSYAL MEDYA -->
                    <div class="border-b pb-8">
                        <h2 class="text-2xl font-semibold mb-6 text-gray-700 flex items-center">
                            <i class="fas fa-share-alt text-pink-600 mr-3"></i>Sosyal Medya Linkleri
                        </h2>
                        <div class="space-y-5">
                            <div>
                                <label for="social_facebook" class="block text-gray-700 font-bold mb-2">
                                    <i class="fab fa-facebook text-blue-600 mr-2"></i>Facebook Linki
                                </label>
                                <input type="url" id="social_facebook" name="settings[social_facebook]" 
                                       value="<?php echo htmlspecialchars($settings['social_facebook'] ?? ''); ?>" 
                                       class="w-full p-3 border-2 border-gray-300 rounded-lg focus:border-blue-500"
                                       placeholder="https://facebook.com/oteladi">
                            </div>
                            
                            <div>
                                <label for="social_instagram" class="block text-gray-700 font-bold mb-2">
                                    <i class="fab fa-instagram text-pink-600 mr-2"></i>Instagram Linki
                                </label>
                                <input type="url" id="social_instagram" name="settings[social_instagram]" 
                                       value="<?php echo htmlspecialchars($settings['social_instagram'] ?? ''); ?>" 
                                       class="w-full p-3 border-2 border-gray-300 rounded-lg focus:border-blue-500"
                                       placeholder="https://instagram.com/oteladi">
                            </div>
                            
                            <div>
                                <label for="social_twitter" class="block text-gray-700 font-bold mb-2">
                                    <i class="fab fa-twitter text-blue-400 mr-2"></i>Twitter (X) Linki
                                </label>
                                <input type="url" id="social_twitter" name="settings[social_twitter]" 
                                       value="<?php echo htmlspecialchars($settings['social_twitter'] ?? ''); ?>" 
                                       class="w-full p-3 border-2 border-gray-300 rounded-lg focus:border-blue-500"
                                       placeholder="https://twitter.com/oteladi">
                            </div>
                        </div>
                    </div>

                    <!-- ANALYTICS -->
                    <div class="border-b pb-8">
                        <h2 class="text-2xl font-semibold mb-6 text-gray-700 flex items-center">
                            <i class="fas fa-chart-line text-orange-600 mr-3"></i>Analytics / Tag Manager
                        </h2>
                        <div class="space-y-5">
                            <div>
                                <label for="analytics_head" class="block text-gray-700 font-bold mb-2">
                                    Analytics/Tag Manager (Head içine)
                                </label>
                                <textarea id="analytics_head" name="settings[analytics_head]" rows="5" 
                                          class="w-full p-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 font-mono text-sm"
                                          placeholder="<!-- Google Tag Manager -->"><?php echo htmlspecialchars($settings['analytics_head'] ?? ''); ?></textarea>
                                <p class="text-sm text-gray-500 mt-1">Google Analytics, Google Tag Manager gibi kodları buraya ekleyin</p>
                            </div>
                            
                            <div>
                                <label for="analytics_body" class="block text-gray-700 font-bold mb-2">
                                    Analytics/Tag Manager (Body başına)
                                </label>
                                <textarea id="analytics_body" name="settings[analytics_body]" rows="5" 
                                          class="w-full p-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 font-mono text-sm"
                                          placeholder="<!-- Google Tag Manager (noscript) -->"><?php echo htmlspecialchars($settings['analytics_body'] ?? ''); ?></textarea>
                                <p class="text-sm text-gray-500 mt-1">Body etiketinin hemen altına eklenecek kodlar</p>
                            </div>
                        </div>
                    </div>

                    <!-- KAYDET BUTONU -->
                    <div class="flex justify-end pt-6">
                        <button type="submit" 
                                class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold py-4 px-10 rounded-lg text-lg shadow-lg transition duration-200 flex items-center">
                            <i class="fas fa-save mr-3"></i>
                            Tüm Ayarları Kaydet
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>