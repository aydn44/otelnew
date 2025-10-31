<?php
require_once __DIR__ . '/../config.php';

echo "<h1>Force Password Update</h1>";

// Mevcut hash'i kontrol et
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute(['admin@otel.com']);
$user = $stmt->fetch();

echo "<h2>Current User Data:</h2>";
echo "<p>Email: " . $user['email'] . "</p>";
echo "<p>Name: " . $user['name'] . "</p>";
echo "<p>Current Hash: " . $user['password'] . "</p>";

// Yeni hash oluştur
$new_password = '123456';
$new_hash = password_hash($new_password, PASSWORD_DEFAULT);

echo "<h2>New Password Data:</h2>";
echo "<p>Password: $new_password</p>";
echo "<p>New Hash: $new_hash</p>";

// Test old hash
echo "<h2>Password Tests:</h2>";
$old_test = password_verify($new_password, $user['password']);
echo "<p>Old hash test: " . ($old_test ? 'SUCCESS' : 'FAILED') . "</p>";

$new_test = password_verify($new_password, $new_hash);
echo "<p>New hash test: " . ($new_test ? 'SUCCESS' : 'FAILED') . "</p>";

// Force update
try {
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
    $result = $stmt->execute([$new_hash, 'admin@otel.com']);
    
    if ($result) {
        echo "<p style='color: green;'><strong>✅ Password FORCE UPDATED!</strong></p>";
        
        // Verify update
        $stmt = $pdo->prepare("SELECT password FROM users WHERE email = ?");
        $stmt->execute(['admin@otel.com']);
        $updated_user = $stmt->fetch();
        
        echo "<p>Updated hash: " . $updated_user['password'] . "</p>";
        
        $final_test = password_verify($new_password, $updated_user['password']);
        echo "<p style='color: " . ($final_test ? 'green' : 'red') . ";'>Final test: " . ($final_test ? 'SUCCESS' : 'FAILED') . "</p>";
        
    } else {
        echo "<p style='color: red;'>❌ Update failed</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='login.php' style='background: blue; color: white; padding: 10px; text-decoration: none;'>Test Login Now</a></p>";
?>