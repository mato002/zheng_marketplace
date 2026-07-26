@php
    $slide = $heroSlide ?? null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="md:col-span-2">
        <x-input-label for="title" :value="__('Main Title')" />
        <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title', $slide?->title)" required autofocus />
        <p class="mt-1 text-xs text-secondary-text">The white portion of the hero heading.</p>
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <div class="md:col-span-2">
        <x-input-label for="highlighted_text" :value="__('Highlighted Title')" />
        <x-text-input id="highlighted_text" class="block mt-1 w-full" type="text" name="highlighted_text" :value="old('highlighted_text', $slide?->highlighted_text)" />
        <p class="mt-1 text-xs text-secondary-text">Displayed in orange below the main title.</p>
        <x-input-error :messages="$errors->get('highlighted_text')" class="mt-2" />
    </div>

    <div class="md:col-span-2">
        <x-input-label for="description" :value="__('Description')" />
        <textarea id="description" name="description" rows="4" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm">{{ old('description', $slide?->description) }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    @if($slide?->imageUrl())
        <div class="md:col-span-2">
            <x-input-label :value="__('Current Background')" />
            <img src="{{ $slide->imageUrl() }}" alt="" class="mt-2 w-full max-w-2xl h-56 object-cover rounded-xl border border-border">
        </div>
    @endif

    <div class="md:col-span-2">
        <x-input-label for="image" :value="$slide?->imageUrl() ? __('Replace Background Image') : __('Background Image')" />
        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/gif,image/webp" class="block w-full mt-1 text-sm text-secondary-text border border-border rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
        <p class="mt-1 text-xs text-secondary-text">Recommended: 1920×900 or wider, maximum 5 MB. Uploading a file replaces the external URL.</p>
        <x-input-error :messages="$errors->get('image')" class="mt-2" />
    </div>

    <div class="md:col-span-2">
        <div class="flex items-center gap-3">
            <div class="h-px bg-border flex-1"></div>
            <span class="text-xs uppercase tracking-wide text-secondary-text">or use an image URL</span>
            <div class="h-px bg-border flex-1"></div>
        </div>
        <x-input-label for="image_url" :value="__('External Image URL')" class="mt-4" />
        <x-text-input id="image_url" class="block mt-1 w-full" type="url" name="image_url" :value="old('image_url', $slide?->image_url)" placeholder="https://example.com/hero-image.jpg" />
        <x-input-error :messages="$errors->get('image_url')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="sort_order" :value="__('Display Order')" />
        <x-text-input id="sort_order" class="block mt-1 w-full" type="number" min="0" name="sort_order" :value="old('sort_order', $slide?->sort_order ?? $nextSortOrder ?? 1)" required />
        <p class="mt-1 text-xs text-secondary-text">Lower numbers appear first.</p>
        <x-input-error :messages="$errors->get('sort_order')" class="mt-2" />
    </div>

    <div class="flex items-center">
        <label for="is_active" class="inline-flex items-center cursor-pointer mt-6">
            <input id="is_active" type="checkbox" class="rounded border-border text-primary shadow-sm focus:ring-primary w-5 h-5" name="is_active" value="1" {{ old('is_active', $slide?->is_active ?? true) ? 'checked' : '' }}>
            <span class="ml-2 text-sm font-medium text-primary-text">{{ __('Visible on homepage') }}</span>
        </label>
    </div>
</div>
