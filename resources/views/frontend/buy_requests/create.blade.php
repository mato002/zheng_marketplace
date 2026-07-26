@extends('layouts.public')

@section('title', __('site.buy_requests.create_title'))
@section('robots', 'noindex, nofollow')

@section('content')
<div class="bg-white border-b border-border py-6 sm:py-8">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark">{{ __('site.buy_requests.create_title') }}</h1>
        <p class="text-sm text-secondary-text mt-2 max-w-2xl">{{ __('site.buy_requests.create_desc') }}</p>
    </div>
</div>

<div class="py-8 sm:py-12 bg-secondary-bg flex-grow">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('buy-requests.store') }}" class="bg-white rounded-2xl border border-border p-5 sm:p-8 space-y-5">
            @csrf
            <div>
                <x-input-label for="title" :value="__('site.buy_requests.field_title')" />
                <x-text-input id="title" name="title" class="block mt-1 w-full" :value="old('title')" required />
                <x-input-error :messages="$errors->get('title')" class="mt-2" />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <x-input-label for="category_id" :value="__('site.filters.category')" />
                    <select id="category_id" name="category_id" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm" required>
                        <option value="">{{ __('site.filters.all_categories') }}</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="country_id" :value="__('site.filters.country_origin')" />
                    <select id="country_id" name="country_id" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm">
                        <option value="">{{ __('site.filters.all_countries') }}</option>
                        @foreach($countries as $country)
                            <option value="{{ $country->id }}" @selected(old('country_id') == $country->id)>{{ $country->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <x-input-label for="budget" :value="__('site.buy_requests.field_budget')" />
                    <x-text-input id="budget" name="budget" class="block mt-1 w-full" :value="old('budget')" />
                </div>
                <div>
                    <x-input-label for="quantity" :value="__('site.buy_requests.field_quantity')" />
                    <x-text-input id="quantity" name="quantity" class="block mt-1 w-full" :value="old('quantity')" />
                </div>
            </div>
            <div>
                <x-input-label for="domain" :value="__('site.buy_requests.field_domain')" />
                <x-text-input id="domain" name="domain" class="block mt-1 w-full" :value="old('domain')" placeholder="binance.com" />
            </div>
            <div>
                <x-input-label for="description" :value="__('site.buy_requests.field_description')" />
                <textarea id="description" name="description" rows="5" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm" required>{{ old('description') }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>
            <div class="flex flex-wrap justify-end gap-3 pt-2">
                <a href="{{ route('buy-requests.index') }}" class="px-4 py-2.5 rounded-xl border border-border text-sm">{{ __('Cancel') }}</a>
                <button type="submit" class="btn-primary">{{ __('site.buy_requests.submit') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
