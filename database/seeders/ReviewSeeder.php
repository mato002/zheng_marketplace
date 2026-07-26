<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\Service;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $services = Service::where('status', 'active')->get();

        if ($services->isEmpty()) {
            return;
        }

        $reviews = [
            ['name' => 'Alex M.', 'rating' => 5, 'comment' => 'Fast delivery and clear communication throughout the process.', 'is_approved' => true],
            ['name' => 'Sara K.', 'rating' => 5, 'comment' => 'Account arrived exactly as described. Will order again.', 'is_approved' => true],
            ['name' => 'Daniel R.', 'rating' => 4, 'comment' => 'Good service overall. Took a bit longer than estimated but worth it.', 'is_approved' => true],
            ['name' => 'Priya S.', 'rating' => 5, 'comment' => 'Professional support on Telegram. Highly recommended.', 'is_approved' => true],
            ['name' => 'Omar H.', 'rating' => 4, 'comment' => 'Smooth KYC completion. Docs checklist was very helpful.', 'is_approved' => true],
            ['name' => 'Yuki T.', 'rating' => 3, 'comment' => 'Decent result, waiting on final confirmation before full stars.', 'is_approved' => false],
            ['name' => 'Chris L.', 'rating' => 5, 'comment' => 'Bulk order handled carefully with batch updates.', 'is_approved' => true],
            ['name' => 'Elena V.', 'rating' => 5, 'comment' => 'Clear pricing and no surprises. Excellent experience.', 'is_approved' => true],
        ];

        foreach ($reviews as $index => $review) {
            Review::create([
                'service_id' => $services[$index % $services->count()]->id,
                'name' => $review['name'],
                'rating' => $review['rating'],
                'comment' => $review['comment'],
                'is_approved' => $review['is_approved'],
            ]);
        }
    }
}
