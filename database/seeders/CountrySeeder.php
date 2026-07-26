<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Support\CountryCatalog;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        CountryCatalog::syncMissing(active: false);

        Country::query()
            ->whereIn('iso_code', ['US', 'GB', 'DE', 'TR', 'AE', 'SG', 'CA', 'AU', 'IN', 'NG', 'BR', 'JP'])
            ->update(['is_active' => true]);
    }
}
