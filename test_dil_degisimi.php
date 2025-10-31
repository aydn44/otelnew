<?php
/**
 * DİL DEĞİŞİMİ TEST - Sayfalar Dil Değişiyor mu?
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers/LanguageHelper.php';
require_once __DIR__ . '/lib/PageRepository.php';

$pdo = $GLOBALS['pdo'];
$langHelper = new LanguageHelper($pdo);
$pageRepo = new App\Lib\PageRepository($pdo);

// Test için dil parametresini al
$testLang = $_GET['lang'] ?? 'tr';
$langHelper = new LanguageHelper($pdo);

// Dili zorla değiştir
$_SESSION['language'] = $testLang;

$currentLang = $langHelper->getCurrentLanguage();
$activeLanguages = $langHelper->getActiveLanguages();

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="<?php echo $currentLang; ?>">
<head>
    <meta charset="UTF-8">
    <title>🧪 Dil Değişim Testi</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            margin: 0;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 {
            color: #2563eb;
            text-align: center;
            margin-bottom: 30px;
        }
        .lang-switcher {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 30px 0;
            flex-wrap: wrap;
        }
        .lang-btn {
            display: inline-block;
            padding: 12px 25px;
            background: #f3f4f6;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            text-decoration: none;
            color: #374151;
            font-weight: bold;
            transition: all 0.3s;
        }
        .lang-btn:hover {
            background: #e5e7eb;
            transform: translateY(-2px);
        }
        .lang-btn.active {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
        }
        .test-section {
            background: #f9fafb;
            border-radius: 10px;
            padding: 25px;
            margin: 25px 0;
            border-left: 5px solid #2563eb;
        }
        .test-section h2 {
            color: #1f2937;
            margin-top: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th {
            background: #2563eb;
            color: white;
            padding: 12px;
            text-align: left;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
        }
        tr:hover {
            background: #f3f4f6;
        }
        .success {
            color: #059669;
            font-weight: bold;
        }
        .error {
            color: #dc2626;
            font-weight: bold;
        }
        .content-preview {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 5px;
            padding: 15px;
            max-height: 200px;
            overflow-y: auto;
            font-size: 0.9em;
            line-height: 1.6;
        }
        .flag {
            font-size: 24px;
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Dil Değişim Testi</h1>
        
        <div style="text-align: center; font-size: 1.5em; margin: 20px 0;">
            Mevcut Dil: <strong style="color: #2563eb;"><?php echo strtoupper($currentLang); ?></strong>
        </div>
        
        <div class="lang-switcher">
            <?php foreach ($activeLanguages as $lang): ?>
                <a href="?lang=<?php echo $lang['code']; ?>" 
                   class="lang-btn <?php echo $lang['code'] === $currentLang ? 'active' : ''; ?>">
                    <span class="flag"><?php echo $lang['flag'] ?? '🌐'; ?></span>
                    <?php echo htmlspecialchars($lang['native_name'] ?? $lang['name']); ?>
                </a>
            <?php endforeach; ?>
        </div>
        
        <?php
        // Test 1: Menü sayfaları
        echo '<div class="test-section">';
        echo '<h2>1️⃣ Menü Sayfaları (getMenuPages)</h2>';
        $menuPages = $pageRepo->getMenuPages($currentLang);
        
        if (!empty($menuPages)) {
            echo '<p class="success">✅ ' . count($menuPages) . ' sayfa bulundu</p>';
            echo '<table>';
            echo '<tr><th>Slug</th><th>Başlık ('.$currentLang.')</th><th>Yayın</th></tr>';
            foreach ($menuPages as $page) {
                echo '<tr>';
                echo '<td><code>' . htmlspecialchars($page['slug']) . '</code></td>';
                echo '<td><strong>' . htmlspecialchars($page['title']) . '</strong></td>';
                echo '<td>' . ($page['is_published'] ? '✅ Yayında' : '❌ Taslak') . '</td>';
                echo '</tr>';
            }
            echo '</table>';
        } else {
            echo '<p class="error">❌ Menü sayfası bulunamadı!</p>';
        }
        echo '</div>';
        
        // Test 2: Sayfa içerikleri
        echo '<div class="test-section">';
        echo '<h2>2️⃣ Sayfa İçerikleri (findPublishedBySlug)</h2>';
        
        $testSlugs = ['hakkimizda', 'iletisim', 'galeri'];
        
        echo '<table>';
        echo '<tr><th>Slug</th><th>Başlık</th><th>İçerik Önizleme</th></tr>';
        
        foreach ($testSlugs as $slug) {
            $pageData = $pageRepo->findPublishedBySlug($slug, $currentLang);
            echo '<tr>';
            echo '<td><code>' . $slug . '</code></td>';
            
            if ($pageData) {
                echo '<td><strong>' . htmlspecialchars($pageData['title']) . '</strong></td>';
                echo '<td><div class="content-preview">' . substr(strip_tags($pageData['content']), 0, 150) . '...</div></td>';
            } else {
                echo '<td colspan="2"><span class="error">❌ Bu dilde içerik yok</span></td>';
            }
            echo '</tr>';
        }
        echo '</table>';
        echo '</div>';
        
        // Test 3: Tüm dillerde içerik var mı?
        echo '<div class="test-section">';
        echo '<h2>3️⃣ Çok Dilli İçerik Durumu</h2>';
        
        echo '<table>';
        echo '<tr><th>Dil</th>';
        foreach ($testSlugs as $slug) {
            echo '<th>' . $slug . '</th>';
        }
        echo '</tr>';
        
        foreach ($activeLanguages as $lang) {
            echo '<tr>';
            echo '<td><span class="flag">' . $lang['flag'] . '</span> <strong>' . $lang['code'] . '</strong></td>';
            
            foreach ($testSlugs as $slug) {
                $pageData = $pageRepo->findPublishedBySlug($slug, $lang['code']);
                if ($pageData) {
                    echo '<td class="success">✅ Var</td>';
                } else {
                    echo '<td class="error">❌ Yok</td>';
                }
            }
            echo '</tr>';
        }
        echo '</table>';
        echo '</div>';
        
        // Test 4: Gerçek sayfa linkleri
        echo '<div class="test-section">';
        echo '<h2>4️⃣ Gerçek Sayfa Testleri</h2>';
        echo '<p>Aşağıdaki linklere tıklayarak sayfaların dil değişimini test edin:</p>';
        echo '<ul style="line-height: 2;">';
        echo '<li><a href="index.php?page=hakkimizda&lang='.$currentLang.'" target="_blank">Hakkımızda ('.$currentLang.')</a></li>';
        echo '<li><a href="page_view.php?slug=hakkimizda&lang='.$currentLang.'" target="_blank">Hakkımızda (page_view.php)</a></li>';
        echo '<li><a href="index.php?page=iletisim&lang='.$currentLang.'" target="_blank">İletişim ('.$currentLang.')</a></li>';
        echo '</ul>';
        echo '</div>';
        ?>
        
        <div style="background: #dbeafe; padding: 25px; border-radius: 15px; margin-top: 30px;">
            <h3 style="color: #1e40af; margin-top: 0;">📋 Test Sonucu Değerlendirmesi:</h3>
            <p style="color: #1e3a8a; line-height: 1.8;">
                <strong>Adım 1:</strong> Yukarıdaki dil butonlarına tıklayın<br>
                <strong>Adım 2:</strong> Sayfa başlıkları değişiyor mu kontrol edin<br>
                <strong>Adım 3:</strong> İçerik önizlemeleri farklı mı bakın<br>
                <strong>Adım 4:</strong> "Gerçek Sayfa Testleri" linklerini açın
            </p>
        </div>
    </div>
</body>
</html>

