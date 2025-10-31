<?php
// pages/anasayfa.php

$pdo = $GLOBALS['pdo'] ?? null;

if (!$pdo) {
    require_once __DIR__ . '/../config.php';
    $pdo = $GLOBALS['pdo'];
}

if (!class_exists('LanguageHelper')) {
    require_once __DIR__ . '/../helpers/LanguageHelper.php';
}

$langHelper = new LanguageHelper($pdo);
$currentLangData = $langHelper->getCurrentLanguage();

if (is_string($currentLangData)) {
    $currentLang = ['code' => $currentLangData, 'name' => $currentLangData];
} elseif (is_array($currentLangData)) {
    $currentLang = $currentLangData;
} else {
    $currentLang = ['code' => 'tr', 'name' => 'Türkçe'];
}

if (!isset($currentLang['code'])) {
    $currentLang['code'] = 'tr';
}

$data['title'] = 'Hotel Öncü İstanbul - Ana Sayfa';

$seo = $pdo->query("SELECT * FROM homepage_seo LIMIT 1")->fetch();

$stmt = $pdo->prepare("
    SELECT s.*, 
           COALESCE(st.title, st_default.title) as title,
           COALESCE(st.subtitle, st_default.subtitle) as subtitle,
           COALESCE(st.button_text, st_default.button_text) as button_text
    FROM homepage_sliders s
    LEFT JOIN homepage_sliders_translations st ON s.id = st.slider_id AND st.language_code = ?
    LEFT JOIN homepage_sliders_translations st_default ON s.id = st_default.slider_id AND st_default.language_code = 'tr'
    WHERE s.is_active = 1 
    ORDER BY s.display_order ASC
");
$stmt->execute([$currentLang['code']]);
$sliders = $stmt->fetchAll();

$stmt = $pdo->prepare("
    SELECT s.*, 
           COALESCE(st.section_title, st_default.section_title, s.section_title) as title,
           COALESCE(st.section_subtitle, st_default.section_subtitle, s.section_subtitle) as subtitle,
           COALESCE(st.section_content, st_default.section_content, s.section_content) as content
    FROM homepage_sections s
    LEFT JOIN homepage_sections_translations st ON s.id = st.section_id AND st.language_code = ?
    LEFT JOIN homepage_sections_translations st_default ON s.id = st_default.section_id AND st_default.language_code = 'tr'
    WHERE s.is_active = 1 
    ORDER BY s.display_order ASC
");
$stmt->execute([$currentLang['code']]);
$sections = $stmt->fetchAll();

$stmt = $pdo->prepare("
    SELECT f.id, f.icon, f.display_order, f.is_active,
           COALESCE(ft.title, ft_default.title, f.title) as title,
           COALESCE(ft.description, ft_default.description, f.description) as description
    FROM homepage_features f
    LEFT JOIN homepage_features_translations ft ON f.id = ft.feature_id AND ft.language_code = ?
    LEFT JOIN homepage_features_translations ft_default ON f.id = ft_default.feature_id AND ft_default.language_code = 'tr'
    WHERE f.is_active = 1 
    ORDER BY f.display_order ASC
");
$stmt->execute([$currentLang['code']]);
$features = $stmt->fetchAll();

$stmt = $pdo->prepare("
    SELECT s.*, 
           COALESCE(st.stat_label, st_default.stat_label, s.stat_label) as label
    FROM homepage_stats s
    LEFT JOIN homepage_stats_translations st ON s.id = st.stat_id AND st.language_code = ?
    LEFT JOIN homepage_stats_translations st_default ON s.id = st_default.stat_id AND st_default.language_code = 'tr'
    WHERE s.is_active = 1 
    ORDER BY s.display_order ASC
");
$stmt->execute([$currentLang['code']]);
$stats = $stmt->fetchAll();

$stmt = $pdo->prepare("
    SELECT c.*, 
           COALESCE(ct.cta_title, ct_default.cta_title, c.cta_title) as title,
           COALESCE(ct.cta_subtitle, ct_default.cta_subtitle, c.cta_subtitle) as description,
           COALESCE(ct.cta_button_text, ct_default.cta_button_text, c.cta_button_text) as button_text
    FROM homepage_cta c
    LEFT JOIN homepage_cta_translations ct ON c.id = ct.cta_id AND ct.language_code = ?
    LEFT JOIN homepage_cta_translations ct_default ON c.id = ct_default.cta_id AND ct_default.language_code = 'tr'
    WHERE c.is_active = 1 
    ORDER BY c.display_order ASC
");
$stmt->execute([$currentLang['code']]);
$ctas = $stmt->fetchAll();

// ODALAR - ANA SAYFADA GÖSTERİLECEK (Admin panelden belirlenen)
$stmt = $pdo->prepare("
    SELECT 
        rt.id,
        rt.featured_image,
        rt.base_price,
        rt.currency,
        rt.capacity,
        rt.homepage_display_order,
        COALESCE(rtt.name, rtt_default.name) as name,
        COALESCE(rtt.description, rtt_default.description) as description
    FROM room_types rt
    LEFT JOIN room_type_translations rtt ON rt.id = rtt.room_type_id AND rtt.language_code = ?
    LEFT JOIN room_type_translations rtt_default ON rt.id = rtt_default.room_type_id AND rtt_default.language_code = 'tr'
    WHERE rt.is_active = 1 
    AND rt.is_featured_homepage = 1
    ORDER BY rt.homepage_display_order ASC, rt.id ASC
");
$stmt->execute([$currentLang['code']]);
$featured_room_types = $stmt->fetchAll();
$stmt->execute([$currentLang['code']]);
$featured_room_types = $stmt->fetchAll();

$google_reviews = $pdo->query("SELECT * FROM google_reviews_settings WHERE reviews_display = 1 LIMIT 1")->fetch();
?>

<style>
/* ===== HERO SLIDER - TAM EKRAN ===== */
.hero-slider {
    height: 100vh;
    width: 100%;
    max-width: 100%;
    margin: 0;
    padding: 0;
    position: relative;
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    overflow: hidden;
    border-radius: 0;
}

.swiper {
    width: 100%;
    height: 100%;
}

.hero-slider .swiper-slide {
    width: 100%;
    height: 100%;
    background-size: cover !important;
    background-position: center !important;
    background-repeat: no-repeat !important;
    position: relative;
}

.slide-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to bottom, rgba(0,0,0,0.2), rgba(0,0,0,0.4));
    display: flex;
    align-items: center;
    justify-content: center;
}

.hero-content {
    text-align: center;
    color: white;
    max-width: 800px;
    padding: 2rem;
}

.hero-content h1 {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 1rem;
    text-shadow: 3px 3px 8px rgba(0,0,0,0.9), 1px 1px 3px rgba(0,0,0,0.8);
}

.hero-content p {
    font-size: 1.25rem;
    margin-bottom: 2rem;
    text-shadow: 2px 2px 6px rgba(0,0,0,0.9), 1px 1px 3px rgba(0,0,0,0.8);
}

.hero-content a {
    display: inline-block;
    background-color: #fbbf24;
    color: black;
    font-weight: bold;
    padding: 12px 24px;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.hero-content a:hover {
    background-color: #f59e0b;
    transform: scale(1.05);
}

/* Feature Cards */
.feature-card {
    background: white;
    border-radius: 10px;
    padding: 2rem;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    height: 100%;
}

.feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.feature-card i {
    font-size: 3rem;
    color: #3b82f6;
    margin-bottom: 1rem;
}

/* Stats Section */
.stats-section {
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    color: white;
    padding: 3rem 2rem;
    margin: 2rem 0;
    border-radius: 10px;
}

.stat-item {
    text-align: center;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    display: block;
}

.stat-label {
    font-size: 1.1rem;
    opacity: 0.9;
}

/* CTA Section */
.cta-section {
    background-size: cover;
    background-position: center;
    position: relative;
    border-radius: 10px;
    overflow: hidden;
    margin: 2rem 0;
}

.cta-overlay {
    background: rgba(0,0,0,0.7);
    padding: 4rem 2rem;
}

.cta-content {
    text-align: center;
    color: white;
}

.cta-content h2 {
    font-size: 2rem;
    font-weight: bold;
    margin-bottom: 1rem;
}

.cta-content p {
    font-size: 1.1rem;
    margin-bottom: 2rem;
}

.cta-content a {
    display: inline-block;
    background-color: #fbbf24;
    color: black;
    font-weight: bold;
    padding: 12px 24px;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.cta-content a:hover {
    background-color: #f59e0b;
}

/* Features Section */
.features-section {
    padding: 3rem 2rem;
    background: #f9fafb;
}

.features-section h2 {
    font-size: 2.5rem;
    font-weight: bold;
    text-align: center;
    margin-bottom: 1rem;
    color: #1f2937;
}

.features-section p {
    text-align: center;
    color: #6b7280;
    margin-bottom: 3rem;
}

/* Room Cards */
.room-card {
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    overflow: hidden;
    transition: all 0.3s ease;
    background: white;
}

.room-card:hover {
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.room-image {
    width: 100%;
    height: 250px;
    background: #e5e7eb;
    overflow: hidden;
}

.room-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.room-card:hover .room-image img {
    transform: scale(1.05);
}

.room-info {
    padding: 1.5rem;
}

.room-name {
    font-size: 1.25rem;
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 0.5rem;
}

.room-description {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-bottom: 0.75rem;
    color: #6b7280;
}

.room-price {
    color: #3b82f6;
    font-weight: bold;
    font-size: 1.25rem;
    margin-bottom: 1rem;
}

.room-button {
    width: 100%;
    background-color: #fbbf24;
    color: black;
    font-weight: bold;
    padding: 10px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
    text-align: center;
}

.room-button:hover {
    background-color: #f59e0b;
    transform: translateY(-2px);
}

/* Review Cards */
.review-card {
    transition: all 0.3s ease;
    border: 1px solid #e5e7eb;
}

.review-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    border-color: #3b82f6;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

.animate-spin {
    animation: spin 1s linear infinite;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Responsive */
@media (max-width: 768px) {
    .hero-content h1 {
        font-size: 2rem;
    }
    
    .hero-content p {
        font-size: 1rem;
    }
    
    .stat-number {
        font-size: 2rem;
    }
    
    .room-image {
        height: 180px;
    }
}
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<!-- Hero Slider - TAM EKRAN -->
<?php if (!empty($sliders)): ?>
<div class="hero-slider">
    <div class="swiper heroSwiper">
        <div class="swiper-wrapper">
            <?php foreach ($sliders as $slider): 
                $title = $slider['title'] ?? '';
                $subtitle = $slider['subtitle'] ?? '';
                $buttonText = $slider['button_text'] ?? '';
            ?>
            <div class="swiper-slide" style="background-image: url('<?php echo htmlspecialchars($slider['image_url'] ?: '/assets/images/default-slider.jpg'); ?>');">
                <?php if (!empty($title) || !empty($subtitle) || (!empty($buttonText) && !empty($slider['button_url']))): ?>
                <div class="slide-overlay">
                    <div class="hero-content">
                        <?php if (!empty($title) && trim($title) !== ''): ?>
                        <h1><?php echo htmlspecialchars($title); ?></h1>
                        <?php endif; ?>
                        <?php if (!empty($subtitle) && trim($subtitle) !== ''): ?>
                        <p><?php echo htmlspecialchars($subtitle); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($buttonText) && !empty($slider['button_url'])): ?>
                        <a href="<?php echo htmlspecialchars($slider['button_url']); ?>">
                            <?php echo htmlspecialchars($buttonText); ?>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
</div>
<?php else: ?>
<div class="hero-slider">
    <div class="slide-overlay">
        <div class="hero-content">
            <h1>Hotel Öncü İstanbul'a Hoş Geldiniz</h1>
            <p>Konfor ve lüksün buluştuğu nokta</p>
            <a href="/rezervasyon">Rezervasyon Yap</a>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Features Section -->
<?php if (!empty($features)): ?>
<section class="features-section">
    <h2>Özelliklerimiz</h2>
    <p>Hotel Öncü İstanbul'un sunduklarını keşfedin</p>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($features as $index => $feature): ?>
        <div class="feature-card" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
            <?php if (!empty($feature['icon'])): ?>
            <i class="fas <?php echo htmlspecialchars($feature['icon']); ?>"></i>
            <?php endif; ?>
            <h4 class="text-xl font-semibold mb-3 text-gray-800"><?php echo htmlspecialchars($feature['title'] ?? 'Başlık Yok'); ?></h4>
            <p class="text-gray-600"><?php echo htmlspecialchars($feature['description'] ?? ''); ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Rooms Section -->
<?php if (!empty($featured_room_types)): ?>
<section class="py-12 px-4 bg-white">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-3xl font-bold text-center mb-2 text-gray-800">Odalarımız</h2>
        <p class="text-center text-gray-600 mb-8">Konfor ve konukseverlikle tasarlanan oda seçeneklerimiz</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($featured_room_types as $room): ?>
            <div class="room-card" data-aos="fade-up">
                <div class="room-image">
                    <?php if (!empty($room['featured_image'])):
                        $image_url = htmlspecialchars($room['featured_image']);
                        $alt_text = htmlspecialchars($room['name'] ?? 'Oda');
                    ?>
                    <img src="/uploads/<?php echo $image_url; ?>" alt="<?php echo $alt_text; ?>" onerror="this.src='/uploads/placeholder.jpg'">
                    <?php else: ?>
                    <div class="w-full h-full bg-gradient-to-br from-gray-300 to-gray-400 flex items-center justify-center">
                        <i class="fas fa-image text-gray-500 text-4xl"></i>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="room-info">
                    <h3 class="room-name"><?php echo htmlspecialchars($room['name'] ?? 'Oda Adı Mevcut Değil'); ?></h3>
                    <div class="room-description mb-3">
                        <?php 
                            $description = strip_tags($room['description'] ?? '');
                            echo substr($description, 0, 100);
                            echo strlen($description) > 100 ? '...' : ''; 
                        ?>
                    </div>
                    <?php if (!empty($room['capacity'])): ?>
                    <p class="text-sm text-gray-500 mb-2">
                        <i class="fas fa-users mr-1"></i><?php echo htmlspecialchars($room['capacity']); ?> Kişi
                    </p>
                    <?php endif; ?>
                    <?php if (!empty($room['base_price'])): ?>
                    <div class="room-price">
                        <?php echo htmlspecialchars($room['base_price']); ?> <?php echo htmlspecialchars($room['currency']); ?> / Gece
                    </div>
                    <?php endif; ?>
                    <a href="<?php echo BASE_URL; ?>/rezervasyon.php" class="room-button">
                        Rezervasyon Yap
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Dynamic Sections -->
<?php foreach ($sections as $section): 
    $sectionTitle = $section['title'] ?? '';
    $sectionSubtitle = $section['subtitle'] ?? '';
    $sectionContent = $section['content'] ?? '';
?>
    <?php if ($section['section_type'] == 'about'): ?>
    <?php echo $sectionContent; ?>
    
    <?php elseif ($section['section_type'] == 'faq'): ?>
    <?php echo $sectionContent; ?>
    
    <?php else: ?>
    <?php echo $sectionContent; ?>
    <?php endif; ?>
<?php endforeach; ?>

<!-- Stats Section -->
<?php if (!empty($stats)): ?>
<div class="stats-section">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <?php foreach ($stats as $stat): 
            $statLabel = $stat['label'] ?? '';
        ?>
        <div class="stat-item" data-aos="zoom-in">
            <?php if (!empty($stat['stat_icon'])): ?>
            <i class="fas <?php echo htmlspecialchars($stat['stat_icon']); ?> text-4xl mb-3"></i>
            <?php endif; ?>
            <span class="stat-number" data-target="<?php echo htmlspecialchars($stat['stat_number']); ?>">0</span>
            <span class="stat-label"><?php echo htmlspecialchars($statLabel); ?></span>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- CTA Sections -->
<?php foreach ($ctas as $cta): 
    $ctaTitle = $cta['title'] ?? '';
    $ctaSubtitle = $cta['description'] ?? '';
    $ctaButtonText = $cta['button_text'] ?? '';
?>
<div class="cta-section" style="background-image: url('<?php echo htmlspecialchars($cta['cta_background_image'] ?? ''); ?>'); background-color: <?php echo htmlspecialchars($cta['cta_background_color'] ?? '#1e40af'); ?>;">
    <div class="cta-overlay">
        <div class="cta-content">
            <h2><?php echo htmlspecialchars($ctaTitle); ?></h2>
            <?php if (!empty($ctaSubtitle)): ?>
            <p><?php echo htmlspecialchars($ctaSubtitle); ?></p>
            <?php endif; ?>
            <?php if (!empty($ctaButtonText) && !empty($cta['cta_button_url'])): ?>
            <a href="<?php echo htmlspecialchars($cta['cta_button_url']); ?>">
                <?php echo htmlspecialchars($ctaButtonText); ?>
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
<?php if (!empty($sliders)): ?>
var swiper = new Swiper(".heroSwiper", {
    loop: true,
    autoplay: {
        delay: 5000,
        disableOnInteraction: false,
    },
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
});
<?php endif; ?>

AOS.init({
    duration: 1000,
    once: true
});

const counters = document.querySelectorAll('.stat-number');
const speed = 200;

counters.forEach(counter => {
    const animate = () => {
        const value = +counter.getAttribute('data-target');
        const data = +counter.innerText;
        const time = value / speed;
        
        if (data < value) {
            counter.innerText = Math.ceil(data + time);
            setTimeout(animate, 1);
        } else {
            counter.innerText = value;
        }
    }
    
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animate();
                observer.unobserve(entry.target);
            }
        });
    });
    
    observer.observe(counter);
});
</script>