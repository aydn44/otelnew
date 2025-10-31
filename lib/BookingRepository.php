<?php
// lib/BookingRepository.php - Para birimi desteğiyle güncellenmiş
namespace App\Lib;

// CurrencyConverter helpers klasöründe
require_once __DIR__ . '/../helpers/CurrencyConverter.php';
use App\Helpers\CurrencyConverter;

class BookingRepository
{
    private $pdo;
    private $currencyConverter;

    public function __construct(\PDO $pdo) 
    { 
        $this->pdo = $pdo; 
        $this->currencyConverter = new CurrencyConverter($pdo);
    }

    public function getBookingById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM bookings WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function updateBookingStatus($id, $status) {
        $stmt = $this->pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function rejectBooking($id, $reason) {
        $stmt = $this->pdo->prepare("UPDATE bookings SET status = 'rejected', rejection_reason = ? WHERE id = ?");
        return $stmt->execute([$reason, $id]);
    }

    public function createBooking(array $data) {
        $sql_find_room = "SELECT id FROM rooms WHERE room_type_id = :room_type_id AND id NOT IN (SELECT DISTINCT room_id FROM booked_rooms br JOIN bookings b ON br.booking_id = b.id WHERE NOT (b.check_out_date <= :check_in OR b.check_in_date >= :check_out)) LIMIT 1";
        $this->pdo->beginTransaction();
        try {
            $stmt_find = $this->pdo->prepare($sql_find_room);
            $stmt_find->execute([':room_type_id' => $data['room_type_id'], ':check_in' => $data['check_in'], ':check_out' => $data['check_out']]);
            $available_room = $stmt_find->fetch();
            if (!$available_room) { $this->pdo->rollBack(); return false; }
            $roomIdToBook = $available_room['id'];

            // Currency alanını kontrol et ve varsayılan değer ata
            if (!isset($data['currency']) || empty($data['currency'])) {
                $data['currency'] = 'TL';
            }

            $sql_insert_booking = "INSERT INTO bookings (guest_name, guest_email, guest_phone, country_code, guest_nationality, check_in_date, check_out_date, num_adults, total_price, currency, transfer_service, transfer_details, notes, status, num_children) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?)";
            $stmt_booking = $this->pdo->prepare($sql_insert_booking);
            $stmt_booking->execute([
                $data['guest_name'],
                $data['guest_email'],
                $data['guest_phone'],
                $data['country_code'],
                $data['guest_nationality'],
                $data['check_in'],
                $data['check_out'],
                $data['num_adults'],
                $data['total_price'],
                $data['currency'],
                $data['transfer_service'] ?? 0,
                $data['transfer_details'] ?? null,
                $data['notes'] ?? null,
                $data['num_children'] ?? 0
            ]);

            $bookingId = $this->pdo->lastInsertId();
            $stmt_book_room = $this->pdo->prepare("INSERT INTO booked_rooms (booking_id, room_id) VALUES (?, ?)");
            $stmt_book_room->execute([$bookingId, $roomIdToBook]);
            $this->pdo->commit();
            return $bookingId;
        } catch (\Exception $e) { 
            $this->pdo->rollBack(); 
            error_log("CreateBooking Error: " . $e->getMessage()); 
            return false; 
        }
    }
    
    /**
     * Dashboard istatistikleri - Para birimi dönüşümü ile
     */
    public function getDashboardStats($display_currency = null) {
        $stats = [];
        $today = date('Y-m-d'); 

        if ($display_currency === null) {
            $display_currency = $this->currencyConverter->getBaseCurrency();
        }

        // Aktif Rezervasyonlar
        $stmt_total_bookings = $this->pdo->prepare("SELECT COUNT(*) FROM bookings WHERE status = 'confirmed' AND check_in_date <= ? AND check_out_date > ?");
        $stmt_total_bookings->execute([$today, $today]); 
        $stats['total_bookings'] = $stmt_total_bookings->fetchColumn(); 

        // Bugünkü Girişler
        $stmt_today_checkins = $this->pdo->prepare("SELECT COUNT(*) FROM bookings WHERE status = 'confirmed' AND check_in_date = ?");
        $stmt_today_checkins->execute([$today]); 
        $stats['today_checkins'] = $stmt_today_checkins->fetchColumn();

        // Onay Bekleyen
        $stmt_pending_bookings = $this->pdo->prepare("SELECT COUNT(*) FROM bookings WHERE status = 'pending'");
        $stmt_pending_bookings->execute(); 
        $stats['pending_bookings'] = $stmt_pending_bookings->fetchColumn();

        // Günlük gelir - Para birimi dönüşümü ile
        $stats['today_income'] = $this->getTodayIncome($display_currency);
        $stats['today_income_formatted'] = $this->currencyConverter->format($stats['today_income'], $display_currency);

        return $stats;
    }

    public function getFilteredBookings(array $filters = [], $limit = 15, $offset = 0) {
        $sql = "SELECT * FROM bookings WHERE 1=1";
        $params = [];

        if (!empty($filters['start_date'])) { 
            $sql .= " AND check_in_date >= ?"; 
            $params[] = $filters['start_date']; 
        }
        if (!empty($filters['end_date'])) { 
            $sql .= " AND check_out_date <= ?"; 
            $params[] = $filters['end_date']; 
        }
        if (!empty($filters['guest_name'])) { 
            $sql .= " AND guest_name LIKE ?"; 
            $params[] = '%' . $filters['guest_name'] . '%'; 
        }

        $sql .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params); 
        return $stmt->fetchAll();
    }

