<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../lib/BookingRepository.php';
require_once __DIR__ . '/../lib/RoomRepository.php';
require_once __DIR__ . '/../lib/PageRepository.php';
require_once __DIR__ . '/../lib/ServiceRepository.php';
require_once __DIR__ . '/../lib/EventRepository.php';

$pdo = $GLOBALS['pdo'];
$bookingRepo = new App\Lib\BookingRepository($pdo);
$roomRepo = new App\Lib\RoomRepository($pdo);
$pageRepo = new App\Lib\PageRepository($pdo);
$serviceRepo = new App\Lib\ServiceRepository($pdo);
$eventRepo = new App\Lib\EventRepository($pdo);

// Dashboard istatistiklerini çek
$stats = $bookingRepo->getDashboardStats();
$total_rooms = $roomRepo->getTotalRoomsCount();
$occupied_rooms = $roomRepo->getOccupiedRoomsCount();
$occupancy_rate = $total_rooms > 0 ? round(($occupied_rooms / $total_rooms) * 100) : 0;

// Günlük, haftalık, aylık gelir raporları
$daily_income = $bookingRepo->getIncomeByPeriod('daily');
$weekly_income = $bookingRepo->getIncomeByPeriod('weekly');
$monthly_income = $bookingRepo->getIncomeByPeriod('monthly');

// Rezervasyon trendleri (son 7 gün)
$booking_trends = $bookingRepo->getBookingTrends(7);

// Oda durumları
$room_statuses = $roomRepo->getRoomStatuses();

// Yaklaşan etkinlikler
$upcoming_events = $eventRepo->getUpcomingEvents(5);

// Son rezervasyonlar
$recent_bookings = $bookingRepo->getRecentBookings(10);

// Müşteri memnuniyeti (Google Reviews)
$google_reviews = $bookingRepo->getGoogleReviewsStats();

