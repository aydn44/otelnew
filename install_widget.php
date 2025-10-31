<?php
/**
 * Widget Otomatik Kurulum Scripti
 * 
 * Bu dosyayı ana klasörünüze koyup tarayıcıdan çalıştırın
 * Örnek: yoursite.com/install_widget.php
 */



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Widget Auto Installer</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .step { margin: 20px 0; padding: 15px; border-left: 4px solid #3b82f6; background: #f8fafc; }
        .success { border-color: #10b981; background: #f0fdf4; color: #065f46; }
        .error { border-color: #ef4444; background: #fef2f2; color: #991b1b; }
        .warning { border-color: #f59e0b; background: #fffbeb; color: #92400e; }
        button { background: #3b82f6; color: white; padding: 12px 24px; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; }
        button:hover { background: #2563eb; }
        .code { background: #1f2937; color: #f9fafb; padding: 15px; border-radius: 6px; overflow-x: auto; font-family: 'Courier New', monospace; margin: 10px 0; }
        .progress { width: 100%; background: #e5e7eb; border-radius: 10px; height: 20px; margin: 20px 0; }
        .progress-bar { height: 100%; background: #3b82f6; border-radius: 10px; transition: width 0.3s; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 Widget Auto Installer</h1>
        <p>Bu araç rezervasyon widget'ınızı otomatik olarak kuracak.</p>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            
            echo '<div class="progress"><div class="progress-bar" style="width: 0%" id="progressBar"></div></div>';
            echo '<div id="installLog">';
            
            if ($action === 'install') {
                installWidget();
            } elseif ($action === 'database') {
                createDatabase();
            }
            
            echo '</div>';
        } else {
            showMainMenu();
        }
        ?>
    </div>

    <script>
        let progress = 0;
        function updateProgress(percent) {
            progress = percent;
            const bar = document.getElementById('progressBar');
            if (bar) bar.style.width = percent + '%';
        }
    </script>
</body>
</html>

<?php

function showMainMenu() {
    ?>
    <div class="step">
        <h3>📋 Kurulum Öncesi Kontrol</h3>
        <ul>
            <li>✅ PHP <?php echo PHP_VERSION; ?> (7.4+ gerekli)</li>
            <li>✅ Yazma izinleri: <?php echo is_writable('.') ? 'Aktif' : '❌ Yok'; ?></li>
            <li>✅ MySQL Bağlantısı: <?php echo checkDatabaseConnection() ? 'Aktif' : '❌ Kontrol edin'; ?></li>
        </ul>
    </div>

    <div class="step">
        <h3>🎯 Kurulum Seçenekleri</h3>
        
        <form method="POST" style="margin: 20px 0;">
            <input type="hidden" name="action" value="install">
            <button type="submit">🚀 Tam Kurulum (Dosyalar + Veritabanı)</button>
        </form>
        
        <form method="POST">
            <input type="hidden" name="action" value="database">
            <button type="submit">🗄️ Sadece Veritabanı Kurulumu</button>
        </form>
    </div>

    <div class="step warning">
        <h4>⚠️ Uyarı</h4>
        <p>Kurulum öncesi mutlaka yedek alın! Bu script mevcut dosyalarınızı değiştirebilir.</p>
    </div>
    <?php
}

function installWidget() {
    echo '<script>updateProgress(10);</script>';
    logStep('🚀 Widget kurulumu başlıyor...', 'info');
    
    // 1. Klasörleri oluştur
    createDirectories();
    echo '<script>updateProgress(20);</script>';
    
    // 2. Dosyaları oluştur
    createFiles();
    echo '<script>updateProgress(60);</script>';
    
    // 3. Veritabanı kurulumu
    createDatabase();
    echo '<script>updateProgress(80);</script>';
    
    // 4. Admin sidebar güncelle
    updateAdminSidebar();
    echo '<script>updateProgress(90);</script>';
    
    // 5. Layout dosyasını güncelle
    updateLayoutFile();
    echo '<script>updateProgress(100);</script>';
    
    logStep('✅ Kurulum tamamlandı! Artık admin panelinden widget ayarlarını yapabilirsiniz.', 'success');
    echo '<p><a href="admin/widget_management.php" target="_blank">👉 Widget Yönetimi Panelini Aç</a></p>';
}

function createDirectories() {
    $dirs = ['js', 'api', 'includes'];
    
    foreach ($dirs as $dir) {
        if (!is_dir($dir)) {
            if (mkdir($dir, 0755, true)) {
                logStep("📁 $dir klasörü oluşturuldu", 'success');
            } else {
                logStep("❌ $dir klasörü oluşturulamadı", 'error');
            }
        } else {
            logStep("📁 $dir klasörü zaten mevcut", 'info');
        }
    }
}

function createFiles() {
    $files = [
        'lib/WidgetSettings.php' => getWidgetSettingsCode(),
        'js/reservation_widget.js' => getWidgetJSCode(),
        'includes/widget_embed.php' => getWidgetEmbedCode(),
        'admin/widget_management.php' => getAdminPanelCode(),
        'api/widget-settings.php' => getAPICode()
    ];
    
    foreach ($files as $path => $content) {
        // Klasör varsa dosyayı oluştur
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        
        if (file_put_contents($path, $content)) {
            logStep("📄 $path oluşturuldu", 'success');
        } else {
            logStep("❌ $path oluşturulamadı", 'error');
        }
    }
}

function createDatabase() {
    logStep('🗄️ Veritabanı tablosu oluşturuluyor...', 'info');
    
    try {
        require_once 'config.php';
        
        // Tablo oluştur
        $sql = "CREATE TABLE IF NOT EXISTS widget_settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            setting_key VARCHAR(100) UNIQUE NOT NULL,
            setting_value TEXT,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )";
        
        $pdo->exec($sql);
        logStep("✅ widget_settings tablosu oluşturuldu", 'success');
        
        // Varsayılan ayarları ekle
        $defaults = [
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
        
        foreach ($defaults as $key => $value) {
            $stmt = $pdo->prepare("INSERT IGNORE INTO widget_settings (setting_key, setting_value) VALUES (?, ?)");
            $stmt->execute([$key, $value]);
        }
        
        logStep("✅ Varsayılan ayarlar eklendi", 'success');
        
    } catch (Exception $e) {
        logStep("❌ Veritabanı hatası: " . $e->getMessage(), 'error');
    }
}

function updateAdminSidebar() {
    $sidebarPath = 'includes/admin_sidebar.php';
    
    if (file_exists($sidebarPath)) {
        $content = file_get_contents($sidebarPath);
        
        // Widget linki zaten var mı kontrol et
        if (strpos($content, 'widget_management.php') === false) {
            // Site ayarları linkinden önce ekle
            $widgetLink = '
        <a href="widget_management.php" class="flex items-center py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 sidebar-link <?php if($current_file == \'widget_management.php\') echo \'active\'; ?>">
            <i class="fas fa-magic w-6 mr-2"></i>Widget Settings
        </a>';
            
            $content = str_replace(
                '<a href="site-settings.php"',
                $widgetLink . "\n        <a href=\"site-settings.php\"",
                $content
            );
            
            if (file_put_contents($sidebarPath, $content)) {
                logStep("✅ Admin sidebar güncellendi", 'success');
            } else {
                logStep("❌ Admin sidebar güncellenemedi", 'error');
            }
        } else {
            logStep("ℹ️ Widget linki zaten admin sidebar'da mevcut", 'info');
        }
    } else {
        logStep("⚠️ Admin sidebar dosyası bulunamadı: $sidebarPath", 'warning');
    }
}

function updateLayoutFile() {
    // Muhtemel layout dosyalarını kontrol et
    $layoutFiles = ['index.php', 'header.php', 'layout.php', 'includes/header.php'];
    
    foreach ($layoutFiles as $file) {
        if (file_exists($file)) {
            $content = file_get_contents($file);
            
            // Widget embed kodu zaten var mı?
            if (strpos($content, 'widget_embed.php') === false) {
                // Body kapanış taginden önce ekle
                $widgetCode = "<?php 
// Widget'ı sadece frontend sayfalarında göster
if (!isset(\$_GET['admin']) && !strpos(\$_SERVER['REQUEST_URI'], '/admin/')) {
    include_once 'includes/widget_embed.php'; 
}
?>\n</body>";
                
                $content = str_replace('</body>', $widgetCode, $content);
                
                if (file_put_contents($file, $content)) {
                    logStep("✅ Layout dosyası güncellendi: $file", 'success');
                    break;
                } else {
                    logStep("❌ Layout dosyası güncellenemedi: $file", 'error');
                }
            } else {
                logStep("ℹ️ Widget embed kodu zaten mevcut: $file", 'info');
                break;
            }
        }
    }
}

function checkDatabaseConnection() {
    try {
        if (file_exists('config.php')) {
            require_once 'config.php';
            return isset($pdo) && $pdo instanceof PDO;
        }
        return false;
    } catch (Exception $e) {
        return false;
    }
}

function logStep($message, $type = 'info') {
    $class = $type;
    echo "<div class='step $class'>$message</div>";
    echo "<script>window.scrollTo(0, document.body.scrollHeight);</script>";
    flush();
    ob_flush();
}

// Kod içeriklerini döndüren fonksiyonlar
function getWidgetSettingsCode() {
    return '<?php
namespace App\Lib;

class WidgetSettings {
    private $pdo;
    private $default_settings = [
        "widget_position" => "right",
        "widget_accent_color" => "#3b82f6",
        "widget_background_color" => "#ffffff",
        "widget_font_family" => "Inter",
        "widget_opacity" => "0.95",
        "widget_border_radius" => "15",
        "widget_hover_behavior" => "auto",
        "widget_show_contact" => "1",
        "widget_contact_phone" => "+90 (212) 555-0123",
        "widget_contact_email" => "info@hotelmarina.com",
        "widget_glassmorphism" => "0",
        "widget_neon_effect" => "0",
        "widget_pulse_animation" => "0",
        "widget_custom_css" => "",
        "widget_enabled" => "1",
        "widget_mobile_position" => "bottom"
    ];

    public function __construct(\PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getAllSettings() {
        $stmt = $this->pdo->query("SELECT setting_key, setting_value FROM widget_settings");
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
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
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }
}
?>';
}

function getWidgetJSCode() {
    return 'class ReservationWidget {
    constructor(config = {}) {
        this.config = {
            position: config.position || "right",
            accentColor: config.accentColor || "#3b82f6",
            backgroundColor: config.backgroundColor || "#ffffff",
            fontFamily: config.fontFamily || "Inter",
            opacity: config.opacity || 0.95,
            borderRadius: config.borderRadius || 15,
            hoverBehavior: config.hoverBehavior || "auto",
            showContact: config.showContact !== false,
            contactPhone: config.contactPhone || "+90 (212) 555-0123",
            contactEmail: config.contactEmail || "info@hotelmarina.com",
            redirectUrl: config.redirectUrl || "/rezervasyon.php",
            language: config.language || "en",
            ...config
        };
        
        this.isCollapsed = true;
        this.init();
    }

    init() {
        this.loadCSS();
        this.createWidget();
        this.bindEvents();
    }

    loadCSS() {
        const css = `
            .rw-widget {
                font-family: ${this.config.fontFamily}, sans-serif;
                position: fixed;
                z-index: 999999;
                background: ${this.config.backgroundColor};
                border-radius: ${this.config.borderRadius}px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
                transition: all 0.4s ease;
                width: 350px;
                max-height: 80vh;
                overflow-y: auto;
                color: #1f2937;
            }
            
            .rw-widget.rw-position-right {
                right: 20px;
                top: 50%;
                transform: translateY(-50%);
            }
            
            .rw-widget.rw-collapsed {
                width: 60px !important;
                height: 60px !important;
                overflow: hidden;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 50% !important;
            }
            
            .rw-form-input, .rw-form-select {
                background: rgba(255, 255, 255, 0.9);
                border: 2px solid #e5e7eb;
                border-radius: 8px;
                padding: 12px;
                font-size: 14px;
                width: 100%;
            }
            
            .rw-btn {
                background: ${this.config.accentColor};
                color: white;
                border: none;
                border-radius: 8px;
                padding: 12px 20px;
                font-weight: 600;
                cursor: pointer;
                width: 100%;
            }
        `;
        
        const style = document.createElement("style");
        style.textContent = css;
        document.head.appendChild(style);
    }

    createWidget() {
        const widget = document.createElement("div");
        widget.className = `rw-widget rw-position-${this.config.position} rw-collapsed`;
        widget.id = "reservation-widget";
        
        widget.innerHTML = `
            <div id="rw-collapsed">
                <svg width="24" height="24" fill="${this.config.accentColor}" viewBox="0 0 24 24">
                    <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
                </svg>
            </div>
            <div id="rw-expanded" style="display: none; padding: 24px;">
                <h3>🏨 Reservation</h3>
                <form style="display: flex; flex-direction: column; gap: 16px;">
                    <input type="date" id="rw-checkin" class="rw-form-input" placeholder="Check-in">
                    <input type="date" id="rw-checkout" class="rw-form-input" placeholder="Check-out">
                    <select id="rw-adults" class="rw-form-select">
                        <option value="1">1 Adult</option>
                        <option value="2">2 Adults</option>
                    </select>
                    <button type="button" onclick="window.reservationWidget.search()" class="rw-btn">
                        Search Rooms
                    </button>
                </form>
            </div>
        `;
        
        document.body.appendChild(widget);
        this.widget = widget;
    }

    bindEvents() {
        if (this.config.hoverBehavior === "auto") {
            this.widget.addEventListener("mouseenter", () => this.expand());
            this.widget.addEventListener("mouseleave", () => this.collapse());
        }
        this.setDefaultDates();
    }

    expand() {
        if (!this.isCollapsed) return;
        this.widget.classList.remove("rw-collapsed");
        document.getElementById("rw-collapsed").style.display = "none";
        document.getElementById("rw-expanded").style.display = "block";
        this.isCollapsed = false;
    }

    collapse() {
        if (this.isCollapsed) return;
        this.widget.classList.add("rw-collapsed");
        document.getElementById("rw-expanded").style.display = "none";
        document.getElementById("rw-collapsed").style.display = "flex";
        this.isCollapsed = true;
    }

    setDefaultDates() {
        const today = new Date();
        const tomorrow = new Date(today);
        tomorrow.setDate(tomorrow.getDate() + 1);
        
        document.getElementById("rw-checkin").value = this.formatDate(today);
        document.getElementById("rw-checkout").value = this.formatDate(tomorrow);
    }

    formatDate(date) {
        return date.toISOString().split("T")[0];
    }

    search() {
        const checkin = document.getElementById("rw-checkin").value;
        const checkout = document.getElementById("rw-checkout").value;
        const adults = document.getElementById("rw-adults").value;
        
        const params = new URLSearchParams({
            checkin,
            checkout,
            adults
        });
        
        window.location.href = `${this.config.redirectUrl}?${params.toString()}`;
    }
}

window.ReservationWidget = ReservationWidget;

document.addEventListener("DOMContentLoaded", function() {
    if (typeof window.reservationWidgetConfig !== "undefined") {
        window.reservationWidget = new ReservationWidget(window.reservationWidgetConfig);
    }
});';
}

function getWidgetEmbedCode() {
    return '<?php
require_once __DIR__ . "/../lib/WidgetSettings.php";

try {
    $widgetSettings = new App\Lib\WidgetSettings($pdo);
    $settings = $widgetSettings->getAllSettings();

    if (!$settings["widget_enabled"]) {
        return;
    }

    $jsConfig = [
        "position" => $settings["widget_position"],
        "accentColor" => $settings["widget_accent_color"],
        "backgroundColor" => $settings["widget_background_color"],
        "fontFamily" => $settings["widget_font_family"],
        "opacity" => (float)$settings["widget_opacity"],
        "borderRadius" => (int)$settings["widget_border_radius"],
        "hoverBehavior" => $settings["widget_hover_behavior"],
        "showContact" => (bool)$settings["widget_show_contact"],
        "contactPhone" => $settings["widget_contact_phone"],
        "contactEmail" => $settings["widget_contact_email"],
        "redirectUrl" => "/rezervasyon.php",
        "language" => "en"
    ];
} catch (Exception $e) {
    return;
}
?>

<script>
window.reservationWidgetConfig = <?php echo json_encode($jsConfig); ?>;
</script>
<script src="/js/reservation_widget.js"></script>
';
}

function getAdminPanelCode() {
    return '<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/auth_check.php";
require_once __DIR__ . "/../lib/WidgetSettings.php";

$widgetSettings = new App\Lib\WidgetSettings($pdo);
$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $settings = [
        "widget_position" => $_POST["widget_position"] ?? "right",
        "widget_accent_color" => $_POST["widget_accent_color"] ?? "#3b82f6",
        "widget_background_color" => $_POST["widget_background_color"] ?? "#ffffff",
        "widget_font_family" => $_POST["widget_font_family"] ?? "Inter",
        "widget_opacity" => $_POST["widget_opacity"] ?? "0.95",
        "widget_border_radius" => $_POST["widget_border_radius"] ?? "15",
        "widget_hover_behavior" => $_POST["widget_hover_behavior"] ?? "auto",
        "widget_contact_phone" => $_POST["widget_contact_phone"] ?? "",
        "widget_contact_email" => $_POST["widget_contact_email"] ?? "",
        "widget_show_contact" => isset($_POST["widget_show_contact"]) ? "1" : "0",
        "widget_enabled" => isset($_POST["widget_enabled"]) ? "1" : "0"
    ];
    
    if ($widgetSettings->updateMultipleSettings($settings)) {
        $message = "Widget settings updated successfully.";
        $message_type = "success";
    } else {
        $message = "Error updating settings.";
        $message_type = "error";
    }
}

$current_settings = $widgetSettings->getAllSettings();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Widget Settings</title>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <?php include __DIR__ . "/../includes/admin_sidebar.php"; ?>
        
        <div class="flex-1 p-6">
            <h1 class="text-3xl font-bold mb-8">Widget Settings</h1>
            
            <?php if ($message): ?>
            <div class="mb-6 p-4 rounded-lg <?php echo $message_type === \"success\" ? \"bg-green-100 text-green-700\" : \"bg-red-100 text-red-700\"; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
            <?php endif; ?>

            <form method="POST" class="bg-white p-6 rounded-lg shadow-lg">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Position</label>
                        <select name="widget_position" class="w-full p-3 border border-gray-300 rounded-lg">
                            <option value="right" <?php echo $current_settings["widget_position"] === "right" ? "selected" : ""; ?>>Right</option>
                            <option value="left" <?php echo $current_settings["widget_position"] === "left" ? "selected" : ""; ?>>Left</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Theme Color</label>
                        <input type="color" name="widget_accent_color" 
                               value="<?php echo htmlspecialchars($current_settings["widget_accent_color"]); ?>"
                               class="w-full h-12 border border-gray-300 rounded-lg">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                        <input type="text" name="widget_contact_phone" 
                               value="<?php echo htmlspecialchars($current_settings["widget_contact_phone"]); ?>"
                               class="w-full p-3 border border-gray-300 rounded-lg">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" name="widget_contact_email" 
                               value="<?php echo htmlspecialchars($current_settings["widget_contact_email"]); ?>"
                               class="w-full p-3 border border-gray-300 rounded-lg">
                    </div>
                </div>
                
                <div class="mt-6 space-y-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="widget_enabled" value="1" 
                               <?php echo $current_settings["widget_enabled"] ? "checked" : ""; ?>
                               class="rounded border-gray-300 text-blue-600">
                        <span class="ml-2 text-sm text-gray-600">Enable Widget</span>
                    </label>
                    
                    <label class="flex items-center">
                        <input type="checkbox" name="widget_show_contact" value="1" 
                               <?php echo $current_settings["widget_show_contact"] ? "checked" : ""; ?>
                               class="rounded border-gray-300 text-blue-600">
                        <span class="ml-2 text-sm text-gray-600">Show Contact Info</span>
                    </label>
                </div>
                
                <button type="submit" class="mt-6 bg-blue-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-blue-700">
                    Save Settings
                </button>
            </form>
        </div>
    </div>
</body>
</html>';
}

function getAPICode() {
    return '<?php
header("Content-Type: application/json");
require_once "../config.php";
require_once "../lib/WidgetSettings.php";

try {
    $widgetSettings = new App\Lib\WidgetSettings($pdo);
    $settings = $widgetSettings->getAllSettings();

    if (!$settings["widget_enabled"]) {
        http_response_code(404);
        echo json_encode(["error" => "Widget is disabled"]);
        exit;
    }

    $response = [
        "position" => $settings["widget_position"],
        "accentColor" => $settings["widget_accent_color"],
        "backgroundColor" => $settings["widget_background_color"],
        "fontFamily" => $settings["widget_font_family"],
        "opacity" => (float)$settings["widget_opacity"],
        "borderRadius" => (int)$settings["widget_border_radius"],
        "hoverBehavior" => $settings["widget_hover_behavior"],
        "showContact" => (bool)$settings["widget_show_contact"],
        "contactPhone" => $settings["widget_contact_phone"],
        "contactEmail" => $settings["widget_contact_email"]
    ];

    echo json_encode($response);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Server error"]);
}
?>';
}
?>