<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Service;
use App\Support\StoredUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ConversationController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $conversations = Conversation::query()
            ->where(fn ($query) => $query->where('buyer_id', $user->id)->orWhere('seller_id', $user->id))
            ->with(['buyer', 'seller', 'service'])
            ->withCount(['messages as unread_count' => fn ($query) => $query->where('sender_id', '!=', $user->id)->where('is_read', false)])
            ->with(['messages' => fn ($query) => $query->latest()->limit(1)])
            ->orderByDesc('last_message_at')
            ->paginate(20);

        return view('frontend.account.messages.index', compact('conversations'));
    }

    public function start(Request $request, Service $service)
    {
        abort_unless($service->status === 'active' && $service->seller_id, 404);
        abort_if((int) $service->seller_id === (int) $request->user()->id, 403, 'You cannot message yourself about your listing.');

        $conversation = Conversation::firstOrCreate([
            'buyer_id' => $request->user()->id,
            'seller_id' => $service->seller_id,
            'service_id' => $service->id,
        ]);

        return redirect()->route('account.messages.show', $conversation);
    }

    public function show(Conversation $conversation)
    {
        $this->authorizeParticipant($conversation);
        $conversation->load(['buyer', 'seller', 'service', 'messages.sender']);

        $conversation->messages()
            ->where('sender_id', '!=', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return view('frontend.account.messages.show', compact('conversation'));
    }

    public function reply(Request $request, Conversation $conversation)
    {
        $this->authorizeParticipant($conversation);
        $validated = $request->validate([
            'content' => 'nullable|string|max:5000|required_without:attachment',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp,doc,docx,zip|max:10240|required_without:content',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = StoredUpload::storeOrFail($request->file('attachment'), 'messages/'.$conversation->id, 'attachment', 'local');
        }

        try {
            $conversation->messages()->create([
                'sender_id' => $request->user()->id,
                'content' => trim((string) ($validated['content'] ?? '')),
                'attachment_path' => $attachmentPath,
            ]);
            $conversation->update(['last_message_at' => now()]);
        } catch (\Throwable $exception) {
            StoredUpload::delete($attachmentPath, 'local');
            throw $exception;
        }

        return redirect()->route('account.messages.show', $conversation)->with('success', 'Message sent.');
    }

    public function downloadAttachment(Conversation $conversation, Message $message): StreamedResponse
    {
        $this->authorizeParticipant($conversation);
        abort_unless((int) $message->conversation_id === (int) $conversation->id && $message->attachment_path, 404);
        abort_unless(Storage::disk('local')->exists($message->attachment_path), 404);

        return Storage::disk('local')->download($message->attachment_path, basename($message->attachment_path));
    }

    private function authorizeParticipant(Conversation $conversation): void
    {
        abort_unless($conversation->includes(auth()->user()), 404);
    }
}
