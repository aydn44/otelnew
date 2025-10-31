<?php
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
?>