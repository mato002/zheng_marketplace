<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Notifications\NewLeadNotification;
use App\Support\ContactChannels;
use App\Support\LeadSpamGuard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    public function show()
    {
        return view('frontend.contact');
    }

    public function submit(Request $request)
    {
        if (LeadSpamGuard::shouldSilentlyDrop($request) || LeadSpamGuard::isRateLimited($request)) {
            return back()->with('success', 'Your message has been sent successfully. We will get back to you shortly.');
        }

        $allowedMethods = collect(ContactChannels::configured())
            ->where('enabled', true)
            ->pluck('platform')
            ->push('email')
            ->unique()
            ->values()
            ->all();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'contact_method' => ['required', Rule::in($allowedMethods)],
            'contact_details' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
            'service_id' => 'nullable|exists:services,id',
            'buy_request_id' => 'nullable|exists:buy_requests,id',
        ]);

        $status = LeadSpamGuard::resolveStatus($validated, $request);

        $lead = Lead::create([
            'service_id' => $validated['service_id'] ?? null,
            'buy_request_id' => $validated['buy_request_id'] ?? null,
            'inquiry_type' => 'question',
            'customer_name' => $validated['name'],
            'email' => $validated['email'],
            'preferred_platform' => $validated['contact_method'],
            'contact_handle' => $validated['contact_details'],
            'message' => $validated['message'],
            'status' => $status,
            'ip_address' => $request->ip(),
        ]);

        LeadSpamGuard::hitRateLimit($request);

        if ($status !== 'spam') {
            Notification::route('telegram', 'admin')->notify(new NewLeadNotification($lead));
        }

        return back()->with('success', 'Your message has been sent successfully. We will get back to you shortly.');
    }
}
