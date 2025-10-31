# 🌍 Google Yorumları Çok Dilli Sistem

## ✅ Tamamlandı!

Google yorumları artık kullanıcının seçtiği dile göre dinamik olarak değişiyor!

---

## 🎯 Nasıl Çalışıyor?

### 1. **Dil Bazlı API Çağrısı**
```javascript
// Ana sayfada kullanıcının dili otomatik olarak API'ye gönderiliyor
loadGoogleReviews(placeId, count, 'ru'); // Rusça için
```

### 2. **Google Places API Dil Parametresi**
```php
// Backend (google-reviews-api.php):
'language' => $language // tr, en, de, ru, ar, it, fr
```

Google API, belirtilen dilde yazılmış yorumları **önceliklendirir** (tam garanti değil ama yardımcı olur).

### 3. **Dil Bazlı Cache**
Her dil için ayrı cache dosyası oluşturulur:
- `google_reviews_hash_tr.json` → Türkçe yorumlar
- `google_reviews_hash_en.json` → İngilizce yorumlar
- `google_reviews_hash_ru.json` → Rusça yorumlar
- vb.

---

## 🌐 Çok Dilli Özellikler

### ✅ Çevrilmiş Bölümler:

1. **Başlıklar**
   - 🇹🇷 "Müşteri Yorumları"
   - 🇬🇧 "Customer Reviews"
   - 🇩🇪 "Kundenbewertungen"
   - 🇷🇺 "Отзывы клиентов"
   - 🇸🇦 "آراء العملاء"
   - 🇮🇹 "Recensioni dei clienti"
   - 🇫🇷 "Avis clients"

2. **Alt Başlıklar**
   - 🇹🇷 "Misafirlerimizin deneyimleri"
   - 🇬🇧 "Our guests' experiences"
   - 🇩🇪 "Erfahrungen unserer Gäste"
   - 🇷🇺 "Опыт наших гостей"
   - 🇸🇦 "تجارب ضيوفنا"
   - 🇮🇹 "Le esperienze dei nostri ospiti"
   - 🇫🇷 "Les expériences de nos clients"

3. **Buton Metni**
   - 🇹🇷 "Google'da Tüm Yorumları Gör"
   - 🇬🇧 "View All Reviews on Google"
   - 🇩🇪 "Alle Bewertungen auf Google ansehen"
   - 🇷🇺 "Смотреть все отзывы в Google"
   - 🇸🇦 "عرض جميع التقييمات على جوجل"
   - 🇮🇹 "Visualizza tutte le recensioni su Google"
   - 🇫🇷 "Voir tous les avis sur Google"

4. **Zaman İfadeleri** (dinamik)
   - 🇹🇷 "5 gün önce"
   - 🇬🇧 "5 days ago"
   - 🇩🇪 "vor 5 Tagen"
   - 🇷🇺 "5 дней назад"
   - 🇸🇦 "منذ 5 يوم"
   - 🇮🇹 "5 giorni fa"
   - 🇫🇷 "il y a 5 jours"

5. **Loading & Fallback Mesajları**
   - Yorumlar yükleniyor...
   - API ayarları kontrol ediliyor...
   - Google'dan
   *(Her dilde)*

---

## 🧪 Test Nasıl Yapılır?

### 1. Farklı Dillerde Test Edin:

**Türkçe:**
```
https://otelbilisim.site/?lang=tr
```

**Rusça:**
```
https://otelbilisim.site/?lang=ru
```

**İngilizce:**
```
https://otelbilisim.site/?lang=en
```

**Almanca:**
```
https://otelbilisim.site/?lang=de
```

### 2. Kontrol Edin:
- ✅ Başlık dilde mi? ("Отзывы клиентов" Rusça için)
- ✅ Buton dilde mi? ("Смотреть все отзывы в Google" Rusça için)
- ✅ Zaman ifadeleri dilde mi? ("5 дней назад" Rusça için)
- ✅ Google yorumları o dilde mi görünüyor?

### 3. Cache Kontrolü:
```bash
# Cache klasörüne bakın:
ls -la cache/google_reviews_*

# Farklı diller için farklı cache dosyaları göreceksiniz
```

---

## ⚙️ Google API Dil Parametresi Hakkında

### Google Places API `language` Parametresi:

**Garantiler:**
- ✅ API metadata'sını (business name, vb.) belirtilen dilde döndürür
- ✅ O dilde yazılmış yorumları **önceliklendirir**

**Garanti Değil:**
- ❌ Sadece o dilde yazılmış yorumları döndürmez
- ❌ Yorumları otomatik çevirmez

### Örnek:
```
language=ru → Rusça yorumlar öncelikli gelir
language=en → İngilizce yorumlar öncelikli gelir
```

Ancak, eğer işletmenizde Rusça yorum sayısı az ise, API diğer dillerdeki yorumları da döndürebilir.

---

## 📊 Cache Süresi

- **30 dakika** (1800 saniye)
- Her dil için ayrı cache
- Dil değiştirince yeni API çağrısı yapılır (ilk seferde)
- Sonraki ziyaretlerde cache'den hızlıca yüklenir

---

## 🔧 Sorun Giderme

### Cache'i Manuel Temizleme:
```bash
# Tüm Google Reviews cache'lerini sil
rm -f cache/google_reviews_*.json

# Veya FTP ile cache klasöründen silin
```

### API Limitleri:
- Rate limiting aktif (5 dakikada 1 çağrı)
- Eğer çok sık istek yaparsanız 429 hatası alırsınız

### Yorumlar Yüklenmiyorsa:
1. `admin/homepage-management.php` → **Google Yorumları** → API Key kontrol edin
2. Place ID doğru mu kontrol edin
3. Cache'i temizleyin
4. Browser console'da hata var mı bakın (F12)

---

## 📝 Değiştirilmiş Dosyalar

1. ✅ `google-reviews-api.php` - Dil parametresi eklendi
2. ✅ `pages/anasayfa.php` - Tüm metinler çok dilli yapıldı
3. ✅ JavaScript fonksiyonları çok dilli yapıldı

---

## 🎉 Sonuç

Artık Google yorumları tam olarak **7 dilde** çalışıyor:
- 🇹🇷 Türkçe
- 🇬🇧 English
- 🇩🇪 Deutsch
- 🇷🇺 Русский
- 🇸🇦 العربية
- 🇮🇹 Italiano
- 🇫🇷 Français

Kullanıcı hangi dili seçerse, Google yorumları o dilde öncelikli olarak gelir ve tüm arayüz metinleri o dilde görüntülenir! 🌍

