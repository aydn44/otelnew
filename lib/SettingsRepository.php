<?php
// lib/SettingsRepository.php
namespace App\Lib;

class SettingsRepository
{
    private $pdo;

    public function __construct(\PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Tek bir ayarı getir
     */
    public function getSetting($key) {
        $stmt = $this->pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        return $stmt->fetchColumn();
    }

    /**
     * Tek bir ayarı güncelle veya oluştur
     */
    public function updateSetting($key, $value) {
        // Önce var mı kontrol et
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $exists = $stmt->fetchColumn() > 0;

        if ($exists) {
            // Güncelle
            $stmt = $this->pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
            return $stmt->execute([$value, $key]);
        } else {
            // Yeni ekle
            $stmt = $this->pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)");
            return $stmt->execute([$key, $value]);
        }
    }

    /**
     * Birden fazla ayarı toplu güncelle (ÇOĞUL)
     * @param array $settings - key => value array
     */
    public function updateSettings(array $settings) {
        try {
            $this->pdo->beginTransaction();
            
            foreach ($settings as $key => $value) {
                $this->updateSetting($key, $value);
            }
            
            $this->pdo->commit();
            return true;
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            error_log("Settings update error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Tüm ayarları getir (key-value array olarak)
     */
    public function getAllSettings() {
        $stmt = $this->pdo->query("SELECT setting_key, setting_value FROM settings");
        $settings = [];
        while ($row = $stmt->fetch()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    }

    /**
     * İletişim ayarlarını getir
     */
    public function getContactSettings() {
        $settings = [
            'contact_phone' => $this->getSetting('contact_phone'),
            'contact_email' => $this->getSetting('contact_email'),
            'contact_address' => $this->getSetting('contact_address'),
            'whatsapp_number' => $this->getSetting('whatsapp_number'),
            'contact_map_iframe' => $this->getSetting('contact_map_iframe'),
        ];
        return $settings;
    }

    /**
     * Mail ayarlarını getir
     */
    public function getMailSettings() {
        $settings = [
            'mail_host' => $this->getSetting('mail_host'),
            'mail_port' => $this->getSetting('mail_port'),
            'mail_username' => $this->getSetting('mail_username'),
            'mail_password' => $this->getSetting('mail_password'),
            'mail_encryption' => $this->getSetting('mail_encryption'),
            'mail_from_address' => $this->getSetting('mail_from_address'),
            'mail_from_name' => $this->getSetting('mail_from_name'),
            'mail_notification_address' => $this->getSetting('mail_notification_address'),
        ];
        return $settings;
    }

    /**
     * Genel site ayarlarını getir
     */
    public function getGeneralSettings() {
        $settings = [
            'site_name' => $this->getSetting('site_name'),
            'site_description' => $this->getSetting('site_description'),
            'site_keywords' => $this->getSetting('site_keywords'),
            'site_logo' => $this->getSetting('site_logo'),
            'site_favicon' => $this->getSetting('site_favicon'),
        ];
        return $settings;
    }

    /**
     * Ayarı sil
     */
    public function deleteSetting($key) {
        $stmt = $this->pdo->prepare("DELETE FROM settings WHERE setting_key = ?");
        return $stmt->execute([$key]);
    }
}