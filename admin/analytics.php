<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../lib/BookingRepository.php';
require_once __DIR__ . '/../lib/RoomRepository.php';

$pdo = $GLOBALS['pdo'];
$bookingRepo = new App\Lib\BookingRepository($pdo);
$roomRepo = new App\Lib\RoomRepository($pdo);

// Analitik verilerini çek
$stats = $bookingRepo->getDashboardStats();
$total_rooms = $roomRepo->getTotalRoomsCount();
$occupied_rooms = $roomRepo->getOccupiedRoomsCount();
$occupancy_rate = $total_rooms > 0 ? round(($occupied_rooms / $total_rooms) * 100) : 0;

$userName = $_SESSION['user_name'] ?? 'Yönetici';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <title>Analitik - Hotel PMS</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .sidebar-link.active { background-color: #1D4ED8; }
        
        .analytics-card {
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
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
        
        <div class="flex-1 p-6">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-gray-800 mb-2">📊 Analitik Dashboard</h1>
                <p class="text-gray-600">Detaylı performans analizi ve istatistikler</p>
            </div>
            
            <!-- Ana Metrikler -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="metric-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold opacity-90">Toplam Rezervasyon</h3>
                            <p class="text-3xl font-bold"><?php echo $stats['total_bookings'] ?? 0; ?></p>
                        </div>
                        <div class="text-4xl opacity-80">📋</div>
                    </div>
                </div>
                
                <div class="metric-card green">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold opacity-90">Doluluk Oranı</h3>
                            <p class="text-3xl font-bold"><?php echo $occupancy_rate; ?>%</p>
                        </div>
                        <div class="text-4xl opacity-80">🏨</div>
                    </div>
                </div>
                
                <div class="metric-card yellow">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold opacity-90">Bugünkü Girişler</h3>
                            <p class="text-3xl font-bold"><?php echo $stats['today_checkins'] ?? 0; ?></p>
                        </div>
                        <div class="text-4xl opacity-80">✅</div>
                    </div>
                </div>
                
                <div class="metric-card blue">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold opacity-90">Onay Bekleyen</h3>
                            <p class="text-3xl font-bold"><?php echo $stats['pending_bookings'] ?? 0; ?></p>
                        </div>
                        <div class="text-4xl opacity-80">⏳</div>
                    </div>
                </div>
            </div>
            
            <!-- Grafikler -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Rezervasyon Trendi -->
                <div class="analytics-card">
                    <h3 class="text-xl font-semibold mb-4 text-gray-800">📈 Rezervasyon Trendi</h3>
                    <canvas id="bookingTrendChart" width="400" height="300"></canvas>
                </div>
                
                <!-- Doluluk Oranı -->
                <div class="analytics-card">
                    <h3 class="text-xl font-semibold mb-4 text-gray-800">🏠 Oda Doluluk Oranı</h3>
                    <canvas id="occupancyChart" width="400" height="300"></canvas>
                </div>
            </div>
            
            <!-- Detaylı Analiz -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Aylık Performans -->
                <div class="analytics-card">
                    <h3 class="text-xl font-semibold mb-4 text-gray-800">📅 Aylık Performans</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                            <span class="font-medium">Ocak 2024</span>
                            <span class="text-xl font-bold text-green-600">85%</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                            <span class="font-medium">Şubat 2024</span>
                            <span class="text-xl font-bold text-blue-600">72%</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                            <span class="font-medium">Mart 2024</span>
                            <span class="text-xl font-bold text-purple-600">91%</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                            <span class="font-medium">Nisan 2024</span>
                            <span class="text-xl font-bold text-orange-600">78%</span>
                        </div>
                    </div>
                </div>
                
                <!-- Müşteri Memnuniyeti -->
                <div class="analytics-card">
                    <h3 class="text-xl font-semibold mb-4 text-gray-800">⭐ Müşteri Memnuniyeti</h3>
                    <div class="text-center">
                        <div class="text-6xl font-bold text-yellow-500 mb-2">4.8</div>
                        <div class="text-gray-600 mb-4">Ortalama Puan</div>
                        <div class="flex justify-center mb-4">
                            <div class="flex text-yellow-400">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <div class="text-sm text-gray-500">127 değerlendirme</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Rezervasyon trendi grafiği
        const bookingCtx = document.getElementById('bookingTrendChart').getContext('2d');
        new Chart(bookingCtx, {
            type: 'line',
            data: {
                labels: ['Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi', 'Pazar'],
                datasets: [{
                    label: 'Rezervasyon Sayısı',
                    data: [12, 19, 15, 25, 22, 30, 28],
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
                }
            }
        });
        
        // Doluluk oranı grafiği
        const occupancyCtx = document.getElementById('occupancyChart').getContext('2d');
        new Chart(occupancyCtx, {
            type: 'doughnut',
            data: {
                labels: ['Dolu Odalar', 'Boş Odalar'],
                datasets: [{
                    data: [<?php echo $occupied_rooms; ?>, <?php echo $total_rooms - $occupied_rooms; ?>],
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(156, 163, 175, 0.8)'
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
    </script>
</body>
</html>
