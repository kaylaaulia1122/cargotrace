<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class CurrencyService
{
    /**
     * Frankfurter API Endpoint - Pull all rates based on USD
     */
    protected const API_URL = 'https://api.frankfurter.dev/v2/rates?base=USD';

    /**
     * World currency metadata dictionary (names, symbols, decimals)
     */
    public const METADATA = [
        'USD' => ['name' => 'US Dollar', 'symbol' => '$', 'decimals' => 2],
        'IDR' => ['name' => 'Indonesian Rupiah', 'symbol' => 'Rp', 'decimals' => 0],
        'SGD' => ['name' => 'Singapore Dollar', 'symbol' => 'S$', 'decimals' => 2],
        'EUR' => ['name' => 'Euro', 'symbol' => '€', 'decimals' => 2],
        'MYR' => ['name' => 'Malaysian Ringgit', 'symbol' => 'RM', 'decimals' => 2],
        'JPY' => ['name' => 'Japanese Yen', 'symbol' => '¥', 'decimals' => 0],
        'GBP' => ['name' => 'British Pound', 'symbol' => '£', 'decimals' => 2],
        'AUD' => ['name' => 'Australian Dollar', 'symbol' => 'A$', 'decimals' => 2],
        'CAD' => ['name' => 'Canadian Dollar', 'symbol' => 'C$', 'decimals' => 2],
        'CNY' => ['name' => 'Chinese Yuan', 'symbol' => '¥', 'decimals' => 2],
        'CHF' => ['name' => 'Swiss Franc', 'symbol' => 'CHF', 'decimals' => 2],
        'HKD' => ['name' => 'Hong Kong Dollar', 'symbol' => 'HK$', 'decimals' => 2],
        'NZD' => ['name' => 'New Zealand Dollar', 'symbol' => 'NZ$', 'decimals' => 2],
        'KRW' => ['name' => 'South Korean Won', 'symbol' => '₩', 'decimals' => 0],
        'THB' => ['name' => 'Thai Baht', 'symbol' => '฿', 'decimals' => 2],
        'PHP' => ['name' => 'Philippine Peso', 'symbol' => '₱', 'decimals' => 2],
        'INR' => ['name' => 'Indian Rupee', 'symbol' => '₹', 'decimals' => 2],
        'AED' => ['name' => 'UAE Dirham', 'symbol' => 'د.إ', 'decimals' => 2],
        'SAR' => ['name' => 'Saudi Riyal', 'symbol' => '﷼', 'decimals' => 2],
        'VND' => ['name' => 'Vietnamese Dong', 'symbol' => '₫', 'decimals' => 0],
        'BRL' => ['name' => 'Brazilian Real', 'symbol' => 'R$', 'decimals' => 2],
        'MXN' => ['name' => 'Mexican Peso', 'symbol' => 'Mex$', 'decimals' => 2],
        'TRY' => ['name' => 'Turkish Lira', 'symbol' => '₺', 'decimals' => 2],
        'ZAR' => ['name' => 'South African Rand', 'symbol' => 'R', 'decimals' => 2],
        'SEK' => ['name' => 'Swedish Krona', 'symbol' => 'kr', 'decimals' => 2],
        'NOK' => ['name' => 'Norwegian Krone', 'symbol' => 'kr', 'decimals' => 2],
        'DKK' => ['name' => 'Danish Krone', 'symbol' => 'kr', 'decimals' => 2],
        'PLN' => ['name' => 'Polish Zloty', 'symbol' => 'zł', 'decimals' => 2],
        'TWD' => ['name' => 'New Taiwan Dollar', 'symbol' => 'NT$', 'decimals' => 2],
        'QAR' => ['name' => 'Qatari Riyal', 'symbol' => 'QR', 'decimals' => 2],
        'KWD' => ['name' => 'Kuwaiti Dinar', 'symbol' => 'KD', 'decimals' => 3],
        'BHD' => ['name' => 'Bahraini Dinar', 'symbol' => 'BD', 'decimals' => 3],
        'OMR' => ['name' => 'Omani Rial', 'symbol' => 'OMR', 'decimals' => 3],
        'EGP' => ['name' => 'Egyptian Pound', 'symbol' => 'E£', 'decimals' => 2],
        'HUF' => ['name' => 'Hungarian Forint', 'symbol' => 'Ft', 'decimals' => 0],
        'CZK' => ['name' => 'Czech Koruna', 'symbol' => 'Kč', 'decimals' => 2],
        'ILS' => ['name' => 'Israeli Shekel', 'symbol' => '₪', 'decimals' => 2],
        'CLP' => ['name' => 'Chilean Peso', 'symbol' => 'CLP$', 'decimals' => 0],
        'COP' => ['name' => 'Colombian Peso', 'symbol' => 'COL$', 'decimals' => 0],
        'PKR' => ['name' => 'Pakistani Rupee', 'symbol' => '₨', 'decimals' => 2],
        'BDT' => ['name' => 'Bangladeshi Taka', 'symbol' => '৳', 'decimals' => 2],
        'BND' => ['name' => 'Brunei Dollar', 'symbol' => 'B$', 'decimals' => 2],
    ];

    /**
     * Fallback rates if API is completely unreachable
     */
    public const FALLBACK_RATES = [
        'USD' => 1.0,
        'IDR' => 15850.0,
        'SGD' => 1.34,
        'EUR' => 0.92,
        'MYR' => 4.45,
        'JPY' => 154.5,
        'GBP' => 0.79,
        'AUD' => 1.53,
        'CNY' => 7.23,
    ];

    /**
     * Fetch all live rates from Frankfurter API with caching & fallback
     *
     * @return array<string, float>
     */
    public function getLiveRates(): array
    {
        return Cache::remember('frankfurter_all_rates_usd', now()->addHours(12), function () {
            try {
                $response = Http::timeout(8)->get(self::API_URL);

                if ($response->successful()) {
                    $data = $response->json();
                    $rates = ['USD' => 1.0];

                    // Frankfurter v2 rates format: [{"quote":"EUR","rate":0.902}, ...]
                    if (is_array($data)) {
                        foreach ($data as $item) {
                            if (isset($item['quote'], $item['rate'])) {
                                $rates[$item['quote']] = (float) $item['rate'];
                            }
                        }
                    }

                    // Fallback to v1 rates format: {"rates": {"EUR": 0.902}}
                    if (isset($data['rates']) && is_array($data['rates'])) {
                        foreach ($data['rates'] as $curr => $rate) {
                            $rates[$curr] = (float) $rate;
                        }
                    }

                    Log::info('Frankfurter Currency API successfully pulled all rates', ['total' => count($rates)]);
                    return $rates;
                }
            } catch (Throwable $e) {
                Log::warning('Frankfurter API fetch failed, falling back to static rates: ' . $e->getMessage());
            }

            return self::FALLBACK_RATES;
        });
    }

    /**
     * Get the active currency code from user session (default: USD)
     */
    public function getActiveCurrency(): string
    {
        $curr = session('active_currency', 'USD');
        $supported = $this->getSupportedCurrencies();

        return array_key_exists($curr, $supported) ? $curr : 'USD';
    }

    /**
     * Set active currency in user session
     */
    public function setActiveCurrency(string $currencyCode): void
    {
        $code = strtoupper(trim($currencyCode));
        $supported = $this->getSupportedCurrencies();

        if (array_key_exists($code, $supported)) {
            session(['active_currency' => $code]);
        }
    }

    /**
     * Get rate of a currency relative to USD
     */
    public function getRateToUsd(string $currency): float
    {
        $code = strtoupper(trim($currency));
        $rates = $this->getLiveRates();

        return $rates[$code] ?? (self::FALLBACK_RATES[$code] ?? 1.0);
    }

    /**
     * Convert an amount from USD (or custom base) to target currency
     */
    public function convert(float $amount, string $from = 'USD', ?string $to = null): float
    {
        $to = $to ? strtoupper(trim($to)) : $this->getActiveCurrency();
        $from = strtoupper(trim($from));

        if ($from === $to) {
            return $amount;
        }

        $fromRate = $this->getRateToUsd($from);
        $toRate = $this->getRateToUsd($to);

        $amountInUsd = $fromRate > 0 ? ($amount / $fromRate) : $amount;
        return $amountInUsd * $toRate;
    }

    /**
     * Format an amount into human-readable currency with symbols
     */
    public function format(float $amount, ?string $currency = null, string $from = 'USD'): string
    {
        $currCode = $currency ? strtoupper(trim($currency)) : $this->getActiveCurrency();
        $supported = $this->getSupportedCurrencies();
        $config = $supported[$currCode] ?? ['symbol' => $currCode . ' ', 'decimals' => 2, 'symbol_first' => true];

        $converted = $this->convert($amount, $from, $currCode);
        $decimals = $config['decimals'] ?? 2;

        $formattedNumber = number_format($converted, $decimals, ',', '.');
        if (in_array($currCode, ['USD', 'SGD', 'CAD', 'AUD', 'NZD', 'HKD', 'GBP'])) {
            $formattedNumber = number_format($converted, $decimals, '.', ',');
        }

        $symbol = $config['symbol'] ?? ($currCode . ' ');
        return ($config['symbol_first'] ?? true)
            ? $symbol . ' ' . $formattedNumber
            : $formattedNumber . ' ' . $symbol;
    }

    /**
     * Get all currencies pulled dynamically from the API, prioritized and alphabetized
     */
    public function getSupportedCurrencies(): array
    {
        $rates = $this->getLiveRates();
        $currencies = [];

        // 1. Priority currencies for quick visibility
        $priorityOrder = ['USD', 'IDR', 'SGD', 'EUR', 'MYR', 'JPY', 'GBP', 'AUD', 'CNY', 'SAR', 'AED', 'KRW', 'THB'];

        foreach ($priorityOrder as $code) {
            if (isset($rates[$code])) {
                $meta = self::METADATA[$code] ?? ['name' => $code, 'symbol' => $code, 'decimals' => 2];
                $currencies[$code] = [
                    'code' => $code,
                    'name' => $meta['name'],
                    'symbol' => $meta['symbol'],
                    'rate_to_usd' => $rates[$code],
                    'decimals' => $meta['decimals'],
                    'symbol_first' => true,
                    'is_live' => true,
                ];
            }
        }

        // 2. Add every other currency available in the API
        $otherCodes = array_keys($rates);
        sort($otherCodes);

        foreach ($otherCodes as $code) {
            if (!isset($currencies[$code])) {
                $meta = self::METADATA[$code] ?? ['name' => $code, 'symbol' => $code, 'decimals' => 2];
                $currencies[$code] = [
                    'code' => $code,
                    'name' => $meta['name'],
                    'symbol' => $meta['symbol'],
                    'rate_to_usd' => $rates[$code],
                    'decimals' => $meta['decimals'],
                    'symbol_first' => true,
                    'is_live' => true,
                ];
            }
        }

        return $currencies;
    }
}
