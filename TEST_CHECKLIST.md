# Test Checklist - Çok Dilli Otel Sitesi

## 🔍 Kurulum Öncesi Kontroller

- [ ] Tüm dosyalar sunucuya yüklendi
- [ ] Dosya izinleri doğru ayarlandı (755)
- [ ] Veritabanı SQL scripti çalıştırıldı
- [ ] PHP versiyon 7.2 veya üzeri

## 🌐 Dil Sistemi Testleri

### Ana Sayfa Testleri
- [ ] Ana sayfa açılıyor
- [ ] Dil seçici görünüyor (sağ üst köşede)
- [ ] Dil seçiciye tıklanınca dropdown açılıyor
- [ ] 5 dil seçeneği görünüyor (TR, EN, DE, RU, AR)
- [ ] Bayrak ikonları doğru görünüyor
- [ ] Dil isimler doğru yazılmış

### Dil Değiştirme Testleri
- [ ] Türkçe seçildiğinde içerik Türkçe
- [ ] İngilizce seçildiğinde URL'de ?lang=en parametresi var
- [ ] Almanca seçildiğinde içerik değişiyor
- [ ] Rusça seçildiğinde Kiril alfabesi doğru görünüyor
- [ ] Arapça seçildiğinde sayfa RTL (sağdan sola) oluyor
- [ ] Dil değişikliği sayfa yenilemeden sonra korunuyor (cookie)

### Çeviri Testleri
- [ ] Slider başlıkları dil değiştikçe değişiyor
- [ ] Slider alt başlıkları çevriliyor
- [ ] Buton metinleri çevriliyor
- [ ] Section başlıkları çevriliyor
- [ ] Feature başlıkları ve açıklamaları çevriliyor
- [ ] İstatistik etiketleri çevriliyor
- [ ] CTA başlıkları ve butonları çevriliyor

### Menü ve Navigation Testleri
- [ ] Header menü öğeleri çevrilmiş
- [ ] Footer bölümü çevrilmiş
- [ ] Rezervasyon formu etiketleri çevrilmiş
- [ ] "Giriş Tarihi" → "Check In" çevirisi çalışıyor
- [ ] "Çıkış Tarihi" → "Check Out" çevirisi çalışıyor
- [ ] "Oda Ara" → "Search Rooms" çevirisi çalışıyor

## 📱 Mobil Uyumluluk Testleri

### Responsive Design
- [ ] Mobilde (< 768px) hamburger menü görünüyor
- [ ] Hamburger menüye tıklanınca yan menü açılıyor
- [ ] Yan menü animasyonlu açılıyor (slide-in)
- [ ] Yan menü dışına tıklanınca kapanıyor
- [ ] X butonuyla menü kapanıyor
- [ ] Dil seçici mobilde çalışıyor

### Tablet Testleri (768px)
- [ ] Layout düzgün görünüyor
- [ ] Menü öğeleri sığıyor
- [ ] Slider yüksekliği uygun
- [ ] Grid'ler doğru kolonlara bölünmüş

### Desktop Testleri (> 769px)
- [ ] Hamburger menü gizli
- [ ] Desktop menü görünüyor
- [ ] Tüm öğeler yan yana
- [ ] Hover efektleri çalışıyor

## 🎨 Admin Panel Testleri

### Giriş ve Erişim
- [ ] Admin paneline giriş yapılabiliyor
- [ ] homepage-management.php açılıyor
- [ ] Dil tabs görünüyor

### Slider Yönetimi
- [ ] Yeni slider ekle modalı açılıyor
- [ ] Dil sekmeler görünüyor (TR | EN | DE | RU | AR)
- [ ] Sekme değiştirme çalışıyor
- [ ] Her dil için ayrı input alanları var
- [ ] Türkçe sekmesinde başlık girilebiliyor
- [ ] İngilizce sekmesinde başlık girilebiliyor
- [ ] Resim yükleme çalışıyor
- [ ] Slider kaydediliyor
- [ ] Veritabanında çevir iler doğru kaydoluyor

### Section Yönetimi
- [ ] Yeni section ekle modalı açılıyor
- [ ] Dil sekmeleri çalışıyor
- [ ] CKEditor her dil için yükleniyor
- [ ] İçerik kaydediliyor
- [ ] Çeviriler veritabanına yazılıyor