    public function getFilteredBookingsCount(array $filters = []) {
        $sql = "SELECT COUNT(*) FROM bookings WHERE 1=1";
        $params = [];
        if (!empty($filters['start_date'])) { 
            $sql .= " AND check_in_date >= ?"; 
            $params[] = $filters['start_date']; 
        }
        if (!empty($filters['end_date'])) { 
            $sql .= " AND check_out_date <= ?"; 
            $params[] = $filters['end_date']; 
        }
        if (!empty($filters['guest_name'])) { 
            $sql .= " AND guest_name LIKE ?"; 
            $params[] = '%' . $filters['guest_name'] . '%'; 
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    /**
     * Bugünün gelirini hesapla - Para birimi dönüşümü ile
     * @param string $target_currency - Hedef para birimi
     * @return float
     */
    public function getTodayIncome($target_currency = null) {
        if ($target_currency === null) {
            $target_currency = $this->currencyConverter->getBaseCurrency();
        }

        try {
            $stmt = $this->pdo->prepare("
                SELECT total_price, currency 
                FROM bookings 
                WHERE status = 'confirmed' 
                AND DATE(created_at) = CURDATE()
            ");
            $stmt->execute();
            $bookings = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $total_income = 0;
            foreach ($bookings as $booking) {
                // Currency alanı boş veya null ise TL olarak kabul et
                $booking_currency = (!empty($booking['currency'])) ? $booking['currency'] : 'TL';
                
                $converted_amount = $this->currencyConverter->convert(
                    $booking['total_price'], 
                    $booking_currency, 
                    $target_currency
                );
                $total_income += $converted_amount;
            }

            return $total_income;

        } catch (\Exception $e) {
            error_log("BookingRepository getTodayIncome error: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Aylık gelir raporu - Para birimi dönüşümü ile
     * @param string $target_currency
     * @param string $month - YYYY-MM formatında
     * @return array
     */
    public function getMonthlyIncome($target_currency = null, $month = null) {
        if ($target_currency === null) {
            $target_currency = $this->currencyConverter->getBaseCurrency();
        }
        
        if ($month === null) {
            $month = date('Y-m');
        }

        try {
            $stmt = $this->pdo->prepare("
                SELECT DATE(created_at) as date, total_price, currency 
                FROM bookings 
                WHERE status = 'confirmed' 
                AND DATE_FORMAT(created_at, '%Y-%m') = ?
                ORDER BY created_at
            ");
            $stmt->execute([$month]);
            $bookings = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $daily_income = [];
            foreach ($bookings as $booking) {
                $date = $booking['date'];
                $booking_currency = (!empty($booking['currency'])) ? $booking['currency'] : 'TL';
                
                $converted_amount = $this->currencyConverter->convert(
                    $booking['total_price'], 
                    $booking_currency, 
                    $target_currency
                );
                
                if (!isset($daily_income[$date])) {
                    $daily_income[$date] = 0;
                }
                $daily_income[$date] += $converted_amount;
            }

            return $daily_income;

        } catch (\Exception $e) {
            error_log("BookingRepository getMonthlyIncome error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Para birimi bazında gelir raporu
     * @return array
     */
    public function getIncomeByCurrency($start_date = null, $end_date = null) {
        $sql = "
            SELECT currency, SUM(total_price) as total_amount, COUNT(*) as booking_count 
            FROM bookings 
            WHERE status = 'confirmed'
        ";
        $params = [];

        if ($start_date) {
            $sql .= " AND created_at >= ?";
            $params[] = $start_date;
        }
        
        if ($end_date) {
            $sql .= " AND created_at <= ?";
            $params[] = $end_date;
        }

        $sql .= " GROUP BY currency ORDER BY total_amount DESC";

        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            $results = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            // Para birimi dönüşümü ekle
            $base_currency = $this->currencyConverter->getBaseCurrency();
            foreach ($results as &$result) {
                $result_currency = (!empty($result['currency'])) ? $result['currency'] : 'TL';
                
                $result['total_amount_base'] = $this->currencyConverter->convert(
                    $result['total_amount'], 
                    $result_currency, 
                    $base_currency
                );
                $result['formatted_amount'] = $this->currencyConverter->format(
                    $result['total_amount'], 
                    $result_currency
                );
                $result['formatted_amount_base'] = $this->currencyConverter->format(
                    $result['total_amount_base'], 
                    $base_currency
                );
            }

            return $results;

        } catch (\Exception $e) {
            error_log("BookingRepository getIncomeByCurrency error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * CurrencyConverter'a erişim
     * @return CurrencyConverter
     */
    public function getCurrencyConverter() {
        return $this->currencyConverter;
    }

    // Gelişmiş dashboard için yeni metodlar
    public function getIncomeByPeriod($period = 'daily') {
        $dateFormat = '';
        $dateCondition = '';
        
        switch ($period) {
            case 'daily':
                $dateFormat = '%Y-%m-%d';
                $dateCondition = "DATE(created_at) = CURDATE()";
                break;
            case 'weekly':
                $dateFormat = '%Y-%u';
                $dateCondition = "YEARWEEK(created_at) = YEARWEEK(CURDATE())";
                break;
            case 'monthly':
                $dateFormat = '%Y-%m';
                $dateCondition = "YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE())";
                break;
        }
        
        $stmt = $this->pdo->prepare("
            SELECT SUM(total_price) as total_income 
            FROM bookings 
            WHERE status IN ('confirmed', 'completed') 
            AND $dateCondition
        ");
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total_income'] ?? 0;
    }

    public function getBookingTrends($days = 7) {
        $stmt = $this->pdo->prepare("
            SELECT DATE(created_at) as date, COUNT(*) as count
            FROM bookings 
            WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
            GROUP BY DATE(created_at)
            ORDER BY date ASC
        ");
        $stmt->execute([$days]);
        return $stmt->fetchAll();
    }

    public function getRecentBookings($limit = 10) {
        $stmt = $this->pdo->prepare("
            SELECT 
                b.id,
                b.guest_name,
                b.guest_email,
                b.check_in_date,
                b.check_out_date,
                b.total_price,
                b.currency,
                b.status,
                b.created_at,
                GROUP_CONCAT(DISTINCT rtt.name SEPARATOR ', ') as room_type_name
            FROM bookings b
            LEFT JOIN booked_rooms br ON b.id = br.booking_id
            LEFT JOIN rooms r ON br.room_id = r.id
            LEFT JOIN room_types rt ON r.room_type_id = rt.id
            LEFT JOIN room_type_translations rtt ON rt.id = rtt.room_type_id AND rtt.language_code = 'tr'
            GROUP BY b.id
            ORDER BY b.created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function getGoogleReviewsStats() {
        // Google Reviews tablosu yoksa varsayılan değerler döndür
        try {
            $stmt = $this->pdo->query("
                SELECT 
                    AVG(rating) as average_rating,
                    COUNT(*) as total_reviews,
                    SUM(CASE WHEN rating >= 4 THEN 1 ELSE 0 END) * 100.0 / COUNT(*) as positive_percentage
                FROM google_reviews_settings
            ");
            $result = $stmt->fetch();
            
            if ($result && $result['total_reviews'] > 0) {
                return [
                    'average_rating' => round($result['average_rating'], 1),
                    'total_reviews' => $result['total_reviews'],
                    'positive_percentage' => round($result['positive_percentage'], 1)
                ];
            }
        } catch (\Exception $e) {
            // Tablo yoksa varsayılan değerler
        }
        
        return [
            'average_rating' => 4.5,
            'total_reviews' => 0,
            'positive_percentage' => 0
        ];
    }

    // Raporlama metodları
    public function getRevenueReport($start_date, $end_date) {
        // Toplam gelir
        $stmt = $this->pdo->prepare("
            SELECT 
                SUM(total_price) as total_revenue,
                COUNT(*) as total_bookings
            FROM bookings 
            WHERE status IN ('confirmed', 'completed') 
            AND DATE(created_at) BETWEEN ? AND ?
        ");
        $stmt->execute([$start_date, $end_date]);
        $total = $stmt->fetch();
        
        // Günlük detay
        $stmt = $this->pdo->prepare("
            SELECT 
                DATE(created_at) as date,
                SUM(total_price) as revenue,
                COUNT(*) as bookings
            FROM bookings 
            WHERE status IN ('confirmed', 'completed') 
            AND DATE(created_at) BETWEEN ? AND ?
            GROUP BY DATE(created_at)
            ORDER BY date ASC
        ");
        $stmt->execute([$start_date, $end_date]);
        $daily_breakdown = $stmt->fetchAll();
        
        // Günlük ortalama hesapla
        $days = max(1, (strtotime($end_date) - strtotime($start_date)) / (60 * 60 * 24) + 1);
        $daily_average = $total['total_revenue'] / $days;
        
        return [
            'total_revenue' => $total['total_revenue'] ?? 0,
            'total_bookings' => $total['total_bookings'] ?? 0,
            'daily_average' => $daily_average,
            'daily_breakdown' => $daily_breakdown
        ];
    }

    public function getGuestAnalytics($start_date, $end_date) {
        // Toplam misafir sayısı
        $stmt = $this->pdo->prepare("
            SELECT 
                SUM(num_adults + num_children) as total_guests,
                AVG(DATEDIFF(check_out_date, check_in_date)) as avg_stay_duration
            FROM bookings 
            WHERE status IN ('confirmed', 'completed') 
            AND DATE(created_at) BETWEEN ? AND ?
        ");
        $stmt->execute([$start_date, $end_date]);
        $stats = $stmt->fetch();
        
        // Tekrar eden misafirler
        $stmt = $this->pdo->prepare("
            SELECT COUNT(DISTINCT guest_email) as returning_guests
            FROM (
                SELECT guest_email, COUNT(*) as booking_count
                FROM bookings 
                WHERE status IN ('confirmed', 'completed') 
                AND DATE(created_at) BETWEEN ? AND ?
                GROUP BY guest_email
                HAVING booking_count > 1
            ) as repeat_guests
        ");
        $stmt->execute([$start_date, $end_date]);
        $returning = $stmt->fetch();
        
        // Yeni misafirler
        $stmt = $this->pdo->prepare("
            SELECT COUNT(DISTINCT guest_email) as new_guests
            FROM (
                SELECT guest_email, COUNT(*) as booking_count
                FROM bookings 
                WHERE status IN ('confirmed', 'completed') 
                AND DATE(created_at) BETWEEN ? AND ?
                GROUP BY guest_email
                HAVING booking_count = 1
            ) as new_guests
        ");
        $stmt->execute([$start_date, $end_date]);
        $new = $stmt->fetch();
        
        return [
            'total_guests' => $stats['total_guests'] ?? 0,
            'avg_stay_duration' => round($stats['avg_stay_duration'] ?? 0, 1),
            'returning_guests' => $returning['returning_guests'] ?? 0,
            'new_guests' => $new['new_guests'] ?? 0
        ];
    }
}