<?php
namespace App\Lib;

class SEORepository
{
    private $pdo;
    
    public function __construct(\PDO $pdo) 
    { 
        $this->pdo = $pdo; 
    }

    public function getSEOSettings($page = 'default', $language = 'tr') {
        $stmt = $this->pdo->prepare("
            SELECT * FROM seo_settings 
            WHERE page_name = ? AND language_code = ?
        ");
        $stmt->execute([$page, $language]);
        $result = $stmt->fetch();
        
        // Eğer sayfa için özel SEO ayarı yoksa, default ayarları getir
        if (!$result && $page !== 'default') {
            return $this->getSEOSettings('default', $language);
        }
        
        return $result;
    }

    public function updateSEOSettings($page, $language, $data) {
        // Önce mevcut kayıt var mı kontrol et
        $stmt = $this->pdo->prepare("
            SELECT id FROM seo_settings 
            WHERE page_name = ? AND language_code = ?
        ");
        $stmt->execute([$page, $language]);
        $existing = $stmt->fetch();

        if ($existing) {
            // Güncelle
            $stmt = $this->pdo->prepare("
                UPDATE seo_settings 
                SET title = ?, meta_description = ?, meta_keywords = ?, 
                    og_title = ?, og_description = ?, og_image = ?,
                    updated_at = NOW()
                WHERE page_name = ? AND language_code = ?
            ");
            return $stmt->execute([
                $data['title'] ?? '',
                $data['meta_description'] ?? '',
                $data['meta_keywords'] ?? '',
                $data['og_title'] ?? '',
                $data['og_description'] ?? '',
                $data['og_image'] ?? '',
                $page,
                $language
            ]);
        } else {
            // Yeni kayıt ekle
            $stmt = $this->pdo->prepare("
                INSERT INTO seo_settings 
                (page_name, language_code, title, meta_description, meta_keywords, 
                 og_title, og_description, og_image, created_at, updated_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
            ");
            return $stmt->execute([
                $page,
                $language,
                $data['title'] ?? '',
                $data['meta_description'] ?? '',
                $data['meta_keywords'] ?? '',
                $data['og_title'] ?? '',
                $data['og_description'] ?? '',
                $data['og_image'] ?? ''
            ]);
        }
    }

    public function getAllSEOSettings() {
        $stmt = $this->pdo->query("
            SELECT * FROM seo_settings 
            ORDER BY page_name, language_code
        ");
        return $stmt->fetchAll();
    }

    public function deleteSEOSettings($page, $language) {
        $stmt = $this->pdo->prepare("
            DELETE FROM seo_settings 
            WHERE page_name = ? AND language_code = ?
        ");
        return $stmt->execute([$page, $language]);
    }

    public function getPageTitle($page, $language = 'tr') {
        $seo = $this->getSEOSettings($page, $language);
        return $seo ? $seo['title'] : 'Hotel Marina City';
    }

    public function getMetaDescription($page, $language = 'tr') {
        $seo = $this->getSEOSettings($page, $language);
        return $seo ? $seo['meta_description'] : '';
    }

    public function getMetaKeywords($page, $language = 'tr') {
        $seo = $this->getSEOSettings($page, $language);
        return $seo ? $seo['meta_keywords'] : '';
    }
}