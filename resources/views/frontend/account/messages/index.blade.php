@extends('frontend.account.layout')

@section('title', 'Messages')
@section('account_title', 'Messages')
@section('account_description', 'Conversations with buyers and sellers about marketplace listings.')

@section('account_content')
<div class="overflow-hidden rounded-2xl border border-border bg-white">
    @forelse($conversations as $conversation)
        @php($other = $conversation->otherParticipant(auth()->user()))
        @php($latest = $conversation->messages->first())
        <a href="{{ route('account.messages.show', $conversation) }}" class="flex items-center justify-between gap-4 border-b border-border p-5 transition hover:bg-gray-50">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-semibold text-dark">{{ $other?->name ?? 'Marketplace user' }}</span>
                    @if($conversation->service)<span class="text-xs text-secondary-text">· {{ $conversation->service->title }}</span>@endif
                </div>
                <p class="mt-1 truncate text-sm text-secondary-text">{{ $latest?->content ?: ($latest?->attachment_path ? 'Attachment' : 'No messages yet') }}</p>
            </div>
            <div class="flex shrink-0 items-center gap-3">
                @if($conversation->unread_count)<span class="rounded-full bg-primary px-2 py-0.5 text-xs font-bold text-white">{{ $conversation->unread_count }}</span>@endif
                <span class="text-xs text-secondary-text">{{ $conversation->last_message_at?->diffForHumans() }}</span>
            </div>
        </a>
    @empty
        <div class="p-10 text-center">
            <h2 class="font-semibold text-dark">No messages yet</h2>
            <p class="mt-2 text-sm text-secondary-text">Open a listing and choose “Message seller” to start a conversation.</p>
            <a href="{{ route('services.index') }}" class="btn-primary mt-5 inline-flex">Browse listings</a>
        </div>
    @endforelse
    @if($conversations->hasPages())<div class="border-t border-border p-4">{{ $conversations->links() }}</div>@endif
</div>
@endsection
