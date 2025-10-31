<?php
// pages/iletisim_modern.php - Modern iletişim sayfası
$pdo = $GLOBALS['pdo'] ?? null;

if (!$pdo) {
    require_once __DIR__ . '/../config.php';
    $pdo = $GLOBALS['pdo'];
}

// Sayfa başlığını ayarla
$data['title'] = 'İletişim - Hotel Marina City';

// İletişim bilgilerini çek
$contact_info = $pdo->query("SELECT * FROM settings WHERE setting_key LIKE 'contact_%'")->fetchAll();
$contact_data = [];
foreach ($contact_info as $setting) {
    $contact_data[$setting['setting_key']] = $setting['setting_value'];
}
?>

<!-- Modern CSS -->
<style>
.contact-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 6rem 0;
    text-align: center;
}

.contact-info-card {
    background: white;
    border-radius: 20px;
    padding: 3rem 2rem;
    text-align: center;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    margin-bottom: 2rem;
}

.contact-info-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 30px 60px rgba(0,0,0,0.15);
}

.contact-icon {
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

.contact-title {
    font-size: 1.5rem;
    font-weight: bold;
    color: #1f2937;
    margin-bottom: 1rem;
}

.contact-detail {
    color: #6b7280;
    font-size: 1.1rem;
    margin-bottom: 0.5rem;
}

.contact-form {
    background: white;
    border-radius: 20px;
    padding: 3rem;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
}

.form-group {
    margin-bottom: 2rem;
}

.form-label {
    display: block;
    font-weight: 600;
    color: #374151;
    margin-bottom: 0.5rem;
}

.form-input {
    width: 100%;
    padding: 1rem;
    border: 2px solid #e5e7eb;
    border-radius: 10px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
}

.form-input:focus {
    outline: none;
    border-color: #3b82f6;
}

.form-textarea {
    width: 100%;
    padding: 1rem;
    border: 2px solid #e5e7eb;
    border-radius: 10px;
    font-size: 1rem;
    min-height: 120px;
    resize: vertical;
    transition: border-color 0.3s ease;
}

.form-textarea:focus {
    outline: none;
    border-color: #3b82f6;
}

.btn-submit {
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    color: white;
    padding: 1rem 2rem;
    border: none;
    border-radius: 50px;
    font-weight: 600;
    font-size: 1.1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 100%;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3);
}

.map-section {
    background: #f8fafc;
    padding: 4rem 0;
}

