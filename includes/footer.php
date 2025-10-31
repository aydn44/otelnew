</main>
    <footer class="bg-gray-800 text-white p-8">
        <?php
        $settings = [];
        if (isset($pdo)) {
            try {
                $settings = $pdo->query("SELECT setting_key, setting_value FROM settings")->fetchAll(PDO::FETCH_KEY_PAIR);
            } catch (Exception $e) { $settings = []; }
        }
        $footerStyle = '';
        if (!empty($settings['footer_bg_color']) && empty($settings['footer_transparent'])) {
            $footerStyle = 'background-color: ' . htmlspecialchars($settings['footer_bg_color']) . ' !important;';
        }
        ?>
        <div style="<?php echo $footerStyle; ?>">
        <div class="container mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 text-center md:text-left">
            <?php if (!empty($settings['footer_html'])): ?>
                <?php echo $settings['footer_html']; ?>
            <?php endif; ?>
            <div>
                <h3 class="text-lg font-bold mb-2">İletişim</h3>
                <p><strong>Telefon:</strong> <?php echo htmlspecialchars($settings['contact_phone'] ?? '+90 123 456 7890'); ?></p>
                <p><strong>E-posta:</strong> <?php echo htmlspecialchars($settings['contact_email'] ?? 'info@example.com'); ?></p>
                <p><strong>Adres:</strong> <?php echo htmlspecialchars($settings['contact_address'] ?? 'Adres bilgisi'); ?></p>
                <form action="subscribe_newsletter.php" method="POST" class="mt-4">
                    <input type="email" name="email" placeholder="Bülten için e-posta" class="w-full p-2 rounded-md bg-gray-700 text-white border-gray-500" required>
                    <button type="submit" class="mt-2 bg-yellow-500 hover:bg-yellow-600 text-black font-bold p-2 rounded-md w-full">Abone Ol</button>
                </form>
            </div>
            <div class="text-center">
                <h3 class="text-lg font-bold mb-2">Bizi Takip Edin</h3>
                <div class="flex justify-center space-x-4">
                    <?php if (!empty($settings['social_facebook'])): ?>
                    <a href="<?php echo htmlspecialchars($settings['social_facebook']); ?>" class="text-white hover:text-gray-400"><i class="fab fa-facebook-f fa-2x"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($settings['social_instagram'])): ?>
                    <a href="<?php echo htmlspecialchars($settings['social_instagram']); ?>" class="text-white hover:text-gray-400"><i class="fab fa-instagram fa-2x"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($settings['social_twitter'])): ?>
                    <a href="<?php echo htmlspecialchars($settings['social_twitter']); ?>" class="text-white hover:text-gray-400"><i class="fab fa-twitter fa-2x"></i></a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="text-center md:text-right mt-4 md:mt-0">
                <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($settings['site_name'] ?? 'Otel Adı'); ?> | Tüm Hakları Saklıdır.</p>
                <?php if (!empty($settings['footer_html'])): ?>
                <div class="mt-3 text-sm text-gray-200"><?php echo $settings['footer_html']; ?></div>
                <?php endif; ?>
            </div>
        </div>
        </div>
    </footer>

</div> 

</body>
</html>