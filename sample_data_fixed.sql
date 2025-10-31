-- Oda Tipleri
INSERT INTO room_types (capacity, base_price, currency, featured_image) VALUES 
(2, 500, 'TL', 'deluxe-room.jpg'),
(4, 800, 'TL', 'suite-room.jpg'),
(2, 300, 'TL', 'standard-room.jpg'),
(6, 1200, 'TL', 'presidential-suite.jpg');

-- Oda Tipi Çevirileri
INSERT INTO room_type_translations (room_type_id, language_code, name, description) VALUES 
(1, 'tr', 'Deluxe Oda', 'Modern ve konforlu deluxe odamızda rahat edin. Şehir manzaralı balkon ve lüks banyo ile.'),
(2, 'tr', 'Suit Oda', 'Geniş ve ferah suit odamız aileler için ideal. Ayrı oturma alanı ve mini bar.'),
(3, 'tr', 'Standart Oda', 'Konforlu standart odamızda ekonomik konaklama. Tüm temel ihtiyaçlarınız karşılanır.'),
(4, 'tr', 'Presidential Suite', 'En lüks konaklama deneyimi. Geniş salon, yatak odası ve özel hizmetler.');

-- Fiziksel Odalar
INSERT INTO rooms (room_number, room_type_id, status, created_at) VALUES 
('101', 1, 'available', NOW()),
('102', 1, 'available', NOW()),
('103', 1, 'available', NOW()),
('201', 2, 'available', NOW()),
('202', 2, 'available', NOW()),
('301', 3, 'available', NOW()),
('302', 3, 'available', NOW()),
('303', 3, 'available', NOW()),
('401', 4, 'available', NOW());

-- Hizmetler (mevcut yapıya göre)
INSERT INTO services (price, description_tr, icon_class) VALUES 
(0, 'Tüm otel genelinde ücretsiz yüksek hızlı internet erişimi.', 'fas fa-wifi'),
(0, 'Dünya mutfağından lezzetler ve özel kokteyller.', 'fas fa-utensils'),
(150, 'Profesyonel masaj ve wellness hizmetleri.', 'fas fa-spa'),
(0, 'Açık ve kapalı havuzlarımızda rahatlayın.', 'fas fa-swimming-pool'),
(50, 'Araç park hizmeti ve güvenli otopark.', 'fas fa-car'),
(0, '24/7 konuk hizmetleri ve rezervasyon desteği.', 'fas fa-concierge-bell'),
(0, 'Modern spor salonu ve kişisel antrenör.', 'fas fa-dumbbell'),
(100, 'Havaalanı transfer hizmeti ve VIP karşılama.', 'fas fa-plane');

-- Etkinlikler
INSERT INTO events (event_date, featured_image, is_published, created_at) VALUES 
('2024-12-25 20:00:00', 'christmas-event.jpg', 1, NOW()),
('2024-12-31 22:00:00', 'new-year-event.jpg', 1, NOW()),
('2025-01-14 19:00:00', 'valentine-event.jpg', 1, NOW());

-- Etkinlik Çevirileri
INSERT INTO event_translations (event_id, language_code, title, description, location) VALUES 
(1, 'tr', 'Noel Kutlaması', 'Özel Noel menüsü ve canlı müzik eşliğinde unutulmaz bir gece.', 'Ana Restoran'),
(2, 'tr', 'Yılbaşı Partisi', 'Yeni yıla özel kokteyl menüsü ve DJ performansı.', 'Rooftop Bar'),
(3, 'tr', 'Sevgililer Günü Özel', 'Romantik akşam yemeği ve özel çift masaları.', 'Romantik Restoran');

-- Ana Sayfa SEO
INSERT INTO homepage_seo (meta_title, meta_description, meta_keywords, og_title, og_description, og_image) VALUES 
('Hotel Marina City - Lüks Konaklama Deneyimi', 'İstanbul\'da lüks konaklama deneyimi. Modern odalar, spa hizmetleri ve dünya mutfağından lezzetler.', 'otel, istanbul, lüks, konaklama, spa, restoran', 'Hotel Marina City - Lüks Konaklama', 'İstanbul\'da unutulmaz konaklama deneyimi', 'hotel-marina-city-og.jpg');

-- Site Ayarları
INSERT INTO settings (setting_key, setting_value) VALUES 
('site_name', 'Hotel Marina City'),
('contact_phone', '+90 212 555 0123'),
('contact_email', 'info@hotelmarinacity.com'),
('contact_address', 'Marina Caddesi No:123, Beşiktaş/İstanbul'),
('social_facebook', 'https://facebook.com/hotelmarinacity'),
('social_instagram', 'https://instagram.com/hotelmarinacity'),
('social_twitter', 'https://twitter.com/hotelmarinacity'),
('reservation_bar_active', '1'),
('header_transparent', '1');

-- Ana Sayfa Bölümleri
INSERT INTO homepage_sections (title, content, display_order, is_active, created_at) VALUES 
('Hoş Geldiniz', 'Hotel Marina City\'ye hoş geldiniz. Lüks konaklama deneyimi ve unutulmaz anılar için ideal destinasyon.', 1, 1, NOW()),
('Hizmetlerimiz', 'Size özel hizmetlerimizle konforunuzu artırıyoruz. Spa, restoran, fitness center ve daha fazlası.', 2, 1, NOW()),
('Odalarımız', 'Her zevke uygun konforlu konaklama seçenekleri. Modern ve şık tasarımlı odalarımızda rahat edin.', 3, 1, NOW());

-- Ana Sayfa Özellikleri
INSERT INTO homepage_features (title, description, icon, display_order, is_active, created_at) VALUES 
('Lüks Odalar', 'Modern ve konforlu odalarımızda rahat edin', 'fas fa-bed', 1, 1, NOW()),
('Gurme Mutfak', 'Dünya mutfağından lezzetler sunuyoruz', 'fas fa-utensils', 2, 1, NOW()),
('Spa & Wellness', 'Rahatlamak için profesyonel spa hizmetleri', 'fas fa-spa', 3, 1, NOW()),
('24/7 Hizmet', 'Her zaman yanınızda olan konuk hizmetleri', 'fas fa-concierge-bell', 4, 1, NOW());

-- Ana Sayfa İstatistikleri
INSERT INTO homepage_stats (number, label, display_order, is_active, created_at) VALUES 
('500+', 'Mutlu Misafir', 1, 1, NOW()),
('50+', 'Lüks Oda', 2, 1, NOW()),
('15+', 'Yıllık Deneyim', 3, 1, NOW()),
('98%', 'Memnuniyet Oranı', 4, 1, NOW());

-- Ana Sayfa CTA
INSERT INTO homepage_cta (title, description, button_text, button_url, display_order, is_active, created_at) VALUES 
('Hemen Rezervasyon Yapın', 'Unutulmaz bir konaklama deneyimi için bugün rezervasyon yapın', 'Rezervasyon Yap', 'rezervasyon.php', 1, 1, NOW());
