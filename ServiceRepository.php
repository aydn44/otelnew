<?php
namespace App\Lib;

class ServiceRepository
{
    private $pdo;
    
    public function __construct(\PDO $pdo) 
    { 
        $this->pdo = $pdo; 
    }

    public function getAllServices() {
        $stmt = $this->pdo->query("
            SELECT s.*, s.description_tr as description
            FROM services s
            ORDER BY s.id ASC
        ");
        return $stmt->fetchAll();
    }

    public function getServiceById($id) {
        $stmt = $this->pdo->prepare("
            SELECT s.*, s.description_tr as description
            FROM services s
            WHERE s.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function createService($data) {
        $this->pdo->beginTransaction();
        try {
            // Service tablosuna ekle
            $stmt = $this->pdo->prepare("
                INSERT INTO services (icon, featured_image, sort_order, is_published, created_at) 
                VALUES (?, ?, ?, ?, NOW())
            ");
            $stmt->execute([
                $data['icon'] ?? null,
                $data['featured_image'] ?? null,
                $data['sort_order'] ?? 0,
                $data['is_published'] ?? 1
            ]);
            
            $serviceId = $this->pdo->lastInsertId();
            
            // Çeviri tablosuna ekle
            $stmt = $this->pdo->prepare("
                INSERT INTO service_translations (service_id, language_code, name, description) 
                VALUES (?, 'tr', ?, ?)
            ");
            $stmt->execute([
                $serviceId,
                $data['name'],
                $data['description']
            ]);
            
            $this->pdo->commit();
            return $serviceId;
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public function updateService($id, $data) {
        $this->pdo->beginTransaction();
        try {
            // Service tablosunu güncelle
            $stmt = $this->pdo->prepare("
                UPDATE services 
                SET icon = ?, featured_image = ?, sort_order = ?, is_published = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $data['icon'] ?? null,
                $data['featured_image'] ?? null,
                $data['sort_order'] ?? 0,
                $data['is_published'] ?? 1,
                $id
            ]);
            
            // Çeviri tablosunu güncelle
            $stmt = $this->pdo->prepare("
                UPDATE service_translations 
                SET name = ?, description = ?
                WHERE service_id = ? AND language_code = 'tr'
            ");
            $stmt->execute([
                $data['name'],
                $data['description'],
                $id
            ]);
            
            $this->pdo->commit();
            return true;
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public function deleteService($id) {
        $this->pdo->beginTransaction();
        try {
            // Önce çevirileri sil
            $stmt = $this->pdo->prepare("DELETE FROM service_translations WHERE service_id = ?");
            $stmt->execute([$id]);
            
            // Sonra service'i sil
            $stmt = $this->pdo->prepare("DELETE FROM services WHERE id = ?");
            $stmt->execute([$id]);
            
            $this->pdo->commit();
            return true;
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public function getPublishedServices() {
        $stmt = $this->pdo->query("
            SELECT s.*, s.description_tr as description
            FROM services s
            ORDER BY s.id ASC
        ");
        return $stmt->fetchAll();
    }
}