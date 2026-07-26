<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'Zheng Marketplace',
            'seo_description' => 'Browse verified crypto accounts, KYC verification, exchange accounts, digital banking, and global digital business services.',
            'seo_keywords' => 'verified crypto accounts, KYC verification, exchange accounts, crypto services, digital banking, merchant accounts',
            'contact_email' => 'contact@zhengkyc.com',
            'telegram_url' => 'https://t.me/ZhengMarketplace',
            'whatsapp_url' => 'https://wa.me/1234567890',
            'footer_text' => 'Your trusted partner for verified digital identities.',
            'usdt_payments_enabled' => '1',
        ];

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }
    }
}
