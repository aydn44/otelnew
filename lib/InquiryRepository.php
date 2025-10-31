<?php
// lib/InquiryRepository.php
namespace App\Lib;

class InquiryRepository
{
    private $pdo;

    public function __construct(\PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Yeni talep oluştur
     * @param array $data - Talep verileri
     * @return bool - Başarılı ise true
     */
    public function createInquiry(array $data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO inquiries (name, email, country_code, phone, subject, message, type, source_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['name'],
            $data['email'],
            $data['country_code'],
            $data['phone'],
            $data['subject'],
            $data['message'],
            $data['type'],
            $data['source_id'] ?? null
        ]);
    }

    /**
     * Tüm talepleri getir
     */
    public function getAllInquiries() {
        $stmt = $this->pdo->query("SELECT * FROM inquiries ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    /**
     * ID'ye göre talep getir
     */
    public function getInquiryById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM inquiries WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Talebi okundu olarak işaretle
     */
    public function markAsRead($id) {
        $stmt = $this->pdo->prepare("UPDATE inquiries SET is_read = TRUE WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Talebi sil
     */
    public function deleteInquiry($id) {
        $stmt = $this->pdo->prepare("DELETE FROM inquiries WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Okunmamış talep sayısını getir
     */
    public function getUnreadCount() {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM inquiries WHERE is_read = FALSE");
        return $stmt->fetchColumn();
    }

    /**
     * Talep türüne göre talepleri getir
     */
    public function getInquiriesByType($type) {
        $stmt = $this->pdo->prepare("SELECT * FROM inquiries WHERE type = ? ORDER BY created_at DESC");
        $stmt->execute([$type]);
        return $stmt->fetchAll();
    }
}