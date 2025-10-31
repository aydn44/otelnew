<?php
$page_title = $data['title'] ?? 'Hotel Marina City';
$homepage_seo = [];
$site_settings = [];
$menu_pages = [];
if (isset($pdo)) {
    try {
        $stmt = $pdo->query("SELECT p.slug, pt.title FROM pages p JOIN page_translations pt ON p.id = pt.page_id WHERE p.is_published = 1 AND pt.language_code = 'tr' ORDER BY p.sort_order ASC, p.id ASC");
        $menu_pages = $stmt->fetchAll();
        // Homepage SEO
        $homepage_seo = $pdo->query("SELECT * FROM homepage_seo LIMIT 1")->fetch();
        // Site settings (theme/analytics)
        $site_settings = $pdo->query("SELECT setting_key, setting_value FROM settings")
                              ->fetchAll(PDO::FETCH_KEY_PAIR);
    } catch (Exception $e) { $menu_pages = []; }
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(!empty($homepage_seo['meta_title']) ? $homepage_seo['meta_title'] : $page_title); ?></title>
    
    <!-- SEO Meta Tags -->
    <?php if (!empty($homepage_seo['meta_description'])): ?>
    <meta name="description" content="<?php echo htmlspecialchars($homepage_seo['meta_description']); ?>">
    <?php endif; ?>
    <?php if (!empty($homepage_seo['meta_keywords'])): ?>
    <meta name="keywords" content="<?php echo htmlspecialchars($homepage_seo['meta_keywords']); ?>">
    <?php endif; ?>
    
    <!-- Open Graph Meta Tags -->
    <?php if (!empty($homepage_seo['og_title'])): ?>
    <meta property="og:title" content="<?php echo htmlspecialchars($homepage_seo['og_title']); ?>">
    <?php endif; ?>
    <?php if (!empty($homepage_seo['og_description'])): ?>
    <meta property="og:description" content="<?php echo htmlspecialchars($homepage_seo['og_description']); ?>">
    <?php endif; ?>
    <?php if (!empty($homepage_seo['og_image'])): ?>
    <meta property="og:image" content="<?php echo htmlspecialchars($homepage_seo['og_image']); ?>">
    <?php endif; ?>
    
    <!-- Schema Markup -->
    <?php if (!empty($homepage_seo['schema_markup'])): ?>
    <script type="application/ld+json"><?php echo $homepage_seo['schema_markup']; ?></script>
    <?php endif; ?>
    
    <!-- CSS Libraries -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Analytics -->
    <?php if (!empty($site_settings['analytics_head'])): ?>
    <?php echo $site_settings['analytics_head']; ?>
    <?php endif; ?>
    
    <!-- Custom Styles -->
    <style>
        html, body { 
            height: 100%; 
            margin: 0; 
            padding: 0; 
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        
        #site-container { 
            display: flex; 
            flex-direction: column; 
            min-height: 100%; 
        }
        
        main { 
            flex-grow: 1; 
        }
        
        /* Modern Navigation */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        
        .nav-link {
            position: relative;
            color: #374151;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .nav-link:hover {
            color: #3b82f6;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            transition: width 0.3s ease;
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        /* Mobile Menu */
        .mobile-menu {
            transform: translateX(100%);
            transition: transform 0.3s ease;
        }
        
        .mobile-menu.open {
            transform: translateX(0);
        }
        
        /* Hero Section */
        .hero-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        /* Smooth Scrolling */
        html {
            scroll-behavior: smooth;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
        }
        
        /* Animations */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .fade-in-down {
            animation: fadeInDown 0.6s ease-out;
        }
        
        /* Button Styles */
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            color: white;
            padding: 12px 24px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3);
        }
        
        .btn-secondary {
            background: transparent;
            color: #3b82f6;
            padding: 12px 24px;
            border: 2px solid #3b82f6;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .btn-secondary:hover {
            background: #3b82f6;
            color: white;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div id="site-container">
        <!-- Modern Navigation -->
        <nav class="navbar fixed top-0 left-0 right-0 z-50" id="navbar">
            <div class="container mx-auto px-4">
                <div class="flex items-center justify-between h-20">
                    <!-- Logo -->
                    <div class="flex items-center">
                        <a href="/" class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-hotel text-white text-xl"></i>
                            </div>
                            <div>
                                <h1 class="text-2xl font-bold text-gray-800">Hotel Marina City</h1>
                                <p class="text-xs text-gray-500">Lüks Konaklama</p>
                            </div>
                        </a>
                    </div>
                    
                    <!-- Desktop Menu -->
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="/" class="nav-link">Ana Sayfa</a>
                        <a href="?page=galeri" class="nav-link">Galeri</a>
                        <a href="?page=hizmetler" class="nav-link">Hizmetler</a>
                        <a href="?page=etkinlikler" class="nav-link">Etkinlikler</a>
                        <a href="?page=iletisim" class="nav-link">İletişim</a>
                        <a href="rezervasyon.php" class="btn-primary">
                            <i class="fas fa-calendar-check mr-2"></i>
                            Rezervasyon
                        </a>
                    </div>
                    
                    <!-- Mobile Menu Button -->
                    <button class="md:hidden text-gray-600 hover:text-gray-800" onclick="toggleMobileMenu()">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
            
            <!-- Mobile Menu -->
            <div class="mobile-menu fixed top-20 right-0 w-80 h-full bg-white shadow-xl z-40" id="mobileMenu">
                <div class="p-6">
                    <div class="space-y-4">
                        <a href="/" class="block py-3 px-4 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                            <i class="fas fa-home mr-3"></i>Ana Sayfa
                        </a>
                        <a href="?page=galeri" class="block py-3 px-4 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                            <i class="fas fa-images mr-3"></i>Galeri
                        </a>
                        <a href="?page=hizmetler" class="block py-3 px-4 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                            <i class="fas fa-concierge-bell mr-3"></i>Hizmetler
                        </a>
                        <a href="?page=etkinlikler" class="block py-3 px-4 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                            <i class="fas fa-calendar-star mr-3"></i>Etkinlikler
                        </a>
                        <a href="?page=iletisim" class="block py-3 px-4 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                            <i class="fas fa-envelope mr-3"></i>İletişim
                        </a>
                        <a href="rezervasyon.php" class="block py-3 px-4 bg-blue-600 text-white rounded-lg text-center font-semibold">
                            <i class="fas fa-calendar-check mr-2"></i>Rezervasyon Yap
                        </a>
                    </div>
                </div>
            </div>
        </nav>
        
        <!-- Main Content -->
        <main class="pt-20">
            <?php echo $content ?? ''; ?>
        </main>
        
        <!-- Footer -->
        <footer class="bg-gray-900 text-white py-16">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <!-- Hotel Info -->
                    <div>
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-hotel text-white text-xl"></i>
                            </div>
                            <h3 class="text-xl font-bold">Hotel Marina City</h3>
                        </div>
                        <p class="text-gray-400 mb-4">Lüks konaklama deneyimi ve unutulmaz anılar için ideal destinasyon.</p>
                        <div class="flex space-x-4">
                            <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-600 transition-colors">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-600 transition-colors">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-600 transition-colors">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-600 transition-colors">
                                <i class="fab fa-youtube"></i>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Quick Links -->
                    <div>
                        <h4 class="text-lg font-semibold mb-4">Hızlı Linkler</h4>
                        <ul class="space-y-2">
                            <li><a href="/" class="text-gray-400 hover:text-white transition-colors">Ana Sayfa</a></li>
                            <li><a href="?page=galeri" class="text-gray-400 hover:text-white transition-colors">Galeri</a></li>
                            <li><a href="?page=hizmetler" class="text-gray-400 hover:text-white transition-colors">Hizmetler</a></li>
                            <li><a href="?page=etkinlikler" class="text-gray-400 hover:text-white transition-colors">Etkinlikler</a></li>
                            <li><a href="rezervasyon.php" class="text-gray-400 hover:text-white transition-colors">Rezervasyon</a></li>
                        </ul>
                    </div>
                    
                    <!-- Contact Info -->
                    <div>
                        <h4 class="text-lg font-semibold mb-4">İletişim</h4>
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <i class="fas fa-map-marker-alt text-blue-400 mr-3"></i>
                                <span class="text-gray-400">Marina Caddesi No:123, İstanbul</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-phone text-blue-400 mr-3"></i>
                                <span class="text-gray-400">+90 212 555 0123</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-envelope text-blue-400 mr-3"></i>
                                <span class="text-gray-400">info@hotelmarinacity.com</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Newsletter -->
                    <div>
                        <h4 class="text-lg font-semibold mb-4">Bülten</h4>
                        <p class="text-gray-400 mb-4">Özel fırsatlar ve etkinliklerden haberdar olun.</p>
                        <form class="space-y-3">
                            <input type="email" placeholder="E-posta adresiniz" 
                                   class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:border-blue-500">
                            <button type="submit" class="w-full btn-primary">
                                <i class="fas fa-paper-plane mr-2"></i>Abone Ol
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="border-t border-gray-800 mt-12 pt-8 text-center">
                    <p class="text-gray-400">&copy; 2024 Hotel Marina City. Tüm hakları saklıdır.</p>
                </div>
            </div>
        </footer>
    </div>
    
    <!-- JavaScript -->
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Mobile menu toggle
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobileMenu');
            mobileMenu.classList.toggle('open');
        }
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById('mobileMenu');
            const menuButton = event.target.closest('button');
            
            if (!mobileMenu.contains(event.target) && !menuButton) {
                mobileMenu.classList.remove('open');
            }
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
    
    <!-- Analytics -->
    <?php if (!empty($site_settings['analytics_body'])): ?>
    <?php echo $site_settings['analytics_body']; ?>
    <?php endif; ?>
</body>
</html>
