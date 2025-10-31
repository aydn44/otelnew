<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../lib/RoomRepository.php';
require_once __DIR__ . '/../lib/PageRepository.php';

$pdo = $GLOBALS['pdo'];
$roomRepo = new App\Lib\RoomRepository($pdo);
$pageRepo = new App\Lib\PageRepository($pdo);

// Ana sayfa featured durumu güncelleme
if (isset($_POST['update_homepage_featured'])) {
    $roomTypeId = $_POST['room_type_id'] ?? 0;
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
    $displayOrder = $_POST['display_order'] ?? 0;
    
    if ($roomRepo->updateRoomTypeFeaturedStatus($roomTypeId, $isFeatured, $displayOrder)) {
        $_SESSION['success_message'] = "Ana sayfa ayarları başarıyla güncellendi.";
    } else {
        $_SESSION['error_message'] = "Ana sayfa ayarları güncellenirken hata oluştu.";
    }
    header('Location: rooms.php?tab=homepage');
    exit;
}

$allPhysicalRooms = $roomRepo->getAllPhysicalRooms();
$allRoomTypes = $roomRepo->getAllRoomTypes();

$success_message = $_SESSION['success_message'] ?? null;
unset($_SESSION['success_message']);
$error_message = $_SESSION['error_message'] ?? null;
unset($_SESSION['error_message']);

$menu_pages = $pageRepo->getMenuPages();

