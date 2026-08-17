<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
                {{ __('Services') }}
            </h2>
            <button x-data x-on:click.prevent="$dispatch('open-modal', 'create-service')" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm">
                + Add Service
            </button>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="mb-4 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <x-admin.data-toolbar resource="services" :paginator="$services" placeholder="Search services, categories or countries..." />

    <x-admin.bulk-table resource="services">
    <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-secondary-text">
                <thead class="text-xs text-primary-text uppercase bg-gray-50 border-b border-border">
                    <tr>
                        <x-admin.bulk-check-all />
                        <th scope="col" class="px-6 py-4">Image</th>
                        <th scope="col" class="px-6 py-4">Title</th>
                        <th scope="col" class="px-6 py-4">Category</th>
                        <th scope="col" class="px-6 py-4">Price</th>
                        <th scope="col" class="px-6 py-4 text-center">Website</th>
                        <th scope="col" class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $service)
                        <tr class="bg-white border-b border-border hover:bg-gray-50 transition">
                            <x-admin.bulk-check :id="$service->id" />
                            <td class="px-6 py-4">
                                @if($service->featured_image)
                                    <img src="{{ \App\Support\StoredUpload::publicUrl($service->featured_image) }}" alt="{{ $service->title }}" class="w-12 h-12 object-cover rounded-lg shadow-sm border border-border">
                                @else
                                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center border border-border text-secondary-text">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-medium text-primary-text">
                                {{ $service->title }}
                                @if($service->is_featured)
                                    <span class="ml-2 bg-warning/10 text-warning px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wide border border-warning/20">Featured</span>
                                @endif
                                @if($service->hasDocument())
                                    <span class="ml-2 bg-primary/10 text-primary px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wide border border-primary/20">Digital Doc</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                {{ $service->category->name ?? 'N/A' }}
                                <div class="text-xs text-secondary-text mt-0.5">{{ $service->country->name ?? 'Global' }}</div>
                            </td>
                            <td class="px-6 py-4 font-semibold text-primary-text">
                                @if($service->price_type === 'fixed')
                                    ${{ number_format($service->price, 2) }}
                                @else
                                    Contact
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <x-admin.visibility-toggle
                                    :action="route('admin.services.visibility', $service)"
                                    :published="$service->status === 'active'"
                                />
                                @if($service->status === 'draft')
                                    <div class="mt-1 text-[10px] uppercase tracking-wide text-warning">Draft</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end space-x-2">
                                    @if($service->status === 'active')
                                        <a href="{{ route('services.show', $service->slug) }}" target="_blank" class="text-secondary-text hover:text-primary p-2 hover:bg-primary/10 rounded-lg transition" title="View on website">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                        </a>
                                    @endif
                                    <button x-data x-on:click.prevent="$dispatch('open-modal', 'edit-service-{{ $service->id }}')" class="text-primary hover:text-primary-hover p-2 hover:bg-primary/10 rounded-lg transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="inline require-confirm" data-confirm-title="Delete service?" data-confirm-text="This will permanently remove the service listing." data-confirm-button="Yes, delete">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-danger hover:text-red-700 p-2 hover:bg-danger/10 rounded-lg transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-secondary-text">
                                No services found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($services->hasPages())
            <div class="px-6 py-4 border-t border-border">
                {{ $services->links() }}
            </div>
        @endif
    </div>
    </x-admin.bulk-table>

    <!-- Create Modal -->
    <x-modal name="create-service" :show="old('_form_type') === 'create_service'" focusable maxWidth="4xl">
        <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            <input type="hidden" name="_form_type" value="create_service">
            <h2 class="text-lg font-medium text-primary-text mb-4">Create Service</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <x-input-label for="create_title" :value="__('Service Title')" />
                    <x-text-input id="create_title" class="block mt-1 w-full" type="text" name="title" :value="old('title')" required />
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>
                <x-admin.select-with-create
                    label="Category"
                    name="category_id"
                    id="create_category_id"
                    create-type="category"
                    :options="$categories"
                    :selected="old('category_id')"
                    :required="true"
                    placeholder="Select Category"
                />
                <x-admin.select-with-create
                    label="Country (Optional)"
                    name="country_id"
                    id="create_country_id"
                    create-type="country"
                    :options="$countries"
                    :selected="old('country_id')"
                    empty-label="Global / Any Country"
                />
                <div>
                    <x-input-label for="create_price_type" :value="__('Pricing Type')" />
                    <select id="create_price_type" name="price_type" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm text-primary-text" required>
                        <option value="fixed" {{ old('price_type') == 'fixed' ? 'selected' : '' }}>Fixed Price</option>
                        <option value="contact" {{ old('price_type') == 'contact' ? 'selected' : '' }}>Contact for Price</option>
                    </select>
                </div>
                <div>
                    <x-input-label for="create_price" :value="__('Price ($)')" />
                    <x-text-input id="create_price" class="block mt-1 w-full" type="number" step="0.01" min="0" name="price" :value="old('price')" />
                    <p class="mt-1 text-xs text-secondary-text">Required for Document Services — amount buyers pay to unlock download.</p>
                </div>
                <div>
                    <x-input-label for="create_delivery_time" :value="__('Delivery Time')" />
                    <x-text-input id="create_delivery_time" class="block mt-1 w-full" type="text" name="delivery_time" :value="old('delivery_time')" placeholder="e.g. 3 Days" required />
                </div>
                <div>
                    <x-input-label for="create_status" :value="__('Status')" />
                    <select id="create_status" name="status" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm text-primary-text" required>
                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <x-input-label for="create_featured_image" :value="__('Featured Image (Required)')" />
                    <input class="block w-full mt-1 text-sm text-secondary-text border border-border rounded-lg cursor-pointer" id="create_featured_image" name="featured_image" type="file" accept="image/*" required>
                </div>
                <div class="md:col-span-2 rounded-lg border border-border bg-secondary-bg/50 p-3">
                    <x-input-label for="create_document_file" :value="__('Downloadable Document')" />
                    <p class="text-xs text-secondary-text mb-2">Required for Document Services (proof of address, proof of funds, etc.). Private file — unlocks after payment.</p>
                    <input class="block w-full text-sm text-secondary-text border border-border rounded-lg cursor-pointer bg-white" id="create_document_file" name="document_file" type="file" accept=".pdf,.doc,.docx,.zip,.jpg,.jpeg,.png">
                    <label class="inline-flex items-center cursor-pointer mt-2">
                        <input type="checkbox" class="rounded border-border text-primary shadow-sm" name="is_digital_download" value="1" {{ old('is_digital_download') ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-primary-text">Pay-to-download digital product</span>
                    </label>
                </div>
                <div class="md:col-span-2">
                    <x-input-label for="create_gallery_images" :value="__('Gallery Images (Optional)')" />
                    <input class="block w-full mt-1 text-sm text-secondary-text border border-border rounded-lg cursor-pointer" id="create_gallery_images" name="gallery_images[]" type="file" accept="image/*" multiple>
                    <p class="mt-1 text-xs text-secondary-text">Select up to 12 images for the storefront gallery.</p>
                </div>
                <div class="md:col-span-2">
                    <x-input-label for="create_description" :value="__('Description')" />
                    <textarea id="create_description" name="description" rows="3" class="block mt-1 w-full border-border rounded-md shadow-sm" required>{{ old('description') }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <x-input-label for="create_requirements" :value="__('Requirements')" />
                    <textarea id="create_requirements" name="requirements" rows="2" class="block mt-1 w-full border-border rounded-md shadow-sm">{{ old('requirements') }}</textarea>
                </div>
                <div>
                    <x-input-label for="create_meta_title" :value="__('SEO Title (optional)')" />
                    <x-text-input id="create_meta_title" class="block mt-1 w-full" type="text" name="meta_title" :value="old('meta_title')" maxlength="60" />
                </div>
                <div>
                    <x-input-label for="create_meta_description" :value="__('SEO Description (optional)')" />
                    <textarea id="create_meta_description" name="meta_description" rows="2" maxlength="160" class="block mt-1 w-full border-border rounded-md shadow-sm">{{ old('meta_description') }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="rounded border-border text-primary shadow-sm" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-primary-text">{{ __('Feature this service on homepage') }}</span>
                    </label>
                </div>
            </div>
            
            <div class="mt-6 flex justify-end">
                <button type="button" x-on:click="$dispatch('close')" class="text-secondary-text px-4 py-2 mr-2">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg">Create Service</button>
            </div>
        </form>
    </x-modal>

    <!-- Edit Modals -->
    @foreach($services as $service)
        <x-modal name="edit-service-{{ $service->id }}" :show="old('_form_type') === 'edit_service_' . $service->id" focusable maxWidth="4xl">
            <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                @method('PUT')
                <input type="hidden" name="_form_type" value="edit_service_{{ $service->id }}">
                <h2 class="text-lg font-medium text-primary-text mb-4">Edit Service</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <x-input-label for="edit_title_{{ $service->id }}" :value="__('Service Title')" />
                        <x-text-input id="edit_title_{{ $service->id }}" class="block mt-1 w-full" type="text" name="title" :value="old('title', $service->title)" required />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>
                    <x-admin.select-with-create
                        label="Category"
                        name="category_id"
                        :id="'edit_category_id_' . $service->id"
                        create-type="category"
                        :options="$categories"
                        :selected="old('category_id', $service->category_id)"
                        :required="true"
                        placeholder="Select Category"
                    />
                    <x-admin.select-with-create
                        label="Country"
                        name="country_id"
                        :id="'edit_country_id_' . $service->id"
                        create-type="country"
                        :options="$countries"
                        :selected="old('country_id', $service->country_id)"
                        empty-label="Global / Any Country"
                    />
                    <div>
                        <x-input-label for="edit_price_type_{{ $service->id }}" :value="__('Pricing Type')" />
                        <select id="edit_price_type_{{ $service->id }}" name="price_type" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm text-primary-text" required>
                            <option value="fixed" {{ old('price_type', $service->price_type) == 'fixed' ? 'selected' : '' }}>Fixed Price</option>
                            <option value="contact" {{ old('price_type', $service->price_type) == 'contact' ? 'selected' : '' }}>Contact for Price</option>
                        </select>
                    </div>
                    <div>
                        <x-input-label for="edit_price_{{ $service->id }}" :value="__('Price ($)')" />
                        <x-text-input id="edit_price_{{ $service->id }}" class="block mt-1 w-full" type="number" step="0.01" min="0" name="price" :value="old('price', $service->price)" />
                        <p class="mt-1 text-xs text-secondary-text">Required for Document Services — amount buyers pay to unlock download.</p>
                    </div>
                    <div>
                        <x-input-label for="edit_delivery_time_{{ $service->id }}" :value="__('Delivery Time')" />
                        <x-text-input id="edit_delivery_time_{{ $service->id }}" class="block mt-1 w-full" type="text" name="delivery_time" :value="old('delivery_time', $service->delivery_time)" required />
                    </div>
                    <div>
                        <x-input-label for="edit_status_{{ $service->id }}" :value="__('Status')" />
                        <select id="edit_status_{{ $service->id }}" name="status" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm text-primary-text" required>
                            <option value="draft" {{ old('status', $service->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="active" {{ old('status', $service->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="archived" {{ old('status', $service->status) == 'archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <x-input-label for="edit_featured_image_{{ $service->id }}" :value="__('Featured Image')" />
                        @if($service->featured_image)
                            <div class="mb-2"><img src="{{ \App\Support\StoredUpload::publicUrl($service->featured_image) }}" class="h-16 object-cover rounded border"></div>
                        @endif
                        <input class="block w-full mt-1 text-sm text-secondary-text border border-border rounded-lg cursor-pointer" id="edit_featured_image_{{ $service->id }}" name="featured_image" type="file" accept="image/*">
                    </div>
                    <div class="md:col-span-2 rounded-lg border border-border bg-secondary-bg/50 p-3">
                        <x-input-label for="edit_document_file_{{ $service->id }}" :value="__('Downloadable Document')" />
                        @if($service->hasDocument())
                            <p class="text-xs text-secondary-text mb-1 truncate">Current: {{ $service->document_original_name }}</p>
                            <a href="{{ route('admin.services.document.download', $service) }}" class="text-xs text-primary font-medium hover:underline mb-2 inline-block">Download current file</a>
                            <label class="flex items-center gap-2 text-xs text-danger mb-2">
                                <input type="checkbox" name="remove_document" value="1" class="rounded border-border text-danger"> Remove document
                            </label>
                        @endif
                        <input class="block w-full text-sm text-secondary-text border border-border rounded-lg cursor-pointer bg-white" id="edit_document_file_{{ $service->id }}" name="document_file" type="file" accept=".pdf,.doc,.docx,.zip,.jpg,.jpeg,.png">
                        <label class="inline-flex items-center cursor-pointer mt-2">
                            <input type="checkbox" class="rounded border-border text-primary shadow-sm" name="is_digital_download" value="1" {{ old('is_digital_download', $service->is_digital_download) ? 'checked' : '' }}>
                            <span class="ml-2 text-sm text-primary-text">Pay-to-download digital product</span>
                        </label>
                    </div>
                    <div class="md:col-span-2">
                        <x-input-label for="edit_gallery_images_{{ $service->id }}" :value="__('Gallery Images')" />
                        <input class="block w-full mt-1 text-sm text-secondary-text border border-border rounded-lg cursor-pointer" id="edit_gallery_images_{{ $service->id }}" name="gallery_images[]" type="file" accept="image/*" multiple>
                        <p class="mt-1 text-xs text-secondary-text">Add up to 12 images at once.</p>
                    </div>
                    <div class="md:col-span-2">
                        <x-input-label for="edit_description_{{ $service->id }}" :value="__('Description')" />
                        <textarea id="edit_description_{{ $service->id }}" name="description" rows="3" class="block mt-1 w-full border-border rounded-md shadow-sm" required>{{ old('description', $service->description) }}</textarea>
                    </div>
                    <div class="md:col-span-2">
                        <x-input-label for="edit_requirements_{{ $service->id }}" :value="__('Requirements')" />
                        <textarea id="edit_requirements_{{ $service->id }}" name="requirements" rows="2" class="block mt-1 w-full border-border rounded-md shadow-sm">{{ old('requirements', $service->requirements) }}</textarea>
                    </div>
                    <div>
                        <x-input-label for="edit_meta_title_{{ $service->id }}" :value="__('SEO Title (optional)')" />
                        <x-text-input id="edit_meta_title_{{ $service->id }}" class="block mt-1 w-full" type="text" name="meta_title" :value="old('meta_title', $service->meta_title)" maxlength="60" />
                    </div>
                    <div>
                        <x-input-label for="edit_meta_description_{{ $service->id }}" :value="__('SEO Description (optional)')" />
                        <textarea id="edit_meta_description_{{ $service->id }}" name="meta_description" rows="2" maxlength="160" class="block mt-1 w-full border-border rounded-md shadow-sm">{{ old('meta_description', $service->meta_description) }}</textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="rounded border-border text-primary shadow-sm" name="is_featured" value="1" {{ old('is_featured', $service->is_featured) ? 'checked' : '' }}>
                            <span class="ml-2 text-sm text-primary-text">{{ __('Feature this service on homepage') }}</span>
                        </label>
                    </div>
                </div>
                
                <div class="mt-6 flex justify-end">
                    <button type="button" x-on:click="$dispatch('close')" class="text-secondary-text px-4 py-2 mr-2">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg">Save Changes</button>
                </div>
            </form>
        </x-modal>
    @endforeach
</x-app-layout>
