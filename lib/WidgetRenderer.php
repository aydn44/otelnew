<?php
namespace App\Lib;

class WidgetRenderer {
    private $pdo;
    private $currentPage;
    private $currentLang;
    
    public function __construct($pdo, $currentPage = 'anasayfa', $currentLang = 'tr') {
        $this->pdo = $pdo;
        $this->currentPage = $currentPage;
        $this->currentLang = $currentLang;
    }
    
    /**
     * Belirtilen konumdaki widget'ları render eder
     */
    public function renderPosition($position, $isMobile = false) {
        $widgets = $this->getWidgetsForPosition($position, $isMobile);
        
        if (empty($widgets)) {
            return '';
        }
        
        $html = '<div class="widget-container widget-' . htmlspecialchars($position) . '" data-position="' . htmlspecialchars($position) . '">';
        
        foreach ($widgets as $widget) {
            $html .= $this->renderWidget($widget);
        }
        
        $html .= '</div>';
        
        return $html;
    }
    
    /**
     * Tüm widget'ları render eder (her konum için)
     */
    public function renderAll($isMobile = false) {
        $positions = ['top-left', 'top-center', 'top-right', 'bottom-left', 'bottom-center', 'bottom-right'];
        $html = '';
        
        foreach ($positions as $position) {
            $html .= $this->renderPosition($position, $isMobile);
        }
        
        return $html;
    }
    
    /**
     * Belirli konumdaki widget'ları veritabanından çeker
     */
    private function getWidgetsForPosition($position, $isMobile) {
        $deviceCondition = $isMobile ? 'w.show_on_mobile = 1' : 'w.show_on_desktop = 1';
        
        $stmt = $this->pdo->prepare("
            SELECT w.*, 
                   wt.title as translation_title,
                   wt.content as translation_content,
                   wt.button_text as translation_button_text,
                   wtype.display_name, wtype.icon
            FROM widgets w
            LEFT JOIN widget_translations wt ON w.id = wt.widget_id AND wt.language_code = ?
            LEFT JOIN widget_types wtype ON w.widget_type = wtype.name
            WHERE w.position = ? 
            AND w.is_active = 1 
            AND $deviceCondition
            ORDER BY w.display_order ASC
        ");
        
        $stmt->execute([$this->currentLang, $position]);
        $widgets = $stmt->fetchAll();
        
        // Sayfa filtreleme
        $filtered = [];
        foreach ($widgets as $widget) {
            if ($this->shouldShowOnPage($widget)) {
                $filtered[] = $widget;
            }
        }
        
        return $filtered;
    }
    
    /**
     * Widget'ın bu sayfada gösterilip gösterilmeyeceğini kontrol eder
     */
    private function shouldShowOnPage($widget) {
        $pages = json_decode($widget['pages'], true);
        
        if (!$pages || empty($pages)) {
            return true;
        }
        
        // Tüm sayfalarda göster
        if (in_array('all', $pages)) {
            return true;
        }
        
        // Hariç tutulan sayfa kontrolü (! ile başlayanlar)
        foreach ($pages as $page) {
            if (strpos($page, '!') === 0) {
                $excludedPage = substr($page, 1);
                if ($this->currentPage === $excludedPage) {
                    return false;
                }
            }
        }
        
        // Belirli sayfalarda göster
        return in_array($this->currentPage, $pages);
    }
    
    /**
     * Tek bir widget'ı render eder
     */
    private function renderWidget($widget) {
        $type = $widget['widget_type'];
        $settings = json_decode($widget['settings'], true) ?? [];
        
        $methodName = 'render' . ucfirst($type) . 'Widget';
        
        if (method_exists($this, $methodName)) {
            return $this->$methodName($widget, $settings);
        }
        
        return $this->renderDefaultWidget($widget, $settings);
    }
    
    /**
     * Rezervasyon Widget
     */
    private function renderReservationWidget($widget, $settings) {
        $title = $widget['translation_title'] ?? 'Rezervasyon';
        $buttonText = $widget['translation_button_text'] ?? 'Rezervasyon Yap';
        $bgColor = $settings['background_color'] ?? '#1e40af';
        $textColor = $settings['text_color'] ?? '#ffffff';
        $trigger = $settings['trigger'] ?? 'hover';
        
        $html = <<<HTML
        <div class="widget-reservation" data-widget-id="{$widget['id']}" data-trigger="{$trigger}">
            <button class="widget-btn reservation-btn" style="background: {$bgColor}; color: {$textColor};">
                <i class="fas fa-calendar-check"></i>
                <span>{$buttonText}</span>
            </button>
            <div class="widget-content reservation-form" style="background: {$bgColor}; color: {$textColor};">
                <h3 class="font-bold text-lg mb-4">{$title}</h3>
                <form action="/rezervasyon.php" method="POST" class="space-y-3">
                    <div>
                        <label class="block text-sm mb-1">Giriş Tarihi</label>
                        <input type="date" name="check_in" class="w-full px-3 py-2 rounded border text-gray-900" required>
                    </div>
                    <div>
                        <label class="block text-sm mb-1">Çıkış Tarihi</label>
                        <input type="date" name="check_out" class="w-full px-3 py-2 rounded border text-gray-900" required>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-sm mb-1">Yetişkin</label>
                            <input type="number" name="adults" value="2" min="1" class="w-full px-3 py-2 rounded border text-gray-900">
                        </div>
                        <div>
                            <label class="block text-sm mb-1">Çocuk</label>
                            <input type="number" name="children" value="0" min="0" class="w-full px-3 py-2 rounded border text-gray-900">
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-white text-blue-900 font-bold py-2 px-4 rounded hover:bg-gray-100">
                        {$buttonText}
                    </button>
                </form>
            </div>
        </div>
HTML;
        
        return $html;
    }
    
    /**
     * WhatsApp Widget
     */
    private function renderWhatsappWidget($widget, $settings) {
        $title = $widget['translation_title'] ?? 'WhatsApp Destek';
        $content = $widget['translation_content'] ?? 'Size nasıl yardımcı olabiliriz?';
        $phone = $settings['phone'] ?? '+905551234567';
        $message = $settings['message'] ?? 'Merhaba! Bilgi almak istiyorum.';
        $bgColor = $settings['background_color'] ?? '#25D366';
        $iconSize = $settings['icon_size'] ?? '60px';
        
        $whatsappLink = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $phone) . '?text=' . urlencode($message);
        
        $html = <<<HTML
        <div class="widget-whatsapp" data-widget-id="{$widget['id']}">
            <a href="{$whatsappLink}" target="_blank" class="widget-btn whatsapp-btn" style="background: {$bgColor}; width: {$iconSize}; height: {$iconSize};">
                <i class="fab fa-whatsapp" style="font-size: calc({$iconSize} * 0.6);"></i>
            </a>
            <div class="whatsapp-tooltip">{$title}</div>
        </div>
HTML;
        
        return $html;
    }
    
