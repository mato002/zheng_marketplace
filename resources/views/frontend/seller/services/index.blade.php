@extends('layouts.public')

@section('title', __('site.seller.my_services'))
@section('robots', 'noindex, nofollow')

@section('content')
<div class="bg-white border-b border-border py-6 sm:py-8">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark">{{ __('site.seller.my_services') }}</h1>
    </div>
</div>

<div class="py-8 sm:py-12 bg-secondary-bg flex-grow">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
            @include('frontend.seller.partials.sidebar')

            <div class="flex-1 min-w-0">
                <div class="bg-white rounded-2xl border border-border overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 border-b border-border text-left text-xs uppercase text-secondary-text">
                                <tr>
                                    <th class="px-5 py-3">{{ __('site.common.order') }}</th>
                                    <th class="px-5 py-3">{{ __('site.filters.category') }}</th>
                                    <th class="px-5 py-3">{{ __('site.common.price') }}</th>
                                    <th class="px-5 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border">
                                @forelse($services as $service)
                                    <tr>
                                        <td class="px-5 py-4">
                                            <a href="{{ route('services.show', $service->slug) }}" class="font-medium text-primary hover:underline">{{ $service->title }}</a>
                                        </td>
                                        <td class="px-5 py-4 text-secondary-text">{{ $service->category?->name ?? '—' }}</td>
                                        <td class="px-5 py-4">
                                            @if($service->price_type === 'fixed')
                                                ${{ number_format((float) $service->price, 2) }}
                                            @else
                                                {{ __('site.services.contact_for_price') }}
                                            @endif
                                        </td>
                                        <td class="px-5 py-4 capitalize">{{ $service->status }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-5 py-10 text-center text-secondary-text">{{ __('site.seller.no_services') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($services->hasPages())
                        <div class="px-5 py-4 border-t border-border">{{ $services->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
