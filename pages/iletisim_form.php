<?php
// pages/iletisim_form.php veya views/pages/iletisim_form.php
require_once __DIR__ . '/../helpers/countries.php';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title ?? 'İletişim'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .country-dropdown {
            max-height: 300px;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e0 #f7fafc;
        }
        .country-dropdown::-webkit-scrollbar { width: 8px; }
        .country-dropdown::-webkit-scrollbar-track { background: #f7fafc; }
        .country-dropdown::-webkit-scrollbar-thumb { background-color: #cbd5e0; border-radius: 4px; }
        .country-item:hover { background-color: #f0f9ff; }
        .flag-icon { display: inline-block; width: 20px; text-align: center; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-blue-900 via-blue-800 to-blue-900 text-white py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold mb-4">
                <i class="fas fa-envelope-open-text mr-3"></i><?php echo htmlspecialchars($title); ?>
            </h1>
            <div class="mt-6"><?php echo $intro_content; ?></div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-16">
        <!-- İletişim Bilgileri Kartları -->
        <div class="grid lg:grid-cols-3 gap-8 mb-16">
            <!-- Telefon -->
            <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-phone-alt text-blue-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3">Telefon</h3>
                <p class="text-gray-600 mb-2">Bizi arayın</p>
                <a href="tel:<?php echo htmlspecialchars($contact_phone); ?>" 
                   class="text-blue-600 hover:text-blue-700 font-semibold">
                    <?php echo htmlspecialchars($contact_phone); ?>
                </a>
                <?php if (!empty($whatsapp_number)): ?>
                <a href="https://wa.me/<?php echo htmlspecialchars($whatsapp_number); ?>?text=<?php echo urlencode($whatsapp_message); ?>" 
                   target="_blank"
                   class="mt-3 inline-flex items-center text-green-600 hover:text-green-700 font-semibold">
                    <i class="fab fa-whatsapp mr-2"></i>WhatsApp
                </a>
                <?php endif; ?>
            </div>

            <!-- E-posta -->
            <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition text-center">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-envelope text-purple-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3">E-posta</h3>
                <p class="text-gray-600 mb-2">Mesaj gönderin</p>
                <a href="mailto:<?php echo htmlspecialchars($contact_email); ?>" 
                   class="text-blue-600 hover:text-blue-700 font-semibold">
                    <?php echo htmlspecialchars($contact_email); ?>
                </a>
            </div>

            <!-- Adres -->
            <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition text-center">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-map-marker-alt text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3">Adres</h3>
                <p class="text-gray-600 mb-2">Ziyaret edin</p>
                <p class="text-gray-700"><?php echo nl2br(htmlspecialchars($contact_address ?? 'İstanbul, Türkiye')); ?></p>
            </div>
        </div>

        <!-- Form ve Harita -->
        <div class="grid lg:grid-cols-2 gap-12">
            <!-- İletişim Formu -->
            <div class="bg-white p-8 rounded-2xl shadow-lg">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">
                    <i class="fas fa-paper-plane text-blue-600 mr-3"></i>Mesaj Gönderin
                </h2>

                <?php if ($error_message): ?>
                    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                            <p class="text-red-700"><?php echo htmlspecialchars($error_message); ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($success_message): ?>
                    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <p class="text-green-700"><?php echo htmlspecialchars($success_message); ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-5">
                    <!-- Hidden inputs -->
                    <?php if ($tour_id_param): ?>
                        <input type="hidden" name="tour_id" value="<?php echo htmlspecialchars($tour_id_param); ?>">
                    <?php endif; ?>
                    <?php if ($service_id_param): ?>
                        <input type="hidden" name="service_id" value="<?php echo htmlspecialchars($service_id_param); ?>">
                    <?php endif; ?>

                    <!-- Ad Soyad -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-user text-blue-600 mr-2"></i>Ad Soyad <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" required
                               value="<?php echo htmlspecialchars($form_name); ?>"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Adınızı ve soyadınızı giriniz">
                    </div>

                    <!-- E-posta -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-envelope text-blue-600 mr-2"></i>E-posta <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="email" name="email" required
                               value="<?php echo htmlspecialchars($form_email); ?>"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="ornek@email.com">
                    </div>

                    <!-- Telefon Numarası with Country Code -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-phone text-blue-600 mr-2"></i>Telefon Numarası
                        </label>
                        <div class="flex gap-2">
                            <!-- Country Code Selector -->
                            <div class="relative flex-shrink-0">
                                <button type="button" id="countryCodeBtn"
                                        class="w-32 px-3 py-3 bg-white border-2 border-gray-200 rounded-xl hover:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-500 flex items-center justify-between transition">
                                    <span id="selectedCountry" class="flex items-center text-sm">
                                        <span class="flag-icon mr-2">🇹🇷</span>
                                        <span class="font-medium"><?php echo htmlspecialchars($form_country_code ?: '+90'); ?></span>
                                    </span>
                                    <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                                </button>
                                
                                <!-- Dropdown -->
                                <div id="countryDropdown" class="absolute z-50 w-80 mt-2 bg-white border-2 border-gray-200 rounded-xl shadow-2xl hidden">
                                    <div class="p-3 border-b">
                                        <div class="relative">
                                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                            <input type="text" id="countrySearch" placeholder="Ülke ara..."
                                                   class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                                        </div>
                                    </div>
                                    <div class="country-dropdown">
                                        <?php 
                                        $countries = getCountries();
                                        foreach ($countries as $country): 
                                        ?>
                                        <div class="country-item px-4 py-3 cursor-pointer border-b border-gray-100 hover:bg-blue-50 transition"
                                             data-code="<?php echo htmlspecialchars($country['code']); ?>"
                                             data-country="<?php echo htmlspecialchars($country['name']); ?>"
                                             data-flag="<?php echo htmlspecialchars($country['flag']); ?>">
                                            <span class="flag-icon"><?php echo htmlspecialchars($country['flag']); ?></span>
                                            <span class="font-medium"><?php echo htmlspecialchars($country['name']); ?></span>
                                            <span class="text-gray-500 ml-2">(<?php echo htmlspecialchars($country['code']); ?>)</span>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Phone Input -->
                            <input type="tel" id="phoneNumber" name="phone"
                                   value="<?php echo htmlspecialchars($form_phone); ?>"
                                   class="flex-1 px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="555 123 45 67">
                            
                            <input type="hidden" id="countryCode" name="country_code" value="<?php echo htmlspecialchars($form_country_code ?: '+90'); ?>">
                        </div>
                    </div>

                    <!-- Konu -->
                    <div>
                        <label for="subject" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-tag text-blue-600 mr-2"></i>Konu <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="subject" name="subject" required
                               value="<?php echo htmlspecialchars($form_subject); ?>"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Rezervasyon, Bilgi Talebi, Etkinlik...">
                    </div>

                    <!-- Mesaj -->
                    <div>
                        <label for="message" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-comment-dots text-blue-600 mr-2"></i>Mesajınız <span class="text-red-500">*</span>
                        </label>
                        <textarea id="message" name="message" rows="5" required
                                  class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Mesajınızı buraya yazın..."><?php echo htmlspecialchars($form_message); ?></textarea>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                            class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold py-4 px-6 rounded-xl transition duration-200 flex items-center justify-center shadow-lg">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Mesajı Gönder
                    </button>
                </form>
            </div>

            <!-- Harita -->
            <div class="bg-white p-8 rounded-2xl shadow-lg">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">
                    <i class="fas fa-map-marked-alt text-blue-600 mr-3"></i>Konumumuz
                </h2>
                <?php if (!empty($map_iframe_code)): ?>
                    <div class="rounded-xl overflow-hidden shadow-md h-96">
                        <?php echo $map_iframe_code; ?>
                    </div>
                <?php else: ?>
                    <div class="bg-gray-100 rounded-xl h-96 flex items-center justify-center">
                        <p class="text-gray-500">
                            <i class="fas fa-map-marker-alt mr-2"></i>
                            Harita henüz eklenmedi
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Country Code Selector
        const countryBtn = document.getElementById('countryCodeBtn');
        const countryDropdown = document.getElementById('countryDropdown');
        const countrySearch = document.getElementById('countrySearch');
        const selectedCountry = document.getElementById('selectedCountry');
        const countryCodeInput = document.getElementById('countryCode');
        const countryItems = document.querySelectorAll('.country-item');

        countryBtn.addEventListener('click', () => {
            countryDropdown.classList.toggle('hidden');
            if (!countryDropdown.classList.contains('hidden')) {
                countrySearch.focus();
            }
        });

        document.addEventListener('click', (e) => {
            if (!countryBtn.contains(e.target) && !countryDropdown.contains(e.target)) {
                countryDropdown.classList.add('hidden');
            }
        });

        countryItems.forEach(item => {
            item.addEventListener('click', () => {
                const code = item.dataset.code;
                const flag = item.dataset.flag;
                
                selectedCountry.innerHTML = `
                    <span class="flag-icon mr-2">${flag}</span>
                    <span class="font-medium">${code}</span>
                `;
                
                countryCodeInput.value = code;
                countryDropdown.classList.add('hidden');
                countrySearch.value = '';
                countryItems.forEach(i => i.style.display = 'block');
            });
        });

        countrySearch.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();
            countryItems.forEach(item => {
                const countryName = item.dataset.country.toLowerCase();
                const countryCode = item.dataset.code.toLowerCase();
                if (countryName.includes(searchTerm) || countryCode.includes(searchTerm)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>