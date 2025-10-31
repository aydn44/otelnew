# 🌍 Dil Yönetimi Kullanım Kılavuzu

## ✅ Tamamlanan Özellikler

### 1. **Bayraklar Artık Görünüyor! 🎉**
- Frontend dil seçicide emoji bayraklar düzgün görünüyor
- Admin panelde bayraklar büyük ve net gösteriliyor
- Emoji font desteği eklendi (Segoe UI Emoji, Apple Color Emoji, Noto Color Emoji)

### 2. **Admin Panelde Dil Aktif/Pasif Yapma ✨**
- Dilleri tek tıkla aktif/pasif yapabilirsiniz
- **Pasif diller SADECE admin panelde görünür** (içerik girilebilir)
- **Kullanıcı tarafında SADECE aktif diller** dil seçicide görünür

---

## 🎯 Admin Panelde Dil Yönetimi

### **Adım 1: Dil Yönetimi Sayfasına Gidin**
```
Admin Panel → Sol Menü → Dil Yönetimi
Veya: /admin/language-manager.php
```

### **Adım 2: Dil Durumunu Değiştirin**

Her dilin yanında **yeşil "Aktif"** veya **kırmızı "Pasif"** butonu var:

| Durum | Görünüm | Açıklama |
|-------|---------|----------|
| ✅ **Aktif** | Yeşil buton | Kullanıcı tarafında görünür + dil seçicide çıkar |
| ❌ **Pasif** | Kırmızı buton | Kullanıcı tarafında GÖRÜNMEZkulalnıcı tarafında GÖRÜNMEZ, admin panelde içerik girilebilir |

**Nasıl Pasife Alınır?**
1. İstediğiniz dilin yanındaki yeşil **"Aktif"** butonuna tıklayın
2. Onay kutusunda **"Tamam"** deyin
3. ✅ Dil artık **pasif** oldu!

**Nasıl Tekrar Aktif Edilir?**
1. Kırmızı **"Pasif"** butonuna tıklayın
2. ✅ Dil tekrar **aktif** oldu!

---

## 📋 Dil Yönetimi Özellikleri

### **1. Varsayılan Dil**
- Varsayılan dil **HER ZAMAN AKTİF** kalır (kapatılamaz)
- Varsayılan dil **SİLİNEMEZ**
- Varsayılan dil yanında ⭐ **yıldız** ikonu var

**Varsayılan Dili Değiştirme:**
- İstediğiniz dilin yanındaki boş yıldıza (☆) tıklayın
- O dil varsayılan olur ve otomatik aktif edilir

### **2. Dil Sırası**
- Her dilin yanında **sıra numarası** var
- Numarayı değiştirip Enter'a basın
- Dil seçicide bu sırayla görünür

### **3. Dil Silme**
- Varsayılan olmayan dilleri silebilirsiniz
- **Kırmızı "Sil"** butonuna tıklayın
- ⚠️ **DİKKAT:** Tüm çeviriler silinir!

---

## 🌐 Kullanıcı Tarafında Nasıl Görünür?

### **Senaryo 1: 7 Dil Aktif**
```
Dil Seçici Dropdown:
🇹🇷 Türkçe
🇬🇧 English
🇩🇪 Deutsch
🇷🇺 Русский
🇸🇦 العربية
🇮🇹 Italiano
🇫🇷 Français
```

### **Senaryo 2: Rusça ve Arapçayı Pasife Aldık**
```
Admin Panel:
✅ Türkçe - Aktif
✅ English - Aktif
✅ Deutsch - Aktif
❌ Русский - Pasif  ← KULLANICILAR GÖRMEZ
❌ العربية - Pasif  ← KULLANICILAR GÖRMEZ
✅ Italiano - Aktif
✅ Français - Aktif

Kullanıcı Tarafında Dil Seçici:
🇹🇷 Türkçe
🇬🇧 English
🇩🇪 Deutsch
🇮🇹 Italiano
🇫🇷 Français
(Rusça ve Arapça YOK!)
```

### **Senaryo 3: Sadece Türkçe Aktif**
- Dil seçici **hiç görünmez** (tek dil varsa göstermeye gerek yok)
- Site otomatik Türkçe çalışır

---

## ⚙️ Teknik Detaylar

### **Pasif Diller Nerede Kullanılır?**
- ✅ Admin panelde içerik girilebilir (slider, sayfa, hizmet vb.)
- ❌ Kullanıcı dil seçicide görünmez
- ❌ Sitede gezinirken seçilemez
- ✅ Veritabanında çeviriler durur (silme için manuel işlem gerekir)

