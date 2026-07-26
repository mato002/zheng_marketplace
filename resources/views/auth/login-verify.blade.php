<x-guest-layout>
    <div class="mb-5">
        <h1 class="text-xl font-heading font-bold text-gray-900 dark:text-gray-100">Verify your login</h1>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
            We sent a {{ $expiresInMinutes }}-minute code to
            <span class="font-medium text-gray-900 dark:text-gray-100">{{ $maskedEmail }}</span>.
            Enter it below to finish signing in.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login.verify.store') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="code" :value="__('Verification code')" />
            <x-text-input
                id="code"
                class="block mt-1 w-full text-center tracking-[0.35em] text-lg font-semibold"
                type="text"
                name="code"
                inputmode="numeric"
                autocomplete="one-time-code"
                maxlength="6"
                pattern="[0-9]*"
                required
                autofocus
                placeholder="••••••"
            />
            <x-input-error :messages="$errors->get('code')" class="mt-2" />
        </div>

        <x-primary-button class="w-full justify-center">
            {{ __('Confirm & sign in') }}
        </x-primary-button>
    </form>

    <div class="mt-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-sm">
        <form method="POST" action="{{ route('login.verify.resend') }}">
            @csrf
            <button type="submit" class="underline text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                Resend code
            </button>
        </form>

        <form method="POST" action="{{ route('login.verify.cancel') }}">
            @csrf
            <button type="submit" class="underline text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                Use a different account
            </button>
        </form>
    </div>
</x-guest-layout>
