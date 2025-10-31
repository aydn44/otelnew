<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth_check.php';

$pdo = $GLOBALS['pdo'];

// Kurları çek
$stmt = $pdo->prepare("
    SELECT code, name, symbol, rate_to_base, is_base, updated_at 
    FROM currency_rates 
    ORDER BY is_base DESC, code ASC
");
$stmt->execute();
$currencies = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ana para birimini bul
$baseCurrency = 'TL';
foreach ($currencies as $currency) {
    if ($currency['is_base'] == 1) {
        $baseCurrency = $currency['code'];
        break;
    }
}

// Kullanıcı adını al
$userName = $_SESSION['user_name'] ?? 'Yönetici';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Döviz Kuru Yönetimi</title>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .sidebar-link.active { background-color: #1D4ED8; }
        .currency-card {
            transition: all 0.3s ease;
        }
        .currency-card:hover {
            transform: translateY(-4px);
        }
        .base-currency {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body class="bg-gray-200">
    <div class="flex min-h-screen">
        <?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
        
        <div class="flex-1 p-10">
            <header class="mb-8">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Döviz Kuru Yönetimi</h1>
                        <p class="text-gray-600">Para birimleri ve kurlarını yönetin</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <button onclick="addNewCurrency()" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg flex items-center">
                            <i class="fas fa-plus-circle mr-2"></i>Yeni Para Birimi
                        </button>
                        <button onclick="updateFromAPI()" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg flex items-center">
                            <i class="fas fa-sync-alt mr-2"></i>API'den Güncelle
                        </button>
                    </div>
                </div>
            </header>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-gray-600">Aktif Para Birimleri</h3>
                            <p class="text-3xl font-bold mt-2"><?php echo count($currencies); ?></p>
                        </div>
                        <i class="fas fa-coins text-3xl text-blue-500"></i>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-gray-600">Ana Para Birimi</h3>
                            <p class="text-3xl font-bold mt-2"><?php echo $baseCurrency; ?></p>
                        </div>
                        <i class="fas fa-money-bill-wave text-3xl text-green-500"></i>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-gray-600">Son Güncelleme</h3>
                            <p class="text-2xl font-bold mt-2">Bugün</p>
                        </div>
                        <i class="fas fa-clock text-3xl text-purple-500"></i>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-gray-600">Sistem Durumu</h3>
                            <p class="text-2xl font-bold mt-2 text-green-600">Aktif</p>
                        </div>
                        <i class="fas fa-check-circle text-3xl text-green-500"></i>
                    </div>
                </div>
            </div>

            <!-- Currency Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($currencies as $currency): ?>
                <div class="bg-white rounded-lg shadow-lg currency-card <?php echo $currency['is_base'] ? 'base-currency text-white' : ''; ?>">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center">
                                <div class="w-12 h-12 rounded-full <?php echo $currency['is_base'] ? 'bg-white/20' : 'bg-gray-100'; ?> flex items-center justify-center mr-3">
                                    <span class="text-2xl <?php echo $currency['is_base'] ? 'text-white' : ''; ?>">
                                        <?php echo htmlspecialchars($currency['symbol']); ?>
                                    </span>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-lg"><?php echo htmlspecialchars($currency['code']); ?></h3>
                                    <p class="text-sm <?php echo $currency['is_base'] ? 'text-white/80' : 'text-gray-600'; ?>">
                                        <?php echo htmlspecialchars($currency['name']); ?>
                                    </p>
                                </div>
                            </div>
                            <?php if ($currency['is_base']): ?>
                                <span class="bg-white/20 text-white px-2 py-1 rounded text-xs">Ana Birim</span>
                            <?php else: ?>
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">Aktif</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-sm <?php echo $currency['is_base'] ? 'text-white/80' : 'text-gray-600'; ?> mb-1">
                                <?php echo $currency['is_base'] ? 'Kur Değeri' : '1 ' . $currency['code'] . ' = ? ' . $baseCurrency; ?>
                            </label>
                            <input type="number" 
                                   id="rate_<?php echo $currency['code']; ?>" 
                                   value="<?php echo number_format($currency['rate_to_base'], 2); ?>" 
                                   step="0.01"
                                   <?php echo $currency['is_base'] ? 'disabled' : ''; ?>
                                   class="w-full px-3 py-2 border rounded-lg <?php echo $currency['is_base'] ? 'bg-white/20 text-white cursor-not-allowed' : 'border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent'; ?>">
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <span class="text-xs <?php echo $currency['is_base'] ? 'text-white/60' : 'text-gray-500'; ?>">
                                <?php 
                                if ($currency['is_base']) {
                                    echo 'Sabit değer';
                                } else {
                                    $updated = new DateTime($currency['updated_at']);
                                    $now = new DateTime();
                                    $diff = $now->diff($updated);
                                    if ($diff->days > 0) {
                                        echo $diff->days . ' gün önce';
                                    } elseif ($diff->h > 0) {
                                        echo $diff->h . ' saat önce';
                                    } else {
                                        echo $diff->i . ' dakika önce';
                                    }
                                }
                                ?>
                            </span>
                            <?php if ($currency['is_base']): ?>
                                <button class="bg-white/20 text-white px-3 py-1 rounded text-sm cursor-not-allowed" disabled>
                                    <i class="fas fa-lock mr-1"></i>Kilitli
                                </button>
                            <?php else: ?>
                                <div class="flex space-x-2">
                                    <button onclick="updateRate('<?php echo $currency['code']; ?>')" 
                                            class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                        <i class="fas fa-check mr-1"></i>Güncelle
                                    </button>
                                    <button onclick="deleteCurrency('<?php echo $currency['code']; ?>')" 
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Bulk Actions -->
            <div class="mt-8 bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-semibold mb-4">
                    <i class="fas fa-cogs mr-2"></i>Toplu İşlemler
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <button onclick="updateAllRates()" class="bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white py-3 px-4 rounded-lg flex items-center justify-center">
                        <i class="fas fa-sync-alt mr-2"></i>Tüm Kurları Güncelle
                    </button>
                    <button onclick="resetToDefault()" class="bg-gray-500 hover:bg-gray-600 text-white py-3 px-4 rounded-lg flex items-center justify-center">
                        <i class="fas fa-undo mr-2"></i>Varsayılan Değerlere Dön
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- New Currency Modal -->
    <div id="newCurrencyModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="bg-white rounded-lg max-w-md w-full p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Yeni Para Birimi Ekle</h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <form id="newCurrencyForm">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Para Birimi Kodu</label>
                        <input type="text" id="newCode" placeholder="Örn: CHF" maxlength="3" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Para Birimi Adı</label>
                        <input type="text" id="newName" placeholder="Örn: İsviçre Frangı" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sembol</label>
                        <input type="text" id="newSymbol" placeholder="Örn: Fr" maxlength="3" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">TL Karşılığı</label>
                        <input type="number" id="newRate" placeholder="Örn: 36.50" step="0.01" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div class="flex justify-end space-x-2">
                        <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-700 rounded-lg">
                            İptal
                        </button>
                        <button type="button" onclick="saveCurrency()" class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg">
                            Kaydet
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Alert Container -->
    <div id="alertContainer" class="fixed top-4 right-4 z-50"></div>

    <script>
        // Update single currency rate
        function updateRate(currency) {
            const rate = document.getElementById(`rate_${currency}`).value;
            
            fetch('update_currency.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'update',
                    currency: currency,
                    rate: parseFloat(rate)
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert('success', `${currency} kuru güncellendi: ${rate} TL`);
                } else {
                    showAlert('error', 'Güncelleme başarısız!');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('error', 'Bir hata oluştu!');
            });
        }

        // Update all rates
        function updateAllRates() {
            const currencies = document.querySelectorAll('input[id^="rate_"]:not([disabled])');
            const rates = {};
            
            currencies.forEach(input => {
                const currency = input.id.replace('rate_', '');
                rates[currency] = parseFloat(input.value);
            });

            fetch('update_currency.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'update_all',
                    rates: rates
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert('success', 'Tüm kurlar güncellendi!');
                } else {
                    showAlert('error', 'Güncelleme başarısız!');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('error', 'Bir hata oluştu!');
            });
        }

        // Delete currency
        function deleteCurrency(currency) {
            if (confirm(`${currency} para birimini silmek istediğinizden emin misiniz?`)) {
                fetch('update_currency.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'delete',
                        currency: currency
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showAlert('success', `${currency} silindi!`);
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        showAlert('error', 'Silme işlemi başarısız!');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('error', 'Bir hata oluştu!');
                });
            }
        }

        // Add new currency
        function addNewCurrency() {
            document.getElementById('newCurrencyModal').classList.remove('hidden');
        }

        // Close modal
        function closeModal() {
            document.getElementById('newCurrencyModal').classList.add('hidden');
            document.getElementById('newCurrencyForm').reset();
        }

        // Save new currency
        function saveCurrency() {
            const code = document.getElementById('newCode').value;
            const name = document.getElementById('newName').value;
            const symbol = document.getElementById('newSymbol').value;
            const rate = document.getElementById('newRate').value;

            if (!code || !name || !symbol || !rate) {
                showAlert('error', 'Lütfen tüm alanları doldurun!');
                return;
            }

            fetch('update_currency.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'add',
                    code: code.toUpperCase(),
                    name: name,
                    symbol: symbol,
                    rate: parseFloat(rate)
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert('success', `${code} eklendi!`);
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showAlert('error', data.message || 'Ekleme işlemi başarısız!');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('error', 'Bir hata oluştu!');
            });
        }

        // Update from API
        function updateFromAPI() {
            showAlert('info', 'API\'den güncel kurlar alınıyor...');
            
            fetch('update_currency.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'update_from_api'
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert('success', 'Kurlar API\'den güncellendi!');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showAlert('warning', 'API bağlantısı başarısız, manuel güncelleme yapın.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('error', 'Bir hata oluştu!');
            });
        }

        // Reset to default
        function resetToDefault() {
            if (confirm('Tüm kurları varsayılan değerlere döndürmek istediğinizden emin misiniz?')) {
                fetch('update_currency.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'reset'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showAlert('success', 'Kurlar varsayılan değerlere döndürüldü!');
                        setTimeout(() => location.reload(), 1500);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('error', 'Bir hata oluştu!');
                });
            }
        }

        // Show alert
        function showAlert(type, message) {
            const alertContainer = document.getElementById('alertContainer');
            const alertDiv = document.createElement('div');
            
            const bgColor = type === 'success' ? 'bg-green-500' : 
                           type === 'error' ? 'bg-red-500' : 
                           type === 'warning' ? 'bg-yellow-500' : 'bg-blue-500';
            
            const icon = type === 'success' ? 'check-circle' : 
                        type === 'error' ? 'exclamation-circle' : 
                        type === 'warning' ? 'exclamation-triangle' : 'info-circle';
            
            alertDiv.className = `${bgColor} text-white px-6 py-4 rounded-lg shadow-lg mb-4 flex items-center`;
            alertDiv.innerHTML = `
                <i class="fas fa-${icon} mr-3"></i>
                <span>${message}</span>
            `;
            
            alertContainer.appendChild(alertDiv);
            
            setTimeout(() => {
                alertDiv.style.opacity = '0';
                alertDiv.style.transition = 'opacity 0.5s';
                setTimeout(() => alertDiv.remove(), 500);
            }, 5000);
        }
    </script>
</body>
</html>