<?php
/**
 * Dil Seçici Sorun Giderme ve Düzeltme
 */
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dil Seçici Düzeltme</title>
    <style>
        body { font-family: Arial; padding: 20px; max-width: 1200px; margin: 0 auto; background: #f5f5f5; }
        .section { background: white; padding: 20px; margin: 20px 0; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        h1 { color: #333; border-bottom: 3px solid #007bff; padding-bottom: 10px; }
        h2 { color: #555; background: #e9ecef; padding: 10px; margin-top: 20px; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .warning { color: orange; font-weight: bold; }
        pre { background: #f8f9fa; padding: 15px; border-left: 4px solid #007bff; overflow-x: auto; }
        .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin: 5px; }
        .btn:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h1>🔧 Dil Seçici Sorun Giderme</h1>
    
    <div class="section">
        <h2>Tespit Edilen Sorunlar:</h2>
        <ul>
            <li class="error">❌ Dil seçici dropdown açılmıyor (sadece "TR TR" görünüyor)</li>
            <li class="error">❌ Admin panelinde dil sekmeleri yok</li>
        </ul>
    </div>
    
    <div class="section">
        <h2>Hızlı Çözüm - JavaScript Kontrolü:</h2>
        <p>1. Ana sayfayı açın: <a href="index.php" target="_blank">index.php</a></p>
        <p>2. Sağ tıklayın → <strong>İncele</strong> (Inspect) → <strong>Console</strong> sekmesi</p>
        <p>3. Kırmızı hata var mı kontrol edin</p>
        
        <h3>Test: Dil Seçici Çalışıyor mu?</h3>
        <div id="testArea" style="background: #e9ecef; padding: 20px; border: 2px solid #ccc;">
            <?php
            require_once 'config.php';
            require_once 'helpers/LanguageHelper.php';
            
            $pdo = $GLOBALS['pdo'];
            $langHelper = new LanguageHelper($pdo);
            $activeLanguages = $langHelper->getActiveLanguages();
            ?>
            
            <!-- Test Dil Seçici -->
            <div style="text-align: right;">
                <?php include 'includes/language_selector.php'; ?>
            </div>
        </div>
        
        <p style="margin-top: 15px;">
            <strong>Yukarıdaki dil seçiciye tıklayın:</strong><br>
            • Dropdown açılıyor mu? → ✅ ÇALIŞIYOR<br>
            • Dropdown açılmıyor mu? → ❌ JavaScript sorunu var
        </p>
    </div>
    
    <div class="section">
        <h2>Manuel Düzeltme Adımları:</h2>
        
        <h3>Adım 1: includes/layout.php Güncellemesi</h3>
        <p>Aşağıdaki kodu kopyalayın ve <code>includes/layout.php</code> dosyasının 119. satırına ekleyin:</p>
        <pre>&lt;?php include __DIR__ . '/language_selector.php'; ?&gt;</pre>
        
        <h3>Adım 2: JavaScript Dosyasını Kontrol Edin</h3>
        <p>includes/language_selector.php dosyasının sonunda JavaScript kodu olmalı. Kontrol edin:</p>
        <a href="includes/language_selector.php" target="_blank" class="btn">📄 language_selector.php Aç</a>
        
        <h3>Adım 3: Admin Panel Modal Düzeltmesi</h3>
        <p>Admin panelinde dil sekmeleri için modal formları güncelleyin:</p>
        <a href="admin/homepage-management.php" target="_blank" class="btn">🎨 Admin Panel Aç</a>
    </div>
    
    <div class="section">
        <h2>Otomatik Düzeltme (Önerilen):</h2>
        <p>Aşağıdaki dosyaları FTP ile TEKRAR yükleyin:</p>
        <ol>
            <li><strong>includes/layout.php</strong> - Ana layout dosyası</li>
            <li><strong>includes/language_selector.php</strong> - Dil seçici</li>
            <li><strong>admin/homepage-management.php</strong> - Admin panel</li>
        </ol>
        
        <p style="background: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; margin-top: 20px;">
            <strong>⚠️ ÖNEMLİ:</strong> Dosyaları yükledikten sonra cache temizleyin (CTRL+F5)
        </p>
    </div>
    
    <div class="section">
        <h2>Hızlı Test:</h2>
        <p>
            <a href="index.php" class="btn">🏠 Ana Sayfa</a>
            <a href="admin/homepage-management.php" class="btn">⚙️ Admin Panel</a>
            <a href="test_anasayfa.php" class="btn">🔍 Test Sayfası</a>
        </p>
    </div>
    
    <script>
    // Sayfa yüklendiğinde dil seçici çalışıyor mu test et
    document.addEventListener('DOMContentLoaded', function() {
        const dropdownBtn = document.getElementById('languageDropdownBtn');
        if (dropdownBtn) {
            console.log('✅ Dil seçici butonu bulundu');
            
            // Test click
            dropdownBtn.addEventListener('click', function() {
                console.log('🔍 Dil seçiciye tıklandı');
            });
        } else {
            console.error('❌ Dil seçici butonu bulunamadı!');
        }
    });
    </script>
</body>
</html>


