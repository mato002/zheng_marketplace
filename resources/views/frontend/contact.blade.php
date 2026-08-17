@extends('layouts.public')

@section('title', __('site.contact.title'))
@section('meta_description', __('site.contact.page_desc'))

@section('content')
<div class="bg-secondary-bg py-16 sm:py-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-12" data-reveal>
            <h1 class="text-4xl font-heading font-bold text-dark mb-4">{{ __('site.contact.page_title') }}</h1>
            <p class="text-lg text-secondary-text">{{ __('site.contact.page_desc') }}</p>
        </div>

        @if(session('success'))
            <div class="mb-8 bg-success/10 border border-success/20 text-success px-6 py-4 rounded-xl text-center font-medium">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-3xl shadow-xl border border-border overflow-hidden" data-reveal="scale">
            <div class="grid grid-cols-1 md:grid-cols-5">
                
                <div class="md:col-span-2 bg-dark text-white p-8 sm:p-10 flex flex-col justify-between">
                    <div>
                        <h3 class="text-2xl font-heading font-bold mb-6">{{ __('site.contact.direct_communication') }}</h3>
                        <p class="text-gray-400 mb-8 leading-relaxed">
                            {{ __('site.contact.direct_communication_desc') }}
                        </p>

                        <x-contact-channels class="grid grid-cols-1 gap-3" />
                    </div>
                </div>

                <div class="md:col-span-3 p-8 sm:p-10">
                    <form action="{{ route('contact.submit') }}" method="POST">
                        @csrf

                        {{-- Honeypot: hidden from humans, bots often fill it --}}
                        <div class="absolute left-[-9999px]" aria-hidden="true">
                            <label for="website">Website</label>
                            <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                        </div>
                        
                        @if(request('service_id'))
                            <input type="hidden" name="service_id" value="{{ request('service_id') }}">
                            <div class="mb-6 p-4 bg-primary/10 border border-primary/20 rounded-lg text-primary-text font-medium text-sm">
                                {{ __('site.contact.inquiring_service') }}
                            </div>
                        @endif

                        @if(request('buy_request_id'))
                            <input type="hidden" name="buy_request_id" value="{{ request('buy_request_id') }}">
                            <div class="mb-6 p-4 bg-success/10 border border-success/20 text-success-text font-medium text-sm">
                                {{ __('site.contact.submitting_offer') }}
                            </div>
                        @endif

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-primary-text mb-2">{{ __('site.contact.your_name') }}</label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" required class="form-input">
                                @error('name') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="email" class="block text-sm font-medium text-primary-text mb-2">{{ __('site.contact.email_address') }}</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" required class="form-input">
                                @error('email') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="contact_method" class="block text-sm font-medium text-primary-text mb-2">{{ __('site.contact.how_reply') }}</label>
                                <select name="contact_method" id="contact_method" required class="form-select">
                                    @foreach(collect(\App\Support\ContactChannels::configured())->where('enabled', true)->unique('platform') as $channel)
                                        <option value="{{ $channel['platform'] }}" {{ old('contact_method') === $channel['platform'] ? 'selected' : '' }}>{{ $channel['label'] }}</option>
                                    @endforeach
                                    <option value="email" {{ old('contact_method') === 'email' ? 'selected' : '' }}>{{ __('site.checkout.email') }}</option>
                                </select>
                                @error('contact_method') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="contact_details" class="block text-sm font-medium text-primary-text mb-2">{{ __('site.contact.username_phone') }}</label>
                                <input type="text" name="contact_details" id="contact_details" value="{{ old('contact_details') }}" required class="form-input" placeholder="{{ __('site.contact.username_placeholder') }}">
                                @error('contact_details') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="mb-8">
                            <label for="message" class="block text-sm font-medium text-primary-text mb-2">{{ __('site.contact.your_message') }}</label>
                            <textarea name="message" id="message" rows="5" required class="form-textarea">{{ old('message') }}</textarea>
                            @error('message') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" class="w-full btn-primary text-lg py-4">
                            {{ __('site.contact.send_message') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