// Aktif sekme
$activeTab = $_GET['tab'] ?? 'status';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Oda Yönetimi</title>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .sidebar-link.active { background-color: #1D4ED8; }
        .tab-btn { cursor: pointer; transition: all 0.3s; }
        .tab-btn.active { background-color: #3B82F6; color: white; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .featured-badge {
            animation: pulse 2s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
    </style>
</head>
<body class="bg-gray-200">
    <div class="flex min-h-screen">
        <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
        <div class="flex-1 p-10">
            <h1 class="text-3xl font-bold text-gray-800 mb-8">Oda Yönetimi</h1>
            
            <?php if ($success_message): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <i class="fas fa-check-circle mr-2"></i><?php echo htmlspecialchars($success_message); ?>
                </div>
            <?php endif; ?>
            <?php if ($error_message): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <i class="fas fa-exclamation-triangle mr-2"></i><?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <!-- Sekmeler -->
            <div class="bg-white rounded-lg shadow-lg mb-8">
                <div class="flex border-b">
                    <button class="tab-btn px-6 py-3 <?php echo $activeTab === 'status' ? 'active' : 'bg-gray-100'; ?>" onclick="switchTab('status')">
                        <i class="fas fa-door-open mr-2"></i>Oda Durumları
                    </button>
                    <button class="tab-btn px-6 py-3 <?php echo $activeTab === 'types' ? 'active' : 'bg-gray-100'; ?>" onclick="switchTab('types')">
                        <i class="fas fa-bed mr-2"></i>Oda Tipleri
                    </button>
                    <button class="tab-btn px-6 py-3 <?php echo $activeTab === 'homepage' ? 'active' : 'bg-gray-100'; ?>" onclick="switchTab('homepage')">
                        <i class="fas fa-home mr-2"></i>Ana Sayfa Odaları
                    </button>
                </div>

                <!-- Oda Durumları Sekmesi -->
                <div id="status" class="tab-content <?php echo $activeTab === 'status' ? 'active' : ''; ?> p-6">
                    <h2 class="text-xl font-semibold mb-4">Oda Durumları</h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                        <?php foreach ($allPhysicalRooms as $room): ?>
                            <div class="border rounded-lg p-4 text-center <?php echo $room['status'] === 'available' ? 'bg-green-50' : ($room['status'] === 'occupied' ? 'bg-red-50' : 'bg-gray-50'); ?>">
                                <p class="font-bold text-lg"><?php echo htmlspecialchars($room['room_number']); ?></p>
                                <p class="text-sm text-gray-600 mb-2"><?php echo htmlspecialchars($room['type_name']); ?></p>
                                <div class="mt-2">
                                    <form action="room_actions.php" method="POST" class="inline-block">
                                        <input type="hidden" name="action" value="update_room_status">
                                        <input type="hidden" name="room_id" value="<?php echo htmlspecialchars($room['id']); ?>">
                                        <select name="status" onchange="this.form.submit()" class="bg-white border rounded-md p-1 text-sm w-full <?php 
                                            if ($room['status'] == 'available') echo 'text-green-600 border-green-300'; 
                                            elseif ($room['status'] == 'occupied') echo 'text-red-600 border-red-300'; 
                                            else echo 'text-gray-600 border-gray-300';
                                        ?>">
                                            <option value="available" <?php echo ($room['status'] == 'available') ? 'selected' : ''; ?>>✓ Boş</option>
                                            <option value="occupied" <?php echo ($room['status'] == 'occupied') ? 'selected' : ''; ?>>✗ Dolu</option>
                                            <option value="maintenance" <?php echo ($room['status'] == 'maintenance') ? 'selected' : ''; ?>>⚙ Bakımda</option>
                                        </select>
                                    </form>
                                    <div class="mt-2 flex justify-center gap-2">
                                        <a href="room_edit_form.php?id=<?php echo htmlspecialchars($room['id']); ?>" class="text-blue-600 hover:text-blue-800" title="Oda Detaylarını Düzenle">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="room_actions.php?action=delete_physical_room&id=<?php echo htmlspecialchars($room['id']); ?>" class="text-red-600 hover:text-red-800" title="Odayı Sil" onclick="return confirm('Bu odayı silmek istediğinizden emin misiniz? Bu işlem geri alınamaz.');">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-8 bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-4">Yeni Fiziksel Oda Ekle</h3>
                        <form action="room_actions.php" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <input type="hidden" name="action" value="add_physical_room">
                            <div>
                                <label class="block text-sm font-medium mb-1">Oda Numarası:</label>
                                <input type="text" name="room_number" class="w-full border rounded px-3 py-2" placeholder="Örn: 101" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Oda Tipi:</label>
                                <select name="room_type_id" class="w-full border rounded px-3 py-2" required>
                                    <option value="">Seçiniz...</option>
                                    <?php foreach ($allRoomTypes as $type): ?>
                                        <option value="<?php echo htmlspecialchars($type['id']); ?>"><?php echo htmlspecialchars($type['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="flex items-end">
                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                                    <i class="fas fa-plus mr-2"></i>Oda Ekle
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Oda Tipleri Sekmesi -->
                <div id="types" class="tab-content <?php echo $activeTab === 'types' ? 'active' : ''; ?> p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-semibold">Oda Tipleri</h2>
                        <a href="room_type_form.php" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            <i class="fas fa-plus mr-2"></i>Yeni Tip Ekle
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-gray-100 border-b">
                                    <th class="px-4 py-3">Adı</th>
                                    <th class="px-4 py-3">Kapasite</th>
                                    <th class="px-4 py-3">Fiyat</th>
                                    <th class="px-4 py-3">Görsel</th>
                                    <th class="px-4 py-3 text-right">İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $room_types_list = $roomRepo->getAllRoomTypes();
                                if (empty($room_types_list)): ?>
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                            <i class="fas fa-bed text-4xl mb-2"></i>
                                            <p>Hiç oda tipi bulunamadı.</p>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($room_types_list as $room_type): 
                                        $type_details = $roomRepo->getRoomTypeById($room_type['id']);
                                    ?>
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-4 py-3 font-semibold"><?php echo htmlspecialchars($room_type['name']); ?></td>
                                        <td class="px-4 py-3">
                                            <i class="fas fa-users text-gray-500 mr-1"></i>
                                            <?php echo htmlspecialchars($type_details['capacity'] ?? '-'); ?> Kişi
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="font-semibold text-green-600">
                                                <?php echo htmlspecialchars($type_details['base_price'] ?? '-'); ?> 
                                                <?php echo htmlspecialchars($type_details['currency'] ?? 'TL'); ?>
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <?php if (!empty($type_details['featured_image'])): ?>
                                                <img src="/uploads/<?php echo htmlspecialchars($type_details['featured_image']); ?>" 
                                                     alt="<?php echo htmlspecialchars($room_type['name']); ?>"
                                                     class="w-16 h-16 object-cover rounded">
                                            <?php else: ?>
                                                <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center">
                                                    <i class="fas fa-image text-gray-400"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <a href="room_type_form.php?id=<?php echo htmlspecialchars($room_type['id']); ?>" 
                                               class="text-blue-600 hover:text-blue-800 mr-3">
                                                <i class="fas fa-edit"></i> Düzenle
                                            </a>
                                            <a href="room_type_delete.php?id=<?php echo htmlspecialchars($room_type['id']); ?>" 
                                               class="text-red-600 hover:text-red-800" 
                                               onclick="return confirm('Bu oda tipini silmek istediğinizden emin misiniz?');">
                                                <i class="fas fa-trash"></i> Sil
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Ana Sayfa Odaları Sekmesi -->
                <div id="homepage" class="tab-content <?php echo $activeTab === 'homepage' ? 'active' : ''; ?> p-6">
                    <div class="mb-6">
                        <h2 class="text-xl font-semibold mb-2">
                            <i class="fas fa-home mr-2 text-blue-600"></i>Ana Sayfada Gösterilecek Odalar
                        </h2>
                        <p class="text-gray-600 text-sm">
                            Buradan ana sayfada hangi oda tiplerinin gösterileceğini ve sıralamasını belirleyebilirsiniz.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-4">
                        <?php 
                        $stmt = $pdo->query("
                            SELECT rt.*, rtt.name, rtt.description 
                            FROM room_types rt 
                            JOIN room_type_translations rtt ON rt.id = rtt.room_type_id 
                            WHERE rtt.language_code = 'tr' AND rt.is_active = 1
                            ORDER BY rt.is_featured_homepage DESC, rt.homepage_display_order ASC, rt.id ASC
                        ");
                        $room_types_homepage = $stmt->fetchAll();

                        foreach ($room_types_homepage as $room_type): 
                        ?>
                            <form method="POST" class="bg-white border-2 rounded-lg p-5 hover:shadow-lg transition-all <?php echo $room_type['is_featured_homepage'] ? 'border-green-400' : 'border-gray-200'; ?>">
                                <input type="hidden" name="update_homepage_featured" value="1">
                                <input type="hidden" name="room_type_id" value="<?php echo $room_type['id']; ?>">
                                
                                <div class="flex items-center gap-4">
                                    <!-- Checkbox -->
                                    <div class="flex items-center">
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" 
                                                   name="is_featured" 
                                                   id="featured_<?php echo $room_type['id']; ?>"
                                                   <?php echo $room_type['is_featured_homepage'] ? 'checked' : ''; ?>
                                                   class="sr-only peer">
                                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                                        </label>
                                    </div>

                                    <!-- Oda Görsel -->
                                    <?php if ($room_type['featured_image']): ?>
                                    <div class="w-20 h-20 flex-shrink-0">
                                        <img src="/uploads/<?php echo htmlspecialchars($room_type['featured_image']); ?>" 
                                             alt="<?php echo htmlspecialchars($room_type['name']); ?>"
                                             class="w-full h-full object-cover rounded-lg shadow">
                                    </div>
                                    <?php else: ?>
                                    <div class="w-20 h-20 flex-shrink-0 bg-gradient-to-br from-gray-200 to-gray-300 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-image text-gray-400 text-2xl"></i>
                                    </div>
                                    <?php endif; ?>

                                    <!-- Oda Bilgileri -->
                                    <div class="flex-1">
                                        <label for="featured_<?php echo $room_type['id']; ?>" class="cursor-pointer">
                                            <h3 class="font-bold text-lg text-gray-800">
                                                <?php echo htmlspecialchars($room_type['name']); ?>
                                            </h3>
                                            <div class="flex items-center gap-4 mt-1">
                                                <span class="text-sm text-gray-600">
                                                    <i class="fas fa-users mr-1"></i><?php echo htmlspecialchars($room_type['capacity']); ?> Kişi
                                                </span>
                                                <span class="text-sm font-semibold text-green-600">
                                                    <i class="fas fa-tag mr-1"></i><?php echo htmlspecialchars($room_type['base_price']); ?> <?php echo htmlspecialchars($room_type['currency']); ?>
                                                </span>
                                            </div>
                                        </label>
                                    </div>

                                    <!-- Sıralama -->
                                    <div class="w-32">
                                        <label class="block text-xs font-semibold text-gray-600 mb-1">Sıralama:</label>
                                        <input type="number" 
                                               name="display_order" 
                                               value="<?php echo $room_type['homepage_display_order']; ?>"
                                               min="0"
                                               class="w-full border-2 border-gray-300 rounded-lg px-3 py-2 text-center font-bold focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                                    </div>

                                    <!-- Kaydet Butonu -->
                                    <div>
                                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold shadow-md hover:shadow-lg transition-all">
                                            <i class="fas fa-save mr-2"></i>Kaydet
                                        </button>
                                    </div>
                                </div>

                                <?php if ($room_type['is_featured_homepage']): ?>
                                <div class="mt-3 flex items-center">
                                    <span class="inline-flex items-center bg-green-100 text-green-800 text-xs font-semibold px-3 py-1 rounded-full featured-badge">
                                        <i class="fas fa-check-circle mr-1"></i>Ana sayfada gösteriliyor
                                    </span>
                                    <span class="ml-3 text-xs text-gray-500">
                                        Sıralama: <?php echo $room_type['homepage_display_order']; ?>
                                    </span>
                                </div>
                                <?php endif; ?>
                            </form>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-6 bg-blue-50 border-2 border-blue-200 rounded-lg p-5">
                        <div class="flex items-start">
                            <i class="fas fa-info-circle text-blue-500 text-xl mt-1 mr-3"></i>
                            <div class="text-sm text-blue-800">
                                <p class="font-semibold mb-2 text-base">💡 Nasıl Kullanılır?</p>
                                <ul class="list-disc list-inside space-y-1 ml-2">
                                    <li>Anahtarı açın ✓ = Ana sayfada göster</li>
                                    <li>Sıralama: 0, 1, 2, 3... (küçük numara önce gelir)</li>
                                    <li>Her oda için ayrı ayrı "Kaydet" butonuna tıklayın</li>
                                    <li>Sadece aktif oda tipleri gösterilir</li>
                                </ul>
                                <div class="mt-3 p-3 bg-white rounded border border-blue-200">
                                    <p class="font-semibold text-blue-900 mb-1">Örnek Sıralama:</p>
                                    <p class="text-xs">Double Oda (0) → Twin Oda (1) → Family Oda (2)</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active', 'bg-blue-500', 'text-white');
                btn.classList.add('bg-gray-100');
            });
            
            document.getElementById(tabName).classList.add('active');
            event.target.classList.remove('bg-gray-100');
            event.target.classList.add('active');
            
            const url = new URL(window.location);
            url.searchParams.set('tab', tabName);
            window.history.pushState({}, '', url);
        }
    </script>
</body>
</html>