<?php
$page_title = $data['title'] ?? 'Otel Adı';
$current_page = $_GET['page'] ?? 'anasayfa';
$current_language = $_SESSION['language'] ?? 'tr';

// SEO Repository'yi dahil et
require_once __DIR__ . '/../lib/SEORepository.php';
$seoRepo = new \App\Lib\SEORepository($pdo);

$homepage_seo = [];
$site_settings = [];
$menu_pages = [];
$seo_settings = [];

if (isset($pdo)) {
    try {
        $stmt = $pdo->query("SELECT p.slug, pt.title FROM pages p JOIN page_translations pt ON p.id = pt.page_id WHERE p.is_published = 1 AND pt.language_code = 'tr' ORDER BY p.sort_order ASC, p.id ASC");
        $menu_pages = $stmt->fetchAll();
        
        // SEO ayarlarını al
        $seo_settings = $seoRepo->getSEOSettings($current_page, $current_language);
        
        // Eski homepage SEO (geriye uyumluluk için)
        $homepage_seo = $pdo->query("SELECT * FROM homepage_seo LIMIT 1")->fetch();
        
        // Site settings (theme/analytics)
        $site_settings = $pdo->query("SELECT setting_key, setting_value FROM settings")
                              ->fetchAll(PDO::FETCH_KEY_PAIR);
    } catch (Exception $e) { 
        $menu_pages = []; 
        $seo_settings = false;
    }
}

// Dinamik title belirleme
$dynamic_title = $page_title;
if ($seo_settings && !empty($seo_settings['title'])) {
    $dynamic_title = $seo_settings['title'];
} elseif (!empty($homepage_seo['meta_title'])) {
    $dynamic_title = $homepage_seo['meta_title'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($dynamic_title); ?></title>
    
    <!-- Meta Description -->
    <?php 
    $meta_description = '';
    if ($seo_settings && !empty($seo_settings['meta_description'])) {
        $meta_description = $seo_settings['meta_description'];
    } elseif (!empty($homepage_seo['meta_description'])) {
        $meta_description = $homepage_seo['meta_description'];
    }
    if ($meta_description): ?>
    <meta name="description" content="<?php echo htmlspecialchars($meta_description); ?>">
    <?php endif; ?>
    
    <!-- Meta Keywords -->
    <?php 
    $meta_keywords = '';
    if ($seo_settings && !empty($seo_settings['meta_keywords'])) {
        $meta_keywords = $seo_settings['meta_keywords'];
    } elseif (!empty($homepage_seo['meta_keywords'])) {
        $meta_keywords = $homepage_seo['meta_keywords'];
    }
    if ($meta_keywords): ?>
    <meta name="keywords" content="<?php echo htmlspecialchars($meta_keywords); ?>">
    <?php endif; ?>
    
    <!-- Open Graph Tags -->
    <?php 
    $og_title = '';
    if ($seo_settings && !empty($seo_settings['og_title'])) {
        $og_title = $seo_settings['og_title'];
    } elseif (!empty($homepage_seo['og_title'])) {
        $og_title = $homepage_seo['og_title'];
    }
    if ($og_title): ?>
    <meta property="og:title" content="<?php echo htmlspecialchars($og_title); ?>">
    <?php endif; ?>
    
    <?php 
    $og_description = '';
    if ($seo_settings && !empty($seo_settings['og_description'])) {
        $og_description = $seo_settings['og_description'];
    } elseif (!empty($homepage_seo['og_description'])) {
        $og_description = $homepage_seo['og_description'];
    }
    if ($og_description): ?>
    <meta property="og:description" content="<?php echo htmlspecialchars($og_description); ?>">
    <?php endif; ?>
    
    <?php 
    $og_image = '';
    if ($seo_settings && !empty($seo_settings['og_image'])) {
        $og_image = $seo_settings['og_image'];
    } elseif (!empty($homepage_seo['og_image'])) {
        $og_image = $homepage_seo['og_image'];
    }
    if ($og_image): ?>
    <meta property="og:image" content="<?php echo htmlspecialchars($og_image); ?>">
    <?php endif; ?>
    
    <!-- Schema Markup (eski sistem için) -->
    <?php if (!empty($homepage_seo['schema_markup'])): ?>
    <script type="application/ld+json"><?php echo $homepage_seo['schema_markup']; ?></script>
    <?php endif; ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <?php if (!empty($site_settings['analytics_head'])): ?>
    <?php echo $site_settings['analytics_head']; ?>
    <?php endif; ?>
    <style>
      html, body { height: 100%; margin: 0; padding: 0; }
      #site-container { display: flex; flex-direction: column; min-height: 100%; }
      main { flex-grow: 1; }
      <?php if (!empty($site_settings['header_bg_color']) && empty($site_settings['header_transparent'])): ?>
      header.bg-gray-800 { background-color: <?php echo htmlspecialchars($site_settings['header_bg_color']); ?> !important; }
      <?php endif; ?>
    </style>
</head>
<body class="bg-gray-100">
<?php if (!empty($site_settings['analytics_body'])) { echo $site_settings['analytics_body']; } ?>

<div id="site-container">

    <header class="bg-gray-800 text-white p-4 shadow-lg sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center">
            <a href="index.php" class="text-xl font-bold">Otel Adı</a>
            <?php if (!empty($site_settings['header_html'])): ?>
                <?php echo $site_settings['header_html']; ?>
            <?php endif; ?>
            <nav class="space-x-4 flex items-center">
                <a href="index.php" class="hover:text-yellow-400">Anasayfa</a>
                <?php foreach ($menu_pages as $page_link): ?>
                    <a href="page_view.php?slug=<?php echo htmlspecialchars($page_link['slug']); ?>" class="hover:text-yellow-400">
                        <?php echo htmlspecialchars(strtoupper($page_link['title'])); ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>
    </header>

    <div class="bg-gray-700 p-4 sticky top-[72px] z-40 shadow-md">
        <div class="container mx-auto">
            <form action="rezervasyon.php" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                <div><label class="text-white text-sm">Giriş Tarihi</label><input type="date" name="checkin" class="w-full p-2 rounded-md bg-gray-600 text-white border-gray-500" required></div>
                <div><label class="text-white text-sm">Çıkış Tarihi</label><input type="date" name="checkout" class="w-full p-2 rounded-md bg-gray-600 text-white border-gray-500" required></div>
                <div><label class="text-white text-sm">Yetişkin</label><select name="adults" class="w-full p-2 rounded-md bg-gray-600 text-white border-gray-500"><option>1</option><option selected>2</option><option>3</option><option>4</option></select></div>
                <div><label class="text-white text-sm">Çocuk</label><select name="children" class="w-full p-2 rounded-md bg-gray-600 text-white border-gray-500"><option selected>0</option><option>1</option><option>2</option></select></div>
                <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-600 text-black font-bold p-2 rounded-md">Oda Ara</button>
            </form>
        </div>
    </div>
    <main class="container mx-auto p-4 mt-4">