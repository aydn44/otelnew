<?php
// admin/page_actions.php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../lib/PageRepository.php';
require_once __DIR__ . '/../helpers/security.php';

header('Content-Type: application/json');

$pdo = $GLOBALS['pdo'];
$pageRepo = new App\Lib\PageRepository($pdo);
$response = ['success' => false, 'message' => 'Geçersiz işlem veya istek metodu.'];

// Sabit sayfalar listesi (silinemeyen, slug'ı değiştirilemeyen)
$protected_slugs = ['anasayfa', 'homepage', 'iletisim', 'contact'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? null;
    $pageId = (int)($_POST['page_id'] ?? 0); 
    $token = $_POST['token'] ?? '';

    // CSRF token doğrulaması (sadece AJAX işlemleri için)
    if (!in_array($action, ['update_content', 'create_page_via_form'])) {
        if (!validate_csrf_token($token)) {
            $response['message'] = 'Güvenlik hatası: Geçersiz CSRF token.';
            echo json_encode($response);
            exit;
        }
        unset($_SESSION['csrf_token']);
    }

    // Page ID kontrolü
    if ($pageId <= 0 && $action !== 'create_page_via_form' && $action !== 'create_page') {
        $response['message'] = 'Geçersiz sayfa ID.';
        echo json_encode($response);
        exit;
    }

    try {
        switch ($action) {
            case 'update_status':
                $status = (int)($_POST['status'] ?? 0);
                $page_data = $pageRepo->getPageById($pageId);
                if ($page_data) {
                    $page_data['is_published'] = $status;
                    if ($pageRepo->updatePage($pageId, [
                        'slug' => $page_data['slug'],
                        'is_published' => $page_data['is_published'],
                        'sort_order' => $page_data['sort_order'],
                        'background_type' => $page_data['background_type'],
                        'background_value' => $page_data['background_value'],
                        'title' => $page_data['title'],
                        'content' => $page_data['content']
                    ])) {
                        $response['success'] = true;
                        $response['message'] = 'Sayfa durumu başarıyla güncellendi.';
                    } else {
                        $response['message'] = 'Sayfa durumu güncellenirken hata oluştu.';
                    }
                } else {
                    $response['message'] = 'Sayfa bulunamadı.';
                }
                break;

            case 'update_order':
                $sort_order = (int)($_POST['sort_order'] ?? 0);
                $page_data = $pageRepo->getPageById($pageId);
                if ($page_data) {
                    $page_data['sort_order'] = $sort_order;
                     if ($pageRepo->updatePage($pageId, [
                        'slug' => $page_data['slug'],
                        'is_published' => $page_data['is_published'],
                        'sort_order' => $page_data['sort_order'],
                        'background_type' => $page_data['background_type'],
                        'background_value' => $page_data['background_value'],
                        'title' => $page_data['title'],
                        'content' => $page_data['content']
                    ])) {
                        $response['success'] = true;
                        $response['message'] = 'Sayfa sıralaması başarıyla güncellendi.';
                    } else {
                        $response['message'] = 'Sayfa sıralaması güncellenirken hata oluştu.';
                    }
                } else {
                    $response['message'] = 'Sayfa bulunamadı.';
                }
                break;

            case 'delete_page':
                // ⭐ KORUMA: Sabit sayfa kontrolü
                $page = $pageRepo->getPageById($pageId);
                if ($page && in_array($page['slug'], $protected_slugs)) {
                    $response['message'] = 'Bu sayfa sistem sayfasıdır ve silinemez!';
                    echo json_encode($response);
                    exit;
                }
                
                if ($pageRepo->deletePage($pageId)) {
                    $response['success'] = true;
                    $response['message'] = 'Sayfa başarıyla silindi.';
                } else {
                    $response['message'] = 'Sayfa silinirken hata oluştu.';
                }
                break;

            case 'update_content':
                // Mevcut sayfa bilgisini al
                $page_data = $pageRepo->getPageById($pageId);
                if ($page_data) {
                    // Slug kontrolü
                    $slug = $_POST['slug'] ?? $page_data['slug'];
                    $slug = preg_replace('/[^a-z0-9\-]/', '', strtolower($slug));
                    
                    // ⭐ KORUMA: Sabit sayfa slug kontrolü
                    if (in_array($page_data['slug'], $protected_slugs)) {
                        $slug = $page_data['slug']; // Slug'ı eski haline zorla
                    }
                    
                    // Çok dilli çevirileri topla
                    $translations = [];
                    if (isset($_POST['title']) && is_array($_POST['title'])) {
                        foreach ($_POST['title'] as $langCode => $title) {
                            $content = $_POST['content'][$langCode] ?? '';
                            if (!empty($title)) {
                                $translations[$langCode] = [
                                    'title' => $title,
                                    'content' => $content
                                ];
                            }
                        }
                    }
                    
                    $data_for_update = [
                        'slug' => $slug,
                        'is_published' => (int)($_POST['is_published'] ?? 0),
                        'is_in_menu' => (int)($_POST['is_in_menu'] ?? 0),
                        'menu_order' => (int)($_POST['menu_order'] ?? 0),
                        'background_type' => $_POST['background_type'] ?? 'none',
                        'background_value' => $_POST['background_value'] ?? '',
                        'translations' => $translations
                    ];
                    
                    if (empty($translations) || !isset($translations['tr']) || empty($translations['tr']['title'])) {
                        $_SESSION['error_message'] = "En az Türkçe başlık girmelisiniz.";
                    } elseif ($pageRepo->updatePage($pageId, $data_for_update)) {
                        $_SESSION['success_message'] = "Sayfa başarıyla güncellendi.";
                    } else {
                        $_SESSION['error_message'] = "Sayfa güncellenirken hata oluştu.";
                    }
                } else {
                    $_SESSION['error_message'] = "Sayfa bulunamadı.";
                }
                header('Location: page-management.php');
                exit;
                break;

            case 'create_page_via_form':
                $slug = $_POST['slug'] ?? '';
                $slug = preg_replace('/[^a-z0-9\-]/', '', strtolower($slug));
                
                // Çok dilli çevirileri topla
                $translations = [];
                if (isset($_POST['title']) && is_array($_POST['title'])) {
                    foreach ($_POST['title'] as $langCode => $title) {
                        $content = $_POST['content'][$langCode] ?? '';
                        if (!empty($title)) {
                            $translations[$langCode] = [
                                'title' => $title,
                                'content' => $content
                            ];
                        }
                    }
                }
                
                $data_for_create = [
                    'slug' => $slug,
                    'is_published' => (int)($_POST['is_published'] ?? 0),
                    'is_in_menu' => (int)($_POST['is_in_menu'] ?? 0),
                    'menu_order' => (int)($_POST['menu_order'] ?? 0),
                    'background_type' => $_POST['background_type'] ?? 'none',
                    'background_value' => $_POST['background_value'] ?? '',
                    'translations' => $translations
                ];
                
                if (empty($data_for_create['slug'])) {
                    $_SESSION['error_message'] = "Sayfa URL'si (slug) boş bırakılamaz.";
                } elseif (empty($translations) || !isset($translations['tr']) || empty($translations['tr']['title'])) {
                    $_SESSION['error_message'] = "En az Türkçe başlık girmelisiniz.";
                } elseif ($pageRepo->createPage($data_for_create)) {
                    $_SESSION['success_message'] = "Yeni sayfa başarıyla oluşturuldu.";
                } else {
                    $_SESSION['error_message'] = "Yeni sayfa oluşturulurken hata oluştu.";
                }
                header('Location: page-management.php');
                exit;
                break;

            default:
                $response['message'] = 'Bilinmeyen işlem.';
                break;
        }
    } catch (\Exception $e) {
        $response['message'] = 'Sunucu hatası: ' . $e->getMessage();
        error_log('page_actions.php hatası: ' . $e->getMessage());
        
        if (in_array($action, ['update_content', 'create_page_via_form'])) {
            $_SESSION['error_message'] = $e->getMessage();
            if ($action === 'update_content' && $pageId) {
                header('Location: page_form.php?id=' . $pageId);
            } else {
                header('Location: page-management.php');
            }
            exit;
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'delete') {
    // GET ile silme işlemi
    $pageId = (int)($_GET['id'] ?? 0);
    
    if ($pageId > 0) {
        // ⭐ KORUMA: Sabit sayfa kontrolü
        $page = $pageRepo->getPageById($pageId);
        if ($page && in_array($page['slug'], $protected_slugs)) {
            $_SESSION['error_message'] = 'Bu sayfa sistem sayfasıdır ve silinemez!';
            header('Location: page-management.php');
            exit;
        }
        
        if ($pageRepo->deletePage($pageId)) {
            $_SESSION['success_message'] = 'Sayfa başarıyla silindi.';
        } else {
            $_SESSION['error_message'] = 'Sayfa silinirken hata oluştu.';
        }
    }
    
    header('Location: page-management.php');
    exit;
} else {
    $response['message'] = 'Geçersiz istek metodu.';
}

if (!in_array($action ?? '', ['update_content', 'create_page_via_form'])) {
    echo json_encode($response);
}
exit;
?>