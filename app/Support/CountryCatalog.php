<?php

namespace App\Support;

use App\Models\Country;

class CountryCatalog
{
    private static ?array $countries = null;

    public static function all(): array
    {
        if (self::$countries === null) {
            $path = resource_path('data/countries.json');
            $data = json_decode((string) file_get_contents($path), true);

            self::$countries = is_array($data) ? $data : [];
        }

        return self::$countries;
    }

    public static function flagUrl(string $isoCode): string
    {
        return 'https://flagcdn.com/w80/'.strtolower($isoCode).'.png';
    }

    public static function findByIso(string $isoCode): ?array
    {
        $isoCode = strtoupper($isoCode);

        foreach (self::all() as $country) {
            if ($country['iso_code'] === $isoCode) {
                return $country;
            }
        }

        return null;
    }

    public static function search(string $query, int $limit = 20): array
    {
        $query = trim($query);

        if ($query === '') {
            return array_slice(self::all(), 0, $limit);
        }

        $needle = strtolower($query);
        $matches = [];

        foreach (self::all() as $country) {
            if (
                str_contains(strtolower($country['name']), $needle)
                || str_contains(strtolower($country['iso_code']), $needle)
            ) {
                $matches[] = $country;

                if (count($matches) >= $limit) {
                    break;
                }
            }
        }

        return $matches;
    }

    public static function syncMissing(bool $active = false): array
    {
        $existing = Country::query()
            ->pluck('iso_code')
            ->map(fn (string $code) => strtoupper($code))
            ->flip();

        $imported = 0;
        $skipped = 0;
        $rows = [];
        $timestamp = now();

        foreach (self::all() as $country) {
            if ($existing->has($country['iso_code'])) {
                $skipped++;

                continue;
            }

            $rows[] = [
                'name' => $country['name'],
                'iso_code' => $country['iso_code'],
                'flag' => self::flagUrl($country['iso_code']),
                'is_active' => $active,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
            $imported++;
        }

        foreach (array_chunk($rows, 100) as $chunk) {
            Country::query()->insert($chunk);
        }

        return compact('imported', 'skipped');
    }

    public static function applyDefaultFlag(array $validated): array
    {
        if (! empty($validated['flag']) || empty($validated['iso_code'])) {
            return $validated;
        }

        $validated['flag'] = self::flagUrl($validated['iso_code']);

        return $validated;
    }
}
