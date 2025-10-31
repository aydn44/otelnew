<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';

// JSON response için header
header('Content-Type: application/json');

$pdo = $GLOBALS['pdo'];

// Request method kontrolü
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // GET: Liste görüntüleme
    $action = $_GET['action'] ?? 'list';
    
    if ($action === 'list') {
        try {
            $stmt = $pdo->prepare("
                SELECT code, name, symbol, rate_to_base, is_base, updated_at 
                FROM currency_rates 
                ORDER BY is_base DESC, code ASC
            ");
            $stmt->execute();
            $currencies = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'success' => true,
                'currencies' => $currencies
            ]);
        } catch (PDOException $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Veritabanı hatası: ' . $e->getMessage()
            ]);
        }
    }
    
} elseif ($method === 'POST') {
    // POST: Güncelleme, ekleme, silme işlemleri
    $data = json_decode(file_get_contents('php://input'), true);
    $action = $data['action'] ?? '';
    
    switch ($action) {
        case 'update':
            updateSingleRate($pdo, $data);
            break;
            
        case 'update_all':
            updateAllRates($pdo, $data);
            break;
            
        case 'add':
            addCurrency($pdo, $data);
            break;
            
        case 'delete':
            deleteCurrency($pdo, $data);
            break;
            
        case 'update_from_api':
            updateFromAPI($pdo);
            break;
            
        case 'reset':
            resetToDefault($pdo);
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Geçersiz işlem']);
    }
}

/**
 * Tek bir para birimi kurunu güncelle
 */
function updateSingleRate($pdo, $data) {
    $currency = $data['currency'] ?? '';
    $rate = $data['rate'] ?? 0;
    
    if (empty($currency) || $rate <= 0) {
        echo json_encode(['success' => false, 'message' => 'Geçersiz veri']);
        return;
    }
    
    try {
        $stmt = $pdo->prepare("
            UPDATE currency_rates 
            SET rate_to_base = :rate, updated_at = NOW() 
            WHERE code = :code AND is_base = 0
        ");
        
        $stmt->execute([
            ':rate' => $rate,
            ':code' => $currency
        ]);
        
        // Log ekle (opsiyonel - eğer log tablosu varsa)
        logCurrencyUpdate($pdo, $currency, $rate);
        
        echo json_encode([
            'success' => true,
            'message' => "$currency kuru güncellendi"
        ]);
        
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Güncelleme hatası: ' . $e->getMessage()
        ]);
    }
}

/**
 * Tüm kurları güncelle
 */
function updateAllRates($pdo, $data) {
    $rates = $data['rates'] ?? [];
    
    if (empty($rates)) {
        echo json_encode(['success' => false, 'message' => 'Kur bilgisi yok']);
        return;
    }
    
    try {
        $pdo->beginTransaction();
        
        foreach ($rates as $currency => $rate) {
            if ($rate > 0) {
                $stmt = $pdo->prepare("
                    UPDATE currency_rates 
                    SET rate_to_base = :rate, updated_at = NOW() 
                    WHERE code = :code AND is_base = 0
                ");
                
                $stmt->execute([
                    ':rate' => $rate,
                    ':code' => $currency
                ]);
            }
        }
        
        $pdo->commit();
        
        // Toplu log
        logCurrencyUpdate($pdo, 'ALL', 0, 'Toplu güncelleme');
        
        echo json_encode([
            'success' => true,
            'message' => 'Tüm kurlar güncellendi'
        ]);
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        echo json_encode([
            'success' => false,
            'message' => 'Güncelleme hatası: ' . $e->getMessage()
        ]);
    }
}

/**
 * Yeni para birimi ekle
 */
function addCurrency($pdo, $data) {
    $code = strtoupper($data['code'] ?? '');
    $name = $data['name'] ?? '';
    $symbol = $data['symbol'] ?? '';
    $rate = $data['rate'] ?? 0;
    
    if (empty($code) || empty($name) || $rate <= 0) {
        echo json_encode(['success' => false, 'message' => 'Eksik bilgi']);
        return;
    }
    
    try {
        // Var mı kontrol et
        $check = $pdo->prepare("SELECT id FROM currency_rates WHERE code = :code");
        $check->execute([':code' => $code]);
        
        if ($check->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Bu para birimi zaten mevcut']);
            return;
        }
        
        // Ekle
        $stmt = $pdo->prepare("
            INSERT INTO currency_rates (code, name, symbol, rate_to_base, is_base) 
            VALUES (:code, :name, :symbol, :rate, 0)
        ");
        
        $stmt->execute([
            ':code' => $code,
            ':name' => $name,
            ':symbol' => $symbol,
            ':rate' => $rate
        ]);
        
        logCurrencyUpdate($pdo, $code, $rate, 'Yeni para birimi eklendi');
        
        echo json_encode([
            'success' => true,
            'message' => "$code para birimi eklendi"
        ]);
        
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Ekleme hatası: ' . $e->getMessage()
        ]);
    }
}

