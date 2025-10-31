# 🎯 WIDGET SİSTEMİ - Kurulum ve Kullanım Kılavuzu

## ✨ YENİ SİSTEM: Tam Esneklik!

**ESKİ DURUM:**
- ❌ Rezervasyon barı sabit, mobilde kötü görünüyor
- ❌ Konumlandırma yok
- ❌ Sadece rezervasyon var

**YENİ DURUM:**
- ✅ Widget Yönetim Paneli
- ✅ Rezervasyon, WhatsApp, Duyuru, Kampanya widget'ları
- ✅ Konum seçimi (sağ alt, sol alt, üst orta vb.)
- ✅ Her sayfada aktif/pasif
- ✅ Mobil ve desktop ayrı kontrol
- ✅ Çok dilli içerik

---

## 📦 1. KURULUM

### Adım 1: SQL Çalıştır

```bash
phpMyAdmin'e girin
sql/widget_system.sql dosyasını içe aktarın
```

Ya da terminal:
```bash
mysql -u kullaniciadi -p veritabani_adi < sql/widget_system.sql
```

Bu şunları oluşturur:
- `widget_types` - Widget tipleri
- `widgets` - Widget'lar
- `widget_translations` - Çok dilli içerik
- **3 Örnek Widget** (Rezervasyon, WhatsApp, Kampanya)

### Adım 2: Dosyalar Hazır!

Tüm dosyalar oluşturuldu:
```
admin/widget-manager.php       → Yönetim paneli
admin/widget_actions.php       → İşlemler (ekle/sil/düzenle)
lib/WidgetRenderer.php         → Frontend render
sql/widget_system.sql          → Veritabanı
```

### Adım 3: Admin Panel Menüsüne Ekle

`includes/admin_sidebar.php` dosyasını açın ve ekleyin:

```php
<a href="<?php echo BASE_URL; ?>/admin/widget-manager.php" 
   class="sidebar-link block p-3 hover:bg-gray-700 rounded">
    <i class="fas fa-th-large mr-2"></i>Widget Yönetimi
</a>
```

---

## 🎨 2. KULLANIM

### Admin Panelde Widget Ekleme

1. **Admin Panel → Widget Yönetimi**

2. **"Yeni Widget Ekle" Butonu**

3. **Widget Tipini Seç:**
   - 📅 Rezervasyon Widget
   - 💬 WhatsApp Widget
   - 📢 Duyuru/Kampanya Widget
   - 📞 Hızlı İletişim Widget
   - 👥 Sosyal Medya Widget

4. **Her Dil İçin İçerik Gir:**
   ```
   🇹🇷 Türkçe
   Başlık: Hızlı Rezervasyon
   İçerik: Müsaitlik sorgulayın
   Buton: Rezervasyon Yap
   
   🇬🇧 English
   Başlık: Quick Booking
   İçerik: Check availability
   Buton: Book Now
   ```

5. **Konum Seç:**
   - Sağ Alt (bottom-right) ← Önerilen: Rezervasyon
   - Sol Alt (bottom-left) ← Önerilen: WhatsApp
   - Üst Orta (top-center) ← Önerilen: Kampanya/Duyuru
   - Sağ Üst (top-right)
   - Sol Üst (top-left)
   - Alt Orta (bottom-center)

6. **Görünürlük Ayarla:**
   - ✅ Mobilde Göster
   - ✅ Desktop'ta Göster
   - ✅ Aktif

7. **Hangi Sayfalarda Göster:**
   - Tüm sayfalarda → `["all"]`
   - Sadece ana sayfada → `["anasayfa"]`
   - Ana sayfa ve iletişim → `["anasayfa","iletisim"]`
   - Ana sayfa hariç → `["!anasayfa"]`

8. **KAYDET!**

---

## 🔧 3. WIDGET TİPLERİ VE AYARLARI

### A) REZERVASYON WIDGET

**Görünüm:** Yuvarlak buton → Hover'da form açılır

**Ayarlar:**
- Arka Plan Rengi: `#1e40af`
- Tetikleme: `hover` veya `click`
- Animasyon: `slide-up`

**Örnek Kullanım:**
```
Konum: Sağ Alt (bottom-right)
Mobil: Evet
Desktop: Evet
Sayfalar: Tüm sayfalarda
```

### B) WHATSAPP WIDGET

**Görünüm:** Yeşil yuvarlak buton + Animasyon

**Ayarlar:**
- Telefon: `+905551234567`
- Varsayılan Mesaj: `Merhaba! Bilgi almak istiyorum.`
- İkon Boyutu: `60px`

**Örnek Kullanım:**
```
Konum: Sol Alt (bottom-left)
Mobil: Evet
Desktop: Evet
Sayfalar: Tüm sayfalarda
```

### C) DUYURU/KAMPANYA WIDGET

**Görünüm:** Renkli banner (kapatılabilir)

**Ayarlar:**
- Arka Plan: `#f59e0b` (Turuncu)
- Kapatılabilir: Evet
- Link URL: `/kampanya-detay`
- Gösterim Süresi: 5000ms

