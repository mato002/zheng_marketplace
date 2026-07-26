<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <a href="{{ route('admin.tickets.index') }}" class="text-secondary-text hover:text-primary transition mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
                {{ __('Ticket #') }}{{ $ticket->id }}: {{ $ticket->subject }}
            </h2>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="mb-4 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Chat Area -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden">
                <div class="p-4 border-b border-border bg-gray-50 flex justify-between items-center">
                    <h3 class="font-semibold text-primary-text">Conversation</h3>
                </div>
                
                <div class="p-6 space-y-6 max-h-[600px] overflow-y-auto">
                    @forelse($ticket->messages as $message)
                        <div class="flex gap-4 {{ $message->user_id === auth()->id() ? 'flex-row-reverse' : '' }}">
                            <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                <span class="text-primary font-bold">{{ substr($message->user->name ?? '?', 0, 1) }}</span>
                            </div>
                            <div class="max-w-[80%] {{ $message->user_id === auth()->id() ? 'text-right' : '' }}">
                                <div class="flex items-baseline gap-2 mb-1 {{ $message->user_id === auth()->id() ? 'justify-end' : '' }}">
                                    <span class="font-medium text-sm text-primary-text">{{ $message->user->name ?? 'Unknown' }}</span>
                                    <span class="text-xs text-secondary-text">{{ $message->created_at->format('M d, H:i') }}</span>
                                </div>
                                <div class="p-3 rounded-lg {{ $message->user_id === auth()->id() ? 'bg-primary text-white' : 'bg-gray-100 text-primary-text' }}">
                                    {!! nl2br(e($message->message)) !!}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-secondary-text py-4">No messages yet.</div>
                    @endforelse
                </div>

                @if($ticket->status !== 'closed')
                    <div class="p-4 border-t border-border bg-gray-50">
                        <form action="{{ route('admin.tickets.reply', $ticket) }}" method="POST">
                            @csrf
                            <x-input-label for="message" :value="__('Send Reply')" class="sr-only" />
                            <textarea id="message" name="message" rows="3" class="block w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm" required placeholder="Type your response here..."></textarea>
                            <x-input-error :messages="$errors->get('message')" class="mt-2" />
                            
                            <div class="mt-3 flex justify-end">
                                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm">
                                    Send Reply
                                </button>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        </div>

        <!-- Sidebar Details -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-border p-6">
                <h3 class="text-lg font-semibold text-primary-text mb-4 border-b border-border pb-2">Ticket Details</h3>
                
                <form action="{{ route('admin.tickets.update', $ticket) }}" method="POST" class="require-confirm" data-confirm-title="Update ticket?" data-confirm-text="Status and priority will be saved." data-confirm-button="Yes, update" data-confirm-icon="question">
                    @csrf
                    @method('PUT')
                    
                    <div class="space-y-4">
                        <div>
                            <x-input-label for="status" :value="__('Status')" />
                            <select id="status" name="status" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm text-primary-text">
                                <option value="open" {{ $ticket->status == 'open' ? 'selected' : '' }}>Open</option>
                                <option value="in_progress" {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                <option value="closed" {{ $ticket->status == 'closed' ? 'selected' : '' }}>Closed</option>
                            </select>
                        </div>
                        
                        <div>
                            <x-input-label for="priority" :value="__('Priority')" />
                            <select id="priority" name="priority" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm text-primary-text">
                                <option value="low" {{ $ticket->priority == 'low' ? 'selected' : '' }}>Low</option>
                                <option value="normal" {{ $ticket->priority == 'normal' ? 'selected' : '' }}>Normal</option>
                                <option value="high" {{ $ticket->priority == 'high' ? 'selected' : '' }}>High</option>
                            </select>
                        </div>
                        
                        <div class="pt-2">
                            <button type="submit" class="w-full px-4 py-2 bg-secondary-text text-white rounded-lg hover:bg-gray-600 transition font-medium shadow-sm">
                                Update Details
                            </button>
                        </div>
                    </div>
                </form>

                <div class="mt-6 pt-4 border-t border-border space-y-3">
                    <div>
                        <span class="block text-xs text-secondary-text">Created By</span>
                        <span class="font-medium text-primary-text">{{ $ticket->user->name ?? 'Unknown' }}</span>
                    </div>
                    <div>
                        <span class="block text-xs text-secondary-text">Date Opened</span>
                        <span class="font-medium text-primary-text">{{ $ticket->created_at->format('M d, Y H:i') }}</span>
                    </div>
                    @if($ticket->order_id)
                        <div>
                            <span class="block text-xs text-secondary-text">Related Order</span>
                            <a href="{{ route('admin.orders.show', $ticket->order_id) }}" class="font-medium text-primary hover:underline">Order #{{ $ticket->order_id }}</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
