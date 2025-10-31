<?php
/**
 * Dil Yönetimi Helper Sınıfı
 * Çok dilli içerik yönetimi için yardımcı fonksiyonlar
 */

class LanguageHelper {
    private $pdo;
    private $currentLang;
    private $defaultLang = 'tr';
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->initLanguage();
    }
    
    /**
     * Mevcut dili başlat (session, cookie, veya tarayıcı dilinden)
     */
    private function initLanguage() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // URL'den dil değişikliği kontrolü
        if (isset($_GET['lang'])) {
            $requestedLang = $_GET['lang'];
            if ($this->isLanguageActive($requestedLang)) {
                $_SESSION['language'] = $requestedLang;
                // Cookie set etmeyi dene (headers already sent hatası önlenir)
                if (!headers_sent()) {
                    setcookie('language', $requestedLang, time() + (86400 * 365), '/'); // 1 yıl
                }
                $this->currentLang = $requestedLang;
                return;
            }
        }
        
        // Session'dan dil kontrolü
        if (isset($_SESSION['language']) && $this->isLanguageActive($_SESSION['language'])) {
            $this->currentLang = $_SESSION['language'];
            return;
        }
        
        // Cookie'den dil kontrolü
        if (isset($_COOKIE['language']) && $this->isLanguageActive($_COOKIE['language'])) {
            $this->currentLang = $_COOKIE['language'];
            $_SESSION['language'] = $this->currentLang;
            return;
        }
        
        // Tarayıcı dilini kontrol et
        $browserLang = $this->getBrowserLanguage();
        if ($browserLang && $this->isLanguageActive($browserLang)) {
            $this->currentLang = $browserLang;
            $_SESSION['language'] = $this->currentLang;
            return;
        }
        
        // Varsayılan dili kullan
        $this->currentLang = $this->getDefaultLanguage();
        $_SESSION['language'] = $this->currentLang;
    }
    
    /**
     * Mevcut dili döndür
     */
    public function getCurrentLanguage() {
        return $this->currentLang;
    }
    
    /**
     * Varsayılan dili döndür
     */
    public function getDefaultLanguage() {
        try {
            $stmt = $this->pdo->query("SELECT code FROM languages WHERE is_default = 1 AND is_active = 1 LIMIT 1");
            $result = $stmt->fetch();
            return $result ? $result['code'] : $this->defaultLang;
        } catch (Exception $e) {
            return $this->defaultLang;
        }
    }
    
    /**
     * Aktif dilleri listele
     */
    public function getActiveLanguages() {
        try {
            // SADECE aktif dilleri getir (is_active = 1)
            // display_order yoksa name'e göre sırala
            $stmt = $this->pdo->query("
                SELECT 
                    code, 
                    name, 
                    native_name,
                    flag,
                    is_active,
                    is_default,
                    COALESCE(display_order, sort_order, 0) as display_order
                FROM languages 
                WHERE is_active = 1 
                ORDER BY 
                    COALESCE(display_order, sort_order, 999) ASC, 
                    name ASC
            ");
            // PDO::FETCH_ASSOC kullan (önemli!)
            $languages = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Hiç aktif dil yoksa varsayılanı döndür
            if (empty($languages)) {
                return [['code' => 'tr', 'name' => 'Türkçe', 'native_name' => 'Türkçe', 'flag' => '🇹🇷', 'is_active' => 1, 'display_order' => 1]];
            }
            
            return $languages;
        } catch (Exception $e) {
            // Hata durumunda varsayılan dili döndür
            error_log("LanguageHelper::getActiveLanguages() Error: " . $e->getMessage());
            return [['code' => 'tr', 'name' => 'Türkçe', 'native_name' => 'Türkçe', 'flag' => '🇹🇷', 'is_active' => 1, 'display_order' => 1]];
        }
    }
    
    /**
     * Dilin aktif olup olmadığını kontrol et
     */
    private function isLanguageActive($langCode) {
        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM languages WHERE code = ? AND is_active = 1");
            $stmt->execute([$langCode]);
            return $stmt->fetchColumn() > 0;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Tarayıcı dilini al
     */
    private function getBrowserLanguage() {
        if (!isset($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
            return null;
        }
        
        $langs = explode(',', $_SERVER['HTTP_ACCEPT_LANGUAGE']);
        if (empty($langs)) {
            return null;
        }
        
        $firstLang = explode(';', $langs[0])[0];
        $langCode = strtolower(substr($firstLang, 0, 2));
        
        return $langCode;
    }
    
    /**
     * Çeviri çek (homepage sliders için)
     */
    public function getSliderTranslation($sliderId, $lang = null) {
        $lang = $lang ?: $this->currentLang;
        try {
            $stmt = $this->pdo->prepare("
                SELECT * FROM homepage_sliders_translations 
                WHERE slider_id = ? AND language_code = ?
            ");
            $stmt->execute([$sliderId, $lang]);
            $result = $stmt->fetch();
            
            // Eğer çeviri yoksa varsayılan dili dene
            if (!$result && $lang !== $this->getDefaultLanguage()) {
                return $this->getSliderTranslation($sliderId, $this->getDefaultLanguage());
            }
            
            return $result;
        } catch (Exception $e) {
            return null;
        }
    }
    
    /**
     * Çeviri çek (homepage sections için)
     */
    public function getSectionTranslation($sectionId, $lang = null) {
        $lang = $lang ?: $this->currentLang;
        try {
            $stmt = $this->pdo->prepare("
                SELECT * FROM homepage_sections_translations 
                WHERE section_id = ? AND language_code = ?
            ");
            $stmt->execute([$sectionId, $lang]);
            $result = $stmt->fetch();
            
            if (!$result && $lang !== $this->getDefaultLanguage()) {
                return $this->getSectionTranslation($sectionId, $this->getDefaultLanguage());
            }
            
            return $result;
        } catch (Exception $e) {
            return null;
        }
    }
    
    /**
     * Çeviri çek (homepage features için)
     */
    public function getFeatureTranslation($featureId, $lang = null) {
        $lang = $lang ?: $this->currentLang;
        try {
            $stmt = $this->pdo->prepare("
                SELECT * FROM homepage_features_translations 
                WHERE feature_id = ? AND language_code = ?
            ");
            $stmt->execute([$featureId, $lang]);
            $result = $stmt->fetch();
            
            if (!$result && $lang !== $this->getDefaultLanguage()) {
                return $this->getFeatureTranslation($featureId, $this->getDefaultLanguage());
            }
            
            return $result;
        } catch (Exception $e) {
            return null;
        }
    }
    
    /**
     * Çeviri çek (homepage stats için)
     */
    public function getStatTranslation($statId, $lang = null) {
        $lang = $lang ?: $this->currentLang;
        try {
            $stmt = $this->pdo->prepare("
                SELECT * FROM homepage_stats_translations 
                WHERE stat_id = ? AND language_code = ?
            ");
            $stmt->execute([$statId, $lang]);
            $result = $stmt->fetch();
            
            if (!$result && $lang !== $this->getDefaultLanguage()) {
                return $this->getStatTranslation($statId, $this->getDefaultLanguage());
            }
            
            return $result;
        } catch (Exception $e) {
            return null;
        }
    }
    
    /**
     * Çeviri çek (homepage CTA için)
     */
    public function getCtaTranslation($ctaId, $lang = null) {
        $lang = $lang ?: $this->currentLang;
        try {
            $stmt = $this->pdo->prepare("
                SELECT * FROM homepage_cta_translations 
                WHERE cta_id = ? AND language_code = ?
            ");
            $stmt->execute([$ctaId, $lang]);
            $result = $stmt->fetch();
            
            if (!$result && $lang !== $this->getDefaultLanguage()) {
                return $this->getCtaTranslation($ctaId, $this->getDefaultLanguage());
            }
            
            return $result;
        } catch (Exception $e) {
            return null;
        }
    }
    
    /**
     * Statik çeviriler (UI metinleri)
     */
    public function translate($key, $lang = null) {
        $lang = $lang ?: $this->currentLang;
        
        $translations = [
            'tr' => [
                'home' => 'Ana Sayfa',
                'about' => 'Hakkımızda',
                'rooms' => 'Odalarımız',
                'services' => 'Hizmetler',
                'gallery' => 'Galeri',
                'events' => 'Etkinlikler',
                'contact' => 'İletişim',
                'reservation' => 'Rezervasyon',
                'check_in' => 'Giriş Tarihi',
                'check_out' => 'Çıkış Tarihi',
                'adults' => 'Yetişkin',
                'children' => 'Çocuk',
                'search_rooms' => 'Oda Ara',
                'book_now' => 'Rezervasyon Yap',
                'read_more' => 'Devamını Oku',
                'view_all' => 'Tümünü Gör',
                'phone' => 'Telefon',
                'email' => 'E-posta',
                'address' => 'Adres',
                'follow_us' => 'Bizi Takip Edin',
                'all_rights_reserved' => 'Tüm Hakları Saklıdır',
            ],
            'en' => [
                'home' => 'Home',
                'about' => 'About Us',
                'rooms' => 'Rooms',
                'services' => 'Services',
                'gallery' => 'Gallery',
                'events' => 'Events',
                'contact' => 'Contact',
                'reservation' => 'Reservation',
                'check_in' => 'Check In',
                'check_out' => 'Check Out',
                'adults' => 'Adults',
                'children' => 'Children',
                'search_rooms' => 'Search Rooms',
                'book_now' => 'Book Now',
                'read_more' => 'Read More',
                'view_all' => 'View All',
                'phone' => 'Phone',
                'email' => 'Email',
                'address' => 'Address',
                'follow_us' => 'Follow Us',
                'all_rights_reserved' => 'All Rights Reserved',
            ],
            'de' => [
                'home' => 'Startseite',
                'about' => 'Über uns',
                'rooms' => 'Zimmer',
                'services' => 'Dienstleistungen',
                'gallery' => 'Galerie',
                'events' => 'Veranstaltungen',
                'contact' => 'Kontakt',
                'reservation' => 'Reservierung',
                'check_in' => 'Anreise',
                'check_out' => 'Abreise',
                'adults' => 'Erwachsene',
                'children' => 'Kinder',
                'search_rooms' => 'Zimmer suchen',
                'book_now' => 'Jetzt buchen',
                'read_more' => 'Mehr lesen',
                'view_all' => 'Alle anzeigen',
                'phone' => 'Telefon',
                'email' => 'E-Mail',
                'address' => 'Adresse',
                'follow_us' => 'Folgen Sie uns',
                'all_rights_reserved' => 'Alle Rechte vorbehalten',
            ],
            'ru' => [
                'home' => 'Главная',
                'about' => 'О нас',
                'rooms' => 'Номера',
                'services' => 'Услуги',
                'gallery' => 'Галерея',
                'events' => 'События',
                'contact' => 'Контакты',
                'reservation' => 'Бронирование',
                'check_in' => 'Заезд',
                'check_out' => 'Выезд',
                'adults' => 'Взрослые',
                'children' => 'Дети',
                'search_rooms' => 'Поиск номеров',
                'book_now' => 'Забронировать',
                'read_more' => 'Подробнее',
                'view_all' => 'Показать все',
                'phone' => 'Телефон',
                'email' => 'Эл. почта',
                'address' => 'Адрес',
                'follow_us' => 'Подписывайтесь',
                'all_rights_reserved' => 'Все права защищены',
            ],
            'ar' => [
                'home' => 'الصفحة الرئيسية',
                'about' => 'معلومات عنا',
                'rooms' => 'الغرف',
                'services' => 'الخدمات',
                'gallery' => 'معرض الصور',
                'events' => 'الأحداث',
                'contact' => 'اتصل بنا',
                'reservation' => 'الحجز',
                'check_in' => 'تاريخ الوصول',
                'check_out' => 'تاريخ المغادرة',
                'adults' => 'البالغين',
                'children' => 'الأطفال',
                'search_rooms' => 'البحث عن غرف',
                'book_now' => 'احجز الآن',
                'read_more' => 'اقرأ المزيد',
                'view_all' => 'عرض الكل',
                'phone' => 'الهاتف',
                'email' => 'البريد الإلكتروني',
                'address' => 'العنوان',
                'follow_us' => 'تابعنا',
                'all_rights_reserved' => 'جميع الحقوق محفوظة',
            ],
        ];
        
        if (isset($translations[$lang][$key])) {
            return $translations[$lang][$key];
        }
        
        // Fallback to default language
        if ($lang !== $this->getDefaultLanguage() && isset($translations[$this->getDefaultLanguage()][$key])) {
            return $translations[$this->getDefaultLanguage()][$key];
        }
        
        return $key;
    }
    
    /**
     * Kısa çeviri fonksiyonu (alias)
     */
    public function t($key) {
        return $this->translate($key);
    }
}

