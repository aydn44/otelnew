<?php
// Session kontrolü - sadece başlatılmamışsa başlat
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../lib/PageRepository.php';

$pdo = $GLOBALS['pdo'];
$pageRepo = new App\Lib\PageRepository($pdo);

// Tüm sayfaları çek
$pages = $pageRepo->getAllPages();

$success_message = $_SESSION['success_message'] ?? '';
unset($_SESSION['success_message']);

$error_message = $_SESSION['error_message'] ?? '';
unset($_SESSION['error_message']);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sayfa Yönetimi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>.sidebar-link.active { background-color: #1D4ED8; }</style>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
        
        <div class="flex-1 p-10">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800">
                    <i class="fas fa-file-alt text-blue-600 mr-3"></i>Sayfa Yönetimi
                </h1>
                <a href="page-form.php" 
                   class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition flex items-center shadow-lg">
                    <i class="fas fa-plus mr-2"></i>Yeni Sayfa
                </a>
            </div>

            <!-- Bilgilendirme Kutusu -->
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-blue-600 mr-3 mt-1"></i>
                    <div>
                        <p class="font-semibold text-blue-900">İletişim sayfası korumalı bir sistem sayfasıdır ve silinemez.</p>
                        <p class="text-sm text-blue-700 mt-1">Diğer tüm sayfalar serbestçe düzenlenebilir veya silinebilir.</p>
                    </div>
                </div>
            </div>

            <?php if ($success_message): ?>
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-3"></i>
                        <p><?php echo htmlspecialchars($success_message); ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle mr-3"></i>
                        <p><?php echo htmlspecialchars($error_message); ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Başlık</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Slug</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Sıra</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Durum</th>
                            <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if (empty($pages)): ?>
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    <i class="fas fa-inbox text-4xl mb-2"></i>
                                    <p>Henüz sayfa bulunmuyor.</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($pages as $page): ?>
                                <?php $isProtected = ($page['slug'] === 'iletisim'); ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <?php if ($isProtected): ?>
                                                <i class="fas fa-lock text-blue-600 mr-2" title="Korumalı Sayfa"></i>
                                            <?php endif; ?>
                                            <span class="font-medium text-gray-900"><?php echo htmlspecialchars($page['title']); ?></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 font-mono text-sm"><?php echo htmlspecialchars($page['slug']); ?></td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center justify-center w-10 h-10 bg-gray-100 rounded-full text-sm font-semibold">
                                            <?php echo htmlspecialchars($page['sort_order']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <?php if ($page['is_published']): ?>
                                            <span class="inline-flex items-center px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">
                                                <i class="fas fa-check-circle mr-1"></i>Yayında
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">
                                                <i class="fas fa-times-circle mr-1"></i>Taslak
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 text-right space-x-2">
                                        <a href="page-form.php?id=<?php echo $page['id']; ?>" 
                                           class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm transition">
                                            <i class="fas fa-edit mr-1"></i>Düzenle
                                        </a>
                                        
                                        <?php if (!$isProtected): ?>
                                            <a href="page-actions.php?action=delete&id=<?php echo $page['id']; ?>" 
                                               onclick="return confirm('Bu sayfayı silmek istediğinizden emin misiniz?')"
                                               class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm transition">
                                                <i class="fas fa-trash mr-1"></i>Sil
                                            </a>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-500 rounded-lg text-sm cursor-not-allowed" title="Korumalı sayfa silinemez">
                                                <i class="fas fa-lock mr-1"></i>Korumalı
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Yardım Kartı -->
            <div class="mt-8 bg-gray-50 border border-gray-200 rounded-lg p-6">
                <h3 class="font-semibold text-gray-900 mb-3 flex items-center">
                    <i class="fas fa-question-circle text-blue-600 mr-2"></i>Nasıl Kullanılır?
                </h3>
                <ul class="space-y-2 text-sm text-gray-700">
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-600 mr-2 mt-1"></i>
                        <span><strong>Yeni Sayfa:</strong> Yeni bir sayfa oluşturmak için "Yeni Sayfa" butonuna tıklayın.</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-600 mr-2 mt-1"></i>
                        <span><strong>Düzenle:</strong> Sayfa içeriğini, başlığını veya ayarlarını değiştirmek için "Düzenle" butonunu kullanın.</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-600 mr-2 mt-1"></i>
                        <span><strong>Sıralama:</strong> Sayfaların menüde görünme sırasını "Sıra" numarası ile belirleyebilirsiniz.</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-600 mr-2 mt-1"></i>
                        <span><strong>Yayın Durumu:</strong> "Taslak" olan sayfalar web sitesinde görünmez.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>