<?php
// PHP Built-in Server Router for Clean URLs
$request_uri = $_SERVER['REQUEST_URI'];
$path = parse_url($request_uri, PHP_URL_PATH);
$query = parse_url($request_uri, PHP_URL_QUERY);

// Remove leading slash
$path = ltrim($path, '/');

// Admin paneli için özel yönlendirme
if (strpos($path, 'admin') === 0) {
    // Admin klasörü içindeki dosyalara doğrudan erişim
    return false; // Let PHP serve the file directly
}

// Handle clean URLs
switch ($path) {
    case '':
    case 'anasayfa':
        $_GET['page'] = 'anasayfa';
        include 'index.php';
        break;
        
    case 'hakkimizda':
    case 'hakkı':
    case 'hakkimda':
        $_GET['page'] = 'hakkimizda';
        include 'index.php';
        break;
        
    case 'hizmetler':
        $_GET['page'] = 'hizmetler';
        include 'index.php';
        break;
        
    case 'galeri':
        $_GET['page'] = 'galeri';
        include 'index.php';
        break;
        
    case 'etkinlikler':
        $_GET['page'] = 'etkinlikler';
        include 'index.php';
        break;
        
    case 'iletisim':
        $_GET['page'] = 'iletisim';
        include 'index.php';
        break;
        
    case 'rezervasyon':
        include 'rezervasyon.php';
        break;
        
    default:
        // Check if file exists
        if (file_exists($path)) {
            return false; // Let PHP serve the file
        }
        
        // Check if PHP file exists
        if (file_exists($path . '.php')) {
            include $path . '.php';
            break;
        }
        
        // 404 Not Found
        http_response_code(404);
        include 'pages/404.php';
        break;
}
?>