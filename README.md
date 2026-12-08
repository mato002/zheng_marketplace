# Zheng Marketplace

Zheng Marketplace is a Laravel marketplace for digital services and downloadable products. Buyers can browse listings, submit USDT payments, track orders, and access purchased files. Sellers manage their listings and view orders; administrators manage listings, users, payments, moderation, support, and site settings.

## Main features

- Public service, category, country, seller, and buy request pages
- Cart and guest or account checkout using configured USDT wallets
- Transaction submission with optional automated on-chain verification
- Order lookup, buyer accounts, secure purchase downloads, and email notifications
- Seller dashboards and order views
- Admin management for services, sellers, users, orders, reviews, tickets, pages, settings, and moderation
- Multi-language interface, SEO metadata, sitemap, and social share image

## Technical overview

- Laravel 13 and PHP 8.4.1+
- MySQL in production; PHPUnit is configured for SQLite in memory
- Vite, Alpine.js, Tailwind CSS, and Blade views
- Queue jobs verify submitted USDT transfers; `payments:verify-pending` retries submitted payments on the scheduler
- Blockchain integrations cover Tron, EVM-compatible networks, and Solana

## Local development

Install the PHP and Node dependencies, configure a local database and application environment, then run migrations and build the frontend. The Composer scripts provide `setup`, `dev`, and `test` entry points. For deployment configuration, queue workers, scheduler setup, and the production smoke checklist, see [DEPLOY.md](DEPLOY.md).

## Payment verification

Manual admin confirmation is the default. To use automated verification, enable it in Admin → Settings and configure the provider keys there. The app checks submitted transaction receipts against the order's network, configured wallet, USDT contract, amount, and confirmation threshold. Keep a queue worker and Laravel scheduler running for retries. If a provider is unavailable or a transaction cannot be verified, the order remains available for admin review.

Never enable automatic confirmation on production until the provider keys and receiving wallet addresses have been checked on their respective block explorers. Use a small test order to verify each enabled network before accepting customer payments.

## Tests

Run the project suite with `php artisan test` (or `composer test`) after installing dependencies. Tests use an in-memory SQLite database and fake external HTTP responses for blockchain integration checks.
