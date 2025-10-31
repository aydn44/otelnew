<?php
// admin/contact-form-fields.php - İletişim Formu Alan Yönetimi

// HATA AYIKLAMA (Geliştirme için)
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config.php';

$pdo = $GLOBALS['pdo'];

$success = '';
$error = '';

// Form alanlarını çek
function getFormFields() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT * FROM contact_form_fields ORDER BY display_order ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

// AJAX işlemleri
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    try {
        if ($_POST['action'] === 'add_field') {
            $label_tr = trim($_POST['label_tr'] ?? '');
            $field_type = trim($_POST['field_type'] ?? 'text');
            $is_required = isset($_POST['is_required']) ? 1 : 0;
            $display_order = intval($_POST['display_order'] ?? 0);
            
            if (empty($label_tr)) {
                echo json_encode(['success' => false, 'message' => 'Türkçe etiket zorunludur']);
                exit;
            }
            
            $stmt = $pdo->prepare("INSERT INTO contact_form_fields 
                (label_tr, label_en, label_de, label_ru, label_ar, label_it, label_fr, 
                 field_type, is_required, is_active, display_order) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?)");
            
            $stmt->execute([
                $label_tr,
                trim($_POST['label_en'] ?? $label_tr),
                trim($_POST['label_de'] ?? $label_tr),
                trim($_POST['label_ru'] ?? $label_tr),
                trim($_POST['label_ar'] ?? $label_tr),
                trim($_POST['label_it'] ?? $label_tr),
                trim($_POST['label_fr'] ?? $label_tr),
                $field_type,
                $is_required,
                $display_order
            ]);
            
            echo json_encode(['success' => true, 'message' => 'Alan başarıyla eklendi']);
            exit;
        }
        
        if ($_POST['action'] === 'update_field') {
            $id = intval($_POST['id']);
            $label_tr = trim($_POST['label_tr'] ?? '');
            
            if (empty($label_tr)) {
                echo json_encode(['success' => false, 'message' => 'Türkçe etiket zorunludur']);
                exit;
            }
            
            $stmt = $pdo->prepare("UPDATE contact_form_fields SET 
                label_tr = ?, label_en = ?, label_de = ?, label_ru = ?, 
                label_ar = ?, label_it = ?, label_fr = ?,
                field_type = ?, is_required = ?, display_order = ?
                WHERE id = ?");
            
            $stmt->execute([
                $label_tr,
                trim($_POST['label_en'] ?? $label_tr),
                trim($_POST['label_de'] ?? $label_tr),
                trim($_POST['label_ru'] ?? $label_tr),
                trim($_POST['label_ar'] ?? $label_tr),
                trim($_POST['label_it'] ?? $label_tr),
                trim($_POST['label_fr'] ?? $label_tr),
                trim($_POST['field_type'] ?? 'text'),
                isset($_POST['is_required']) ? 1 : 0,
                intval($_POST['display_order'] ?? 0),
                $id
            ]);
            
            echo json_encode(['success' => true, 'message' => 'Alan başarıyla güncellendi']);
            exit;
        }
        
        if ($_POST['action'] === 'delete_field') {
            $id = intval($_POST['id']);
            $stmt = $pdo->prepare("DELETE FROM contact_form_fields WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true, 'message' => 'Alan başarıyla silindi']);
            exit;
        }
        
        if ($_POST['action'] === 'toggle_status') {
            $id = intval($_POST['id']);
            $stmt = $pdo->prepare("UPDATE contact_form_fields SET is_active = NOT is_active WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true, 'message' => 'Durum güncellendi']);
            exit;
        }
        
        echo json_encode(['success' => false, 'message' => 'Geçersiz işlem']);
        exit;
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Hata: ' . $e->getMessage()]);
        exit;
    }
}

$form_fields = getFormFields();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İletişim Formu Alan Yönetimi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex">
        <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
        
        <div class="flex-1 p-8">
            <div class="max-w-6xl mx-auto">
                <div class="flex justify-between items-center mb-8">
                    <h1 class="text-3xl font-bold text-gray-800">İletişim Formu Alan Yönetimi</h1>
                    <button onclick="openAddModal()" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                        <i class="fas fa-plus mr-2"></i>Yeni Alan Ekle
                    </button>
                </div>

                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
                    <p class="text-blue-700">
                        <i class="fas fa-info-circle mr-2"></i>
                        Form alanları iletişim sayfasında gösterilir. Varsayılan alanlar (Ad Soyad, E-posta, Mesaj) sistem tarafından otomatik eklenir.
                    </p>
                </div>

                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sıra</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Etiket (TR)</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tip</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Zorunlu</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Durum</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php if (empty($form_fields)): ?>
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                        Henüz form alanı eklenmemiş. "Yeni Alan Ekle" butonuna tıklayarak başlayın.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($form_fields as $field): ?>
                                    <tr>
                                        <td class="px-6 py-4"><?php echo $field['display_order']; ?></td>
                                        <td class="px-6 py-4 font-medium"><?php echo htmlspecialchars($field['label_tr'] ?? 'Tanımsız'); ?></td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 bg-gray-100 rounded text-sm"><?php echo $field['field_type']; ?></span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <?php if ($field['is_required']): ?>
                                                <span class="text-red-600"><i class="fas fa-check"></i></span>
                                            <?php else: ?>
                                                <span class="text-gray-400"><i class="fas fa-times"></i></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4">
                                            <button onclick="toggleStatus(<?php echo $field['id']; ?>)" 
                                                    class="px-3 py-1 rounded <?php echo $field['is_active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                                <?php echo $field['is_active'] ? 'Aktif' : 'Pasif'; ?>
                                            </button>
                                        </td>
                                        <td class="px-6 py-4">
                                            <button onclick='editField(<?php echo json_encode($field); ?>)' 
                                                    class="text-blue-600 hover:text-blue-800 mr-3">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button onclick="deleteField(<?php echo $field['id']; ?>)" 
                                                    class="text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="fieldModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 max-w-4xl w-full mx-4 max-h-screen overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h2 id="modalTitle" class="text-2xl font-bold">Yeni Alan Ekle</h2>
                <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>

            <form id="fieldForm" onsubmit="saveField(event)">
                <input type="hidden" id="fieldId" name="id">
                
                <div class="mb-6">
                    <div class="border-b border-gray-200">
                        <nav class="flex space-x-4" id="tabNav">
                            <button type="button" onclick="switchTab('tr')" data-lang="tr" class="tab-btn px-4 py-2 border-b-2 border-blue-500 text-blue-600 font-medium">🇹🇷 Türkçe</button>
                            <button type="button" onclick="switchTab('en')" data-lang="en" class="tab-btn px-4 py-2 border-b-2 border-transparent text-gray-500">🇬🇧 English</button>
                            <button type="button" onclick="switchTab('de')" data-lang="de" class="tab-btn px-4 py-2 border-b-2 border-transparent text-gray-500">🇩🇪 Deutsch</button>
                            <button type="button" onclick="switchTab('ru')" data-lang="ru" class="tab-btn px-4 py-2 border-b-2 border-transparent text-gray-500">🇷🇺 Русский</button>
                            <button type="button" onclick="switchTab('ar')" data-lang="ar" class="tab-btn px-4 py-2 border-b-2 border-transparent text-gray-500">🇸🇦 العربية</button>
                            <button type="button" onclick="switchTab('it')" data-lang="it" class="tab-btn px-4 py-2 border-b-2 border-transparent text-gray-500">🇮🇹 Italiano</button>
                            <button type="button" onclick="switchTab('fr')" data-lang="fr" class="tab-btn px-4 py-2 border-b-2 border-transparent text-gray-500">🇫🇷 Français</button>
                        </nav>
                    </div>
                </div>

                <!-- Dil İçerikleri -->
                <div id="lang-tr" class="lang-content">
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Etiket (Türkçe) *</label>
                        <input type="text" name="label_tr" id="label_tr" required class="w-full border rounded px-4 py-2">
                    </div>
                </div>

                <div id="lang-en" class="lang-content hidden">
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Label (English)</label>
                        <input type="text" name="label_en" id="label_en" class="w-full border rounded px-4 py-2">
                    </div>
                </div>

                <div id="lang-de" class="lang-content hidden">
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Etikett (Deutsch)</label>
                        <input type="text" name="label_de" id="label_de" class="w-full border rounded px-4 py-2">
                    </div>
                </div>

                <div id="lang-ru" class="lang-content hidden">
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Метка (Русский)</label>
                        <input type="text" name="label_ru" id="label_ru" class="w-full border rounded px-4 py-2">
                    </div>
                </div>

                <div id="lang-ar" class="lang-content hidden">
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">تسمية (العربية)</label>
                        <input type="text" name="label_ar" id="label_ar" class="w-full border rounded px-4 py-2">
                    </div>
                </div>

                <div id="lang-it" class="lang-content hidden">
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Etichetta (Italiano)</label>
                        <input type="text" name="label_it" id="label_it" class="w-full border rounded px-4 py-2">
                    </div>
                </div>

                <div id="lang-fr" class="lang-content hidden">
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Étiquette (Français)</label>
                        <input type="text" name="label_fr" id="label_fr" class="w-full border rounded px-4 py-2">
                    </div>
                </div>

                <!-- Ortak Ayarlar -->
                <div class="border-t pt-6 mt-6">
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Alan Tipi</label>
                            <select name="field_type" id="field_type" class="w-full border rounded px-4 py-2">
                                <option value="text">Metin</option>
                                <option value="email">E-posta</option>
                                <option value="tel">Telefon</option>
                                <option value="number">Sayı</option>
                                <option value="date">Tarih</option>
                                <option value="textarea">Uzun Metin</option>
                                <option value="select">Seçim Listesi</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Sıra</label>
                            <input type="number" name="display_order" id="display_order" value="0" class="w-full border rounded px-4 py-2">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_required" id="is_required" class="mr-2">
                            <span class="text-gray-700 font-bold">Zorunlu Alan</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end space-x-4">
                    <button type="button" onclick="closeModal()" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">İptal</button>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Kaydet</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function switchTab(lang) {
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('border-blue-500', 'text-blue-600');
            btn.classList.add('border-transparent', 'text-gray-500');
        });
        document.querySelector(`[data-lang="${lang}"]`).classList.add('border-blue-500', 'text-blue-600');
        document.querySelector(`[data-lang="${lang}"]`).classList.remove('border-transparent', 'text-gray-500');
        
        document.querySelectorAll('.lang-content').forEach(content => content.classList.add('hidden'));
        document.getElementById(`lang-${lang}`).classList.remove('hidden');
    }

    function openAddModal() {
        document.getElementById('modalTitle').textContent = 'Yeni Alan Ekle';
        document.getElementById('fieldForm').reset();
        document.getElementById('fieldId').value = '';
        document.getElementById('fieldModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('fieldModal').classList.add('hidden');
    }

    function editField(field) {
        document.getElementById('modalTitle').textContent = 'Alan Düzenle';
        document.getElementById('fieldId').value = field.id;
        document.getElementById('label_tr').value = field.label_tr;
        document.getElementById('label_en').value = field.label_en || '';
        document.getElementById('label_de').value = field.label_de || '';
        document.getElementById('label_ru').value = field.label_ru || '';
        document.getElementById('label_ar').value = field.label_ar || '';
        document.getElementById('label_it').value = field.label_it || '';
        document.getElementById('label_fr').value = field.label_fr || '';
        document.getElementById('field_type').value = field.field_type;
        document.getElementById('is_required').checked = field.is_required == 1;
        document.getElementById('display_order').value = field.display_order;
        document.getElementById('fieldModal').classList.remove('hidden');
    }

    function saveField(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        const id = document.getElementById('fieldId').value;
        formData.append('action', id ? 'update_field' : 'add_field');
        
        fetch('contact-form-fields.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            // Yanıtı kontrol et
            if (!response.ok) {
                throw new Error('HTTP error! status: ' + response.status);
            }
            return response.text(); // Önce text olarak al
        })
        .then(text => {
            console.log('Sunucu yanıtı:', text); // Debug için
            try {
                const data = JSON.parse(text);
                if (data.success) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert('Hata: ' + data.message);
                }
            } catch (e) {
                console.error('JSON parse hatası:', e);
                console.error('Gelen veri:', text);
                alert('Sunucu hatası! Console\'u kontrol edin (F12)');
            }
        })
        .catch(error => {
            console.error('Fetch hatası:', error);
            alert('Bağlantı hatası: ' + error.message);
        });
    }

    function deleteField(id) {
        if (!confirm('Bu alanı silmek istediğinizden emin misiniz?')) return;
        
        const formData = new FormData();
        formData.append('action', 'delete_field');
        formData.append('id', id);
        
        fetch('contact-form-fields.php', {
            method: 'POST',
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            }
        });
    }

    function toggleStatus(id) {
        const formData = new FormData();
        formData.append('action', 'toggle_status');
        formData.append('id', id);
        
        fetch('contact-form-fields.php', {
            method: 'POST',
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }
    </script>
</body>
</html>