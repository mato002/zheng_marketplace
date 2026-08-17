<x-app-layout>
    <x-slot name="header">
        <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
            {{ __('Leads & Contact Inquiries') }}
        </h2>
    </x-slot>

    @if(session('success'))
        <div class="mb-4 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <x-admin.data-toolbar resource="leads" :paginator="$leads" placeholder="Search leads, contacts or messages..." />

    <x-admin.bulk-table resource="leads">
    <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-secondary-text">
                <thead class="text-xs text-primary-text uppercase bg-gray-50 border-b border-border">
                    <tr>
                        <x-admin.bulk-check-all />
                        <th scope="col" class="px-6 py-4">Date</th>
                        <th scope="col" class="px-6 py-4">Name</th>
                        <th scope="col" class="px-6 py-4">Contact</th>
                        <th scope="col" class="px-6 py-4">Regarding</th>
                        <th scope="col" class="px-6 py-4">Status</th>
                        <th scope="col" class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leads as $lead)
                        <tr class="bg-white border-b border-border hover:bg-gray-50 transition {{ $lead->status === 'new' ? 'bg-primary/5' : '' }}">
                            <x-admin.bulk-check :id="$lead->id" />
                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ $lead->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 font-medium text-primary-text">
                                {{ $lead->name }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="capitalize font-medium text-dark">{{ $lead->contact_method }}</span>
                                <div class="text-xs">{{ $lead->contact_details }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if($lead->service_id)
                                    Service: {{ Str::limit($lead->service->title ?? 'Unknown', 20) }}
                                @elseif($lead->buy_request_id)
                                    Buy Request: {{ Str::limit($lead->buyRequest->title ?? 'Unknown', 20) }}
                                @else
                                    General Inquiry
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($lead->status === 'new')
                                    <span class="bg-primary/10 text-primary px-2.5 py-0.5 rounded-full text-xs font-bold border border-primary/20">New</span>
                                @elseif($lead->status === 'contacted')
                                    <span class="bg-success/10 text-success px-2.5 py-0.5 rounded-full text-xs font-medium border border-success/20">Contacted</span>
                                @elseif($lead->status === 'closed')
                                    <span class="bg-gray-100 text-gray-600 px-2.5 py-0.5 rounded-full text-xs font-medium border border-border">Closed</span>
                                @elseif($lead->status === 'spam')
                                    <span class="bg-danger/10 text-danger px-2.5 py-0.5 rounded-full text-xs font-medium border border-danger/20">Spam</span>
                                @else
                                    <span class="bg-gray-100 text-gray-600 px-2.5 py-0.5 rounded-full text-xs font-medium border border-border capitalize">{{ $lead->status }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end space-x-2">
                                    <a href="{{ route('admin.leads.show', $lead) }}" class="text-primary hover:text-primary-hover p-2 hover:bg-primary/10 rounded-lg transition font-medium">
                                        View Details
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-secondary-text">
                                No leads found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($leads->hasPages())
            <div class="px-6 py-4 border-t border-border">
                {{ $leads->links() }}
            </div>
        @endif
    </div>
    </x-admin.bulk-table>
</x-app-layout>
