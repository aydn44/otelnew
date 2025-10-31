<?php
// google-reviews-api.php - Google Reviews API Endpoint
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

// Rate limiting için basit önlem
session_start();
$rate_limit_key = 'google_reviews_last_call';
$rate_limit_duration = 300; // 5 dakika

if (isset($_SESSION[$rate_limit_key]) && (time() - $_SESSION[$rate_limit_key]) < $rate_limit_duration) {
    http_response_code(429);
    echo json_encode(['success' => false, 'error' => 'Rate limit exceeded']);
    exit;
}

try {
    require_once __DIR__ . '/config.php';
    
    $pdo = $GLOBALS['pdo'];
    $place_id = $_GET['place_id'] ?? '';
    $count = min((int)($_GET['count'] ?? 5), 10); // Max 10 yorum
    $language = $_GET['language'] ?? 'tr'; // Dil parametresi (tr, en, de, ru, ar, it, fr)
    
    if (empty($place_id)) {
        throw new Exception('Place ID gerekli');
    }
    
    // Google Reviews ayarlarını veritabanından al
    $stmt = $pdo->prepare("SELECT * FROM google_reviews_settings WHERE reviews_display = 1 LIMIT 1");
    $stmt->execute();
    $settings = $stmt->fetch();
    
    if (!$settings || empty($settings['google_api_key'])) {
        throw new Exception('Google API ayarları bulunamadı');
    }
    
    // Cache kontrolü (30 dakika) - DİL BAZLI CACHE
    $cache_file = __DIR__ . '/cache/google_reviews_' . md5($place_id . '_' . $language) . '.json';
    $cache_duration = 1800; // 30 dakika
    
    if (file_exists($cache_file) && (time() - filemtime($cache_file)) < $cache_duration) {
        $cached_data = json_decode(file_get_contents($cache_file), true);
        if ($cached_data) {
            echo json_encode($cached_data);
            exit;
        }
    }
    
    // Google Places API çağrısı - DİNAMİK DİL
    // Google API'nin language parametresi ile o dilde yazılmış yorumlar önceliklenir
    $api_url = "https://maps.googleapis.com/maps/api/place/details/json?" . http_build_query([
        'place_id' => $place_id,
        'fields' => 'reviews,rating,user_ratings_total,name',
        'key' => $settings['google_api_key'],
        'language' => $language // Dinamik dil: tr, en, de, ru, ar, it, fr
    ]);
    
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'timeout' => 10,
            'user_agent' => 'Mozilla/5.0 (compatible; GoogleReviewsFetcher/1.0)'
        ]
    ]);
    
    $response = file_get_contents($api_url, false, $context);
    
    if ($response === false) {
        throw new Exception('Google API çağrısı başarısız');
    }
    
    $data = json_decode($response, true);
    
    if ($data['status'] !== 'OK') {
        throw new Exception('Google API hatası: ' . ($data['error_message'] ?? $data['status']));
    }
    
    $result = $data['result'];
    $reviews = array_slice($result['reviews'] ?? [], 0, $count);
    
    // Yorumları temizle ve formatla
    $formatted_reviews = [];
    foreach ($reviews as $review) {
        $formatted_reviews[] = [
            'author_name' => htmlspecialchars($review['author_name'] ?? 'Anonim'),
            'rating' => (int)($review['rating'] ?? 5),
            'text' => htmlspecialchars($review['text'] ?? ''),
            'time' => $review['time'] ?? time(),
            'profile_photo_url' => $review['profile_photo_url'] ?? ''
        ];
    }
    
    $response_data = [
        'success' => true,
        'reviews' => $formatted_reviews,
        'rating' => round($result['rating'] ?? 5, 1),
        'total_reviews' => $result['user_ratings_total'] ?? 0,
        'business_name' => $result['name'] ?? ''
    ];
    
    // Cache'e kaydet
    if (!file_exists(__DIR__ . '/cache')) {
        mkdir(__DIR__ . '/cache', 0755, true);
    }
    file_put_contents($cache_file, json_encode($response_data));
    
    // Rate limiting kayıt
    $_SESSION[$rate_limit_key] = time();
    
    echo json_encode($response_data);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'fallback' => true
    ]);
}
?>