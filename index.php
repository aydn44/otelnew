<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/lib/PageRepository.php';
require_once __DIR__ . '/lib/RoomRepository.php';
require_once __DIR__ . '/lib/EventRepository.php'; 
require_once __DIR__ . '/lib/GalleryRepository.php';
require_once __DIR__ . '/lib/SettingsRepository.php';

$pdo = $GLOBALS['pdo'];
$pageRepo = new App\Lib\PageRepository($pdo);
$roomRepo = new App\Lib\RoomRepository($pdo);
$eventRepo = new App\Lib\EventRepository($pdo);
$galleryRepo = new App\Lib\GalleryRepository($pdo);
$settingsRepo = new App\Lib\SettingsRepository($pdo);

// Dil helper'ı yükle ve mevcut dili al
require_once __DIR__ . '/helpers/LanguageHelper.php';
$langHelper = new LanguageHelper($pdo);
$currentLang = $langHelper->getCurrentLanguage();

// Tüm site ayarlarını her sayfa için çekiyoruz.
$site_settings = $settingsRepo->getAllSettings();
// Menü sayfalarını mevcut dilde çek
$menu_pages = $pageRepo->getMenuPages($currentLang);

$page_slug = $_GET['page'] ?? 'anasayfa';

ob_start();

switch ($page_slug) {
    case 'anasayfa':
        $data['title'] = 'Hotel Öncü İstanbul - Lüks Konaklama Deneyimi';
        
        // Ana sayfa için oda tiplerini çek
        $featured_room_types = $roomRepo->getFeaturedRoomTypes();
        
        // Ana sayfayı dinamik sayfa gibi render et (TAM GENİŞLİK için)
        ob_start();
        include __DIR__ . '/pages/anasayfa.php';
        $anasayfa_content = ob_get_clean();
        
        // Prose wrapper ile - max-w-none = tam genişlik
        echo '<div class="prose max-w-none p-0 m-0">';
        echo $anasayfa_content;
        echo '</div>';
        break;

    case 'galeri':
        $data['title'] = 'Galeri - Hotel Öncü İstanbul';
        include __DIR__ . '/pages/galeri_modern.php';
        break;

    case 'hizmetler':
        $data['title'] = 'Hizmetlerimiz - Hotel Öncü İstanbul';
        include __DIR__ . '/pages/hizmetler_modern.php';
        break;

    case 'etkinlikler':
        $data['title'] = 'Etkinlikler - Hotel Öncü İstanbul';
        include __DIR__ . '/pages/etkinlikler_modern.php';
        break;
    
    case 'iletisim':
        $data['title'] = 'İletişim - Hotel Öncü İstanbul';
        include __DIR__ . '/pages/iletisim.php';
        break;

    default:
        // Dinamik sayfaları mevcut dilde çek
        $page_db_data = $pageRepo->findPublishedBySlug($page_slug, $currentLang);
        if ($page_db_data) {
            $data['title'] = $page_db_data['title'];
            echo '<div class="prose max-w-none lg:prose-xl p-4">';
            echo $page_db_data['content'] ?? '';
            echo '</div>';
        } else {
            $data['title'] = 'Sayfa Bulunamadı';
            include __DIR__ . '/pages/404.php';
        }
        break;
}

$content = ob_get_clean();
include __DIR__ . '/includes/layout.php';
?>