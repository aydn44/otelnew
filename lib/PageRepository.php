<?php
// lib/PageRepository.php
namespace App\Lib;

class PageRepository
{
    private $pdo;

    public function __construct(\PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Menüde gösterilecek sayfaları getir
     */
    public function getMenuPages($language_code = 'tr') {
        $stmt = $this->pdo->prepare("
            SELECT p.id, p.slug, p.sort_order, pt.title
            FROM pages p
            LEFT JOIN page_translations pt ON p.id = pt.page_id AND pt.language_code = ?
            WHERE p.is_published = 1
            ORDER BY p.sort_order ASC
        ");
        $stmt->execute([$language_code]);
        return $stmt->fetchAll();
    }

    /**
     * Slug'a göre yayınlanmış sayfa getir
     */
    public function findPublishedBySlug($slug, $language_code = 'tr') {
        $stmt = $this->pdo->prepare("
            SELECT p.*, pt.title, pt.content
            FROM pages p
            LEFT JOIN page_translations pt ON p.id = pt.page_id AND pt.language_code = ?
            WHERE p.slug = ? AND p.is_published = 1
        ");
        $stmt->execute([$language_code, $slug]);
        return $stmt->fetch();
    }

    /**
     * Tüm sayfaları getir (admin için)
     */
    public function getAllPages() {
        $stmt = $this->pdo->prepare("
            SELECT p.*, pt.title
            FROM pages p
            LEFT JOIN page_translations pt ON p.id = pt.page_id AND pt.language_code = 'tr'
            ORDER BY p.sort_order ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * ID'ye göre sayfa getir
     */
    public function getPageById($id) {
        $stmt = $this->pdo->prepare("
            SELECT p.*, pt.title, pt.content
            FROM pages p
            LEFT JOIN page_translations pt ON p.id = pt.page_id AND pt.language_code = 'tr'
            WHERE p.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Yeni sayfa oluştur
     */
    public function createPage($data) {
        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("
                INSERT INTO pages (slug, is_published, sort_order, template)
                VALUES (?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $data['slug'],
                $data['is_published'] ?? 1,
                $data['sort_order'] ?? 0,
                'default.php'
            ]);
            
            $pageId = $this->pdo->lastInsertId();

            // Türkçe çeviri ekle
            if (!empty($data['title']) || !empty($data['content'])) {
                $stmt_trans = $this->pdo->prepare("
                    INSERT INTO page_translations (page_id, language_code, title, content)
                    VALUES (?, 'tr', ?, ?)
                ");
                $stmt_trans->execute([
                    $pageId,
                    $data['title'] ?? '',
                    $data['content'] ?? ''
                ]);
            }

            $this->pdo->commit();
            return $pageId;
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            error_log("PageRepository::createPage error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Sayfa güncelle
     */
    public function updatePage($id, $data) {
        try {
            $this->pdo->beginTransaction();

            // Ana sayfa bilgilerini güncelle
            $stmt = $this->pdo->prepare("
                UPDATE pages 
                SET slug = ?, is_published = ?, sort_order = ?
                WHERE id = ?
            ");
            
            $stmt->execute([
                $data['slug'],
                $data['is_published'] ?? 1,
                $data['sort_order'] ?? 0,
                $id
            ]);

            // Türkçe çeviriyi güncelle
            if (isset($data['title']) || isset($data['content'])) {
                // Önce var mı kontrol et
                $stmt_check = $this->pdo->prepare("
                    SELECT COUNT(*) FROM page_translations 
                    WHERE page_id = ? AND language_code = 'tr'
                ");
                $stmt_check->execute([$id]);
                $exists = $stmt_check->fetchColumn() > 0;

                if ($exists) {
                    // Güncelle
                    $stmt_trans = $this->pdo->prepare("
                        UPDATE page_translations 
                        SET title = ?, content = ?
                        WHERE page_id = ? AND language_code = 'tr'
                    ");
                    $stmt_trans->execute([
                        $data['title'] ?? '',
                        $data['content'] ?? '',
                        $id
                    ]);
                } else {
                    // Yeni ekle
                    $stmt_trans = $this->pdo->prepare("
                        INSERT INTO page_translations (page_id, language_code, title, content)
                        VALUES (?, 'tr', ?, ?)
                    ");
                    $stmt_trans->execute([
                        $id,
                        $data['title'] ?? '',
                        $data['content'] ?? ''
                    ]);
                }
            }

            $this->pdo->commit();
            return true;
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            error_log("PageRepository::updatePage error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Sayfa sil
     */
    public function deletePage($id) {
        try {
            $this->pdo->beginTransaction();

            // Önce çevirileri sil
            $stmt = $this->pdo->prepare("DELETE FROM page_translations WHERE page_id = ?");
            $stmt->execute([$id]);

            // Sonra sayfayı sil
            $stmt = $this->pdo->prepare("DELETE FROM pages WHERE id = ?");
            $stmt->execute([$id]);

            $this->pdo->commit();
            return true;
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            error_log("PageRepository::deletePage error: " . $e->getMessage());
            return false;
        }
    }
}