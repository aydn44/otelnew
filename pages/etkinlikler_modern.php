<?php
// pages/etkinlikler_modern.php - Modern etkinlikler sayfası
$pdo = $GLOBALS['pdo'] ?? null;

if (!$pdo) {
    require_once __DIR__ . '/../config.php';
    $pdo = $GLOBALS['pdo'];
}

// LanguageHelper'ı yükle
if (!class_exists('LanguageHelper')) {
    require_once __DIR__ . '/../helpers/LanguageHelper.php';
}
$langHelper = new LanguageHelper($pdo);
$currentLang = $langHelper->getCurrentLanguage();

// Sayfa başlığını ayarla
$data['title'] = 'Etkinlikler - Hotel Marina City';

// Etkinlikleri çek (çok dilli)
$stmt = $pdo->prepare("
    SELECT e.*, 
           COALESCE(et.title, et_default.title) as title,
           COALESCE(et.description, et_default.description) as description
    FROM events e 
    LEFT JOIN event_translations et ON e.id = et.event_id AND et.language_code = ?
    LEFT JOIN event_translations et_default ON e.id = et_default.event_id AND et_default.language_code = 'tr'
    ORDER BY e.event_date ASC
");
$stmt->execute([$currentLang]);
$events = $stmt->fetchAll();
?>

<!-- Modern CSS -->
<style>
.events-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 6rem 0;
    text-align: center;
}

.event-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    margin-bottom: 2rem;
}

.event-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 30px 60px rgba(0,0,0,0.15);
}

.event-image {
    height: 250px;
    background-size: cover;
    background-position: center;
    position: relative;
}

.event-date {
    position: absolute;
    top: 1rem;
    left: 1rem;
    background: rgba(0,0,0,0.8);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: bold;
}

.event-content {
    padding: 2rem;
}

.event-title {
    font-size: 1.5rem;
    font-weight: bold;
    color: #1f2937;
    margin-bottom: 1rem;
}

