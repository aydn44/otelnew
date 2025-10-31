<?php
// helpers/CurrencyConverter.php
namespace App\Helpers;

class CurrencyConverter
{
    private $pdo;
    private $rates = [];
    private $baseCurrency = 'TL';

    public function __construct(\PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->loadRates();
    }

    /**
     * Döviz kurlarını veritabanından yükle
     */
    private function loadRates()
    {
        try {
            $stmt = $this->pdo->query("SELECT code, rate_to_base, is_base FROM currency_rates");
            $results = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            
            foreach ($results as $rate) {
                $this->rates[$rate['code']] = (float)$rate['rate_to_base'];
                if ($rate['is_base'] == 1) {
                    $this->baseCurrency = $rate['code'];
                }
            }
            
            // Ana para birimi yoksa varsayılan olarak TL ekle
            if (!isset($this->rates['TL'])) {
                $this->rates['TL'] = 1.0;
                $this->baseCurrency = 'TL';
            }
            
        } catch (\Exception $e) {
            error_log("CurrencyConverter loadRates error: " . $e->getMessage());
            // Hata durumunda varsayılan değerler
            $this->rates = [
                'TL' => 1.0,
                'USD' => 34.50,
                'EUR' => 37.80,
                'GBP' => 44.20
            ];
        }
    }

    /**
     * Para birimi dönüşümü yap
     * @param float $amount - Miktar
     * @param string $from - Kaynak para birimi
     * @param string $to - Hedef para birimi
     * @return float
     */
    public function convert($amount, $from = null, $to = null)
    {
        // Varsayılan değerler
        if ($from === null || $from === '') {
            $from = $this->baseCurrency;
        }
        if ($to === null || $to === '') {
            $to = $this->baseCurrency;
        }
        
        // Aynı para birimi ise dönüşüm yapma
        if ($from === $to) {
            return $amount;
        }
        
        // Kurları güncelle (her seferinde güncel kurları al)
        $this->loadRates();
        
        // From ve To kurlarını al
        $fromRate = isset($this->rates[$from]) ? $this->rates[$from] : 1.0;
        $toRate = isset($this->rates[$to]) ? $this->rates[$to] : 1.0;
        
        // Önce ana para birimine çevir, sonra hedef para birimine
        if ($from === $this->baseCurrency) {
            // Ana para biriminden hedef para birimine
            return $amount / $toRate;
        } elseif ($to === $this->baseCurrency) {
            // Kaynak para biriminden ana para birimine
            return $amount * $fromRate;
        } else {
            // Önce ana para birimine, sonra hedef para birimine
            $baseAmount = $amount * $fromRate;
            return $baseAmount / $toRate;
        }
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
            $currency = $this->baseCurrency;
        }
        
        $symbols = [
            'TL' => '₺',
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'CHF' => 'Fr'
        ];
        
        $symbol = isset($symbols[$currency]) ? $symbols[$currency] : $currency;
        
        // Türkiye formatı: sembol sonda
        if ($currency === 'TL') {
            return number_format($amount, 2, ',', '.') . ' ' . $symbol;
        } else {
            // Diğer para birimleri: sembol başta
            return $symbol . ' ' . number_format($amount, 2, '.', ',');
        }
    }

    /**
     * Ana para birimini getir
     * @return string
     */
    public function getBaseCurrency()
    {
        return $this->baseCurrency;
    }

    /**
     * Tüm kurları getir
     * @return array
     */
    public function getRates()
    {
        return $this->rates;
    }

    /**
     * Belirli bir para biriminin kurunu getir
     * @param string $currency
     * @return float
     */
    public function getRate($currency)
    {
        return isset($this->rates[$currency]) ? $this->rates[$currency] : 0;
    }

    /**
     * Kurları güncelle (admin panelden çağrılır)
     * @param string $currency
     * @param float $rate
     * @return bool
     */
    public function updateRate($currency, $rate)
    {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE currency_rates 
                SET rate_to_base = :rate, updated_at = NOW() 
                WHERE code = :code AND is_base = 0
            ");
            
            $result = $stmt->execute([
                ':rate' => $rate,
                ':code' => $currency
            ]);
            
            if ($result) {
                $this->rates[$currency] = $rate;
            }
            
            return $result;
            
        } catch (\Exception $e) {
            error_log("CurrencyConverter updateRate error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Mevcut para birimlerini getir
     * @return array
     */
    public function getAvailableCurrencies()
    {
        try {
            $stmt = $this->pdo->query("
                SELECT code, name, symbol 
                FROM currency_rates 
                ORDER BY is_base DESC, code ASC
            ");
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            error_log("CurrencyConverter getAvailableCurrencies error: " . $e->getMessage());
            return [
                ['code' => 'TL', 'name' => 'Türk Lirası', 'symbol' => '₺'],
                ['code' => 'USD', 'name' => 'Amerikan Doları', 'symbol' => '$'],
                ['code' => 'EUR', 'name' => 'Euro', 'symbol' => '€'],
                ['code' => 'GBP', 'name' => 'İngiliz Sterlini', 'symbol' => '£']
            ];
        }
    }
}