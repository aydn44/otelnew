<?php
/**
 * Security Helper Functions
 * CSRF token ve güvenlik fonksiyonları
 */

/**
 * CSRF token oluştur
 */
function generate_csrf_token() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    
    return $_SESSION['csrf_token'];
}

/**
 * CSRF token doğrula
 */
function verify_csrf_token($token) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if (!isset($_SESSION['csrf_token']) || !isset($token)) {
        return false;
    }
    
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * CSRF token doğrulama başarısız olduğunda çağrılır
 */
function csrf_fail() {
    http_response_code(403);
    die('CSRF token validation failed. Please refresh the page and try again.');
}

/**
 * Eski CSRF token fonksiyonları (geriye uyumluluk için)
 */
function validate_csrf_token($token) {
    return verify_csrf_token($token);
}

/**
 * XSS koruması için string temizleme
 */
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * SQL injection koruması için string escape
 */
function escape_sql($data) {
    global $pdo;
    if (isset($pdo)) {
        return $pdo->quote($data);
    }
    return addslashes($data);
}