@extends('frontend.account.layout')

@section('title', $ticket->subject)

@section('account_breadcrumb')
    <a href="{{ route('account.tickets.index') }}" class="inline-flex items-center text-sm text-secondary-text hover:text-primary transition">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        {{ __('site.account.tickets') }}
    </a>
@endsection

@section('account_title', $ticket->subject)

@section('account_header_actions')
    <span class="text-xs font-semibold uppercase tracking-wide px-2.5 py-1 rounded-full bg-gray-100 text-secondary-text">{{ $ticket->status }}</span>
@endsection

@section('account_content')
<div class="space-y-6">
    @if(session('success'))
        <div class="bg-success/10 border border-success/20 text-success px-4 py-3 rounded-xl">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-border overflow-hidden">
        <div class="p-5 sm:p-6 space-y-5 max-h-[560px] overflow-y-auto">
            @foreach($ticket->messages as $message)
                <div class="flex gap-3 {{ $message->user_id === auth()->id() ? 'flex-row-reverse' : '' }}">
                    <div class="w-9 h-9 rounded-full bg-primary/10 flex items-center justify-center shrink-0 text-sm font-bold text-primary">
                        {{ substr($message->user->name ?? '?', 0, 1) }}
                    </div>
                    <div class="max-w-[85%] {{ $message->user_id === auth()->id() ? 'text-right' : '' }}">
                        <p class="text-xs text-secondary-text mb-1">{{ $message->user->name ?? 'Support' }} · {{ $message->created_at->format('M d, H:i') }}</p>
                        <div class="inline-block text-left p-3 rounded-xl {{ $message->user_id === auth()->id() ? 'bg-primary text-white' : 'bg-gray-100 text-dark' }}">
                            {!! nl2br(e($message->message)) !!}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if(! in_array($ticket->status, ['closed', 'resolved'], true))
            <form method="POST" action="{{ route('account.tickets.reply', $ticket) }}" class="p-4 border-t border-border bg-gray-50">
                @csrf
                <textarea name="message" rows="3" class="block w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm" required placeholder="{{ __('site.account.ticket_reply_placeholder') }}"></textarea>
                <div class="mt-3 flex justify-end">
                    <button type="submit" class="btn-primary">{{ __('site.account.send_reply') }}</button>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection
