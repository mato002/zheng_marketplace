@extends('frontend.account.layout')

@section('title', __('Profile'))

@section('account_title', __('Profile'))
@section('account_description', __('site.account.profile_desc'))

@section('account_content')
<div class="space-y-6">
    @if(session('status') === 'profile-updated')
        <div class="bg-success/10 border border-success/20 text-success px-4 py-3 rounded-xl" role="alert">
            {{ __('Your profile has been updated.') }}
        </div>
    @endif

    <div class="p-5 sm:p-6 bg-white border border-border shadow-sm rounded-2xl">
        @include('profile.partials.update-profile-information-form')
    </div>

    <div class="p-5 sm:p-6 bg-white border border-border shadow-sm rounded-2xl">
        @include('profile.partials.security-overview')
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <div class="p-5 sm:p-6 bg-white border border-border shadow-sm rounded-2xl h-fit">
            @include('profile.partials.update-password-form')
        </div>

        <div class="p-5 sm:p-6 bg-white border border-danger/20 shadow-sm rounded-2xl h-fit">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>
@endsection
