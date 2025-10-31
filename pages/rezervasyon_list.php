<?php
/**
 * Oda Listesi Sayfası - Booking.com Stili
 * Müsait odaları gösterir
 */
require_once __DIR__ . '/../config.php';

// Arama parametreleri
$checkin = $_GET['checkin'] ?? date('Y-m-d');
$checkout = $_GET['checkout'] ?? date('Y-m-d', strtotime('+1 day'));
$adults = intval($_GET['adults'] ?? 2);
$children = intval($_GET['children'] ?? 0);

// Gece sayısı hesapla
$checkin_date = new DateTime($checkin);
$checkout_date = new DateTime($checkout);
$nights = $checkin_date->diff($checkout_date)->days;

// Odaları çek
$available_rooms = [];
try {
    $pdo = $GLOBALS['pdo'];
    $stmt = $pdo->query("
        SELECT id, name, description, base_price, currency, featured_image, capacity 
        FROM room_types 
        WHERE is_active = 1
        ORDER BY base_price ASC
    ");
    $available_rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    error_log("Oda çekme hatası: " . $e->getMessage());
}

$page_title = 'Müsait Odalar';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .search-bar {
            background: #003580;
            padding: 20px 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .room-card {
            background: white;
            border: 1px solid #e7e7e7;
            border-radius: 8px;
            overflow: hidden;
            transition: all 0.3s;
            margin-bottom: 16px;
        }
        .room-card:hover {
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
            transform: translateY(-2px);
        }
        .room-image {
            width: 100%;
            height: 240px;
            object-fit: cover;
        }
        .price-box {
            background: #f5f5f5;
            padding: 16px;
            border-radius: 4px;
        }
        .book-btn {
            background: #0071c2;
            color: white;
            padding: 12px 24px;
            border-radius: 4px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            width: 100%;
        }
        .book-btn:hover {
            background: #003580;
        }
        .amenity-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: #ebf3ff;
            border-radius: 4px;
            font-size: 13px;
            margin: 4px;
        }
        .price-old {
            text-decoration: line-through;
            color: #999;
            font-size: 14px;
        }
        .price-current {
            color: #0071c2;
            font-size: 28px;
            font-weight: 700;
        }
        .badge-popular {
            background: #008009;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }
    </style>
</head>
<body class="bg-gray-50">

<!-- Search Bar (Booking.com stili) -->
<div class="search-bar">
    <div class="container mx-auto px-4">
        <form method="GET" class="flex flex-wrap gap-3 items-end">
            
            <div class="flex-1 min-w-[200px]">
                <label class="text-white text-xs font-semibold mb-1 block">Giriş</label>
                <input type="date" name="checkin" value="<?php echo $checkin; ?>" 
                       class="w-full p-3 rounded border-2 border-transparent focus:border-yellow-400 transition">
            </div>
            
            <div class="flex-1 min-w-[200px]">
                <label class="text-white text-xs font-semibold mb-1 block">Çıkış</label>
                <input type="date" name="checkout" value="<?php echo $checkout; ?>" 
                       class="w-full p-3 rounded border-2 border-transparent focus:border-yellow-400 transition">
            </div>
            
            <div class="w-32">
                <label class="text-white text-xs font-semibold mb-1 block">Yetişkin</label>
                <select name="adults" class="w-full p-3 rounded">
                    <?php for($i=1; $i<=6; $i++): ?>
                    <option value="<?php echo $i; ?>" <?php echo $adults==$i ? 'selected':''; ?>><?php echo $i; ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            
            <div class="w-32">
                <label class="text-white text-xs font-semibold mb-1 block">Çocuk</label>
                <select name="children" class="w-full p-3 rounded">
                    <?php for($i=0; $i<=4; $i++): ?>
                    <option value="<?php echo $i; ?>" <?php echo $children==$i ? 'selected':''; ?>><?php echo $i; ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            
            <button type="submit" class="bg-yellow-400 text-gray-900 font-bold px-8 py-3 rounded hover:bg-yellow-500 transition">
                <i class="fas fa-search mr-2"></i>Ara
            </button>
            
        </form>
    </div>
</div>

<!-- Results Info -->
<div class="container mx-auto px-4 py-6">
    <div class="bg-white rounded-lg p-4 mb-4 border-l-4 border-blue-600">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    <?php echo count($available_rooms); ?> oda bulundu
                </h1>
                <p class="text-gray-600 mt-1">
                    <i class="fas fa-calendar mr-2"></i>
                    <?php echo date('d M Y', strtotime($checkin)); ?> - <?php echo date('d M Y', strtotime($checkout)); ?>
                    <span class="mx-2">•</span>
                    <i class="fas fa-moon mr-2"></i><?php echo $nights; ?> gece
                    <span class="mx-2">•</span>
                    <i class="fas fa-user mr-2"></i><?php echo $adults; ?> yetişkin
                    <?php if($children > 0): ?>
                    <span class="mx-2">•</span>
                    <i class="fas fa-child mr-2"></i><?php echo $children; ?> çocuk
                    <?php endif; ?>
                </p>
            </div>
            <a href="../rezervasyon.php" class="text-blue-600 hover:underline">
                <i class="fas fa-edit mr-2"></i>Aramayı Değiştir
            </a>
        </div>
    </div>
</div>

<!-- Room List -->
<div class="container mx-auto px-4 pb-12">
    <div class="max-w-5xl mx-auto">
        
        <?php if (empty($available_rooms)): ?>
            <div class="text-center py-16">
                <i class="fas fa-bed text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-2xl font-bold text-gray-700 mb-2">Oda Bulunamadı</h3>
                <p class="text-gray-600 mb-6">Seçtiğiniz tarihler için müsait oda bulunmuyor.</p>
                <a href="../rezervasyon.php" class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700">
                    Yeni Arama Yap
                </a>
            </div>
        <?php else: ?>
        
        <?php foreach ($available_rooms as $index => $room): 
            $total_price = $room['base_price'] * $nights;
            $tax = $total_price * 0.08;
            $final_price = $total_price + $tax;
        ?>
        
        <div class="room-card">
            <div class="grid md:grid-cols-3 gap-0">
                
                <!-- Image -->
                <div class="relative">
                    <?php if (!empty($room['featured_image'])): ?>
                        <img src="<?php echo BASE_URL . '/uploads/' . htmlspecialchars($room['featured_image']); ?>" 
                             alt="<?php echo htmlspecialchars($room['name']); ?>" 
                             class="room-image">
                    <?php else: ?>
                        <div class="room-image bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                            <i class="fas fa-hotel text-white text-6xl opacity-50"></i>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($index === 0): ?>
                    <div class="absolute top-3 left-3">
                        <span class="badge-popular">
                            <i class="fas fa-star mr-1"></i>En Popüler
                        </span>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Details -->
                <div class="p-6 md:col-span-2">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">
                                <?php echo htmlspecialchars($room['name']); ?>
                            </h2>
                            <div class="flex items-center gap-2 text-sm text-gray-600 mb-3">
                                <i class="fas fa-users text-blue-600"></i>
                                <span><?php echo $room['capacity']; ?> kişiye kadar</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Amenities -->
                    <div class="mb-4">
                        <span class="amenity-item">
                            <i class="fas fa-wifi text-blue-600"></i> Ücretsiz WiFi
                        </span>
                        <span class="amenity-item">
                            <i class="fas fa-tv text-blue-600"></i> TV
                        </span>
                        <span class="amenity-item">
                            <i class="fas fa-wind text-blue-600"></i> Klima
                        </span>
                        <span class="amenity-item">
                            <i class="fas fa-shower text-blue-600"></i> Duş
                        </span>
                        <span class="amenity-item">
                            <i class="fas fa-coffee text-blue-600"></i> Minibar
                        </span>
                    </div>
                    
                    <!-- Description -->
                    <?php if (!empty($room['description'])): ?>
                    <div class="text-sm text-gray-600 mb-4 line-clamp-2">
                        <?php echo strip_tags($room['description']); ?>
                    </div>
                    <?php endif; ?>
                    
                    <div class="border-t pt-4 mt-4">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            
                            <!-- Price -->
                            <div>
                                <div class="text-xs text-gray-600 mb-1">
                                    <?php echo $nights; ?> gece için
                                </div>
                                <div class="flex items-baseline gap-2">
                                    <span class="price-current">
                                        <?php echo number_format($final_price, 0, ',', '.'); ?> ₺
                                    </span>
                                    <span class="text-xs text-gray-600">
                                        (vergiler dahil)
                                    </span>
                                </div>
                                <div class="text-xs text-gray-500 mt-1">
                                    Gecelik <?php echo number_format($room['base_price'], 0, ',', '.'); ?> ₺
                                </div>
                            </div>
                            
                            <!-- Book Button -->
                            <div class="flex flex-col gap-2">
                                <a href="../rezervasyon_onay.php?oda_id=<?php echo $room['id']; ?>&checkin=<?php echo $checkin; ?>&checkout=<?php echo $checkout; ?>&adults=<?php echo $adults; ?>&children=<?php echo $children; ?>" 
                                   class="book-btn text-center">
                                    Rezervasyon Yap
                                    <i class="fas fa-arrow-right ml-2"></i>
                                </a>
                                <p class="text-xs text-green-700 text-center">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Ücretsiz iptal
                                </p>
                            </div>
                            
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        
        <?php endforeach; ?>
        
        <?php endif; ?>
        
    </div>
</div>

<!-- Trust Badges -->
<div class="bg-white border-t py-8">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <div>
                    <i class="fas fa-shield-alt text-3xl text-blue-600 mb-2"></i>
                    <p class="text-sm font-semibold text-gray-700">Güvenli Ödeme</p>
                </div>
                <div>
                    <i class="fas fa-lock text-3xl text-blue-600 mb-2"></i>
                    <p class="text-sm font-semibold text-gray-700">SSL Koruması</p>
                </div>
                <div>
                    <i class="fas fa-headset text-3xl text-blue-600 mb-2"></i>
                    <p class="text-sm font-semibold text-gray-700">7/24 Destek</p>
                </div>
                <div>
                    <i class="fas fa-undo-alt text-3xl text-blue-600 mb-2"></i>
                    <p class="text-sm font-semibold text-gray-700">Kolay İptal</p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>