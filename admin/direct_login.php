<?php
require_once __DIR__ . '/../config.php';

echo "<h1>Direct Login Script</h1>";

// Doğrudan session oluştur
$_SESSION['user_id'] = 1;
$_SESSION['user_name'] = 'Ana Yönetici';

echo "<p style='color: green;'>✅ Session created successfully!</p>";
echo "<p>User ID: " . $_SESSION['user_id'] . "</p>";
echo "<p>User Name: " . $_SESSION['user_name'] . "</p>";

echo "<hr>";
echo "<p><a href='dashboard.php' style='background: green; color: white; padding: 15px; text-decoration: none; border-radius: 5px;'>Go to Dashboard</a></p>";
echo "<p><a href='seo-settings.php' style='background: blue; color: white; padding: 15px; text-decoration: none; border-radius: 5px;'>Go to SEO Settings</a></p>";
echo "<p><a href='page-management.php' style='background: purple; color: white; padding: 15px; text-decoration: none; border-radius: 5px;'>Go to Page Management</a></p>";

echo "<hr>";
echo "<h2>Session Data:</h2>";
echo "<pre>" . print_r($_SESSION, true) . "</pre>";
?>