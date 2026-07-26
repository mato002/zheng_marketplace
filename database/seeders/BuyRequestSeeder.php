<?php

namespace Database\Seeders;

use App\Models\BuyRequest;
use App\Models\Category;
use App\Models\Country;
use Illuminate\Database\Seeder;

class BuyRequestSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all()->keyBy('slug');
        $countries = Country::all()->keyBy('iso_code');

        $requests = [
            [
                'category' => 'exchange-accounts',
                'country' => 'TR',
                'title' => 'Need 50 Turkey Verified OKX Accounts',
                'budget' => '$55–$70 per account',
                'quantity' => '50 accounts',
                'description' => 'Looking for bulk Turkey-verified OKX accounts with fresh documents. Prefer same-day delivery in batches of 10.',
                'status' => 'active',
            ],
            [
                'category' => 'kyc-verification',
                'country' => 'US',
                'title' => 'US KYC for Multiple Exchange Profiles',
                'budget' => '$800 total',
                'quantity' => '10 verifications',
                'description' => 'Need KYC completion across Binance, Bybit and OKX for US profiles. Must keep chat logs and confirm each approval.',
                'status' => 'active',
            ],
            [
                'category' => 'payment-solutions',
                'country' => 'AE',
                'title' => 'UAE Merchant Account Partner Wanted',
                'budget' => 'Contact for quote',
                'quantity' => '1 setup',
                'description' => 'Business needs a UAE-friendly crypto merchant setup with reliable support and settlement options.',
                'status' => 'active',
            ],
            [
                'category' => 'social-media-accounts',
                'country' => 'GB',
                'title' => 'Aged UK Telegram + X Package',
                'budget' => '$200–$300',
                'quantity' => '5 channels / accounts',
                'description' => 'Seeking aged Telegram channels and X accounts with clean history for a UK crypto marketing campaign.',
                'status' => 'active',
            ],
            [
                'category' => 'bank-accounts',
                'country' => 'DE',
                'title' => 'German Digital Bank for OTC Desk',
                'budget' => 'Up to $250',
                'quantity' => '1 account',
                'description' => 'OTC desk needs a German digital bank account with SEPA support. Guidance through onboarding appreciated.',
                'status' => 'active',
            ],
            [
                'category' => 'document-services',
                'country' => 'CA',
                'title' => 'Canada Utility Bill Documents',
                'budget' => '$30 each',
                'quantity' => '20 sets',
                'description' => 'Bulk order for Canadian proof-of-address packs matching provided names and addresses.',
                'status' => 'active',
            ],
            [
                'category' => 'exchange-accounts',
                'country' => 'NG',
                'title' => 'Nigeria Binance Accounts (Fulfilled Sample)',
                'budget' => '$50 each',
                'quantity' => '20 accounts',
                'description' => 'Previously requested Nigeria Binance accounts — kept for demo of fulfilled status.',
                'status' => 'fulfilled',
            ],
            [
                'category' => 'kyc-verification',
                'country' => 'AU',
                'title' => 'Australia Exchange KYC (Archived)',
                'budget' => '$100 each',
                'quantity' => '5',
                'description' => 'Older buy request archived after requirements changed.',
                'status' => 'archived',
            ],
        ];

        foreach ($requests as $data) {
            $category = $categories[$data['category']] ?? null;
            $country = $countries[$data['country']] ?? null;

            if (! $category) {
                continue;
            }

            BuyRequest::create([
                'category_id' => $category->id,
                'country_id' => $country?->id,
                'title' => $data['title'],
                'budget' => $data['budget'],
                'quantity' => $data['quantity'],
                'description' => $data['description'],
                'status' => $data['status'],
            ]);
        }
    }
}
