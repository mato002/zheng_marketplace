<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <a href="{{ route('admin.services.index') }}" class="text-secondary-text hover:text-primary transition mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
                {{ __('Create Service') }}
            </h2>
        </div>
    </x-slot>

    <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden max-w-5xl">
        <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Title -->
                <div class="md:col-span-2">
                    <x-input-label for="title" :value="__('Service Title')" />
                    <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title')" required autofocus />
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>

                <x-admin.select-with-create
                    label="Category"
                    name="category_id"
                    id="category_id"
                    create-type="category"
                    :options="$categories"
                    :selected="old('category_id')"
                    :required="true"
                    placeholder="Select Category"
                />

                <x-admin.select-with-create
                    label="Country (Optional for Global)"
                    name="country_id"
                    id="country_id"
                    create-type="country"
                    :options="$countries"
                    :selected="old('country_id')"
                    empty-label="Global / Any Country"
                />

                <div>
                    <x-input-label for="seller_id" :value="__('Seller')" />
                    <select id="seller_id" name="seller_id" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm text-primary-text">
                        <option value="">Platform / default admin</option>
                        @foreach($sellers ?? [] as $seller)
                            <option value="{{ $seller->id }}" @selected(old('seller_id') == $seller->id)>{{ $seller->name }} ({{ $seller->role }})</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('seller_id')" class="mt-2" />
                </div>

                <!-- Price Type -->
                <div>
                    <x-input-label for="price_type" :value="__('Pricing Type')" />
                    <select id="price_type" name="price_type" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm text-primary-text" required>
                        <option value="fixed" {{ old('price_type') == 'fixed' ? 'selected' : '' }}>Fixed Price</option>
                        <option value="contact" {{ old('price_type') == 'contact' ? 'selected' : '' }}>Contact for Price</option>
                    </select>
                    <x-input-error :messages="$errors->get('price_type')" class="mt-2" />
                </div>

                <!-- Price -->
                <div>
                    <x-input-label for="price" :value="__('Price ($)')" />
                    <x-text-input id="price" class="block mt-1 w-full" type="number" step="0.01" min="0" name="price" :value="old('price')" />
                    <p class="mt-1 text-xs text-secondary-text">Required for Document Services / pay-to-download — buyers pay this amount to unlock the file.</p>
                    <x-input-error :messages="$errors->get('price')" class="mt-2" />
                </div>

                <!-- Delivery Time -->
                <div>
                    <x-input-label for="delivery_time" :value="__('Delivery Time')" />
                    <x-text-input id="delivery_time" class="block mt-1 w-full" type="text" name="delivery_time" :value="old('delivery_time')" placeholder="e.g. 30 Minutes, 24 Hours, 3 Days" required />
                    <x-input-error :messages="$errors->get('delivery_time')" class="mt-2" />
                </div>

                <!-- Status -->
                <div>
                    <x-input-label for="status" :value="__('Status')" />
                    <select id="status" name="status" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm text-primary-text" required>
                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                </div>

                <!-- Featured Image -->
                <div class="md:col-span-2 mt-4">
                    <x-input-label for="featured_image" :value="__('Featured Image (Required)')" />
                    <input class="block w-full mt-1 text-sm text-secondary-text border border-border rounded-lg cursor-pointer bg-gray-50 focus:outline-none" id="featured_image" name="featured_image" type="file" accept="image/*" required>
                    <x-input-error :messages="$errors->get('featured_image')" class="mt-2" />
                </div>

                <!-- Digital Document (pay-to-download) -->
                <div class="md:col-span-2 rounded-xl border border-border bg-secondary-bg/60 p-4 sm:p-5">
                    <x-input-label for="document_file" :value="__('Downloadable Document (Optional)')" />
                    <p class="mt-1 mb-3 text-xs text-secondary-text">For Document Services (proof of address, packs, etc.). File is stored privately and only delivered after payment.</p>
                    <input class="block w-full text-sm text-secondary-text border border-border rounded-lg cursor-pointer bg-white focus:outline-none" id="document_file" name="document_file" type="file" accept=".pdf,.doc,.docx,.zip,.jpg,.jpeg,.png">
                    <x-input-error :messages="$errors->get('document_file')" class="mt-2" />
                    <label for="is_digital_download" class="inline-flex items-center cursor-pointer mt-3">
                        <input id="is_digital_download" type="checkbox" class="rounded border-border text-primary shadow-sm focus:ring-primary w-5 h-5" name="is_digital_download" value="1" {{ old('is_digital_download') ? 'checked' : '' }}>
                        <span class="ml-2 text-sm font-medium text-primary-text">{{ __('Mark as pay-to-download digital product') }}</span>
                    </label>
                    <p class="mt-1 text-xs text-secondary-text">Uploading a file auto-enables this. Buyers see “Pay to unlock download” and get the file after payment.</p>
                </div>

                <!-- Gallery Images -->
                <div class="md:col-span-2">
                    <x-input-label for="gallery_images" :value="__('Gallery Images (Optional, Multiple)')" />
                    <input class="block w-full mt-1 text-sm text-secondary-text border border-border rounded-lg cursor-pointer bg-gray-50 focus:outline-none" id="gallery_images" name="gallery_images[]" type="file" accept="image/*" multiple>
                    <p class="mt-1 text-xs text-secondary-text">Select up to 12 images. They will appear in a responsive storefront gallery.</p>
                    <x-input-error :messages="$errors->get('gallery_images.*')" class="mt-2" />
                </div>

                <!-- Description -->
                <div class="md:col-span-2 mt-4">
                    <x-input-label for="description" :value="__('Description')" />
                    <textarea id="description" name="description" rows="6" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm" required>{{ old('description') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <!-- Requirements -->
                <div class="md:col-span-2">
                    <x-input-label for="requirements" :value="__('Requirements (Information you need from buyer)')" />
                    <textarea id="requirements" name="requirements" rows="4" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm">{{ old('requirements') }}</textarea>
                    <x-input-error :messages="$errors->get('requirements')" class="mt-2" />
                </div>

                <div class="md:col-span-2 mt-4 border-t border-border pt-6">
                    <h3 class="font-heading font-semibold text-lg text-primary-text mb-4">Search Engine Preview</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="meta_title" :value="__('SEO Title (optional)')" />
                            <x-text-input id="meta_title" class="block mt-1 w-full" type="text" name="meta_title" :value="old('meta_title')" maxlength="60" />
                            <p class="mt-1 text-xs text-secondary-text">Use a unique title without adding the marketplace name.</p>
                            <x-input-error :messages="$errors->get('meta_title')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="meta_description" :value="__('SEO Description (optional)')" />
                            <textarea id="meta_description" name="meta_description" rows="3" maxlength="160" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm">{{ old('meta_description') }}</textarea>
                            <x-input-error :messages="$errors->get('meta_description')" class="mt-2" />
                        </div>
                    </div>
                </div>

                <!-- Featured Checkbox -->
                <div class="md:col-span-2 mt-4">
                    <label for="is_featured" class="inline-flex items-center cursor-pointer">
                        <input id="is_featured" type="checkbox" class="rounded border-border text-primary shadow-sm focus:ring-primary w-5 h-5" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                        <span class="ml-2 text-sm font-medium text-primary-text">{{ __('Feature this service on homepage') }}</span>
                    </label>
                    <x-input-error :messages="$errors->get('is_featured')" class="mt-2" />
                </div>
            </div>

            <div class="flex items-center justify-end mt-8 pt-6 border-t border-border">
                <a href="{{ route('admin.services.index') }}" class="text-secondary-text hover:text-primary-text px-4 py-2 font-medium mr-4">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm">
                    Create Service
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
