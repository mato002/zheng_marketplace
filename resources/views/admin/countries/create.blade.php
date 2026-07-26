<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <a href="{{ route('admin.countries.index') }}" class="text-secondary-text hover:text-primary transition mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
                {{ __('Create Country') }}
            </h2>
        </div>
    </x-slot>

    <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden max-w-4xl">
        <form action="{{ route('admin.countries.store') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8">
            @csrf

            <div class="space-y-6">
                <x-admin.country-picker
                    :catalog-url="route('admin.countries.catalog')"
                    name-input-id="name"
                    iso-input-id="iso_code"
                />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                <x-input-error :messages="$errors->get('iso_code')" class="mt-2" />

                <!-- Flag -->
                <div>
                    <x-input-label for="flag" :value="__('Custom flag image (optional)')" />
                    <input class="block w-full mt-1 text-sm text-secondary-text border border-border rounded-lg cursor-pointer bg-gray-50 focus:outline-none" id="flag" name="flag" type="file" accept="image/*">
                    <p class="mt-1 text-xs text-secondary-text">Leave empty to use the automatic flag from the catalog.</p>
                    <x-input-error :messages="$errors->get('flag')" class="mt-2" />
                </div>

                <!-- Active Status -->
                <div class="block mt-4">
                    <label for="is_active" class="inline-flex items-center cursor-pointer">
                        <input id="is_active" type="checkbox" class="rounded border-border text-primary shadow-sm focus:ring-primary w-5 h-5" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-primary-text">{{ __('Active (Visible to public)') }}</span>
                    </label>
                    <x-input-error :messages="$errors->get('is_active')" class="mt-2" />
                </div>
            </div>

            <div class="flex items-center justify-end mt-8 pt-6 border-t border-border">
                <a href="{{ route('admin.countries.index') }}" class="text-secondary-text hover:text-primary-text px-4 py-2 font-medium mr-4">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm">
                    Create Country
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
