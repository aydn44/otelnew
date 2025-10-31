<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../lib/BookingRepository.php';
require_once __DIR__ . '/../lib/RoomRepository.php';

$pdo = $GLOBALS['pdo'];
$bookingRepo = new App\Lib\BookingRepository($pdo);
$roomRepo = new App\Lib\RoomRepository($pdo);

// Rapor parametreleri
$start_date = $_GET['start_date'] ?? date('Y-m-01'); // Bu ayın başı
$end_date = $_GET['end_date'] ?? date('Y-m-d'); // Bugün
$report_type = $_GET['report_type'] ?? 'revenue';

// Rapor verilerini çek
$revenue_data = $bookingRepo->getRevenueReport($start_date, $end_date);
$occupancy_data = $roomRepo->getOccupancyReport($start_date, $end_date);
$guest_analytics = $bookingRepo->getGuestAnalytics($start_date, $end_date);
$room_type_performance = $roomRepo->getRoomTypePerformance($start_date, $end_date);

$userName = $_SESSION['user_name'] ?? 'Yönetici';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <title>Gelir Raporları - Hotel PMS</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .sidebar-link.active { background-color: #1D4ED8; }
        
        .report-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .metric-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        
        .metric-card:hover { transform: translateY(-5px); }
        .metric-card.green { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
        .metric-card.yellow { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .metric-card.blue { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .metric-card.purple { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); color: #333; }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
        
        <div class="flex-1 p-6">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-gray-800 mb-2">📊 Gelir Raporları</h1>
                <p class="text-gray-600">Detaylı finansal analiz ve performans raporları</p>
            </div>
            
            <!-- Filtreleme -->
            <div class="report-card mb-8">
                <h2 class="text-xl font-semibold mb-4 flex items-center">
                    <i class="fas fa-filter mr-2 text-blue-600"></i>
                    Rapor Filtreleri
                </h2>
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Başlangıç Tarihi</label>
                        <input type="date" name="start_date" value="<?php echo $start_date; ?>" 
                               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Bitiş Tarihi</label>
                        <input type="date" name="end_date" value="<?php echo $end_date; ?>" 
                               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Rapor Türü</label>
                        <select name="report_type" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="revenue" <?php echo $report_type === 'revenue' ? 'selected' : ''; ?>>Gelir Raporu</option>
                            <option value="occupancy" <?php echo $report_type === 'occupancy' ? 'selected' : ''; ?>>Doluluk Raporu</option>
                            <option value="guests" <?php echo $report_type === 'guests' ? 'selected' : ''; ?>>Misafir Analizi</option>
                        </select>
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="flex-1 bg-blue-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-search mr-2"></i>Rapor Oluştur
                        </button>
                        <button type="button" onclick="exportReport()" class="bg-green-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-green-700 transition-colors">
                            <i class="fas fa-download mr-2"></i>Excel
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Ana Metrikler -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="metric-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold opacity-90">Toplam Gelir</h3>
                            <p class="text-3xl font-bold">₺<?php echo number_format($revenue_data['total_revenue'], 0, ',', '.'); ?></p>
                            <p class="text-sm opacity-75">Seçilen dönem</p>
                        </div>
                        <div class="text-4xl opacity-80">💰</div>
                    </div>
                </div>
                
                <div class="metric-card green">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold opacity-90">Ortalama Günlük</h3>
                            <p class="text-3xl font-bold">₺<?php echo number_format($revenue_data['daily_average'], 0, ',', '.'); ?></p>
                            <p class="text-sm opacity-75">Günlük ortalama</p>
                        </div>
                        <div class="text-4xl opacity-80">📈</div>
                    </div>
                </div>
                
                <div class="metric-card yellow">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold opacity-90">Doluluk Oranı</h3>
                            <p class="text-3xl font-bold"><?php echo $occupancy_data['occupancy_rate']; ?>%</p>
                            <p class="text-sm opacity-75">Ortalama doluluk</p>
                        </div>
                        <div class="text-4xl opacity-80">🏨</div>
                    </div>
                </div>
                
                <div class="metric-card blue">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold opacity-90">Toplam Rezervasyon</h3>
                            <p class="text-3xl font-bold"><?php echo $revenue_data['total_bookings']; ?></p>
                            <p class="text-sm opacity-75">Rezervasyon sayısı</p>
                        </div>
                        <div class="text-4xl opacity-80">📋</div>
                    </div>
                </div>
            </div>
            
            <!-- Grafikler -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Gelir Trendi -->
                <div class="report-card">
                    <h3 class="text-xl font-semibold mb-4 text-gray-800">📈 Gelir Trendi</h3>
                    <canvas id="revenueChart" width="400" height="300"></canvas>
                </div>
                
                <!-- Oda Tipi Performansı -->
                <div class="report-card">
                    <h3 class="text-xl font-semibold mb-4 text-gray-800">🏠 Oda Tipi Performansı</h3>
                    <canvas id="roomTypeChart" width="400" height="300"></canvas>
                </div>
            </div>
            
            <!-- Detaylı Tablolar -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Günlük Gelir Tablosu -->
                <div class="report-card">
                    <h3 class="text-xl font-semibold mb-4 text-gray-800">📅 Günlük Gelir Detayı</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left">Tarih</th>
                                    <th class="px-4 py-2 text-right">Gelir</th>
                                    <th class="px-4 py-2 text-right">Rezervasyon</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php foreach ($revenue_data['daily_breakdown'] as $day): ?>
                                <tr>
                                    <td class="px-4 py-2"><?php echo date('d.m.Y', strtotime($day['date'])); ?></td>
                                    <td class="px-4 py-2 text-right font-semibold">₺<?php echo number_format($day['revenue'], 0, ',', '.'); ?></td>
                                    <td class="px-4 py-2 text-right"><?php echo $day['bookings']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Misafir Analizi -->
                <div class="report-card">
                    <h3 class="text-xl font-semibold mb-4 text-gray-800">👥 Misafir Analizi</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                            <span class="font-medium">Toplam Misafir</span>
                            <span class="text-xl font-bold text-blue-600"><?php echo $guest_analytics['total_guests']; ?></span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                            <span class="font-medium">Ortalama Kalış Süresi</span>
                            <span class="text-xl font-bold text-green-600"><?php echo $guest_analytics['avg_stay_duration']; ?> gün</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                            <span class="font-medium">Tekrar Eden Misafir</span>
                            <span class="text-xl font-bold text-purple-600"><?php echo $guest_analytics['returning_guests']; ?></span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                            <span class="font-medium">Yeni Misafir</span>
                            <span class="text-xl font-bold text-orange-600"><?php echo $guest_analytics['new_guests']; ?></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Oda Tipi Detay Tablosu -->
            <div class="report-card">
                <h3 class="text-xl font-semibold mb-4 text-gray-800">🏨 Oda Tipi Detay Analizi</h3>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Oda Tipi</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Rezervasyon</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Gelir</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Doluluk %</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Ort. Fiyat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($room_type_performance as $room_type): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium text-gray-900"><?php echo htmlspecialchars($room_type['name']); ?></td>
                                <td class="px-6 py-4 text-right"><?php echo $room_type['booking_count']; ?></td>
                                <td class="px-6 py-4 text-right font-semibold text-green-600">₺<?php echo number_format($room_type['revenue'], 0, ',', '.'); ?></td>
                                <td class="px-6 py-4 text-right">
                                    <span class="px-2 py-1 rounded-full text-sm <?php echo $room_type['occupancy_rate'] > 70 ? 'bg-green-100 text-green-800' : ($room_type['occupancy_rate'] > 50 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); ?>">
                                        <?php echo $room_type['occupancy_rate']; ?>%
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">₺<?php echo number_format($room_type['avg_price'], 0, ',', '.'); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Gelir trendi grafiği
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueData = <?php echo json_encode($revenue_data['daily_breakdown']); ?>;
        
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: revenueData.map(item => item.date),
                datasets: [{
                    label: 'Günlük Gelir (₺)',
                    data: revenueData.map(item => item.revenue),
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₺' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
        
        // Oda tipi performans grafiği
        const roomTypeCtx = document.getElementById('roomTypeChart').getContext('2d');
        const roomTypeData = <?php echo json_encode($room_type_performance); ?>;
        
        new Chart(roomTypeCtx, {
            type: 'doughnut',
            data: {
                labels: roomTypeData.map(item => item.name),
                datasets: [{
                    data: roomTypeData.map(item => item.revenue),
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(239, 68, 68, 0.8)',
                        'rgba(139, 92, 246, 0.8)'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
        
        function exportReport() {
            // Excel export fonksiyonu
            alert('Excel export özelliği yakında eklenecek!');
        }
    </script>
</body>
</html>