$userName = $_SESSION['user_name'] ?? 'Yönetici';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <title>Hotel PMS - Gelişmiş Dashboard</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        .stats-card.purple { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); color: #333; }
        .stats-card.orange { background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%); color: #333; }
        
        .chart-container {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .room-status {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        .room-status.available { background-color: #dcfce7; color: #166534; }
        .room-status.occupied { background-color: #fef2f2; color: #dc2626; }
        .room-status.maintenance { background-color: #fef3c7; color: #d97706; }
        .room-status.cleaning { background-color: #dbeafe; color: #2563eb; }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
        
        <div class="flex-1 p-6">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-gray-800 mb-2">🏨 Hotel PMS Dashboard</h1>
                <p class="text-gray-600">Hoş geldiniz, <?php echo htmlspecialchars($userName); ?>! Otel yönetim sisteminize genel bakış</p>
            </div>
            
            <!-- Ana İstatistik Kartları -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="stats-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold opacity-90">Aktif Rezervasyon</h3>
                            <p class="text-3xl font-bold"><?php echo $stats['total_bookings'] ?? 0; ?></p>
                            <p class="text-sm opacity-75">Toplam rezervasyon</p>
                        </div>
                        <div class="text-4xl opacity-80">🏨</div>
                    </div>
                </div>
                
                <div class="stats-card green">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold opacity-90">Bugünkü Girişler</h3>
                            <p class="text-3xl font-bold"><?php echo $stats['today_checkins'] ?? 0; ?></p>
                            <p class="text-sm opacity-75">Check-in sayısı</p>
                        </div>
                        <div class="text-4xl opacity-80">✅</div>
                    </div>
                </div>
                
                <div class="stats-card yellow">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold opacity-90">Doluluk Oranı</h3>
                            <p class="text-3xl font-bold"><?php echo $occupancy_rate; ?>%</p>
                            <p class="text-sm opacity-75"><?php echo $occupied_rooms; ?>/<?php echo $total_rooms; ?> oda</p>
                        </div>
                        <div class="text-4xl opacity-80">📊</div>
                    </div>
                </div>
                
                <div class="stats-card blue">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold opacity-90">Günlük Gelir</h3>
                            <p class="text-2xl font-bold">₺<?php echo number_format($daily_income, 0, ',', '.'); ?></p>
                            <p class="text-sm opacity-75">Bugünkü kazanç</p>
                        </div>
                        <div class="text-4xl opacity-80">💰</div>
                    </div>
                </div>
            </div>
            
            <!-- Gelir Raporları -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <div class="stats-card purple">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold">Haftalık Gelir</h3>
                            <p class="text-2xl font-bold">₺<?php echo number_format($weekly_income, 0, ',', '.'); ?></p>
                            <p class="text-sm">Bu hafta</p>
                        </div>
                        <div class="text-3xl">📈</div>
                    </div>
                </div>
                
                <div class="stats-card orange">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold">Aylık Gelir</h3>
                            <p class="text-2xl font-bold">₺<?php echo number_format($monthly_income, 0, ',', '.'); ?></p>
                            <p class="text-sm">Bu ay</p>
                        </div>
                        <div class="text-3xl">📊</div>
                    </div>
                </div>
                
                <div class="stats-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold opacity-90">Ortalama Günlük</h3>
                            <p class="text-2xl font-bold">₺<?php echo number_format($monthly_income / 30, 0, ',', '.'); ?></p>
                            <p class="text-sm opacity-75">Günlük ortalama</p>
                        </div>
                        <div class="text-3xl opacity-80">📅</div>
                    </div>
                </div>
            </div>
            
            <!-- Grafikler ve Detaylar -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Rezervasyon Trendi Grafiği -->
                <div class="chart-container">
                    <h3 class="text-xl font-semibold mb-4 text-gray-800">📈 Rezervasyon Trendi (Son 7 Gün)</h3>
                    <canvas id="bookingTrendChart" width="400" height="200"></canvas>
                </div>
                
                <!-- Oda Durumları -->
                <div class="chart-container">
                    <h3 class="text-xl font-semibold mb-4 text-gray-800">🏠 Oda Durumları</h3>
                    <div class="space-y-3">
                        <?php foreach ($room_statuses as $status): ?>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <span class="room-status <?php echo $status['status']; ?>">
                                    <?php echo ucfirst($status['status']); ?>
                                </span>
                                <span class="ml-3 text-gray-700"><?php echo $status['room_name']; ?></span>
                            </div>
                            <div class="text-sm text-gray-500">
                                <?php echo $status['guest_name'] ?? 'Boş'; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <!-- Son Rezervasyonlar ve Yaklaşan Etkinlikler -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Son Rezervasyonlar -->
                <div class="chart-container">
                    <h3 class="text-xl font-semibold mb-4 text-gray-800">📋 Son Rezervasyonlar</h3>
                    <div class="space-y-3">
                        <?php foreach ($recent_bookings as $booking): ?>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-blue-600 font-bold text-sm">
                                        <?php echo strtoupper(substr($booking['guest_name'], 0, 1)); ?>
                                    </span>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900"><?php echo htmlspecialchars($booking['guest_name']); ?></div>
                                    <div class="text-sm text-gray-500"><?php echo date('d.m.Y', strtotime($booking['check_in_date'])); ?> - <?php echo date('d.m.Y', strtotime($booking['check_out_date'])); ?></div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="font-semibold text-green-600">₺<?php echo number_format($booking['total_price'], 0, ',', '.'); ?></div>
                                <div class="text-sm text-gray-500"><?php echo ucfirst($booking['status']); ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Yaklaşan Etkinlikler -->
                <div class="chart-container">
                    <h3 class="text-xl font-semibold mb-4 text-gray-800">🎉 Yaklaşan Etkinlikler</h3>
                    <div class="space-y-3">
                        <?php if (empty($upcoming_events)): ?>
                        <div class="text-center py-8 text-gray-500">
                            <i class="fas fa-calendar-times text-4xl mb-2"></i>
                            <p>Yaklaşan etkinlik bulunmuyor</p>
                        </div>
                        <?php else: ?>
                        <?php foreach ($upcoming_events as $event): ?>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-calendar text-purple-600"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900"><?php echo htmlspecialchars($event['title']); ?></div>
                                    <div class="text-sm text-gray-500"><?php echo date('d.m.Y H:i', strtotime($event['event_date'])); ?></div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm text-gray-500"><?php echo $event['location'] ?? 'Konum belirtilmemiş'; ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Google Reviews ve Müşteri Memnuniyeti -->
            <?php if (!empty($google_reviews)): ?>
            <div class="chart-container">
                <h3 class="text-xl font-semibold mb-4 text-gray-800">⭐ Müşteri Memnuniyeti</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="text-4xl font-bold text-yellow-500"><?php echo $google_reviews['average_rating']; ?></div>
                        <div class="text-gray-600">Ortalama Puan</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-blue-500"><?php echo $google_reviews['total_reviews']; ?></div>
                        <div class="text-gray-600">Toplam Yorum</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-green-500"><?php echo $google_reviews['positive_percentage']; ?>%</div>
                        <div class="text-gray-600">Pozitif Yorum</div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        // Rezervasyon trendi grafiği
        const ctx = document.getElementById('bookingTrendChart').getContext('2d');
        const bookingTrends = <?php echo json_encode($booking_trends); ?>;
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: bookingTrends.map(item => item.date),
                datasets: [{
                    label: 'Rezervasyon Sayısı',
                    data: bookingTrends.map(item => item.count),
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
                            stepSize: 1
                        }
                    }
                }
            }
        });
        
        // Otomatik yenileme (5 dakikada bir)
        setTimeout(() => {
            location.reload();
        }, 300000);
    </script>
</body>
</html>
