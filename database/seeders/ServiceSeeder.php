<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Country;
use App\Models\Service;
use App\Models\ServiceGalleryImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all()->keyBy('slug');
        $countries = Country::all()->keyBy('iso_code');

        $services = [
            [
                'category' => 'kyc-verification',
                'country' => 'US',
                'title' => 'USA Binance KYC Verification',
                'price' => 89.00,
                'price_type' => 'fixed',
                'delivery_time' => '30–90 Minutes',
                'is_featured' => true,
                'status' => 'active',
                'description' => "Fast and reliable KYC verification for Binance US/global accounts using US identity documents.\n\nWe complete the process end-to-end and keep you updated until approval.",
                'requirements' => "Valid government ID\nClear selfie\nActive email and phone number",
            ],
            [
                'category' => 'kyc-verification',
                'country' => 'GB',
                'title' => 'UK Coinbase Advanced KYC',
                'price' => 120.00,
                'price_type' => 'fixed',
                'delivery_time' => '2–6 Hours',
                'is_featured' => true,
                'status' => 'active',
                'description' => 'Full Coinbase verification for UK residents with higher limits unlocked after approval.',
                'requirements' => "UK passport or driving licence\nProof of address under 90 days",
            ],
            [
                'category' => 'exchange-accounts',
                'country' => 'TR',
                'title' => 'Turkey Verified OKX Account',
                'price' => 65.00,
                'price_type' => 'fixed',
                'delivery_time' => '1–3 Hours',
                'is_featured' => true,
                'status' => 'active',
                'description' => 'Fresh Turkey-verified OKX accounts with document package and handover guide included.',
                'requirements' => 'Telegram contact for secure credential transfer',
            ],
            [
                'category' => 'exchange-accounts',
                'country' => 'AE',
                'title' => 'UAE Verified Bybit Account',
                'price' => 150.00,
                'price_type' => 'fixed',
                'delivery_time' => 'Same Day',
                'is_featured' => true,
                'status' => 'active',
                'description' => 'UAE-compliant Bybit account ready for trading with full KYC completion.',
                'requirements' => 'Preferred contact via Telegram or WhatsApp',
            ],
            [
                'category' => 'bank-accounts',
                'country' => 'DE',
                'title' => 'Germany Digital Bank Setup',
                'price' => 200.00,
                'price_type' => 'fixed',
                'delivery_time' => '1–3 Days',
                'is_featured' => true,
                'status' => 'active',
                'description' => 'Assisted onboarding for German digital banking suitable for crypto off-ramps.',
                'requirements' => "EU resident docs\nProof of address",
            ],
            [
                'category' => 'payment-solutions',
                'country' => 'SG',
                'title' => 'Singapore Crypto Merchant Gateway',
                'price' => null,
                'price_type' => 'contact',
                'delivery_time' => '3–7 Days',
                'is_featured' => true,
                'status' => 'active',
                'description' => 'Custom merchant onboarding for accepting crypto and settling to fiat in Singapore.',
                'requirements' => 'Company registration details and business description',
            ],
            [
                'category' => 'social-media-accounts',
                'country' => 'US',
                'title' => 'Aged Telegram Channels Bundle',
                'price' => 45.00,
                'price_type' => 'fixed',
                'delivery_time' => 'Instant',
                'is_featured' => false,
                'status' => 'active',
                'description' => 'Bundle of aged Telegram channels suitable for community launches and announcements.',
                'requirements' => null,
            ],
            // Document Services templates are seeded by DocumentTemplateSeeder
            // (with private pay-to-download files attached).
            [
                'category' => 'kyc-verification',
                'country' => 'IN',
                'title' => 'India WazirX / Local Exchange KYC',
                'price' => 40.00,
                'price_type' => 'fixed',
                'delivery_time' => '2–8 Hours',
                'is_featured' => false,
                'status' => 'active',
                'description' => 'Local exchange KYC assistance for Indian users with Aadhaar/PAN support.',
                'requirements' => 'Aadhaar, PAN, and active mobile number',
            ],
            [
                'category' => 'exchange-accounts',
                'country' => 'NG',
                'title' => 'Nigeria Verified Binance Account',
                'price' => 55.00,
                'price_type' => 'fixed',
                'delivery_time' => '2–5 Hours',
                'is_featured' => true,
                'status' => 'active',
                'description' => 'Nigeria KYC-passed Binance accounts with secure transfer and support after handover.',
                'requirements' => 'NIN / BVN readiness if additional checks are requested',
            ],
            [
                'category' => 'payment-solutions',
                'country' => 'BR',
                'title' => 'Brazil PIX Crypto Off-Ramp Setup',
                'price' => null,
                'price_type' => 'contact',
                'delivery_time' => '2–5 Days',
                'is_featured' => false,
                'status' => 'active',
                'description' => 'Guided setup for PIX-based crypto settlement routes in Brazil.',
                'requirements' => 'CPF/CNPJ details and preferred volume estimate',
            ],
            [
                'category' => 'bank-accounts',
                'country' => 'JP',
                'title' => 'Japan Fintech Account Assistance',
                'price' => 180.00,
                'price_type' => 'fixed',
                'delivery_time' => '2–4 Days',
                'is_featured' => false,
                'status' => 'draft',
                'description' => 'Assistance opening a Japan-friendly fintech account for residents and eligible customers.',
                'requirements' => 'Japanese residence card or passport as applicable',
            ],
        ];

        $defaultImages = [
            'https://images.unsplash.com/photo-1621416894569-0f39ed31d247?q=80&w=800&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1622630998477-20aa696ecb05?q=80&w=800&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1605792657660-596af9009e82?q=80&w=800&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1620321023374-d1a68fbc720d?q=80&w=800&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1639762681485-074b7f4fc661?q=80&w=800&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?q=80&w=800&auto=format&fit=crop'
        ];

        foreach ($services as $index => $data) {
            $category = $categories[$data['category']] ?? null;
            $country = $countries[$data['country']] ?? null;

            if (! $category) {
                continue;
            }

            $slug = Str::slug($data['title']);
            $imagePath = $defaultImages[$index % count($defaultImages)];

            $service = Service::create([
                'category_id' => $category->id,
                'country_id' => $country?->id,
                'title' => $data['title'],
                'slug' => $slug,
                'price' => $data['price'],
                'price_type' => $data['price_type'],
                'delivery_time' => $data['delivery_time'],
                'featured_image' => $imagePath,
                'description' => $data['description'],
                'requirements' => $data['requirements'],
                'is_featured' => $data['is_featured'],
                'status' => $data['status'],
                'meta_title' => $data['title'] . ' | Zheng Marketplace',
                'meta_description' => Str::limit($data['description'], 150),
            ]);

            for ($i = 1; $i <= 2; $i++) {
                $galleryPath = $defaultImages[($index + $i) % count($defaultImages)];

                ServiceGalleryImage::create([
                    'service_id' => $service->id,
                    'image_path' => $galleryPath,
                    'sort_order' => $i,
                ]);
            }
        }
    }
}
