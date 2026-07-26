@extends('frontend.account.layout')

@section('title', __('site.account.wishlist'))

@section('account_title', __('site.account.wishlist'))
@section('account_description', __('site.account.wishlist_desc'))

@section('account_content')
@if($items->isEmpty())
    <div class="bg-white rounded-2xl border border-border p-8 text-center text-secondary-text">
        {{ __('site.account.wishlist_empty') }}
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
        @foreach($items as $item)
            @php $service = $item->service; @endphp
            @continue(! $service)
            <div class="bg-white rounded-2xl border border-border overflow-hidden">
                <a href="{{ route('services.show', $service->slug) }}" class="block">
                    <div class="aspect-[16/10] bg-gray-100">
                        @if($service->featured_image)
                            <img src="{{ \App\Support\StoredUpload::publicUrl($service->featured_image) }}" alt="" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div class="p-4">
                        <p class="font-medium text-dark line-clamp-2">{{ $service->title }}</p>
                        <p class="text-sm text-secondary-text mt-1">
                            @if($service->price_type === 'fixed')
                                ${{ number_format((float) $service->price, 2) }}
                            @else
                                {{ __('site.services.contact_for_price') }}
                            @endif
                        </p>
                    </div>
                </a>
                <div class="px-4 pb-4">
                    <form method="POST" action="{{ route('account.wishlist.destroy', $service) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-danger hover:underline">{{ __('site.account.wishlist_remove') }}</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-6">{{ $items->links() }}</div>
@endif
@endsection
