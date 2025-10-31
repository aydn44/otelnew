<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../lib/ServiceRepository.php';

$pdo = $GLOBALS['pdo'];
$serviceRepo = new App\Lib\ServiceRepository($pdo);

// Hizmetleri çek
$services = $serviceRepo->getAllServices();

$userName = $_SESSION['user_name'] ?? 'Yönetici';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <title>Hizmet Yönetimi - Hotel PMS</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .sidebar-link.active { background-color: #1D4ED8; }
        
        .service-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            transition: transform 0.3s ease;
        }
        
        .service-card:hover {
            transform: translateY(-5px);
        }
        
        .service-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: white;
            font-size: 1.5rem;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
        
        <div class="flex-1 p-6">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-gray-800 mb-2">🛎️ Hizmet Yönetimi</h1>
                <p class="text-gray-600">Otel hizmetlerinizi yönetin ve düzenleyin</p>
            </div>
            
            <!-- Hizmetler Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($services as $service): ?>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="<?php echo $service['icon_class'] ?: 'fas fa-star'; ?>"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2 text-center"><?php echo htmlspecialchars($service['description']); ?></h3>
                    <p class="text-gray-600 text-center mb-4">Fiyat: ₺<?php echo number_format($service['price'], 0, ',', '.'); ?></p>
                    <div class="text-center">
                        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-edit mr-2"></i>Düzenle
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Yeni Hizmet Ekleme -->
            <div class="mt-8">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold mb-4">Yeni Hizmet Ekle</h2>
                    <form class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Hizmet Adı</label>
                            <input type="text" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Hizmet adını girin">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Fiyat (₺)</label>
                            <input type="number" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="0">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Açıklama</label>
                            <textarea class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" rows="3" placeholder="Hizmet açıklamasını girin"></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-colors">
                                <i class="fas fa-plus mr-2"></i>Hizmet Ekle
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>