<?php
/**
 * Ana Rezervasyon Arama Sayfası - Booking.com Stili
 */
require_once __DIR__ . '/config.php';

// Bugünün tarihi
$today = date('Y-m-d');
$tomorrow = date('Y-m-d', strtotime('+1 day'));

// Varsayılan değerler
$checkin = $_GET['checkin'] ?? $today;
$checkout = $_GET['checkout'] ?? $tomorrow;
$adults = $_GET['adults'] ?? 2;
$children = $_GET['children'] ?? 0;

$page_title = 'Rezervasyon';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Hotel Öncü</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #003580 0%, #0071c2 100%);
            min-height: 400px;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120"><path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" fill="%23ffffff"/><path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" opacity=".5" fill="%23ffffff"/><path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" fill="%23ffffff"/></svg>') repeat-x bottom;
            background-size: 100% 120px;
            opacity: 0.1;
        }
        .search-box {
            background: white;
            border-radius: 8px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            padding: 24px;
            margin-top: -80px;
            position: relative;
            z-index: 10;
        }
        .date-input, .guest-input, .search-btn {
            height: 56px;
            border-radius: 4px;
            border: 1px solid #bfc0c3;
            padding: 0 16px;
            font-size: 14px;
            transition: all 0.2s;
        }
        .date-input:focus, .guest-input:focus {
            outline: none;
            border-color: #0071c2;
            box-shadow: 0 0 0 2px rgba(0,113,194,0.1);
        }
        .search-btn {
            background: linear-gradient(135deg, #0071c2 0%, #003580 100%);
            color: white;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
        }
        .search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,113,194,0.3);
        }
        .input-label {
            font-size: 12px;
            font-weight: 600;
            color: #333;
            margin-bottom: 4px;
            display: block;
        }
        .feature-card {
            background: white;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: all 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }
        .icon-circle {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: linear-gradient(135deg, #0071c2 0%, #003580 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }
    </style>
</head>
<body class="bg-gray-50">

<!-- Hero Section -->
<div class="hero-section">
    <div class="container mx-auto px-4 py-16 relative z-10">
        <div class="text-center text-white">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                Hotel Öncü'de Odanızı Bulun
            </h1>
            <p class="text-xl mb-8 opacity-90">
                Konforlu odalar, uygun fiyatlar, unutulmaz deneyimler
            </p>
        </div>
    </div>
</div>

<!-- Search Box -->
<div class="container mx-auto px-4">
    <div class="search-box max-w-6xl mx-auto">
        <form action="pages/rezervasyon_list.php" method="GET" class="space-y-4">
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                
                <!-- Check-in -->
                <div>
                    <label class="input-label">
                        <i class="fas fa-calendar-check mr-1 text-blue-600"></i>
                        Giriş Tarihi
                    </label>
                    <input type="date" 
                           name="checkin" 
                           value="<?php echo $checkin; ?>"
                           min="<?php echo $today; ?>"
                           class="date-input w-full"
                           required>
                </div>
                
                <!-- Check-out -->
                <div>
                    <label class="input-label">
                        <i class="fas fa-calendar-times mr-1 text-red-600"></i>
                        Çıkış Tarihi
                    </label>
                    <input type="date" 
                           name="checkout" 
                           value="<?php echo $checkout; ?>"
                           min="<?php echo date('Y-m-d', strtotime($today . ' +1 day')); ?>"
                           class="date-input w-full"
                           required>
                </div>
                
                <!-- Misafirler -->
                <div>
                    <label class="input-label">
                        <i class="fas fa-user-friends mr-1 text-purple-600"></i>
                        Yetişkin
                    </label>
                    <select name="adults" class="guest-input w-full">
                        <?php for($i=1; $i<=6; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo $adults == $i ? 'selected' : ''; ?>>
                            <?php echo $i; ?> Yetişkin
                        </option>
                        <?php endfor; ?>
                    </select>
                </div>
                
                <!-- Çocuk -->
                <div>
                    <label class="input-label">
                        <i class="fas fa-child mr-1 text-orange-600"></i>
                        Çocuk (0-12 yaş)
                    </label>
                    <select name="children" class="guest-input w-full">
                        <?php for($i=0; $i<=4; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo $children == $i ? 'selected' : ''; ?>>
                            <?php echo $i; ?> Çocuk
                        </option>
                        <?php endfor; ?>
                    </select>
                </div>
                
            </div>
            
            <!-- Search Button -->
            <button type="submit" class="search-btn w-full">
                <i class="fas fa-search mr-2"></i>
                Müsait Odaları Ara
            </button>
            
        </form>
    </div>
</div>

<!-- Features Section -->
<div class="container mx-auto px-4 py-16">
    <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">
        Neden Hotel Öncü?
    </h2>
    
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 max-w-6xl mx-auto">
        
        <div class="feature-card text-center">
            <div class="icon-circle mx-auto">
                <i class="fas fa-tag text-white text-2xl"></i>
            </div>
            <h3 class="text-lg font-bold mb-2">En İyi Fiyat Garantisi</h3>
            <p class="text-gray-600 text-sm">
                Doğrudan rezervasyon yaparak en uygun fiyatlardan yararlanın
            </p>
        </div>
        
        <div class="feature-card text-center">
            <div class="icon-circle mx-auto">
                <i class="fas fa-clock text-white text-2xl"></i>
            </div>
            <h3 class="text-lg font-bold mb-2">7/24 Destek</h3>
            <p class="text-gray-600 text-sm">
                Her zaman yanınızdayız, istediğiniz zaman bize ulaşın
            </p>
        </div>
        
        <div class="feature-card text-center">
            <div class="icon-circle mx-auto">
                <i class="fas fa-undo text-white text-2xl"></i>
            </div>
            <h3 class="text-lg font-bold mb-2">Ücretsiz İptal</h3>
            <p class="text-gray-600 text-sm">
                Planlarınız değişirse 48 saat öncesine kadar ücretsiz iptal
            </p>
        </div>
        
        <div class="feature-card text-center">
            <div class="icon-circle mx-auto">
                <i class="fas fa-wifi text-white text-2xl"></i>
            </div>
            <h3 class="text-lg font-bold mb-2">Ücretsiz WiFi</h3>
            <p class="text-gray-600 text-sm">
                Tüm odalarda hızlı ve ücretsiz internet erişimi
            </p>
        </div>
        
    </div>
</div>

<!-- Info Section -->
<div class="bg-blue-50 py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-2xl font-bold mb-4 text-gray-800">
                Hızlı ve Kolay Rezervasyon
            </h2>
            <p class="text-gray-600 leading-relaxed">
                Hotel Öncü'de rezervasyon yapmak çok kolay! Tarihlerinizi seçin, 
                müsait odaları görüntüleyin ve birkaç tıklama ile rezervasyonunuzu tamamlayın. 
                Güvenli ödeme sistemi ile bilgileriniz her zaman korunur.
            </p>
        </div>
    </div>
</div>

<script>
// Tarih validasyonu
document.querySelector('input[name="checkin"]').addEventListener('change', function() {
    const checkin = new Date(this.value);
    const checkoutInput = document.querySelector('input[name="checkout"]');
    const checkout = new Date(checkoutInput.value);
    
    if (checkout <= checkin) {
        const nextDay = new Date(checkin);
        nextDay.setDate(nextDay.getDate() + 1);
        checkoutInput.value = nextDay.toISOString().split('T')[0];
    }
    
    checkoutInput.min = new Date(checkin.getTime() + 86400000).toISOString().split('T')[0];
});
</script>

</body>
</html>