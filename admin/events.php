<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../lib/EventRepository.php';

$pdo = $GLOBALS['pdo'];
$eventRepo = new App\Lib\EventRepository($pdo);

// Etkinlikleri çek
$events = $eventRepo->getAllEvents();

$userName = $_SESSION['user_name'] ?? 'Yönetici';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <title>Etkinlik Yönetimi - Hotel PMS</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .sidebar-link.active { background-color: #1D4ED8; }
        
        .event-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            transition: transform 0.3s ease;
        }
        
        .event-card:hover {
            transform: translateY(-5px);
        }
        
        .event-image {
            height: 200px;
            background-size: cover;
            background-position: center;
            border-radius: 10px;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
        
        <div class="flex-1 p-6">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-gray-800 mb-2">🎉 Etkinlik Yönetimi</h1>
                <p class="text-gray-600">Otel etkinliklerinizi yönetin ve düzenleyin</p>
            </div>
            
            <!-- Etkinlikler Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($events as $event): ?>
                <div class="event-card">
                    <div class="event-image" style="background-image: url('<?php echo $event['featured_image'] ? 'uploads/' . $event['featured_image'] : 'https://images.unsplash.com/photo-1519167758481-83f1426e6b1c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'; ?>')"></div>
                    <h3 class="text-xl font-bold mb-2"><?php echo htmlspecialchars($event['title']); ?></h3>
                    <p class="text-gray-600 mb-4"><?php echo htmlspecialchars(substr($event['description'], 0, 100)) . '...'; ?></p>
                    <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                        <span><i class="fas fa-calendar mr-1"></i><?php echo date('d.m.Y H:i', strtotime($event['event_date'])); ?></span>
                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full">Aktif</span>
                    </div>
                    <div class="flex space-x-2">
                        <button class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-edit mr-2"></i>Düzenle
                        </button>
                        <button class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Yeni Etkinlik Ekleme -->
            <div class="mt-8">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold mb-4">Yeni Etkinlik Ekle</h2>
                    <form class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Etkinlik Adı</label>
                            <input type="text" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Etkinlik adını girin">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tarih ve Saat</label>
                            <input type="datetime-local" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Açıklama</label>
                            <textarea class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" rows="3" placeholder="Etkinlik açıklamasını girin"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Görsel</label>
                            <input type="file" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" accept="image/*">
                        </div>
                        <div class="md:col-span-2">
                            <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-colors">
                                <i class="fas fa-plus mr-2"></i>Etkinlik Ekle
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>