<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\BuyRequest;
use App\Notifications\BuyRequestModeratedNotification;
use App\Support\AdminTable;
use Illuminate\Http\Request;

class ModerationController extends Controller
{
    public function index(Request $request)
    {
        $pendingServices = AdminTable::query('moderation-services', $request)
            ->latest()
            ->paginate(AdminTable::perPage($request), ['*'], 'service_page')
            ->withQueryString();

        $pendingBuyRequests = AdminTable::query('moderation-requests', $request)
            ->latest()
            ->paginate(AdminTable::perPage($request), ['*'], 'request_page')
            ->withQueryString();

        return view('admin.moderation.index', compact('pendingServices', 'pendingBuyRequests'));
    }

    public function approveService(Service $service)
    {
        $service->update(['status' => 'active']);
        return redirect()->route('admin.moderation.index')->with('success', 'Service approved and is now active.');
    }

    public function rejectService(Service $service)
    {
        $service->update(['status' => 'archived']);
        return redirect()->route('admin.moderation.index')->with('success', 'Service rejected and archived.');
    }
    
    public function approveBuyRequest(BuyRequest $buyRequest)
    {
        $buyRequest->update(['status' => 'active']);
        $this->notifyBuyRequestOwner($buyRequest, approved: true);

        return redirect()->route('admin.moderation.index')->with('success', 'Buy Request approved and is now active.');
    }

    public function rejectBuyRequest(Request $request, BuyRequest $buyRequest)
    {
        $validated = $request->validate([
            'note' => 'nullable|string|max:500',
        ]);

        $buyRequest->update(['status' => 'archived']);
        $this->notifyBuyRequestOwner($buyRequest, approved: false, note: $validated['note'] ?? null);

        return redirect()->route('admin.moderation.index')->with('success', 'Buy Request rejected and archived.');
    }

    private function notifyBuyRequestOwner(BuyRequest $buyRequest, bool $approved, ?string $note = null): void
    {
        $buyRequest->loadMissing('user');
        if (! $buyRequest->user) {
            return;
        }

        try {
            $buyRequest->user->notify(new BuyRequestModeratedNotification($buyRequest, $approved, $note));
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
