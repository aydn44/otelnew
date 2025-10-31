<?php
// Session kontrolü
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../lib/PageRepository.php';

$pdo = $GLOBALS['pdo'];
$pageRepo = new App\Lib\PageRepository($pdo);

$pageId = $_GET['id'] ?? null;
$page = null;
$isEdit = false;

// Eğer ID varsa, düzenleme modu
if ($pageId) {
    $page = $pageRepo->getPageById($pageId);
    if (!$page) {
        $_SESSION['error_message'] = "Sayfa bulunamadı.";
        header('Location: page-management.php');
        exit;
    }
    $isEdit = true;
}

// Form gönderildiğinde
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $content = $_POST['content'] ?? '';
    $is_published = isset($_POST['is_published']) ? 1 : 0;
    $sort_order = (int)($_POST['sort_order'] ?? 0);
    
    // Validation
    if (empty($title)) {
        $_SESSION['error_message'] = "Sayfa başlığı zorunludur.";
    } elseif (empty($slug)) {
        $_SESSION['error_message'] = "Slug zorunludur.";
    } else {
        try {
            if ($isEdit) {
                // Güncelleme
                $success = $pageRepo->updatePage($pageId, [
                    'title' => $title,
                    'slug' => $slug,
                    'content' => $content,
                    'is_published' => $is_published,
                    'sort_order' => $sort_order
                ]);
                
                if ($success) {
                    $_SESSION['success_message'] = "Sayfa başarıyla güncellendi!";
                    header('Location: page-management.php');
                    exit;
                } else {
                    $_SESSION['error_message'] = "Sayfa güncellenirken bir hata oluştu.";
                }
            } else {
                // Yeni ekleme
                $newPageId = $pageRepo->createPage([
                    'title' => $title,
                    'slug' => $slug,
                    'content' => $content,
                    'is_published' => $is_published,
                    'sort_order' => $sort_order
                ]);
                
                if ($newPageId) {
                    $_SESSION['success_message'] = "Sayfa başarıyla oluşturuldu!";
                    header('Location: page-management.php');
                    exit;
                } else {
                    $_SESSION['error_message'] = "Sayfa oluşturulurken bir hata oluştu.";
                }
            }
        } catch (\Exception $e) {
            $_SESSION['error_message'] = "Hata: " . $e->getMessage();
        }
    }
}

$error_message = $_SESSION['error_message'] ?? '';
unset($_SESSION['error_message']);

$success_message = $_SESSION['success_message'] ?? '';
unset($_SESSION['success_message']);

