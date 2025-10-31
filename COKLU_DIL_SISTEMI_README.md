# Çok Dilli Sistem - Kurulum ve Kullanım Kılavuzu

## 🎉 Yapılan İyileştirmeler

### ✅ Tamamlanan Özellikler:

1. **Çok Dilli İçerik Yönetimi**
   - 5 dil desteği: Türkçe (TR), İngilizce (EN), Almanca (DE), Rusça (RU), Arapça (AR)
   - Ana sayfa için tam çeviri desteği
   - Otomatik dil algılama (tarayıcı dili, session, cookie)
   - RTL dil desteği (Arapça)

2. **Kullanıcı Arayüzü İyileştirmeleri**
   - Modern dil seçici dropdown (bayrak ikonları ile)
   - Mobil uyumlu responsive tasarım
   - Hamburger menü (mobil cihazlar için)
   - Smooth animasyonlar ve geçişler

3. **Çok Dilli Tablolar**
   - `homepage_sliders_translations` - Slider çevirileri
   - `homepage_sections_translations` - Bölüm çevirileri
   - `homepage_features_translations` - Özellik çevirileri
   - `homepage_stats_translations` - İstatistik çevirileri
   - `homepage_cta_translations` - CTA çevirileri
   - `languages` - Dil yönetimi tablosu

---

## 📋 Kurulum Adımları

### Adım 1: Veritabanı Tablolarını Oluştur

SQL dosyasını veritabanınıza çalıştırın:

**Yöntem 1: phpMyAdmin ile**
1. cPanel'e giriş yapın
2. phpMyAdmin'i açın
3. `u226523160_marina` veritabanını seçin
4. "SQL" sekmesine tıklayın
5. `sql/homepage_multilang_setup.sql` dosyasının içeriğini kopyalayıp yapıştırın
6. "Git" butonuna tıklayın

**Yöntem 2: Terminal ile (SSH)**
```bash
mysql -u u226523160_marina -p u226523160_marina < sql/homepage_multilang_setup.sql
# Şifre: 31Ultra31.
```

### Adım 2: Dosya İzinlerini Kontrol Edin

```bash
chmod 755 helpers/LanguageHelper.php
chmod 755 includes/language_selector.php
```

### Adım 3: Test Edin

1. Ana sayfanızı yenileyin: `https://yourdomain.com/`
2. Sağ üstte dil seçiciyi görmelisiniz (🇹🇷 TR)
3. Dil seçiciye tıklayıp başka bir dil seçin
4. Sayfa yenilendiğinde URL'de `?lang=en` gibi parametre göreceksiniz

---

## 🎨 Admin Panelinde Çok Dilli İçerik Girişi

### Mevcut İçerikleri Çevirme

Şu an için mevcut içerikler otomatik olarak **Türkçe (TR)** olarak kaydedilmiştir. Diğer diller için şu SQL komutlarını kullanabilirsiniz:

#### İngilizce Slider Eklemek:
```sql
INSERT INTO homepage_sliders_translations (slider_id, language_code, title, subtitle, button_text)
VALUES (1, 'en', 'Welcome to Hotel Marina City', 'Luxury accommodation and unforgettable memories', 'Book Now');
```

#### Almanca Bölüm Eklemek:
```sql
INSERT INTO homepage_sections_translations (section_id, language_code, section_title, section_subtitle, section_content)
VALUES (1, 'de', 'Über uns', 'Unser Luxushotel', '<p>Willkommen in unserem Hotel...</p>');
```

#### Rusça Özellik Eklemek:
```sql
INSERT INTO homepage_features_translations (feature_id, language_code, title, description)
VALUES (1, 'ru', 'Бесплатный WiFi', 'Высокоскоростной интернет во всем отеле');
```

### Admin Panel Entegrasyonu (Gelecek Güncelleme)

Admin paneline çok dilli içerik yönetimi eklemek için `admin/homepage-management.php` dosyasında şu değişiklikler yapılacak:

1. **Dil seçici tabs eklenecek** (TR | EN | DE | RU | AR)
2. **Her dil için ayrı form alanları** gösterilecek
3. **Çeviriler veritabanına kaydedilecek**

---

## 🌍 Desteklenen Diller

| Dil | Kod | Bayrak | Durum |
|-----|-----|---------|-------|
| Türkçe | `tr` | 🇹🇷 | ✅ Varsayılan |
| İngilizce | `en` | 🇬🇧 | ✅ Aktif |
| Almanca | `de` | 🇩🇪 | ✅ Aktif |
| Rusça | `ru` | 🇷🇺 | ✅ Aktif |
| Arapça | `ar` | 🇸🇦 | ✅ Aktif (RTL) |

---

## 📱 Mobil Uyumluluk

### Yapılan İyileştirmeler:
- ✅ Responsive header ve navigation
- ✅ Hamburger menü (mobil cihazlar için)
- ✅ Touch-friendly dil seçici
- ✅ Mobil-optimized slider'lar
- ✅ Fluid typography (font boyutları)
- ✅ Flexible grid layouts
- ✅ RTL dil desteği (Arapça)

### Breakpoint'ler:
- **Desktop**: 769px ve üzeri
- **Tablet**: 768px
- **Mobile**: 767px ve altı

---

## 🔧 Teknik Detaylar

### Dosya Yapısı:
```
public_html/
├── helpers/
│   └── LanguageHelper.php          # Çok dilli sistem yönetimi
├── includes/
│   ├── language_selector.php       # Dil seçici komponenti
│   └── layout.php                  # Ana layout (güncellendi)
├── pages/
│   └── anasayfa.php               # Ana sayfa (güncellendi)
├── sql/
│   └── homepage_multilang_setup.sql # Veritabanı kurulum scripti
└── index.php                       # Ana routing dosyası
```

