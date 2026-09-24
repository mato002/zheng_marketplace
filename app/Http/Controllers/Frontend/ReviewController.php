<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\ReviewVote;
use App\Models\Service;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Service $service)
    {
        $validated = $request->validate([
            'reviewer_name' => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        $service->reviews()->create([
            'name' => $validated['reviewer_name'],
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'is_approved' => false,
        ]);

        return back()->with('success', 'Thank you for your review! It will be visible once approved by our team.');
    }

    public function vote(Request $request, Review $review)
    {
        $validated = $request->validate([
            'is_helpful' => 'required|boolean',
        ]);

        $userId = auth()->check() ? auth()->id() : null;
        $ipAddress = $request->ip();

        // Check if user has already voted
        if ($review->hasUserVoted($userId, $ipAddress)) {
            return response()->json([
                'success' => false,
                'message' => 'You have already voted on this review.',
            ], 400);
        }

        // Create the vote
        ReviewVote::create([
            'review_id' => $review->id,
            'user_id' => $userId,
            'ip_address' => $ipAddress,
            'is_helpful' => $validated['is_helpful'],
        ]);

        // Update review counts
        if ($validated['is_helpful']) {
            $review->increment('helpful_count');
        } else {
            $review->increment('not_helpful_count');
        }

        return response()->json([
            'success' => true,
            'helpful_count' => $review->fresh()->helpful_count,
            'not_helpful_count' => $review->fresh()->not_helpful_count,
        ]);
    }
}
