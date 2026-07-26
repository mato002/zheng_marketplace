<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center">
                <a href="{{ route('admin.pages.index') }}" class="text-secondary-text hover:text-primary transition mr-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
                    {{ __('Edit Page') }}
                </h2>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.pages.show', $page) }}" class="px-3 py-2 text-sm font-medium text-secondary-text hover:text-primary border border-border rounded-lg hover:bg-gray-50 transition">Preview</a>
                <a href="{{ $page->publicUrl() }}" target="_blank" class="px-3 py-2 text-sm font-medium text-primary hover:bg-primary/10 border border-primary/20 rounded-lg transition flex items-center gap-1">
                    View on site
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden max-w-4xl">
        <form action="{{ route('admin.pages.update', $page) }}" method="POST" class="p-6 sm:p-8">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <div>
                    <x-input-label for="title" :value="__('Page Title')" />
                    <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title', $page->title)" required autofocus />
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="slug" :value="__('URL Slug')" />
                    <x-text-input id="slug" class="block mt-1 w-full" type="text" name="slug" :value="old('slug', $page->slug)" />
                    <p class="mt-1 text-xs text-secondary-text">Public URL: /p/{{ $page->slug }}</p>
                    <x-input-error :messages="$errors->get('slug')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="content" :value="__('Page Content')" />
                    <textarea id="content" name="content" rows="16" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm font-mono text-sm" required>{{ old('content', $page->content) }}</textarea>
                    <p class="mt-1 text-xs text-secondary-text">Markdown and HTML are supported.</p>
                    <x-input-error :messages="$errors->get('content')" class="mt-2" />
                </div>

                <div>
                    <label for="is_active" class="inline-flex items-center cursor-pointer">
                        <input id="is_active" type="checkbox" class="rounded border-border text-primary shadow-sm focus:ring-primary w-5 h-5" name="is_active" value="1" {{ old('is_active', $page->is_active) ? 'checked' : '' }}>
                        <span class="ml-2 text-sm font-medium text-primary-text">{{ __('Published (visible to public)') }}</span>
                    </label>
                    <x-input-error :messages="$errors->get('is_active')" class="mt-2" />
                </div>
            </div>

            <div class="flex items-center justify-end mt-8 pt-6 border-t border-border">
                <a href="{{ route('admin.pages.index') }}" class="text-secondary-text hover:text-primary-text px-4 py-2 font-medium mr-4">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
