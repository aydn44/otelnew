<?php
require_once 'auth_check.php';
require_once '../config.php';

// Oda durumları için basit bir sayfa
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oda Durumları - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>.sidebar-link.active { background-color: #1D4ED8; }</style>
</head>
<body class="bg-gray-100">
    <div class="flex">
        <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
        
        <div class="flex-1 p-8">
            <div class="max-w-6xl mx-auto">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h1 class="text-2xl font-bold mb-6">
                        <i class="fas fa-door-open mr-2"></i>Oda Durumları
                    </h1>
                    
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <i class="fas fa-info-circle text-blue-500 mr-3"></i>
                            <div>
                                <h3 class="font-semibold text-blue-800">Geliştirme Aşamasında</h3>
                                <p class="text-blue-600">Oda durumları yönetimi yakında eklenecek.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6">
                        <a href="rooms.php" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                            <i class="fas fa-bed mr-2"></i>Oda Yönetimine Dön
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>