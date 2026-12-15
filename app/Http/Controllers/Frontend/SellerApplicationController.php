<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\SellerApplication;
use Illuminate\Http\Request;

class SellerApplicationController extends Controller
{
    public function create()
    {
        abort_if(auth()->user()->isSeller(), 404);

        return view('frontend.account.seller-application', [
            'application' => auth()->user()->sellerApplication,
        ]);
    }

    public function store(Request $request)
    {
        abort_if($request->user()->isSeller(), 404);

        $validated = $request->validate([
            'business_name' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:80',
            'about' => 'required|string|max:5000',
        ]);

        $application = SellerApplication::updateOrCreate(
            ['user_id' => $request->user()->id],
            $validated + ['status' => 'pending', 'reviewed_by' => null, 'reviewed_at' => null, 'review_note' => null]
        );

        return redirect()->route('seller.application.create')->with('success', 'Your seller application was sent for admin review.');
    }
}
