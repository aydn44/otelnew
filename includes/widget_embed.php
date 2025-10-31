<?php
// Widget aktif mi kontrol et
try {
    require_once __DIR__ . '/../lib/WidgetSettings.php';
    $widgetSettings = new App\Lib\WidgetSettings($pdo);
    $settings = $widgetSettings->getAllSettings();

    if (!$settings['widget_enabled']) {
        return; // Widget devre dışı
    }

    // JavaScript config oluştur
    $jsConfig = [
        'position' => $settings['widget_position'],
        'accentColor' => $settings['widget_accent_color'],
        'backgroundColor' => $settings['widget_background_color'],
        'fontFamily' => $settings['widget_font_family'],
        'opacity' => (float)$settings['widget_opacity'],
        'borderRadius' => (int)$settings['widget_border_radius'],
        'hoverBehavior' => $settings['widget_hover_behavior'],
        'showContact' => (bool)$settings['widget_show_contact'],
        'contactPhone' => $settings['widget_contact_phone'],
        'contactEmail' => $settings['widget_contact_email'],
        'redirectUrl' => BASE_URL . '/rezervasyon.php',
        'language' => 'en'
    ];
} catch (Exception $e) {
    return; // Hata varsa widget'ı gösterme
}
?>

<!-- Widget Configuration -->
<script>
window.reservationWidgetConfig = <?php echo json_encode($jsConfig); ?>;
</script>

<!-- Widget Script -->
<script src="<?php echo BASE_URL; ?>/js/reservation_widget.js"></script>

<!-- Custom CSS -->
<?php if (!empty($settings['widget_custom_css'])): ?>
<style>
<?php echo $settings['widget_custom_css']; ?>
</style>
<?php endif; ?>