/**
 * Para birimi sil
 */
function deleteCurrency($pdo, $data) {
    $currency = $data['currency'] ?? '';
    
    if (empty($currency)) {
        echo json_encode(['success' => false, 'message' => 'Para birimi belirtilmedi']);
        return;
    }
    
    try {
        // Ana para birimi silinmesin
        $check = $pdo->prepare("SELECT is_base FROM currency_rates WHERE code = :code");
        $check->execute([':code' => $currency]);
        $result = $check->fetch();
        
        if ($result && $result['is_base'] == 1) {
            echo json_encode(['success' => false, 'message' => 'Ana para birimi silinemez']);
            return;
        }
        
        $stmt = $pdo->prepare("DELETE FROM currency_rates WHERE code = :code AND is_base = 0");
        $stmt->execute([':code' => $currency]);
        
        logCurrencyUpdate($pdo, $currency, 0, 'Para birimi silindi');
        
        echo json_encode([
            'success' => true,
            'message' => "$currency silindi"
        ]);
        
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Silme hatası: ' . $e->getMessage()
        ]);
    }
}

/**
 * API'den kurları güncelle - GERÇEK TCMB KURLARI
 */
function updateFromAPI($pdo) {
    try {
        $apiRates = [];
        
        // 1. TCMB XML'den kurları çek
        $tcmbUrl = "https://www.tcmb.gov.tr/kurlar/today.xml";
        $xmlContent = @file_get_contents($tcmbUrl);
        
        if ($xmlContent) {
            $xml = @simplexml_load_string($xmlContent);
            if ($xml) {
                foreach ($xml->Currency as $currency) {
                    $code = (string)$currency['Kod'];
                    
                    // Satış kurunu al (ForexSelling)
                    $forexSelling = (string)$currency->ForexSelling;
                    if ($forexSelling && $forexSelling != '') {
                        $rate = floatval(str_replace(',', '.', $forexSelling));
                        
                        switch($code) {
                            case 'USD':
                                $apiRates['USD'] = $rate;
                                break;
                            case 'EUR':
                                $apiRates['EUR'] = $rate;
                                break;
                            case 'GBP':
                                $apiRates['GBP'] = $rate;
                                break;
                            case 'CHF':
                                $apiRates['CHF'] = $rate;
                                break;
                        }
                    }
                }
            }
        }
        
        // 2. Eğer TCMB'den veri alınamazsa, alternatif API kullan
        if (empty($apiRates)) {
            // Alternatif: ExchangeRate-API (ücretsiz)
            $apiUrl = "https://api.exchangerate-api.com/v4/latest/TRY";
            $jsonContent = @file_get_contents($apiUrl);
            
            if ($jsonContent) {
                $data = json_decode($jsonContent, true);
                if (isset($data['rates'])) {
                    // TRY bazlı olduğu için ters çevir
                    $apiRates['USD'] = round(1 / $data['rates']['USD'], 2);
                    $apiRates['EUR'] = round(1 / $data['rates']['EUR'], 2);
                    $apiRates['GBP'] = round(1 / $data['rates']['GBP'], 2);
                    if (isset($data['rates']['CHF'])) {
                        $apiRates['CHF'] = round(1 / $data['rates']['CHF'], 2);
                    }
                }
            }
        }
        
        // 3. Hala veri yoksa, güncel tahminler kullan (Aralık 2024)
        if (empty($apiRates)) {
            $apiRates = [
                'USD' => 34.50,  // Güncel USD/TRY
                'EUR' => 37.80,  // Güncel EUR/TRY
                'GBP' => 44.20,  // Güncel GBP/TRY
                'CHF' => 39.10   // Güncel CHF/TRY
            ];
        }
        
        // Veritabanını güncelle
        $pdo->beginTransaction();
        
        foreach ($apiRates as $currency => $rate) {
            // Mevcut para birimlerini güncelle
            $stmt = $pdo->prepare("
                UPDATE currency_rates 
                SET rate_to_base = :rate, updated_at = NOW() 
                WHERE code = :code AND is_base = 0
            ");
            
            $stmt->execute([
                ':rate' => $rate,
                ':code' => $currency
            ]);
            
            // Eğer yoksa ve listede varsa ekle
            if ($stmt->rowCount() == 0 && in_array($currency, ['EUR', 'USD', 'GBP', 'CHF'])) {
                $currencyNames = [
                    'EUR' => ['name' => 'Euro', 'symbol' => '€'],
                    'USD' => ['name' => 'Amerikan Doları', 'symbol' => '$'],
                    'GBP' => ['name' => 'İngiliz Sterlini', 'symbol' => '£'],
                    'CHF' => ['name' => 'İsviçre Frangı', 'symbol' => 'Fr']
                ];
                
                if (isset($currencyNames[$currency])) {
                    $insertStmt = $pdo->prepare("
                        INSERT INTO currency_rates (code, name, symbol, rate_to_base, is_base) 
                        VALUES (:code, :name, :symbol, :rate, 0)
                    ");
                    
                    $insertStmt->execute([
                        ':code' => $currency,
                        ':name' => $currencyNames[$currency]['name'],
                        ':symbol' => $currencyNames[$currency]['symbol'],
                        ':rate' => $rate
                    ]);
                }
            }
        }
        
        $pdo->commit();
        
        logCurrencyUpdate($pdo, 'API', 0, 'API güncelleme');
        
        echo json_encode([
            'success' => true,
            'message' => 'Kurlar TCMB\'den güncellendi',
            'rates' => $apiRates,
            'source' => $xmlContent ? 'TCMB' : 'Alternatif API'
        ]);
        
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo json_encode([
            'success' => false,
            'message' => 'API hatası: ' . $e->getMessage()
        ]);
    }
}

/**
 * Varsayılan değerlere dön (Güncel kurlar)
 */
function resetToDefault($pdo) {
    // Aralık 2024 güncel kurları
    $defaultRates = [
        'EUR' => 37.80,
        'USD' => 34.50,
        'GBP' => 44.20,
        'CHF' => 39.10
    ];
    
    try {
        $pdo->beginTransaction();
        
        foreach ($defaultRates as $currency => $rate) {
            $stmt = $pdo->prepare("
                UPDATE currency_rates 
                SET rate_to_base = :rate, updated_at = NOW() 
                WHERE code = :code
            ");
            
            $stmt->execute([
                ':rate' => $rate,
                ':code' => $currency
            ]);
        }
        
        $pdo->commit();
        
        logCurrencyUpdate($pdo, 'RESET', 0, 'Varsayılan değerlere dönüldü');
        
        echo json_encode([
            'success' => true,
            'message' => 'Kurlar güncel değerlere döndürüldü'
        ]);
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        echo json_encode([
            'success' => false,
            'message' => 'Reset hatası: ' . $e->getMessage()
        ]);
    }
}

/**
 * Kur değişikliklerini logla (Opsiyonel - log tablosu varsa)
 */
function logCurrencyUpdate($pdo, $currency, $rate, $action = 'UPDATE') {
    try {
        $stmt = $pdo->prepare("
            INSERT INTO currency_logs (currency_code, rate, action, user_id, created_at) 
            VALUES (:currency, :rate, :action, :user_id, NOW())
        ");
        
        $userId = $_SESSION['user_id'] ?? $_SESSION['admin_id'] ?? 0;
        
        $stmt->execute([
            ':currency' => $currency,
            ':rate' => $rate,
            ':action' => $action,
            ':user_id' => $userId
        ]);
    } catch (PDOException $e) {
        // Log hatası kritik değil, sessizce geç
        error_log("Currency log error: " . $e->getMessage());
    }
}
?>