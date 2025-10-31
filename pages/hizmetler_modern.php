<?php
// pages/hizmetler_modern.php - Modern hizmetler sayfası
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
$data['title'] = 'Hizmetlerimiz - Hotel Marina City';

// Hizmetleri çek (çok dilli)
$stmt = $pdo->prepare("
    SELECT s.*, 
           COALESCE(st.title, st_default.title, s.title) as title,
           COALESCE(st.description, st_default.description, s.description_tr) as description
    FROM services s 
    LEFT JOIN service_translations st ON s.id = st.service_id AND st.language_code = ?
    LEFT JOIN service_translations st_default ON s.id = st_default.service_id AND st_default.language_code = 'tr'
    ORDER BY s.id ASC
");
$stmt->execute([$currentLang]);
$services = $stmt->fetchAll();
?>

<!-- Modern CSS -->
<style>
.services-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 6rem 0;
    text-align: center;
}

.service-card {
    background: white;
    border-radius: 20px;
    padding: 3rem 2rem;
    text-align: center;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    margin-bottom: 2rem;
}

.service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 30px 60px rgba(0,0,0,0.15);
}

.service-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 2rem;
    color: white;
    font-size: 2rem;
}

.service-title {
    font-size: 1.5rem;
    font-weight: bold;
    color: #1f2937;
    margin-bottom: 1rem;
}

