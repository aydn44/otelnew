<?php
// Dil yönetimi helper'ı yükle
if (!class_exists('LanguageHelper')) {
    require_once __DIR__ . '/../helpers/LanguageHelper.php';
}
$langHelper = new LanguageHelper($pdo);
require_once __DIR__ . '/../lib/WidgetRenderer.php';
$widgetRenderer = new App\Lib\WidgetRenderer($pdo, $_GET['page'] ?? 'anasayfa', $langHelper->getCurrentLanguage());
$currentLang = $langHelper->getCurrentLanguage();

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
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($currentLang); ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($title) . ' - ' . htmlspecialchars($site_name); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    
    <?php echo App\Lib\WidgetRenderer::renderStyles(); ?>
    
    <style>
        /* Emoji bayraklar için font desteği */
        body {
            font-family: "Segoe UI", "Segoe UI Emoji", "Apple Color Emoji", "Noto Color Emoji", system-ui, -apple-system, BlinkMacSystemFont, Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        
        .nav-link { 
            text-transform: uppercase; 
            font-weight: 600; 
            letter-spacing: 0.05em; 
        }
        
        /* Widget ile çakışma olmasın diye z-index ayarları */
        header { z-index: 50; }
        .reservation-bar { z-index: 40; }
        footer { z-index: 10; }
        
        /* Mobil menü stilleri */
        .mobile-menu {
            transform: translateX(100%);
            transition: transform 0.3s ease-in-out;
        }
        
        .mobile-menu.show {
            transform: translateX(0);
        }
        
        /* Desktop menü gizle/göster */
        @media (max-width: 768px) {
            .desktop-nav {
                display: none !important;
            }
            .mobile-menu-btn {
                display: block !important;
            }
        }
        
        @media (min-width: 769px) {
            .mobile-menu-btn {
                display: none !important;
            }
        }
        
        /* RTL dil desteği (Arapça için) */
        html[lang="ar"] {
            direction: rtl;
        }
        
        html[lang="ar"] .reservation-bar form {
            direction: ltr;
        }
    </style>
</head>
<body class="bg-gray-100">
    <header class="p-4 shadow-lg sticky top-0 z-50 <?php echo $header_text_color_class;?>" style="<?php echo $header_style; ?>">
        <div class="container mx-auto flex justify-between items-center">
            <!-- Logo -->
            <a href="<?php echo BASE_URL; ?>/index.php?page=anasayfa" class="text-xl font-bold flex items-center">
                <?php if ($site_logo): ?>
                    <img src="<?php echo BASE_URL . '/uploads/' . htmlspecialchars($site_logo); ?>" alt="<?php echo htmlspecialchars($site_name); ?> Logosu" class="h-12 mr-3">
                <?php else: ?>
                    <span><?php echo htmlspecialchars($site_name); ?></span>
                <?php endif; ?>
            </a>
            
            <!-- Desktop Navigation -->
            <nav class="desktop-nav hidden md:flex space-x-4 items-center">
                <a href="<?php echo BASE_URL; ?>/index.php?page=anasayfa" class="hover:text-yellow-400 nav-link"><?php echo $langHelper->t('home'); ?></a>
                <?php foreach ($menu_pages as $page_link): ?>
                    <a href="<?php echo BASE_URL; ?>/index.php?page=<?php echo htmlspecialchars($page_link['slug']); ?>" class="hover:text-yellow-400 nav-link"><?php echo htmlspecialchars($page_link['title']); ?></a>
                <?php endforeach; ?>
                
                <!-- Dil Seçici -->
                <?php 
                if (file_exists(__DIR__ . '/language_selector.php')) {
                    include __DIR__ . '/language_selector.php'; 
                }
                ?>
            </nav>
            
            <!-- Mobile Menu Button -->
            <div class="flex items-center space-x-3">
                <button id="mobileMenuBtn" class="mobile-menu-btn md:hidden text-2xl focus:outline-none">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobileMenu" class="mobile-menu fixed top-0 right-0 w-full h-full bg-gray-900 bg-opacity-95 z-50 md:hidden">
            <div class="flex justify-end p-4">
                <button id="closeMobileMenu" class="text-white text-3xl focus:outline-none">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <nav class="flex flex-col items-center space-y-6 mt-10 text-white">
                <a href="<?php echo BASE_URL; ?>/index.php?page=anasayfa" class="text-2xl hover:text-yellow-400"><?php echo $langHelper->t('home'); ?></a>
                <?php foreach ($menu_pages as $page_link): ?>
                    <a href="<?php echo BASE_URL; ?>/index.php?page=<?php echo htmlspecialchars($page_link['slug']); ?>" class="text-2xl hover:text-yellow-400"><?php echo htmlspecialchars($page_link['title']); ?></a>
                <?php endforeach; ?>
                
                <!-- Mobil Dil Seçici -->
                <div class="border-t border-gray-700 pt-6 w-full text-center">
                    <?php 
                    if (file_exists(__DIR__ . '/language_selector.php')) {
                        include __DIR__ . '/language_selector.php'; 
                    }
                    ?>
                </div>
            </nav>
        </div>
    </header>
    
    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const closeMobileMenu = document.getElementById('closeMobileMenu');
        
        if (mobileMenuBtn && mobileMenu && closeMobileMenu) {
            mobileMenuBtn.addEventListener('click', function() {
                mobileMenu.classList.add('show');
                document.body.style.overflow = 'hidden';
            });
            
            closeMobileMenu.addEventListener('click', function() {
                mobileMenu.classList.remove('show');
                document.body.style.overflow = 'auto';
            });
            
            // Menü dışına tıklanınca kapat
            mobileMenu.addEventListener('click', function(e) {
                if (e.target === mobileMenu) {
                    mobileMenu.classList.remove('show');
                    document.body.style.overflow = 'auto';
                }
            });
        }
    </script>
    
    <!-- 
    ❌ ESKİ REZERVASYON BARI KALDIRILDI 
    ✅ YENİ: Widget Sistemi Kullanılıyor 
    
    Rezervasyon artık widget olarak sağ alt köşede görünecek.
    Widget yönetimi: Admin Panel → Widget Yönetimi
    -->

    <main class="min-h-screen"><?php echo $content ?? ''; ?></main>

    <footer class="p-8" style="<?php echo $footer_style; ?>">
        <div class="container mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 text-center md:text-left">
            <div class="space-y-2">
                <h3 class="text-lg font-bold mb-2"><?php echo $langHelper->t('contact'); ?></h3>
                <p><strong><?php echo $langHelper->t('phone'); ?>:</strong> <a href="tel:<?php echo htmlspecialchars($contact_phone); ?>" class="hover:underline"><?php echo htmlspecialchars($contact_phone); ?></a></p>
                <p><strong><?php echo $langHelper->t('email'); ?>:</strong> <a href="mailto:<?php echo htmlspecialchars($contact_email); ?>" class="hover:underline"><?php echo htmlspecialchars($contact_email); ?></a></p>
                <p><strong><?php echo $langHelper->t('address'); ?>:</strong> <?php echo nl2br(htmlspecialchars($contact_address)); ?></p>
            </div>
            <div class="flex flex-col items-center">
                <h3 class="text-lg font-bold mb-2"><?php echo $langHelper->t('follow_us'); ?></h3>
                <div class="flex space-x-4">
                    <?php if (!empty($social_facebook)): ?><a href="<?php echo htmlspecialchars($social_facebook); ?>" target="_blank" rel="noopener noreferrer" class="hover:opacity-75"><i class="fab fa-facebook-f fa-2x"></i></a><?php endif; ?>
                    <?php if (!empty($social_instagram)): ?><a href="<?php echo htmlspecialchars($social_instagram); ?>" target="_blank" rel="noopener noreferrer" class="hover:opacity-75"><i class="fab fa-instagram fa-2x"></i></a><?php endif; ?>
                    <?php if (!empty($social_twitter)): ?><a href="<?php echo htmlspecialchars($social_twitter); ?>" target="_blank" rel="noopener noreferrer" class="hover:opacity-75"><i class="fab fa-twitter fa-2x"></i></a><?php endif; ?>
                </div>
            </div>
            <div class="text-center md:text-right">
                <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($site_name); ?> | <?php echo $langHelper->t('all_rights_reserved'); ?></p>
                <p class="text-sm opacity-80 mt-2">
                    <a href="http://www.uzmnbilisim.org" target="_blank" class="hover:underline">aydın divarcı</a>
                </p>
            </div>
        </div>
    </footer>
    
    <!-- 🎯 YENİ WIDGET SİSTEMİ -->
    <?php 
    // Admin panelde değilse widget'ları göster
    if (!strpos($_SERVER['REQUEST_URI'], '/admin/')) {
        $isMobile = isset($_SERVER['HTTP_USER_AGENT']) && preg_match('/mobile/i', $_SERVER['HTTP_USER_AGENT']);
        echo $widgetRenderer->renderAll($isMobile); 
        echo App\Lib\WidgetRenderer::renderScripts();
    }
    ?>
</body>
</html>