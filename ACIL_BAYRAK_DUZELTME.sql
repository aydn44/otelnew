-- BAYRAK EMOJİLERİNİ GÜNCELLE
-- phpMyAdmin'de SQL sekmesinden çalıştırın

UPDATE languages SET flag = '🇹🇷' WHERE code = 'tr';
UPDATE languages SET flag = '🇬🇧' WHERE code = 'en';
UPDATE languages SET flag = '🇩🇪' WHERE code = 'de';
UPDATE languages SET flag = '🇷🇺' WHERE code = 'ru';
UPDATE languages SET flag = '🇸🇦' WHERE code = 'ar';
UPDATE languages SET flag = '🇮🇹' WHERE code = 'it';
UPDATE languages SET flag = '🇫🇷' WHERE code = 'fr';

-- Kontrol et
SELECT code, name, flag, is_active FROM languages ORDER BY display_order ASC;

