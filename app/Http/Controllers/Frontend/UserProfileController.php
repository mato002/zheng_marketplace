<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Service;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function show($username)
    {
        $user = User::where('username', $username)
            ->where('status', 'active')
            ->where('role', 'seller')
            ->firstOrFail();

        $services = Service::where('user_id', $user->id)
            ->where('status', 'active')
            ->with(['category', 'country', 'reviews' => function ($q) {
                $q->where('is_approved', true);
            }])
            ->latest()
            ->paginate(12);

        // Calculate seller stats
        $totalServices = $user->services()->where('status', 'active')->count();
        $totalReviews = $user->services()
            ->where('status', 'active')
            ->withCount(['reviews' => function ($q) {
                $q->where('is_approved', true);
            }])
            ->get()
            ->sum('reviews_count');
        
        $averageRating = $user->services()
            ->where('status', 'active')
            ->withAvg('reviews as avg_rating', 'rating')
            ->get()
            ->avg('avg_rating') ?? 0;

        return view('frontend.users.profile', compact('user', 'services', 'totalServices', 'totalReviews', 'averageRating'));
    }
}
