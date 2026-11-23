<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WeatherService
{
    /**
     * WMO Weather interpretation codes (WW)
     */
    protected const WMO_CODES = [
        0 => ['Clear sky', 'sun'],
        1 => ['Mainly clear', 'sun'],
        2 => ['Partly cloudy', 'cloud-sun'],
        3 => ['Overcast', 'cloud'],
        45 => ['Fog', 'smog'],
        48 => ['Depositing rime fog', 'smog'],
        51 => ['Light drizzle', 'cloud-rain'],
        53 => ['Moderate drizzle', 'cloud-rain'],
        55 => ['Dense drizzle', 'cloud-rain'],
        61 => ['Slight rain', 'cloud-showers-heavy'],
        63 => ['Moderate rain', 'cloud-showers-heavy'],
        65 => ['Heavy rain', 'cloud-showers-heavy'],
        71 => ['Slight snow fall', 'snowflake'],
        73 => ['Moderate snow fall', 'snowflake'],
        75 => ['Heavy snow fall', 'snowflake'],
        80 => ['Slight rain showers', 'cloud-rain'],
        81 => ['Moderate rain showers', 'cloud-rain'],
        82 => ['Violent rain showers', 'cloud-showers-heavy'],
        95 => ['Thunderstorm', 'bolt'],
        96 => ['Thunderstorm with slight hail', 'bolt'],
        99 => ['Thunderstorm with heavy hail', 'bolt'],
    ];

    /**
     * Fetch weather and hourly temperature from Open-Meteo API with safe fallback.
     *
     * @param float|null $latitude
     * @param float|null $longitude
     * @return array{available: bool, temperature: ?float, windspeed: ?float, condition: string, icon: string, is_day: int, code: int, hourly: array}
     */
    public function getCurrentWeather(?float $latitude, ?float $longitude): array
    {
        // Use supplied coordinates or default reference coordinates
        $lat = $latitude ?? 52.52;
        $lng = $longitude ?? 13.41;

        try {
            $response = Http::timeout(5)
                ->retry(2, 200, throw: false)
                ->get('https://api.open-meteo.com/v1/forecast', [
                    'latitude' => round($lat, 4),
                    'longitude' => round($lng, 4),
                    'hourly' => 'temperature_2m',
                    'current_weather' => 'true',
                    'timezone' => 'auto',
                ]);

            if ($response->successful()) {
                $current = $response->json('current_weather');
                $hourly = $response->json('hourly');

                // Determine temperature (from current_weather or from first hourly slot)
                $temperature = 28.0;
                if ($current && isset($current['temperature'])) {
                    $temperature = (float) $current['temperature'];
                } elseif ($hourly && !empty($hourly['temperature_2m'])) {
                    $temperature = (float) $hourly['temperature_2m'][0];
                }

                $windspeed = (float) ($current['windspeed'] ?? 10.0);
                $code = (int) ($current['weathercode'] ?? 0);
                $isDay = (int) ($current['is_day'] ?? 1);
                $wmo = self::WMO_CODES[$code] ?? ['Fair Weather', 'cloud-sun'];

                // Parse next 6 hours of forecast from hourly.temperature_2m
                $hourlyData = [];
                if ($hourly && !empty($hourly['time']) && !empty($hourly['temperature_2m'])) {
                    $limit = min(count($hourly['time']), count($hourly['temperature_2m']), 6);
                    for ($i = 0; $i < $limit; $i++) {
                        $hourlyData[] = [
                            'time' => date('H:i', strtotime($hourly['time'][$i])),
                            'temp' => (float) $hourly['temperature_2m'][$i],
                        ];
                    }
                }

                return [
                    'available' => true,
                    'temperature' => $temperature,
                    'windspeed' => $windspeed,
                    'condition' => $wmo[0],
                    'icon' => $wmo[1],
                    'is_day' => $isDay,
                    'code' => $code,
                    'hourly' => $hourlyData,
                ];
            }

            Log::warning("Open-Meteo API non-200 or empty data: " . $response->status());
        } catch (Throwable $e) {
            Log::warning("Open-Meteo API request failed: " . $e->getMessage());
        }

        return $this->fallbackWeather('Weather service currently offline (fallback data)');
    }

    /**
     * Safe fallback weather when API is unreachable
     */
    protected function fallbackWeather(string $note = ''): array
    {
        return [
            'available' => false,
            'temperature' => 28.0,
            'windspeed' => 12.0,
            'condition' => 'Clear sky (Offline Mode)',
            'icon' => 'sun',
            'is_day' => 1,
            'code' => 0,
            'hourly' => [
                ['time' => '12:00', 'temp' => 28.0],
                ['time' => '13:00', 'temp' => 29.0],
                ['time' => '14:00', 'temp' => 30.0],
                ['time' => '15:00', 'temp' => 29.5],
                ['time' => '16:00', 'temp' => 28.5],
                ['time' => '17:00', 'temp' => 27.0],
            ],
            'note' => $note,
        ];
    }
}
