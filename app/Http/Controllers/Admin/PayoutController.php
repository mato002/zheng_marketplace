<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SellerPayoutRequest;
use Illuminate\Http\Request;

class PayoutController extends Controller
{
    public function index()
    {
        $payoutRequests = SellerPayoutRequest::with('seller')->latest()->paginate(25);

        return view('admin.payouts.index', compact('payoutRequests'));
    }

    public function update(Request $request, SellerPayoutRequest $payoutRequest)
    {
        $validated = $request->validate([
            'action' => 'required|in:approve,reject,mark_paid',
            'external_reference' => 'nullable|string|max:255',
            'admin_note' => 'nullable|string|max:1500',
        ]);

        if ($validated['action'] === 'mark_paid') {
            abort_unless($payoutRequest->status === 'approved', 422, 'Approve the request before recording a payout.');
            $request->validate(['external_reference' => 'required|string|max:255']);
            $payoutRequest->update([
                'status' => 'paid',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'external_reference' => $validated['external_reference'],
                'admin_note' => $validated['admin_note'] ?? null,
                'paid_at' => now(),
            ]);
        } else {
            abort_unless($payoutRequest->status === 'requested', 422, 'Only new payout requests can be approved or rejected.');
            $payoutRequest->update([
                'status' => $validated['action'] === 'approve' ? 'approved' : 'rejected',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'admin_note' => $validated['admin_note'] ?? null,
            ]);
        }

        return redirect()->route('admin.payouts.index')->with('success', 'Payout request updated.');
    }
}
