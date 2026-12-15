@extends('frontend.account.layout')

@section('title', 'Become a seller')
@section('account_title', 'Become a seller')
@section('account_description', 'Tell us about your business. An admin must approve your application before seller tools are enabled.')

@section('account_content')
<div class="max-w-3xl rounded-2xl border border-border bg-white p-5 sm:p-8">
    @if(session('success'))<div class="mb-5 rounded-lg border border-success/20 bg-success/10 px-4 py-3 text-sm text-success">{{ session('success') }}</div>@endif
    @if($application)
        <div class="mb-6 rounded-xl border border-primary/20 bg-primary/5 p-4 text-sm">
            <p class="font-semibold text-dark">Application status: <span class="capitalize">{{ $application->status }}</span></p>
            @if($application->review_note)<p class="mt-2 text-secondary-text">Admin note: {{ $application->review_note }}</p>@endif
        </div>
    @endif
    @if($application?->status !== 'approved')
        <form method="POST" action="{{ route('seller.application.store') }}" class="space-y-5">
            @csrf
            <div><label for="business_name" class="mb-1 block text-sm font-medium">Business name (optional)</label><input id="business_name" name="business_name" value="{{ old('business_name', $application?->business_name) }}" maxlength="255" class="form-input w-full">@error('business_name')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror</div>
            <div><label for="contact_phone" class="mb-1 block text-sm font-medium">Contact phone (optional)</label><input id="contact_phone" name="contact_phone" value="{{ old('contact_phone', $application?->contact_phone) }}" maxlength="80" class="form-input w-full">@error('contact_phone')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror</div>
            <div><label for="about" class="mb-1 block text-sm font-medium">What will you sell?</label><textarea id="about" name="about" rows="6" maxlength="5000" required class="form-textarea w-full">{{ old('about', $application?->about) }}</textarea>@error('about')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror</div>
            <button class="btn-primary">{{ $application ? 'Update application' : 'Apply to sell' }}</button>
        </form>
    @else
        <a href="{{ route('seller.dashboard') }}" class="btn-primary inline-flex">Open seller dashboard</a>
    @endif
</div>
@endsection