### Dil Sistemi Çalışma Mantığı:

1. **Dil Tespiti:**
   ```
   URL parametresi (?lang=en)
   → Session ($_SESSION['language'])
   → Cookie ($_COOKIE['language'])
   → Tarayıcı dili ($_SERVER['HTTP_ACCEPT_LANGUAGE'])
   → Varsayılan dil (TR)
   ```

2. **Çeviri Çekme:**
   ```php
   $langHelper->getSliderTranslation($sliderId);
   $langHelper->getSectionTranslation($sectionId);
   $langHelper->getFeatureTranslation($featureId);
   ```

3. **Fallback Mekanizması:**
   - Eğer seçili dilde çeviri yoksa, varsayılan dile (TR) düşer
   - Hiçbir çeviri yoksa orijinal içeriği gösterir

---

## 📊 Veritabanı Şeması

### `languages` Tablosu:
```sql
id | code | name    | native_name | flag_icon | is_active | is_default
1  | tr   | Turkish | Türkçe      | 🇹🇷      | 1         | 1
2  | en   | English | English     | 🇬🇧      | 1         | 0
3  | de   | German  | Deutsch     | 🇩🇪      | 1         | 0
4  | ru   | Russian | Русский     | 🇷🇺      | 1         | 0
5  | ar   | Arabic  | العربية     | 🇸🇦      | 1         | 0
```

### Çeviri Tabloları:
Her çeviri tablosu şu yapıya sahiptir:
```sql
id | {entity}_id | language_code | {translated_fields}
```

Örnek:
```sql
id | slider_id | language_code | title            | subtitle        | button_text
1  | 1         | tr            | Hoş Geldiniz     | Lüks Konaklama  | Rezervasyon Yap
2  | 1         | en            | Welcome          | Luxury Stay     | Book Now
3  | 1         | de            | Willkommen       | Luxusaufenthalt | Jetzt buchen
```

---

## 🎯 Kullanım Örnekleri

### Statik Metin Çevirisi:
```php
// Header menüde
<?php echo $langHelper->t('home'); ?>        // Anasayfa / Home / Startseite
<?php echo $langHelper->t('contact'); ?>     // İletişim / Contact / Kontakt
<?php echo $langHelper->t('reservation'); ?> // Rezervasyon / Reservation / Buchung
```

### Dinamik İçerik Çevirisi:
```php
// Slider başlığı
$sliderTrans = $langHelper->getSliderTranslation($slider['id']);
$title = $sliderTrans['title'] ?? $slider['title'];
echo htmlspecialchars($title);
```

---

## 🚀 Sonraki Adımlar (İsteğe Bağlı)

1. **Admin Panel Entegrasyonu**
   - Çok dilli içerik giriş formu ekle
   - Dil seçici tabs ekle
   - Çeviri durumu göstergesi

2. **SEO İyileştirmeleri**
   - Dil-spesifik meta etiketleri
   - hreflang etiketleri ekle
   - Sitemap.xml çok dilli desteği

3. **Ek Özellikler**
   - Çeviri eksikliği uyarıları
   - Otomatik çeviri entegrasyonu (Google Translate API)
   - Çeviri yönetim paneli

---

## 🐛 Sorun Giderme

### Dil seçici görünmüyor?
1. Veritabanı tablolarının oluşturulduğundan emin olun
2. `languages` tablosunda en az 2 aktif dil olmalı
3. Browser console'da JavaScript hataları kontrol edin

### Çeviriler görünmüyor?
1. İlgili çeviri tablosunda kayıt var mı kontrol edin:
   ```sql
   SELECT * FROM homepage_sliders_translations WHERE language_code = 'en';
   ```
2. Sayfa cache'ini temizleyin (CTRL+F5)
3. Session'ı temizleyin: `$_SESSION['language']` silin

### Mobil menü çalışmıyor?
1. JavaScript console'da hata var mı kontrol edin
2. FontAwesome CSS yüklenmiş mi kontrol edin
3. Tailwind CSS yüklenmiş mi kontrol edin

---

## 📞 Destek

Herhangi bir sorun yaşarsanız:
1. Error log'ları kontrol edin
2. Browser console'ı kontrol edin
3. Veritabanı bağlantısını test edin

---

## 🎨 Özelleştirme

### Yeni Dil Eklemek:
```sql
INSERT INTO languages (code, name, native_name, flag_icon, is_active, sort_order)
VALUES ('fr', 'French', 'Français', '🇫🇷', 1, 6);
```

Sonra `helpers/LanguageHelper.php` dosyasındaki `translate()` fonksiyonuna Fransızca çevirileri ekleyin.

### Dil Sıralamasını Değiştirmek:
```sql
UPDATE languages SET sort_order = 1 WHERE code = 'en'; -- İngilizce önce
UPDATE languages SET sort_order = 2 WHERE code = 'tr'; -- Türkçe ikinci
```

---

## ✅ Test Checklist

- [ ] Veritabanı tabloları oluşturuldu
- [ ] Ana sayfada dil seçici görünüyor
- [ ] Dil değiştirildiğinde URL güncelleniyor
- [ ] Slider'lar dil değişikliğine göre güncelleniyor
- [ ] Bölümler çevriliyor
- [ ] Özellikler çevriliyor
- [ ] İstatistikler çevriliyor
- [ ] CTA'lar çevriliyor
- [ ] Mobil menü çalışıyor
- [ ] Responsive tasarım çalışıyor
- [ ] Tüm linklerin çalıştığı test edildi

---

**Başarılar dileriz! 🎉**

Herhangi bir sorunuz olursa lütfen bildirin.

