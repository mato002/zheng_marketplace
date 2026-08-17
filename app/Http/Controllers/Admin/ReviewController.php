<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Support\AdminTable;
use App\Support\AdminVisibility;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $reviews = AdminTable::query('reviews', $request)
            ->latest()
            ->paginate(AdminTable::perPage($request))
            ->withQueryString();
        return view('admin.reviews.index', compact('reviews'));
    }

    public function edit(Review $review)
    {
        return view('admin.reviews.edit', compact('review'));
    }

    public function update(Request $request, Review $review)
    {
        $validated = $request->validate([
            'is_approved' => 'boolean',
        ]);

        $validated['is_approved'] = $request->has('is_approved') ? true : false;
        $review->update($validated);

        return redirect()->route('admin.reviews.index')->with('success', 'Review updated successfully.');
    }

    public function toggleVisibility(Review $review)
    {
        $review->update(['is_approved' => ! $review->is_approved]);

        $label = $review->reviewer_name.' review';

        return AdminVisibility::flashToggleResult($label, $review->is_approved);
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return redirect()->route('admin.reviews.index')->with('success', 'Review deleted successfully.');
    }
}
