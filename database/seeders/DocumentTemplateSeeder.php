<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Country;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Attaches private sample templates to Document Services listings
 * so pay-to-download works out of the box (and can backfill existing rows).
 */
class DocumentTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'document-services')->first();
        if (! $category) {
            return;
        }

        $category->update([
            'description' => 'Editable document templates (proof of address, proof of funds, and similar packs). Listed publicly; download unlocks after payment.',
            'meta_description' => 'Buy editable document templates. Pay to unlock download after payment confirmation.',
        ]);

        $templates = [
            [
                'country' => 'CA',
                'title' => 'Canada Proof-of-Address Pack',
                'price' => 35.00,
                'delivery_time' => '45 Minutes',
                'description' => "Editable Canada proof-of-address template pack for verification flows.\n\nVisible on the storefront. After you pay and payment is confirmed, the file unlocks for download.",
                'requirements' => 'Full name and address as shown on your ID',
                'sample' => 'canada-proof-of-address-template.txt',
                'original_name' => 'Canada-Proof-of-Address-Template.txt',
                'is_featured' => true,
                'fallback_image' => 'https://images.unsplash.com/photo-1586281380349-632531db7ed4?q=80&w=800&auto=format&fit=crop',
            ],
            [
                'country' => 'GB',
                'title' => 'UK Proof-of-Funds Template',
                'price' => 45.00,
                'delivery_time' => 'Instant after payment',
                'description' => "Editable UK proof-of-funds template for banking and exchange onboarding.\n\nPay the listed amount; download unlocks once payment is confirmed.",
                'requirements' => 'Account holder name matching your ID',
                'sample' => 'uk-proof-of-funds-template.txt',
                'original_name' => 'UK-Proof-of-Funds-Template.txt',
                'is_featured' => false,
                'fallback_image' => 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?q=80&w=800&auto=format&fit=crop',
            ],
        ];

        foreach ($templates as $data) {
            $country = Country::where('iso_code', $data['country'])->first();
            $slug = Str::slug($data['title']);
            $existing = Service::where('slug', $slug)->first();
            $documentPath = $this->storeSampleDocument($data['sample'], $slug);

            Service::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $category->id,
                    'country_id' => $country?->id,
                    'title' => $data['title'],
                    'price' => $data['price'],
                    'price_type' => 'fixed',
                    'delivery_time' => $data['delivery_time'],
                    'featured_image' => $existing?->featured_image ?: $data['fallback_image'],
                    'document_path' => $documentPath,
                    'document_original_name' => $data['original_name'],
                    'is_digital_download' => true,
                    'description' => $data['description'],
                    'requirements' => $data['requirements'],
                    'is_featured' => $data['is_featured'],
                    'status' => 'active',
                    'meta_title' => $data['title'] . ' | Zheng Marketplace',
                    'meta_description' => Str::limit($data['description'], 150),
                ]
            );
        }
    }

    private function storeSampleDocument(string $sampleFilename, string $slug): string
    {
        $source = database_path('seeders/samples/' . $sampleFilename);
        $relativePath = 'services/documents/' . $slug . '-' . $sampleFilename;

        if (! is_file($source)) {
            Storage::disk('local')->put($relativePath, "Sample template for {$slug}\n");

            return $relativePath;
        }

        Storage::disk('local')->put($relativePath, file_get_contents($source));

        return $relativePath;
    }
}
