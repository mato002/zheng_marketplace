<x-app-layout>
    <x-slot name="header">
        <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
            {{ __('Content Moderation Queue') }}
        </h2>
    </x-slot>

    @if(session('success'))
        <div class="mb-4 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="space-y-8" x-data="{ tab: '{{ request()->has('request_page') ? 'requests' : 'services' }}' }">
        <div class="border-b border-border">
            <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                <button @click="tab = 'services'" 
                        :class="tab === 'services' ? 'border-primary text-primary' : 'border-transparent text-secondary-text hover:text-primary-text hover:border-gray-300'"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition">
                    Pending Services
                    @if($pendingServices->count() > 0)
                        <span class="ml-2 bg-primary/10 text-primary py-0.5 px-2.5 rounded-full text-xs">{{ $pendingServices->total() }}</span>
                    @endif
                </button>
                <button @click="tab = 'requests'" 
                        :class="tab === 'requests' ? 'border-primary text-primary' : 'border-transparent text-secondary-text hover:text-primary-text hover:border-gray-300'"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition">
                    Pending Buy Requests
                    @if($pendingBuyRequests->count() > 0)
                        <span class="ml-2 bg-primary/10 text-primary py-0.5 px-2.5 rounded-full text-xs">{{ $pendingBuyRequests->total() }}</span>
                    @endif
                </button>
            </nav>
        </div>

        <!-- Services Tab -->
        <div x-show="tab === 'services'">
            <x-admin.data-toolbar resource="moderation-services" :paginator="$pendingServices" placeholder="Search pending services..." />
            <x-admin.bulk-table resource="moderation-services">
            <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-secondary-text">
                        <thead class="text-xs text-primary-text uppercase bg-gray-50 border-b border-border">
                            <tr>
                                <x-admin.bulk-check-all />
                                <th scope="col" class="px-6 py-4">Service</th>
                                <th scope="col" class="px-6 py-4">Price</th>
                                <th scope="col" class="px-6 py-4">Date Submitted</th>
                                <th scope="col" class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendingServices as $service)
                                <tr class="bg-white border-b border-border hover:bg-gray-50 transition">
                                    <x-admin.bulk-check :id="$service->id" />
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-primary-text">{{ $service->title }}</div>
                                        <div class="text-xs text-secondary-text mt-1">{{ $service->category->name ?? 'Uncategorized' }}</div>
                                    </td>
                                    <td class="px-6 py-4 font-medium text-primary-text">
                                        ${{ number_format($service->price, 2) }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ $service->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-right flex justify-end gap-2">
                                        <a href="{{ route('admin.services.show', $service) }}" target="_blank" class="px-3 py-1.5 bg-gray-100 text-secondary-text rounded hover:bg-gray-200 transition text-xs font-medium">Review</a>
                                        
                                        <form action="{{ route('admin.moderation.service.approve', $service) }}" method="POST" class="inline require-confirm" data-confirm-title="Approve service?" data-confirm-text="This service will go live on the storefront." data-confirm-button="Yes, approve" data-confirm-icon="question">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 bg-success/10 text-success rounded hover:bg-success hover:text-white transition text-xs font-medium border border-success/20">Approve</button>
                                        </form>
                                        
                                        <form action="{{ route('admin.moderation.service.reject', $service) }}" method="POST" class="inline require-confirm" data-confirm-title="Reject service?" data-confirm-text="This service will be rejected and will not go live." data-confirm-button="Yes, reject">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 bg-danger/10 text-danger rounded hover:bg-danger hover:text-white transition text-xs font-medium border border-danger/20">Reject</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <h3 class="mt-2 text-sm font-medium text-primary-text">No pending services</h3>
                                        <p class="mt-1 text-sm text-secondary-text">All caught up! There are no services waiting for moderation.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($pendingServices->hasPages())
                    <div class="px-6 py-4 border-t border-border">{{ $pendingServices->links() }}</div>
                @endif
            </div>
            </x-admin.bulk-table>
        </div>

        <!-- Buy Requests Tab -->
        <div x-show="tab === 'requests'" style="display: none;">
            <x-admin.data-toolbar resource="moderation-requests" :paginator="$pendingBuyRequests" placeholder="Search pending buy requests..." />
            <x-admin.bulk-table resource="moderation-requests">
            <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-secondary-text">
                        <thead class="text-xs text-primary-text uppercase bg-gray-50 border-b border-border">
                            <tr>
                                <x-admin.bulk-check-all />
                                <th scope="col" class="px-6 py-4">Request</th>
                                <th scope="col" class="px-6 py-4">Budget</th>
                                <th scope="col" class="px-6 py-4">Date Submitted</th>
                                <th scope="col" class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendingBuyRequests as $request)
                                <tr class="bg-white border-b border-border hover:bg-gray-50 transition">
                                    <x-admin.bulk-check :id="$request->id" />
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-primary-text">{{ $request->title }}</div>
                                        <div class="text-xs text-secondary-text mt-1">{{ $request->category->name ?? 'Uncategorized' }}</div>
                                    </td>
                                    <td class="px-6 py-4 font-medium text-primary-text">
                                        {{ $request->budget ?: __('Flexible') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ $request->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-right flex justify-end gap-2">
                                        <a href="{{ route('admin.buy-requests.show', $request) }}" target="_blank" class="px-3 py-1.5 bg-gray-100 text-secondary-text rounded hover:bg-gray-200 transition text-xs font-medium">Review</a>
                                        
                                        <form action="{{ route('admin.moderation.buy-request.approve', $request) }}" method="POST" class="inline require-confirm" data-confirm-title="Approve buy request?" data-confirm-text="This request will go live on the storefront." data-confirm-button="Yes, approve" data-confirm-icon="question">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 bg-success/10 text-success rounded hover:bg-success hover:text-white transition text-xs font-medium border border-success/20">Approve</button>
                                        </form>
                                        
                                        <form action="{{ route('admin.moderation.buy-request.reject', $request) }}" method="POST" class="inline require-confirm" data-confirm-title="Reject buy request?" data-confirm-text="This request will be rejected and will not go live." data-confirm-button="Yes, reject">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 bg-danger/10 text-danger rounded hover:bg-danger hover:text-white transition text-xs font-medium border border-danger/20">Reject</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <h3 class="mt-2 text-sm font-medium text-primary-text">No pending requests</h3>
                                        <p class="mt-1 text-sm text-secondary-text">All caught up! There are no buy requests waiting for moderation.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($pendingBuyRequests->hasPages())
                    <div class="px-6 py-4 border-t border-border">{{ $pendingBuyRequests->links() }}</div>
                @endif
            </div>
            </x-admin.bulk-table>
        </div>
    </div>
</x-app-layout>
