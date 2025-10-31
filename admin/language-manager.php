<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';

$pdo = $GLOBALS['pdo'];

// İşlem mesajları
$success = $_SESSION['lang_success'] ?? null;
$error = $_SESSION['lang_error'] ?? null;
unset($_SESSION['lang_success'], $_SESSION['lang_error']);

// Dilleri güvenli şekilde çek
$languages = [];
try {
    $languages = $pdo->query("
        SELECT 
            code, 
            name, 
            native_name,
            flag,
            is_active,
            is_default,
            display_order
        FROM languages 
        ORDER BY is_default DESC, display_order ASC, name ASC
    ")->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error = "Veritabanı hatası: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dil Yönetimi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Emoji bayraklar için font desteği */
        body, table, button, span {
            font-family: "Segoe UI Emoji", "Apple Color Emoji", "Noto Color Emoji", system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
        }
        
        /* Bayrak sütunu daha büyük */
        .flag-column {
            font-size: 2rem;
            line-height: 1;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
        
        <div class="flex-1 p-10">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800">
                    <i class="fas fa-language text-blue-600 mr-3"></i>Dil Yönetimi
                </h1>
                <button onclick="openAddLanguageModal()" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg">
                    <i class="fas fa-plus mr-2"></i>Yeni Dil Ekle
                </button>
            </div>

            <?php if ($success): ?>
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                    <i class="fas fa-check-circle mr-2"></i><?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                    <i class="fas fa-exclamation-circle mr-2"></i><?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- Önemli Bilgi -->
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-info-circle text-blue-500 text-xl"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800">Önemli Bilgiler:</h3>
                        <div class="mt-2 text-sm text-blue-700">
                            <ul class="list-disc list-inside space-y-1">
                                <li><strong>Aktif</strong> diller kullanıcı tarafında görünür</li>
                                <li><strong>Pasif</strong> diller admin panelde içerik girişi yapılabilir ama sitede görünmez</li>
                                <li>En az 1 dil aktif olmalıdır</li>
                                <li>Varsayılan dil her zaman aktif kalır</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dil Listesi -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 border-b">
                    <h2 class="text-xl font-semibold">
                        <i class="fas fa-globe mr-2 text-blue-600"></i>Yüklü Diller (<?php echo count($languages); ?>)
                    </h2>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="p-4 text-left">Bayrak</th>
                                <th class="p-4 text-left">Dil Adı</th>
                                <th class="p-4 text-left">Kod</th>
                                <th class="p-4 text-center">Varsayılan</th>
                                <th class="p-4 text-center">Durum</th>
                                <th class="p-4 text-center">Sıra</th>
                                <th class="p-4 text-right">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($languages as $lang): ?>
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="p-4 flag-column">
                                        <span style="font-size: 2.5rem;"><?php 
                                            // KRİTİK: htmlspecialchars KULLANMA! Emoji bozar!
                                            $flag = $lang['flag'] ?? '🌐';
                                            echo $flag; // Direkt yazdır
                                        ?></span>
                                    </td>
                                    <td class="p-4">
                                        <span class="font-medium"><?php echo htmlspecialchars($lang['name']); ?></span>
                                        <?php if ($lang['is_default']): ?>
                                            <span class="ml-2 bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">Varsayılan</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-4">
                                        <code class="bg-gray-100 px-2 py-1 rounded"><?php echo htmlspecialchars($lang['code']); ?></code>
                                    </td>
                                    <td class="p-4 text-center">
                                        <?php if ($lang['is_default']): ?>
                                            <i class="fas fa-star text-yellow-500"></i>
                                        <?php else: ?>
                                            <button onclick="setDefault('<?php echo $lang['code']; ?>')" 
                                                    class="text-gray-400 hover:text-yellow-500" 
                                                    title="Varsayılan yap">
                                                <i class="far fa-star"></i>
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-4 text-center">
                                        <button onclick="toggleLanguage('<?php echo $lang['code']; ?>', <?php echo $lang['is_active']; ?>)" 
                                                class="px-3 py-1 rounded text-sm font-medium <?php echo $lang['is_active'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>"
                                                <?php echo $lang['is_default'] ? 'disabled title="Varsayılan dil kapatılamaz"' : ''; ?>>
                                            <?php echo $lang['is_active'] ? 'Aktif' : 'Pasif'; ?>
                                        </button>
                                    </td>
                                    <td class="p-4 text-center">
                                        <input type="number" 
                                               value="<?php echo $lang['display_order']; ?>" 
                                               onchange="updateOrder('<?php echo $lang['code']; ?>', this.value)"
                                               class="w-16 text-center border rounded px-2 py-1">
                                    </td>
                                    <td class="p-4 text-right space-x-2">
                                        <button onclick="editLanguage('<?php echo $lang['code']; ?>')" 
                                                class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                            <i class="fas fa-edit"></i> Düzenle
                                        </button>
                                        <?php if (!$lang['is_default']): ?>
                                            <button onclick="deleteLanguage('<?php echo $lang['code']; ?>')" 
                                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                                <i class="fas fa-trash"></i> Sil
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- İstatistikler -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-blue-100 rounded-lg p-3">
                            <i class="fas fa-globe text-blue-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Toplam Dil</p>
                            <p class="text-2xl font-bold"><?php echo count($languages); ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-green-100 rounded-lg p-3">
                            <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Aktif Dil</p>
                            <p class="text-2xl font-bold"><?php 
                                $activeCount = 0;
                                foreach ($languages as $l) {
                                    if ($l['is_active']) $activeCount++;
                                }
                                echo $activeCount;
                            ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-yellow-100 rounded-lg p-3">
                            <i class="fas fa-star text-yellow-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Varsayılan</p>
                            <p class="text-xl font-bold">
                                <?php 
                                $defaultLang = 'Yok';
                                foreach ($languages as $l) {
                                    if ($l['is_default']) {
                                        $defaultLang = $l['name'];
                                        break;
                                    }
                                }
                                echo $defaultLang;
                                ?>
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-red-100 rounded-lg p-3">
                            <i class="fas fa-times-circle text-red-600 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-600">Pasif Dil</p>
                            <p class="text-2xl font-bold">
                                <?php 
                                $inactiveCount = 0;
                                foreach ($languages as $l) {
                                    if (!$l['is_active']) $inactiveCount++;
                                }
                                echo $inactiveCount;
                                ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleLanguage(code, currentStatus) {
            if (confirm('Dil durumunu değiştirmek istediğinizden emin misiniz?')) {
                window.location.href = `language_actions.php?action=toggle&code=${code}`;
            }
        }

        function setDefault(code) {
            if (confirm('Bu dili varsayılan yapmak istediğinizden emin misiniz?')) {
                window.location.href = `language_actions.php?action=set_default&code=${code}`;
            }
        }

        function updateOrder(code, order) {
            window.location.href = `language_actions.php?action=update_order&code=${code}&order=${order}`;
        }

        function deleteLanguage(code) {
            if (confirm('Bu dili silmek istediğinizden emin misiniz? Tüm çeviriler silinecek!')) {
                window.location.href = `language_actions.php?action=delete&code=${code}`;
            }
        }

        function openAddLanguageModal() {
            alert('Yeni dil ekleme özelliği yakında eklenecek!\n\nŞu anda mevcut diller:\n🇹🇷 Türkçe\n🇬🇧 English\n🇩🇪 Deutsch\n🇷🇺 Русский\n🇸🇦 العربية\n🇮🇹 Italiano\n🇫🇷 Français');
        }

        function editLanguage(code) {
            alert('Dil düzenleme özelliği yakında eklenecek!');
        }
    </script>
</body>
</html>



