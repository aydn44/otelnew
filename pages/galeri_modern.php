<?php
// pages/galeri_modern.php - Modern galeri sayfası
$pdo = $GLOBALS['pdo'] ?? null;

if (!$pdo) {
    require_once __DIR__ . '/../config.php';
    $pdo = $GLOBALS['pdo'];
}

// LanguageHelper'ı yükle
if (!class_exists('LanguageHelper')) {
    require_once __DIR__ . '/../helpers/LanguageHelper.php';
}
$langHelper = new LanguageHelper($pdo);
$currentLang = $langHelper->getCurrentLanguage();

// Sayfa başlığını ayarla
$data['title'] = 'Galeri - Hotel Marina City';

// Galeri kategorilerini çek (çok dilli)
$stmt = $pdo->prepare("
    SELECT gc.*, 
           COALESCE(gct.name, gct_default.name) as name
    FROM gallery_categories gc 
    LEFT JOIN gallery_category_translations gct ON gc.id = gct.category_id AND gct.language_code = ?
    LEFT JOIN gallery_category_translations gct_default ON gc.id = gct_default.category_id AND gct_default.language_code = 'tr'
    ORDER BY gc.sort_order ASC
");
$stmt->execute([$currentLang]);
$categories = $stmt->fetchAll();

// Galeri görsellerini çek (çok dilli)
$stmt = $pdo->prepare("
    SELECT gi.*, 
           COALESCE(git.title, git_default.title) as title
    FROM gallery_images gi 
    LEFT JOIN gallery_image_translations git ON gi.id = git.image_id AND git.language_code = ?
    LEFT JOIN gallery_image_translations git_default ON gi.id = git_default.image_id AND git_default.language_code = 'tr'
    ORDER BY gi.sort_order ASC, gi.id DESC
");
$stmt->execute([$currentLang]);
$gallery_images = $stmt->fetchAll();
?>

<!-- Modern CSS -->
<style>
.gallery-section {
    padding: 4rem 0;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    margin-top: 3rem;
}

.gallery-item {
    position: relative;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
}

.gallery-item:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.gallery-image {
    width: 100%;
    height: 250px;
    background-size: cover;
    background-position: center;
    position: relative;
}

.gallery-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, rgba(0,0,0,0.7), rgba(0,0,0,0.3));
    opacity: 0;
    transition: opacity 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.gallery-item:hover .gallery-overlay {
    opacity: 1;
}

.gallery-info {
    padding: 1.5rem;
    background: white;
}

.gallery-title {
    font-size: 1.25rem;
    font-weight: bold;
    color: #1f2937;
    margin-bottom: 0.5rem;
}

.gallery-description {
    color: #6b7280;
    font-size: 0.875rem;
    line-height: 1.5;
}

.category-filter {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 1rem;
    margin-bottom: 3rem;
}

.category-btn {
    padding: 0.75rem 1.5rem;
    border: 2px solid #3b82f6;
    background: white;
    color: #3b82f6;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s ease;
    cursor: pointer;
}

.category-btn:hover,
.category-btn.active {
    background: #3b82f6;
    color: white;
}

/* Modal */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.9);
}

.modal-content {
    position: relative;
    margin: auto;
    padding: 2rem;
    width: 90%;
    max-width: 800px;
    top: 50%;
    transform: translateY(-50%);
}

.modal-image {
    width: 100%;
    max-height: 70vh;
    object-fit: contain;
    border-radius: 10px;
}

.close {
    position: absolute;
    top: 1rem;
    right: 2rem;
    color: white;
    font-size: 2rem;
    font-weight: bold;
    cursor: pointer;
}

.close:hover {
    color: #3b82f6;
}

/* Sayfa başlığı */
.page-header {
    text-align: center;
    padding: 3rem 0 2rem;
}

.page-header h1 {
    font-size: 3rem;
    font-weight: bold;
    color: #1f2937;
    margin-bottom: 1rem;
}

.page-header p {
    font-size: 1.25rem;
    color: #6b7280;
}
</style>

<!-- Sayfa Başlığı -->
<div class="container mx-auto px-4">
    <div class="page-header">
        <h1></h1>
        <p></p>
    </div>
</div>

