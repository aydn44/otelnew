<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';

$pdo = $GLOBALS['pdo'];

$action = $_REQUEST['action'] ?? '';

// AJAX isteği için JSON response
if ($action === 'get_widget') {
    header('Content-Type: application/json');
    
    $id = $_GET['id'] ?? 0;
    
    if (!$id) {
        echo json_encode(['success' => false, 'error' => 'Widget ID bulunamadı']);
        exit;
    }
    
    try {
        // Widget verilerini çek
        $stmt = $pdo->prepare("
            SELECT w.*, wt.display_name as type_name, wt.icon 
            FROM widgets w 
            LEFT JOIN widget_types wt ON w.widget_type = wt.name 
            WHERE w.id = ?
        ");
        $stmt->execute([$id]);
        $widget = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$widget) {
            echo json_encode(['success' => false, 'error' => 'Widget bulunamadı: ' . $id]);
            exit;
        }
        
        // Settings JSON'ından array'e çevir
        $widget['settings'] = json_decode($widget['settings'], true) ?? [];
        $widget['pages'] = json_decode($widget['pages'], true) ?? [];
        
        // Çevirileri çek
        $stmt = $pdo->prepare("
            SELECT language_code, title, content, button_text FROM widget_translations 
            WHERE widget_id = ?
        ");
        $stmt->execute([$id]);
        $translations = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Çevirileri dile göre düzenle
        $widget['translations'] = [];
        foreach ($translations as $trans) {
            $widget['translations'][$trans['language_code']] = [
                'title' => $trans['title'] ?? '',
                'content' => $trans['content'] ?? '',
                'button_text' => $trans['button_text'] ?? ''
            ];
        }
        
        echo json_encode([
            'success' => true,
            'widget' => $widget
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => 'Exception: ' . $e->getMessage()
        ]);
    }
    exit;
}

// Normal form işlemleri
try {
    switch ($action) {
        case 'add':
        case 'update':
            $widget_id = $_POST['widget_id'] ?? null;
            $widget_type = $_POST['widget_type'];
            $position = $_POST['position'];
            $display_order = $_POST['display_order'] ?? 0;
            $is_active = isset($_POST['is_active']) ? 1 : 0;
            $show_on_mobile = isset($_POST['show_on_mobile']) ? 1 : 0;
            $show_on_desktop = isset($_POST['show_on_desktop']) ? 1 : 0;
            
            // Sayfa ayarları
            $pages = $_POST['pages'] ?? ['all'];
            if (!is_array($pages)) {
                $pages = [$pages];
            }
            
            // Özel ayarlar
            $settings = [
                'background_color' => $_POST['background_color'] ?? '#1e40af',
                'text_color' => $_POST['text_color'] ?? '#ffffff',
                'icon_size' => $_POST['icon_size'] ?? '60px',
                'animation' => $_POST['animation'] ?? 'slide-up',
                'trigger' => $_POST['trigger'] ?? 'hover',
                'auto_open' => isset($_POST['auto_open']) ? 1 : 0,
                'closable' => isset($_POST['closable']) ? 1 : 0,
            ];
            
            // Widget tipine göre özel ayarlar
            if ($widget_type === 'whatsapp') {
                $settings['phone'] = $_POST['phone'] ?? '';
                $settings['message'] = $_POST['message'] ?? '';
            } elseif ($widget_type === 'announcement') {
                $settings['display_duration'] = $_POST['display_duration'] ?? 5000;
                $settings['link_url'] = $_POST['link_url'] ?? '';
            }
            
            if ($widget_id) {
                // Güncelleme
                $stmt = $pdo->prepare("
                    UPDATE widgets SET 
                        widget_type = ?,
                        position = ?,
                        display_order = ?,
                        is_active = ?,
                        show_on_mobile = ?,
                        show_on_desktop = ?,
                        pages = ?,
                        settings = ?
                    WHERE id = ?
                ");
                $stmt->execute([
                    $widget_type,
                    $position,
                    $display_order,
                    $is_active,
                    $show_on_mobile,
                    $show_on_desktop,
                    json_encode($pages),
                    json_encode($settings),
                    $widget_id
                ]);
                
                $widget_id_to_use = $widget_id;
                $_SESSION['widget_success'] = 'Widget başarıyla güncellendi!';
            } else {
                // Yeni ekleme
                $stmt = $pdo->prepare("
                    INSERT INTO widgets (widget_type, position, display_order, is_active, show_on_mobile, show_on_desktop, pages, settings)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $widget_type,
                    $position,
                    $display_order,
                    $is_active,
                    $show_on_mobile,
                    $show_on_desktop,
                    json_encode($pages),
                    json_encode($settings)
                ]);
                
                $widget_id_to_use = $pdo->lastInsertId();
                $_SESSION['widget_success'] = 'Widget başarıyla eklendi!';
            }
            
            // Çevirileri kaydet
            if (isset($_POST['title']) && is_array($_POST['title'])) {
                foreach ($_POST['title'] as $lang => $title) {
                    $content = $_POST['content'][$lang] ?? '';
                    $button_text = $_POST['button_text'][$lang] ?? '';
                    
                    // Önce mevcut çeviriyi kontrol et
                    $stmt = $pdo->prepare("SELECT id FROM widget_translations WHERE widget_id = ? AND language_code = ?");
                    $stmt->execute([$widget_id_to_use, $lang]);
                    $existing = $stmt->fetch();
                    
                    if ($existing) {
                        // Güncelle
                        $stmt = $pdo->prepare("
                            UPDATE widget_translations 
                            SET title = ?, content = ?, button_text = ?
                            WHERE widget_id = ? AND language_code = ?
                        ");
                        $stmt->execute([$title, $content, $button_text, $widget_id_to_use, $lang]);
                    } else {
                        // Yeni ekle
                        $stmt = $pdo->prepare("
                            INSERT INTO widget_translations (widget_id, language_code, title, content, button_text)
                            VALUES (?, ?, ?, ?, ?)
                        ");
                        $stmt->execute([$widget_id_to_use, $lang, $title, $content, $button_text]);
                    }
                }
            }
            
            break;
            
        case 'toggle':
            $id = $_GET['id'];
            $stmt = $pdo->prepare("UPDATE widgets SET is_active = NOT is_active WHERE id = ?");
            $stmt->execute([$id]);
            $_SESSION['widget_success'] = 'Widget durumu değiştirildi!';
            break;
            
        case 'delete':
            $id = $_GET['id'];
            
            // Çevirileri sil
            $stmt = $pdo->prepare("DELETE FROM widget_translations WHERE widget_id = ?");
            $stmt->execute([$id]);
            
            // Widget'ı sil
            $stmt = $pdo->prepare("DELETE FROM widgets WHERE id = ?");
            $stmt->execute([$id]);
            $_SESSION['widget_success'] = 'Widget silindi!';
            break;
            
        default:
            $_SESSION['widget_error'] = 'Geçersiz işlem!';
    }
} catch (Exception $e) {
    $_SESSION['widget_error'] = 'Hata: ' . $e->getMessage();
}

// GET işlemleri için redirect et
if ($action !== 'get_widget') {
    header('Location: widget-manager.php');
    exit;
}