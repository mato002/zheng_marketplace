<x-app-layout>
    <x-slot name="header"><h2 class="font-heading font-semibold text-2xl text-primary-text">Seller payouts</h2></x-slot>
    <div class="space-y-5">
        @if(session('success'))<div class="rounded-lg border border-success/20 bg-success/10 px-4 py-3 text-sm text-success">{{ session('success') }}</div>@endif
        <p class="text-sm text-secondary-text">Review payout requests, send approved payments through the Paystack dashboard, then record the Paystack transfer reference here.</p>
        @forelse($payoutRequests as $payout)
            <article class="rounded-xl border border-border bg-white p-5 sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-3"><div><h3 class="font-semibold text-dark">{{ $payout->seller->name }} · USD {{ number_format((float)$payout->amount, 2) }}</h3><p class="mt-1 text-sm text-secondary-text">{{ $payout->seller->email }} · {{ $payout->created_at->format('M j, Y g:i a') }}</p></div><span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold capitalize">{{ str_replace('_', ' ', $payout->status) }}</span></div>
                <div class="mt-4 rounded-lg border border-border bg-gray-50 p-4"><p class="text-xs font-semibold uppercase tracking-wide text-secondary-text">Encrypted seller payout details</p><p class="mt-2 whitespace-pre-wrap break-words text-sm text-primary-text">{{ $payout->payout_details }}</p></div>
                @if($payout->admin_note)<p class="mt-3 text-sm text-secondary-text">Admin note: {{ $payout->admin_note }}</p>@endif
                @if($payout->status === 'requested')
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach(['approve' => 'Approve request', 'reject' => 'Reject request'] as $action => $label)
                            <form method="POST" action="{{ route('admin.payouts.update', $payout) }}" class="space-y-2">@csrf @method('PATCH')<input type="hidden" name="action" value="{{ $action }}"><textarea name="admin_note" rows="2" maxlength="1500" placeholder="Optional note" class="form-textarea w-full"></textarea><button class="{{ $action === 'approve' ? 'btn-primary' : 'rounded-lg border border-danger/30 px-4 py-2 text-sm font-semibold text-danger' }}">{{ $label }}</button></form>
                        @endforeach
                    </div>
                @elseif($payout->status === 'approved')
                    <form method="POST" action="{{ route('admin.payouts.update', $payout) }}" class="mt-4 grid gap-3 sm:grid-cols-3">@csrf @method('PATCH')<input type="hidden" name="action" value="mark_paid"><input name="external_reference" required maxlength="255" placeholder="Paystack transfer reference" class="form-input"><input name="admin_note" maxlength="1500" placeholder="Optional note" class="form-input"><button class="btn-primary">Record as paid</button></form>
                @elseif($payout->external_reference)
                    <p class="mt-3 text-xs text-secondary-text">External reference: {{ $payout->external_reference }} · Paid {{ $payout->paid_at?->format('M j, Y') }}</p>
                @endif
            </article>
        @empty
            <div class="rounded-xl border border-border bg-white p-10 text-center text-sm text-secondary-text">No seller payout requests.</div>
        @endforelse
        {{ $payoutRequests->links() }}
    </div>
</x-app-layout>
