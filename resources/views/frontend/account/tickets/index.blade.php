@extends('frontend.account.layout')

@section('title', __('site.account.tickets'))

@section('account_title', __('site.account.tickets'))
@section('account_description', __('site.account.tickets_desc'))

@section('account_header_actions')
    <a href="{{ route('account.tickets.create') }}" class="btn-primary">{{ __('site.account.new_ticket') }}</a>
@endsection

@section('account_content')
<div class="space-y-4">
    @forelse($tickets as $ticket)
        <a href="{{ route('account.tickets.show', $ticket) }}" class="block bg-white rounded-2xl border border-border p-5 hover:border-primary/40 transition">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                    <p class="font-medium text-dark">{{ $ticket->subject }}</p>
                    <p class="text-xs text-secondary-text mt-1">#{{ $ticket->id }} · {{ $ticket->created_at->format('M d, Y') }}</p>
                </div>
                <span class="text-xs font-semibold uppercase tracking-wide px-2.5 py-1 rounded-full bg-gray-100 text-secondary-text">{{ $ticket->status }}</span>
            </div>
        </a>
    @empty
        <div class="bg-white rounded-2xl border border-border p-8 text-center text-secondary-text">
            {{ __('site.account.no_tickets') }}
        </div>
    @endforelse

    {{ $tickets->links() }}
</div>
@endsection