    /**
     * Duyuru/Kampanya Widget
     */
    private function renderAnnouncementWidget($widget, $settings) {
        $title = $widget['translation_title'] ?? 'Duyuru';
        $content = $widget['translation_content'] ?? '';
        $buttonText = $widget['translation_button_text'] ?? 'Detayları Gör';
        $bgColor = $settings['background_color'] ?? '#f59e0b';
        $textColor = $settings['text_color'] ?? '#ffffff';
        $closable = $settings['closable'] ?? true;
        $linkUrl = $settings['link_url'] ?? '#';
        
        $closeBtn = $closable ? '<button class="widget-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>' : '';
        
        $html = <<<HTML
        <div class="widget-announcement" data-widget-id="{$widget['id']}" style="background: {$bgColor}; color: {$textColor};">
            {$closeBtn}
            <div class="announcement-content">
                <h3 class="font-bold text-lg mb-2">{$title}</h3>
                <p class="mb-3">{$content}</p>
                <a href="{$linkUrl}" class="inline-block bg-white px-4 py-2 rounded font-bold" style="color: {$bgColor};">
                    {$buttonText}
                </a>
            </div>
        </div>
HTML;
        
        return $html;
    }
    
    /**
     * Varsayılan widget renderer
     */
    private function renderDefaultWidget($widget, $settings) {
        $title = $widget['translation_title'] ?? $widget['display_name'];
        $content = $widget['translation_content'] ?? '';
        $bgColor = $settings['background_color'] ?? '#3b82f6';
        $textColor = $settings['text_color'] ?? '#ffffff';
        
        return <<<HTML
        <div class="widget-default" data-widget-id="{$widget['id']}" style="background: {$bgColor}; color: {$textColor};">
            <h4 class="font-bold mb-2">{$title}</h4>
            <div>{$content}</div>
        </div>
HTML;
    }
    
