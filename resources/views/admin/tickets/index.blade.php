<x-app-layout>
    <x-slot name="header">
        <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
            {{ __('Support Tickets') }}
        </h2>
    </x-slot>

    @if(session('success'))
        <div class="mb-4 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <x-admin.data-toolbar resource="tickets" :paginator="$tickets" placeholder="Search tickets, users or orders..." />

    <x-admin.bulk-table resource="tickets">
    <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-secondary-text">
                <thead class="text-xs text-primary-text uppercase bg-gray-50 border-b border-border">
                    <tr>
                        <x-admin.bulk-check-all />
                        <th scope="col" class="px-6 py-4">ID</th>
                        <th scope="col" class="px-6 py-4">Subject</th>
                        <th scope="col" class="px-6 py-4">User</th>
                        <th scope="col" class="px-6 py-4">Status</th>
                        <th scope="col" class="px-6 py-4">Priority</th>
                        <th scope="col" class="px-6 py-4">Last Updated</th>
                        <th scope="col" class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                        <tr class="bg-white border-b border-border hover:bg-gray-50 transition">
                            <x-admin.bulk-check :id="$ticket->id" />
                            <td class="px-6 py-4 font-medium text-primary-text">
                                #{{ $ticket->id }}
                            </td>
                            <td class="px-6 py-4 font-medium text-primary-text">
                                {{ Str::limit($ticket->subject, 40) }}
                                @if($ticket->order_id)
                                    <div class="text-xs text-secondary-text mt-0.5">Order #{{ $ticket->order_id }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                {{ $ticket->user->name ?? 'Unknown User' }}
                            </td>
                            <td class="px-6 py-4">
                                @if($ticket->status === 'open')
                                    <span class="bg-warning/10 text-warning px-2.5 py-0.5 rounded-full text-xs font-medium border border-warning/20">Open</span>
                                @elseif($ticket->status === 'in_progress')
                                    <span class="bg-primary/10 text-primary px-2.5 py-0.5 rounded-full text-xs font-medium border border-primary/20">In Progress</span>
                                @elseif($ticket->status === 'resolved')
                                    <span class="bg-success/10 text-success px-2.5 py-0.5 rounded-full text-xs font-medium border border-success/20">Resolved</span>
                                @else
                                    <span class="bg-secondary-text/10 text-secondary-text px-2.5 py-0.5 rounded-full text-xs font-medium border border-border">Closed</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($ticket->priority === 'high')
                                    <span class="text-danger font-medium"><svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>High</span>
                                @elseif($ticket->priority === 'normal')
                                    <span class="text-secondary-text">Normal</span>
                                @else
                                    <span class="text-secondary-text text-xs">Low</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                {{ $ticket->updated_at->diffForHumans() }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.tickets.show', $ticket) }}" class="text-primary hover:text-primary-hover font-medium">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-secondary-text">
                                No support tickets found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($tickets->hasPages())
            <div class="px-6 py-4 border-t border-border">
                {{ $tickets->links() }}
            </div>
        @endif
    </div>
    </x-admin.bulk-table>
</x-app-layout>
