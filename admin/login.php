<?php
require_once __DIR__ . '/../config.php';

// Debug mode - remove in production
    $debug = true;

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error_message = '';
$debug_info = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($debug) {
        $debug_info .= "Email: $email<br>";
        $debug_info .= "Password: $password<br>";
    }
    
    if (empty($email) || empty($password)) {
        $error_message = 'E-posta ve şifre boş bırakılamaz.';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($debug) {
                $debug_info .= "User found: " . ($user ? 'Yes' : 'No') . "<br>";
                if ($user) {
                    $debug_info .= "User ID: " . $user['id'] . "<br>";
                    $debug_info .= "User Name: " . $user['name'] . "<br>";
                    $debug_info .= "Is Active: " . ($user['is_active'] ? 'Yes' : 'No') . "<br>";
                }
            }
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                
                if ($debug) {
                    $debug_info .= "Login successful! Redirecting...<br>";
                }
                
                header('Location: dashboard.php');
                exit;
            } else {
                $error_message = 'Giriş bilgileri hatalı.';
                if ($debug && $user) {
                    $debug_info .= "Password verification failed<br>";
                    $debug_info .= "Hash in DB: " . substr($user['password'], 0, 20) . "...<br>";
                }
            }
        } catch (Exception $e) {
            $error_message = 'Veritabanı hatası: ' . $e->getMessage();
            if ($debug) {
                $debug_info .= "Database error: " . $e->getMessage() . "<br>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Girişi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-200 h-screen flex justify-center items-center">
    <div class="bg-white p-8 rounded shadow-md w-full max-w-md">
        <h1 class="text-2xl font-bold mb-6 text-center">Admin Girişi</h1>
        
        <?php if($error_message): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>
        
        <?php if($debug && $debug_info): ?>
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4">
                <strong>Debug Info:</strong><br>
                <?php echo $debug_info; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">E-posta</label>
                <input type="email" name="email" value="admin@otel.com" class="w-full p-3 border rounded-lg focus:outline-none focus:border-blue-500">
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Şifre</label>
                <input type="password" name="password" value="123456" class="w-full p-3 border rounded-lg focus:outline-none focus:border-blue-500">
            </div>
            <button type="submit" class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg">
                Giriş Yap
            </button>
        </form>
        
        <div class="mt-4 text-center text-sm text-gray-600">
            <p>Varsayılan Giriş:</p>
            <p>E-posta: admin@otel.com</p>
            <p>Şifre: 123456</p>
        </div>
    </div>
</body>
</html>