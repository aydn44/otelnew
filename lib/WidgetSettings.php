<?php
namespace App\Lib;

class WidgetSettings {
    private $pdo;
    private $default_settings = [
        'widget_position' => 'right',
        'widget_accent_color' => '#3b82f6',
        'widget_background_color' => '#ffffff',
        'widget_font_family' => 'Inter',
        'widget_opacity' => '0.95',
        'widget_border_radius' => '15',
        'widget_hover_behavior' => 'auto',
        'widget_show_contact' => '1',
        'widget_contact_phone' => '+90 (212) 555-0123',
        'widget_contact_email' => 'info@hotelmarina.com',
        'widget_glassmorphism' => '0',
        'widget_neon_effect' => '0',
        'widget_pulse_animation' => '0',
        'widget_custom_css' => '',
        'widget_enabled' => '1',
        'widget_mobile_position' => 'bottom'
    ];

    public function __construct(\PDO $pdo) { // \PDO eklendi
        $this->pdo = $pdo;
        $this->createSettingsTable();
    }

    private function createSettingsTable() {
        $sql = "CREATE TABLE IF NOT EXISTS widget_settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            setting_key VARCHAR(100) UNIQUE NOT NULL,
            setting_value TEXT,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )";
        $this->pdo->exec($sql);
        
        $this->initializeDefaultSettings();
    }

    private function initializeDefaultSettings() {
        foreach ($this->default_settings as $key => $value) {
            $stmt = $this->pdo->prepare("INSERT IGNORE INTO widget_settings (setting_key, setting_value) VALUES (?, ?)");
            $stmt->execute([$key, $value]);
        }
    }

    public function getAllSettings() {
        $stmt = $this->pdo->query("SELECT setting_key, setting_value FROM widget_settings");
        return $stmt->fetchAll(\PDO::FETCH_KEY_PAIR); // \PDO eklendi
    }

    public function getSetting($key) {
        $stmt = $this->pdo->prepare("SELECT setting_value FROM widget_settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetchColumn();
        return $result !== false ? $result : ($this->default_settings[$key] ?? null);
    }

    public function updateSetting($key, $value) {
        $stmt = $this->pdo->prepare("
            INSERT INTO widget_settings (setting_key, setting_value) 
            VALUES (?, ?) 
            ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
        ");
        return $stmt->execute([$key, $value]);
    }

    public function updateMultipleSettings($settings) {
        $this->pdo->beginTransaction();
        try {
            foreach ($settings as $key => $value) {
                $this->updateSetting($key, $value);
            }
            $this->pdo->commit();
            return true;
        } catch (\Exception $e) { // \Exception eklendi
            $this->pdo->rollBack();
            return false;
        }
    }

    public function resetToDefaults() {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare("DELETE FROM widget_settings");
            $stmt->execute();
            $this->initializeDefaultSettings();
            $this->pdo->commit();
            return true;
        } catch (\Exception $e) { // \Exception eklendi
            $this->pdo->rollBack();
            return false;
        }
    }
}
?>