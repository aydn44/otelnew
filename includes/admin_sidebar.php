<?php
// includes/admin_sidebar.php
$current_file = basename($_SERVER['PHP_SELF']);
$userName = $_SESSION['user_name'] ?? 'Yönetici';
?>
<!-- Admin Sidebar -->
<aside class="w-64 bg-gray-800 text-white min-h-screen flex flex-col">
    <!-- Logo / Header -->
    <div class="p-6 border-b border-gray-700">
        <h2 class="text-2xl font-bold text-center">Admin Panel</h2>
    </div>
    
    <!-- Kullanıcı Bilgisi -->
    <div class="p-4 border-b border-gray-700">
        <div class="flex items-center">
            <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center mr-3">
                <i class="fas fa-user"></i>
            </div>
            <div>
                <p class="font-semibold"><?php echo htmlspecialchars($userName ?? 'Yönetici'); ?></p>
                <p class="text-xs text-gray-400">Sistem Yöneticisi</p>
            </div>
        </div>
    </div>
    
    <!-- Ana Menü -->
    <nav class="p-4 space-y-1 flex-1 overflow-y-auto">
        
        <!-- Dashboard -->
        <div class="mb-4">
            <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2 px-4">Ana Menü</h3>
            <a href="dashboard_advanced.php" class="flex items-center py-3 px-4 rounded-lg transition duration-200 hover:bg-blue-600 sidebar-link <?php if($current_file == 'dashboard_advanced.php' || $current_file == 'dashboard.php') echo 'bg-blue-600'; ?>">
                <i class="fas fa-tachometer-alt w-5 mr-3"></i>
                <span>Dashboard</span>
            </a>
        </div>
        
        <!-- CHANNEL MANAGER - YENİ BÖLÜM -->
        <div class="mb-4 border-t border-gray-700 pt-4">
            <h3 class="text-xs font-semibold text-yellow-400 uppercase tracking-wider mb-2 px-4 flex items-center">
                <i class="fas fa-star mr-2 text-xs"></i>
                Channel Manager
            </h3>
            
            <a href="room_manager.php" class="flex items-center py-3 px-4 rounded-lg transition duration-200 hover:bg-blue-600 sidebar-link <?php if($current_file == 'room_manager.php') echo 'bg-blue-600'; ?>">
                <i class="fas fa-bed w-5 mr-3"></i>
                <span>Oda Yönetimi</span>
                <span class="ml-auto bg-yellow-500 text-gray-900 text-xs px-2 py-1 rounded-full font-bold">NEW</span>
            </a>
            
            <a href="price_calendar.php" class="flex items-center py-3 px-4 rounded-lg transition duration-200 hover:bg-gray-700 sidebar-link <?php if($current_file == 'price_calendar.php') echo 'bg-gray-700'; ?>">
                <i class="fas fa-calendar-alt w-5 mr-3"></i>
                <span>Fiyat Takvimi</span>
            </a>
            
            <a href="availability.php" class="flex items-center py-3 px-4 rounded-lg transition duration-200 hover:bg-gray-700 sidebar-link <?php if($current_file == 'availability.php') echo 'bg-gray-700'; ?>">
                <i class="fas fa-door-open w-5 mr-3"></i>
                <span>Müsaitlik</span>
            </a>
            
            <a href="promo_codes.php" class="flex items-center py-3 px-4 rounded-lg transition duration-200 hover:bg-gray-700 sidebar-link <?php if($current_file == 'promo_codes.php') echo 'bg-gray-700'; ?>">
                <i class="fas fa-percent w-5 mr-3"></i>
                <span>Promosyonlar</span>
            </a>
            
            <a href="extra_services.php" class="flex items-center py-3 px-4 rounded-lg transition duration-200 hover:bg-gray-700 sidebar-link <?php if($current_file == 'extra_services.php') echo 'bg-gray-700'; ?>">
                <i class="fas fa-plus-circle w-5 mr-3"></i>
                <span>Ekstra Hizmetler</span>
            </a>
            
            <a href="reports.php" class="flex items-center py-3 px-4 rounded-lg transition duration-200 hover:bg-gray-700 sidebar-link <?php if($current_file == 'reports.php') echo 'bg-gray-700'; ?>">
                <i class="fas fa-chart-bar w-5 mr-3"></i>
                <span>Raporlar</span>
            </a>
        </div>
        
        <!-- Rezervasyon Yönetimi -->
        <div class="mb-4">
            <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2 px-4">Rezervasyon</h3>
            <a href="reservations.php" class="flex items-center py-3 px-4 rounded-lg transition duration-200 hover:bg-gray-700 sidebar-link <?php if($current_file == 'reservations.php') echo 'bg-gray-700'; ?>">
                <i class="fas fa-calendar-check w-5 mr-3"></i>
                <span>Rezervasyonlar</span>
            </a>
            <a href="inquiries.php" class="flex items-center py-3 px-4 rounded-lg transition duration-200 hover:bg-gray-700 sidebar-link <?php if($current_file == 'inquiries.php') echo 'bg-gray-700'; ?>">
                <i class="fas fa-inbox w-5 mr-3"></i>
                <span>Gelen Talepler</span>
            </a>
        </div>
        
        <!-- Oda Yönetimi (ESKİ - Fiziksel odalar) -->
        <div class="mb-4">
            <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2 px-4">Fiziksel Odalar</h3>
            <a href="rooms.php" class="flex items-center py-3 px-4 rounded-lg transition duration-200 hover:bg-gray-700 sidebar-link <?php if($current_file == 'rooms.php' || $current_file == 'room-management.php') echo 'bg-gray-700'; ?>">
                <i class="fas fa-door-closed w-5 mr-3"></i>
                <span>Oda Listesi</span>
            </a>
            <a href="room-types.php" class="flex items-center py-3 px-4 rounded-lg transition duration-200 hover:bg-gray-700 sidebar-link <?php if($current_file == 'room-types.php') echo 'bg-gray-700'; ?>">
                <i class="fas fa-list w-5 mr-3"></i>
                <span>Oda Tipleri</span>
            </a>
        </div>
        
        <!-- İçerik Yönetimi -->
        <div class="mb-4">
            <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2 px-4">İçerik</h3>
            <a href="homepage-content.php" class="flex items-center py-3 px-4 rounded-lg transition duration-200 hover:bg-gray-700 sidebar-link <?php if($current_file == 'homepage-content.php') echo 'bg-gray-700'; ?>">
                <i class="fas fa-home w-5 mr-3"></i>
                <span>Ana Sayfa</span>
            </a>
            <a href="page-management.php" class="flex items-center py-3 px-4 rounded-lg transition duration-200 hover:bg-gray-700 sidebar-link <?php if($current_file == 'page-management.php') echo 'bg-gray-700'; ?>">
                <i class="fas fa-file-alt w-5 mr-3"></i>
                <span>Sayfalar</span>
            </a>
            <a href="services.php" class="flex items-center py-3 px-4 rounded-lg transition duration-200 hover:bg-gray-700 sidebar-link <?php if($current_file == 'services.php') echo 'bg-gray-700'; ?>">
                <i class="fas fa-concierge-bell w-5 mr-3"></i>
                <span>Hizmetler</span>
            </a>
            <a href="gallery.php" class="flex items-center py-3 px-4 rounded-lg transition duration-200 hover:bg-gray-700 sidebar-link <?php if($current_file == 'gallery.php') echo 'bg-gray-700'; ?>">
                <i class="fas fa-images w-5 mr-3"></i>
                <span>Galeri</span>
            </a>
            <a href="events.php" class="flex items-center py-3 px-4 rounded-lg transition duration-200 hover:bg-gray-700 sidebar-link <?php if($current_file == 'events.php') echo 'bg-gray-700'; ?>">
                <i class="fas fa-calendar-day w-5 mr-3"></i>
                <span>Etkinlikler</span>
            </a>
        </div>
        
        <!-- Ayarlar -->
        <div class="mb-4">
            <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2 px-4">Ayarlar</h3>
            <a href="site-settings.php" class="flex items-center py-3 px-4 rounded-lg transition duration-200 hover:bg-gray-700 sidebar-link <?php if($current_file == 'site-settings.php') echo 'bg-gray-700'; ?>">
                <i class="fas fa-cog w-5 mr-3"></i>
                <span>Site Ayarları</span>
            </a>
            <a href="contact_settings.php" class="flex items-center py-3 px-4 rounded-lg transition duration-200 hover:bg-gray-700 sidebar-link <?php if($current_file == 'contact_settings.php') echo 'bg-gray-700'; ?>">
                <i class="fas fa-address-book w-5 mr-3"></i>
                <span>İletişim Ayarları</span>
            </a>
            <a href="language-manager.php" class="flex items-center py-3 px-4 rounded-lg transition duration-200 hover:bg-gray-700 sidebar-link <?php if($current_file == 'language-manager.php') echo 'bg-gray-700'; ?>">
                <i class="fas fa-language w-5 mr-3"></i>
                <span>Dil Yönetimi</span>
            </a>
            <a href="currency-management.php" class="flex items-center py-3 px-4 rounded-lg transition duration-200 hover:bg-gray-700 sidebar-link <?php if($current_file == 'currency-management.php') echo 'bg-gray-700'; ?>">
                <i class="fas fa-coins w-5 mr-3"></i>
                <span>Döviz Kurları</span>
            </a>
            <a href="widget-manager.php" class="flex items-center py-3 px-4 rounded-lg transition duration-200 hover:bg-gray-700 sidebar-link <?php if($current_file == 'widget-manager.php') echo 'bg-gray-700'; ?>">
                <i class="fas fa-th-large w-5 mr-3"></i>
                <span>Widget Yönetimi</span>
            </a>
            <a href="mail-settings.php" class="flex items-center py-3 px-4 rounded-lg transition duration-200 hover:bg-gray-700 sidebar-link <?php if($current_file == 'mail-settings.php') echo 'bg-gray-700'; ?>">
                <i class="fas fa-envelope w-5 mr-3"></i>
                <span>Mail Ayarları</span>
            </a>
        </div>
        
    </nav>
    
    <!-- Çıkış Butonu -->
    <div class="p-4 border-t border-gray-700">
        <a href="logout.php" class="flex items-center py-3 px-4 rounded-lg transition duration-200 hover:bg-red-600 bg-gray-700">
            <i class="fas fa-sign-out-alt w-5 mr-3"></i>
            <span>Çıkış Yap</span>
        </a>
    </div>
</aside>