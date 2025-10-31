<?php
// admin/homepage-management.php - UPLOAD SİSTEMİ İLE + ÇOK DİLLİ DESTEK
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../helpers/LanguageHelper.php';
require_once __DIR__ . '/includes/multilang_forms.php';

$pdo = $GLOBALS['pdo'];
$langHelper = new LanguageHelper($pdo);

// Aktif dilleri çek
$activeLanguages = $langHelper->getActiveLanguages();

// File Upload Function
function uploadImage($file, $type = 'slider') {
    $uploadDir = __DIR__ . '/../uploads/' . $type . '/';
    $webPath = '/uploads/' . $type . '/';
    
    // Klasör yoksa oluştur
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    
    if (!in_array($file['type'], $allowedTypes)) {
        throw new Exception('Geçersiz dosya türü!');
    }
    
    if ($file['size'] > 50 * 1024 * 1024) { // 50MB limit
        throw new Exception('Dosya boyutu çok büyük! (Max: 50MB)');
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . $extension;
    $filePath = $uploadDir . $filename;
    
    if (!move_uploaded_file($file['tmp_name'], $filePath)) {
        throw new Exception('Dosya yüklenemedi!');
    }
    
    // Resim boyutlandırma
    resizeImage($filePath, $type);
    
    return $webPath . $filename;
}

// Image Resize Function - Orijinal koruma: Hiç değiştirme, sadece 1920x800 kanvas üzerine yerleştir
function resizeImage($filePath, $type) {
    $imageInfo = getimagesize($filePath);
    $originalWidth = $imageInfo[0];
    $originalHeight = $imageInfo[1];
    $imageType = $imageInfo[2];
    
    // Hedef boyutlar
    switch ($type) {
        case 'slider':
            $targetWidth = 1920;
            $targetHeight = 800;
            break;
        case 'section':
            $targetWidth = 800;
            $targetHeight = 600;
            break;
        case 'cta':
            $targetWidth = 1600;
            $targetHeight = 900;
            break;
        default:
            $targetWidth = 1200;
            $targetHeight = 800;
    }
    
    // Contain modu - orantı koru, maksimum büyüt (ama orijinalliği koru)
    $scaleWidth = $targetWidth / $originalWidth;
    $scaleHeight = $targetHeight / $originalHeight;
    $scale = min($scaleWidth, $scaleHeight);
    
    // Yeni boyutlar (orantı korunur)
    $newWidth = (int)($originalWidth * $scale);
    $newHeight = (int)($originalHeight * $scale);
    
    // Hedef kanvas oluştur
    $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
    
    // Temiz arka plan rengi (koyu gri, profesyonel görünüm)
    $backgroundColor = imagecolorallocate($canvas, 30, 41, 59); // #1e293b
    imagefill($canvas, 0, 0, $backgroundColor);
    
    // Orijinal resmi yükle
    switch ($imageType) {
        case IMAGETYPE_JPEG:
            $originalImage = imagecreatefromjpeg($filePath);
            break;
        case IMAGETYPE_PNG:
            $originalImage = imagecreatefrompng($filePath);
            // PNG şeffaflığını koru
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
            imagefill($canvas, 0, 0, $transparent);
            imagealphablending($canvas, true);
            break;
        case IMAGETYPE_GIF:
            $originalImage = imagecreatefromgif($filePath);
            break;
        default:
            return;
    }
    
    // Resmi merkeze yerleştir (orijinal kalitede)
    $destX = (int)(($targetWidth - $newWidth) / 2);
    $destY = (int)(($targetHeight - $newHeight) / 2);
    
    // Resmi kanvasa kopyala (maksimum kalite, değişiklik yok)
    imagecopyresampled(
        $canvas, $originalImage,
        $destX, $destY, 0, 0,
        $newWidth, $newHeight, $originalWidth, $originalHeight
    );
    
    // Dosyayı kaydet (maksimum kalite)
    switch ($imageType) {
        case IMAGETYPE_JPEG:
            imagejpeg($canvas, $filePath, 95); // Maksimum kalite
            break;
        case IMAGETYPE_PNG:
            imagepng($canvas, $filePath, 3); // Maksimum kalite
            break;
        case IMAGETYPE_GIF:
            imagegif($canvas, $filePath);
            break;
    }
    
    // Belleği temizle
    imagedestroy($canvas);
    imagedestroy($originalImage);
}

// İşlemler
$action = $_GET['action'] ?? $_POST['action'] ?? '';
$message = '';
$error = '';

// Slider işlemleri
if ($action == 'add_slider' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $button_url = $_POST['button_url'] ?? '';
        $display_order = $_POST['display_order'] ?? 0;
        
        // Resim upload (otomatik 1920x800 boyutlandırma)
        $image_url = '';
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $image_url = uploadImage($_FILES['image_file'], 'slider');
        } elseif (!empty($_POST['image_url'])) {
            $image_url = $_POST['image_url'];
        }
        
        // Ana slider kaydını oluştur (dil bağımsız alanlar)
        $stmt = $pdo->prepare("INSERT INTO homepage_sliders (image_url, button_url, display_order, is_active) VALUES (?, ?, ?, 1)");
        $stmt->execute([$image_url, $button_url, $display_order]);
        $sliderId = $pdo->lastInsertId();
        
        // Çevirileri kaydet
        foreach ($activeLanguages as $lang) {
            $langCode = $lang['code'];
            $title = $_POST['title_' . $langCode] ?? '';
            $subtitle = $_POST['subtitle_' . $langCode] ?? '';
            $button_text = $_POST['button_text_' . $langCode] ?? '';
            
            if (!empty($title) || !empty($subtitle) || !empty($button_text)) {
                $stmt = $pdo->prepare("INSERT INTO homepage_sliders_translations (slider_id, language_code, title, subtitle, button_text) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$sliderId, $langCode, $title, $subtitle, $button_text]);
            }
        }
        
        $message = "Slider başarıyla eklendi! Tüm dil çevirileri kaydedildi.";
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

if ($action == 'edit_slider' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $id = $_POST['id'] ?? 0;
        $button_url = $_POST['button_url'] ?? '';
        $display_order = $_POST['display_order'] ?? 0;
        
        // Mevcut resmi al
        $current = $pdo->prepare("SELECT image_url FROM homepage_sliders WHERE id = ?");
        $current->execute([$id]);
        $currentData = $current->fetch();
        $image_url = $currentData['image_url'] ?? '';
        
        // Yeni resim upload (otomatik 1920x800 boyutlandırma)
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            // Eski resmi sil
            if ($image_url && file_exists(__DIR__ . '/..' . $image_url)) {
                unlink(__DIR__ . '/..' . $image_url);
            }
            $image_url = uploadImage($_FILES['image_file'], 'slider');
        } elseif (!empty($_POST['image_url'])) {
            $image_url = $_POST['image_url'];
        }
        
        // Ana slider kaydını güncelle
        $stmt = $pdo->prepare("UPDATE homepage_sliders SET image_url=?, button_url=?, display_order=? WHERE id=?");
        $stmt->execute([$image_url, $button_url, $display_order, $id]);
        
        // Çevirileri güncelle
        foreach ($activeLanguages as $lang) {
            $langCode = $lang['code'];
            $title = $_POST['title_' . $langCode] ?? '';
            $subtitle = $_POST['subtitle_' . $langCode] ?? '';
            $button_text = $_POST['button_text_' . $langCode] ?? '';
            
            // Mevcut çeviri var mı kontrol et
            $check = $pdo->prepare("SELECT id FROM homepage_sliders_translations WHERE slider_id = ? AND language_code = ?");
            $check->execute([$id, $langCode]);
            
            if ($check->fetch()) {
                // Güncelle
                $stmt = $pdo->prepare("UPDATE homepage_sliders_translations SET title=?, subtitle=?, button_text=? WHERE slider_id=? AND language_code=?");
                $stmt->execute([$title, $subtitle, $button_text, $id, $langCode]);
        } else {
                // Yeni kayıt ekle
                if (!empty($title) || !empty($subtitle) || !empty($button_text)) {
                    $stmt = $pdo->prepare("INSERT INTO homepage_sliders_translations (slider_id, language_code, title, subtitle, button_text) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$id, $langCode, $title, $subtitle, $button_text]);
        }
            }
        }
        
        $message = "Slider başarıyla güncellendi! Tüm dil çevirileri kaydedildi.";
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

if ($action == 'toggle_slider') {
    $id = $_GET['id'] ?? 0;
    $stmt = $pdo->prepare("UPDATE homepage_sliders SET is_active = NOT is_active WHERE id = ?");
    $stmt->execute([$id]);
    $message = "Slider durumu güncellendi!";
}

if ($action == 'delete_slider') {
    $id = $_GET['id'] ?? 0;
    // Resmi sil
    $current = $pdo->prepare("SELECT image_url FROM homepage_sliders WHERE id = ?");
    $current->execute([$id]);
    $currentData = $current->fetch();
    if ($currentData && $currentData['image_url'] && file_exists(__DIR__ . '/..' . $currentData['image_url'])) {
        unlink(__DIR__ . '/..' . $currentData['image_url']);
    }
    
    $stmt = $pdo->prepare("DELETE FROM homepage_sliders WHERE id = ?");
    $stmt->execute([$id]);
    $message = "Slider silindi!";
}

// Section işlemleri
if ($action == 'add_section' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $section_type = $_POST['section_type'] ?? '';
        $section_title = $_POST['section_title'] ?? '';
        $section_subtitle = $_POST['section_subtitle'] ?? '';
        $section_content = $_POST['section_content'] ?? '';
        $display_order = $_POST['display_order'] ?? 0;
        
        // DEBUG: İçerik kontrolü
        error_log("SECTION ADD - Title: $section_title, Content length: " . strlen($section_content));
        
        // Resim upload
        $section_image = '';
        if (isset($_FILES['section_image_file']) && $_FILES['section_image_file']['error'] === UPLOAD_ERR_OK) {
            $section_image = uploadImage($_FILES['section_image_file'], 'section');
        } elseif (!empty($_POST['section_image'])) {
            $section_image = $_POST['section_image'];
        }
        
        // Ana kayıt
        $stmt = $pdo->prepare("INSERT INTO homepage_sections (section_type, section_title, section_subtitle, section_content, section_image, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)");
        $stmt->execute([$section_type, $section_title, $section_subtitle, $section_content, $section_image, $display_order]);
        
        // Başarılı kayıttan sonra redirect yap (POST-Redirect-GET pattern)
        $_SESSION['success_message'] = "Bölüm başarıyla eklendi! (ID: " . $pdo->lastInsertId() . ")";
        header("Location: homepage-management.php");
        exit;
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

if ($action == 'edit_section' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $id = $_POST['id'] ?? 0;
        $section_type = $_POST['section_type'] ?? '';
        $section_title = $_POST['section_title'] ?? '';
        $section_subtitle = $_POST['section_subtitle'] ?? '';
        $section_content = $_POST['section_content'] ?? '';
        $display_order = $_POST['display_order'] ?? 0;
        
        // Mevcut resmi al
        $current = $pdo->prepare("SELECT section_image FROM homepage_sections WHERE id = ?");
        $current->execute([$id]);
        $currentData = $current->fetch();
        $section_image = $currentData['section_image'] ?? '';
        
        // Yeni resim upload
        if (isset($_FILES['section_image_file']) && $_FILES['section_image_file']['error'] === UPLOAD_ERR_OK) {
            // Eski resmi sil
            if ($section_image && file_exists(__DIR__ . '/..' . $section_image)) {
                unlink(__DIR__ . '/..' . $section_image);
            }
            $section_image = uploadImage($_FILES['section_image_file'], 'section');
        } elseif (!empty($_POST['section_image'])) {
            $section_image = $_POST['section_image'];
        }
        
        // Ana kaydı güncelle
        $stmt = $pdo->prepare("UPDATE homepage_sections SET section_type=?, section_title=?, section_subtitle=?, section_content=?, section_image=?, display_order=? WHERE id=?");
        $stmt->execute([$section_type, $section_title, $section_subtitle, $section_content, $section_image, $display_order, $id]);
        
        // Başarılı güncellemeden sonra redirect yap
        $_SESSION['success_message'] = "Bölüm başarıyla güncellendi!";
        header("Location: homepage-management.php");
        exit;
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

if ($action == 'toggle_section') {
    $id = $_GET['id'] ?? 0;
    $stmt = $pdo->prepare("UPDATE homepage_sections SET is_active = NOT is_active WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success_message'] = "Bölüm durumu güncellendi!";
    header("Location: homepage-management.php");
    exit;
}

if ($action == 'delete_section') {
    $id = $_GET['id'] ?? 0;
    // Resmi sil
    $current = $pdo->prepare("SELECT section_image FROM homepage_sections WHERE id = ?");
    $current->execute([$id]);
    $currentData = $current->fetch();
    if ($currentData && $currentData['section_image'] && file_exists(__DIR__ . '/..' . $currentData['section_image'])) {
        unlink(__DIR__ . '/..' . $currentData['section_image']);
    }
    
    $stmt = $pdo->prepare("DELETE FROM homepage_sections WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success_message'] = "Bölüm silindi!";
    header("Location: homepage-management.php");
    exit;
}

// Feature işlemleri
if ($action == 'add_feature' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $icon = $_POST['icon'] ?? '';
    $display_order = $_POST['display_order'] ?? 0;
    
    $stmt = $pdo->prepare("INSERT INTO homepage_features (title, description, icon, display_order, is_active) VALUES (?, ?, ?, ?, 1)");
    if ($stmt->execute([$title, $description, $icon, $display_order])) {
        $message = "Özellik başarıyla eklendi!";
    } else {
        $error = "Özellik eklenirken hata oluştu!";
    }
}

if ($action == 'edit_feature' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? 0;
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $icon = $_POST['icon'] ?? '';
    $display_order = $_POST['display_order'] ?? 0;
    
    $stmt = $pdo->prepare("UPDATE homepage_features SET title=?, description=?, icon=?, display_order=? WHERE id=?");
    if ($stmt->execute([$title, $description, $icon, $display_order, $id])) {
        $message = "Özellik başarıyla güncellendi!";
    } else {
        $error = "Özellik güncellenirken hata oluştu!";
    }
}

if ($action == 'toggle_feature') {
    $id = $_GET['id'] ?? 0;
    $stmt = $pdo->prepare("UPDATE homepage_features SET is_active = NOT is_active WHERE id = ?");
    $stmt->execute([$id]);
    $message = "Özellik durumu güncellendi!";
}

if ($action == 'delete_feature') {
    $id = $_GET['id'] ?? 0;
    $stmt = $pdo->prepare("DELETE FROM homepage_features WHERE id = ?");
    $stmt->execute([$id]);
    $message = "Özellik silindi!";
}

// Google Reviews işlemleri
if ($action == 'save_google_reviews' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $google_place_id = $_POST['google_place_id'] ?? '';
        $google_api_key = $_POST['google_api_key'] ?? '';
        $reviews_display = !empty($_POST['reviews_display']) ? 1 : 0;
        $reviews_count = $_POST['reviews_count'] ?? 5;
        $reviews_title = $_POST['reviews_title'] ?? 'Müşteri Yorumları';
        $reviews_subtitle = $_POST['reviews_subtitle'] ?? 'Misafirlerimizin deneyimleri';
        
        // Google Reviews ayarlarını kaydet/güncelle
        $stmt = $pdo->prepare("INSERT INTO google_reviews_settings (google_place_id, google_api_key, reviews_display, reviews_count, reviews_title, reviews_subtitle) 
                              VALUES (?, ?, ?, ?, ?, ?) 
                              ON DUPLICATE KEY UPDATE 
                              google_place_id=VALUES(google_place_id), 
                              google_api_key=VALUES(google_api_key),
                              reviews_display=VALUES(reviews_display),
                              reviews_count=VALUES(reviews_count),
                              reviews_title=VALUES(reviews_title),
                              reviews_subtitle=VALUES(reviews_subtitle)");
        
        if ($stmt->execute([$google_place_id, $google_api_key, $reviews_display, $reviews_count, $reviews_title, $reviews_subtitle])) {
            $message = "Google yorumları ayarları başarıyla kaydedildi!";
        } else {
            $error = "Google yorumları ayarları kaydedilirken hata oluştu!";
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Stats işlemleri
if ($action == 'add_stat' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $stat_number = $_POST['stat_number'] ?? 0;
        $stat_icon = $_POST['stat_icon'] ?? 'fa-chart-bar';
        $display_order = $_POST['display_order'] ?? 0;
        
        // Ana stat kaydını oluştur (dil bağımsız alanlar)
        $stmt = $pdo->prepare("INSERT INTO homepage_stats (stat_number, stat_icon, display_order, is_active) VALUES (?, ?, ?, 1)");
        $stmt->execute([$stat_number, $stat_icon, $display_order]);
        $statId = $pdo->lastInsertId();
        
        // Çevirileri kaydet
        foreach ($activeLanguages as $lang) {
            $langCode = $lang['code'];
            $stat_label = $_POST['stat_label_' . $langCode] ?? '';
            
            if (!empty($stat_label)) {
                $stmt = $pdo->prepare("INSERT INTO homepage_stats_translations (stat_id, language_code, stat_label) VALUES (?, ?, ?)");
                $stmt->execute([$statId, $langCode, $stat_label]);
            }
        }
        
        $message = "İstatistik başarıyla eklendi! Tüm dil çevirileri kaydedildi.";
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

if ($action == 'edit_stat' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $id = $_POST['id'] ?? 0;
        $stat_number = $_POST['stat_number'] ?? 0;
        $stat_icon = $_POST['stat_icon'] ?? 'fa-chart-bar';
        $display_order = $_POST['display_order'] ?? 0;
        
        // Ana stat kaydını güncelle
        $stmt = $pdo->prepare("UPDATE homepage_stats SET stat_number=?, stat_icon=?, display_order=? WHERE id=?");
        $stmt->execute([$stat_number, $stat_icon, $display_order, $id]);
        
        // Çevirileri güncelle
        foreach ($activeLanguages as $lang) {
            $langCode = $lang['code'];
            $stat_label = $_POST['stat_label_' . $langCode] ?? '';
            
            // Mevcut çeviri var mı kontrol et
            $check = $pdo->prepare("SELECT id FROM homepage_stats_translations WHERE stat_id = ? AND language_code = ?");
            $check->execute([$id, $langCode]);
            
            if ($check->fetch()) {
                // Güncelle
                $stmt = $pdo->prepare("UPDATE homepage_stats_translations SET stat_label=? WHERE stat_id=? AND language_code=?");
                $stmt->execute([$stat_label, $id, $langCode]);
            } else {
                // Yeni kayıt ekle
                if (!empty($stat_label)) {
                    $stmt = $pdo->prepare("INSERT INTO homepage_stats_translations (stat_id, language_code, stat_label) VALUES (?, ?, ?)");
                    $stmt->execute([$id, $langCode, $stat_label]);
                }
            }
        }
        
        $message = "İstatistik başarıyla güncellendi! Tüm dil çevirileri kaydedildi.";
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

if ($action == 'toggle_stat') {
    $id = $_GET['id'] ?? 0;
    $current = $pdo->prepare("SELECT is_active FROM homepage_stats WHERE id = ?");
    $current->execute([$id]);
    $currentStatus = $current->fetch()['is_active'] ?? 0;
    $newStatus = $currentStatus ? 0 : 1;
    
    $stmt = $pdo->prepare("UPDATE homepage_stats SET is_active = ? WHERE id = ?");
    $stmt->execute([$newStatus, $id]);
    $message = "İstatistik durumu değiştirildi!";
}

if ($action == 'delete_stat') {
    $id = $_GET['id'] ?? 0;
    
    // Çevirileri sil
    $stmt = $pdo->prepare("DELETE FROM homepage_stats_translations WHERE stat_id = ?");
    $stmt->execute([$id]);
    
    // Ana kaydı sil
    $stmt = $pdo->prepare("DELETE FROM homepage_stats WHERE id = ?");
    $stmt->execute([$id]);
    $message = "İstatistik silindi!";
}

if ($action == 'add_cta' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $cta_title = $_POST['cta_title'] ?? '';
        $cta_subtitle = $_POST['cta_subtitle'] ?? '';
        $cta_button_text = $_POST['cta_button_text'] ?? '';
        $cta_button_url = $_POST['cta_button_url'] ?? '';
        $cta_background_color = $_POST['cta_background_color'] ?? '#1e40af';
        $display_order = $_POST['display_order'] ?? 0;
        
        // Arka plan resmi upload
        $cta_background_image = '';
        if (isset($_FILES['cta_background_file']) && $_FILES['cta_background_file']['error'] === UPLOAD_ERR_OK) {
            $cta_background_image = uploadImage($_FILES['cta_background_file'], 'cta');
        } elseif (!empty($_POST['cta_background_image'])) {
            $cta_background_image = $_POST['cta_background_image'];
        }
        
        $stmt = $pdo->prepare("INSERT INTO homepage_cta (cta_title, cta_subtitle, cta_button_text, cta_button_url, cta_background_image, cta_background_color, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
        if ($stmt->execute([$cta_title, $cta_subtitle, $cta_button_text, $cta_button_url, $cta_background_image, $cta_background_color, $display_order])) {
            $message = "CTA başarıyla eklendi!";
        } else {
            $error = "CTA eklenirken hata oluştu!";
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

if ($action == 'edit_cta' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $id = $_POST['id'] ?? 0;
        $cta_title = $_POST['cta_title'] ?? '';
        $cta_subtitle = $_POST['cta_subtitle'] ?? '';
        $cta_button_text = $_POST['cta_button_text'] ?? '';
        $cta_button_url = $_POST['cta_button_url'] ?? '';
        $cta_background_color = $_POST['cta_background_color'] ?? '#1e40af';
        $display_order = $_POST['display_order'] ?? 0;
        
        // Mevcut arka plan resmini al
        $current = $pdo->prepare("SELECT cta_background_image FROM homepage_cta WHERE id = ?");
        $current->execute([$id]);
        $currentData = $current->fetch();
        $cta_background_image = $currentData['cta_background_image'] ?? '';
        
        // Yeni arka plan resmi upload
        if (isset($_FILES['cta_background_file']) && $_FILES['cta_background_file']['error'] === UPLOAD_ERR_OK) {
            // Eski resmi sil
            if ($cta_background_image && file_exists(__DIR__ . '/..' . $cta_background_image)) {
                unlink(__DIR__ . '/..' . $cta_background_image);
            }
            $cta_background_image = uploadImage($_FILES['cta_background_file'], 'cta');
        } elseif (!empty($_POST['cta_background_image'])) {
            $cta_background_image = $_POST['cta_background_image'];
        }
        
        $stmt = $pdo->prepare("UPDATE homepage_cta SET cta_title=?, cta_subtitle=?, cta_button_text=?, cta_button_url=?, cta_background_image=?, cta_background_color=?, display_order=? WHERE id=?");
        if ($stmt->execute([$cta_title, $cta_subtitle, $cta_button_text, $cta_button_url, $cta_background_image, $cta_background_color, $display_order, $id])) {
            $message = "CTA başarıyla güncellendi!";
        } else {
            $error = "CTA güncellenirken hata oluştu!";
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

if ($action == 'toggle_cta') {
    $id = $_GET['id'] ?? 0;
    $stmt = $pdo->prepare("UPDATE homepage_cta SET is_active = NOT is_active WHERE id = ?");
    $stmt->execute([$id]);
    $message = "CTA durumu güncellendi!";
}

if ($action == 'delete_cta') {
    $id = $_GET['id'] ?? 0;
    // Arka plan resmini sil
    $current = $pdo->prepare("SELECT cta_background_image FROM homepage_cta WHERE id = ?");
    $current->execute([$id]);
    $currentData = $current->fetch();
    if ($currentData && $currentData['cta_background_image'] && file_exists(__DIR__ . '/..' . $currentData['cta_background_image'])) {
        unlink(__DIR__ . '/..' . $currentData['cta_background_image']);
    }
    
    $stmt = $pdo->prepare("DELETE FROM homepage_cta WHERE id = ?");
    $stmt->execute([$id]);
    $message = "CTA silindi!";
}

// Verileri çek
$sliders = $pdo->query("SELECT * FROM homepage_sliders ORDER BY display_order ASC")->fetchAll();
$sections = $pdo->query("SELECT * FROM homepage_sections ORDER BY display_order ASC")->fetchAll();
$features = $pdo->query("SELECT * FROM homepage_features ORDER BY display_order ASC")->fetchAll();
$stats = $pdo->query("SELECT * FROM homepage_stats ORDER BY display_order ASC")->fetchAll();
$ctas = $pdo->query("SELECT * FROM homepage_cta ORDER BY display_order ASC")->fetchAll();
$seo = $pdo->query("SELECT * FROM homepage_seo LIMIT 1")->fetch();

// Google Reviews ayarlarını çek
$google_reviews = $pdo->query("SELECT * FROM google_reviews_settings LIMIT 1")->fetch();

// Kullanıcı adını al
$userName = $_SESSION['user_name'] ?? 'Yönetici';

// Çok dilli form helper'larını yükle
require_once __DIR__ . '/includes/multilang_forms.php';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ana Sayfa Yönetimi - Çok Dilli İçerik</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tiny.cloud/1/t5e40i7gwkr3z6ote8g03ab2iwjtwyjfnz2zxmao89pips2e/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- JavaScript fonksiyonlarını önce tanımla -->
    <script>
        // Tüm fonksiyonları global scope'ta tanımlayalım
        function switchTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active class from all buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('border-blue-500', 'text-blue-600');
                btn.classList.add('border-transparent', 'text-gray-500');
            });
            
            // Show selected tab
            document.getElementById(tabName).classList.add('active');
            
            // Add active class to clicked button
            event.target.classList.remove('border-transparent', 'text-gray-500');
            event.target.classList.add('border-blue-500', 'text-blue-600');
        }

        // Slider Modal Functions
        function openSliderModal() {
            document.getElementById('sliderModal').classList.add('active');
            document.getElementById('sliderForm').reset();
            document.querySelector('input[name="action"]').value = 'add_slider';
            document.getElementById('slider_image_preview').style.display = 'none';
        }

        function closeSliderModal() {
            document.getElementById('sliderModal').classList.remove('active');
        }

        function editSlider(id, title, subtitle, image_url, button_text, button_url, display_order) {
            openSliderModal();
            document.querySelector('input[name="action"]').value = 'edit_slider';
            document.getElementById('slider_id').value = id;
            document.getElementById('slider_title').value = title;
            document.getElementById('slider_subtitle').value = subtitle;
            document.getElementById('slider_image_url').value = image_url;
            document.getElementById('slider_button_text').value = button_text;
            document.getElementById('slider_button_url').value = button_url;
            document.getElementById('slider_display_order').value = display_order;
            
            if (image_url) {
                document.getElementById('preview_image').src = image_url;
                document.getElementById('slider_image_preview').style.display = 'block';
            }
        }

        function previewSliderImage() {
            const file = document.getElementById('slider_image_file').files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview_image').src = e.target.result;
                    document.getElementById('slider_image_preview').style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        }

        // Section Modal Functions
        function openSectionModal() {
            document.getElementById('sectionModal').classList.add('active');
            document.getElementById('sectionForm').reset();
            document.querySelector('#sectionForm input[name="action"]').value = 'add_section';
            document.getElementById('section_image_preview').style.display = 'none';
            
            // TinyMCE'yi modal açıldığında initialize et
            setTimeout(function() {
                if (typeof tinymce !== 'undefined') {
                    // Önce mevcut editörleri temizle
                    tinymce.remove('.tinymce-editor');
                    
                    // TinyMCE Config
                    tinymce.init({
                        selector: '.tinymce-editor',
                        plugins: 'preview importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media codesample table charmap pagebreak nonbreaking anchor insertdatetime advlist lists wordcount help charmap quickbars emoticons',
                        toolbar: 'undo redo | bold italic underline strikethrough | fontfamily fontsize blocks | alignleft aligncenter alignright alignjustify | outdent indent | numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen preview save print | insertfile image media link anchor codesample | ltr rtl',
                        height: 600,
                        image_title: true,
                        automatic_uploads: true,
                        file_picker_types: 'image',
                        file_picker_callback: (cb, value, meta) => {
                            const input = document.createElement('input');
                            input.setAttribute('type', 'file');
                            input.setAttribute('accept', 'image/*');
                            input.addEventListener('change', (e) => {
                                const file = e.target.files[0];
                                const reader = new FileReader();
                                reader.addEventListener('load', () => {
                                    const id = 'blobid' + (new Date()).getTime();
                                    const blobCache = tinymce.activeEditor.editorUpload.blobCache;
                                    const base64 = reader.result.split(',')[1];
                                    const blobInfo = blobCache.create(id, file, base64);
                                    blobCache.add(blobInfo);
                                    cb(blobInfo.blobUri(), { title: file.name });
                                });
                                reader.readAsDataURL(file);
                            });
                            input.click();
                        }
                    });
                }
            }, 100);
        }

        function closeSectionModal() {
            document.getElementById('sectionModal').classList.remove('active');
            // Modal kapatılınca TinyMCE'yi temizle
            if (typeof tinymce !== 'undefined') {
                tinymce.remove('.tinymce-editor');
            }
        }

        function editSection(id, section_type, section_title, section_subtitle, section_content, section_image, display_order) {
            openSectionModal();
            document.querySelector('#sectionForm input[name="action"]').value = 'edit_section';
            document.getElementById('section_id').value = id;
            document.getElementById('section_type').value = section_type;
            document.getElementById('section_title').value = section_title;
            document.getElementById('section_subtitle').value = section_subtitle;
            document.getElementById('section_image').value = section_image;
            document.getElementById('section_display_order').value = display_order;
            
            // TinyMCE içeriğini yükle (modal açıldıktan sonra)
            setTimeout(function() {
                if (typeof tinymce !== 'undefined') {
                    const editor = tinymce.get('section_content');
                    if (editor) {
                        editor.setContent(section_content || '');
                    } else {
                        // Editör henüz hazır değilse textarea'ya yaz
                        document.getElementById('section_content').value = section_content;
                    }
                }
            }, 200);
            
            if (section_image) {
                document.getElementById('section_preview_image').src = section_image;
                document.getElementById('section_image_preview').style.display = 'block';
            }
        }

        function saveSectionForm() {
            // TinyMCE içeriğini textarea'ya aktar
            if (typeof tinymce !== 'undefined') {
                const editor = tinymce.get('section_content');
                if (editor) {
                    document.getElementById('section_content').value = editor.getContent();
                }
            }
            return true;
        }

        function handleSectionTypeChange() {
            const sectionType = document.getElementById('section_type').value;
            const titleInput = document.getElementById('section_title');
            
            const titleMap = {
                'about': 'Hakkımızda',
                'rooms_preview': 'Odalarımız',
                'features': 'Özelliklerimiz', 
                'hizmetler': 'Hizmetlerimiz',
                'aktivite': 'Aktivitelerimiz',
                'galeri': 'Galeri',
                'testt': 'Test Sayfası',
                'iletisim': 'İletişim',
                'custom': 'Özel Bölüm'
            };
            
            if (titleMap[sectionType]) {
                titleInput.value = titleMap[sectionType];
            }
        }

        function previewSectionImage() {
            const file = document.getElementById('section_image_file').files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('section_preview_image').src = e.target.result;
                    document.getElementById('section_image_preview').style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        }

        // Feature Modal Functions
        function openFeatureModal() {
            document.getElementById('featureModal').classList.add('active');
            document.getElementById('featureForm').reset();
            document.querySelector('#featureForm input[name="action"]').value = 'add_feature';
        }

        function closeFeatureModal() {
            document.getElementById('featureModal').classList.remove('active');
        }

        function editFeature(id, title, description, icon, display_order) {
            openFeatureModal();
            document.querySelector('#featureForm input[name="action"]').value = 'edit_feature';
            document.getElementById('feature_id').value = id;
            document.getElementById('feature_title').value = title;
            document.getElementById('feature_description').value = description;
            document.getElementById('feature_icon').value = icon;
            document.getElementById('feature_display_order').value = display_order;
        }

        // Stat Modal Functions
        function openStatModal() {
            document.getElementById('statModal').classList.add('active');
            document.getElementById('statForm').reset();
            document.querySelector('#statForm input[name="action"]').value = 'add_stat';
            document.getElementById('stat_icon').value = 'fa-chart-bar';
            updateStatIconPreview();
        }

        function closeStatModal() {
            document.getElementById('statModal').classList.remove('active');
        }

        function editStat(id, label, number, icon, display_order) {
            openStatModal();
            document.querySelector('#statForm input[name="action"]').value = 'edit_stat';
            document.getElementById('stat_id').value = id;
            document.getElementById('stat_number').value = number;
            document.getElementById('stat_icon').value = icon;
            document.getElementById('stat_display_order').value = display_order;
            updateStatIconPreview();
        }

        function updateStatIconPreview() {
            const iconInput = document.getElementById('stat_icon');
            const iconPreview = document.getElementById('stat_icon_preview');
            if (iconInput && iconPreview) {
                iconPreview.className = 'fas ' + iconInput.value;
            }
        }

        // CTA Modal Functions
        function openCtaModal() {
            document.getElementById('ctaModal').classList.add('active');
            document.getElementById('ctaForm').reset();
            document.querySelector('#ctaForm input[name="action"]').value = 'add_cta';
            document.getElementById('cta_image_preview').style.display = 'none';
            document.getElementById('cta_background_color').value = '#1e40af';
            document.getElementById('cta_color_text').value = '#1e40af';
        }

        function closeCtaModal() {
            document.getElementById('ctaModal').classList.remove('active');
        }

        function editCta(id, title, subtitle, button_text, button_url, background_image, background_color, display_order) {
            openCtaModal();
            document.querySelector('#ctaForm input[name="action"]').value = 'edit_cta';
            document.getElementById('cta_id').value = id;
            document.getElementById('cta_title').value = title;
            document.getElementById('cta_subtitle').value = subtitle;
            document.getElementById('cta_button_text').value = button_text;
            document.getElementById('cta_button_url').value = button_url;
            document.getElementById('cta_background_image').value = background_image;
            document.getElementById('cta_background_color').value = background_color || '#1e40af';
            document.getElementById('cta_color_text').value = background_color || '#1e40af';
            document.getElementById('cta_display_order').value = display_order;
            
            if (background_image) {
                document.getElementById('cta_preview_image').src = background_image;
                document.getElementById('cta_image_preview').style.display = 'block';
            }
        }

        function previewCtaImage() {
            const file = document.getElementById('cta_background_file').files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('cta_preview_image').src = e.target.result;
                    document.getElementById('cta_image_preview').style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        }
    </script>
    
    <style>
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .sidebar-link.active { background-color: #1D4ED8; }
        .modal { display: none; }
        .modal.active { display: flex; }
        .preview-image { max-width: 200px; max-height: 100px; object-fit: cover; }
        
        /* Slider resim merkezi koruma CSS'i */
        .slider-image,
        .slider img,
        .carousel-item img,
        .slide img,
        [class*="slider"] img,
        [class*="slide"] img {
            background-position: center center !important;
            object-position: center center !important;
            background-size: cover !important;
            object-fit: cover !important;
        }
        
        /* Background image olarak kullanılan slider'lar için */
        .slider-item,
        .slide-item,
        .carousel-item,
        [style*="background-image"] {
            background-position: center center !important;
            background-size: cover !important;
            background-repeat: no-repeat !important;
        }
        
        /* Hero slider ve ana sayfa slider'ları için */
        .hero-slider img,
        .main-slider img,
        .homepage-slider img {
            object-position: center center !important;
            object-fit: cover !important;
        }
        
        /* Mobil uyumluluk için */
        @media (max-width: 768px) {
            .slider-image,
            .slider img {
                background-position: center center !important;
                object-position: center center !important;
            }
        }
    </style>
</head>
<body class="bg-gray-200">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>

        <!-- Main Content -->
        <div class="flex-1 p-10">
            <!-- Header -->
            <header class="mb-8">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Ana Sayfa Yönetimi</h1>
                        <p class="text-gray-600">Web sitesi ana sayfasını özelleştirin</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="../index.php" target="_blank" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg flex items-center">
                            <i class="fas fa-external-link-alt mr-2"></i>Siteyi Görüntüle
                        </a>
                    </div>
                </div>
            </header>

            <!-- Messages -->
            <?php if (isset($_SESSION['success_message'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
            </div>
            <?php endif; ?>
            
            <?php if ($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <?php echo $message; ?>
            </div>
            <?php endif; ?>

            <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <?php echo $error; ?>
            </div>
            <?php endif; ?>

            <!-- Tabs -->
            <div class="bg-white rounded-lg shadow-lg">
                <div class="border-b border-gray-200">
                    <nav class="flex -mb-px">
                        <button onclick="switchTab('sliders')" class="tab-btn px-6 py-3 border-b-2 border-blue-500 text-blue-600 font-medium">
                            <i class="fas fa-images mr-2"></i>Slider
                        </button>
                        <button onclick="switchTab('sections')" class="tab-btn px-6 py-3 border-b-2 border-transparent text-gray-500 hover:text-gray-700">
                            <i class="fas fa-th-large mr-2"></i>Bölümler
                        </button>
                        <button onclick="switchTab('features')" class="tab-btn px-6 py-3 border-b-2 border-transparent text-gray-500 hover:text-gray-700">
                            <i class="fas fa-star mr-2"></i>Özellikler
                        </button>
                        <button onclick="switchTab('stats')" class="tab-btn px-6 py-3 border-b-2 border-transparent text-gray-500 hover:text-gray-700">
                            <i class="fas fa-chart-bar mr-2"></i>İstatistikler
                        </button>
                        <button onclick="switchTab('cta')" class="tab-btn px-6 py-3 border-b-2 border-transparent text-gray-500 hover:text-gray-700">
                            <i class="fas fa-bullhorn mr-2"></i>CTA
                        </button>
                        <button onclick="switchTab('google_reviews')" class="tab-btn px-6 py-3 border-b-2 border-transparent text-gray-500 hover:text-gray-700">
                            <i class="fab fa-google mr-2"></i>Google Yorumları
                        </button>
                        <button onclick="switchTab('seo')" class="tab-btn px-6 py-3 border-b-2 border-transparent text-gray-500 hover:text-gray-700">
                            <i class="fas fa-search mr-2"></i>SEO
                        </button>
                    </nav>
                </div>

                <!-- Slider Tab -->
                <div id="sliders" class="tab-content active p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-lg font-semibold">Slider Yönetimi</h2>
                        <button onclick="openSliderModal()" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">
                            <i class="fas fa-plus mr-2"></i>Yeni Slide Ekle
                        </button>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <?php foreach ($sliders as $slider): ?>
                        <div class="border rounded-lg overflow-hidden <?php echo !$slider['is_active'] ? 'opacity-50' : ''; ?>">
                            <div class="h-40 bg-gray-200 flex items-center justify-center">
                                <?php if ($slider['image_url']): ?>
                                <img src="<?php echo htmlspecialchars($slider['image_url']); ?>" alt="Slider" class="w-full h-full object-cover">
                                <?php else: ?>
                                <i class="fas fa-image text-4xl text-gray-400"></i>
                                <?php endif; ?>
                            </div>
                            <div class="p-4">
                                <h3 class="font-semibold"><?php echo htmlspecialchars($slider['title'] ?: 'Başlık Yok'); ?></h3>
                                <p class="text-sm text-gray-600"><?php echo htmlspecialchars($slider['subtitle'] ?: 'Alt başlık yok'); ?></p>
                                <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded mt-1">
                                    Orijinal Kalite
                                </span>
                                <div class="mt-3 flex justify-between">
                                    <button onclick="editSlider(<?php echo $slider['id']; ?>, '<?php echo htmlspecialchars($slider['title']); ?>', '<?php echo htmlspecialchars($slider['subtitle']); ?>', '<?php echo htmlspecialchars($slider['image_url']); ?>', '<?php echo htmlspecialchars($slider['button_text']); ?>', '<?php echo htmlspecialchars($slider['button_url']); ?>', <?php echo $slider['display_order']; ?>)" class="text-blue-500 hover:text-blue-700">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="?action=toggle_slider&id=<?php echo $slider['id']; ?>" class="text-yellow-500 hover:text-yellow-700">
                                        <i class="fas fa-toggle-<?php echo $slider['is_active'] ? 'on' : 'off'; ?>"></i>
                                    </a>
                                    <a href="?action=delete_slider&id=<?php echo $slider['id']; ?>" onclick="return confirm('Emin misiniz?')" class="text-red-500 hover:text-red-700">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Sections Tab -->
                <div id="sections" class="tab-content p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-lg font-semibold">Bölüm Yönetimi</h2>
                        <button onclick="openSectionModal()" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">
                            <i class="fas fa-plus mr-2"></i>Yeni Bölüm Ekle
                        </button>
                    </div>
                    
                    <div class="space-y-4">
                        <?php foreach ($sections as $section): ?>
                        <div class="border rounded-lg p-4 <?php echo !$section['is_active'] ? 'opacity-50' : ''; ?>">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <h3 class="font-semibold text-lg"><?php echo htmlspecialchars($section['section_title']); ?></h3>
                                    <p class="text-gray-600"><?php echo htmlspecialchars($section['section_subtitle']); ?></p>
                                    <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded mt-2">
                                        <?php echo htmlspecialchars($section['section_type']); ?>
                                    </span>
                                    <?php if ($section['section_content']): ?>
                                    <div class="text-sm text-gray-500 mt-2">
                                        <?php echo substr(strip_tags($section['section_content']), 0, 100) . '...'; ?>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <?php if ($section['section_image']): ?>
                                <div class="ml-4">
                                    <img src="<?php echo htmlspecialchars($section['section_image']); ?>" alt="Section" class="preview-image rounded">
                                </div>
                                <?php endif; ?>
                                <div class="flex space-x-2 ml-4">
                                    <button 
                                        class="edit-section-btn text-blue-500 hover:text-blue-700"
                                        data-id="<?php echo $section['id']; ?>"
                                        data-type="<?php echo htmlspecialchars($section['section_type']); ?>"
                                        data-title="<?php echo htmlspecialchars($section['section_title']); ?>"
                                        data-subtitle="<?php echo htmlspecialchars($section['section_subtitle']); ?>"
                                        data-content="<?php echo htmlspecialchars($section['section_content']); ?>"
                                        data-image="<?php echo htmlspecialchars($section['section_image']); ?>"
                                        data-order="<?php echo $section['display_order']; ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="?action=toggle_section&id=<?php echo $section['id']; ?>" class="text-yellow-500 hover:text-yellow-700">
                                        <i class="fas fa-toggle-<?php echo $section['is_active'] ? 'on' : 'off'; ?>"></i>
                                    </a>
                                    <a href="?action=delete_section&id=<?php echo $section['id']; ?>" onclick="return confirm('Bu bölümü silmek istediğinizden emin misiniz?')" class="text-red-500 hover:text-red-700">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Features Tab -->
                <div id="features" class="tab-content p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-lg font-semibold">Özellik Yönetimi</h2>
                        <button onclick="openFeatureModal()" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">
                            <i class="fas fa-plus mr-2"></i>Yeni Özellik Ekle
                        </button>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <?php foreach ($features as $feature): ?>
                        <div class="border rounded-lg p-4 <?php echo !$feature['is_active'] ? 'opacity-50' : ''; ?>">
                            <div class="text-center">
                                <i class="fas <?php echo htmlspecialchars($feature['icon']); ?> text-3xl text-blue-500 mb-3"></i>
                                <h3 class="font-semibold"><?php echo htmlspecialchars($feature['title']); ?></h3>
                                <p class="text-sm text-gray-600 mt-2"><?php echo htmlspecialchars($feature['description']); ?></p>
                            </div>
                            <div class="mt-4 flex justify-center space-x-4">
                                <button onclick="editFeature(<?php echo $feature['id']; ?>, '<?php echo htmlspecialchars(addslashes($feature['title'])); ?>', '<?php echo htmlspecialchars(addslashes($feature['description'])); ?>', '<?php echo htmlspecialchars($feature['icon']); ?>', <?php echo $feature['display_order']; ?>)" class="text-blue-500 hover:text-blue-700">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="?action=toggle_feature&id=<?php echo $feature['id']; ?>" class="text-yellow-500 hover:text-yellow-700">
                                    <i class="fas fa-toggle-<?php echo $feature['is_active'] ? 'on' : 'off'; ?>"></i>
                                </a>
                                <a href="?action=delete_feature&id=<?php echo $feature['id']; ?>" onclick="return confirm('Bu özelliği silmek istediğinizden emin misiniz?')" class="text-red-500 hover:text-red-700">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Stats Management -->
                <div id="stats" class="tab-content p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-lg font-semibold">İstatistik Yönetimi</h2>
                        <button onclick="openStatModal()" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">
                            <i class="fas fa-plus mr-2"></i>Yeni İstatistik Ekle
                        </button>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <?php foreach ($stats as $stat): ?>
                        <div class="bg-gradient-to-br from-blue-500 to-blue-700 text-white rounded-lg p-6 <?php echo !$stat['is_active'] ? 'opacity-50' : ''; ?>">
                            <div class="flex justify-between items-start mb-4">
                                <i class="fas <?php echo htmlspecialchars($stat['stat_icon']); ?> text-3xl"></i>
                                <div class="flex space-x-2">
                                    <button onclick="editStat(<?php echo $stat['id']; ?>, '<?php echo htmlspecialchars(addslashes($stat['stat_label'])); ?>', <?php echo $stat['stat_number']; ?>, '<?php echo htmlspecialchars($stat['stat_icon']); ?>', <?php echo $stat['display_order']; ?>)" class="text-white hover:text-yellow-200">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="?action=toggle_stat&id=<?php echo $stat['id']; ?>" class="text-white hover:text-yellow-200">
                                        <i class="fas fa-toggle-<?php echo $stat['is_active'] ? 'on' : 'off'; ?>"></i>
                                    </a>
                                    <a href="?action=delete_stat&id=<?php echo $stat['id']; ?>" onclick="return confirm('Bu istatistiği silmek istediğinizden emin misiniz?')" class="text-white hover:text-red-200">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="text-4xl font-bold mb-2"><?php echo htmlspecialchars($stat['stat_number']); ?></div>
                            <div class="text-sm opacity-90"><?php echo htmlspecialchars($stat['stat_label']); ?></div>
                            <div class="text-xs mt-2 opacity-75">Sıra: <?php echo $stat['display_order']; ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div id="cta" class="tab-content p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-lg font-semibold">CTA (Çağrı) Yönetimi</h2>
                        <button onclick="openCtaModal()" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">
                            <i class="fas fa-plus mr-2"></i>Yeni CTA Ekle
                        </button>
                    </div>
                    
                    <div class="space-y-4">
                        <?php foreach ($ctas as $cta): ?>
                        <div class="border rounded-lg overflow-hidden <?php echo !$cta['is_active'] ? 'opacity-50' : ''; ?>">
                            <div class="relative h-32" style="background-color: <?php echo htmlspecialchars($cta['cta_background_color'] ?? '#1e40af'); ?>; <?php echo $cta['cta_background_image'] ? 'background-image: url(' . htmlspecialchars($cta['cta_background_image']) . '); background-size: cover; background-position: center;' : ''; ?>">
                                <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                                    <div class="text-center text-white">
                                        <h3 class="text-xl font-bold"><?php echo htmlspecialchars($cta['cta_title']); ?></h3>
                                        <p class="text-sm mt-1"><?php echo htmlspecialchars($cta['cta_subtitle']); ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="p-4">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <?php if ($cta['cta_button_text']): ?>
                                        <span class="inline-block bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded">
                                            Buton: <?php echo htmlspecialchars($cta['cta_button_text']); ?>
                                        </span>
                                        <?php endif; ?>
                                        <?php if ($cta['cta_button_url']): ?>
                                        <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded ml-2">
                                            <?php echo htmlspecialchars($cta['cta_button_url']); ?>
                                        </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex space-x-2">
                                        <button onclick="editCta(<?php echo $cta['id']; ?>, '<?php echo htmlspecialchars(addslashes($cta['cta_title'])); ?>', '<?php echo htmlspecialchars(addslashes($cta['cta_subtitle'])); ?>', '<?php echo htmlspecialchars(addslashes($cta['cta_button_text'])); ?>', '<?php echo htmlspecialchars($cta['cta_button_url']); ?>', '<?php echo htmlspecialchars($cta['cta_background_image']); ?>', '<?php echo htmlspecialchars($cta['cta_background_color']); ?>', <?php echo $cta['display_order']; ?>)" class="text-blue-500 hover:text-blue-700">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="?action=toggle_cta&id=<?php echo $cta['id']; ?>" class="text-yellow-500 hover:text-yellow-700">
                                            <i class="fas fa-toggle-<?php echo $cta['is_active'] ? 'on' : 'off'; ?>"></i>
                                        </a>
                                        <a href="?action=delete_cta&id=<?php echo $cta['id']; ?>" onclick="return confirm('Bu CTA\'yı silmek istediğinizden emin misiniz?')" class="text-red-500 hover:text-red-700">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        
                        <?php if (empty($ctas)): ?>
                        <div class="text-center py-8 text-gray-500">
                            <i class="fas fa-bullhorn text-4xl mb-4"></i>
                            <p>Henüz CTA eklenmemiş. İlk CTA'nızı ekleyin!</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div id="google_reviews" class="tab-content p-6">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h2 class="text-lg font-semibold">Google İşletme Yorumları</h2>
                            <p class="text-gray-600">Google My Business yorumlarınızı ana sayfada gösterin</p>
                        </div>
                    </div>
                    
                    <form method="POST" class="space-y-6">
                        <input type="hidden" name="action" value="save_google_reviews">
                        
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                            <h3 class="text-blue-800 font-semibold mb-2">
                                <i class="fas fa-info-circle mr-2"></i>Kurulum Rehberi
                            </h3>
                            <ol class="text-blue-700 text-sm space-y-1 list-decimal list-inside">
                                <li><strong>Google Cloud Console</strong>'a gidin: <a href="https://console.cloud.google.com" target="_blank" class="underline">console.cloud.google.com</a></li>
                                <li><strong>Places API</strong>'yi etkinleştirin</li>
                                <li><strong>API Key</strong> oluşturun ve kısıtlayın</li>
                                <li><strong>Google My Business</strong>'ta işletmenizin <strong>Place ID</strong>'sini bulun</li>
                                <li>Bilgileri aşağıdaki alanlara girin</li>
                            </ol>
                        </div>
                        
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium mb-2">Google Places API Key</label>
                                <input type="text" name="google_api_key" 
                                       value="<?php echo htmlspecialchars($google_reviews['google_api_key'] ?? ''); ?>" 
                                       class="w-full border rounded-lg px-3 py-2" 
                                       placeholder="AIzaSyB...">
                                <p class="text-xs text-gray-500 mt-1">Google Cloud Console'dan alacağınız API anahtarı</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium mb-2">Google Place ID</label>
                                <input type="text" name="google_place_id" 
                                       value="<?php echo htmlspecialchars($google_reviews['google_place_id'] ?? ''); ?>" 
                                       class="w-full border rounded-lg px-3 py-2" 
                                       placeholder="ChIJ...">
                                <p class="text-xs text-gray-500 mt-1">İşletmenizin Google Place ID'si</p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium mb-2">Bölüm Başlığı</label>
                                <input type="text" name="reviews_title" 
                                       value="<?php echo htmlspecialchars($google_reviews['reviews_title'] ?? 'Müşteri Yorumları'); ?>" 
                                       class="w-full border rounded-lg px-3 py-2">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium mb-2">Alt Başlık</label>
                                <input type="text" name="reviews_subtitle" 
                                       value="<?php echo htmlspecialchars($google_reviews['reviews_subtitle'] ?? 'Misafirlerimizin deneyimleri'); ?>" 
                                       class="w-full border rounded-lg px-3 py-2">
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium mb-2">Gösterilecek Yorum Sayısı</label>
                                <select name="reviews_count" class="w-full border rounded-lg px-3 py-2">
                                    <option value="3" <?php echo ($google_reviews['reviews_count'] ?? 5) == 3 ? 'selected' : ''; ?>>3 Yorum</option>
                                    <option value="5" <?php echo ($google_reviews['reviews_count'] ?? 5) == 5 ? 'selected' : ''; ?>>5 Yorum</option>
                                    <option value="8" <?php echo ($google_reviews['reviews_count'] ?? 5) == 8 ? 'selected' : ''; ?>>8 Yorum</option>
                                    <option value="10" <?php echo ($google_reviews['reviews_count'] ?? 5) == 10 ? 'selected' : ''; ?>>10 Yorum</option>
                                </select>
                            </div>
                            
                            <div class="flex items-center">
                                <label class="flex items-center">
                                    <input type="checkbox" name="reviews_display" value="1" 
                                           <?php echo !empty($google_reviews['reviews_display']) ? 'checked' : ''; ?>
                                           class="mr-2">
                                    <span class="text-sm font-medium">Ana sayfada Google yorumlarını göster</span>
                                </label>
                            </div>
                        </div>
                        
                        <?php if (!empty($google_reviews['google_place_id']) && !empty($google_reviews['google_api_key'])): ?>
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <h3 class="text-green-800 font-semibold mb-2">
                                <i class="fas fa-check-circle mr-2"></i>Bağlantı Durumu
                            </h3>
                            <p class="text-green-700 text-sm">Google API ayarları yapılandırılmış. Yorumlar ana sayfada görüntülenecek.</p>
                        </div>
                        <?php else: ?>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h3 class="text-yellow-800 font-semibold mb-2">
                                <i class="fas fa-exclamation-triangle mr-2"></i>Ayar Gerekli
                            </h3>
                            <p class="text-yellow-700 text-sm">Google yorumlarını göstermek için API Key ve Place ID gereklidir.</p>
                        </div>
                        <?php endif; ?>
                        
                        <div class="flex justify-end">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg">
                                <i class="fas fa-save mr-2"></i>Ayarları Kaydet
                            </button>
                        </div>
                    </form>
                    
                    <?php if (!empty($google_reviews['google_place_id'])): ?>
                    <div class="mt-8 pt-6 border-t">
                        <h3 class="text-lg font-semibold mb-4">Önizleme</h3>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-gray-600 text-sm mb-4">Google yorumları burada görüntülenecek...</p>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                <?php for($i = 1; $i <= ($google_reviews['reviews_count'] ?? 5); $i++): ?>
                                <div class="bg-white rounded-lg p-4 border">
                                    <div class="flex items-center mb-2">
                                        <div class="w-8 h-8 bg-gray-300 rounded-full mr-3"></div>
                                        <div>
                                            <div class="h-3 bg-gray-300 rounded mb-1" style="width: 80px;"></div>
                                            <div class="flex text-yellow-400">
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="h-3 bg-gray-300 rounded mb-1"></div>
                                    <div class="h-3 bg-gray-300 rounded mb-1" style="width: 90%;"></div>
                                    <div class="h-3 bg-gray-300 rounded" style="width: 70%;"></div>
                                </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <div id="seo" class="tab-content p-6">
                    <h2 class="text-lg font-semibold mb-4">SEO Ayarları</h2>
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                        <div class="flex items-center">
                            <i class="fas fa-info-circle text-blue-500 mr-3"></i>
                            <div>
                                <h3 class="font-semibold text-blue-800">SEO Yönetimi</h3>
                                <p class="text-blue-600">Detaylı SEO ayarları için ayrı SEO yönetim sayfasını kullanın.</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex space-x-4">
                        <a href="seo-settings.php" class="bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600 transition duration-200">
                            <i class="fas fa-search mr-2"></i>SEO Ayarları Sayfasına Git
                        </a>
                        <a href="seo-settings.php?page=anasayfa" class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 transition duration-200">
                            <i class="fas fa-home mr-2"></i>Ana Sayfa SEO Ayarları
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slider Modal -->
    <div id="sliderModal" class="modal fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow-xl max-w-4xl w-full mx-4 max-h-screen overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold">Slider Ekle/Düzenle</h3>
                <button onclick="closeSliderModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="sliderForm" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add_slider">
                <input type="hidden" name="id" id="slider_id">
                
                <!-- Dil Sekmeleri -->
                <div class="mb-6">
                    <?php echo renderLanguageTabs($activeLanguages, 'slider'); ?>
                    </div>
                
                <!-- Çok Dilli Başlık -->
                <div class="mb-4">
                    <?php echo renderMultilangInput('title', 'Başlık', $activeLanguages, [], false, 'Hoş Geldiniz / Welcome / Willkommen'); ?>
                    </div>
                
                <!-- Çok Dilli Alt Başlık -->
                <div class="mb-4">
                    <?php echo renderMultilangInput('subtitle', 'Alt Başlık', $activeLanguages, [], false, 'Lüks Konaklama / Luxury Stay'); ?>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Resim Yükle</label>
                    <input type="file" name="image_file" id="slider_image_file" accept="image/*" class="w-full border rounded-lg px-3 py-2" onchange="previewSliderImage()">
                    <p class="text-xs text-gray-500 mt-1">Desteklenen formatlar: JPG, PNG, GIF, WEBP (Max: 50MB)</p>
                    <p class="text-xs text-blue-600 mt-1"><strong>Orijinal Koruma:</strong> Resim 1920x800 kanvas üzerine yerleştirilir, orijinal kalitesi korunur, hiçbir efekt uygulanmaz. Boşluklar temiz arka plan ile doldurulur.</p>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Veya Resim URL</label>
                    <input type="url" name="image_url" id="slider_image_url" class="w-full border rounded-lg px-3 py-2" placeholder="https://example.com/image.jpg">
                </div>
                
                <div id="slider_image_preview" class="mb-4" style="display: none;">
                    <label class="block text-sm font-medium mb-2">Önizleme</label>
                    <img id="preview_image" class="max-w-full h-32 object-cover rounded border">
                </div>
                
                <!-- Çok Dilli Buton Metni -->
                <div class="mb-4">
                    <?php echo renderMultilangInput('button_text', 'Buton Metni', $activeLanguages, [], false, 'Rezervasyon Yap / Book Now'); ?>
                    </div>
                
                <!-- Buton URL (Tek, dil bağımsız) -->
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Buton URL (Tüm diller için aynı)</label>
                        <input type="url" name="button_url" id="slider_button_url" class="w-full border rounded-lg px-3 py-2" placeholder="https://example.com/rezervasyon">
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">Sıralama</label>
                    <input type="number" name="display_order" id="slider_display_order" class="w-full border rounded-lg px-3 py-2" value="0">
                </div>
                
                <div class="flex justify-end space-x-4">
                    <button type="button" onclick="closeSliderModal()" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">İptal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">Kaydet</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Section Modal -->
    <div id="sectionModal" class="modal fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow-xl max-w-4xl w-full mx-4 max-h-screen overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold">Bölüm Ekle/Düzenle <span class="text-sm text-blue-600">(Çok Dilli)</span></h3>
                <button onclick="closeSectionModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="sectionForm" method="POST" enctype="multipart/form-data" onsubmit="return saveSectionForm()">
                <input type="hidden" name="action" value="add_section">
                <input type="hidden" name="id" id="section_id">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium mb-2">Bölüm Türü</label>
                        <select name="section_type" id="section_type" class="w-full border rounded-lg px-3 py-2" required onchange="handleSectionTypeChange()">
                            <option value="">Seçiniz</option>
                            <option value="about">Hakkımızda</option>
                            <option value="rooms_preview">Odalarımız (Otomatik Oda Listesi)</option>
                            <option value="features">Özelliklerimiz</option>
                            <option value="hizmetler">Hizmetler</option>
                            <option value="aktivite">Aktiviteler</option>
                            <option value="galeri">Galeri</option>
                            <option value="testt">Test Sayfası</option>
                            <option value="iletisim">İletişim</option>
                            <option value="custom">Özel Bölüm</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2">Sıralama</label>
                        <input type="number" name="display_order" id="section_display_order" class="w-full border rounded-lg px-3 py-2" value="0">
                    </div>
                </div>
                
                <!-- Başlık -->
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Başlık</label>
                    <input type="text" name="section_title" id="section_title" class="w-full border rounded-lg px-3 py-2" placeholder="Otelimiz">
                </div>
                
                <!-- Alt Başlık -->
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Alt Başlık</label>
                    <input type="text" name="section_subtitle" id="section_subtitle" class="w-full border rounded-lg px-3 py-2" placeholder="Konforun ve lüksün buluştuğu yer">
                </div>
                
                <!-- İçerik (Zengin Metin) -->
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">İçerik (Zengin Metin - HTML)</label>
                    <textarea name="section_content" id="section_content" class="tinymce-editor" rows="10"></textarea>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Resim Yükle</label>
                    <input type="file" name="section_image_file" id="section_image_file" accept="image/*" class="w-full border rounded-lg px-3 py-2" onchange="previewSectionImage()">
                    <p class="text-xs text-gray-500 mt-1">Desteklenen formatlar: JPG, PNG, GIF, WEBP (Max: 50MB) - Otomatik olarak 800x600 boyutuna optimize edilir</p>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Veya Resim URL</label>
                    <input type="url" name="section_image" id="section_image" class="w-full border rounded-lg px-3 py-2" placeholder="https://example.com/image.jpg">
                </div>
                
                <div id="section_image_preview" class="mb-4" style="display: none;">
                    <img id="section_preview_image" class="preview-image rounded border">
                </div>
                
                <div class="flex justify-end space-x-4">
                    <button type="button" onclick="closeSectionModal()" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">İptal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">Kaydet</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Feature Modal -->
    <div id="featureModal" class="modal fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow-xl max-w-2xl w-full mx-4 max-h-screen overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold">Özellik Ekle/Düzenle</h3>
                <button onclick="closeFeatureModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="featureForm" method="POST">
                <input type="hidden" name="action" value="add_feature">
                <input type="hidden" name="id" id="feature_id">
                
                <!-- Dil Sekmeleri -->
                <div class="mb-6">
                    <?php echo renderLanguageTabs($activeLanguages, 'feature'); ?>
                </div>
                
                <!-- Çok Dilli Başlık -->
                <div class="mb-4">
                    <?php echo renderMultilangInput('title', 'Başlık', $activeLanguages, [], false, 'Ücretsiz WiFi / Free WiFi'); ?>
                </div>
                
                <!-- Çok Dilli Açıklama -->
                <div class="mb-4">
                    <?php echo renderMultilangInput('description', 'Açıklama', $activeLanguages, [], true, 'Tüm otel genelinde hızlı internet'); ?>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium mb-2">İkon (FontAwesome)</label>
                        <input type="text" name="icon" id="feature_icon" class="w-full border rounded-lg px-3 py-2" placeholder="fa-star">
                        <p class="text-xs text-gray-500 mt-1">Örnek: fa-star, fa-wifi, fa-car</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2">Sıralama</label>
                        <input type="number" name="display_order" id="feature_display_order" class="w-full border rounded-lg px-3 py-2" value="0">
                    </div>
                </div>
                
                <div class="flex justify-end space-x-4">
                    <button type="button" onclick="closeFeatureModal()" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">İptal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">Kaydet</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Stat Modal -->
    <div id="statModal" class="modal fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow-xl max-w-3xl w-full mx-4 max-h-screen overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold">İstatistik Ekle/Düzenle <span class="text-sm text-blue-600">(Çok Dilli)</span></h3>
                <button onclick="closeStatModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form id="statForm" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" id="stat_action" value="add_stat">
                <input type="hidden" name="id" id="stat_id" value="">
                
                <!-- Dil Bağımsız Alanlar -->
                <div class="bg-gray-50 p-4 rounded mb-6">
                    <h4 class="font-semibold mb-4 text-gray-700">Genel Bilgiler</h4>
                    
                    <div class="mb-4">
                        <label class="block mb-2 font-semibold">İstatistik Sayısı:</label>
                        <input type="number" name="stat_number" id="stat_number" class="w-full border rounded p-2" min="0" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block mb-2 font-semibold">İkon (FontAwesome):</label>
                        <div class="flex items-center gap-4">
                            <input type="text" name="stat_icon" id="stat_icon" class="flex-1 border rounded p-2" placeholder="fa-chart-bar" value="fa-chart-bar">
                            <div class="text-3xl text-blue-600">
                                <i id="stat_icon_preview" class="fas fa-chart-bar"></i>
                            </div>
                        </div>
                        <small class="text-gray-600">Örnek: fa-users, fa-bed, fa-star, fa-trophy</small>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block mb-2 font-semibold">Görüntülenme Sırası:</label>
                        <input type="number" name="display_order" id="stat_display_order" class="w-full border rounded p-2" value="0" min="0">
                    </div>
                </div>
                
                <!-- Çok Dilli Alanlar - TABS -->
                <div class="multilang-tabs-container">
                    <div class="multilang-tabs border-b mb-4">
                        <?php foreach ($activeLanguages as $index => $lang): ?>
                        <button type="button" 
                                class="multilang-tab px-4 py-2 <?php echo $index === 0 ? 'active' : ''; ?>" 
                                data-lang="<?php echo $lang['code']; ?>">
                            <?php echo $lang['flag']; ?> <?php echo htmlspecialchars($lang['name']); ?>
                        </button>
                        <?php endforeach; ?>
                    </div>
                    
                    <?php foreach ($activeLanguages as $index => $lang): ?>
                    <div class="multilang-content <?php echo $index === 0 ? 'active' : ''; ?>" data-lang="<?php echo $lang['code']; ?>">
                        <div class="mb-4">
                            <label class="block mb-2 font-semibold">İstatistik Etiketi (<?php echo $lang['name']; ?>):</label>
                            <input type="text" 
                                   name="stat_label_<?php echo $lang['code']; ?>" 
                                   id="stat_label_<?php echo $lang['code']; ?>" 
                                   class="w-full border rounded p-2" 
                                   placeholder="ör: Mutlu Misafir, Happy Guests">
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="flex justify-end space-x-4 mt-6">
                    <button type="button" onclick="closeStatModal()" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg">
                        İptal
                    </button>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg">
                        <i class="fas fa-save mr-2"></i>Kaydet
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- CTA Modal -->
    <div id="ctaModal" class="modal fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow-xl max-w-4xl w-full mx-4 max-h-screen overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold">CTA Ekle/Düzenle <span class="text-sm text-blue-600">(Çok Dilli)</span></h3>
                <button onclick="closeCtaModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="ctaForm" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add_cta">
                <input type="hidden" name="id" id="cta_id">
                
                <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Sıralama</label>
                        <input type="number" name="display_order" id="cta_display_order" class="w-full border rounded-lg px-3 py-2" value="0">
                    </div>
                
                <!-- Dil Sekmeleri -->
                <div class="mb-6">
                    <?php echo renderLanguageTabs($activeLanguages, 'cta'); ?>
                </div>
                
                <!-- Çok Dilli Başlık -->
                <div class="mb-4">
                    <?php echo renderMultilangInput('cta_title', 'Başlık', $activeLanguages, [], false, 'Hemen Rezervasyon Yapın / Book Now'); ?>
                </div>
                
                <!-- Çok Dilli Alt Başlık -->
                <div class="mb-4">
                    <?php echo renderMultilangInput('cta_subtitle', 'Alt Başlık', $activeLanguages, [], false, 'En İyi Fiyat Garantisi / Best Price Guarantee'); ?>
                    </div>
                
                <!-- Çok Dilli Buton Metni -->
                <div class="mb-4">
                    <?php echo renderMultilangInput('cta_button_text', 'Buton Metni', $activeLanguages, [], false, 'Rezervasyon Yap / Book Now'); ?>
                    </div>
                
                <!-- Buton URL (Tek, dil bağımsız) -->
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Buton URL (Tüm diller için aynı)</label>
                    <input type="url" name="cta_button_url" id="cta_button_url" class="w-full border rounded-lg px-3 py-2" placeholder="/rezervasyon">
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Arka Plan Rengi</label>
                    <div class="flex items-center space-x-4">
                        <input type="color" name="cta_background_color" id="cta_background_color" class="h-10 w-16 border rounded" value="#1e40af">
                        <input type="text" id="cta_color_text" class="flex-1 border rounded-lg px-3 py-2" value="#1e40af" onchange="document.getElementById('cta_background_color').value = this.value">
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Arka Plan Resmi Yükle</label>
                    <input type="file" name="cta_background_file" id="cta_background_file" accept="image/*" class="w-full border rounded-lg px-3 py-2" onchange="previewCtaImage()">
                    <p class="text-xs text-gray-500 mt-1">Desteklenen formatlar: JPG, PNG, GIF, WEBP (Max: 50MB) - Otomatik olarak 1600x900 boyutuna optimize edilir</p>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Veya Arka Plan Resim URL</label>
                    <input type="url" name="cta_background_image" id="cta_background_image" class="w-full border rounded-lg px-3 py-2" placeholder="https://example.com/background.jpg">
                </div>
                
                <div id="cta_image_preview" class="mb-4" style="display: none;">
                    <label class="block text-sm font-medium mb-2">Önizleme</label>
                    <div class="relative h-32 rounded border overflow-hidden">
                        <img id="cta_preview_image" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                            <div class="text-center text-white">
                                <h3 class="text-lg font-bold">Başlık Önizlemesi</h3>
                                <p class="text-sm">Alt başlık önizlemesi</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-4">
                    <button type="button" onclick="closeCtaModal()" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">İptal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">Kaydet</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Event listeners ve DOMContentLoaded işleyicileri
        document.addEventListener('DOMContentLoaded', function() {
            // Section düzenleme butonları için event listener
            document.querySelectorAll('.edit-section-btn').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const type = this.getAttribute('data-type');
                    const title = this.getAttribute('data-title');
                    const subtitle = this.getAttribute('data-subtitle');
                    const content = this.getAttribute('data-content');
                    const image = this.getAttribute('data-image');
                    const order = this.getAttribute('data-order');
                    
                    editSection(id, type, title, subtitle, content, image, order);
                });
            });
            
            // Stat icon input change event
            const statIconInput = document.getElementById('stat_icon');
            if (statIconInput) {
                statIconInput.addEventListener('input', updateStatIconPreview);
            }
            
            // CTA color input sync
            const ctaBgColor = document.getElementById('cta_background_color');
            if (ctaBgColor) {
                ctaBgColor.addEventListener('change', function() {
                    document.getElementById('cta_color_text').value = this.value;
                });
            }
        });
    </script>
    
    <!-- Dil Sekmesi JavaScript -->
    <?php echo renderLanguageTabsScript(); ?>
</body>
</html>