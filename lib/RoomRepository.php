<?php
namespace App\Lib;

class RoomRepository
{
    private $pdo;
    public function __construct(\PDO $pdo) { $this->pdo = $pdo; }

    public function getAllRoomTypes() {
        return $this->pdo->query("SELECT rt.id, rtt.name FROM room_types rt JOIN room_type_translations rtt ON rt.id = rtt.room_type_id WHERE rtt.language_code = 'tr' ORDER BY rt.id")->fetchAll();
    }
    
    public function getRoomTypeById($id) {
        $stmt = $this->pdo->prepare("SELECT rt.*, rtt.name, rtt.description FROM room_types rt LEFT JOIN room_type_translations rtt ON rt.id = rtt.room_type_id AND rtt.language_code = 'tr' WHERE rt.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function updateRoomType($id, $data) {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare("UPDATE room_types SET capacity = ?, base_price = ?, currency = ?, featured_image = ? WHERE id = ?");
            $stmt->execute([$data['capacity'], $data['base_price'], $data['currency'], $data['image_name'], $id]);
            $stmt_trans = $this->pdo->prepare("UPDATE room_type_translations SET name = ?, description = ? WHERE room_type_id = ? AND language_code = 'tr'");
            $stmt_trans->execute([$data['name'], $data['description'], $id]);
            $this->pdo->commit();
            return true;
        } catch (\Exception $e) { $this->pdo->rollBack(); return false; }
    }
    
    public function getAllPhysicalRooms() {
        return $this->pdo->query("SELECT r.id, r.room_number, r.status, rtt.name as type_name FROM rooms r JOIN room_types rt ON r.room_type_id = rt.id JOIN room_type_translations rtt ON rt.id = rtt.room_type_id WHERE rtt.language_code = 'tr' ORDER BY r.room_number ASC")->fetchAll();
    }
    
    public function updateRoomStatus($roomId, $status) {
        $stmt = $this->pdo->prepare("UPDATE rooms SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $roomId]);
    }
    
    public function getTotalRoomsCount() { 
        return $this->pdo->query("SELECT COUNT(*) FROM rooms")->fetchColumn(); 
    }
    
    public function getOccupiedRoomsCount() { 
        return $this->pdo->query("SELECT COUNT(*) FROM rooms WHERE status = 'occupied'")->fetchColumn(); 
    }
    
    public function getRoomStatuses() {
        $stmt = $this->pdo->query("
            SELECT 
                r.id,
                r.room_number as room_name,
                r.status,
                rtt.name as room_type_name,
                b.guest_name
            FROM rooms r
            LEFT JOIN room_types rt ON r.room_type_id = rt.id
            LEFT JOIN room_type_translations rtt ON rt.id = rtt.room_type_id AND rtt.language_code = 'tr'
            LEFT JOIN booked_rooms br ON r.id = br.room_id
            LEFT JOIN bookings b ON br.booking_id = b.id AND b.status IN ('confirmed', 'completed') 
                AND CURDATE() BETWEEN b.check_in_date AND b.check_out_date
            ORDER BY r.room_number ASC
        ");
        return $stmt->fetchAll();
    }

    public function getOccupancyReport($start_date, $end_date) {
        $total_rooms = $this->getTotalRoomsCount();
        $days = max(1, (strtotime($end_date) - strtotime($start_date)) / (60 * 60 * 24) + 1);
        $total_room_days = $total_rooms * $days;
        
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) as occupied_room_days
            FROM booked_rooms br
            JOIN bookings b ON br.booking_id = b.id
            WHERE b.status IN ('confirmed', 'completed')
            AND (
                (b.check_in_date <= ? AND b.check_out_date > ?) OR
                (b.check_in_date < ? AND b.check_out_date >= ?) OR
                (b.check_in_date >= ? AND b.check_out_date <= ?)
            )
        ");
        $stmt->execute([$start_date, $start_date, $end_date, $end_date, $start_date, $end_date]);
        $occupied = $stmt->fetch();
        
        $occupancy_rate = $total_room_days > 0 ? round(($occupied['occupied_room_days'] / $total_room_days) * 100, 1) : 0;
        
        return [
            'total_rooms' => $total_rooms,
            'total_room_days' => $total_room_days,
            'occupied_room_days' => $occupied['occupied_room_days'],
            'occupancy_rate' => $occupancy_rate
        ];
    }

    public function getRoomTypePerformance($start_date, $end_date) {
        $stmt = $this->pdo->prepare("
            SELECT 
                rtt.name,
                COUNT(b.id) as booking_count,
                SUM(b.total_price) as revenue,
                AVG(b.total_price) as avg_price,
                COUNT(DISTINCT br.room_id) as rooms_used
            FROM room_types rt
            LEFT JOIN room_type_translations rtt ON rt.id = rtt.room_type_id AND rtt.language_code = 'tr'
            LEFT JOIN rooms r ON rt.id = r.room_type_id
            LEFT JOIN booked_rooms br ON r.id = br.room_id
            LEFT JOIN bookings b ON br.booking_id = b.id 
                AND b.status IN ('confirmed', 'completed')
                AND DATE(b.created_at) BETWEEN ? AND ?
            GROUP BY rt.id, rtt.name
            ORDER BY revenue DESC
        ");
        $stmt->execute([$start_date, $end_date]);
        $results = $stmt->fetchAll();
        
        foreach ($results as &$result) {
            $days = max(1, (strtotime($end_date) - strtotime($start_date)) / (60 * 60 * 24) + 1);
            $total_room_days = $result['rooms_used'] * $days;
            $result['occupancy_rate'] = $total_room_days > 0 ? round(($result['booking_count'] / $total_room_days) * 100, 1) : 0;
        }
        
        return $results;
    }

    public function getFeaturedRoomTypes($limit = null) {
        $sql = "SELECT rt.id, rt.is_featured_homepage, rt.homepage_display_order, 
                       rtt.name, rt.base_price, rt.currency, rt.featured_image, 
                       rtt.description, rt.capacity 
                FROM room_types rt 
                JOIN room_type_translations rtt ON rt.id = rtt.room_type_id 
                WHERE rtt.language_code = 'tr' 
                AND rt.is_active = 1 
                AND rt.is_featured_homepage = 1
                ORDER BY rt.homepage_display_order ASC, rt.id ASC";
        
        if ($limit !== null) {
            $sql .= " LIMIT :limit";
        }
        
        $stmt = $this->pdo->prepare($sql);
        
        if ($limit !== null) {
            $stmt->bindParam(':limit', $limit, \PDO::PARAM_INT);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function updateRoomTypeFeaturedStatus($roomTypeId, $isFeatured, $displayOrder) {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE room_types 
                SET is_featured_homepage = ?, 
                    homepage_display_order = ? 
                WHERE id = ?
            ");
            return $stmt->execute([$isFeatured, $displayOrder, $roomTypeId]);
        } catch (\Exception $e) {
            error_log('Oda tipi featured status güncelleme hatası: ' . $e->getMessage());
            return false;
        }
    }

    public function addPhysicalRoom($roomNumber, $roomTypeId) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO rooms (room_number, room_type_id, status) VALUES (?, ?, 'available')");
            return $stmt->execute([$roomNumber, $roomTypeId]);
        } catch (\Exception $e) {
            error_log('Fiziksel oda ekleme hatası: ' . $e->getMessage());
            return false;
        }
    }

    public function updatePhysicalRoom($roomId, $roomNumber, $roomTypeId) {
        try {
            $stmt = $this->pdo->prepare("UPDATE rooms SET room_number = ?, room_type_id = ? WHERE id = ?");
            return $stmt->execute([$roomNumber, $roomTypeId, $roomId]);
        } catch (\Exception $e) {
            error_log('Fiziksel oda güncelleme hatası: ' . $e->getMessage());
            return false;
        }
    }

    public function deletePhysicalRoom($roomId) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM rooms WHERE id = ?");
            return $stmt->execute([$roomId]);
        } catch (\Exception $e) {
            error_log('Fiziksel oda silme hatası: ' . $e->getMessage());
            return false;
        }
    }

    public function getPhysicalRoomById($roomId) {
        $stmt = $this->pdo->prepare("SELECT * FROM rooms WHERE id = ?");
        $stmt->execute([$roomId]);
        return $stmt->fetch();
    }

    public function hasPhysicalRooms($roomTypeId) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM rooms WHERE room_type_id = ?");
        $stmt->execute([$roomTypeId]);
        return $stmt->fetchColumn() > 0;
    }

    public function deleteRoomType($roomTypeId) {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare("DELETE FROM room_type_translations WHERE room_type_id = ?");
            $stmt->execute([$roomTypeId]);
            
            $stmt = $this->pdo->prepare("DELETE FROM room_types WHERE id = ?");
            $stmt->execute([$roomTypeId]);
            
            $this->pdo->commit();
            return true;
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            error_log('Oda tipi silme hatası: ' . $e->getMessage());
            return false;
        }
    }

    public function createRoomType($data) {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare("INSERT INTO room_types (capacity, base_price, currency, featured_image) VALUES (?, ?, ?, ?)");
            $stmt->execute([$data['capacity'], $data['base_price'], $data['currency'], $data['image_name']]);
            
            $roomTypeId = $this->pdo->lastInsertId();
            
            $stmt_trans = $this->pdo->prepare("INSERT INTO room_type_translations (room_type_id, language_code, name, description) VALUES (?, 'tr', ?, ?)");
            $stmt_trans->execute([$roomTypeId, $data['name'], $data['description']]);
            
            $this->pdo->commit();
            return true;
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            error_log('Oda tipi oluşturma hatası: ' . $e->getMessage());
            return false;
        }
    }
}