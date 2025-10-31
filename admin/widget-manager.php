<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../helpers/LanguageHelper.php';

$pdo = $GLOBALS['pdo'];
$langHelper = new LanguageHelper($pdo);
$activeLanguages = $langHelper->getActiveLanguages();

$success = $_SESSION['widget_success'] ?? null;
$error = $_SESSION['widget_error'] ?? null;
unset($_SESSION['widget_success'], $_SESSION['widget_error']);

$widget_types = $pdo->query("SELECT * FROM widget_types WHERE is_active = 1 ORDER BY display_name")->fetchAll();

$widgets = $pdo->query("
    SELECT w.*, wt.display_name as type_name, wt.icon 
    FROM widgets w 
    LEFT JOIN widget_types wt ON w.widget_type = wt.name 
    ORDER BY w.position, w.display_order
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Widget Yönetimi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .widget-preview {
            border: 2px dashed #ccc;
            min-height: 100px;
            transition: all 0.3s;
        }
        .widget-preview:hover {
            border-color: #3b82f6;
            background-color: #eff6ff;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
        
        <div class="flex-1 p-10">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800">
                    <i class="fas fa-th-large text-blue-600 mr-3"></i>Widget Yönetimi
                </h1>
                <button onclick="openAddWidgetModal()" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg">
                    <i class="fas fa-plus mr-2"></i>Yeni Widget Ekle
                </button>
            </div>

            <?php if ($success): ?>
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                    <i class="fas fa-check-circle mr-2"></i><?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                    <i class="fas fa-exclamation-circle mr-2"></i><?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
                <h2 class="text-xl font-semibold mb-4">
                    <i class="fas fa-eye text-blue-600 mr-2"></i>Widget Konumları Önizleme
                </h2>
                <div class="grid grid-cols-3 gap-4 mb-4">
                    <div class="widget-preview p-4 rounded">
                        <span class="text-sm text-gray-600">Sol Üst</span>
                        <div id="widgets-top-left" class="mt-2"></div>
                    </div>
                    <div class="widget-preview p-4 rounded">
                        <span class="text-sm text-gray-600">Üst Orta</span>
                        <div id="widgets-top-center" class="mt-2"></div>
                    </div>
                    <div class="widget-preview p-4 rounded">
                        <span class="text-sm text-gray-600">Sağ Üst</span>
                        <div id="widgets-top-right" class="mt-2"></div>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div class="widget-preview p-4 rounded">
                        <span class="text-sm text-gray-600">Sol Alt</span>
                        <div id="widgets-bottom-left" class="mt-2"></div>
                    </div>
                    <div class="widget-preview p-4 rounded">
                        <span class="text-sm text-gray-600">Alt Orta</span>
                        <div id="widgets-bottom-center" class="mt-2"></div>
                    </div>
                    <div class="widget-preview p-4 rounded">
                        <span class="text-sm text-gray-600">Sağ Alt</span>
                        <div id="widgets-bottom-right" class="mt-2"></div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-xl font-semibold mb-4">
                    <i class="fas fa-list text-blue-600 mr-2"></i>Aktif Widget'lar (<?php echo count($widgets); ?>)
                </h2>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="p-4 text-left">Tip</th>
                                <th class="p-4 text-left">Başlık</th>
                                <th class="p-4 text-left">Konum</th>
                                <th class="p-4 text-center">Mobil</th>
                                <th class="p-4 text-center">Desktop</th>
                                <th class="p-4 text-center">Durum</th>
                                <th class="p-4 text-right">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($widgets)): ?>
                                <tr>
                                    <td colspan="7" class="p-8 text-center text-gray-500">
                                        <i class="fas fa-inbox text-4xl mb-2"></i>
                                        <p>Henüz widget eklenmemiş</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($widgets as $widget): ?>
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="p-4">
                                            <i class="fas <?php echo htmlspecialchars($widget['icon']); ?> text-blue-600 mr-2"></i>
                                            <span class="font-medium"><?php echo htmlspecialchars($widget['type_name']); ?></span>
                                        </td>
                                        <td class="p-4"><?php echo htmlspecialchars($widget['title'] ?? '-'); ?></td>
                                        <td class="p-4">
                                            <span class="bg-gray-200 px-2 py-1 rounded text-sm">
                                                <?php echo htmlspecialchars($widget['position']); ?>
                                            </span>
                                        </td>
                                        <td class="p-4 text-center">
                                            <?php if ($widget['show_on_mobile']): ?>
                                                <i class="fas fa-check-circle text-green-600"></i>
                                            <?php else: ?>
                                                <i class="fas fa-times-circle text-red-600"></i>
                                            <?php endif; ?>
                                        </td>
                                        <td class="p-4 text-center">
                                            <?php if ($widget['show_on_desktop']): ?>
                                                <i class="fas fa-check-circle text-green-600"></i>
                                            <?php else: ?>
                                                <i class="fas fa-times-circle text-red-600"></i>
                                            <?php endif; ?>
                                        </td>
                                        <td class="p-4 text-center">
                                            <button onclick="toggleStatus(<?php echo $widget['id']; ?>)" 
                                                    class="px-3 py-1 rounded text-sm font-medium <?php echo $widget['is_active'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                                                <?php echo $widget['is_active'] ? 'Aktif' : 'Pasif'; ?>
                                            </button>
                                        </td>
                                        <td class="p-4 text-right space-x-2">
                                            <button onclick="editWidget(<?php echo $widget['id']; ?>)" 
                                                    class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                                <i class="fas fa-edit"></i> Düzenle
                                            </button>
                                            <button onclick="deleteWidget(<?php echo $widget['id']; ?>)" 
                                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                                <i class="fas fa-trash"></i> Sil
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                <?php foreach ($widget_types as $type): ?>
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="flex items-center mb-3">
                            <i class="fas <?php echo htmlspecialchars($type['icon']); ?> text-3xl text-blue-600 mr-3"></i>
                            <h3 class="text-lg font-semibold"><?php echo htmlspecialchars($type['display_name']); ?></h3>
                        </div>
                        <p class="text-sm text-gray-600 mb-4"><?php echo htmlspecialchars($type['description']); ?></p>
                        <button onclick="addWidgetType('<?php echo htmlspecialchars($type['name']); ?>')" 
                                class="w-full bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                            <i class="fas fa-plus mr-2"></i>Ekle
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="widgetModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full mx-4 max-h-screen overflow-y-auto">
            <div class="p-6 border-b flex justify-between items-center">
                <h2 class="text-2xl font-bold" id="modalTitle">Yeni Widget Ekle</h2>
                <button onclick="closeWidgetModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            
            <form id="widgetForm" action="widget_actions.php" method="POST" class="p-6">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="widget_id" id="widget_id">
                
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">Widget Tipi</label>
                    <select name="widget_type" id="widget_type" class="w-full border rounded-lg px-3 py-2" required onchange="updateWidgetSpecificSettings(this.value)">
                        <option value="">Seçiniz...</option>
                        <?php foreach ($widget_types as $type): ?>
                            <option value="<?php echo htmlspecialchars($type['name']); ?>">
                                <?php echo htmlspecialchars($type['display_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-6">
                    <div class="border-b border-gray-200 mb-4">
                        <div class="flex space-x-2 overflow-x-auto">
                            <?php foreach ($activeLanguages as $index => $lang): ?>
                                <button type="button" 
                                        class="lang-tab px-4 py-2 rounded-t-lg font-medium whitespace-nowrap <?php echo $index === 0 ? 'bg-blue-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>" 
                                        data-lang="<?php echo $lang['code']; ?>"
                                        onclick="switchLangTab('<?php echo $lang['code']; ?>')">
                                    <span class="mr-2"><?php echo $lang['flag'] ?? '🌐'; ?></span><?php echo htmlspecialchars($lang['name']); ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <?php foreach ($activeLanguages as $index => $lang): ?>
                        <div class="lang-content <?php echo $index === 0 ? '' : 'hidden'; ?>" data-lang="<?php echo $lang['code']; ?>">
                            <div class="mb-4">
                                <label class="block text-sm font-medium mb-2">Başlık (<?php echo $lang['name']; ?>)</label>
                                <input type="text" name="title[<?php echo $lang['code']; ?>]" class="w-full border rounded-lg px-3 py-2">
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-medium mb-2">İçerik (<?php echo $lang['name']; ?>)</label>
                                <textarea name="content[<?php echo $lang['code']; ?>]" rows="3" class="w-full border rounded-lg px-3 py-2"></textarea>
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-medium mb-2">Buton Metni (<?php echo $lang['name']; ?>)</label>
                                <input type="text" name="button_text[<?php echo $lang['code']; ?>]" class="w-full border rounded-lg px-3 py-2">
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Konum Seçici -->
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">Widget Konumu</label>
                    <div class="border-2 border-gray-300 rounded-lg p-4 bg-gray-50">
                        <div class="grid grid-cols-3 gap-3 mb-3">
                            <button type="button" onclick="selectPosition('top-left')" 
                                    class="position-btn p-4 border-2 rounded-lg hover:bg-blue-50 hover:border-blue-500 transition" 
                                    data-position="top-left">
                                <i class="fas fa-arrow-up-left text-2xl text-gray-400"></i>
                                <p class="text-xs mt-2">Sol Üst</p>
                            </button>
                            <button type="button" onclick="selectPosition('top-center')" 
                                    class="position-btn p-4 border-2 rounded-lg hover:bg-blue-50 hover:border-blue-500 transition" 
                                    data-position="top-center">
                                <i class="fas fa-arrow-up text-2xl text-gray-400"></i>
                                <p class="text-xs mt-2">Üst Orta</p>
                            </button>
                            <button type="button" onclick="selectPosition('top-right')" 
                                    class="position-btn p-4 border-2 rounded-lg hover:bg-blue-50 hover:border-blue-500 transition" 
                                    data-position="top-right">
                                <i class="fas fa-arrow-up-right text-2xl text-gray-400"></i>
                                <p class="text-xs mt-2">Sağ Üst</p>
                            </button>
                        </div>
                        <div class="grid grid-cols-3 gap-3">
                            <button type="button" onclick="selectPosition('bottom-left')" 
                                    class="position-btn p-4 border-2 rounded-lg hover:bg-blue-50 hover:border-blue-500 transition" 
                                    data-position="bottom-left">
                                <i class="fas fa-arrow-down-left text-2xl text-gray-400"></i>
                                <p class="text-xs mt-2">Sol Alt</p>
                            </button>
                            <button type="button" onclick="selectPosition('bottom-center')" 
                                    class="position-btn p-4 border-2 rounded-lg hover:bg-blue-50 hover:border-blue-500 transition" 
                                    data-position="bottom-center">
                                <i class="fas fa-arrow-down text-2xl text-gray-400"></i>
                                <p class="text-xs mt-2">Alt Orta</p>
                            </button>
                            <button type="button" onclick="selectPosition('bottom-right')" 
                                    class="position-btn p-4 border-2 rounded-lg hover:bg-blue-50 hover:border-blue-500 transition active" 
                                    data-position="bottom-right">
                                <i class="fas fa-arrow-down-right text-2xl text-blue-600"></i>
                                <p class="text-xs mt-2 font-bold">Sağ Alt</p>
                                <p class="text-xs text-green-600 mt-1">✓ Seçili</p>
                            </button>
                        </div>
                    </div>
                    <input type="hidden" name="position" id="selected_position" value="bottom-right">
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">Sıralama</label>
                    <input type="number" name="display_order" value="0" class="w-full border rounded-lg px-3 py-2">
                </div>

                <div class="grid grid-cols-3 gap-4 mb-6">
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded">
                        <span>Aktif</span>
                    </label>
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="show_on_mobile" value="1" checked class="rounded">
                        <span>Mobilde Göster</span>
                    </label>
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="show_on_desktop" value="1" checked class="rounded">
                        <span>Desktop'ta Göster</span>
                    </label>
                </div>

                <!-- WhatsApp Alanları -->
                <div id="whatsapp-settings" style="display: none;" class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <h4 class="text-lg font-semibold mb-4 text-green-700">WhatsApp Ayarları</h4>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">WhatsApp Numarası</label>
                        <input type="text" name="phone" class="w-full border rounded-lg px-3 py-2" placeholder="+905551234567">
                        <p class="text-xs text-gray-600 mt-1">Örnek: +905551234567</p>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Varsayılan Mesaj</label>
                        <textarea name="message" class="w-full border rounded-lg px-3 py-2" rows="3" placeholder="Merhaba, size sorularım var..."></textarea>
                    </div>
                </div>

                <!-- Duyuru Alanları -->
                <div id="announcement-settings" style="display: none;" class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <h4 class="text-lg font-semibold mb-4 text-yellow-700">Duyuru Ayarları</h4>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Görüntülenme Süresi (ms)</label>
                        <input type="number" name="display_duration" class="w-full border rounded-lg px-3 py-2" value="5000">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Bağlantı URL'i</label>
                        <input type="url" name="link_url" class="w-full border rounded-lg px-3 py-2" placeholder="https://example.com">
                    </div>
                </div>

                <div class="flex justify-end space-x-4 mt-8">
                    <button type="button" onclick="closeWidgetModal()" class="px-6 py-2 border rounded-lg hover:bg-gray-50">
                        İptal
                    </button>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        <i class="fas fa-save mr-2"></i>Kaydet
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .position-btn.active {
            background-color: #eff6ff !important;
            border-color: #3b82f6 !important;
        }
        .position-btn.active i {
            color: #3b82f6 !important;
        }
    </style>

    <script>
        function openAddWidgetModal() {
            document.getElementById('widgetModal').classList.remove('hidden');
            document.getElementById('widgetModal').classList.add('flex');
            document.getElementById('widgetForm').reset();
            document.getElementById('widget_id').value = '';
            document.querySelector('input[name="action"]').value = 'add';
            document.getElementById('modalTitle').textContent = 'Yeni Widget Ekle';
            selectPosition('bottom-right');
            updateWidgetSpecificSettings('');
        }

        function closeWidgetModal() {
            document.getElementById('widgetModal').classList.add('hidden');
            document.getElementById('widgetModal').classList.remove('flex');
        }
        
        function updateWidgetSpecificSettings(widgetType) {
            document.getElementById('whatsapp-settings').style.display = 'none';
            document.getElementById('announcement-settings').style.display = 'none';
            
            if (widgetType === 'whatsapp') {
                document.getElementById('whatsapp-settings').style.display = 'block';
            } else if (widgetType === 'announcement') {
                document.getElementById('announcement-settings').style.display = 'block';
            }
        }

        function selectPosition(position) {
            document.querySelectorAll('.position-btn').forEach(btn => {
                btn.classList.remove('active');
                const icon = btn.querySelector('i');
                if (icon) {
                    icon.classList.remove('text-blue-600');
                    icon.classList.add('text-gray-400');
                }
                const checkmark = btn.querySelector('.text-green-600');
                if (checkmark) checkmark.remove();
            });
            
            const selectedBtn = document.querySelector(`[data-position="${position}"]`);
            if (selectedBtn) {
                selectedBtn.classList.add('active');
                const icon = selectedBtn.querySelector('i');
                if (icon) {
                    icon.classList.remove('text-gray-400');
                    icon.classList.add('text-blue-600');
                }
                
                const checkmark = document.createElement('p');
                checkmark.className = 'text-xs text-green-600 mt-1';
                checkmark.innerHTML = '✓ Seçili';
                selectedBtn.appendChild(checkmark);
            }
            
            document.getElementById('selected_position').value = position;
        }

        function switchLangTab(lang) {
            document.querySelectorAll('.lang-tab').forEach(tab => {
                tab.classList.remove('bg-blue-500', 'text-white');
                tab.classList.add('bg-gray-100', 'text-gray-700');
            });
            document.querySelector(`.lang-tab[data-lang="${lang}"]`).classList.add('bg-blue-500', 'text-white');
            document.querySelector(`.lang-tab[data-lang="${lang}"]`).classList.remove('bg-gray-100', 'text-gray-700');
            
            document.querySelectorAll('.lang-content').forEach(content => {
                content.classList.add('hidden');
            });
            document.querySelector(`.lang-content[data-lang="${lang}"]`).classList.remove('hidden');
        }

        function addWidgetType(type) {
            document.getElementById('widget_type').value = type;
            updateWidgetSpecificSettings(type);
            openAddWidgetModal();
        }

        function editWidget(id) {
            fetch(`widget_actions.php?action=get_widget&id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const widget = data.widget;
                        openAddWidgetModal();
                        
                        setTimeout(() => {
                            document.getElementById('modalTitle').textContent = 'Widget Düzenle';
                            document.getElementById('widget_id').value = widget.id || '';
                            document.getElementById('widget_type').value = widget.widget_type || '';
                            document.querySelector('input[name="display_order"]').value = widget.display_order || 0;
                            
                            document.querySelector('input[name="is_active"]').checked = widget.is_active == 1;
                            document.querySelector('input[name="show_on_mobile"]').checked = widget.show_on_mobile == 1;
                            document.querySelector('input[name="show_on_desktop"]').checked = widget.show_on_desktop == 1;
                            
                            document.querySelector('input[name="action"]').value = 'update';
                            
                            if (widget.position) {
                                selectPosition(widget.position);
                            }
                            
                            updateWidgetSpecificSettings(widget.widget_type);
                            
                            if (widget.settings && typeof widget.settings === 'object') {
                                Object.keys(widget.settings).forEach(key => {
                                    const input = document.querySelector(`input[name="${key}"], textarea[name="${key}"], select[name="${key}"]`);
                                    if (input) {
                                        if (input.type === 'checkbox') {
                                            input.checked = widget.settings[key] == 1 || widget.settings[key] === true;
                                        } else {
                                            input.value = widget.settings[key] || '';
                                        }
                                    }
                                });
                            }
                            
                            if (widget.translations && typeof widget.translations === 'object') {
                                Object.keys(widget.translations).forEach(lang => {
                                    const trans = widget.translations[lang];
                                    const titleInput = document.querySelector(`input[name="title[${lang}]"]`);
                                    const contentInput = document.querySelector(`textarea[name="content[${lang}]"]`);
                                    const buttonInput = document.querySelector(`input[name="button_text[${lang}]"]`);
                                    
                                    if (titleInput) titleInput.value = trans.title || '';
                                    if (contentInput) contentInput.value = trans.content || '';
                                    if (buttonInput) buttonInput.value = trans.button_text || '';
                                });
                            }
                            
                            const firstLang = document.querySelector('.lang-tab');
                            if (firstLang) {
                                switchLangTab(firstLang.getAttribute('data-lang'));
                            }
                        }, 150);
                    } else {
                        alert('Widget yüklenirken hata oluştu');
                    }
                })
                .catch(error => {
                    console.error('Hata:', error);
                    alert('Hata oluştu');
                });
        }

        function toggleStatus(id) {
            if (confirm('Durum değiştirilsin mi?')) {
                window.location.href = `widget_actions.php?action=toggle&id=${id}`;
            }
        }

        function deleteWidget(id) {
            if (confirm('Widget silinsin mi?')) {
                window.location.href = `widget_actions.php?action=delete&id=${id}`;
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            <?php foreach ($widgets as $widget): ?>
                <?php if ($widget['is_active']): ?>
                    const widget<?php echo $widget['id']; ?> = document.createElement('div');
                    widget<?php echo $widget['id']; ?>.className = 'bg-blue-100 px-2 py-1 rounded mb-1 text-xs';
                    widget<?php echo $widget['id']; ?>.innerHTML = '<i class="fas <?php echo $widget['icon']; ?> mr-1"></i><?php echo htmlspecialchars($widget['title'] ?? $widget['type_name']); ?>';
                    document.getElementById('widgets-<?php echo $widget['position']; ?>').appendChild(widget<?php echo $widget['id']; ?>);
                <?php endif; ?>
            <?php endforeach; ?>
        });
    </script>
</body>
</html>