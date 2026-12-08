<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'KYC Verification',
                'description' => 'Identity verification services for crypto exchanges and fintech platforms.',
                'meta_title' => 'KYC Verification Services',
                'meta_description' => 'Buy reliable KYC verification for major exchanges worldwide.',
            ],
            [
                'name' => 'Exchange Accounts',
                'description' => 'Verified, ready-to-use accounts on leading cryptocurrency exchanges.',
                'meta_title' => 'Verified Exchange Accounts',
                'meta_description' => 'Purchase verified Binance, Coinbase, OKX and more exchange accounts.',
            ],
            [
                'name' => 'Bank Accounts',
                'description' => 'Digital and traditional bank account solutions for crypto users.',
                'meta_title' => 'Bank Account Services',
                'meta_description' => 'Access verified banking solutions tailored for crypto operations.',
            ],
            [
                'name' => 'Payment Solutions',
                'description' => 'Payment processor setups, merchant accounts, and crypto payment rails.',
                'meta_title' => 'Crypto Payment Solutions',
                'meta_description' => 'Get payment gateways and merchant services for digital businesses.',
            ],
            [
                'name' => 'Social Media Accounts',
                'description' => 'Aged and verified social profiles for marketing and business use.',
                'meta_title' => 'Verified Social Media Accounts',
                'meta_description' => 'Buy aged Telegram, X, Instagram and other verified social accounts.',
            ],
            [
                'name' => 'Document Services',
                'description' => 'Editable document templates (proof of address, proof of funds, and similar packs). Listed publicly; download unlocks after payment.',
                'meta_title' => 'Document Services',
                'meta_description' => 'Buy editable document templates. Pay to unlock download after payment confirmation.',
            ],
        ];

        $icons = [
            'https://cdn-icons-png.flaticon.com/512/3501/3501061.png',
            'https://cdn-icons-png.flaticon.com/512/2152/2152539.png',
            'https://cdn-icons-png.flaticon.com/512/3260/3260867.png',
            'https://cdn-icons-png.flaticon.com/512/5815/5815611.png',
            'https://cdn-icons-png.flaticon.com/512/8172/8172776.png',
            'https://cdn-icons-png.flaticon.com/512/2933/2933116.png'
        ];

        foreach ($categories as $index => $data) {
            $slug = Str::slug($data['name']);
            $imagePath = $icons[$index % count($icons)];

            Category::firstOrCreate(
                ['slug' => $slug],
                [
                    ...$data,
                    'image' => $imagePath,
                    'is_active' => true,
                ],
            );
        }
    }
}
