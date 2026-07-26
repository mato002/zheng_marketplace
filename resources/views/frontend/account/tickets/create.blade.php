@extends('frontend.account.layout')

@section('title', __('site.account.new_ticket'))

@section('account_breadcrumb')
    <a href="{{ route('account.tickets.index') }}" class="inline-flex items-center text-sm text-secondary-text hover:text-primary transition">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        {{ __('site.account.tickets') }}
    </a>
@endsection

@section('account_title', __('site.account.new_ticket'))

@section('account_content')
<form method="POST" action="{{ route('account.tickets.store') }}" class="bg-white rounded-2xl border border-border p-5 sm:p-6 space-y-5">
    @csrf
    <div>
        <x-input-label for="subject" :value="__('site.account.ticket_subject')" />
        <x-text-input id="subject" name="subject" class="block mt-1 w-full" :value="old('subject')" required />
        <x-input-error :messages="$errors->get('subject')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="order_id" :value="__('site.account.related_order')" />
        <select id="order_id" name="order_id" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm">
            <option value="">{{ __('site.account.no_related_order') }}</option>
            @foreach($orders as $order)
                <option value="{{ $order->id }}" @selected(old('order_id') == $order->id)>{{ $order->order_number }} — {{ $order->created_at->format('Y-m-d') }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <x-input-label for="message" :value="__('site.account.ticket_message')" />
        <textarea id="message" name="message" rows="5" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm" required>{{ old('message') }}</textarea>
        <x-input-error :messages="$errors->get('message')" class="mt-2" />
    </div>
    <div class="flex justify-end gap-3">
        <a href="{{ route('account.tickets.index') }}" class="px-4 py-2.5 rounded-xl border border-border text-sm">{{ __('Cancel') }}</a>
        <button type="submit" class="btn-primary">{{ __('site.account.submit_ticket') }}</button>
    </div>
</form>
@endsection