.map-container {
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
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

.social-links {
    display: flex;
    justify-content: center;
    gap: 1rem;
    margin-top: 2rem;
}

.social-link {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-decoration: none;
    transition: transform 0.3s ease;
}

.social-link:hover {
    transform: translateY(-5px);
    color: white;
}
</style>

<!-- Hero Section -->
<section class="contact-hero">
    <div class="container mx-auto px-4">
        <h1 class="text-5xl font-bold mb-4">İletişim</h1>
        <p class="text-xl opacity-90 mb-8">Bizimle iletişime geçin</p>
        <p class="text-lg opacity-75">Sorularınız için 7/24 hizmetinizdeyiz</p>
    </div>
</section>

<!-- İletişim Bilgileri -->
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">İletişim Bilgileri</h2>
            <p class="text-xl text-gray-600">Size ulaşabileceğiniz tüm kanallar</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Telefon -->
            <div class="contact-info-card">
                <div class="contact-icon">
                    <i class="fas fa-phone"></i>
                </div>
                <h3 class="contact-title">Telefon</h3>
                <p class="contact-detail">+90 212 555 0123</p>
                <p class="contact-detail">+90 212 555 0124</p>
                <p class="text-sm text-gray-500">7/24 Rezervasyon</p>
            </div>
            
            <!-- E-posta -->
            <div class="contact-info-card">
                <div class="contact-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3 class="contact-title">E-posta</h3>
                <p class="contact-detail">info@hotelmarinacity.com</p>
                <p class="contact-detail">reservasyon@hotelmarinacity.com</p>
                <p class="text-sm text-gray-500">24 Saat İçinde Yanıt</p>
            </div>
            
            <!-- Adres -->
            <div class="contact-info-card">
                <div class="contact-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3 class="contact-title">Adres</h3>
                <p class="contact-detail">Marina Caddesi No:123</p>
                <p class="contact-detail">Beşiktaş, İstanbul</p>
                <p class="text-sm text-gray-500">Türkiye</p>
            </div>
            
            <!-- Çalışma Saatleri -->
            <div class="contact-info-card">
                <div class="contact-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3 class="contact-title">Çalışma Saatleri</h3>
                <p class="contact-detail">Pazartesi - Pazar</p>
                <p class="contact-detail">00:00 - 23:59</p>
                <p class="text-sm text-gray-500">7/24 Hizmet</p>
            </div>
        </div>
    </div>
</section>

<!-- İletişim Formu ve Harita -->
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- İletişim Formu -->
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Bize Mesaj Gönderin</h2>
                <p class="text-gray-600 mb-8">Sorularınız, önerileriniz veya rezervasyon talepleriniz için formu doldurun.</p>
                
                <form class="contact-form" action="contact_handler.php" method="POST">
                    <div class="form-group">
                        <label class="form-label" for="name">Ad Soyad *</label>
                        <input type="text" id="name" name="name" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="email">E-posta *</label>
                        <input type="email" id="email" name="email" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="phone">Telefon</label>
                        <input type="tel" id="phone" name="phone" class="form-input">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="subject">Konu *</label>
                        <select id="subject" name="subject" class="form-input" required>
                            <option value="">Konu Seçin</option>
                            <option value="rezervasyon">Rezervasyon</option>
                            <option value="hizmet">Hizmet Hakkında</option>
                            <option value="etkinlik">Etkinlik</option>
                            <option value="şikayet">Şikayet</option>
                            <option value="öneri">Öneri</option>
                            <option value="diğer">Diğer</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="message">Mesaj *</label>
                        <textarea id="message" name="message" class="form-textarea" placeholder="Mesajınızı buraya yazın..." required></textarea>
                    </div>
                    
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane mr-2"></i>Mesaj Gönder
                    </button>
                </form>
            </div>
            
            <!-- Harita ve Sosyal Medya -->
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Konumumuz</h2>
                <p class="text-gray-600 mb-8">Hotel Marina City'nin konumunu haritada görebilirsiniz.</p>
                
                <!-- Harita -->
                <div class="map-container mb-8">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3009.1234567890!2d29.0123456!3d41.0123456!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDHCsDAwJzQ0LjQiTiAyOcKwMDAnNDQuNCJF!5e0!3m2!1str!2str!4v1234567890123!5m2!1str!2str" 
                        width="100%" 
                        height="300" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>
                
                <!-- Sosyal Medya -->
                <div class="text-center">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Sosyal Medyada Takip Edin</h3>
                    <div class="social-links">
                        <a href="#" class="social-link">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-link">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-link">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-link">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="social-link">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SSS Bölümü -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Sıkça Sorulan Sorular</h2>
            <p class="text-xl text-gray-600">En çok merak edilen sorular ve cevapları</p>
        </div>
        
        <div class="max-w-4xl mx-auto">
            <div class="space-y-6">
                <div class="bg-white rounded-lg p-6 shadow-md">
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Check-in ve check-out saatleri nelerdir?</h3>
                    <p class="text-gray-600">Check-in saati 14:00, check-out saati 12:00'dır. Erken check-in veya geç check-out talepleriniz için lütfen önceden iletişime geçin.</p>
                </div>
                
                <div class="bg-white rounded-lg p-6 shadow-md">
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Rezervasyon iptali nasıl yapılır?</h3>
                    <p class="text-gray-600">Rezervasyonunuzu 24 saat öncesine kadar ücretsiz olarak iptal edebilirsiniz. Daha detaylı bilgi için rezervasyon koşullarımızı inceleyebilirsiniz.</p>
                </div>
                
                <div class="bg-white rounded-lg p-6 shadow-md">
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Otelde evcil hayvan kabul ediliyor mu?</h3>
                    <p class="text-gray-600">Evet, belirli koşullar altında evcil hayvan kabul ediyoruz. Rezervasyon yaparken lütfen evcil hayvan bilgisini belirtin.</p>
                </div>
                
                <div class="bg-white rounded-lg p-6 shadow-md">
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Otelde ücretsiz WiFi var mı?</h3>
                    <p class="text-gray-600">Evet, tüm otel genelinde ücretsiz yüksek hızlı WiFi hizmeti sunuyoruz.</p>
                </div>
                
                <div class="bg-white rounded-lg p-6 shadow-md">
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Havaalanı transfer hizmeti var mı?</h3>
                    <p class="text-gray-600">Evet, havaalanı transfer hizmetimiz mevcuttur. Rezervasyon yaparken bu hizmeti talep edebilirsiniz.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-4">Hemen Rezervasyon Yapın</h2>
        <p class="text-xl mb-8 opacity-90">Unutulmaz bir konaklama deneyimi için bugün rezervasyon yapın</p>
        <a href="rezervasyon.php" class="btn-primary">
            <i class="fas fa-calendar-check mr-2"></i>Rezervasyon Yap
        </a>
        <a href="tel:+902125550123" class="btn-secondary">
            <i class="fas fa-phone mr-2"></i>Hemen Ara
        </a>
    </div>
</section>
