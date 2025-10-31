<?php
// admin/save-slider.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? null;
    $title = $_POST['title'];
    $subtitle = $_POST['subtitle'] ?? '';
    $button_text = $_POST['button_text'] ?? '';
    $button_url = $_POST['button_url'] ?? '';
    $display_order = $_POST['display_order'] ?? 0;
    
    // Görsel yükleme
    $image_url = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_dir = '../uploads/slider/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $filename = time() . '_' . basename($_FILES['image']['name']);
        $target_file = $upload_dir . $filename;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_url = '/uploads/slider/' . $filename;
        }
    }
    
    if ($id) {
        // Güncelleme
        if ($image_url) {
            $stmt = $db->prepare("UPDATE homepage_sliders SET title = ?, subtitle = ?, image_url = ?, button_text = ?, button_url = ?, display_order = ? WHERE id = ?");
            $stmt->execute([$title, $subtitle, $image_url, $button_text, $button_url, $display_order, $id]);
        } else {
            $stmt = $db->prepare("UPDATE homepage_sliders SET title = ?, subtitle = ?, button_text = ?, button_url = ?, display_order = ? WHERE id = ?");
            $stmt->execute([$title, $subtitle, $button_text, $button_url, $display_order, $id]);
        }
    } else {
        // Yeni ekleme
        $stmt = $db->prepare("INSERT INTO homepage_sliders (title, subtitle, image_url, button_text, button_url, display_order) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $subtitle, $image_url, $button_text, $button_url, $display_order]);
    }
    
    header('Location: homepage-management.php?message=saved');
    exit();
}
?>

<?php
// admin/save-section.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? null;
    $section_key = $_POST['section_key'];
    $section_title = $_POST['section_title'];
    $section_subtitle = $_POST['section_subtitle'] ?? '';
    $section_content = $_POST['section_content'] ?? '';
    $section_image = $_POST['section_image'] ?? '';
    $section_type = $_POST['section_type'] ?? 'custom';
    $display_order = $_POST['display_order'] ?? 0;
    
    if ($id) {
        // Güncelleme
        $stmt = $db->prepare("UPDATE homepage_sections SET section_key = ?, section_title = ?, section_subtitle = ?, section_content = ?, section_image = ?, section_type = ?, display_order = ? WHERE id = ?");
        $stmt->execute([$section_key, $section_title, $section_subtitle, $section_content, $section_image, $section_type, $display_order, $id]);
    } else {
        // Yeni ekleme
        $stmt = $db->prepare("INSERT INTO homepage_sections (section_key, section_title, section_subtitle, section_content, section_image, section_type, display_order) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$section_key, $section_title, $section_subtitle, $section_content, $section_image, $section_type, $display_order]);
    }
    
    header('Location: homepage-management.php?message=saved#sections');
    exit();
}
?>

<?php
// admin/update-homepage-seo.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $meta_title = $_POST['meta_title'] ?? '';
    $meta_description = $_POST['meta_description'] ?? '';
    $meta_keywords = $_POST['meta_keywords'] ?? '';
    $og_title = $_POST['og_title'] ?? '';
    $og_description = $_POST['og_description'] ?? '';
    $og_image = $_POST['og_image'] ?? '';
    
    // Mevcut kayıt var mı kontrol et
    $check = $db->query("SELECT id FROM homepage_seo LIMIT 1")->fetch();
    
    if ($check) {
        // Güncelleme
        $stmt = $db->prepare("UPDATE homepage_seo SET meta_title = ?, meta_description = ?, meta_keywords = ?, og_title = ?, og_description = ?, og_image = ? WHERE id = ?");
        $stmt->execute([$meta_title, $meta_description, $meta_keywords, $og_title, $og_description, $og_image, $check['id']]);
    } else {
        // Yeni ekleme
        $stmt = $db->prepare("INSERT INTO homepage_seo (meta_title, meta_description, meta_keywords, og_title, og_description, og_image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$meta_title, $meta_description, $meta_keywords, $og_title, $og_description, $og_image]);
    }
    
    header('Location: homepage-management.php?message=seo_saved#seo');
    exit();
}
?>

<?php
// admin/get-slider.php - AJAX için
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die(json_encode(['error' => 'Unauthorized']));
}

require_once '../config.php';

$id = $_GET['id'] ?? 0;
$stmt = $db->prepare("SELECT * FROM homepage_sliders WHERE id = ?");
$stmt->execute([$id]);
$slider = $stmt->fetch(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($slider);
?>

<?php
// admin/get-section.php - AJAX için
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die(json_encode(['error' => 'Unauthorized']));
}

require_once '../config.php';

$id = $_GET['id'] ?? 0;
$stmt = $db->prepare("SELECT * FROM homepage_sections WHERE id = ?");
$stmt->execute([$id]);
$section = $stmt->fetch(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($section);
?>