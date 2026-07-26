<section
    x-data="{
        preview: @js($user->avatarUrl()),
        fileName: '',
        removeAvatar: false,
        onFileChange(event) {
            const file = event.target.files?.[0];
            if (!file) return;
            this.removeAvatar = false;
            this.fileName = file.name;
            this.preview = URL.createObjectURL(file);
        },
        clearPhoto() {
            this.removeAvatar = true;
            this.preview = null;
            this.fileName = '';
            this.$refs.avatarInput.value = '';
        }
    }"
>
    <header>
        <h2 class="text-lg font-medium text-primary-text">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-secondary-text">
            {{ __("Update your account's profile information, photo, and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ $profileRoutes['update'] ?? route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6" data-turbo="false">
        @csrf
        @method('patch')
        <input type="hidden" name="remove_avatar" :value="removeAvatar ? 1 : 0">

        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <div class="relative">
                <template x-if="preview">
                    <img :src="preview" alt="{{ $user->name }}" class="w-24 h-24 rounded-full object-cover border border-border shadow-sm">
                </template>
                <template x-if="!preview">
                    <span class="w-24 h-24 rounded-full bg-primary/10 text-primary flex items-center justify-center text-3xl font-bold uppercase border border-border">
                        {{ $user->avatarInitial() }}
                    </span>
                </template>
            </div>

            <div class="min-w-0 flex-1 space-y-2">
                <x-input-label for="avatar" :value="__('Profile picture')" />
                <input
                    x-ref="avatarInput"
                    id="avatar"
                    name="avatar"
                    type="file"
                    accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                    class="block w-full text-sm text-secondary-text border border-border rounded-lg cursor-pointer bg-gray-50 focus:outline-none"
                    x-on:change="onFileChange($event)"
                >
                <p class="text-xs text-secondary-text">JPG, PNG, GIF or WebP. Max 2MB.</p>
                <p x-show="fileName" x-text="fileName" class="text-xs text-primary truncate"></p>
                <button
                    type="button"
                    x-show="preview"
                    x-cloak
                    x-on:click="clearPhoto()"
                    class="text-xs font-medium text-danger hover:underline"
                >
                    {{ __('Remove photo') }}
                </button>
                <x-input-error class="mt-1" :messages="$errors->get('avatar')" />
            </div>
        </div>

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-primary-text">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-secondary-text hover:text-primary-text rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-success">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div>
            <x-input-label for="phone" :value="__('Phone (optional)')" />
            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $user->phone)" autocomplete="tel" placeholder="+1234567890" />
            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-success"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
