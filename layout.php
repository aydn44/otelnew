<?php
// Gerekli tüm ayarları $site_settings dizisinden alıp değişkenlere atıyoruz.
$site_name = $site_settings['site_name'] ?? 'Otel Adı';
$title = $data['title'] ?? 'Sayfa';

// Header Ayarları
$site_logo = $site_settings['site_logo'] ?? '';
$header_bg_color = $site_settings['header_bg_color'] ?? '#374151';
$header_transparent = !empty($site_settings['header_transparent']);
$header_style = $header_transparent ? 'background-color: transparent;' : 'background-color: ' . htmlspecialchars($header_bg_color) . ';';
$header_text_color_class = $header_transparent ? 'text-gray-800' : 'text-white';

// Rezervasyon Modülü Ayarları
$reservation_bar_active = !empty($site_settings['reservation_bar_active']);
$reservation_bar_bg_color = $site_settings['reservation_bar_bg_color'] ?? '#4a5568';
$reservation_bar_text_color = $site_settings['reservation_bar_text_color'] ?? '#ffffff';
$reservation_bar_transparent = !empty($site_settings['reservation_bar_transparent']);

// Şeffaf seçeneği işaretlendiğinde, daha garantili bir yöntem olan rgba(0,0,0,0) kullanıyoruz.
// Ayrıca stilin ezilmemesi için '!important' ekliyoruz.
$reservation_bar_style = $reservation_bar_transparent 
    ? 'background-color: rgba(0, 0, 0, 0) !important;' 
    : 'background-color: ' . htmlspecialchars($reservation_bar_bg_color) . ';';

// Footer Ayarları
$footer_bg_color = $site_settings['footer_bg_color'] ?? '#1e293b';
$footer_transparent = !empty($site_settings['footer_transparent']);
$footer_style = $footer_transparent ? 'background-color: transparent; color: #374151;' : 'background-color: ' . htmlspecialchars($footer_bg_color) . '; color: white;';
$contact_phone = $site_settings['contact_phone'] ?? '';
$contact_email = $site_settings['contact_email'] ?? '';
$contact_address = $site_settings['contact_address'] ?? '';
$social_facebook = $site_settings['social_facebook'] ?? '';
$social_instagram = $site_settings['social_instagram'] ?? '';
$social_twitter = $site_settings['social_twitter'] ?? '';
?>
<?php
// Modern header'ı include et
include __DIR__ . '/header_modern.php';
?>