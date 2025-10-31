<?php
/**
 * Çok Dilli Admin Form Helper Fonksiyonları
 * 
 * Admin panelinde çok dilli içerik girişi için gerekli HTML ve JavaScript
 * elementlerini oluşturan yardımcı fonksiyonlar.
 */

/**
 * Dil sekmelerini render eder
 * 
 * @param array $languages - Aktif diller dizisi
 * @param string $prefix - Form prefix'i (slider, section, feature, vb.)
 * @return string - HTML çıktısı
 */
function renderLanguageTabs($languages, $prefix = 'content') {
    $html = '<div class="border-b border-gray-200 mb-4">';
    $html .= '<div class="flex space-x-2 overflow-x-auto">';
    
    foreach ($languages as $index => $lang) {
        $active = $index === 0 ? 'bg-blue-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200';
        $flag = getLangFlag($lang['code']);
        
        $html .= sprintf(
            '<button type="button" class="lang-tab px-4 py-2 rounded-t-lg font-medium whitespace-nowrap %s" data-lang="%s" data-prefix="%s">
                <span class="mr-2">%s</span>%s
            </button>',
            $active,
            $lang['code'],
            $prefix,
            $flag,
            htmlspecialchars($lang['name'])
        );
    }
    
    $html .= '</div></div>';
    return $html;
}

/**
 * Çok dilli text/textarea input render eder
 * 
 * @param string $fieldName - Alan adı (title, subtitle, vb.)
 * @param string $label - Görünen label
 * @param array $languages - Aktif diller
 * @param array $values - Mevcut değerler (düzenleme modunda)
 * @param bool $isTextarea - Textarea mı yoksa input mu?
 * @param string $placeholder - Placeholder metni
 * @return string - HTML çıktısı
 */
function renderMultilangInput($fieldName, $label, $languages, $values = [], $isTextarea = false, $placeholder = '') {
    $html = '<div class="mb-4">';
    $html .= sprintf('<label class="block text-sm font-medium mb-2">%s <span class="text-xs text-gray-500">(Çok Dilli)</span></label>', htmlspecialchars($label));
    
    foreach ($languages as $index => $lang) {
        $langCode = $lang['code'];
        $display = $index === 0 ? 'block' : 'none';
        $value = $values[$langCode] ?? '';
        $flag = getLangFlag($langCode);
        
        $html .= sprintf('<div class="lang-input" data-lang="%s" style="display: %s;">', $langCode, $display);
        $html .= sprintf('<div class="flex items-center mb-2"><span class="mr-2">%s</span><span class="text-sm text-gray-600">%s</span></div>', 
            $flag, 
            htmlspecialchars($lang['name'])
        );
        
        if ($isTextarea) {
            $html .= sprintf(
                '<textarea name="%s_%s" id="%s_%s" class="w-full border rounded-lg px-3 py-2" rows="3" placeholder="%s">%s</textarea>',
                $fieldName,
                $langCode,
                $fieldName,
                $langCode,
                htmlspecialchars($placeholder),
                htmlspecialchars($value)
            );
        } else {
            $html .= sprintf(
                '<input type="text" name="%s_%s" id="%s_%s" value="%s" class="w-full border rounded-lg px-3 py-2" placeholder="%s">',
                $fieldName,
                $langCode,
                $fieldName,
                $langCode,
                htmlspecialchars($value),
                htmlspecialchars($placeholder)
            );
        }
        
        $html .= '</div>';
    }
    
    $html .= '</div>';
    return $html;
}

/**
 * Çok dilli TinyMCE Editor render eder
 * 
 * @param string $fieldName - Alan adı
 * @param string $label - Görünen label
 * @param array $languages - Aktif diller
 * @param array $values - Mevcut değerler
 * @return string - HTML çıktısı
 */