<!-- Galeri Bölümü -->
<section class="gallery-section">
    <div class="container mx-auto px-4">
        <!-- Kategori Filtreleri -->
        <div class="category-filter">
            <button class="category-btn active" data-category="all">Tümü</button>
            <?php foreach ($categories as $category): ?>
            <button class="category-btn" data-category="<?php echo $category['id']; ?>">
                <?php echo htmlspecialchars($category['name'] ?: 'Kategori ' . $category['id']); ?>
            </button>
            <?php endforeach; ?>
        </div>
        
        <!-- Galeri Grid -->
        <div class="gallery-grid" id="galleryGrid">
            <?php foreach ($gallery_images as $image): ?>
            <div class="gallery-item" data-category="<?php echo $image['category_id'] ?: 'all'; ?>" onclick="openModal('<?php echo 'uploads/' . $image['image_path']; ?>', '<?php echo htmlspecialchars($image['title'] ?: 'Galeri Görseli'); ?>', '')">
                <div class="gallery-image" style="background-image: url('<?php echo 'uploads/' . $image['image_path']; ?>')">
                    <div class="gallery-overlay">
                        <i class="fas fa-search-plus text-white text-3xl"></i>
                    </div>
                </div>
                <div class="gallery-info">
                    <h3 class="gallery-title"><?php echo htmlspecialchars($image['title'] ?: 'Galeri Görseli'); ?></h3>
                    <p class="gallery-description">Galeri görseli</p>
                </div>
            </div>
            <?php endforeach; ?>
            
            <!-- Örnek görseller (veritabanında görsel yoksa) -->
            <?php if (empty($gallery_images)): ?>
            <div class="gallery-item" data-category="rooms" onclick="openModal('https://images.unsplash.com/photo-1631049307264-da0ec9d70304?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80', 'Lüks Oda', 'Modern ve konforlu odalarımızda rahat edin')">
                <div class="gallery-image" style="background-image: url('https://images.unsplash.com/photo-1631049307264-da0ec9d70304?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80')">
                    <div class="gallery-overlay">
                        <i class="fas fa-search-plus text-white text-3xl"></i>
                    </div>
                </div>
                <div class="gallery-info">
                    <h3 class="gallery-title">Lüks Oda</h3>
                    <p class="gallery-description">Modern ve konforlu odalarımızda rahat edin</p>
                </div>
            </div>
            
            <div class="gallery-item" data-category="restaurant" onclick="openModal('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80', 'Restoran', 'Dünya mutfağından lezzetler')">
                <div class="gallery-image" style="background-image: url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80')">
                    <div class="gallery-overlay">
                        <i class="fas fa-search-plus text-white text-3xl"></i>
                    </div>
                </div>
                <div class="gallery-info">
                    <h3 class="gallery-title">Restoran</h3>
                    <p class="gallery-description">Dünya mutfağından lezzetler</p>
                </div>
            </div>
            
            <div class="gallery-item" data-category="spa" onclick="openModal('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80', 'Spa & Wellness', 'Rahatlamak için ideal ortam')">
                <div class="gallery-image" style="background-image: url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80')">
                    <div class="gallery-overlay">
                        <i class="fas fa-search-plus text-white text-3xl"></i>
                    </div>
                </div>
                <div class="gallery-info">
                    <h3 class="gallery-title">Spa & Wellness</h3>
                    <p class="gallery-description">Rahatlamak için ideal ortam</p>
                </div>
            </div>
            
            <div class="gallery-item" data-category="pool" onclick="openModal('https://images.unsplash.com/photo-1544551763-46a013bb70d5?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80', 'Yüzme Havuzu', 'Açık ve kapalı havuzlar')">
                <div class="gallery-image" style="background-image: url('https://images.unsplash.com/photo-1544551763-46a013bb70d5?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80')">
                    <div class="gallery-overlay">
                        <i class="fas fa-search-plus text-white text-3xl"></i>
                    </div>
                </div>
                <div class="gallery-info">
                    <h3 class="gallery-title">Yüzme Havuzu</h3>
                    <p class="gallery-description">Açık ve kapalı havuzlar</p>
                </div>
            </div>
            
            <div class="gallery-item" data-category="lobby" onclick="openModal('https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80', 'Lobby', 'Geniş ve ferah lobi alanı')">
                <div class="gallery-image" style="background-image: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80')">
                    <div class="gallery-overlay">
                        <i class="fas fa-search-plus text-white text-3xl"></i>
                    </div>
                </div>
                <div class="gallery-info">
                    <h3 class="gallery-title">Lobby</h3>
                    <p class="gallery-description">Geniş ve ferah lobi alanı</p>
                </div>
            </div>
            
            <div class="gallery-item" data-category="gym" onclick="openModal('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80', 'Fitness Center', 'Modern spor salonu')">
                <div class="gallery-image" style="background-image: url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80')">
                    <div class="gallery-overlay">
                        <i class="fas fa-search-plus text-white text-3xl"></i>
                    </div>
                </div>
                <div class="gallery-info">
                    <h3 class="gallery-title">Fitness Center</h3>
                    <p class="gallery-description">Modern spor salonu</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Modal -->
<div id="imageModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <img id="modalImage" class="modal-image" src="" alt="">
        <div id="modalTitle" class="text-white text-2xl font-bold mt-4"></div>
        <div id="modalDescription" class="text-gray-300 mt-2"></div>
    </div>
</div>

<script>
// Kategori filtreleme
document.querySelectorAll('.category-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        // Aktif butonu güncelle
        document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        
        // Kategori filtresi
        const category = this.getAttribute('data-category');
        const items = document.querySelectorAll('.gallery-item');
        
        items.forEach(item => {
            if (category === 'all' || item.getAttribute('data-category') === category) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });
});

// Modal açma
function openModal(imageSrc, title, description) {
    const modal = document.getElementById('imageModal');
    const modalImage = document.getElementById('modalImage');
    const modalTitle = document.getElementById('modalTitle');
    const modalDescription = document.getElementById('modalDescription');
    
    modalImage.src = imageSrc;
    modalTitle.textContent = title;
    modalDescription.textContent = description;
    modal.style.display = 'block';
}

// Modal kapatma
function closeModal() {
    document.getElementById('imageModal').style.display = 'none';
}

// Modal dışına tıklayınca kapat
window.onclick = function(event) {
    const modal = document.getElementById('imageModal');
    if (event.target === modal) {
        modal.style.display = 'none';
    }
}

// ESC tuşu ile kapat
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeModal();
    }
});
</script>