    /**
     * Widget stilleri ve script'leri
     */
    public static function renderStyles() {
        return <<<'CSS'
        <style>
        /* Widget Container */
        .widget-container {
            position: fixed;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .widget-top-left { top: 20px; left: 20px; }
        .widget-top-center { top: 0; left: 50%; transform: translateX(-50%); }
        .widget-top-right { top: 20px; right: 20px; }
        .widget-bottom-left { bottom: 20px; left: 20px; }
        .widget-bottom-center { bottom: 20px; left: 50%; transform: translateX(-50%); }
        .widget-bottom-right { bottom: 20px; right: 20px; }
        
        /* Widget Button */
        .widget-btn {
            border: none;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transition: all 0.3s ease;
            position: relative;
        }
        
        .widget-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(0,0,0,0.25);
        }
        
        .widget-btn i {
            font-size: 28px;
        }
        
        /* Rezervasyon Widget */
        .widget-reservation {
            position: relative;
        }
        
        .widget-content.reservation-form {
            display: none;
            position: absolute;
            bottom: 70px;
            right: 0;
            width: 300px;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        
        .widget-reservation[data-trigger="hover"]:hover .reservation-form,
        .widget-reservation[data-trigger="hover"] .reservation-form:hover {
            display: block;
        }
        
        /* Rezervasyon form'u için hover gecikmesi */
        .widget-reservation .reservation-form {
            transition: opacity 0.3s ease;
        }
        
        .widget-reservation[data-trigger="click"] .reservation-form.active {
            display: block;
        }
        
        /* WhatsApp Widget */
        .widget-whatsapp {
            position: relative;
        }
        
        .whatsapp-btn {
            background: #25D366 !important;
            animation: pulse 2s infinite;
        }
        
        .whatsapp-tooltip {
            position: absolute;
            right: 70px;
            top: 50%;
            transform: translateY(-50%);
            background: #fff;
            padding: 8px 12px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s;
            white-space: nowrap;
            color: #333;
        }
        
        .widget-whatsapp:hover .whatsapp-tooltip {
            opacity: 1;
        }
        
        /* Duyuru Widget */
        .widget-announcement {
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            position: relative;
            max-width: 400px;
            animation: slideDown 0.5s ease;
        }
        
        .widget-close {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(255,255,255,0.2);
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            cursor: pointer;
            color: inherit;
        }
        
        /* Animasyonlar */
        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7); }
            50% { box-shadow: 0 0 0 10px rgba(37, 211, 102, 0); }
        }
        
        @keyframes slideDown {
            from { transform: translateY(-100%); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        /* Mobil Responsive */
        @media (max-width: 768px) {
            .widget-container { gap: 10px; }
            .widget-btn { width: 50px; height: 50px; }
            .widget-btn i { font-size: 24px; }
            .widget-content.reservation-form { width: 250px; }
            .widget-announcement { max-width: calc(100vw - 40px); }
        }
        </style>
CSS;
    }
    
    public static function renderScripts() {
        return <<<'JS'
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Click trigger için
            document.querySelectorAll('.widget-reservation[data-trigger="click"] .widget-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const form = this.parentElement.querySelector('.reservation-form');
                    form.classList.toggle('active');
                });
            });
            
            // Hover trigger için gelişmiş hover kontrolü
            document.querySelectorAll('.widget-reservation[data-trigger="hover"]').forEach(widget => {
                let hideTimeout;
                
                function showForm() {
                    clearTimeout(hideTimeout);
                    const form = widget.querySelector('.reservation-form');
                    if (form) {
                        form.style.display = 'block';
                    }
                }
                
                function hideFormDelayed() {
                    hideTimeout = setTimeout(() => {
                        const form = widget.querySelector('.reservation-form');
                        if (form) {
                            form.style.display = 'none';
                        }
                    }, 300); // 300ms gecikme - mouse kaydırma için zaman
                }
                
                // Widget button hover
                widget.addEventListener('mouseenter', showForm);
                widget.addEventListener('mouseleave', hideFormDelayed);
                
                // Form hover (form açık kalırken mouse form'a kaydırılırsa)
                const form = widget.querySelector('.reservation-form');
                if (form) {
                    form.addEventListener('mouseenter', showForm);
                    form.addEventListener('mouseleave', hideFormDelayed);
                }
            });
        });
        </script>
JS;
    }
}

