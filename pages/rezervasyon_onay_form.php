<!-- rezervasyon_onay_form.php - İyileştirilmiş versiyon -->
<style>
/* Modern Form Styling */
.modern-form {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
}

.success-message {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    padding: 3rem 2rem;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 20px 40px rgba(16, 185, 129, 0.3);
}

.success-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
}

.form-container {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 2rem;
    margin-top: 2rem;
}

.form-section {
    background: white;
    border-radius: 15px;
    padding: 2rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border: 1px solid #e5e7eb;
}

.form-title {
    font-size: 1.8rem;
    font-weight: bold;
    color: #1f2937;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid #e5e7eb;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-label {
    font-weight: 600;
    color: #374151;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.required {
    color: #ef4444;
}

.form-input,
.form-select,
.form-textarea {
    padding: 1rem;
    border: 2px solid #e5e7eb;
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: white;
}

.form-input:focus,
.form-select:focus,
.form-textarea:focus {
    outline: none;
    border-color: #2a5298;
    box-shadow: 0 0 0 3px rgba(42, 82, 152, 0.1);
}

.form-textarea {
    resize: vertical;
    min-height: 100px;
}

.checkbox-container {
    background: #f9fafb;
    padding: 1.5rem;
    border-radius: 10px;
    border: 2px solid #e5e7eb;
    margin: 1.5rem 0;
}

.checkbox-group {
    display: flex;
    align-items: center;
    margin-bottom: 1rem;
}

.checkbox-input {
    width: 1.25rem;
    height: 1.25rem;
    margin-right: 0.75rem;
    accent-color: #2a5298;
}

.checkbox-label {
    font-weight: 500;
    color: #374151;
}

/* Rezervasyon Özeti */
.summary-section {
    background: white;
    border-radius: 15px;
    padding: 2rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border: 1px solid #e5e7eb;
    position: sticky;
    top: 2rem;
    height: fit-content;
}

.summary-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 1rem;
}

.placeholder-summary-image {
    width: 100%;
    height: 200px;
    background: linear-gradient(135deg, #2a5298, #1e3c72);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 3rem;
    margin-bottom: 1rem;
}

.summary-room-name {
    font-size: 1.3rem;
    font-weight: bold;
    color: #1f2937;
    margin-bottom: 1rem;
}

.summary-details {
    space-y: 0.75rem;
    margin-bottom: 1.5rem;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    padding: 0.75rem 0;
    border-bottom: 1px solid #f3f4f6;
}

.summary-item:last-child {
    border-bottom: none;
}

.summary-item.total {
    border-top: 2px solid #2a5298;
    padding-top: 1rem;
    margin-top: 1rem;
    font-weight: bold;
    font-size: 1.2rem;
}

.summary-label {
    font-weight: 500;
    color: #6b7280;
}

.summary-value {
    font-weight: 600;
    color: #1f2937;
}

.submit-btn {
    width: 100%;
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    border: none;
    padding: 1rem 2rem;
    border-radius: 30px;
    font-size: 1.1rem;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 1.5rem;
}

.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
}

.error-message {
    background: #fee2e2;
    color: #dc2626;
    padding: 1rem;
    border-radius: 10px;
    margin-bottom: 1.5rem;
    border: 1px solid #fecaca;
}

/* Responsive */
@media (max-width: 1024px) {
    .form-container {
        grid-template-columns: 1fr;
    }
    
    .summary-section {
        position: relative;
        top: auto;
        order: -1;
    }
}

@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
    }
    
    .modern-form {
        padding: 1rem;
    }
}
</style>

