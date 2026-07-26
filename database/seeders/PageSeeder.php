<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'title' => 'About Us',
                'slug' => 'about',
                'content' => <<<'MD'
## About Zheng Marketplace

Zheng Marketplace is a trusted platform for verified crypto accounts, KYC services, and digital identity solutions. We connect buyers with carefully vetted offerings across major exchanges and jurisdictions.

### What we do

- Curated marketplace of verified digital services
- Transparent pricing and clear service details
- Secure lead and order handling for buyers and sellers

### Our mission

Make verified digital access simple, reliable, and professional — without the noise of unverified marketplaces.
MD,
                'is_active' => true,
            ],
            [
                'title' => 'Terms of Service',
                'slug' => 'terms',
                'content' => <<<'MD'
## Terms of Service

Last updated: July 2026

By using Zheng Marketplace, you agree to these terms.

### 1. Eligibility

You must be of legal age in your jurisdiction and able to form a binding contract to use this platform.

### 2. Services

Listings describe digital services offered through the marketplace. Availability, pricing, and delivery terms are as stated on each listing unless otherwise agreed.

### 3. Orders & payments

Orders are subject to confirmation. Payment instructions and fulfillment timelines are provided after checkout. Chargebacks or payment disputes may result in account restrictions.

### 4. Prohibited use

You may not use the platform for illegal activity, fraud, or to misrepresent identity beyond the stated purpose of a purchased service.

### 5. Limitation of liability

To the fullest extent permitted by law, Zheng Marketplace is not liable for indirect or consequential damages arising from use of the platform or third-party services.

### 6. Changes

We may update these terms at any time. Continued use after changes constitutes acceptance.
MD,
                'is_active' => true,
            ],
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy',
                'content' => <<<'MD'
## Privacy Policy

Last updated: July 2026

This policy explains how Zheng Marketplace collects and uses information.

### Information we collect

- Account details (name, email) when you register or contact us
- Order and lead information needed to process requests
- Technical data such as IP address and browser type for security and analytics

### How we use information

- To operate the marketplace and fulfill orders
- To communicate about leads, orders, and support
- To improve site performance and prevent abuse

### Sharing

We do not sell personal data. We may share information with service providers who help operate the platform, or when required by law.

### Data retention

We retain information as long as needed for business, legal, and security purposes.

### Contact

For privacy questions, contact us via the email listed in site settings.
MD,
                'is_active' => true,
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(
                ['slug' => $page['slug']],
                $page
            );
        }
    }
}
