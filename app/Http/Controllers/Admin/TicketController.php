<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Notifications\TicketReplyNotification;
use App\Support\AdminTable;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $tickets = AdminTable::query('tickets', $request)
            ->latest()
            ->paginate(AdminTable::perPage($request))
            ->withQueryString();
        return view('admin.tickets.index', compact('tickets'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['user', 'order', 'messages.user']);
        return view('admin.tickets.show', compact('ticket'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:open,in_progress,resolved,closed',
            'priority' => 'required|in:low,normal,high',
        ]);

        $ticket->update($validated);

        return redirect()->route('admin.tickets.show', $ticket)->with('success', 'Ticket updated successfully.');
    }

    public function reply(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'message' => 'required|string',
        ]);

        $message = $ticket->messages()->create([
            'user_id' => auth()->id(),
            'message' => $validated['message'],
        ]);
        
        // Auto-change status if needed
        if ($ticket->status === 'open') {
            $ticket->update(['status' => 'in_progress']);
        }

        if ($ticket->user_id && (int) $ticket->user_id !== (int) auth()->id()) {
            try {
                $ticket->user->notify(new TicketReplyNotification($ticket, $message));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()->route('admin.tickets.show', $ticket)->with('success', 'Reply sent successfully.');
    }
}
