<?php

namespace App\Support;

use App\Models\Service;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class ProductSchema
{
    public static function forService(Service $service, Collection $approvedReviews, Collection $galleryMedia, ?string $serviceImage): array
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $service->title,
            'description' => Str::limit(strip_tags($service->description), 300),
            'url' => route('services.show', $service->slug),
            'image' => $galleryMedia->isNotEmpty() ? $galleryMedia->all() : $serviceImage,
            'category' => $service->category?->name,
            'sku' => $service->slug,
            'brand' => [
                '@type' => 'Brand',
                'name' => self::brandName($service),
            ],
            'offers' => self::offer($service),
        ];

        if ($approvedReviews->isNotEmpty()) {
            $schema['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => round($approvedReviews->avg('rating'), 1),
                'reviewCount' => $approvedReviews->count(),
                'bestRating' => 5,
                'worstRating' => 1,
            ];
            $schema['review'] = $approvedReviews->take(5)->map(fn ($review) => [
                '@type' => 'Review',
                'author' => ['@type' => 'Person', 'name' => $review->reviewer_name ?: 'Verified customer'],
                'datePublished' => $review->created_at->toDateString(),
                'reviewBody' => $review->comment,
                'reviewRating' => [
                    '@type' => 'Rating',
                    'ratingValue' => $review->rating,
                    'bestRating' => 5,
                ],
            ])->values()->all();
        }

        return array_filter($schema, fn ($value) => $value !== null && $value !== '');
    }

    private static function brandName(Service $service): string
    {
        if ($service->domain) {
            return Str::before($service->domain, '.');
        }

        return Seo::siteName();
    }

    private static function offer(Service $service): array
    {
        $offer = [
            '@type' => 'Offer',
            'priceCurrency' => 'USD',
            'availability' => 'https://schema.org/InStock',
            'url' => route('services.show', $service->slug),
            'itemCondition' => 'https://schema.org/NewCondition',
            'shippingDetails' => self::shippingDetails(),
            'hasMerchantReturnPolicy' => self::merchantReturnPolicy(),
        ];

        if ($service->price_type === 'fixed' && (float) $service->price > 0) {
            $offer['price'] = (string) $service->price;
        }

        return $offer;
    }

    private static function shippingDetails(): array
    {
        return [
            '@type' => 'OfferShippingDetails',
            'shippingRate' => [
                '@type' => 'MonetaryAmount',
                'value' => '0',
                'currency' => 'USD',
            ],
            'shippingDestination' => [
                '@type' => 'DefinedRegion',
                'addressCountry' => 'US',
            ],
            'deliveryTime' => [
                '@type' => 'ShippingDeliveryTime',
                'handlingTime' => [
                    '@type' => 'QuantitativeValue',
                    'minValue' => 0,
                    'maxValue' => 1,
                    'unitCode' => 'DAY',
                ],
                'transitTime' => [
                    '@type' => 'QuantitativeValue',
                    'minValue' => 0,
                    'maxValue' => 0,
                    'unitCode' => 'DAY',
                ],
            ],
        ];
    }

    private static function merchantReturnPolicy(): array
    {
        return [
            '@type' => 'MerchantReturnPolicy',
            'applicableCountry' => 'US',
            'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
            'merchantReturnDays' => 7,
            'returnMethod' => 'https://schema.org/ReturnByMail',
            'returnFees' => 'https://schema.org/FreeReturn',
            'merchantReturnLink' => route('contact.show'),
        ];
    }
}
