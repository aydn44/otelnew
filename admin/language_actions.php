<?php
// Admin Language Actions Handler
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';

$pdo = $GLOBALS['pdo'];

$action = $_GET['action'] ?? '';
$code = $_GET['code'] ?? '';

try {
    switch ($action) {
        case 'toggle':
            // Dil aktif/pasif durumunu değiştir
            if (empty($code)) {
                throw new Exception('Dil kodu eksik!');
            }
            
            // Varsayılan dil kontrol
            $stmt = $pdo->prepare("SELECT is_default, is_active FROM languages WHERE code = ?");
            $stmt->execute([$code]);
            $lang = $stmt->fetch();
            
            if (!$lang) {
                throw new Exception('Dil bulunamadı!');
            }
            
            if ($lang['is_default']) {
                throw new Exception('Varsayılan dil pasif yapılamaz!');
            }
            
            // Durum değiştir
            $newStatus = $lang['is_active'] ? 0 : 1;
            $stmt = $pdo->prepare("UPDATE languages SET is_active = ? WHERE code = ?");
            $stmt->execute([$newStatus, $code]);
            
            $_SESSION['lang_success'] = "Dil durumu başarıyla değiştirildi!";
            break;
            
        case 'set_default':
            // Varsayılan dili değiştir
            if (empty($code)) {
                throw new Exception('Dil kodu eksik!');
            }
            
            // Tüm dilleri varsayılandan çıkar
            $pdo->exec("UPDATE languages SET is_default = 0");
            
            // Yeni dili varsayılan yap ve aktif et
            $stmt = $pdo->prepare("UPDATE languages SET is_default = 1, is_active = 1 WHERE code = ?");
            $stmt->execute([$code]);
            
            $_SESSION['lang_success'] = "Varsayılan dil başarıyla değiştirildi!";
            break;
            
        case 'update_order':
            // Sırayı güncelle
            $order = $_GET['order'] ?? 0;
            
            if (empty($code)) {
                throw new Exception('Dil kodu eksik!');
            }
            
            $stmt = $pdo->prepare("UPDATE languages SET display_order = ? WHERE code = ?");
            $stmt->execute([$order, $code]);
            
            $_SESSION['lang_success'] = "Dil sırası güncellendi!";
            break;
            
        case 'delete':
            // Dili sil
            if (empty($code)) {
                throw new Exception('Dil kodu eksik!');
            }
            
            // Varsayılan dil kontrol
            $stmt = $pdo->prepare("SELECT is_default FROM languages WHERE code = ?");
            $stmt->execute([$code]);
            $lang = $stmt->fetch();
            
            if (!$lang) {
                throw new Exception('Dil bulunamadı!');
            }
            
            if ($lang['is_default']) {
                throw new Exception('Varsayılan dil silinemez!');
            }
            
            // Dili sil (çeviriler cascade ile silinecek)
            $stmt = $pdo->prepare("DELETE FROM languages WHERE code = ?");
            $stmt->execute([$code]);
            
            $_SESSION['lang_success'] = "Dil başarıyla silindi!";
            break;
            
        case 'add':
            // Yeni dil ekle
            $name = $_POST['name'] ?? '';
            $native_name = $_POST['native_name'] ?? '';
            $flag = $_POST['flag'] ?? '🌐';
            $display_order = $_POST['display_order'] ?? 100;
            
            if (empty($code) || empty($name)) {
                throw new Exception('Dil kodu ve adı gerekli!');
            }
            
            // Dil var mı kontrol et
            $stmt = $pdo->prepare("SELECT code FROM languages WHERE code = ?");
            $stmt->execute([$code]);
            if ($stmt->fetch()) {
                throw new Exception('Bu dil zaten mevcut!');
            }
            
            // Dil ekle
            $stmt = $pdo->prepare("
                INSERT INTO languages (code, name, native_name, flag, is_active, is_default, display_order) 
                VALUES (?, ?, ?, ?, 1, 0, ?)
            ");
            $stmt->execute([$code, $name, $native_name, $flag, $display_order]);
            
            $_SESSION['lang_success'] = "Yeni dil başarıyla eklendi!";
            break;
            
        case 'edit':
            // Dil bilgilerini güncelle
            $name = $_POST['name'] ?? '';
            $native_name = $_POST['native_name'] ?? '';
            $flag = $_POST['flag'] ?? '';
            
            if (empty($code)) {
                throw new Exception('Dil kodu eksik!');
            }
            
            $stmt = $pdo->prepare("UPDATE languages SET name = ?, native_name = ?, flag = ? WHERE code = ?");
            $stmt->execute([$name, $native_name, $flag, $code]);
            
            $_SESSION['lang_success'] = "Dil bilgileri güncellendi!";
            break;
            
        default:
            throw new Exception('Geçersiz işlem!');
    }
    
} catch (Exception $e) {
    $_SESSION['lang_error'] = $e->getMessage();
}

// Geri dön
header('Location: language-manager.php');
exit;
