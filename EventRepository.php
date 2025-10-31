<?php
namespace App\Lib;

class EventRepository
{
    private $pdo;
    
    public function __construct(\PDO $pdo) 
    { 
        $this->pdo = $pdo; 
    }

    public function getUpcomingEvents($limit = 5) {
        $stmt = $this->pdo->prepare("
            SELECT e.*, et.title, et.description
            FROM events e
            LEFT JOIN event_translations et ON e.id = et.event_id AND et.language_code = 'tr'
            WHERE e.event_date >= CURDATE()
            ORDER BY e.event_date ASC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function getAllEvents() {
        $stmt = $this->pdo->query("
            SELECT e.*, et.title, et.description
            FROM events e
            LEFT JOIN event_translations et ON e.id = et.event_id AND et.language_code = 'tr'
            ORDER BY e.event_date DESC
        ");
        return $stmt->fetchAll();
    }

    public function getEventById($id) {
        $stmt = $this->pdo->prepare("
            SELECT e.*, et.title, et.description
            FROM events e
            LEFT JOIN event_translations et ON e.id = et.event_id AND et.language_code = 'tr'
            WHERE e.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function createEvent($data) {
        $this->pdo->beginTransaction();
        try {
            // Event tablosuna ekle
            $stmt = $this->pdo->prepare("
                INSERT INTO events (event_date, featured_image, is_published, created_at) 
                VALUES (?, ?, ?, NOW())
            ");
            $stmt->execute([
                $data['event_date'],
                $data['featured_image'] ?? null,
                $data['is_published'] ?? 1
            ]);
            
            $eventId = $this->pdo->lastInsertId();
            
            // Çeviri tablosuna ekle
            $stmt = $this->pdo->prepare("
                INSERT INTO event_translations (event_id, language_code, title, description, location) 
                VALUES (?, 'tr', ?, ?, ?)
            ");
            $stmt->execute([
                $eventId,
                $data['title'],
                $data['description'],
                $data['location'] ?? null
            ]);
            
            $this->pdo->commit();
            return $eventId;
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public function updateEvent($id, $data) {
        $this->pdo->beginTransaction();
        try {
            // Event tablosunu güncelle
            $stmt = $this->pdo->prepare("
                UPDATE events 
                SET event_date = ?, featured_image = ?, is_published = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $data['event_date'],
                $data['featured_image'] ?? null,
                $data['is_published'] ?? 1,
                $id
            ]);
            
            // Çeviri tablosunu güncelle
            $stmt = $this->pdo->prepare("
                UPDATE event_translations 
                SET title = ?, description = ?, location = ?
                WHERE event_id = ? AND language_code = 'tr'
            ");
            $stmt->execute([
                $data['title'],
                $data['description'],
                $data['location'] ?? null,
                $id
            ]);
            
            $this->pdo->commit();
            return true;
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public function deleteEvent($id) {
        $this->pdo->beginTransaction();
        try {
            // Önce çevirileri sil
            $stmt = $this->pdo->prepare("DELETE FROM event_translations WHERE event_id = ?");
            $stmt->execute([$id]);
            
            // Sonra event'i sil
            $stmt = $this->pdo->prepare("DELETE FROM events WHERE id = ?");
            $stmt->execute([$id]);
            
            $this->pdo->commit();
            return true;
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }
}