### **Aktif Diller Nerede Kullanılır?**
- ✅ Admin panelde içerik girilebilir
- ✅ Kullanıcı dil seçicide görünür
- ✅ Sitede gezinilebilir
- ✅ Google Reviews o dilde öncelikli gelir

### **Minimum Dil Kuralı**
- **En az 1 dil aktif olmalı** (varsayılan dil)
- Tüm dilleri pasif yapamazsınız
- Varsayılan dil her zaman aktif kalır

---

## 🎨 Bayrak Görünüm Düzeltmeleri

### **Ne Yapıldı?**
1. ✅ **Emoji font desteği eklendi**
   - Windows: Segoe UI Emoji
   - macOS: Apple Color Emoji
   - Linux: Noto Color Emoji

2. ✅ **Frontend dil seçici** düzeltildi
   - Bayraklar artık dropdown'da görünüyor
   - Büyük ve net gösterim

3. ✅ **Admin panel** düzeltildi
   - Bayrak sütunu 2.5rem boyutunda
   - Tablo düzeni optimize edildi

4. ✅ **Meta charset** her sayfada UTF-8
   - Emoji karakterler düzgün render ediliyor

---

## 🚀 Hızlı Kullanım Senaryoları

### **Senaryo 1: "Siteyi geçici olarak sadece Türkçe yapmak istiyorum"**
```
1. Admin → Dil Yönetimi
2. Tüm dilleri pasife al (Türkçe hariç)
3. ✅ Site sadece Türkçe çalışır
4. Dil seçici bile görünmez
```

### **Senaryo 2: "Rusça içerik hazırlıyorum ama henüz yayınlamak istemiyorum"**
```
1. Admin → Dil Yönetimi
2. Rusçayı pasife al
3. ✅ Admin panelde Rusça içerik girebilirsin
4. ✅ Kullanıcılar Rusçayı görmez
5. Hazır olunca "Aktif" yap
```

### **Senaryo 3: "Almanca içeriği silmek istiyorum"**
```
1. Admin → Dil Yönetimi
2. Almanca'yı pasife al (önce test et)
3. Kullanıcılar görmüyor mu? ✅
4. Emin olduysan "Sil" butonuna tıkla
```

---

## 🔧 Sorun Giderme

### **Bayraklar Hala Görünmüyor?**
1. Browser cache'i temizleyin (CTRL+F5)
2. Tarayıcınızın emoji desteğini kontrol edin
3. Windows 10+ veya güncel macOS kullanıyorsanız sorun yok
4. Linux kullanıyorsanız `fonts-noto-color-emoji` paketini yükleyin

### **Pasife Aldığım Dil Hala Görünüyor?**
1. Cache temizleyin (CTRL+F5)
2. `helpers/LanguageHelper.php` → `getActiveLanguages()` fonksiyonu sadece `is_active = 1` olan dilleri döndürür
3. Veritabanında kontrol edin: `SELECT * FROM languages`

### **Dil Butonları Çalışmıyor?**
1. `admin/language_actions.php` dosyası oluşturuldu mu?
2. Tarayıcı console'da hata var mı? (F12)
3. Admin panelde yetkili misiniz?

---

## 📊 Örnekler

### **Çok Uluslu Otel**
```
Aktif: 🇹🇷 🇬🇧 🇩🇪 🇷🇺
Pasif: 🇸🇦 🇮🇹 🇫🇷 (henüz içerik hazır değil)
```

### **Yerel Otel (Sadece Türkçe + İngilizce)**
```
Aktif: 🇹🇷 🇬🇧
Pasif: 🇩🇪 🇷🇺 🇸🇦 🇮🇹 🇫🇷
```

### **Test Aşaması**
```
Aktif: 🇹🇷 (sadece Türkçe test)
Pasif: Tüm diğer diller
```

---

## 🎉 Sonuç

✅ **Dil yönetimi TAM olarak çalışıyor:**
- Bayraklar görünüyor
- Aktif/Pasif özelliği çalışıyor
- Pasif diller kullanıcı tarafında gizli
- Admin panelde tam kontrol

**Artık:**
- Dilleri istediğiniz gibi yönetebilirsiniz
- Hazır olmayan içerikleri gizleyebilirsiniz
- Test aşamasındaki dilleri pasife alabilirsiniz
- Her şey sorunsuz çalışıyor! 🌍✨