function renderMultilangTinyMCE($fieldName, $label, $languages, $values = []) {
    $html = '<div class="mb-4">';
    $html .= sprintf('<label class="block text-sm font-medium mb-2">%s <span class="text-xs text-gray-500">(Çok Dilli - Zengin Metin)</span></label>', htmlspecialchars($label));
    
    foreach ($languages as $index => $lang) {
        $langCode = $lang['code'];
        $display = $index === 0 ? 'block' : 'none';
        $value = $values[$langCode] ?? '';
        $flag = getLangFlag($langCode);
        $editorId = $fieldName . '_' . $langCode;
        
        $html .= sprintf('<div class="lang-input" data-lang="%s" style="display: %s;">', $langCode, $display);
        $html .= sprintf('<div class="flex items-center mb-2"><span class="mr-2">%s</span><span class="text-sm text-gray-600">%s</span></div>', 
            $flag, 
            htmlspecialchars($lang['name'])
        );
        
        $html .= sprintf(
            '<textarea id="%s" name="%s_%s" class="tinymce-multilang">%s</textarea>',
            $editorId,
            $fieldName,
            $langCode,
            $value
        );
        
        $html .= '</div>';
    }
    
    $html .= '</div>';
    return $html;
}

/**
 * UYUMLULUK: Eski CKEditor fonksiyonunu TinyMCE'ye yönlendir
 * Mevcut kodlar bozulmasın diye
 */
function renderMultilangCKEditor($fieldName, $label, $languages, $values = []) {
    return renderMultilangTinyMCE($fieldName, $label, $languages, $values);
}

/**
 * Dil kodu için emoji flag döndürür
 * 
 * @param string $langCode - Dil kodu (tr, en, de, ru, ar)
 * @return string - Emoji flag
 */
function getLangFlag($langCode) {
    $flags = [
        'tr' => '🇹🇷',
        'en' => '🇬🇧',
        'de' => '🇩🇪',
        'ru' => '🇷🇺',
        'ar' => '🇸🇦',
        'it' => '🇮🇹',
        'fr' => '🇫🇷'
    ];
    return $flags[$langCode] ?? '🌐';
}

/**
 * Dil sekmesi değiştirme JavaScript'i render eder
 * 
 * @return string - JavaScript kodu
 */
function renderLanguageTabsScript() {
    return <<<'JAVASCRIPT'
    <script>
    // Dil sekmesi değiştirme fonksiyonu
    document.addEventListener('DOMContentLoaded', function() {
        // Tüm dil sekmelerine event listener ekle
        document.querySelectorAll('.lang-tab').forEach(function(tab) {
            tab.addEventListener('click', function(e) {
                e.preventDefault();
                
                const langCode = this.getAttribute('data-lang');
                const prefix = this.getAttribute('data-prefix') || 'content';
                
                // Tüm sekmeleri pasif yap
                document.querySelectorAll('.lang-tab[data-prefix="' + prefix + '"]').forEach(function(t) {
                    t.classList.remove('bg-blue-500', 'text-white');
                    t.classList.add('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
                });
                
                // Aktif sekmeyi işaretle
                this.classList.remove('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
                this.classList.add('bg-blue-500', 'text-white');
                
                // Tüm dil inputlarını gizle
                document.querySelectorAll('.lang-input').forEach(function(input) {
                    input.style.display = 'none';
                });
                
                // Seçili dil inputlarını göster
                document.querySelectorAll('.lang-input[data-lang="' + langCode + '"]').forEach(function(input) {
                    input.style.display = 'block';
                });
            });
        });
        
        // TinyMCE'yi başlat (çok dilli editörler için)
        if (typeof tinymce !== 'undefined') {
            tinymce.init({
                selector: '.tinymce-multilang',
                height: 300,
                menubar: false,
                plugins: [
                    'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                    'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                    'insertdatetime', 'media', 'table', 'help', 'wordcount'
                ],
                toolbar: 'undo redo | blocks | bold italic forecolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
                content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; font-size: 14px; }',
                branding: false,
                promotion: false
            });
        }
    });
    </script>
JAVASCRIPT;
}
