<?php
require_once __DIR__ . '/../config.php';

echo "<h1>Reset Admin User</h1>";

try {
    // Önce mevcut kullanıcıyı sil
    $stmt = $pdo->prepare("DELETE FROM users WHERE email = ?");
    $stmt->execute(['admin@otel.com']);
    echo "<p>✅ Old user deleted</p>";
    
    // Yeni kullanıcı oluştur
    $email = 'admin@otel.com';
    $password = '123456';
    $name = 'Ana Yönetici';
    $hash = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("INSERT INTO users (role_id, name, email, password, is_active, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $result = $stmt->execute([1, $name, $email, $hash, 1]);
    
    if ($result) {
        echo "<p style='color: green;'>✅ New user created successfully!</p>";
        echo "<p>Email: $email</p>";
        echo "<p>Password: $password</p>";
        echo "<p>Hash: $hash</p>";
        
        // Test the new user
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user) {
            echo "<p>✅ User found in database</p>";
            echo "<p>ID: " . $user['id'] . "</p>";
            echo "<p>Name: " . $user['name'] . "</p>";
            echo "<p>Active: " . ($user['is_active'] ? 'Yes' : 'No') . "</p>";
            
            // Test password
            if (password_verify($password, $user['password'])) {
                echo "<p style='color: green;'>✅ Password verification: SUCCESS</p>";
            } else {
                echo "<p style='color: red;'>❌ Password verification: FAILED</p>";
            }
        }
        
    } else {
        echo "<p style='color: red;'>❌ Failed to create user</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='login.php' style='background: blue; color: white; padding: 15px; text-decoration: none;'>Test Login</a></p>";
echo "<p><a href='direct_login.php' style='background: green; color: white; padding: 15px; text-decoration: none;'>Direct Login</a></p>";
?>