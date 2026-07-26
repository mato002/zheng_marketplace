<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <a href="{{ route('admin.countries.index') }}" class="text-secondary-text hover:text-primary transition mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
                {{ __('Edit Country') }}: <span class="text-secondary-text font-normal">{{ $country->name }}</span>
            </h2>
        </div>
    </x-slot>

    <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden max-w-4xl">
        <form action="{{ route('admin.countries.update', $country) }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <!-- Name -->
                <div>
                    <x-input-label for="name" :value="__('Country Name')" />
                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $country->name)" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- ISO Code -->
                <div>
                    <x-input-label for="iso_code" :value="__('ISO Code (2 letters)')" />
                    <x-text-input id="iso_code" class="block mt-1 w-full uppercase" type="text" name="iso_code" :value="old('iso_code', $country->iso_code)" required maxlength="2" />
                    <x-input-error :messages="$errors->get('iso_code')" class="mt-2" />
                </div>

                <!-- Flag -->
                <div>
                    <x-input-label for="flag" :value="__('Flag Image')" />
                    @if($country->flag)
                        <div class="mb-3">
                            <img src="{{ $country->flag_url }}" alt="{{ $country->name }}" class="w-16 h-16 object-cover rounded border border-border">
                        </div>
                    @endif
                    <input class="block w-full mt-1 text-sm text-secondary-text border border-border rounded-lg cursor-pointer bg-gray-50 focus:outline-none" id="flag" name="flag" type="file" accept="image/*">
                    <p class="mt-1 text-xs text-secondary-text">Upload to replace current flag. PNG, JPG, GIF up to 2MB.</p>
                    <x-input-error :messages="$errors->get('flag')" class="mt-2" />
                </div>

                <!-- Active Status -->
                <div class="block mt-4">
                    <label for="is_active" class="inline-flex items-center cursor-pointer">
                        <input id="is_active" type="checkbox" class="rounded border-border text-primary shadow-sm focus:ring-primary w-5 h-5" name="is_active" value="1" {{ old('is_active', $country->is_active) ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-primary-text">{{ __('Active (Visible to public)') }}</span>
                    </label>
                    <x-input-error :messages="$errors->get('is_active')" class="mt-2" />
                </div>
            </div>

            <div class="flex items-center justify-end mt-8 pt-6 border-t border-border">
                <a href="{{ route('admin.countries.index') }}" class="text-secondary-text hover:text-primary-text px-4 py-2 font-medium mr-4">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
