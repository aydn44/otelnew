<?php
// pages/anasayfa_modern.php - Modern ve profesyonel ana sayfa
$pdo = $GLOBALS['pdo'] ?? null;

if (!$pdo) {
    require_once __DIR__ . '/../config.php';
    $pdo = $GLOBALS['pdo'];
}

// Sayfa başlığını ayarla
$data['title'] = 'Hotel Marina City - Lüks Konaklama Deneyimi';

// SEO bilgilerini çek
$seo = $pdo->query("SELECT * FROM homepage_seo LIMIT 1")->fetch();

// Aktif slider'ları çek
$sliders = $pdo->query("SELECT * FROM homepage_sliders WHERE is_active = 1 ORDER BY display_order ASC")->fetchAll();

// Aktif bölümleri çek
$sections = $pdo->query("SELECT * FROM homepage_sections WHERE is_active = 1 ORDER BY display_order ASC")->fetchAll();

// Aktif özellikleri çek
$features = $pdo->query("SELECT * FROM homepage_features WHERE is_active = 1 ORDER BY display_order ASC")->fetchAll();

// İstatistikleri çek
$stats = $pdo->query("SELECT * FROM homepage_stats WHERE is_active = 1 ORDER BY display_order ASC")->fetchAll();

// Aktif CTA'ları çek
$ctas = $pdo->query("SELECT * FROM homepage_cta WHERE is_active = 1 ORDER BY display_order ASC")->fetchAll();

// Google Reviews ayarlarını çek
$google_reviews = $pdo->query("SELECT * FROM google_reviews_settings WHERE reviews_display = 1 LIMIT 1")->fetch();

// Hizmetleri çek
$services = $pdo->query("
    SELECT s.*, s.description_tr as description 
    FROM services s 
    ORDER BY s.id ASC 
    LIMIT 8
")->fetchAll();

// Etkinlikleri çek
$events = $pdo->query("
    SELECT e.*, et.title, et.description 
    FROM events e 
    LEFT JOIN event_translations et ON e.id = et.event_id AND et.language_code = 'tr' 
    WHERE e.event_date >= CURDATE() 
    ORDER BY e.event_date ASC 
    LIMIT 3
")->fetchAll();
?>

<!-- Modern CSS -->
<style>
/* Hero Section */
.hero-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    position: relative;
    overflow: hidden;
}

.hero-bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url('https://images.unsplash.com/photo-1571896349842-33c89424de2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80') center/cover;
    opacity: 0.3;
    z-index: 1;
}

.hero-content {
    position: relative;
    z-index: 2;
    color: white;
}

/* Modern Cards */
.modern-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    overflow: hidden;
}

.modern-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 30px 60px rgba(0,0,0,0.15);
}

/* Gradient Text */
.gradient-text {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Feature Icons */
.feature-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    color: white;
    font-size: 2rem;
}

/* Service Cards */
.service-card {
    text-align: center;
    padding: 2rem;
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.service-card:hover {
    transform: translateY(-5px);
}

.service-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    color: white;
    font-size: 1.5rem;
}

/* Stats Section */
.stats-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 4rem 0;
}

.stat-item {
    text-align: center;
}

.stat-number {
    font-size: 3rem;
    font-weight: bold;
    margin-bottom: 0.5rem;
}

.stat-label {
    font-size: 1.1rem;
    opacity: 0.9;
}

/* CTA Section */
.cta-section {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
    padding: 4rem 0;
    text-align: center;
}

/* Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.fade-in-up {
    animation: fadeInUp 0.6s ease-out;
}

/* Responsive */
@media (max-width: 768px) {
    .hero-section {
        min-height: 70vh;
    }
    
    .stat-number {
        font-size: 2rem;
    }
}
</style>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-bg"></div>
    <div class="container mx-auto px-4 py-20">
        <div class="hero-content text-center">
            <h1 class="text-5xl md:text-7xl font-bold mb-6 fade-in-up">
                Hotel Marina City
            </h1>
            <p class="text-xl md:text-2xl mb-8 opacity-90 fade-in-up">
                Lüks konaklama deneyimi ve unutulmaz anılar için ideal destinasyon
            </p>
            <div class="flex flex-col md:flex-row gap-4 justify-center fade-in-up">
                <a href="rezervasyon.php" class="bg-white text-blue-600 px-8 py-4 rounded-full font-bold text-lg hover:bg-gray-100 transition-colors">
                    Rezervasyon Yap
                </a>
                <a href="#services" class="border-2 border-white text-white px-8 py-4 rounded-full font-bold text-lg hover:bg-white hover:text-blue-600 transition-colors">
                    Hizmetlerimizi Keşfedin
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Neden Hotel Marina City?</h2>
            <p class="text-xl text-gray-600">Size özel hizmetler ve unutulmaz deneyimler</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="modern-card p-8 text-center">
                <div class="feature-icon">
                    <i class="fas fa-bed"></i>
                </div>
                <h3 class="text-xl font-bold mb-4">Lüks Odalar</h3>
                <p class="text-gray-600">Modern ve konforlu odalarımızda rahat edin</p>
            </div>
            
            <div class="modern-card p-8 text-center">
                <div class="feature-icon">
                    <i class="fas fa-utensils"></i>
                </div>
                <h3 class="text-xl font-bold mb-4">Gurme Mutfak</h3>
                <p class="text-gray-600">Dünya mutfağından lezzetler sunuyoruz</p>
            </div>
            
            <div class="modern-card p-8 text-center">
                <div class="feature-icon">
                    <i class="fas fa-spa"></i>
                </div>
                <h3 class="text-xl font-bold mb-4">Spa & Wellness</h3>
                <p class="text-gray-600">Rahatlamak için profesyonel spa hizmetleri</p>
            </div>
            
            <div class="modern-card p-8 text-center">
                <div class="feature-icon">
                    <i class="fas fa-concierge-bell"></i>
                </div>
                <h3 class="text-xl font-bold mb-4">24/7 Hizmet</h3>
                <p class="text-gray-600">Her zaman yanınızda olan konuk hizmetleri</p>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="py-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Hizmetlerimiz</h2>
            <p class="text-xl text-gray-600">Size özel hizmetlerle konforunuzu artırıyoruz</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-wifi"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Ücretsiz WiFi</h3>
                <p class="text-gray-600">Tüm otel genelinde ücretsiz yüksek hızlı internet erişimi.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-utensils"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Restoran & Bar</h3>
                <p class="text-gray-600">Dünya mutfağından lezzetler ve özel kokteyller.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-spa"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Spa & Wellness</h3>
                <p class="text-gray-600">Profesyonel masaj ve wellness hizmetleri.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-swimming-pool"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Yüzme Havuzu</h3>
                <p class="text-gray-600">Açık ve kapalı havuzlarımızda rahatlayın.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-car"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Valet Park</h3>
                <p class="text-gray-600">Araç park hizmeti ve güvenli otopark.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-concierge-bell"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Concierge</h3>
                <p class="text-gray-600">24/7 konuk hizmetleri ve rezervasyon desteği.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-dumbbell"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Fitness Center</h3>
                <p class="text-gray-600">Modern spor salonu ve kişisel antrenör.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-plane"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Havaalanı Servisi</h3>
                <p class="text-gray-600">Havaalanı transfer hizmeti ve VIP karşılama.</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="stat-item">
                <div class="stat-number">500+</div>
                <div class="stat-label">Mutlu Misafir</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">50+</div>
                <div class="stat-label">Lüks Oda</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">15+</div>
                <div class="stat-label">Yıllık Deneyim</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">98%</div>
                <div class="stat-label">Memnuniyet Oranı</div>
            </div>
        </div>
    </div>
</section>

<!-- Events Section -->
<?php if (!empty($events)): ?>
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Yaklaşan Etkinlikler</h2>
            <p class="text-xl text-gray-600">Özel etkinliklerimizi kaçırmayın</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php foreach ($events as $event): ?>
            <div class="modern-card p-6">
                <div class="h-48 bg-gray-200 mb-4 rounded-lg overflow-hidden">
                    <?php if (!empty($event['featured_image'])): ?>
                    <img src="uploads/<?php echo htmlspecialchars($event['featured_image']); ?>" alt="<?php echo htmlspecialchars($event['title']); ?>" class="w-full h-full object-cover">
                    <?php endif; ?>
                </div>
                <h3 class="text-xl font-bold mb-2"><?php echo htmlspecialchars($event['title']); ?></h3>
                <p class="text-gray-600 mb-4"><?php echo htmlspecialchars(substr($event['description'], 0, 100)) . '...'; ?></p>
                <div class="flex items-center text-sm text-gray-500">
                    <i class="fas fa-calendar mr-2"></i>
                    <?php echo date('d.m.Y', strtotime($event['event_date'])); ?>
                    <i class="fas fa-map-marker-alt ml-4 mr-2"></i>
                    Hotel Marina City
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-4">Hemen Rezervasyon Yapın</h2>
        <p class="text-xl mb-8 opacity-90">Unutulmaz bir konaklama deneyimi için bugün rezervasyon yapın</p>
        <a href="rezervasyon.php" class="bg-white text-green-600 px-8 py-4 rounded-full font-bold text-lg hover:bg-gray-100 transition-colors inline-block">
            Rezervasyon Yap
        </a>
    </div>
</section>

<!-- Google Reviews -->
<?php if ($google_reviews): ?>
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Misafirlerimiz Ne Diyor?</h2>
            <p class="text-xl text-gray-600">Google'da 4.8/5 puan alıyoruz</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="modern-card p-6">
                <div class="flex items-center mb-4">
                    <div class="flex text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <p class="text-gray-600 mb-4">"Harika bir konaklama deneyimi yaşadık. Personel çok ilgili ve odalar çok temizdi."</p>
                <div class="font-bold">- Ahmet Y.</div>
            </div>
            
            <div class="modern-card p-6">
                <div class="flex items-center mb-4">
                    <div class="flex text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <p class="text-gray-600 mb-4">"Spa hizmetleri muhteşemdi. Kesinlikle tekrar geleceğiz."</p>
                <div class="font-bold">- Elif M.</div>
            </div>
            
            <div class="modern-card p-6">
                <div class="flex items-center mb-4">
                    <div class="flex text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <p class="text-gray-600 mb-4">"Konum çok merkezi, her yere yakın. Kahvaltı da çok lezzetliydi."</p>
                <div class="font-bold">- Mehmet K.</div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<script>
// Smooth scrolling
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});

// Fade in animation on scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('fade-in-up');
        }
    });
}, observerOptions);

document.querySelectorAll('.modern-card, .service-card').forEach(el => {
    observer.observe(el);
});
</script>