@extends('frontend.account.layout')

@section('title', __('site.account.notifications'))

@section('account_title', __('site.account.notifications'))
@section('account_description', __('site.account.notifications_desc'))

@section('account_header_actions')
    @if(auth()->user()->unreadNotifications->isNotEmpty())
        <form method="POST" action="{{ route('account.notifications.read-all') }}">
            @csrf
            <button type="submit" class="text-sm font-medium text-primary hover:underline">{{ __('site.account.mark_all_read') }}</button>
        </form>
    @endif
@endsection

@section('account_content')
<div class="space-y-3">
    @forelse($notifications as $notification)
        <form method="POST" action="{{ route('account.notifications.read', $notification->id) }}">
            @csrf
            <button type="submit" class="w-full text-left bg-white rounded-2xl border {{ $notification->read_at ? 'border-border' : 'border-primary/30 bg-primary/[0.02]' }} p-4 sm:p-5 hover:border-primary/40 transition">
                <p class="font-medium text-dark">{{ data_get($notification->data, 'message', __('site.account.notification_default')) }}</p>
                <p class="text-xs text-secondary-text mt-1">{{ $notification->created_at->diffForHumans() }}</p>
            </button>
        </form>
    @empty
        <div class="bg-white rounded-2xl border border-border p-8 text-center text-secondary-text">
            {{ __('site.account.notifications_empty') }}
        </div>
    @endforelse

    {{ $notifications->links() }}
</div>
@endsection
