<?php
/**
 * GELİŞMİŞ ODA YÖNETİMİ - CHANNEL MANAGER
 * Tüm oda ayarlarını tek yerden yönetin
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';

$pdo = $GLOBALS['pdo'];

// Oda ID'si
$room_id = $_GET['id'] ?? 0;
$is_new = ($room_id == 0);

// Mevcut oda bilgisi
$room = [];
if (!$is_new) {
    $stmt = $pdo->prepare("SELECT * FROM room_types WHERE id = ?");
    $stmt->execute([$room_id]);
    $room = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$room) {
        die("Oda bulunamadı!");
    }
}

// Tüm özellikleri çek
$amenities_stmt = $pdo->query("
    SELECT * FROM room_amenities 
    WHERE is_active = 1 
    ORDER BY category, display_order
");
$all_amenities = $amenities_stmt->fetchAll(PDO::FETCH_ASSOC);

// Bu odanın seçili özelliklerini çek
$selected_amenities = [];
if (!$is_new) {
    $stmt = $pdo->prepare("SELECT amenity_id FROM room_type_amenities WHERE room_type_id = ?");
    $stmt->execute([$room_id]);
    $selected_amenities = $stmt->fetchAll(PDO::FETCH_COLUMN);
}

// İptal politikaları
$policies_stmt = $pdo->query("SELECT * FROM cancellation_policies WHERE is_active = 1 ORDER BY hours_before_checkin");
$cancellation_policies = $policies_stmt->fetchAll(PDO::FETCH_ASSOC);

// Form işleme
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();
        
        // Temel bilgiler
        $name = $_POST['name'] ?? 'Oda';
        $description = $_POST['description'] ?? '';
        $capacity = intval($_POST['capacity'] ?? 2);
        $base_price = floatval($_POST['base_price'] ?? 0);
        $currency = $_POST['currency'] ?? 'EUR';
        
        // Yeni alanlar
        $cancellation_policy_id = !empty($_POST['cancellation_policy_id']) ? intval($_POST['cancellation_policy_id']) : NULL;
        $min_stay = intval($_POST['min_stay'] ?? 1);
        $max_stay = !empty($_POST['max_stay']) ? intval($_POST['max_stay']) : NULL;
        $checkin_time = $_POST['checkin_time'] ?? '14:00:00';
        $checkout_time = $_POST['checkout_time'] ?? '12:00:00';
        $max_adults = intval($_POST['max_adults'] ?? 2);
        $max_children = intval($_POST['max_children'] ?? 2);
        $bed_type = $_POST['bed_type'] ?? '';
        $room_size = !empty($_POST['room_size']) ? intval($_POST['room_size']) : NULL;
        $smoking_allowed = isset($_POST['smoking_allowed']) ? 1 : 0;
        $pets_allowed = isset($_POST['pets_allowed']) ? 1 : 0;
        $breakfast_included = isset($_POST['breakfast_included']) ? 1 : 0;
        $breakfast_price = !empty($_POST['breakfast_price']) ? floatval($_POST['breakfast_price']) : NULL;
        $tax_rate = floatval($_POST['tax_rate'] ?? 8.00);
        $extra_bed_available = isset($_POST['extra_bed_available']) ? 1 : 0;
        $extra_bed_price = !empty($_POST['extra_bed_price']) ? floatval($_POST['extra_bed_price']) : NULL;
        
        if ($is_new) {
            // Yeni oda ekle
            $stmt = $pdo->prepare("
                INSERT INTO room_types (
                    name, description, base_price, currency, capacity,
                    cancellation_policy_id, min_stay, max_stay,
                    checkin_time, checkout_time, max_adults, max_children,
                    bed_type, room_size, smoking_allowed, pets_allowed,
                    breakfast_included, breakfast_price, tax_rate,
                    extra_bed_available, extra_bed_price, is_active
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)
            ");
            $stmt->execute([
                $name, $description, $base_price, $currency, $capacity,
                $cancellation_policy_id, $min_stay, $max_stay,
                $checkin_time, $checkout_time, $max_adults, $max_children,
                $bed_type, $room_size, $smoking_allowed, $pets_allowed,
                $breakfast_included, $breakfast_price, $tax_rate,
                $extra_bed_available, $extra_bed_price
            ]);
            $room_id = $pdo->lastInsertId();
        } else {
            // Mevcut odayı güncelle
            $stmt = $pdo->prepare("
                UPDATE room_types SET
                    name = ?, description = ?, base_price = ?, currency = ?, capacity = ?,
                    cancellation_policy_id = ?, min_stay = ?, max_stay = ?,
                    checkin_time = ?, checkout_time = ?, max_adults = ?, max_children = ?,
                    bed_type = ?, room_size = ?, smoking_allowed = ?, pets_allowed = ?,
                    breakfast_included = ?, breakfast_price = ?, tax_rate = ?,
                    extra_bed_available = ?, extra_bed_price = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $name, $description, $base_price, $currency, $capacity,
                $cancellation_policy_id, $min_stay, $max_stay,
                $checkin_time, $checkout_time, $max_adults, $max_children,
                $bed_type, $room_size, $smoking_allowed, $pets_allowed,
                $breakfast_included, $breakfast_price, $tax_rate,
                $extra_bed_available, $extra_bed_price, $room_id
            ]);
        }
        
        // Özellikleri güncelle
        $pdo->prepare("DELETE FROM room_type_amenities WHERE room_type_id = ?")->execute([$room_id]);
        
        if (!empty($_POST['amenities'])) {
            $stmt = $pdo->prepare("INSERT INTO room_type_amenities (room_type_id, amenity_id) VALUES (?, ?)");
            foreach ($_POST['amenities'] as $amenity_id) {
                $stmt->execute([$room_id, intval($amenity_id)]);
            }
        }
        
        $pdo->commit();
        $_SESSION['success_message'] = "Oda başarıyla " . ($is_new ? "eklendi" : "güncellendi") . "!";
        header("Location: room_manager.php?id=" . $room_id);
        exit;
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Hata: " . $e->getMessage();
    }
}

$page_title = $is_new ? 'Yeni Oda Ekle' : 'Oda Düzenle';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Channel Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .tab-button {
            padding: 12px 24px;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
        }
        .tab-button.active {
            border-bottom-color: #0071c2;
            color: #0071c2;
            font-weight: 600;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
        .amenity-checkbox {
            display: none;
        }
        .amenity-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .amenity-checkbox:checked + .amenity-label {
            background: #ebf3ff;
            border-color: #0071c2;
            color: #0071c2;
        }
    </style>
</head>
<body class="bg-gray-100">

<div class="container mx-auto px-4 py-8 max-w-6xl">
    
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900"><?php echo $page_title; ?></h1>
            <p class="text-gray-600 mt-1">Tüm oda ayarlarını buradan yönetin</p>
        </div>
        <a href="room_types.php" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition">
            <i class="fas fa-arrow-left mr-2"></i>Geri Dön
        </a>
    </div>
    
    <?php if (!empty($_SESSION['success_message'])): ?>
    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded">
        <p class="text-green-700"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></p>
    </div>
    <?php endif; ?>
    
    <?php if (!empty($error)): ?>
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded">
        <p class="text-red-700"><?php echo $error; ?></p>
    </div>
    <?php endif; ?>
    
    <!-- Tabs -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="flex border-b overflow-x-auto">
            <button class="tab-button active" onclick="showTab('basic')">
                <i class="fas fa-info-circle mr-2"></i>Temel Bilgiler
            </button>
            <button class="tab-button" onclick="showTab('pricing')">
                <i class="fas fa-dollar-sign mr-2"></i>Fiyat & Kapasite
            </button>
            <button class="tab-button" onclick="showTab('amenities')">
                <i class="fas fa-check-circle mr-2"></i>Özellikler
            </button>
            <button class="tab-button" onclick="showTab('policies')">
                <i class="fas fa-shield-alt mr-2"></i>Politikalar
            </button>
            <button class="tab-button" onclick="showTab('extras')">
                <i class="fas fa-plus-circle mr-2"></i>Ekstralar
            </button>
        </div>
        
        <form method="POST" class="p-8">
            
            <!-- TAB 1: Temel Bilgiler -->
            <div id="basic" class="tab-content active">
                <h3 class="text-xl font-bold mb-6">Temel Bilgiler</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block font-semibold mb-2">Oda Adı *</label>
                        <input type="text" name="name" value="<?php echo htmlspecialchars($room['name'] ?? ''); ?>" 
                               class="w-full border rounded-lg px-4 py-3" required>
                    </div>
                    
                    <div>
                        <label class="block font-semibold mb-2">Yatak Tipi</label>
                        <select name="bed_type" class="w-full border rounded-lg px-4 py-3">
                            <option value="">Seçiniz</option>
                            <option value="1 Çift Kişilik" <?php echo ($room['bed_type'] ?? '') == '1 Çift Kişilik' ? 'selected' : ''; ?>>1 Çift Kişilik</option>
                            <option value="2 Tek Kişilik" <?php echo ($room['bed_type'] ?? '') == '2 Tek Kişilik' ? 'selected' : ''; ?>>2 Tek Kişilik</option>
                            <option value="1 Çift + 1 Tek" <?php echo ($room['bed_type'] ?? '') == '1 Çift + 1 Tek' ? 'selected' : ''; ?>>1 Çift + 1 Tek</option>
                            <option value="King Size" <?php echo ($room['bed_type'] ?? '') == 'King Size' ? 'selected' : ''; ?>>King Size</option>
                        </select>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block font-semibold mb-2">Açıklama</label>
                        <textarea name="description" rows="4" class="w-full border rounded-lg px-4 py-3"><?php echo htmlspecialchars($room['description'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>
            
            <!-- TAB 2: Fiyat & Kapasite -->
            <div id="pricing" class="tab-content">
                <h3 class="text-xl font-bold mb-6">Fiyatlandırma ve Kapasite</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block font-semibold mb-2">Gecelik Fiyat *</label>
                        <input type="number" step="0.01" name="base_price" value="<?php echo $room['base_price'] ?? 0; ?>" 
                               class="w-full border rounded-lg px-4 py-3" required>
                    </div>
                    
                    <div>
                        <label class="block font-semibold mb-2">Para Birimi</label>
                        <select name="currency" class="w-full border rounded-lg px-4 py-3">
                            <option value="EUR" <?php echo ($room['currency'] ?? 'EUR') == 'EUR' ? 'selected' : ''; ?>>EUR (€)</option>
                            <option value="USD" <?php echo ($room['currency'] ?? '') == 'USD' ? 'selected' : ''; ?>>USD ($)</option>
                            <option value="TRY" <?php echo ($room['currency'] ?? '') == 'TRY' ? 'selected' : ''; ?>>TRY (₺)</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block font-semibold mb-2">Vergi Oranı (%)</label>
                        <input type="number" step="0.01" name="tax_rate" value="<?php echo $room['tax_rate'] ?? 8.00; ?>" 
                               class="w-full border rounded-lg px-4 py-3">
                    </div>
                    
                    <div>
                        <label class="block font-semibold mb-2">Maks. Yetişkin</label>
                        <input type="number" name="max_adults" value="<?php echo $room['max_adults'] ?? 2; ?>" 
                               class="w-full border rounded-lg px-4 py-3">
                    </div>
                    
                    <div>
                        <label class="block font-semibold mb-2">Maks. Çocuk</label>
                        <input type="number" name="max_children" value="<?php echo $room['max_children'] ?? 2; ?>" 
                               class="w-full border rounded-lg px-4 py-3">
                    </div>
                    
                    <div>
                        <label class="block font-semibold mb-2">Oda Boyutu (m²)</label>
                        <input type="number" name="room_size" value="<?php echo $room['room_size'] ?? ''; ?>" 
                               class="w-full border rounded-lg px-4 py-3">
                    </div>
                </div>
            </div>
            
            <!-- TAB 3: Özellikler -->
            <div id="amenities" class="tab-content">
                <h3 class="text-xl font-bold mb-6">Oda Özellikleri</h3>
                
                <?php 
                $categories = ['basic' => 'Temel', 'bathroom' => 'Banyo', 'entertainment' => 'Eğlence', 'comfort' => 'Konfor', 'view' => 'Manzara'];
                foreach ($categories as $cat_key => $cat_name): 
                    $cat_amenities = array_filter($all_amenities, fn($a) => $a['category'] == $cat_key);
                    if (empty($cat_amenities)) continue;
                ?>
                <div class="mb-6">
                    <h4 class="font-semibold text-lg mb-3 text-gray-700"><?php echo $cat_name; ?></h4>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        <?php foreach ($cat_amenities as $amenity): ?>
                        <div>
                            <input type="checkbox" 
                                   class="amenity-checkbox" 
                                   id="amenity_<?php echo $amenity['id']; ?>" 
                                   name="amenities[]" 
                                   value="<?php echo $amenity['id']; ?>"
                                   <?php echo in_array($amenity['id'], $selected_amenities) ? 'checked' : ''; ?>>
                            <label for="amenity_<?php echo $amenity['id']; ?>" class="amenity-label">
                                <i class="fas <?php echo $amenity['icon']; ?>"></i>
                                <span><?php echo htmlspecialchars($amenity['name']); ?></span>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- TAB 4: Politikalar -->
            <div id="policies" class="tab-content">
                <h3 class="text-xl font-bold mb-6">İptal Politikası ve Kurallar</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block font-semibold mb-2">İptal Politikası</label>
                        <select name="cancellation_policy_id" class="w-full border rounded-lg px-4 py-3">
                            <option value="">Seçiniz</option>
                            <?php foreach ($cancellation_policies as $policy): ?>
                            <option value="<?php echo $policy['id']; ?>" 
                                    <?php echo ($room['cancellation_policy_id'] ?? '') == $policy['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($policy['name']); ?> - 
                                <?php echo $policy['hours_before_checkin']; ?> saat öncesine kadar
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block font-semibold mb-2">Min. Konaklama (gece)</label>
                        <input type="number" name="min_stay" value="<?php echo $room['min_stay'] ?? 1; ?>" 
                               class="w-full border rounded-lg px-4 py-3" min="1">
                    </div>
                    
                    <div>
                        <label class="block font-semibold mb-2">Maks. Konaklama (gece)</label>
                        <input type="number" name="max_stay" value="<?php echo $room['max_stay'] ?? ''; ?>" 
                               class="w-full border rounded-lg px-4 py-3" placeholder="Sınırsız">
                    </div>
                    
                    <div>
                        <label class="block font-semibold mb-2">Check-in Saati</label>
                        <input type="time" name="checkin_time" value="<?php echo $room['checkin_time'] ?? '14:00'; ?>" 
                               class="w-full border rounded-lg px-4 py-3">
                    </div>
                    
                    <div>
                        <label class="block font-semibold mb-2">Check-out Saati</label>
                        <input type="time" name="checkout_time" value="<?php echo $room['checkout_time'] ?? '12:00'; ?>" 
                               class="w-full border rounded-lg px-4 py-3">
                    </div>
                    
                    <div class="md:col-span-2">
                        <div class="flex flex-wrap gap-4">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="smoking_allowed" <?php echo ($room['smoking_allowed'] ?? 0) ? 'checked' : ''; ?> class="w-5 h-5">
                                <span>Sigara İçilebilir</span>
                            </label>
                            
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="pets_allowed" <?php echo ($room['pets_allowed'] ?? 0) ? 'checked' : ''; ?> class="w-5 h-5">
                                <span>Evcil Hayvan Kabul Edilir</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- TAB 5: Ekstralar -->
            <div id="extras" class="tab-content">
                <h3 class="text-xl font-bold mb-6">Ekstra Hizmetler</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="border rounded-lg p-4 bg-gray-50">
                        <label class="flex items-center gap-2 cursor-pointer mb-3">
                            <input type="checkbox" name="breakfast_included" <?php echo ($room['breakfast_included'] ?? 0) ? 'checked' : ''; ?> 
                                   class="w-5 h-5" id="breakfast_check">
                            <span class="font-semibold">Kahvaltı Dahil</span>
                        </label>
                        <div id="breakfast_price_div" style="display: <?php echo ($room['breakfast_included'] ?? 0) ? 'none' : 'block'; ?>">
                            <label class="block text-sm mb-1">Kahvaltı Fiyatı (opsiyonel)</label>
                            <input type="number" step="0.01" name="breakfast_price" value="<?php echo $room['breakfast_price'] ?? ''; ?>" 
                                   class="w-full border rounded px-3 py-2" placeholder="Gecelik">
                        </div>
                    </div>
                    
                    <div class="border rounded-lg p-4 bg-gray-50">
                        <label class="flex items-center gap-2 cursor-pointer mb-3">
                            <input type="checkbox" name="extra_bed_available" <?php echo ($room['extra_bed_available'] ?? 0) ? 'checked' : ''; ?> 
                                   class="w-5 h-5" id="extra_bed_check">
                            <span class="font-semibold">Ekstra Yatak Mevcut</span>
                        </label>
                        <div id="extra_bed_price_div" style="display: <?php echo ($room['extra_bed_available'] ?? 0) ? 'block' : 'none'; ?>">
                            <label class="block text-sm mb-1">Ekstra Yatak Fiyatı</label>
                            <input type="number" step="0.01" name="extra_bed_price" value="<?php echo $room['extra_bed_price'] ?? ''; ?>" 
                                   class="w-full border rounded px-3 py-2" placeholder="Gecelik">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Submit Buttons -->
            <div class="flex justify-end gap-4 mt-8 pt-6 border-t">
                <a href="room_types.php" class="px-6 py-3 border rounded-lg hover:bg-gray-50 transition">
                    İptal
                </a>
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                    <i class="fas fa-save mr-2"></i><?php echo $is_new ? 'Oda Ekle' : 'Değişiklikleri Kaydet'; ?>
                </button>
            </div>
            
        </form>
    </div>
</div>

<script>
function showTab(tabName) {
    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
    document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
    
    // Show selected tab
    document.getElementById(tabName).classList.add('active');
    event.target.classList.add('active');
}

// Kahvaltı checkbox
document.getElementById('breakfast_check')?.addEventListener('change', function() {
    document.getElementById('breakfast_price_div').style.display = this.checked ? 'none' : 'block';
});

// Ekstra yatak checkbox
document.getElementById('extra_bed_check')?.addEventListener('change', function() {
    document.getElementById('extra_bed_price_div').style.display = this.checked ? 'block' : 'none';
});
</script>

</body>
</html>
