<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';

$pdo = $GLOBALS['pdo'];
$message = '';
$error = '';

// Kaydetme işlemi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $header_html = $_POST['header_html'] ?? '';
        $footer_html = $_POST['footer_html'] ?? '';
        
        // Settings tablosunu güncelle veya ekle
        $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
        $stmt->execute(['header_html', $header_html]);
        $stmt->execute(['footer_html', $footer_html]);
        
        $_SESSION['success_message'] = "Header ve Footer başarıyla güncellendi!";
        header("Location: header-footer-management.php");
        exit;
    } catch (Exception $e) {
        $error = "Hata: " . $e->getMessage();
    }
}

// Mevcut içerikleri çek
$settings = $pdo->query("SELECT setting_key, setting_value FROM settings WHERE setting_key IN ('header_html', 'footer_html')")->fetchAll(PDO::FETCH_KEY_PAIR);
$header_html = $settings['header_html'] ?? '';
$footer_html = $settings['footer_html'] ?? '';

$userName = $_SESSION['user_name'] ?? 'Yönetici';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Header & Footer Yönetimi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tiny.cloud/1/t5e40i7gwkr3z6ote8g03ab2iwjtwyjfnz2zxmao89pips2e/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <style>
        .sidebar-link.active { background-color: #1D4ED8; }
        .info-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body class="bg-gray-200">
    <div class="flex min-h-screen">
        <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>

        <div class="flex-1 p-10">
            <header class="mb-8">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Header & Footer Yönetimi</h1>
                        <p class="text-gray-600">Site başlığı ve alt bilgisini özelleştirin</p>
                    </div>
                    <a href="../index.php" target="_blank" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg flex items-center">
                        <i class="fas fa-external-link-alt mr-2"></i>Siteyi Görüntüle
                    </a>
                </div>
            </header>

            <?php if (isset($_SESSION['success_message'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
            </div>
            <?php endif; ?>

            <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <?php echo $error; ?>
            </div>
            <?php endif; ?>

            <!-- Bilgilendirme Kutusu -->
            <div class="info-box">
                <h3 class="text-lg font-bold mb-2 flex items-center">
                    <i class="fas fa-info-circle mr-2"></i>Kullanım Bilgileri
                </h3>
                <ul class="text-sm space-y-1 opacity-90">
                    <li><strong>Header HTML:</strong> Tüm sayfalarda &lt;head&gt; bölümüne eklenir (Analytics, Meta taglar, Custom CSS)</li>
                    <li><strong>Footer HTML:</strong> Sayfa alt kısmında footer içine eklenir (Özel içerik, Widget'lar, Ekstra bilgiler)</li>
                    <li><strong>Güvenlik:</strong> HTML, CSS ve JavaScript kullanabilirsiniz ancak dikkatli olun!</li>
                    <li><strong>Test:</strong> Her değişiklikten sonra sitenizi kontrol edin</li>
                </ul>
            </div>

            <form method="POST" class="space-y-8">
                <!-- Header HTML -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-semibold flex items-center">
                            <i class="fas fa-code mr-2 text-blue-600"></i>
                            Header HTML İçeriği
                        </h2>
                        <span class="text-sm text-gray-500">&lt;head&gt; Bölümü</span>
                    </div>
                    <p class="text-gray-600 text-sm mb-4">
                        Google Analytics, Facebook Pixel, özel meta taglar, CSS kodları vb. ekleyebilirsiniz.
                    </p>
                    <div class="bg-gray-50 p-4 rounded mb-4 border border-gray-200">
                        <p class="text-xs text-gray-600 mb-2"><strong>Örnek Kullanımlar:</strong></p>
                        <code class="text-xs text-gray-700 block">
                            &lt;!-- Google Analytics --&gt;<br>
                            &lt;script async src="https://www.googletagmanager.com/gtag/js?id=GA_ID"&gt;&lt;/script&gt;<br>
                            &lt;!-- Custom CSS --&gt;<br>
                            &lt;style&gt;body { font-family: 'Custom Font'; }&lt;/style&gt;
                        </code>
                    </div>
                    <textarea name="header_html" id="header_html" class="tinymce-editor"><?php echo htmlspecialchars($header_html); ?></textarea>
                </div>

                <!-- Footer HTML -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-semibold flex items-center">
                            <i class="fas fa-code mr-2 text-green-600"></i>
                            Footer HTML İçeriği
                        </h2>
                        <span class="text-sm text-gray-500">Footer Bölümü</span>
                    </div>
                    <p class="text-gray-600 text-sm mb-4">
                        Footer bölümüne özel HTML içeriği, iletişim formları, ekstra linkler ekleyebilirsiniz.
                    </p>
                    <div class="bg-gray-50 p-4 rounded mb-4 border border-gray-200">
                        <p class="text-xs text-gray-600 mb-2"><strong>Örnek Kullanımlar:</strong></p>
                        <code class="text-xs text-gray-700 block">
                            &lt;div class="extra-footer"&gt;<br>
                            &nbsp;&nbsp;&lt;p&gt;Özel mesaj veya bilgi&lt;/p&gt;<br>
                            &lt;/div&gt;
                        </code>
                    </div>
                    <textarea name="footer_html" id="footer_html" class="tinymce-editor"><?php echo htmlspecialchars($footer_html); ?></textarea>
                </div>

                <div class="flex justify-end space-x-4">
                    <button type="button" onclick="window.history.back()" class="bg-gray-500 hover:bg-gray-600 text-white px-8 py-3 rounded-lg font-semibold">
                        <i class="fas fa-arrow-left mr-2"></i>Geri Dön
                    </button>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold">
                        <i class="fas fa-save mr-2"></i>Değişiklikleri Kaydet
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        tinymce.init({
            selector: '.tinymce-editor',
            plugins: 'code codesample preview searchreplace autolink directionality visualblocks visualchars fullscreen link media table charmap pagebreak nonbreaking anchor insertdatetime advlist lists wordcount help',
            toolbar: 'undo redo | code codesample | formatselect | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image media | fullscreen preview | help',
            height: 500,
            menubar: 'file edit view insert format tools',
            content_style: 'body { font-family: Monaco, Consolas, "Courier New", monospace; font-size: 13px; }',
            codesample_languages: [
                {text: 'HTML/XML', value: 'markup'},
                {text: 'JavaScript', value: 'javascript'},
                {text: 'CSS', value: 'css'},
                {text: 'PHP', value: 'php'}
            ],
            code_dialog_height: 450,
            code_dialog_width: 900,
            // Kod görünümünü varsayılan olarak aç
            toolbar_mode: 'sliding',
            promotion: false
        });
    </script>
</body>
</html>