### Feature Yönetimi
- [ ] Feature ekleme çalışıyor
- [ ] İkon seçimi çalışıyor
- [ ] Çeviriler kaydediliyor

### CTA Yönetimi
- [ ] CTA ekleme çalışıyor
- [ ] Arka plan rengi seçici çalışıyor
- [ ] Resim upload çalışıyor
- [ ] Çeviriler kaydediliyor

## 🗄️ Veritabanı Testleri

### Tablo Kontrolleri
```sql
-- Tabloların varlığını kontrol et
SHOW TABLES LIKE 'homepage_%_translations';
SHOW TABLES LIKE 'languages';

-- Kayıt sayılarını kontrol et
SELECT COUNT(*) FROM languages WHERE is_active = 1;
SELECT COUNT(*) FROM homepage_sliders_translations;
SELECT COUNT(*) FROM homepage_sections_translations;
SELECT COUNT(*) FROM homepage_features_translations;
```

- [ ] Tüm çeviri tabloları mevcut
- [ ] languages tablosunda 5 dil var
- [ ] Diller aktif (is_active = 1)
- [ ] Varsayılan dil TR olarak işaretli (is_default = 1)

### Veri Bütünlüğü
```sql
-- Çevirilerin doğru kaydolduğunu kontrol et
SELECT s.id, s.image_url, st.language_code, st.title 
FROM homepage_sliders s 
LEFT JOIN homepage_sliders_translations st ON s.id = st.slider_id;
```

- [ ] Her slider için çeviriler var
- [ ] Foreign key ilişkileri çalışıyor
- [ ] Cascade delete çalışıyor (slider silinince çevirileri de siliniyor)

## 🚀 Performance Testleri

### Sayfa Yükleme
- [ ] Ana sayfa 3 saniyeden kısa sürede yükleniyor
- [ ] Resimler optimize edilmiş
- [ ] CSS/JS dosyaları yükleniyor
- [ ] 404 hatası yok

### Database Queries
- [ ] Sayfa başına sorgu sayısı < 50
- [ ] N+1 query problemi yok
- [ ] Index'ler kullanılıyor

## 🔒 Güvenlik Testleri

### XSS Koruması
- [ ] Kullanıcı girişleri htmlspecialchars ile temizleniyor
- [ ] Admin paneli auth_check korumalı
- [ ] SQL injection koruması var (prepared statements)

### Session Yönetimi
- [ ] Session başlatılıyor
- [ ] Session güvenli şekilde saklanıyor
- [ ] Logout sonrası session temizleniyor

## 🎯 Kullanıcı Deneyimi Testleri

### Animasyonlar
- [ ] Dil dropdown smooth açılıyor/kapanıyor
- [ ] Mobil menü animasyonlu
- [ ] Hover efektleri yumuşak
- [ ] Sayfa geçişleri kesintisiz

### Kullanılabilirlik
- [ ] Dil seçmek kolay
- [ ] Menü öğeleri tıklanabilir boyutta
- [ ] Font boyutları okunabilir
- [ ] Renk kontrastları yeterli
- [ ] Erişilebilirlik standartlarına uygun

## 📊 SEO Testleri

### Meta Tags
- [ ] Lang attribute doğru dil kodunu gösteriyor
- [ ] Title tagları her dil için uygun
- [ ] Meta description çevrilmiş (ileride eklenecek)

### URL Yapısı
- [ ] Dil parametresi URL'de var (?lang=en)
- [ ] URL'ler temiz ve okunabilir
- [ ] hreflang tagları eklendi (ileride)

## ✅ Final Kontrol

- [ ] Tüm testler geçti
- [ ] Kritik bug yok
- [ ] Kullanıcı dokümanları hazır
- [ ] Backup alındı
- [ ] Sunucuda çalışıyor
- [ ] SSL sertifikası aktif (https)
- [ ] Analytics kuruldu (varsa)

---

## 📝 Test Sonuçları

**Test Tarihi:** _________________

**Test Eden:** _________________

**Sonuç:** 
- [ ] Başarılı ✅
- [ ] Hatalı ❌
- [ ] Kısmi ⚠️

**Notlar:**
_________________________________________________
_________________________________________________
_________________________________________________

---

## 🐛 Bulunan Hatalar

1. _______________________________________________
2. _______________________________________________
3. _______________________________________________

---

**İmza:** _________________  **Tarih:** _________________