.service-description {
    color: #6b7280;
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

.service-price {
    font-size: 1.25rem;
    font-weight: bold;
    color: #059669;
    margin-bottom: 1rem;
}

.amenities-section {
    background: #f8fafc;
    padding: 4rem 0;
}

.amenity-item {
    display: flex;
    align-items: center;
    padding: 1rem;
    background: white;
    border-radius: 10px;
    margin-bottom: 1rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    transition: transform 0.3s ease;
}

.amenity-item:hover {
    transform: translateX(10px);
}

.amenity-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    color: white;
    font-size: 1.25rem;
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
</style>

<!-- Hero Section -->
<section class="services-hero">
    <div class="container mx-auto px-4">
        <h1 class="text-5xl font-bold mb-4">Hizmetlerimiz</h1>
        <p class="text-xl opacity-90 mb-8">Size özel hizmetlerle konforunuzu artırıyoruz</p>
        <p class="text-lg opacity-75">Hotel Marina City'de unutulmaz bir konaklama deneyimi için her detayı düşündük</p>
    </div>
</section>

<!-- Ana Hizmetler -->
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Premium Hizmetlerimiz</h2>
            <p class="text-xl text-gray-600">Konforunuz için özel olarak tasarlanmış hizmetler</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Ücretsiz WiFi -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-wifi"></i>
                </div>
                <h3 class="service-title">Ücretsiz WiFi</h3>
                <p class="service-description">Tüm otel genelinde ücretsiz yüksek hızlı internet erişimi. İş seyahatlerinizde veya kişisel kullanımınızda kesintisiz bağlantı.</p>
                <div class="service-price">Ücretsiz</div>
            </div>
            
            <!-- Restoran & Bar -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-utensils"></i>
                </div>
                <h3 class="service-title">Restoran & Bar</h3>
                <p class="service-description">Dünya mutfağından lezzetler ve özel kokteyller. Uzman şeflerimizin hazırladığı özel menülerle damak zevkinize hitap ediyoruz.</p>
                <div class="service-price">Menüye Göre</div>
            </div>
            
            <!-- Spa & Wellness -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-spa"></i>
                </div>
                <h3 class="service-title">Spa & Wellness</h3>
                <p class="service-description">Profesyonel masaj ve wellness hizmetleri. Uzman terapistlerimizle rahatlamak ve yenilenmek için ideal ortam.</p>
                <div class="service-price">₺150 - ₺500</div>
            </div>
            
            <!-- Yüzme Havuzu -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-swimming-pool"></i>
                </div>
                <h3 class="service-title">Yüzme Havuzu</h3>
                <p class="service-description">Açık ve kapalı havuzlarımızda rahatlayın. Yıl boyunca kullanabileceğiniz modern havuz tesislerimiz.</p>
                <div class="service-price">Ücretsiz</div>
            </div>
            
            <!-- Valet Park -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-car"></i>
                </div>
                <h3 class="service-title">Valet Park</h3>
                <p class="service-description">Araç park hizmeti ve güvenli otopark. Araçlarınız güvenli ellerde, siz sadece konforunuzun keyfini çıkarın.</p>
                <div class="service-price">₺50/gün</div>
            </div>
            
            <!-- Concierge -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-concierge-bell"></i>
                </div>
                <h3 class="service-title">Concierge</h3>
                <p class="service-description">24/7 konuk hizmetleri ve rezervasyon desteği. Her ihtiyacınız için yanınızda olan profesyonel ekibimiz.</p>
                <div class="service-price">Ücretsiz</div>
            </div>
            
            <!-- Fitness Center -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-dumbbell"></i>
                </div>
                <h3 class="service-title">Fitness Center</h3>
                <p class="service-description">Modern spor salonu ve kişisel antrenör. Sağlıklı yaşam için ihtiyacınız olan tüm ekipmanlar.</p>
                <div class="service-price">Ücretsiz</div>
            </div>
            
            <!-- Havaalanı Servisi -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-plane"></i>
                </div>
                <h3 class="service-title">Havaalanı Servisi</h3>
                <p class="service-description">Havaalanı transfer hizmeti ve VIP karşılama. Konforlu araçlarla güvenli transfer hizmeti.</p>
                <div class="service-price">₺100 - ₺200</div>
            </div>
            
            <!-- Oda Servisi -->
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-bed"></i>
                </div>
                <h3 class="service-title">24 Saat Oda Servisi</h3>
                <p class="service-description">Günün her saati oda servisi. Lezzetli yemeklerinizi odanızda rahatça yiyebilirsiniz.</p>
                <div class="service-price">Menüye Göre</div>
            </div>
        </div>
    </div>
</section>

<!-- Otel Olanakları -->
<section class="amenities-section">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Otel Olanakları</h2>
            <p class="text-xl text-gray-600">Konforunuz için düşünülmüş her detay</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="amenity-item">
                <div class="amenity-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800">24 Saat Güvenlik</h3>
                    <p class="text-gray-600">Güvenliğiniz için 7/24 güvenlik hizmeti</p>
                </div>
            </div>
            
            <div class="amenity-item">
                <div class="amenity-icon">
                    <i class="fas fa-credit-card"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800">Kredi Kartı Ödemeleri</h3>
                    <p class="text-gray-600">Tüm ödemelerinizi kredi kartı ile yapabilirsiniz</p>
                </div>
            </div>
            
            <div class="amenity-item">
                <div class="amenity-icon">
                    <i class="fas fa-baby"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800">Bebek Bakım Hizmeti</h3>
                    <p class="text-gray-600">Aileler için özel bebek bakım hizmeti</p>
                </div>
            </div>
            
            <div class="amenity-item">
                <div class="amenity-icon">
                    <i class="fas fa-tshirt"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800">Çamaşır Hizmeti</h3>
                    <p class="text-gray-600">Profesyonel çamaşır ve ütü hizmeti</p>
                </div>
            </div>
            
            <div class="amenity-item">
                <div class="amenity-icon">
                    <i class="fas fa-taxi"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800">Taksi Çağırma</h3>
                    <p class="text-gray-600">İstediğiniz yere güvenli taksi hizmeti</p>
                </div>
            </div>
            
            <div class="amenity-item">
                <div class="amenity-icon">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800">Alışveriş Hizmeti</h3>
                    <p class="text-gray-600">İhtiyaçlarınız için alışveriş hizmeti</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-4">Hizmetlerimizi Deneyimleyin</h2>
        <p class="text-xl mb-8 opacity-90">Unutulmaz bir konaklama deneyimi için bugün rezervasyon yapın</p>
        <a href="rezervasyon.php" class="btn-primary">
            <i class="fas fa-calendar-check mr-2"></i>Rezervasyon Yap
        </a>
        <a href="?page=iletisim" class="btn-secondary">
            <i class="fas fa-phone mr-2"></i>İletişime Geç
        </a>
    </div>
</section>
