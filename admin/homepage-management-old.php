<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../lib/PageRepository.php';

$pdo = $GLOBALS['pdo'];

// CSRF token basit versiyon (session auth_check.php'de başlatılmış)
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

// Tüm sayfaları çek
try {
    $stmt = $pdo->query("
        SELECT p.id, p.slug, p.is_published, p.sort_order, p.created_at, 
               COALESCE(pt.title, 'Başlıksız') as title
        FROM pages p 
        LEFT JOIN page_translations pt ON p.id = pt.page_id AND pt.language_code = 'tr' 
        ORDER BY p.sort_order ASC, p.id ASC
    ");
    $pages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $pages = [];
    $error_message = "Veritabanı hatası: " . $e->getMessage();
}

// Korumalı sayfalar
$protected_pages = ['anasayfa', 'iletisim'];

// Mesajlar
$success_message = $_SESSION['success_message'] ?? null;
unset($_SESSION['success_message']);
$error_message = $error_message ?? $_SESSION['error_message'] ?? null;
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
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
        
        <div class="flex-1 p-8">
            <div class="max-w-7xl mx-auto">
                <div class="flex justify-between items-center mb-8">
                    <h1 class="text-3xl font-bold">Sayfa Yönetimi</h1>
                    <a href="page_form.php" class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700">
                        <i class="fas fa-plus mr-2"></i>Yeni Sayfa
                    </a>
                </div>

                <!-- Bilgi Kutusu -->
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
                    <p class="text-blue-700">
                        <i class="fas fa-info-circle mr-2"></i>
                        <strong>Ana Sayfa</strong> ve <strong>İletişim</strong> korumalı sistem sayfalarıdır ve silinemez.
                    </p>
                </div>

                <?php if ($success_message): ?>
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6">
                        <?php echo htmlspecialchars($success_message); ?>
                    </div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6">
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>

                <div id="ajax-message" style="display:none;" class="mb-6 p-4 rounded"></div>

                <!-- Tablo -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Başlık</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Slug</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Sıra</th>
                                <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Durum</th>
                                <th class="px-6 py-3 text-right text-sm font-medium text-gray-500">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <?php if (empty($pages)): ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                        Henüz sayfa yok. <a href="page_form.php" class="text-blue-600 hover:underline">İlk sayfayı ekle</a>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($pages as $page): ?>
                                    <?php $is_protected = in_array($page['slug'], $protected_pages); ?>
                                    <tr>
                                        <td class="px-6 py-4">
                                            <?php echo htmlspecialchars($page['title']); ?>
                                            <?php if ($is_protected): ?>
                                                <span class="ml-2 px-2 py-1 bg-purple-100 text-purple-800 text-xs rounded">
                                                    <i class="fas fa-shield-alt"></i> Korumalı
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 text-gray-600"><?php echo htmlspecialchars($page['slug']); ?></td>
                                        <td class="px-6 py-4">
                                            <input type="number" 
                                                   class="w-20 px-2 py-1 border rounded text-center" 
                                                   value="<?php echo $page['sort_order']; ?>" 
                                                   onchange="updateOrder(<?php echo $page['id']; ?>, this.value)">
                                        </td>
                                        <td class="px-6 py-4">
                                            <select onchange="updateStatus(<?php echo $page['id']; ?>, this.value, this)" 
                                                    class="px-3 py-1 border rounded <?php echo $page['is_published'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                                <option value="1" <?php echo $page['is_published'] ? 'selected' : ''; ?>>Yayında</option>
                                                <option value="0" <?php echo !$page['is_published'] ? 'selected' : ''; ?>>Taslak</option>
                                            </select>
                                        </td>
                                        <td class="px-6 py-4 text-right space-x-2">
                                            <a href="page_form.php?id=<?php echo $page['id']; ?>" 
                                               class="inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                                                <i class="fas fa-edit"></i> Düzenle
                                            </a>
                                            
                                            <?php if (!$is_protected): ?>
                                                <button onclick="deletePage(<?php echo $page['id']; ?>)" 
                                                        class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                                                    <i class="fas fa-trash"></i> Sil
                                                </button>
                                            <?php else: ?>
                                                <button disabled 
                                                        class="bg-gray-300 text-gray-500 px-4 py-2 rounded cursor-not-allowed" 
                                                        title="Korumalı sayfa">
                                                    <i class="fas fa-lock"></i> Korumalı
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
    const csrfToken = "<?php echo $csrf_token; ?>";

    function updateStatus(pageId, newStatus, selectElement) {
        fetch('page_actions.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `action=update_status&page_id=${pageId}&status=${newStatus}&token=${csrfToken}`
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                selectElement.className = 'px-3 py-1 border rounded ' + 
                    (newStatus == '1' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800');
                showMessage('Başarıyla güncellendi!', 'success');
            } else {
                showMessage(data.message || 'Hata!', 'error');
            }
        })
        .catch(error => showMessage('Bağlantı hatası!', 'error'));
    }

    function updateOrder(pageId, newOrder) {
        fetch('page_actions.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `action=update_order&page_id=${pageId}&order=${newOrder}&token=${csrfToken}`
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                showMessage('Sıra güncellendi!', 'success');
            } else {
                showMessage(data.message || 'Hata!', 'error');
            }
        });
    }

    function deletePage(pageId) {
        if (!confirm('Bu sayfayı silmek istediğinizden emin misiniz?')) return;

        fetch('page_actions.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `action=delete&page_id=${pageId}&token=${csrfToken}`
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                showMessage('Sayfa silindi!', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showMessage(data.message || 'Hata!', 'error');
            }
        });
    }

    function showMessage(message, type) {
        const box = document.getElementById('ajax-message');
        box.textContent = message;
        box.className = 'mb-6 p-4 rounded ' + 
            (type === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700');
        box.style.display = 'block';
        setTimeout(() => box.style.display = 'none', 3000);
    }
    </script>
</body>
</html>