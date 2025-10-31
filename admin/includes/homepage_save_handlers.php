<?php
/**
 * Homepage İçerik Kaydetme İşlemleri
 * Section, Feature, Stats, CTA için çok dilli kaydetme fonksiyonları
 */

/**
 * Section kaydet/güncelle (çok dilli)
 */
function saveSection($pdo, $activeLanguages, $data, $id = null) {
    $isEdit = !empty($id);
    
    try {
        $section_type = $data['section_type'] ?? '';
        $display_order = $data['display_order'] ?? 0;
        
        // Resim upload
        $section_image = $data['section_image'] ?? '';
        
        if ($isEdit) {
            // Güncelle
            $stmt = $pdo->prepare("UPDATE homepage_sections SET section_type=?, section_image=?, display_order=? WHERE id=?");
            $stmt->execute([$section_type, $section_image, $display_order, $id]);
        } else {
            // Yeni kayıt
            $stmt = $pdo->prepare("INSERT INTO homepage_sections (section_type, section_image, display_order, is_active) VALUES (?, ?, ?, 1)");
            $stmt->execute([$section_type, $section_image, $display_order]);
            $id = $pdo->lastInsertId();
        }
        
        // Çevirileri kaydet
        foreach ($activeLanguages as $lang) {
            $langCode = $lang['code'];
            $section_title = $_POST['section_title_' . $langCode] ?? '';
            $section_subtitle = $_POST['section_subtitle_' . $langCode] ?? '';
            $section_content = $_POST['section_content_' . $langCode] ?? '';
            
            // Mevcut çeviri var mı?
            $check = $pdo->prepare("SELECT id FROM homepage_sections_translations WHERE section_id = ? AND language_code = ?");
            $check->execute([$id, $langCode]);
            
            if ($check->fetch()) {
                // Güncelle
                $stmt = $pdo->prepare("UPDATE homepage_sections_translations SET section_title=?, section_subtitle=?, section_content=? WHERE section_id=? AND language_code=?");
                $stmt->execute([$section_title, $section_subtitle, $section_content, $id, $langCode]);
            } else {
                // Yeni ekle
                if (!empty($section_title) || !empty($section_subtitle) || !empty($section_content)) {
                    $stmt = $pdo->prepare("INSERT INTO homepage_sections_translations (section_id, language_code, section_title, section_subtitle, section_content) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$id, $langCode, $section_title, $section_subtitle, $section_content]);
                }
            }
        }
        
        return true;
    } catch (Exception $e) {
        throw $e;
    }
}

/**
 * Feature kaydet/güncelle (çok dilli)
 */
function saveFeature($pdo, $activeLanguages, $data, $id = null) {
    $isEdit = !empty($id);
    
    try {
        $icon = $data['icon'] ?? '';
        $display_order = $data['display_order'] ?? 0;
        
        if ($isEdit) {
            // Güncelle
            $stmt = $pdo->prepare("UPDATE homepage_features SET icon=?, display_order=? WHERE id=?");
            $stmt->execute([$icon, $display_order, $id]);
        } else {
            // Yeni kayıt
            $stmt = $pdo->prepare("INSERT INTO homepage_features (icon, display_order, is_active) VALUES (?, ?, 1)");
            $stmt->execute([$icon, $display_order]);
            $id = $pdo->lastInsertId();
        }
        
        // Çevirileri kaydet
        foreach ($activeLanguages as $lang) {
            $langCode = $lang['code'];
            $title = $_POST['title_' . $langCode] ?? '';
            $description = $_POST['description_' . $langCode] ?? '';
            
            $check = $pdo->prepare("SELECT id FROM homepage_features_translations WHERE feature_id = ? AND language_code = ?");
            $check->execute([$id, $langCode]);
            
            if ($check->fetch()) {
                $stmt = $pdo->prepare("UPDATE homepage_features_translations SET title=?, description=? WHERE feature_id=? AND language_code=?");
                $stmt->execute([$title, $description, $id, $langCode]);
            } else {
                if (!empty($title) || !empty($description)) {
                    $stmt = $pdo->prepare("INSERT INTO homepage_features_translations (feature_id, language_code, title, description) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$id, $langCode, $title, $description]);
                }
            }
        }
        
        return true;
    } catch (Exception $e) {
        throw $e;
    }
}

/**
 * CTA kaydet/güncelle (çok dilli)
 */
function saveCta($pdo, $activeLanguages, $data, $id = null) {
    $isEdit = !empty($id);
    
    try {
        $cta_button_url = $data['cta_button_url'] ?? '';
        $cta_background_image = $data['cta_background_image'] ?? '';
        $cta_background_color = $data['cta_background_color'] ?? '#1e40af';
        $display_order = $data['display_order'] ?? 0;
        
        if ($isEdit) {
            $stmt = $pdo->prepare("UPDATE homepage_cta SET cta_button_url=?, cta_background_image=?, cta_background_color=?, display_order=? WHERE id=?");
            $stmt->execute([$cta_button_url, $cta_background_image, $cta_background_color, $display_order, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO homepage_cta (cta_button_url, cta_background_image, cta_background_color, display_order, is_active) VALUES (?, ?, ?, ?, 1)");
            $stmt->execute([$cta_button_url, $cta_background_image, $cta_background_color, $display_order]);
            $id = $pdo->lastInsertId();
        }
        
        // Çevirileri kaydet
        foreach ($activeLanguages as $lang) {
            $langCode = $lang['code'];
            $cta_title = $_POST['cta_title_' . $langCode] ?? '';
            $cta_subtitle = $_POST['cta_subtitle_' . $langCode] ?? '';
            $cta_button_text = $_POST['cta_button_text_' . $langCode] ?? '';
            
            $check = $pdo->prepare("SELECT id FROM homepage_cta_translations WHERE cta_id = ? AND language_code = ?");
            $check->execute([$id, $langCode]);
            
            if ($check->fetch()) {
                $stmt = $pdo->prepare("UPDATE homepage_cta_translations SET cta_title=?, cta_subtitle=?, cta_button_text=? WHERE cta_id=? AND language_code=?");
                $stmt->execute([$cta_title, $cta_subtitle, $cta_button_text, $id, $langCode]);
            } else {
                if (!empty($cta_title) || !empty($cta_subtitle) || !empty($cta_button_text)) {
                    $stmt = $pdo->prepare("INSERT INTO homepage_cta_translations (cta_id, language_code, cta_title, cta_subtitle, cta_button_text) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$id, $langCode, $cta_title, $cta_subtitle, $cta_button_text]);
                }
            }
        }
        
        return true;
    } catch (Exception $e) {
        throw $e;
    }
}