$menu_pages = $pageRepo->getMenuPages();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $isEdit ? 'Sayfa Düzenle' : 'Yeni Sayfa'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tiny.cloud/1/t5e40i7gwkr3z6ote8g03ab2iwjtwyjfnz2zxmao89pips2e/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <style>
        .sidebar-link.active { background-color: #1D4ED8; }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
        
        <div class="flex-1 p-10">
            <div class="max-w-5xl mx-auto">
                <div class="mb-8">
                    <a href="page-management.php" class="text-blue-600 hover:text-blue-800 font-semibold flex items-center mb-4">
                        <i class="fas fa-arrow-left mr-2"></i>Sayfa Yönetimine Dön
                    </a>
                    <h1 class="text-3xl font-bold text-gray-800">
                        <i class="fas fa-<?php echo $isEdit ? 'edit' : 'plus-circle'; ?> text-blue-600 mr-3"></i>
                        <?php echo $isEdit ? 'Sayfa Düzenle' : 'Yeni Sayfa Oluştur'; ?>
                    </h1>
                </div>

                <?php if ($error_message): ?>
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle mr-3"></i>
                            <p><?php echo htmlspecialchars($error_message); ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($success_message): ?>
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-3"></i>
                            <p><?php echo htmlspecialchars($success_message); ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($isEdit && $page['slug'] === 'iletisim'): ?>
                    <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-800 p-4 mb-6 rounded">
                        <div class="flex items-center">
                            <i class="fas fa-lock mr-3"></i>
                            <div>
                                <p class="font-bold">Bu korumalı bir sistem sayfasıdır!</p>
                                <p class="text-sm">İletişim sayfası sitenizin temel işleyişi için gereklidir ve silinemez.</p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="POST" class="bg-white rounded-lg shadow-lg p-8 space-y-6">
                    <div>
                        <label for="title" class="block text-sm font-bold text-gray-700 mb-2">
                            <i class="fas fa-heading text-blue-600 mr-2"></i>Sayfa Başlığı *
                        </label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               value="<?php echo htmlspecialchars($page['title'] ?? ''); ?>" 
                               class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                               placeholder="Örn: Hakkımızda"
                               required
                               onkeyup="generateSlug()">
                        <p class="text-sm text-gray-500 mt-1">Sayfanın görünen başlığı</p>
                    </div>

                    <div>
                        <label for="slug" class="block text-sm font-bold text-gray-700 mb-2">
                            <i class="fas fa-link text-blue-600 mr-2"></i>Slug (URL) *
                        </label>
                        <input type="text" 
                               id="slug" 
                               name="slug" 
                               value="<?php echo htmlspecialchars($page['slug'] ?? ''); ?>" 
                               class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
                               placeholder="Örn: hakkimizda"
                               pattern="[a-z0-9-]+"
                               <?php echo ($isEdit && $page['slug'] === 'iletisim') ? 'readonly' : ''; ?>
                               required>
                        <p class="text-sm text-gray-500 mt-1">
                            URL'de görünecek kısa isim. Sadece küçük harf, rakam ve tire (-) kullanın.
                            <?php if ($isEdit && $page['slug'] === 'iletisim'): ?>
                                <span class="text-red-600 font-semibold">Bu sayfanın slug'ı değiştirilemez!</span>
                            <?php endif; ?>
                        </p>
                    </div>

                    <div>
                        <label for="content" class="block text-sm font-bold text-gray-700 mb-2">
                            <i class="fas fa-file-alt text-blue-600 mr-2"></i>Sayfa İçeriği
                        </label>
                        <textarea id="content" 
                                  name="content" 
                                  rows="15" 
                                  class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg"><?php echo htmlspecialchars($page['content'] ?? ''); ?></textarea>
                        <p class="text-sm text-gray-500 mt-1">HTML etiketleri kullanabilirsiniz</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="sort_order" class="block text-sm font-bold text-gray-700 mb-2">
                                <i class="fas fa-sort-numeric-down text-blue-600 mr-2"></i>Sıralama
                            </label>
                            <input type="number" 
                                   id="sort_order" 
                                   name="sort_order" 
                                   value="<?php echo htmlspecialchars($page['sort_order'] ?? 0); ?>" 
                                   class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500"
                                   min="0">
                            <p class="text-sm text-gray-500 mt-1">Menüde görünme sırası</p>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                <i class="fas fa-toggle-on text-blue-600 mr-2"></i>Yayın Durumu
                            </label>
                            <div class="flex items-center h-12">
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" 
                                           name="is_published" 
                                           value="1" 
                                           <?php echo (!isset($page['is_published']) || $page['is_published']) ? 'checked' : ''; ?> 
                                           class="form-checkbox h-6 w-6 text-blue-600 rounded">
                                    <span class="ml-3 text-gray-700 font-medium">Sayfa yayında olsun</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-4 pt-6 border-t">
                        <a href="page-management.php" 
                           class="px-6 py-3 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold rounded-lg transition">
                            <i class="fas fa-times mr-2"></i>İptal
                        </a>
                        <button type="submit" 
                                class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition shadow-lg">
                            <i class="fas fa-save mr-2"></i>
                            <?php echo $isEdit ? 'Değişiklikleri Kaydet' : 'Sayfa Oluştur'; ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        tinymce.init({
            selector: '#content',
            height: 500,
            menubar: true,
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'help', 'wordcount'
            ],
            toolbar: 'undo redo | blocks | bold italic forecolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
            content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px }'
        });

        <?php if (!$isEdit || $page['slug'] !== 'iletisim'): ?>
        function generateSlug() {
            const title = document.getElementById('title').value;
            const slug = title
                .toLowerCase()
                .replace(/ğ/g, 'g')
                .replace(/ü/g, 'u')
                .replace(/ş/g, 's')
                .replace(/ı/g, 'i')
                .replace(/ö/g, 'o')
                .replace(/ç/g, 'c')
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
            
            document.getElementById('slug').value = slug;
        }
        <?php endif; ?>
    </script>
</body>
</html>