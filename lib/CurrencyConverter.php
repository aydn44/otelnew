<?php
// lib/CurrencyConverter.php
namespace App\Lib;

class CurrencyConverter
{
    private $pdo;
    private $rates = [];
    private $base_currency = 'TL';

    public function __construct(\PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->loadRates();
        $this->loadBaseCurrency();
    }

    /**
     * Döviz kurlarını veritabanından yükle
     */
    private function loadRates()
    {
        try {
            $stmt = $this->pdo->query("SELECT currency_code, rate_to_base, is_base_currency FROM currency_rates");
            while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
                $this->rates[$row['currency_code']] = [
                    'rate' => floatval($row['rate_to_base']),
                    'is_base' => (bool)$row['is_base_currency']
                ];
                
                if ($row['is_base_currency']) {
                    $this->base_currency = $row['currency_code'];
                }
            }
        } catch (\Exception $e) {
            error_log("CurrencyConverter loadRates error: " . $e->getMessage());
        }
    }

    /**
     * Ana para birimini yükle
     */
    private function loadBaseCurrency()
    {
        try {
            $stmt = $this->pdo->prepare("SELECT setting_value FROM system_settings WHERE setting_key = 'base_currency'");
            $stmt->execute();
            $result = $stmt->fetch(\PDO::FETCH_ASSOC);
            if ($result) {
                $this->base_currency = $result['setting_value'];
            }
        } catch (\Exception $e) {
            error_log("CurrencyConverter loadBaseCurrency error: " . $e->getMessage());
        }
    }

    /**
     * Para birimini dönüştür
     * @param float $amount - Miktar
     * @param string $from_currency - Kaynak para birimi
     * @param string $to_currency - Hedef para birimi
     * @return float
     */
    public function convert($amount, $from_currency, $to_currency = null)
    {
        if ($to_currency === null) {
            $to_currency = $this->base_currency;
        }

        // Aynı para birimi ise dönüştürme yapma
        if ($from_currency === $to_currency) {
            return floatval($amount);
        }

        // Kurları kontrol et
        if (!isset($this->rates[$from_currency]) || !isset($this->rates[$to_currency])) {
            error_log("CurrencyConverter: Unknown currency $from_currency or $to_currency");
            return floatval($amount); // Hata durumunda orijinal miktarı döndür
        }

        // Ana para birimine çevir, sonra hedef para birimine çevir
        $base_amount = $amount * $this->rates[$from_currency]['rate'];
        $converted_amount = $base_amount / $this->rates[$to_currency]['rate'];

        return round($converted_amount, 2);
    }

    /**
     * Para birimini formatla
     * @param float $amount
     * @param string $currency
     * @return string
     */
    public function format($amount, $currency = null)
    {
        if ($currency === null) {
            $currency = $this->base_currency;
        }

        $symbols = [
            'TL' => '₺',
            'EUR' => '€',
            'USD' => '$',
            'GBP' => '£'
        ];

        $symbol = $symbols[$currency] ?? $currency;
        return number_format($amount, 2) . ' ' . $symbol;
    }

    /**
     * Mevcut kurları al
     * @return array
     */
    public function getRates()
    {
        return $this->rates;
    }

    /**
     * Ana para birimini al
     * @return string
     */
    public function getBaseCurrency()
    {
        return $this->base_currency;
    }

    /**
     * Desteklenen para birimlerini al
     * @return array
     */
    public function getSupportedCurrencies()
    {
        $currencies = [];
        try {
            $stmt = $this->pdo->query("SELECT currency_code, currency_name FROM currency_rates ORDER BY currency_name");
            while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
                $currencies[$row['currency_code']] = $row['currency_name'];
            }
        } catch (\Exception $e) {
            error_log("CurrencyConverter getSupportedCurrencies error: " . $e->getMessage());
        }
        return $currencies;
    }

    /**
     * Kur güncelle
     * @param string $currency_code
     * @param float $new_rate
     * @return bool
     */
    public function updateRate($currency_code, $new_rate)
    {
        try {
            $stmt = $this->pdo->prepare("UPDATE currency_rates SET rate_to_base = ?, last_updated = CURRENT_TIMESTAMP WHERE currency_code = ?");
            $result = $stmt->execute([$new_rate, $currency_code]);
            
            if ($result) {
                // Cache'i güncelle
                $this->rates[$currency_code]['rate'] = floatval($new_rate);
            }
            
            return $result;
        } catch (\Exception $e) {
            error_log("CurrencyConverter updateRate error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Otomatik kur güncellemesi (External API kullanabilir)
     * Şimdilik manuel güncellemeli versiyon
     */
    public function updateRatesFromAPI()
    {
        // Gelecekte external API (örn: exchangerate-api.com) kullanılabilir
        // Şimdilik manuel güncelleme yapıyoruz
        
        try {
            // Örnek güncel kurlar (Gerçek uygulamada API'den gelecek)
            $current_rates = [
                'EUR' => 35.80,
                'USD' => 33.45,
                'GBP' => 42.15
            ];

            foreach ($current_rates as $currency => $rate) {
                $this->updateRate($currency, $rate);
            }

            return true;
        } catch (\Exception $e) {
            error_log("CurrencyConverter updateRatesFromAPI error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Çoklu para birimi toplamı hesapla
     * @param array $amounts - ['amount' => float, 'currency' => string] formatında
     * @param string $target_currency
     * @return float
     */
    public function sumMultiCurrency($amounts, $target_currency = null)
    {
        if ($target_currency === null) {
            $target_currency = $this->base_currency;
        }

        $total = 0;
        foreach ($amounts as $item) {
            $converted = $this->convert($item['amount'], $item['currency'], $target_currency);
            $total += $converted;
        }

        return $total;
    }
}