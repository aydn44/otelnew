<?php
// admin/currency_settings.php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../lib/BookingRepository.php';

$bookingRepo = new App\Lib\BookingRepository($pdo);
$currencyConverter = $bookingRepo->getCurrencyConverter();

$success_message = '';
$error_message = '';

// Kur güncelleme işlemi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_rates'])) {
        foreach ($_POST['rates'] as $currency => $rate) {
            if (is_numeric($rate) && $rate > 0) {
                $currencyConverter->updateRate($currency, floatval($rate));
            }
        }
        $success_message = "Döviz kurları başarıyla güncellendi!";
    }
    
    // Otomatik güncelleme
    if (isset($_POST['auto_update'])) {
        if ($currencyConverter->updateRatesFromAPI()) {
            $success_message = "Döviz kurları API'den başarıyla güncellendi!";
        } else {
            $error_message = "API'den kur güncellemesi yapılamadı!";
        }
    }
}

$rates = $currencyConverter->getRates();
$supported_currencies = $currencyConverter->getSupportedCurrencies();
$base_currency = $currencyConverter->getBaseCurrency();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <title>Döviz Kuru Ayarları - Hotel Marina City</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .currency-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }
        
        .currency-card:hover {
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            transform: translateY(-2px);
        }
        
        .base-currency {
            border: 2px solid #10b981;
            background: linear-gradient(135deg, #ecfdf5, #f0fdf4);
        }
        
        .rate-input {
            background: #f9fafb;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 0.75rem;
            font-size: 1.1rem;
            font-weight: 600;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .rate-input:focus {
            outline: none;
            border-color: #3b82f6;
            background: white;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-gray-800 text-white">
            <div class="p-6">
                <h2 class="text-2xl font-bold">🏨 Admin Panel</h2>
                <p class="text-gray-400 text-sm">Hotel Marina City</p>
            </div>
            <nav class="mt-8">
                <a href="dashboard.php" class="block px-6 py-3 hover:bg-gray-700 text-white">
                    <i class="fas fa-tachometer-alt mr-3"></i>Dashboard
                </a>
                <a href="reservations.php" class="block px-6 py-3 hover:bg-gray-700 text-white">
                    <i class="fas fa-calendar-check mr-3"></i>Rezervasyonlar
                </a>
                <a href="currency_settings.php" class="block px-6 py-3 bg-blue-600 text-white">
                    <i class="fas fa-coins mr-3"></i>Döviz Kurları
                </a>
            </nav>
        </div>
        
        <!-- Ana İçerik -->
        <div class="flex-1 p-6">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-gray-800 mb-2">💱 Döviz Kuru Ayarları</h1>
                <p class="text-gray-600">Para birimi kurlarını yönetin ve güncelleyin</p>
            </div>
            
            <?php if ($success_message): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    <i class="fas fa-check-circle mr-2"></i><?php echo htmlspecialchars($success_message); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error_message): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <i class="fas fa-exclamation-triangle mr-2"></i><?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>
            
            <!-- Bilgi Paneli -->
            <div class="bg-blue-50 border-l-4 border-blue-400 p-6 mb-8 rounded-r-lg">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-info-circle text-blue-400 text-xl"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-lg font-medium text-blue-800">Döviz Kuru Bilgileri</h3>
                        <div class="mt-2 text-sm text-blue-700">
                            <ul class="list-disc pl-5 space-y-1">
                                <li>Ana para birimi: <strong><?php echo $base_currency; ?></strong> (1.0000 sabit kur)</li>
                                <li>Diğer para birimleri ana para birimine göre hesaplanır</li>
                                <li>Örnek: EUR = 35.50 ise, 1 EUR = 35.50 <?php echo $base_currency; ?> demektir</li>
                                <li>Kurlar değiştirildiğinde tüm raporlar otomatik güncellenir</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Otomatik Güncelleme -->
            <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800">🔄 Otomatik Kur Güncellemesi</h3>
                        <p class="text-gray-600 mt-1">Kurları güncel verilerle otomatik güncelle</p>
                    </div>
                    <form method="POST" class="inline">
                        <button type="submit" name="auto_update" 
                                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                            <i class="fas fa-sync-alt mr-2"></i>Kurları Güncelle
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Döviz Kurları -->
            <form method="POST" id="currencyForm">
                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-semibold text-gray-800">💰 Manuel Kur Ayarları</h3>
                        <button type="submit" name="update_rates" 
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                            <i class="fas fa-save mr-2"></i>Kurları Kaydet
                        </button>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <?php foreach ($rates as $currency => $data): ?>
                        <div class="currency-card <?php echo $data['is_base'] ? 'base-currency' : ''; ?>">
                            <div class="text-center">
                                <div class="text-3xl mb-3">
                                    <?php 
                                    $flags = ['TL' => '🇹🇷', 'EUR' => '🇪🇺', 'USD' => '🇺🇸', 'GBP' => '🇬🇧'];
                                    echo $flags[$currency] ?? '💱';
                                    ?>
                                </div>
                                
                                <h4 class="text-lg font-bold text-gray-800 mb-1"><?php echo $currency; ?></h4>
                                <p class="text-sm text-gray-600 mb-4"><?php echo $supported_currencies[$currency] ?? $currency; ?></p>
                                
                                <?php if ($data['is_base']): ?>
                                    <div class="rate-input bg-green-50 border-green-200 text-green-800">
                                        1.0000
                                        <div class="text-xs mt-1 text-green-600">Ana Para Birimi</div>
                                    </div>
                                <?php else: ?>
                                    <input type="number" 
                                           name="rates[<?php echo $currency; ?>]" 
                                           value="<?php echo number_format($data['rate'], 4); ?>"
                                           step="0.0001"
                                           min="0.0001"
                                           class="rate-input w-full"
                                           placeholder="0.0000">
                                    <div class="text-xs mt-2 text-gray-500">
                                        1 <?php echo $currency; ?> = ? <?php echo $base_currency; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Son güncelleme -->
                                <div class="mt-3 pt-3 border-t text-xs text-gray-500">
                                    <i class="fas fa-clock mr-1"></i>
                                    Son güncelleme: <br>
                                    <?php echo date('d.m.Y H:i'); ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </form>
            
            <!-- Örnek Hesaplamalar -->
            <div class="bg-white p-6 rounded-xl shadow-lg mt-8">
                <h3 class="text-xl font-semibold text-gray-800 mb-4">🧮 Örnek Dönüşümler</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <?php foreach ($rates as $currency => $data): ?>
                        <?php if (!$data['is_base']): ?>
                        <div class="bg-gray-50 p-4 rounded-lg text-center">
                            <h4 class="font-semibold text-gray-800">100 <?php echo $currency; ?></h4>
                            <div class="text-2xl font-bold text-blue-600 my-2">
                                <?php echo number_format(100 * $data['rate'], 2); ?> <?php echo $base_currency; ?>
                            </div>
                            <div class="text-sm text-gray-500">
                                Kur: <?php echo number_format($data['rate'], 4); ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Kurlar Geçmişi (Gelecek özellik) -->
            <div class="bg-white p-6 rounded-xl shadow-lg mt-8">
                <h3 class="text-xl font-semibold text-gray-800 mb-4">📈 Kur Geçmişi (Yakında)</h3>
                <div class="text-center py-12 text-gray-500">
                    <i class="fas fa-chart-line text-6xl mb-4"></i>
                    <p class="text-lg">Kur değişim grafiği ve geçmiş veriler yakında eklenecek.</p>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Form validation
        document.getElementById('currencyForm').addEventListener('submit', function(e) {
            const inputs = document.querySelectorAll('input[name^="rates"]');
            let isValid = true;
            
            inputs.forEach(input => {
                const value = parseFloat(input.value);
                if (isNaN(value) || value <= 0) {
                    input.style.borderColor = '#ef4444';
                    isValid = false;
                } else {
                    input.style.borderColor = '#10b981';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Lütfen tüm kurlar için geçerli pozitif sayılar giriniz!');
            }
        });
        
        // Real-time conversion preview
        document.querySelectorAll('input[name^="rates"]').forEach(input => {
            input.addEventListener('input', function() {
                // Bu kısımda real-time conversion preview eklenebilir
            });
        });
    </script>
</body>
</html>