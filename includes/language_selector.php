<?php
/**
 * Dil Seçici Komponenti
 * Header'da görüntülenen dil değiştirici dropdown
 */

// LanguageHelper'ı yükle
if (!class_exists('LanguageHelper')) {
    require_once __DIR__ . '/../helpers/LanguageHelper.php';
}

// Global değişkenlerden pdo'yu al
$pdo = $GLOBALS['pdo'] ?? null;

if (!$pdo) {
    return; // PDO yoksa dil seçiciyi gösterme
}

// LanguageHelper instance'ı oluştur
$langHelper = new LanguageHelper($pdo);
$currentLang = $langHelper->getCurrentLanguage();
$activeLanguages = $langHelper->getActiveLanguages();

// Eğer sadece 1 dil aktifse gösterme
if (count($activeLanguages) <= 1) {
    return;
}

// Mevcut URL'i al (dil parametresi olmadan)
$currentUrl = $_SERVER['REQUEST_URI'];
$parsedUrl = parse_url($currentUrl);
$queryParams = [];
if (isset($parsedUrl['query'])) {
    parse_str($parsedUrl['query'], $queryParams);
}
unset($queryParams['lang']); // Dil parametresini kaldır
$baseUrl = $parsedUrl['path'] ?? '/';
?>

<div class="language-selector relative inline-block">
    <button id="languageDropdownBtn" class="flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-opacity-20 hover:bg-white transition-colors" style="font-family: 'Segoe UI Emoji', 'Apple Color Emoji', 'Noto Color Emoji', system-ui, -apple-system, sans-serif;">
        <span style="font-size: 1.75rem; line-height: 1; display: inline-block;">
            <?php 
            foreach ($activeLanguages as $lang) {
                if ($lang['code'] === $currentLang) {
                    $flag = $lang['flag'] ?? '🌐';
                    // KRİTİK: htmlspecialchars KULLANMA! Emoji'leri bozuyor!
                    echo $flag; // Direkt yazdır
                    break;
                }
            }
            ?>
        </span>
        <span class="uppercase font-semibold"><?php echo htmlspecialchars($currentLang); ?></span>
        <i class="fas fa-chevron-down text-sm"></i>
    </button>
    
    <div id="languageDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl z-50 overflow-hidden">
        <?php foreach ($activeLanguages as $lang): ?>
            <?php
            $queryParams['lang'] = $lang['code'];
            $langUrl = $baseUrl . '?' . http_build_query($queryParams);
            $isActive = $lang['code'] === $currentLang;
            ?>
            <a href="<?php echo htmlspecialchars($langUrl); ?>" 
               class="flex items-center space-x-3 px-4 py-3 hover:bg-gray-100 transition-colors <?php echo $isActive ? 'bg-blue-50 font-semibold' : ''; ?>"
               style="font-family: 'Segoe UI Emoji', 'Apple Color Emoji', 'Noto Color Emoji', system-ui, -apple-system, sans-serif;">
                <span style="font-size: 1.75rem; line-height: 1; display: inline-block; min-width: 30px; text-align: center;"><?php 
                    // KRİTİK: htmlspecialchars KULLANMA! Emoji bozulur!
                    $flag = $lang['flag'] ?? '🌐';
                    echo $flag; // Direkt yazdır
                ?></span>
                <div class="flex-1">
                    <div class="text-sm font-medium text-gray-900">
                        <?php echo htmlspecialchars($lang['native_name'] ?? $lang['name']); ?>
                    </div>
                    <div class="text-xs text-gray-500">
                        <?php echo htmlspecialchars($lang['name']); ?>
                    </div>
                </div>
                <?php if ($isActive): ?>
                <i class="fas fa-check text-blue-500"></i>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<style>
    /* Emoji font desteği - BAYRAKLAR İÇİN */
    .language-selector button,
    .language-selector a,
    #languageDropdownBtn,
    #languageDropdown {
        font-family: "Segoe UI Emoji", "Apple Color Emoji", "Noto Color Emoji", system-ui, -apple-system, sans-serif;
    }
    
    /* Mobil uyumlu dil seçici */
    .language-selector {
        z-index: 60;
    }
    
    @media (max-width: 768px) {
        #languageDropdown {
            right: 0;
            left: auto;
            min-width: 200px;
        }
    }
    
    /* Dropdown animasyonu */
    #languageDropdown {
        transition: all 0.3s ease;
    }
    
    #languageDropdown.show {
        display: block !important;
        animation: fadeInDown 0.3s ease;
    }
    
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<script>
    // Dropdown toggle - Tek seferlik yükleme ile
    if (!window.languageSelectorInitialized) {
        window.languageSelectorInitialized = true;
        
        (function() {
            // Sayfa yüklendikten sonra çalıştır
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initLanguageSelector);
            } else {
                initLanguageSelector();
            }
            
            function initLanguageSelector() {
                const dropdownBtn = document.getElementById('languageDropdownBtn');
                const dropdown = document.getElementById('languageDropdown');
                
                if (!dropdownBtn || !dropdown) {
                    return;
                }
                
                // Event listener sadece bir kez ekle
                if (!dropdownBtn.hasAttribute('data-listener-added')) {
                    dropdownBtn.setAttribute('data-listener-added', 'true');
                    
                    dropdownBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        
                        const isHidden = dropdown.classList.contains('hidden');
                        
                        if (isHidden) {
                            dropdown.classList.remove('hidden');
                            dropdown.classList.add('show');
                        } else {
                            dropdown.classList.add('hidden');
                            dropdown.classList.remove('show');
                        }
                    });
                    
                    // Dışarı tıklanınca kapat
                    document.addEventListener('click', function(e) {
                        if (!dropdown.classList.contains('hidden') && 
                            !dropdown.contains(e.target) && 
                            !dropdownBtn.contains(e.target)) {
                            dropdown.classList.add('hidden');
                            dropdown.classList.remove('show');
                        }
                    });
                    
                    // Dropdown içine tıklanınca kapanma
                    dropdown.addEventListener('click', function(e) {
                        e.stopPropagation();
                    });
                }
            }
        })();
    }
</script>