.event-description {
    color: #6b7280;
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

.event-meta {
    display: flex;
    align-items: center;
    color: #6b7280;
    font-size: 0.875rem;
    margin-bottom: 1rem;
}

.event-meta i {
    margin-right: 0.5rem;
    color: #3b82f6;
}

.event-status {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: bold;
    text-transform: uppercase;
}

.status-upcoming {
    background: #dbeafe;
    color: #1e40af;
}

.status-ongoing {
    background: #dcfce7;
    color: #166534;
}

.status-past {
    background: #f3f4f6;
    color: #6b7280;
}

.upcoming-events {
    background: #f8fafc;
    padding: 4rem 0;
}

.event-categories {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 1rem;
    margin-bottom: 3rem;
}

.category-btn {
    padding: 0.75rem 1.5rem;
    border: 2px solid #3b82f6;
    background: white;
    color: #3b82f6;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s ease;
    cursor: pointer;
    text-decoration: none;
}

.category-btn:hover,
.category-btn.active {
    background: #3b82f6;
    color: white;
}

.cta-section {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
    padding: 4rem 0;
    text-align: center;
}

.btn-primary {
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    color: white;
    padding: 1rem 2rem;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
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
    color: white;
    padding: 1rem 2rem;
    border: 2px solid white;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
    margin-left: 1rem;
}

.btn-secondary:hover {
    background: white;
    color: #11998e;
    transform: translateY(-2px);
}

.no-events {
    text-align: center;
    padding: 4rem 2rem;
    color: #6b7280;
}

.no-events i {
    font-size: 4rem;
    margin-bottom: 1rem;
    color: #d1d5db;
}
</style>

<!-- Hero Section -->
<section class="events-hero">
    <div class="container mx-auto px-4">
        <h1 class="text-5xl font-bold mb-4">Etkinlikler</h1>
        <p class="text-xl opacity-90 mb-8">Hotel Marina City'de düzenlenen özel etkinlikler</p>
        <p class="text-lg opacity-75">Unutulmaz anılar için özel etkinliklerimizi kaçırmayın</p>
    </div>
</section>

<!-- Yaklaşan Etkinlikler -->
<section class="upcoming-events">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Yaklaşan Etkinlikler</h2>
            <p class="text-xl text-gray-600">Özel etkinliklerimizi kaçırmayın</p>
        </div>
        
        <!-- Kategori Filtreleri -->
        <div class="event-categories">
            <a href="#" class="category-btn active" data-category="all">Tümü</a>
            <a href="#" class="category-btn" data-category="special">Özel Günler</a>
            <a href="#" class="category-btn" data-category="entertainment">Eğlence</a>
            <a href="#" class="category-btn" data-category="business">İş Etkinlikleri</a>
            <a href="#" class="category-btn" data-category="wedding">Düğün</a>
        </div>
        
        <!-- Etkinlikler Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="eventsGrid">
            <?php if (!empty($events)): ?>
                <?php foreach ($events as $event): ?>
                <div class="event-card" data-category="special">
                    <div class="event-image" style="background-image: url('<?php echo $event['featured_image'] ? 'uploads/' . $event['featured_image'] : 'https://images.unsplash.com/photo-1519167758481-83f1426e6b1c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'; ?>')">
                        <div class="event-date">
                            <?php echo date('d M', strtotime($event['event_date'])); ?>
                        </div>
                    </div>
                    <div class="event-content">
                        <h3 class="event-title"><?php echo htmlspecialchars($event['title']); ?></h3>
                        <p class="event-description"><?php echo htmlspecialchars(substr($event['description'], 0, 120)) . '...'; ?></p>
                        <div class="event-meta">
                            <i class="fas fa-calendar"></i>
                            <span><?php echo date('d.m.Y H:i', strtotime($event['event_date'])); ?></span>
                            <i class="fas fa-map-marker-alt ml-4"></i>
                            <span>Hotel Marina City</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="event-status status-upcoming">Yaklaşan</span>
                            <button class="btn-primary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                Detaylar
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Örnek etkinlikler -->
                <div class="event-card" data-category="special">
                    <div class="event-image" style="background-image: url('https://images.unsplash.com/photo-1519167758481-83f1426e6b1c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80')">
                        <div class="event-date">25 Ara</div>
                    </div>
                    <div class="event-content">
                        <h3 class="event-title">Noel Kutlaması</h3>
                        <p class="event-description">Özel Noel menüsü ve canlı müzik eşliğinde unutulmaz bir gece. Ailece eğlenmek için ideal bir etkinlik.</p>
                        <div class="event-meta">
                            <i class="fas fa-calendar"></i>
                            <span>25.12.2024 20:00</span>
                            <i class="fas fa-map-marker-alt ml-4"></i>
                            <span>Ana Restoran</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="event-status status-upcoming">Yaklaşan</span>
                            <button class="btn-primary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                Detaylar
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="event-card" data-category="entertainment">
                    <div class="event-image" style="background-image: url('https://images.unsplash.com/photo-1511795409834-ef04bbd61622?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80')">
                        <div class="event-date">31 Ara</div>
                    </div>
                    <div class="event-content">
                        <h3 class="event-title">Yılbaşı Partisi</h3>
                        <p class="event-description">Yeni yıla özel kokteyl menüsü ve DJ performansı. Gece yarısına kadar sürecek eğlence dolu bir gece.</p>
                        <div class="event-meta">
                            <i class="fas fa-calendar"></i>
                            <span>31.12.2024 22:00</span>
                            <i class="fas fa-map-marker-alt ml-4"></i>
                            <span>Rooftop Bar</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="event-status status-upcoming">Yaklaşan</span>
                            <button class="btn-primary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                Detaylar
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="event-card" data-category="special">
                    <div class="event-image" style="background-image: url('https://images.unsplash.com/photo-1511795409834-ef04bbd61622?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80')">
                        <div class="event-date">14 Şub</div>
                    </div>
                    <div class="event-content">
                        <h3 class="event-title">Sevgililer Günü Özel</h3>
                        <p class="event-description">Romantik akşam yemeği ve özel çift masaları. Sevgilinizle unutulmaz bir akşam geçirin.</p>
                        <div class="event-meta">
                            <i class="fas fa-calendar"></i>
                            <span>14.02.2025 19:00</span>
                            <i class="fas fa-map-marker-alt ml-4"></i>
                            <span>Romantik Restoran</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="event-status status-upcoming">Yaklaşan</span>
                            <button class="btn-primary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                Detaylar
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="event-card" data-category="business">
                    <div class="event-image" style="background-image: url('https://images.unsplash.com/photo-1511795409834-ef04bbd61622?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80')">
                        <div class="event-date">15 Mar</div>
                    </div>
                    <div class="event-content">
                        <h3 class="event-title">İş Toplantısı</h3>
                        <p class="event-description">Profesyonel iş toplantıları için özel salonlarımız. Modern teknoloji ve konforlu ortam.</p>
                        <div class="event-meta">
                            <i class="fas fa-calendar"></i>
                            <span>15.03.2025 09:00</span>
                            <i class="fas fa-map-marker-alt ml-4"></i>
                            <span>Toplantı Salonu</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="event-status status-upcoming">Yaklaşan</span>
                            <button class="btn-primary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                Detaylar
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="event-card" data-category="wedding">
                    <div class="event-image" style="background-image: url('https://images.unsplash.com/photo-1519167758481-83f1426e6b1c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80')">
                        <div class="event-date">20 Nis</div>
                    </div>
                    <div class="event-content">
                        <h3 class="event-title">Düğün Organizasyonu</h3>
                        <p class="event-description">Hayalinizdeki düğün için özel organizasyon hizmeti. Her detayı düşünülmüş unutulmaz bir gün.</p>
                        <div class="event-meta">
                            <i class="fas fa-calendar"></i>
                            <span>20.04.2025 16:00</span>
                            <i class="fas fa-map-marker-alt ml-4"></i>
                            <span>Düğün Salonu</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="event-status status-upcoming">Yaklaşan</span>
                            <button class="btn-primary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                Detaylar
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="event-card" data-category="entertainment">
                    <div class="event-image" style="background-image: url('https://images.unsplash.com/photo-1511795409834-ef04bbd61622?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80')">
                        <div class="event-date">01 May</div>
                    </div>
                    <div class="event-content">
                        <h3 class="event-title">Canlı Müzik Gecesi</h3>
                        <p class="event-description">Yerel sanatçıların performansları ile canlı müzik gecesi. Eğlenceli ve keyifli bir akşam.</p>
                        <div class="event-meta">
                            <i class="fas fa-calendar"></i>
                            <span>01.05.2025 21:00</span>
                            <i class="fas fa-map-marker-alt ml-4"></i>
                            <span>Lobby Bar</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="event-status status-upcoming">Yaklaşan</span>
                            <button class="btn-primary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                Detaylar
                            </button>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-4">Etkinliklerimizi Kaçırmayın</h2>
        <p class="text-xl mb-8 opacity-90">Özel etkinliklerimizden haberdar olmak için bültenimize abone olun</p>
        <a href="rezervasyon.php" class="btn-primary">
            <i class="fas fa-calendar-check mr-2"></i>Rezervasyon Yap
        </a>
        <a href="?page=iletisim" class="btn-secondary">
            <i class="fas fa-envelope mr-2"></i>İletişime Geç
        </a>
    </div>
</section>

<script>
// Kategori filtreleme
document.querySelectorAll('.category-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Aktif butonu güncelle
        document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        
        // Kategori filtresi
        const category = this.getAttribute('data-category');
        const events = document.querySelectorAll('.event-card');
        
        events.forEach(event => {
            if (category === 'all' || event.getAttribute('data-category') === category) {
                event.style.display = 'block';
            } else {
                event.style.display = 'none';
            }
        });
    });
});
</script>