**Örnek Kullanım:**
```
Konum: Üst Orta (top-center)
Mobil: Evet
Desktop: Evet
Sayfalar: Sadece ana sayfa ["anasayfa"]
```

---

## 📍 4. KONUM REHBERİ

```
┌────────────────────────────────────────┐
│ [Top-Left]  [Top-Center]  [Top-Right] │
│                                        │
│                                        │
│              ANA İÇERİK                │
│                                        │
│                                        │
│ [Bot-Left]  [Bot-Center]  [Bot-Right] │
└────────────────────────────────────────┘
```

**ÖNERİLER:**
- **Sağ Alt (bottom-right):** Rezervasyon, Ana CTA
- **Sol Alt (bottom-left):** WhatsApp, Destek
- **Üst Orta (top-center):** Duyurular, Kampanyalar
- **Sağ Üst (top-right):** Bildirimler
- **Sol Üst (top-left):** Menü yardımcıları

---

## 🎬 5. ANIMASYON VE DAVRANIŞLAR

### Tetikleme Modları

**Hover (Üzerine Gelince):**
```json
{
  "trigger": "hover"
}
```
Mouse ile üzerine gelince açılır

**Click (Tıklama):**
```json
{
  "trigger": "click"
}
```
Tıklamada açılır/kapanır

**Auto (Otomatik):**
```json
{
  "trigger": "auto",
  "auto_open": true
}
```
Sayfa açılınca otomatik gösterir

### Animasyonlar

- `slide-up`: Aşağıdan yukarı kayar
- `fade-in`: Belirerek görünür
- `bounce`: Zıplayarak gelir

---

## 💡 6. KULLANIM ÖRNEKLERİ

### Örnek 1: Yaz Kampanyası

```
Widget Tipi: Duyuru
Konum: Üst Orta
Sayfalar: Sadece ana sayfa

🇹🇷 Türkçe:
Başlık: 🌞 Yaz Kampanyası!
İçerik: Haziran ayında %30 indirim! Kaçırmayın!
Buton: Detayları Gör
Link: /kampanyalar

🇬🇧 English:
Başlık: 🌞 Summer Campaign!
İçerik: 30% discount in June! Don't miss out!
Buton: See Details
```

### Örnek 2: 7/24 WhatsApp Destek

```
Widget Tipi: WhatsApp
Konum: Sol Alt
Telefon: +905551234567
Mesaj: Merhaba! Oda rezervasyonu için bilgi almak istiyorum.
Sayfalar: Tüm sayfalarda

🇹🇷: WhatsApp Destek | Size nasıl yardımcı olabiliriz?
🇬🇧: WhatsApp Support | How can we help you?
```

### Örnek 3: Hızlı Rezervasyon

```
Widget Tipi: Rezervasyon
Konum: Sağ Alt
Tetikleme: Hover
Sayfalar: Tüm sayfalarda

🇹🇷: Hızlı Rezervasyon | Rezervasyon Yap
🇬🇧: Quick Booking | Book Now
```

---

## 🔍 7. TEST ve KONTROL

### Test Checklist

- [ ] Admin panelde widget görünüyor mu?
- [ ] Her dil için içerik girildi mi?
- [ ] Doğru konumda mı?
- [ ] Mobilde responsive çalışıyor mu?
- [ ] Hover/Click çalışıyor mu?
- [ ] Çok dilli geçiş yapınca içerik değişiyor mu?
- [ ] Doğru sayfalarda görünüyor mu?

### Test Komutları

```javascript
// Console'da test et
console.log(document.querySelectorAll('.widget-container'));
```

---

## 🚀 8. İLERİ DÜZEY ÖZELLİKLER

### Gelecek Eklemeler

- [ ] Cookie ile "Bir daha gösterme" özelliği
- [ ] A/B Testing
- [ ] Analytics entegrasyonu
- [ ] Zamanlı widget (belirli saatlerde göster)
- [ ] Kullanıcı davranışına göre widget (scroll %50'de göster)

---

## 📞 9. SIKÇA SORULAN SORULAR

**S: Widget mobilde çalışmıyor?**
C: "Mobilde Göster" checkbox'ını işaretleyin.

**S: Dil değişince widget içeriği değişmiyor?**
C: Her dil için ayrı içerik girdiğinizden emin olun.

**S: Widget çakışıyor?**
C: `display_order` değerini değiştirin (0, 1, 2...).

**S: Tüm sayfalarda göstermek istemiyorum?**
C: Sayfalar alanına `["anasayfa","galeri"]` gibi liste girin.

**S: Widget'ı geçici olarak gizlemek?**
C: "Aktif" checkbox'ını kaldırın (silmek yerine).

---

## ✅ KURULUM TAMAM!

**Şimdi yapabilecekleriniz:**

1. ✅ Admin Panel → Widget Yönetimi
2. ✅ İstediğiniz widget'ı ekleyin
3. ✅ Konumunu seçin
4. ✅ 5 dilde içerik girin
5. ✅ Kaydet ve test edin!

**Artık profesyonel, esnek bir widget sisteminiz var! 🎉**

