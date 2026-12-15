@extends('frontend.account.layout')

@section('title', 'Conversation')
@section('account_title', 'Conversation')
@section('account_description')
{{ $conversation->service?->title ? 'Listing: '.$conversation->service->title.' · ' : '' }}Chat with {{ $conversation->otherParticipant(auth()->user())?->name ?? 'Marketplace user' }}
@endsection

@section('account_content')
<div class="overflow-hidden rounded-2xl border border-border bg-white">
    <div class="flex items-center justify-between border-b border-border px-5 py-4">
        <a href="{{ route('account.messages.index') }}" class="text-sm text-primary hover:underline">← All messages</a>
        @if($conversation->service)<a href="{{ route('services.show', $conversation->service->slug) }}" class="truncate text-sm text-primary hover:underline">View listing</a>@endif
    </div>
    @if(session('success'))<div class="border-b border-success/20 bg-success/10 px-5 py-3 text-sm text-success">{{ session('success') }}</div>@endif
    <div class="max-h-[65vh] min-h-72 space-y-4 overflow-y-auto p-5">
        @forelse($conversation->messages as $message)
            @php($mine = (int) $message->sender_id === (int) auth()->id())
            <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-[85%] rounded-2xl px-4 py-3 {{ $mine ? 'bg-primary text-white' : 'bg-gray-100 text-dark' }}">
                    <p class="mb-1 text-xs font-semibold {{ $mine ? 'text-white/80' : 'text-secondary-text' }}">{{ $message->sender?->name ?? 'Marketplace user' }}</p>
                    @if($message->content)<p class="whitespace-pre-wrap break-words text-sm">{{ $message->content }}</p>@endif
                    @if($message->attachment_path)
                        <a href="{{ route('account.messages.attachment', [$conversation, $message]) }}" class="mt-2 inline-flex text-sm underline">Download attachment</a>
                    @endif
                    <p class="mt-2 text-right text-[10px] {{ $mine ? 'text-white/70' : 'text-secondary-text' }}">{{ $message->created_at->format('M j, Y g:i a') }}</p>
                </div>
            </div>
        @empty
            <p class="py-10 text-center text-sm text-secondary-text">Send the first message to start this conversation.</p>
        @endforelse
    </div>
    <form method="POST" action="{{ route('account.messages.reply', $conversation) }}" enctype="multipart/form-data" class="border-t border-border p-5">
        @csrf
        <label for="content" class="mb-2 block text-sm font-medium text-dark">Message</label>
        <textarea id="content" name="content" rows="4" maxlength="5000" class="form-textarea w-full" placeholder="Write your message...">{{ old('content') }}</textarea>
        @error('content')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
        <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
            <div><input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.zip" class="block max-w-full text-xs">
                <p class="mt-1 text-xs text-secondary-text">Optional attachment up to 10 MB.</p>
                @error('attachment')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
            </div>
            <button class="btn-primary">Send message</button>
        </div>
    </form>
</div>
@endsection
