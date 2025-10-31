<?php
require_once __DIR__ . '/../config.php';

echo "<h1>Password Fix Script</h1>";

// Yeni şifre hash'i oluştur
$new_password = '123456';
$new_hash = password_hash($new_password, PASSWORD_DEFAULT);

echo "<p>New password: $new_password</p>";
echo "<p>New hash: $new_hash</p>";

try {
    // Şifreyi güncelle
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
    $result = $stmt->execute([$new_hash, 'admin@otel.com']);
    
    if ($result) {
        echo "<p style='color: green;'>✅ Password updated successfully!</p>";
        
        // Test et
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute(['admin@otel.com']);
        $user = $stmt->fetch();
        
        if ($user && password_verify($new_password, $user['password'])) {
            echo "<p style='color: green;'>✅ Password verification test: SUCCESS</p>";
        } else {
            echo "<p style='color: red;'>❌ Password verification test: FAILED</p>";
        }
        
    } else {
        echo "<p style='color: red;'>❌ Failed to update password</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<p><a href='login.php'>Go to Login Page</a></p>";
?>