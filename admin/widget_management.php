<?php
// ----> BU KODLARI EKLEYİN <----
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// ----> EKLENECEK KODLARIN SONU <----

require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/auth_check.php";
// ... dosyanın geri kalanı ...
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
            <div class="mb-6 p-4 rounded-lg <?php echo $message_type === "success" ? "bg-green-100 text-green-700" : "bg-red-100 text-red-700"; ?>">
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
</html>