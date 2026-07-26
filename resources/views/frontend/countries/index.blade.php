@extends('layouts.public')

@section('title', __('site.countries.title'))
@section('meta_description', __('site.countries.page_desc'))

@section('content')
<div class="bg-white border-b border-border py-12">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-heading font-bold text-dark mb-4">{{ __('site.countries.title') }}</h1>
        <p class="text-secondary-text max-w-3xl">{{ __('site.countries.page_desc') }}</p>
    </div>
</div>

<div class="py-12 bg-secondary-bg">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6" data-reveal-stagger>
            @forelse($countries as $country)
                <a href="{{ route('countries.show', strtolower($country->iso_code)) }}" class="group block bg-white border border-border rounded-xl p-4 flex items-center hover:shadow-md hover:border-primary/30 transition duration-300">
                    <img src="https://flagcdn.com/w80/{{ strtolower($country->iso_code) }}.png" 
                         alt="{{ $country->name }}" 
                         class="w-10 h-7 object-cover rounded shadow-sm mr-3 border border-border">
                    <h3 class="font-medium text-primary-text group-hover:text-primary transition truncate">{{ $country->name }}</h3>
                </a>
            @empty
                <div class="col-span-full py-12 text-center text-secondary-text">
                    {{ __('site.countries.empty') }}
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
