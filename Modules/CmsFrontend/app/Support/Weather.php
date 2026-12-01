<?php

declare(strict_types=1);

namespace Modules\CmsFrontend\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Current temperature for the public header (PLHĐ "Thời tiết"), from Open-Meteo: free, no API key, nothing to keep secret.
 * The server calls it at most once per cache period (config cmsfrontend.weather); a failed call is remembered for a short
 * while so a dead API never slows every page down. Any failure returns null and the header simply hides the temperature.
 */
final class Weather
{
    private const ENDPOINT = 'https://api.open-meteo.com/v1/forecast';

    /** Minutes a failed lookup is remembered before the next try. */
    private const RETRY_MINUTES = 10;

    /** @return array{label: string, temperature: int}|null */
    public static function current(): ?array
    {
        $config = (array) config('cmsfrontend.weather', []);
        if (! filter_var($config['enabled'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
            return null;
        }
        $latitude = (float) ($config['latitude'] ?? 0);
        $longitude = (float) ($config['longitude'] ?? 0);
        $key = 'cms.weather.current.'.md5($latitude.','.$longitude);

        $entry = Cache::get($key);
        if (! is_array($entry) || ! array_key_exists('temperature', $entry)) {
            // Cached as an array so a failure (null temperature) is remembered too: Cache::remember would not store null.
            $temperature = self::fetch($latitude, $longitude);
            $entry = ['temperature' => $temperature];
            $minutes = $temperature === null ? self::RETRY_MINUTES : max(1, (int) ($config['cache_minutes'] ?? 30));
            Cache::put($key, $entry, now()->addMinutes($minutes));
        }

        return is_int($entry['temperature'])
            ? ['label' => (string) ($config['label'] ?? ''), 'temperature' => $entry['temperature']]
            : null;
    }

    private static function fetch(float $latitude, float $longitude): ?int
    {
        try {
            $response = Http::acceptJson()->connectTimeout(2)->timeout(3)->get(self::ENDPOINT, [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'current' => 'temperature_2m',
                'timezone' => 'Asia/Ho_Chi_Minh',
            ]);
            $value = $response->successful() ? $response->json('current.temperature_2m') : null;
            if (is_numeric($value)) {
                return (int) round((float) $value);
            }
            Log::warning('Weather: Open-Meteo returned no temperature', ['status' => $response->status()]);
        } catch (\Throwable $error) {
            Log::warning('Weather: Open-Meteo unavailable', ['error' => $error->getMessage()]);
        }

        return null;
    }
}
