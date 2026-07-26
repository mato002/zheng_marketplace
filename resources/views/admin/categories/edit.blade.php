<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <a href="{{ route('admin.categories.index') }}" class="text-secondary-text hover:text-primary transition mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
                {{ __('Edit Category') }}: <span class="text-secondary-text font-normal">{{ $category->name }}</span>
            </h2>
        </div>
    </x-slot>

    <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden max-w-4xl">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <!-- Name -->
                <div>
                    <x-input-label for="name" :value="__('Name')" />
                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $category->name)" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- Image -->
                <div>
                    <x-input-label for="image" :value="__('Category Image')" />
                    @if($categoryImageUrl = \App\Support\StoredUpload::publicUrl($category->image))
                        <div class="mb-3">
                            <img src="{{ $categoryImageUrl }}" alt="{{ $category->name }}" class="w-24 h-24 object-cover rounded-lg border border-border">
                        </div>
                    @endif
                    <input class="block w-full mt-1 text-sm text-secondary-text border border-border rounded-lg cursor-pointer bg-gray-50 focus:outline-none" id="image" name="image" type="file" accept="image/*">
                    <p class="mt-1 text-xs text-secondary-text">Upload to replace current image. PNG, JPG, GIF up to 2MB.</p>
                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                </div>

                <!-- Description -->
                <div>
                    <x-input-label for="description" :value="__('Description')" />
                    <textarea id="description" name="description" rows="4" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm">{{ old('description', $category->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <!-- Meta Title -->
                <div>
                    <x-input-label for="meta_title" :value="__('SEO Meta Title')" />
                    <x-text-input id="meta_title" class="block mt-1 w-full" type="text" name="meta_title" :value="old('meta_title', $category->meta_title)" />
                    <x-input-error :messages="$errors->get('meta_title')" class="mt-2" />
                </div>

                <!-- Meta Description -->
                <div>
                    <x-input-label for="meta_description" :value="__('SEO Meta Description')" />
                    <textarea id="meta_description" name="meta_description" rows="3" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm">{{ old('meta_description', $category->meta_description) }}</textarea>
                    <x-input-error :messages="$errors->get('meta_description')" class="mt-2" />
                </div>

                <!-- Active Status -->
                <div class="block mt-4">
                    <label for="is_active" class="inline-flex items-center cursor-pointer">
                        <input id="is_active" type="checkbox" class="rounded border-border text-primary shadow-sm focus:ring-primary w-5 h-5" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-primary-text">{{ __('Active (Visible to public)') }}</span>
                    </label>
                    <x-input-error :messages="$errors->get('is_active')" class="mt-2" />
                </div>
            </div>

            <div class="flex items-center justify-end mt-8 pt-6 border-t border-border">
                <a href="{{ route('admin.categories.index') }}" class="text-secondary-text hover:text-primary-text px-4 py-2 font-medium mr-4">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
