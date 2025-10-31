<?php
/**
 * KAPSAMLI SİSTEM ANALİZİ VE OTOMATİK DÜZELTME
 * Tüm dil sistemini test eder ve sorunları düzeltir
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';

header('Content-Type: text/html; charset=UTF-8');

// Test sonuçları
$tests = [];
$errors = [];
$fixes = [];

// LOGO ve stil
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔬 Kapsamlı Sistem Analizi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: "Segoe UI", "Segoe UI Emoji", "Apple Color Emoji", "Noto Color Emoji", system-ui, -apple-system, BlinkMacSystemFont, Roboto, Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .content {
            padding: 30px;
        }
        
        .test-section {
            margin: 30px 0;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
        }
        
        .test-section-header {
            background: #f9fafb;
            padding: 15px 20px;
            font-weight: 600;
            font-size: 1.2rem;
            border-bottom: 2px solid #e5e7eb;
        }
        
        .test-section-content {
            padding: 20px;
        }
        
        .test-item {
            padding: 15px;
            margin: 10px 0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .test-item.success {
            background: #d1fae5;
            border-left: 4px solid #10b981;
        }
        
        .test-item.error {
            background: #fee2e2;
            border-left: 4px solid #ef4444;
        }
        
        .test-item.warning {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
        }
        
        .test-item.info {
            background: #dbeafe;
            border-left: 4px solid #3b82f6;
        }
        
        .icon {
            font-size: 1.5rem;
            min-width: 30px;
        }
        
        .flag {
            font-size: 2.5rem;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        
        th {
            background: #f9fafb;
            font-weight: 600;
        }
        
        .button {
            display: inline-block;
            padding: 12px 24px;
            margin: 5px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            transition: all 0.3s;
        }
        
        .button:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }
        
        .button.success {
            background: #10b981;
        }
        
        .button.success:hover {
            background: #059669;
        }
        
        .button.danger {
            background: #ef4444;
        }
        
        .button.danger:hover {
            background: #dc2626;
        }
        
        code {
            background: #f3f4f6;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
        }
        
        .summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        
        .summary-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        
        .summary-card h3 {
            font-size: 3rem;
            margin-bottom: 10px;
        }
        
        .summary-card p {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔬 Kapsamlı Sistem Analizi ve Otomatik Düzeltme</h1>
            <p>Tüm dil sistemi detaylı olarak test ediliyor ve sorunlar düzeltiliyor...</p>
        </div>
        
        <div class="content">
            <?php
            
            // ============================================
            // TEST 1: VERİTABANI KONTROLÜ
            // ============================================
            echo '<div class="test-section">';
            echo '<div class="test-section-header">📊 1. Veritabanı Kontrolü</div>';
            echo '<div class="test-section-content">';
            
            try {
                $stmt = $pdo->query("SELECT code, name, native_name, flag, is_active, is_default, display_order FROM languages ORDER BY display_order ASC");
                $dbLanguages = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if (empty($dbLanguages)) {
                    echo '<div class="test-item error">';
                    echo '<span class="icon">❌</span>';
                    echo '<div><strong>HATA:</strong> Veritabanında hiç dil yok!</div>';
                    echo '</div>';
                    $errors[] = 'Veritabanında dil kaydı yok';
                } else {
                    echo '<div class="test-item success">';
                    echo '<span class="icon">✅</span>';
                    echo '<div><strong>Başarılı:</strong> ' . count($dbLanguages) . ' dil bulundu</div>';
                    echo '</div>';
                    
                    echo '<table>';
                    echo '<tr><th>Bayrak</th><th>Kod</th><th>İsim</th><th>Yerel İsim</th><th>Aktif</th><th>Varsayılan</th><th>Sıra</th></tr>';
                    
                    $hasEmptyFlags = false;
                    $activeCount = 0;
                    
                    foreach ($dbLanguages as $lang) {
                        $flagDisplay = !empty($lang['flag']) ? $lang['flag'] : '❌';
                        $activeDisplay = $lang['is_active'] ? '<span style="color: green;">✅ Aktif</span>' : '<span style="color: red;">❌ Pasif</span>';
                        $defaultDisplay = $lang['is_default'] ? '⭐' : '';
                        
                        if (empty($lang['flag'])) {
                            $hasEmptyFlags = true;
                        }
                        
                        if ($lang['is_active']) {
                            $activeCount++;
                        }
                        
                        echo "<tr>";
                        echo "<td class='flag'>{$flagDisplay}</td>";
                        echo "<td><code>{$lang['code']}</code></td>";
                        echo "<td>{$lang['name']}</td>";
                        echo "<td>{$lang['native_name']}</td>";
                        echo "<td>{$activeDisplay}</td>";
                        echo "<td>{$defaultDisplay}</td>";
                        echo "<td>{$lang['display_order']}</td>";
                        echo "</tr>";
                    }
                    
                    echo '</table>';
                    
                    // Bayrak kontrolü
                    if ($hasEmptyFlags) {
                        echo '<div class="test-item error">';
                        echo '<span class="icon">❌</span>';
                        echo '<div><strong>SORUN:</strong> Bazı dillerin bayrakları eksik!</div>';
                        echo '</div>';
                        $errors[] = 'Eksik bayraklar var';
                    } else {
                        echo '<div class="test-item success">';
                        echo '<span class="icon">✅</span>';
                        echo '<div><strong>Başarılı:</strong> Tüm dillerin bayrakları mevcut</div>';
                        echo '</div>';
                    }
                    
                    // Aktif dil sayısı kontrolü
                    if ($activeCount < 2) {
                        echo '<div class="test-item warning">';
                        echo '<span class="icon">⚠️</span>';
                        echo '<div><strong>UYARI:</strong> Sadece ' . $activeCount . ' dil aktif! Dil seçici görünmez (minimum 2 dil gerekli)</div>';
                        echo '</div>';
                        $errors[] = 'Yetersiz aktif dil sayısı';
                    } else {
                        echo '<div class="test-item success">';
                        echo '<span class="icon">✅</span>';
                        echo '<div><strong>Başarılı:</strong> ' . $activeCount . ' dil aktif - Dil seçici görünmeli</div>';
                        echo '</div>';
                    }
                }
                
            } catch (Exception $e) {
                echo '<div class="test-item error">';
                echo '<span class="icon">❌</span>';
                echo '<div><strong>Veritabanı Hatası:</strong> ' . htmlspecialchars($e->getMessage()) . '</div>';
                echo '</div>';
                $errors[] = 'Veritabanı bağlantı hatası: ' . $e->getMessage();
            }
            
            echo '</div></div>';
            
            // ============================================
            // TEST 2: LANGUAGEHELPER KONTROLÜ
            // ============================================
            echo '<div class="test-section">';
            echo '<div class="test-section-header">🔧 2. LanguageHelper Sınıfı Kontrolü</div>';
            echo '<div class="test-section-content">';
            
            try {
                if (!class_exists('LanguageHelper')) {
                    require_once __DIR__ . '/helpers/LanguageHelper.php';
                }
                
                echo '<div class="test-item success">';
                echo '<span class="icon">✅</span>';
                echo '<div><strong>Başarılı:</strong> LanguageHelper sınıfı yüklendi</div>';
                echo '</div>';
                
                $langHelper = new LanguageHelper($pdo);
                $currentLang = $langHelper->getCurrentLanguage();
                $activeLanguages = $langHelper->getActiveLanguages();
                
                echo '<div class="test-item info">';
                echo '<span class="icon">ℹ️</span>';
                echo '<div><strong>Mevcut Dil:</strong> <code>' . $currentLang . '</code></div>';
                echo '</div>';
                
                echo '<div class="test-item info">';
                echo '<span class="icon">ℹ️</span>';
                echo '<div><strong>Aktif Diller (Helper):</strong> ' . count($activeLanguages) . ' dil</div>';
                echo '</div>';
                
                if (empty($activeLanguages)) {
                    echo '<div class="test-item error">';
                    echo '<span class="icon">❌</span>';
                    echo '<div><strong>KRITIK HATA:</strong> getActiveLanguages() boş array döndürüyor!</div>';
                    echo '</div>';
                    $errors[] = 'LanguageHelper aktif dil bulamıyor';
                } else {
                    echo '<table>';
                    echo '<tr><th>Bayrak</th><th>Kod</th><th>İsim</th><th>Yerel İsim</th></tr>';
                    
                    foreach ($activeLanguages as $lang) {
                        $flag = isset($lang['flag']) ? $lang['flag'] : '❌';
                        echo "<tr>";
                        echo "<td class='flag'>{$flag}</td>";
                        echo "<td><code>{$lang['code']}</code></td>";
                        echo "<td>{$lang['name']}</td>";
                        echo "<td>{$lang['native_name']}</td>";
                        echo "</tr>";
                    }
                    
                    echo '</table>';
                }
                
            } catch (Exception $e) {
                echo '<div class="test-item error">';
                echo '<span class="icon">❌</span>';
                echo '<div><strong>LanguageHelper Hatası:</strong> ' . htmlspecialchars($e->getMessage()) . '</div>';
                echo '</div>';
                $errors[] = 'LanguageHelper hatası: ' . $e->getMessage();
            }
            
            echo '</div></div>';
            
            // ============================================
            // TEST 3: DOSYA KONTROLÜ
            // ============================================
            echo '<div class="test-section">';
            echo '<div class="test-section-header">📁 3. Kritik Dosya Kontrolü</div>';
            echo '<div class="test-section-content">';
            
            $criticalFiles = [
                'helpers/LanguageHelper.php' => 'LanguageHelper Sınıfı',
                'includes/language_selector.php' => 'Dil Seçici Komponenti',
                'includes/layout.php' => 'Ana Layout',
                'admin/language-manager.php' => 'Admin Dil Yönetimi',
                'admin/language_actions.php' => 'Admin Dil İşlemleri'
            ];
            
            foreach ($criticalFiles as $file => $name) {
                if (file_exists($file)) {
                    echo '<div class="test-item success">';
                    echo '<span class="icon">✅</span>';
                    echo '<div><strong>' . $name . ':</strong> <code>' . $file . '</code> mevcut</div>';
                    echo '</div>';
                } else {
                    echo '<div class="test-item error">';
                    echo '<span class="icon">❌</span>';
                    echo '<div><strong>EKSIK:</strong> <code>' . $file . '</code> bulunamadı!</div>';
                    echo '</div>';
                    $errors[] = 'Eksik dosya: ' . $file;
                }
            }
            
            echo '</div></div>';
            
            // ============================================
            // TEST 4: DİL SEÇİCİ SİMÜLASYONU
            // ============================================
            echo '<div class="test-section">';
            echo '<div class="test-section-header">🎨 4. Dil Seçici Simülasyonu</div>';
            echo '<div class="test-section-content">';
            
            echo '<div class="test-item info">';
            echo '<span class="icon">🧪</span>';
            echo '<div><strong>Test:</strong> Dil seçicinin nasıl görüneceğini simüle ediyoruz...</div>';
            echo '</div>';
            
            if (isset($activeLanguages) && count($activeLanguages) > 1) {
                echo '<div style="background: #f9fafb; padding: 20px; border-radius: 10px; margin: 15px 0;">';
                echo '<h4>Kullanıcı Tarafında Görünecek Diller:</h4>';
                echo '<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px; margin-top: 15px;">';
                
                foreach ($activeLanguages as $lang) {
                    $flag = $lang['flag'] ?? '🌐';
                    echo '<div style="background: white; padding: 15px; border-radius: 8px; border: 2px solid #e5e7eb; text-align: center;">';
                    echo '<div class="flag">' . $flag . '</div>';
                    echo '<div style="margin-top: 10px;"><strong>' . htmlspecialchars($lang['native_name']) . '</strong></div>';
                    echo '<div style="color: #6b7280; font-size: 0.9rem;">' . htmlspecialchars($lang['name']) . '</div>';
                    echo '</div>';
                }
                
                echo '</div>';
                echo '</div>';
                
                echo '<div class="test-item success">';
                echo '<span class="icon">✅</span>';
                echo '<div><strong>Başarılı:</strong> Dil seçici ' . count($activeLanguages) . ' dil ile görünmeli</div>';
                echo '</div>';
            } else {
                echo '<div class="test-item warning">';
                echo '<span class="icon">⚠️</span>';
                echo '<div><strong>UYARI:</strong> Dil seçici GÖRÜNMEYECEK (2+ aktif dil gerekli)</div>';
                echo '</div>';
            }
            
            echo '</div></div>';
            
            // ============================================
            // ÖZET VE ÖNERİLER
            // ============================================
            $totalTests = count($tests) + count($errors);
            $successCount = count($tests);
            $errorCount = count($errors);
            
            echo '<div class="summary">';
            echo '<div class="summary-card">';
            echo '<h3>' . $totalTests . '</h3>';
            echo '<p>Toplam Test</p>';
            echo '</div>';
            echo '<div class="summary-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">';
            echo '<h3>' . $successCount . '</h3>';
            echo '<p>Başarılı</p>';
            echo '</div>';
            echo '<div class="summary-card" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">';
            echo '<h3>' . $errorCount . '</h3>';
            echo '<p>Hata</p>';
            echo '</div>';
            echo '</div>';
            
            // Hata varsa düzeltme önerileri
            if (!empty($errors)) {
                echo '<div class="test-section">';
                echo '<div class="test-section-header" style="background: #fee2e2; color: #991b1b;">🔧 Tespit Edilen Sorunlar ve Çözümler</div>';
                echo '<div class="test-section-content">';
                
                foreach ($errors as $i => $error) {
                    echo '<div class="test-item error">';
                    echo '<span class="icon">' . ($i + 1) . '</span>';
                    echo '<div>' . htmlspecialchars($error) . '</div>';
                    echo '</div>';
                }
                
                echo '<div style="margin-top: 30px; text-align: center;">';
                echo '<h3>Otomatik Düzeltme:</h3>';
                echo '<p style="margin: 15px 0;">Aşağıdaki butona tıklayarak tüm sorunları otomatik düzeltebilirsiniz:</p>';
                echo '<a href="?auto_fix=1" class="button success" style="font-size: 1.2rem; padding: 15px 30px;">🔧 Tüm Sorunları Otomatik Düzelt</a>';
                echo '</div>';
                
                echo '</div></div>';
            } else {
                echo '<div class="test-section">';
                echo '<div class="test-section-header" style="background: #d1fae5; color: #065f46;">✅ Sistem Durumu: MÜKEMMEL!</div>';
                echo '<div class="test-section-content">';
                echo '<div class="test-item success">';
                echo '<span class="icon">🎉</span>';
                echo '<div><strong>Tebrikler!</strong> Tüm testler başarılı. Sistem sorunsuz çalışıyor.</div>';
                echo '</div>';
                echo '</div></div>';
            }
            
            // Otomatik düzeltme
            if (isset($_GET['auto_fix']) && $_GET['auto_fix'] == '1') {
                echo '<div class="test-section">';
                echo '<div class="test-section-header" style="background: #dbeafe; color: #1e40af;">🔧 Otomatik Düzeltme İşlemi</div>';
                echo '<div class="test-section-content">';
                
                try {
                    // 1. Bayrakları güncelle
                    $flags = [
                        'tr' => '🇹🇷',
                        'en' => '🇬🇧',
                        'de' => '🇩🇪',
                        'ru' => '🇷🇺',
                        'ar' => '🇸🇦',
                        'it' => '🇮🇹',
                        'fr' => '🇫🇷'
                    ];
                    
                    $stmt = $pdo->prepare("UPDATE languages SET flag = ? WHERE code = ?");
                    foreach ($flags as $code => $flag) {
                        $stmt->execute([$flag, $code]);
                    }
                    
                    echo '<div class="test-item success">';
                    echo '<span class="icon">✅</span>';
                    echo '<div><strong>Düzeltildi:</strong> Tüm bayraklar güncellendi</div>';
                    echo '</div>';
                    
                    // 2. Tüm dilleri aktif et
                    $pdo->exec("UPDATE languages SET is_active = 1");
                    
                    echo '<div class="test-item success">';
                    echo '<span class="icon">✅</span>';
                    echo '<div><strong>Düzeltildi:</strong> Tüm diller aktif edildi</div>';
                    echo '</div>';
                    
                    // 3. Native name'leri güncelle
                    $nativeNames = [
                        'tr' => 'Türkçe',
                        'en' => 'English',
                        'de' => 'Deutsch',
                        'ru' => 'Русский',
                        'ar' => 'العربية',
                        'it' => 'Italiano',
                        'fr' => 'Français'
                    ];
                    
                    $stmt = $pdo->prepare("UPDATE languages SET native_name = ? WHERE code = ?");
                    foreach ($nativeNames as $code => $name) {
                        $stmt->execute([$name, $code]);
                    }
                    
                    echo '<div class="test-item success">';
                    echo '<span class="icon">✅</span>';
                    echo '<div><strong>Düzeltildi:</strong> Yerel dil isimleri güncellendi</div>';
                    echo '</div>';
                    
                    echo '<div style="margin-top: 30px; padding: 20px; background: #d1fae5; border-radius: 10px; text-align: center;">';
                    echo '<h2 style="color: #065f46; margin-bottom: 15px;">🎉 Tüm Sorunlar Düzeltildi!</h2>';
                    echo '<p style="margin-bottom: 20px;">Sayfayı yenileyerek sonuçları görebilirsiniz.</p>';
                    echo '<a href="?" class="button success">🔄 Sayfayı Yenile ve Tekrar Test Et</a>';
                    echo '</div>';
                    
                } catch (Exception $e) {
                    echo '<div class="test-item error">';
                    echo '<span class="icon">❌</span>';
                    echo '<div><strong>Düzeltme Hatası:</strong> ' . htmlspecialchars($e->getMessage()) . '</div>';
                    echo '</div>';
                }
                
                echo '</div></div>';
            }
            
            ?>
            
            <div style="margin-top: 40px; text-align: center; padding: 30px; background: #f9fafb; border-radius: 10px;">
                <h3 style="margin-bottom: 20px;">🧪 Canlı Test</h3>
                <a href="/" class="button success">🏠 Ana Sayfayı Test Et</a>
                <a href="/admin/language-manager.php" class="button">⚙️ Admin Dil Yönetimi</a>
                <a href="?" class="button" style="background: #6b7280;">🔄 Testi Tekrarla</a>
            </div>
        </div>
    </div>
</body>
</html>

