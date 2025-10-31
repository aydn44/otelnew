<?php
/**
 * REZERVASYON ONAY SAYFASI - DÜZELTİLMİŞ
 */
require_once __DIR__ . '/config.php';

// Parametreler
$oda_id = intval($_GET['oda_id'] ?? 0);
$checkin = $_GET['checkin'] ?? '';
$checkout = $_GET['checkout'] ?? '';
$adults = intval($_GET['adults'] ?? 2);
$children = intval($_GET['children'] ?? 0);

// Gece hesapla
$night_count = 1;
if ($checkin && $checkout) {
    $d1 = new DateTime($checkin);
    $d2 = new DateTime($checkout);
    $night_count = max(1, $d1->diff($d2)->days);
}

// ODA BİLGİSİ ÇEK
$room_type = null;
$error_message = '';

if ($oda_id > 0) {
    try {
        $pdo = $GLOBALS['pdo'];
        $stmt = $pdo->prepare("SELECT * FROM room_types WHERE id = ? AND is_active = 1");
        $stmt->execute([$oda_id]);
        $room_type = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$room_type) {
            $error_message = "Oda bulunamadı!";
        }
    } catch (Exception $e) {
        $error_message = "Hata: " . $e->getMessage();
    }
} else {
    $error_message = "Lütfen önce bir oda seçiniz.";
}

// Fiyat hesapla
$base_price = 0;
$tax_amount = 0;
$total_price = 0;
$currency_symbol = '€';

if ($room_type) {
    $base_price = floatval($room_type['base_price']);
    $tax_rate = floatval($room_type['tax_rate'] ?? 8);
    $subtotal = $base_price * $night_count;
    $tax_amount = $subtotal * ($tax_rate / 100);
    $total_price = $subtotal + $tax_amount;
    
    $currency = $room_type['currency'] ?? 'EUR';
    $currency_symbol = $currency == 'EUR' ? '€' : ($currency == 'USD' ? '$' : '₺');
}

