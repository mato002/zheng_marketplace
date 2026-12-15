<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SellerApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SellerApplicationController extends Controller
{
    public function index()
    {
        $applications = SellerApplication::with(['user', 'reviewer'])->latest()->paginate(25);

        return view('admin.seller-applications.index', compact('applications'));
    }

    public function review(Request $request, SellerApplication $sellerApplication)
    {
        $validated = $request->validate([
            'decision' => 'required|in:approve,reject',
            'review_note' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($request, $sellerApplication, $validated) {
            $application = SellerApplication::query()->lockForUpdate()->findOrFail($sellerApplication->id);
            $application->update([
                'status' => $validated['decision'] === 'approve' ? 'approved' : 'rejected',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'review_note' => $validated['review_note'] ?? null,
            ]);

            if ($validated['decision'] === 'approve') {
                $application->user()->where('role', 'user')->update(['role' => 'seller']);
            }
        });

        return redirect()->route('admin.seller-applications.index')->with('success', 'Seller application reviewed.');
    }
}
