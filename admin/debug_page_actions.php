<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';

echo "<h1>Page Actions Debug</h1>";

echo "<h2>POST Data:</h2>";
echo "<pre>" . print_r($_POST, true) . "</pre>";

echo "<h2>Session Data:</h2>";
echo "<pre>" . print_r($_SESSION, true) . "</pre>";

echo "<h2>Server Info:</h2>";
echo "<p>Request Method: " . $_SERVER['REQUEST_METHOD'] . "</p>";
echo "<p>Request URI: " . $_SERVER['REQUEST_URI'] . "</p>";
echo "<p>Script Name: " . $_SERVER['SCRIPT_NAME'] . "</p>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h2>Form Test:</h2>";
    
    $action = $_POST['action'] ?? 'none';
    echo "<p>Action: $action</p>";
    
    if ($action === 'create_page_via_form') {
        echo "<p style='color: green;'>✅ Form action detected correctly</p>";
        
        // Test data
        $slug = $_POST['slug'] ?? '';
        $title = $_POST['title']['tr'] ?? '';
        
        echo "<p>Slug: $slug</p>";
        echo "<p>Title (TR): $title</p>";
        
        if (!empty($slug) && !empty($title)) {
            echo "<p style='color: green;'>✅ Required fields are present</p>";
        } else {
            echo "<p style='color: red;'>❌ Missing required fields</p>";
        }
    }
}

echo "<hr>";
echo "<h2>Test Form:</h2>";
?>

<form method="POST" action="">
    <input type="hidden" name="action" value="create_page_via_form">
    <p>
        <label>Slug:</label><br>
        <input type="text" name="slug" value="test-sayfa" required>
    </p>
    <p>
        <label>Title (TR):</label><br>
        <input type="text" name="title[tr]" value="Test Sayfa" required>
    </p>
    <p>
        <label>Content (TR):</label><br>
        <textarea name="content[tr]">Test içerik</textarea>
    </p>
    <p>
        <input type="hidden" name="is_published" value="1">
        <input type="hidden" name="sort_order" value="0">
        <input type="hidden" name="background_type" value="none">
        <input type="hidden" name="background_value" value="">
        <button type="submit">Test Submit</button>
    </p>
</form>