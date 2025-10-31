<?php
// admin/reservations.php - Para birimi destekli versiyon
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    require_once __DIR__ . '/../config.php';
    require_once __DIR__ . '/auth_check.php';
    require_once __DIR__ . '/../lib/BookingRepository.php';

    $bookingRepo = new App\Lib\BookingRepository($pdo);
    $currencyConverter = $bookingRepo->getCurrencyConverter();

    // Seçili para birimi (session'dan veya GET'ten)
    $display_currency = $_GET['currency'] ?? $_SESSION['admin_currency'] ?? $currencyConverter->getBaseCurrency();
    $_SESSION['admin_currency'] = $display_currency;

    // Pagination
    $page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
    if ($page < 1) $page = 1;
    $limit = 15;
    $offset = ($page - 1) * $limit;

    // Filters
    $filters = [
        'start_date' => $_GET['start_date'] ?? '',
        'end_date' => $_GET['end_date'] ?? '',
        'guest_name' => $_GET['guest_name'] ?? ''
    ];

    // Verileri çek
    $reservations = $bookingRepo->getFilteredBookings($filters, $limit, $offset);
    $total_reservations = $bookingRepo->getFilteredBookingsCount($filters);
    $total_pages = ceil($total_reservations / $limit);

    // Dashboard stats (para birimi destekli)
    $stats = $bookingRepo->getDashboardStats($display_currency);
    
    // Para birimi bazında gelir raporu
    $income_by_currency = $bookingRepo->getIncomeByCurrency();

    // Desteklenen para birimleri
    $supported_currencies = [
    'TL' => 'Türk Lirası',
    'USD' => 'Amerikan Doları', 
    'EUR' => 'Euro',
    'GBP' => 'İngiliz Sterlini',
    'CHF' => 'İsviçre Frangı'
];

    $status_map = [
        'confirmed' => ['text' => 'Onaylandı', 'color' => 'bg-green-100 text-green-800', 'icon' => '✅'],
        'pending' => ['text' => 'Beklemede', 'color' => 'bg-yellow-100 text-yellow-800', 'icon' => '⏳'],
        'rejected' => ['text' => 'Reddedildi', 'color' => 'bg-red-100 text-red-800', 'icon' => '❌'],
        'cancelled' => ['text' => 'İptal Edildi', 'color' => 'bg-gray-100 text-gray-800', 'icon' => '🚫'],
        'completed' => ['text' => 'Tamamlandı', 'color' => 'bg-blue-100 text-blue-800', 'icon' => '🏆'],
    ];

} catch (Exception $e) {
    $error_message = "Sistem hatası: " . $e->getMessage();
    $reservations = [];
    $stats = [];
    $total_reservations = 0;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <title>Rezervasyon Yönetimi - Hotel Marina City</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .sidebar-link.active { background-color: #1D4ED8; }
        
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        
        .stats-card:hover { transform: translateY(-5px); }
        .stats-card.green { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
        .stats-card.yellow { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .stats-card.blue { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        
        .currency-selector {
            background: white;
            border-radius: 10px;
            padding: 1rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .currency-breakdown {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <?php if (file_exists(__DIR__ . '/../includes/admin_sidebar.php')): ?>
            <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
        <?php else: ?>
            <!-- Basit Sidebar -->
            <div class="w-64 bg-gray-800 text-white">
                <div class="p-6">
                    <h2 class="text-2xl font-bold">🏨 Admin Panel</h2>
                    <p class="text-gray-400 text-sm">Hotel Marina City</p>
                </div>
                <nav class="mt-8">
                    <a href="dashboard.php" class="block px-6 py-3 hover:bg-gray-700 text-white">
                        <i class="fas fa-tachometer-alt mr-3"></i>Dashboard
                    </a>
                    <a href="reservations.php" class="block px-6 py-3 bg-blue-600 text-white">
                        <i class="fas fa-calendar-check mr-3"></i>Rezervasyonlar
                    </a>
                    <a href="currency_settings.php" class="block px-6 py-3 hover:bg-gray-700 text-white">
                        <i class="fas fa-coins mr-3"></i>Döviz Kurları
                    </a>
                </nav>
            </div>
        <?php endif; ?>
        
        <!-- Ana İçerik -->
        <div class="flex-1 p-6">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-gray-800 mb-2">💰 Rezervasyon Yönetimi</h1>
                <p class="text-gray-600">Hotel rezervasyonlarınızı yönetin ve gelir takibini yapın</p>
            </div>
            
            <?php if (isset($error_message)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <strong>⚠️ Hata:</strong> <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>
            
            <!-- Para Birimi Seçici -->
            <div class="currency-selector">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">💱 Gösterim Para Birimi</h3>
                        <p class="text-sm text-gray-600">Tüm tutarlar seçtiğiniz para birimine dönüştürülür</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <select id="currencySelector" class="p-2 border rounded-lg focus:ring-2 focus:ring-blue-500" onchange="changeCurrency()">
                            <?php foreach ($supported_currencies as $code => $name): ?>
                                <option value="<?php echo $code; ?>" <?php echo ($code === $display_currency) ? 'selected' : ''; ?>>
                                    <?php echo $code; ?> - <?php echo $name; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="text-sm text-gray-500">
                            Son güncelleme: <?php echo date('d.m.Y H:i'); ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Para Birimi Bazında Gelir Dağılımı -->
            <?php if (!empty($income_by_currency)): ?>
            <div class="currency-breakdown">
                <h3 class="text-xl font-semibold mb-4 text-gray-800">💵 Gelir Dağılımı (Para Birimi Bazında)</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <?php foreach ($income_by_currency as $income_data): ?>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="flex justify-between items-center">
                            <div>
                                <h4 class="font-semibold text-gray-800"><?php echo $income_data['currency']; ?></h4>
                                <p class="text-2xl font-bold text-green-600"><?php echo $income_data['formatted_amount']; ?></p>
                                <p class="text-sm text-gray-500"><?php echo $income_data['booking_count']; ?> rezervasyon</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-600"><?php echo $display_currency; ?> karşılığı:</p>
                                <p class="font-semibold text-blue-600"><?php echo $income_data['formatted_amount_base']; ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- İstatistik Kartları -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="stats-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold opacity-90">Aktif Rezervasyon</h3>
                            <p class="text-3xl font-bold"><?php echo $stats['total_bookings'] ?? 0; ?></p>
                        </div>
                        <div class="text-4xl opacity-80">🏨</div>
                    </div>
                </div>
                
                <div class="stats-card green">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold opacity-90">Bugünkü Girişler</h3>
                            <p class="text-3xl font-bold"><?php echo $stats['today_checkins'] ?? 0; ?></p>
                        </div>
                        <div class="text-4xl opacity-80">✅</div>
                    </div>
                </div>
                
                <div class="stats-card yellow">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold opacity-90">Onay Bekleyen</h3>
                            <p class="text-3xl font-bold"><?php echo $stats['pending_bookings'] ?? 0; ?></p>
                        </div>
                        <div class="text-4xl opacity-80">⏳</div>
                    </div>
                </div>
                
                <div class="stats-card blue">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold opacity-90">Günlük Gelir</h3>
                            <p class="text-2xl font-bold"><?php echo $stats['today_income_formatted'] ?? '0 ' . $display_currency; ?></p>
                            <p class="text-sm opacity-75"><?php echo $display_currency; ?> bazında</p>
                        </div>
                        <div class="text-4xl opacity-80">💰</div>
                    </div>
                </div>
            </div>
            
            <!-- Filtreleme -->
            <div class="bg-white p-6 rounded-xl shadow-lg mb-8">
                <h2 class="text-xl font-semibold mb-4 flex items-center">
                    <i class="fas fa-filter mr-2 text-blue-600"></i>
                    Filtreleme ve Arama
                </h2>
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <input type="hidden" name="currency" value="<?php echo $display_currency; ?>">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Başlangıç Tarihi</label>
                        <input type="date" name="start_date" value="<?php echo htmlspecialchars($filters['start_date']); ?>" 
                               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Bitiş Tarihi</label>
                        <input type="date" name="end_date" value="<?php echo htmlspecialchars($filters['end_date']); ?>" 
                               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Misafir Adı</label>
                        <input type="text" name="guest_name" value="<?php echo htmlspecialchars($filters['guest_name']); ?>" 
                               placeholder="Ad veya soyad..." 
                               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="flex-1 bg-blue-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-search mr-2"></i>Filtrele
                        </button>
                        <a href="reservations.php?currency=<?php echo $display_currency; ?>" class="bg-gray-500 text-white font-bold py-3 px-4 rounded-lg hover:bg-gray-600 transition-colors">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>
                </form>
            </div>

            <!-- Rezervasyon Listesi -->
            <div class="bg-white rounded-xl shadow-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-semibold flex items-center justify-between">
                        <span><i class="fas fa-list mr-2 text-blue-600"></i>Rezervasyon Listesi</span>
                        <span class="text-sm text-gray-600">Toplam: <?php echo $total_reservations; ?> kayıt | Para Birimi: <?php echo $display_currency; ?></span>
                    </h2>
                </div>

                <?php if (empty($reservations)): ?>
                    <div class="p-12 text-center">
                        <div class="text-6xl text-gray-300 mb-4">📋</div>
                        <h3 class="text-xl font-semibold text-gray-600 mb-2">Rezervasyon Bulunamadı</h3>
                        <p class="text-gray-500">Filtrelere uygun rezervasyon bulunamadı.</p>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rezervasyon</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Misafir</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tarihler</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tutar</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Durum</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">İşlemler</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php foreach ($reservations as $res): ?>
                                <tr class="reservation-row hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-bold text-gray-900">#<?php echo $res['id']; ?></div>
                                        <div class="text-xs text-gray-500"><?php echo date('d.m.Y H:i', strtotime($res['created_at'])); ?></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                                <span class="text-blue-600 font-bold text-sm">
                                                    <?php echo strtoupper(substr($res['guest_name'], 0, 1)); ?>
                                                </span>
                                            </div>
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">
                                                    <?php echo htmlspecialchars($res['guest_name']); ?>
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    <?php echo htmlspecialchars($res['guest_email']); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        <div><i class="fas fa-sign-in-alt mr-1 text-green-600"></i><?php echo date('d/m/Y', strtotime($res['check_in_date'])); ?></div>
                                        <div><i class="fas fa-sign-out-alt mr-1 text-red-600"></i><?php echo date('d/m/Y', strtotime($res['check_out_date'])); ?></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-lg font-bold text-green-600">
                                            <?php echo $currencyConverter->format($res['total_price'], $res['currency']); ?>
                                        </div>
                                        <?php if ($res['currency'] !== $display_currency): ?>
                                        <div class="text-sm text-gray-500">
                                            ≈ <?php echo $currencyConverter->format(
                                                $currencyConverter->convert($res['total_price'], $res['currency'], $display_currency), 
                                                $display_currency
                                            ); ?>
                                        </div>
                                        <?php endif; ?>
                                        <div class="text-xs text-gray-500">
                                            <?php echo $res['num_adults']; ?> yetişkin
                                            <?php if ($res['num_children'] > 0): ?>
                                                + <?php echo $res['num_children']; ?> çocuk
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?php echo $status_map[$res['status']]['color'] ?? 'bg-gray-100 text-gray-800'; ?>">
                                            <?php echo $status_map[$res['status']]['icon'] ?? '❓'; ?>
                                            <span class="ml-1"><?php echo $status_map[$res['status']]['text'] ?? 'Bilinmiyor'; ?></span>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center space-x-2">
                                            <?php if ($res['status'] == 'pending'): ?>
                                                <a href="reservation_actions.php?action=confirm&id=<?php echo $res['id']; ?>" 
                                                   class="bg-green-500 text-white px-3 py-1 rounded-full text-sm hover:bg-green-600" title="Onayla">
                                                    ✅
                                                </a>
                                                <a href="reservation_reject_form.php?id=<?php echo $res['id']; ?>" 
                                                   class="bg-red-500 text-white px-3 py-1 rounded-full text-sm hover:bg-red-600" title="Reddet">
                                                    ❌
                                                </a>
                                            <?php endif; ?>
                                            <a href="reservation_detail.php?id=<?php echo $res['id']; ?>" 
                                               class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm hover:bg-blue-600" title="Detay">
                                                👁️
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                    <div class="px-6 py-4 border-t border-gray-200">
                        <div class="flex justify-center">
                            <nav class="flex space-x-2">
                                <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                                    <a href="?<?php echo http_build_query(array_merge($_GET, ['p' => $i])); ?>" 
                                       class="px-4 py-2 rounded-lg transition-colors <?php echo ($i === $page) ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                <?php endfor; ?>
                            </nav>
                        </div>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
        function changeCurrency() {
            const currency = document.getElementById('currencySelector').value;
            const currentUrl = new URL(window.location.href);
            currentUrl.searchParams.set('currency', currency);
            currentUrl.searchParams.delete('p'); // Sayfa numarasını sıfırla
            window.location.href = currentUrl.toString();
        }

        // Otomatik yenileme - bekleyen rezervasyonlar varsa
        <?php if (($stats['pending_bookings'] ?? 0) > 0): ?>
        setTimeout(() => {
            if (confirm('Yeni rezervasyonlar olabilir. Sayfayı yenileyelim mi?')) {
                location.reload();
            }
        }, 60000);
        <?php endif; ?>
    </script>
</body>
</html>