<div class="modern-form">
    <?php if ($success_message): ?>
        <div class="success-message">
            <div class="success-icon">✅</div>
            <h1 class="text-3xl font-bold mb-4">Rezervasyonunuz Tamamlandı!</h1>
            <p class="text-xl mb-4"><?php echo htmlspecialchars($success_message); ?></p>
            <p class="text-lg opacity-90 mb-6">Size kısa süre içinde email ile onay göndereceğiz.</p>
            <a href="index.php" class="inline-block bg-white text-green-600 font-bold py-3 px-8 rounded-full hover:bg-gray-100 transition-colors">
                🏠 Ana Sayfaya Dön
            </a>
        </div>
    <?php else: ?>
        <form method="POST" class="reservation-form">
            <div class="form-container">
                <!-- Sol Taraf - Form -->
                <div class="form-section">
                    <h2 class="form-title">👤 Misafir Bilgileri</h2>
                    
                    <?php if ($error_message): ?>
                        <div class="error-message">
                            <strong>⚠️ Hata:</strong> <?php echo htmlspecialchars($error_message); ?>
                        </div>
                    <?php endif; ?>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Ad Soyad <span class="required">*</span></label>
                            <input type="text" name="guest_name" value="<?php echo htmlspecialchars($guest_name); ?>" 
                                   class="form-input" required placeholder="Adınız ve soyadınız">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">E-posta Adresi <span class="required">*</span></label>
                            <input type="email" name="guest_email" value="<?php echo htmlspecialchars($guest_email); ?>" 
                                   class="form-input" required placeholder="ornek@email.com">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Ülke Kodu</label>
                            <select name="country_code" class="form-select">
                                <?php foreach (get_country_codes() as $code => $name): ?>
                                    <option value="<?php echo htmlspecialchars($code); ?>" <?php if($code == $country_code) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Telefon Numarası</label>
                            <input type="tel" name="guest_phone" value="<?php echo htmlspecialchars($guest_phone); ?>" 
                                   class="form-input" placeholder="5XX XXX XX XX">
                        </div>
                        
                        <div class="form-group full-width">
                            <label class="form-label">Uyruk</label>
                            <select name="guest_nationality" class="form-select">
                                <?php foreach (get_country_list() as $code => $name): ?>
                                    <option value="<?php echo htmlspecialchars($name); ?>" <?php if($name == $guest_nationality) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">📝 Özel Notlarınız</label>
                        <textarea name="notes" class="form-textarea" placeholder="Özel isteklerinizi, diyet kısıtlamalarınızı veya diğer notlarınızı buraya yazabilirsiniz..."><?php echo htmlspecialchars($notes); ?></textarea>
                    </div>

                    <!-- Transfer Hizmeti -->
                    <div class="checkbox-container">
                        <div class="checkbox-group">
                            <input type="checkbox" name="transfer_service" value="1" class="checkbox-input" id="transfer_service" 
                                   <?php echo ($transfer_service_checked ? 'checked' : ''); ?>>
                            <label for="transfer_service" class="checkbox-label">
                                🚗 Havalimanı Transfer Hizmeti İstiyorum
                            </label>
                        </div>
                        <textarea name="transfer_details" class="form-textarea" 
                                  placeholder="Transfer detaylarınızı belirtiniz (uçuş numarası, varış saati, kalkış yeri vb.)"><?php echo htmlspecialchars($transfer_details); ?></textarea>
                        <p class="text-sm text-gray-600 mt-2">
                            <strong>Not:</strong> Transfer hizmeti ek ücret karşılığında sağlanmaktadır. Detaylı bilgi için rezervasyonunuz sonrası iletişime geçilecektir.
                        </p>
                    </div>
                </div>

                <!-- Sağ Taraf - Rezervasyon Özeti -->
                <div class="summary-section">
                    <h3 class="form-title">📋 Rezervasyon Özeti</h3>
                    
                    <?php if (!empty($room_type['featured_image']) && file_exists(__DIR__ . '/../../uploads/' . $room_type['featured_image'])): ?>
                        <img src="<?php echo BASE_URL . '/uploads/' . htmlspecialchars($room_type['featured_image']); ?>" 
                             alt="<?php echo htmlspecialchars($room_type['name']); ?>" 
                             class="summary-image"
                             onerror="this.outerHTML='<div class=\'placeholder-summary-image\'>🏨</div>'">
                    <?php else: ?>
                        <div class="placeholder-summary-image">🏨</div>
                    <?php endif; ?>
                    
                    <h4 class="summary-room-name"><?php echo htmlspecialchars($room_type['name']); ?></h4>
                    
                    <div class="summary-details">
                        <div class="summary-item">
                            <span class="summary-label">📅 Giriş Tarihi:</span>
                            <span class="summary-value"><?php echo date('d M Y', strtotime($checkin)); ?></span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">📅 Çıkış Tarihi:</span>
                            <span class="summary-value"><?php echo date('d M Y', strtotime($checkout)); ?></span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">🌙 Konaklama Süresi:</span>
                            <span class="summary-value"><?php echo $night_count; ?> Gece</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">👥 Yetişkin:</span>
                            <span class="summary-value"><?php echo $adults; ?> Kişi</span>
                        </div>
                        <?php if ($children > 0): ?>
                        <div class="summary-item">
                            <span class="summary-label">👶 Çocuk:</span>
                            <span class="summary-value"><?php echo $children; ?> Kişi</span>
                        </div>
                        <?php endif; ?>
                        <div class="summary-item">
                            <span class="summary-label">💰 Oda Fiyatı (<?php echo $night_count; ?> gece):</span>
                            <span class="summary-value"><?php echo number_format($total_price, 2); ?> <?php echo htmlspecialchars($room_currency); ?></span>
                        </div>
                        <div class="summary-item total">
                            <span class="summary-label">💳 TOPLAM TUTAR:</span>
                            <span class="summary-value" style="color: #2a5298;">
                                <?php echo number_format($total_price, 2); ?> <?php echo htmlspecialchars($room_currency); ?>
                            </span>
                        </div>
                    </div>
                    
                    <button type="submit" class="submit-btn">
                        ✅ Rezervasyonu Onayla ve Tamamla
                    </button>
                    
                    <p class="text-sm text-gray-600 mt-4 text-center">
                        Rezervasyonunuz onay için gönderilecek ve size email ile bilgi verilecektir.
                    </p>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>