<div class="mb-5 rounded-xl border border-primary/20 bg-primary/5 px-4 py-3 text-sm text-secondary-text">
    <p class="font-semibold text-primary-text">{{ __('Login security') }}</p>
    <p class="mt-1">
        {{ __('Sign-in always requires your password plus a one-time email verification code. This cannot be turned off.') }}
    </p>
</div>

@include('profile.partials.active-sessions')