// Form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $room_type) {
    $guest_name = trim($_POST['guest_name'] ?? '');
    $guest_email = trim($_POST['guest_email'] ?? '');
    $guest_phone = trim($_POST['guest_phone'] ?? '');
    $special_requests = trim($_POST['special_requests'] ?? '');
    
    if ($guest_name && $guest_email && $guest_phone) {
        try {
            $pdo->beginTransaction();
            
            $stmt = $pdo->prepare("
                INSERT INTO bookings (
                    room_type_id, guest_name, guest_email, guest_phone,
                    check_in, check_out, adults, children,
                    total_price, currency, status, created_at,
                    special_requests
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW(), ?)
            ");
            
            $stmt->execute([
                $oda_id, $guest_name, $guest_email, $guest_phone,
                $checkin, $checkout, $adults, $children,
                $total_price, $room_type['currency'], $special_requests
            ]);
            
            $booking_id = $pdo->lastInsertId();
            $pdo->commit();
            
            $_SESSION['success_message'] = "Rezervasyon başarılı! No: #" . $booking_id;
            header("Location: rezervasyon_basarili.php?id=" . $booking_id);
            exit;
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $error_message = "Kayıt hatası: " . $e->getMessage();
        }
    } else {
        $error_message = "Lütfen tüm alanları doldurun!";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Rezervasyon Onayı</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">

<div class="container mx-auto px-4 py-8 max-w-6xl">
    
    <?php if ($error_message && !$room_type): ?>
    <div class="max-w-2xl mx-auto bg-red-50 border-l-4 border-red-500 p-6 rounded-lg">
        <h3 class="text-xl font-bold text-red-800 mb-2">
            <i class="fas fa-exclamation-circle mr-2"></i>Bir Sorun Oluştu
        </h3>
        <p class="text-red-700 mb-4"><?php echo htmlspecialchars($error_message); ?></p>
        <a href="pages/rezervasyon_list.php" class="bg-red-600 text-white px-6 py-3 rounded-lg inline-block hover:bg-red-700">
            <i class="fas fa-arrow-left mr-2"></i>Oda Seçimine Git
        </a>
    </div>
    <?php else: ?>
    
    <div class="mb-6">
        <a href="pages/rezervasyon_list.php?checkin=<?php echo $checkin; ?>&checkout=<?php echo $checkout; ?>" 
           class="text-blue-600 hover:underline">
            <i class="fas fa-arrow-left mr-2"></i>Geri Dön
        </a>
        <h1 class="text-3xl font-bold mt-2">Rezervasyon Onayı</h1>
    </div>
    
    <?php if ($error_message): ?>
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 text-red-700">
        <?php echo htmlspecialchars($error_message); ?>
    </div>
    <?php endif; ?>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2">
            <form method="POST" class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-2xl font-bold mb-4">
                    <i class="fas fa-user mr-2 text-blue-600"></i>Misafir Bilgileri
                </h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block font-semibold mb-1">Ad Soyad *</label>
                        <input type="text" name="guest_name" required
                               class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    
                    <div>
                        <label class="block font-semibold mb-1">E-posta *</label>
                        <input type="email" name="guest_email" required
                               class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    
                    <div>
                        <label class="block font-semibold mb-1">Telefon *</label>
                        <input type="tel" name="guest_phone" required
                               class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    
                    <div>
                        <label class="block font-semibold mb-1">Özel İstekler</label>
                        <textarea name="special_requests" rows="3"
                                  class="w-full px-4 py-2 border rounded-lg"></textarea>
                    </div>
                </div>
                
                <button type="submit" 
                        class="w-full mt-6 bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700">
                    <i class="fas fa-check-circle mr-2"></i>Rezervasyonu Tamamla
                </button>
            </form>
        </div>
        
        <div>
            <div class="bg-white rounded-lg shadow-lg p-6 sticky top-4">
                <h3 class="text-xl font-bold mb-4">
                    <i class="fas fa-clipboard-list mr-2 text-blue-600"></i>Özet
                </h3>
                
                <?php if ($room_type['featured_image']): ?>
                <img src="<?php echo BASE_URL . '/uploads/' . $room_type['featured_image']; ?>" 
                     class="w-full h-40 object-cover rounded-lg mb-4">
                <?php endif; ?>
                
                <h4 class="font-bold text-lg mb-3"><?php echo htmlspecialchars($room_type['name']); ?></h4>
                
                <div class="space-y-2 text-sm mb-4">
                    <div><i class="fas fa-calendar-check w-5"></i> <?php echo date('d.m.Y', strtotime($checkin)); ?></div>
                    <div><i class="fas fa-calendar-times w-5"></i> <?php echo date('d.m.Y', strtotime($checkout)); ?></div>
                    <div><i class="fas fa-moon w-5"></i> <?php echo $night_count; ?> gece</div>
                    <div><i class="fas fa-users w-5"></i> <?php echo $adults; ?> yetişkin<?php echo $children > 0 ? ', ' . $children . ' çocuk' : ''; ?></div>
                </div>
                
                <div class="border-t pt-3 space-y-2">
                    <div class="flex justify-between">
                        <span><?php echo $currency_symbol . $base_price; ?> × <?php echo $night_count; ?></span>
                        <span class="font-semibold"><?php echo $currency_symbol . number_format($base_price * $night_count, 2); ?></span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Vergi</span>
                        <span><?php echo $currency_symbol . number_format($tax_amount, 2); ?></span>
                    </div>
                    <div class="border-t pt-2 flex justify-between font-bold text-lg">
                        <span>Toplam</span>
                        <span class="text-green-600"><?php echo $currency_symbol . number_format($total_price, 2); ?></span>
                    </div>
                </div>
                
                <div class="mt-4 p-3 bg-green-50 rounded-lg text-sm text-green-800">
                    <i class="fas fa-check-circle mr-2"></i>Ücretsiz iptal (48 saat öncesine kadar)
                </div>
            </div>
        </div>
        
    </div>
    
    <?php endif; ?>
</div>

</body>
</html>