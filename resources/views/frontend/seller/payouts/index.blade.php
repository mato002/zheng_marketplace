@extends('layouts.public')

@section('title', 'Seller payouts')
@section('robots', 'noindex, nofollow')

@section('content')
<div class="bg-secondary-bg py-8 sm:py-12 flex-grow">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-6 lg:flex-row">
            @include('frontend.seller.partials.sidebar')
            <main class="min-w-0 flex-1 space-y-5">
                <div><h1 class="text-2xl font-bold text-dark">Payouts</h1><p class="mt-1 text-sm text-secondary-text">Earnings become available after the buyer accepts delivery or buys an automatic download.</p></div>
                @if(session('success'))<div class="rounded-xl border border-success/20 bg-success/10 px-4 py-3 text-sm text-success">{{ session('success') }}</div>@endif
                <div class="grid gap-3 sm:grid-cols-3">
                    @foreach(['gross' => 'Gross completed sales', 'net' => 'Net after commission', 'available' => 'Available to request'] as $key => $label)
                        <div class="rounded-xl border border-border bg-white p-5"><p class="text-xs uppercase tracking-wide text-secondary-text">{{ $label }}</p><p class="mt-2 text-2xl font-bold text-dark">USD {{ number_format($balance[$key], 2) }}</p></div>
                    @endforeach
                </div>
                <form method="POST" action="{{ route('seller.payouts.request') }}" class="space-y-4 rounded-2xl border border-border bg-white p-5 sm:p-7">
                    @csrf
                    <h2 class="font-semibold text-dark">Request a payout</h2>
                    <p class="text-sm text-secondary-text">Payouts are reviewed by an admin, sent manually through Paystack, and recorded with the provider reference. Your destination details are encrypted in the application database.</p>
                    <div><label class="mb-1 block text-sm font-medium">Amount (USD)</label><input type="number" name="amount" min="1" max="{{ $balance['available'] }}" step="0.01" value="{{ old('amount') }}" required class="form-input w-full max-w-sm">@error('amount')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror</div>
                    <div><label class="mb-1 block text-sm font-medium">Paystack payout destination</label><textarea name="payout_details" rows="4" required maxlength="3000" class="form-textarea w-full" placeholder="Bank and account details, account holder name, country, and any receiving currency instructions">{{ old('payout_details') }}</textarea><p class="mt-1 text-xs text-secondary-text">Only admins can view these details. Do not enter your Paystack password or API keys.</p>@error('payout_details')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror</div>
                    <button class="btn-primary" @disabled($balance['available'] < 1)>Submit payout request</button>
                </form>
                <div class="overflow-hidden rounded-2xl border border-border bg-white">
                    <div class="border-b border-border px-5 py-4"><h2 class="font-semibold text-dark">Payout history</h2></div>
                    @forelse($requests as $payout)
                        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-border px-5 py-4 last:border-0">
                            <div><p class="font-semibold text-dark">USD {{ number_format((float)$payout->amount, 2) }}</p><p class="mt-1 text-xs text-secondary-text">Requested {{ $payout->created_at->format('M j, Y') }}@if($payout->external_reference) · Ref: {{ $payout->external_reference }}@endif</p>@if($payout->admin_note)<p class="mt-1 text-xs text-secondary-text">Admin note: {{ $payout->admin_note }}</p>@endif</div>
                            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold capitalize">{{ str_replace('_', ' ', $payout->status) }}</span>
                        </div>
                    @empty
                        <p class="p-8 text-center text-sm text-secondary-text">No payout requests yet.</p>
                    @endforelse
                    @if($requests->hasPages())<div class="border-t border-border p-4">{{ $requests->links() }}</div>@endif
                </div>
            </main>
        </div>
    </div>
</div>
@endsection
