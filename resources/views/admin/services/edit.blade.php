<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <a href="{{ route('admin.services.index') }}" class="text-secondary-text hover:text-primary transition mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
                {{ __('Edit Service') }}: <span class="text-secondary-text font-normal">{{ Str::limit($service->title, 40) }}</span>
            </h2>
        </div>
    </x-slot>

    <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden max-w-5xl">
        <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Title -->
                <div class="md:col-span-2">
                    <x-input-label for="title" :value="__('Service Title')" />
                    <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title', $service->title)" required autofocus />
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>

                <x-admin.select-with-create
                    label="Category"
                    name="category_id"
                    id="category_id"
                    create-type="category"
                    :options="$categories"
                    :selected="old('category_id', $service->category_id)"
                    :required="true"
                    placeholder="Select Category"
                />

                <x-admin.select-with-create
                    label="Country (Optional for Global)"
                    name="country_id"
                    id="country_id"
                    create-type="country"
                    :options="$countries"
                    :selected="old('country_id', $service->country_id)"
                    empty-label="Global / Any Country"
                />

                <div>
                    <x-input-label for="seller_id" :value="__('Seller')" />
                    <select id="seller_id" name="seller_id" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm text-primary-text">
                        <option value="">Platform / default admin</option>
                        @foreach($sellers ?? [] as $seller)
                            <option value="{{ $seller->id }}" @selected(old('seller_id', $service->seller_id) == $seller->id)>{{ $seller->name }} ({{ $seller->role }})</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('seller_id')" class="mt-2" />
                </div>

                <!-- Price Type -->
                <div>
                    <x-input-label for="price_type" :value="__('Pricing Type')" />
                    <select id="price_type" name="price_type" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm text-primary-text" required>
                        <option value="fixed" {{ old('price_type', $service->price_type) == 'fixed' ? 'selected' : '' }}>Fixed Price</option>
                        <option value="contact" {{ old('price_type', $service->price_type) == 'contact' ? 'selected' : '' }}>Contact for Price</option>
                    </select>
                    <x-input-error :messages="$errors->get('price_type')" class="mt-2" />
                </div>

                <!-- Price -->
                <div>
                    <x-input-label for="price" :value="__('Price ($)')" />
                    <x-text-input id="price" class="block mt-1 w-full" type="number" step="0.01" min="0" name="price" :value="old('price', $service->price)" />
                    <p class="mt-1 text-xs text-secondary-text">Required for Document Services / pay-to-download — buyers pay this amount to unlock the file.</p>
                    <x-input-error :messages="$errors->get('price')" class="mt-2" />
                </div>

                <!-- Delivery Time -->
                <div>
                    <x-input-label for="delivery_time" :value="__('Delivery Time')" />
                    <x-text-input id="delivery_time" class="block mt-1 w-full" type="text" name="delivery_time" :value="old('delivery_time', $service->delivery_time)" required />
                    <x-input-error :messages="$errors->get('delivery_time')" class="mt-2" />
                </div>

                <!-- Status -->
                <div>
                    <x-input-label for="status" :value="__('Status')" />
                    <select id="status" name="status" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm text-primary-text" required>
                        <option value="draft" {{ old('status', $service->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="active" {{ old('status', $service->status) == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="archived" {{ old('status', $service->status) == 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                </div>

                <!-- Featured Image -->
                <div class="md:col-span-2 mt-4">
                    <x-input-label for="featured_image" :value="__('Featured Image')" />
                    @if($service->featured_image)
                        <div class="mb-3">
                            <img src="{{ \App\Support\StoredUpload::publicUrl($service->featured_image) }}" alt="Featured Image" class="h-32 object-cover rounded-lg border border-border">
                        </div>
                    @endif
                    <input class="block w-full mt-1 text-sm text-secondary-text border border-border rounded-lg cursor-pointer bg-gray-50" id="featured_image" name="featured_image" type="file" accept="image/*">
                    <p class="mt-1 text-xs text-secondary-text">Upload to replace current featured image.</p>
                    <x-input-error :messages="$errors->get('featured_image')" class="mt-2" />
                </div>

                <!-- Digital Document (pay-to-download) -->
                <div class="md:col-span-2 rounded-xl border border-border bg-secondary-bg/60 p-4 sm:p-5">
                    <x-input-label for="document_file" :value="__('Downloadable Document')" />
                    <p class="mt-1 mb-3 text-xs text-secondary-text">For Document Services (proof of address packs, etc.). Stored privately — not publicly accessible.</p>

                    @if($service->hasDocument())
                        <div class="mb-3 flex flex-wrap items-center gap-3 rounded-lg border border-border bg-white px-3 py-2.5">
                            <svg class="w-5 h-5 text-primary flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-primary-text truncate">{{ $service->document_original_name ?? 'Attached document' }}</p>
                                <p class="text-xs text-secondary-text">{{ $service->is_digital_download ? 'Pay-to-download enabled' : 'File attached' }}</p>
                            </div>
                            <a href="{{ route('admin.services.document.download', $service) }}" class="text-sm font-medium text-primary hover:text-primary-hover whitespace-nowrap">Download</a>
                        </div>
                        <label for="remove_document" class="inline-flex items-center cursor-pointer mb-3">
                            <input id="remove_document" type="checkbox" class="rounded border-border text-danger shadow-sm focus:ring-danger w-4 h-4" name="remove_document" value="1">
                            <span class="ml-2 text-sm text-danger">{{ __('Remove current document') }}</span>
                        </label>
                    @endif

                    <input class="block w-full text-sm text-secondary-text border border-border rounded-lg cursor-pointer bg-white" id="document_file" name="document_file" type="file" accept=".pdf,.doc,.docx,.zip,.jpg,.jpeg,.png">
                    <p class="mt-1 text-xs text-secondary-text">PDF, DOC, DOCX, ZIP, or image — max 20MB. Upload replaces the current file.</p>
                    <x-input-error :messages="$errors->get('document_file')" class="mt-2" />

                    <label for="is_digital_download" class="inline-flex items-center cursor-pointer mt-3">
                        <input id="is_digital_download" type="checkbox" class="rounded border-border text-primary shadow-sm focus:ring-primary w-5 h-5" name="is_digital_download" value="1" {{ old('is_digital_download', $service->is_digital_download) ? 'checked' : '' }}>
                        <span class="ml-2 text-sm font-medium text-primary-text">{{ __('Mark as pay-to-download digital product') }}</span>
                    </label>
                </div>

                <!-- Gallery Images -->
                <div class="md:col-span-2">
                    <x-input-label for="gallery_images" :value="__('Add Gallery Images')" />
                    <input class="block w-full mt-1 text-sm text-secondary-text border border-border rounded-lg cursor-pointer bg-gray-50" id="gallery_images" name="gallery_images[]" type="file" accept="image/*" multiple>
                    <p class="mt-1 text-xs text-secondary-text">Select up to 12 images at once. New images are appended to the existing gallery.</p>
                    
                    @if($service->galleryImages->count() > 0)
                        <div class="mt-4 grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-6 gap-3">
                            @foreach($service->galleryImages as $image)
                                <div class="relative group">
                                    <img src="{{ \App\Support\StoredUpload::publicUrl($image->image_path) }}" alt="{{ $service->title }} gallery image" class="aspect-square w-full object-cover rounded-lg border border-border">
                                    <button
                                        type="submit"
                                        form="delete-gallery-image-{{ $image->id }}"
                                        class="absolute top-1.5 right-1.5 w-7 h-7 rounded-full bg-danger text-white shadow flex items-center justify-center opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition"
                                        title="Remove image"
                                        aria-label="Remove gallery image"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <x-input-error :messages="$errors->get('gallery_images.*')" class="mt-2" />
                </div>

                <!-- Description -->
                <div class="md:col-span-2 mt-4">
                    <x-input-label for="description" :value="__('Description')" />
                    <textarea id="description" name="description" rows="6" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm" required>{{ old('description', $service->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <!-- Requirements -->
                <div class="md:col-span-2">
                    <x-input-label for="requirements" :value="__('Requirements (Information you need from buyer)')" />
                    <textarea id="requirements" name="requirements" rows="4" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm">{{ old('requirements', $service->requirements) }}</textarea>
                    <x-input-error :messages="$errors->get('requirements')" class="mt-2" />
                </div>

                <div class="md:col-span-2 mt-4 border-t border-border pt-6">
                    <h3 class="font-heading font-semibold text-lg text-primary-text mb-4">Search Engine Preview</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="meta_title" :value="__('SEO Title (optional)')" />
                            <x-text-input id="meta_title" class="block mt-1 w-full" type="text" name="meta_title" :value="old('meta_title', $service->meta_title)" maxlength="60" />
                            <p class="mt-1 text-xs text-secondary-text">Use a unique title without adding the marketplace name.</p>
                            <x-input-error :messages="$errors->get('meta_title')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="meta_description" :value="__('SEO Description (optional)')" />
                            <textarea id="meta_description" name="meta_description" rows="3" maxlength="160" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm">{{ old('meta_description', $service->meta_description) }}</textarea>
                            <x-input-error :messages="$errors->get('meta_description')" class="mt-2" />
                        </div>
                    </div>
                </div>

                <!-- Featured Checkbox -->
                <div class="md:col-span-2 mt-4">
                    <label for="is_featured" class="inline-flex items-center cursor-pointer">
                        <input id="is_featured" type="checkbox" class="rounded border-border text-primary shadow-sm focus:ring-primary w-5 h-5" name="is_featured" value="1" {{ old('is_featured', $service->is_featured) ? 'checked' : '' }}>
                        <span class="ml-2 text-sm font-medium text-primary-text">{{ __('Feature this service on homepage') }}</span>
                    </label>
                    <x-input-error :messages="$errors->get('is_featured')" class="mt-2" />
                </div>
            </div>

            <div class="flex items-center justify-end mt-8 pt-6 border-t border-border">
                <a href="{{ route('admin.services.index') }}" class="text-secondary-text hover:text-primary-text px-4 py-2 font-medium mr-4">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm">
                    Save Changes
                </button>
            </div>
        </form>

        @foreach($service->galleryImages as $image)
            <form
                id="delete-gallery-image-{{ $image->id }}"
                action="{{ route('admin.services.gallery.destroy', [$service, $image]) }}"
                method="POST"
                class="hidden require-confirm"
                data-confirm-title="Remove gallery image?"
                data-confirm-text="This image will be permanently deleted."
                data-confirm-button="Yes, remove"
            >
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    </div>
</x-app-layout>
