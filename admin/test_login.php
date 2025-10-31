<?php
require_once __DIR__ . '/../config.php';

echo "<h1>Admin Login Test</h1>";

// Test database connection
try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $count = $stmt->fetchColumn();
    echo "<p>✅ Database connection: OK</p>";
    echo "<p>✅ Users table exists: $count users found</p>";
} catch (Exception $e) {
    echo "<p>❌ Database error: " . $e->getMessage() . "</p>";
}

// Test user data
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute(['admin@otel.com']);
    $user = $stmt->fetch();
    
    if ($user) {
        echo "<p>✅ Admin user found:</p>";
        echo "<ul>";
        echo "<li>ID: " . $user['id'] . "</li>";
        echo "<li>Name: " . $user['name'] . "</li>";
        echo "<li>Email: " . $user['email'] . "</li>";
        echo "<li>Active: " . ($user['is_active'] ? 'Yes' : 'No') . "</li>";
        echo "</ul>";
        
        // Test password
        $test_password = '123456';
        if (password_verify($test_password, $user['password'])) {
            echo "<p>✅ Password verification: OK (password is '123456')</p>";
        } else {
            echo "<p>❌ Password verification: FAILED</p>";
            echo "<p>Hash in database: " . $user['password'] . "</p>";
            echo "<p>New hash for '123456': " . password_hash('123456', PASSWORD_DEFAULT) . "</p>";
        }
    } else {
        echo "<p>❌ Admin user not found</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ User query error: " . $e->getMessage() . "</p>";
}

// Test session
echo "<h2>Session Test</h2>";
if (session_status() == PHP_SESSION_ACTIVE) {
    echo "<p>✅ Session is active</p>";
    echo "<p>Session ID: " . session_id() . "</p>";
} else {
    echo "<p>❌ Session is not active</p>";
}

// Show current session data
if (!empty($_SESSION)) {
    echo "<p>Current session data:</p>";
    echo "<pre>" . print_r($_SESSION, true) . "</pre>";
} else {
    echo "<p>No session data</p>";
}

// Manual login form
echo "<h2>Manual Login Test</h2>";
echo '<form method="POST" action="">
    <input type="hidden" name="test_login" value="1">
    <button type="submit" style="background: blue; color: white; padding: 10px;">Test Login</button>
</form>';

if (isset($_POST['test_login'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['user_name'] = 'Test Admin';
    echo "<p>✅ Session set manually</p>";
    echo '<p><a href="dashboard.php">Go to Dashboard</a></p>';
}
?>