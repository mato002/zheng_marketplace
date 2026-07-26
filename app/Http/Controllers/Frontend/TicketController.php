<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::where('user_id', auth()->id())
            ->with('order')
            ->latest()
            ->paginate(12);

        return view('frontend.account.tickets.index', compact('tickets'));
    }

    public function create()
    {
        $orders = Order::query()
            ->where(function ($query) {
                $user = auth()->user();
                $query->where('buyer_id', $user->id)
                    ->orWhere('guest_email', $user->email);
            })
            ->latest()
            ->take(50)
            ->get(['id', 'order_number', 'created_at']);

        return view('frontend.account.tickets.create', compact('orders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
            'order_id' => ['nullable', 'exists:orders,id'],
            'priority' => ['nullable', 'in:low,normal,high'],
        ]);

        if (! empty($validated['order_id'])) {
            $order = Order::findOrFail($validated['order_id']);
            abort_unless($this->ownsOrder($order), 403);
        }

        $ticket = Ticket::create([
            'user_id' => auth()->id(),
            'order_id' => $validated['order_id'] ?? null,
            'subject' => $validated['subject'],
            'status' => 'open',
            'priority' => $validated['priority'] ?? 'normal',
        ]);

        $ticket->messages()->create([
            'user_id' => auth()->id(),
            'message' => $validated['message'],
        ]);

        return redirect()
            ->route('account.tickets.show', $ticket)
            ->with('success', __('site.account.ticket_created'));
    }

    public function show(Ticket $ticket)
    {
        abort_unless((int) $ticket->user_id === (int) auth()->id(), 403);

        $ticket->load(['order', 'messages.user']);

        return view('frontend.account.tickets.show', compact('ticket'));
    }

    public function reply(Request $request, Ticket $ticket)
    {
        abort_unless((int) $ticket->user_id === (int) auth()->id(), 403);
        abort_if(in_array($ticket->status, ['closed', 'resolved'], true), 403);

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $ticket->messages()->create([
            'user_id' => auth()->id(),
            'message' => $validated['message'],
        ]);

        if ($ticket->status === 'open') {
            $ticket->update(['status' => 'in_progress']);
        }

        return back()->with('success', __('site.account.ticket_replied'));
    }

    private function ownsOrder(Order $order): bool
    {
        $user = auth()->user();

        if ($order->buyer_id && (int) $order->buyer_id === (int) $user->id) {
            return true;
        }

        return $order->guest_email && strcasecmp($order->guest_email, $user->email) === 0;
    }
}
