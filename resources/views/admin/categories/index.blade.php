<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
                {{ __('Categories') }}
            </h2>
            <button x-data x-on:click.prevent="$dispatch('open-modal', 'create-category')" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm">
                + Add Category
            </button>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="mb-4 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <x-admin.data-toolbar resource="categories" :paginator="$categories" placeholder="Search categories..." />

    <x-admin.bulk-table resource="categories">
    <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-secondary-text">
                <thead class="text-xs text-primary-text uppercase bg-gray-50 border-b border-border">
                    <tr>
                        <x-admin.bulk-check-all />
                        <th scope="col" class="px-6 py-4">Image</th>
                        <th scope="col" class="px-6 py-4">Name</th>
                        <th scope="col" class="px-6 py-4 text-center">Website</th>
                        <th scope="col" class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr class="bg-white border-b border-border hover:bg-gray-50 transition">
                            <x-admin.bulk-check :id="$category->id" />
                            <td class="px-6 py-4">
                                @if($categoryImageUrl = \App\Support\StoredUpload::publicUrl($category->image))
                                    <img src="{{ $categoryImageUrl }}" alt="{{ $category->name }}" class="w-12 h-12 object-cover rounded-lg shadow-sm border border-border">
                                @else
                                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center border border-border text-secondary-text">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-medium text-primary-text">
                                {{ $category->name }}
                                <div class="text-xs text-secondary-text font-normal mt-0.5">{{ $category->slug }}</div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <x-admin.visibility-toggle
                                    :action="route('admin.categories.visibility', $category)"
                                    :published="$category->is_active"
                                />
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end space-x-2">
                                    <button x-data x-on:click.prevent="$dispatch('open-modal', 'edit-category-{{ $category->id }}')" class="text-primary hover:text-primary-hover p-2 hover:bg-primary/10 rounded-lg transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline require-confirm" data-confirm-title="Delete category?" data-confirm-text="This will permanently remove the category." data-confirm-button="Yes, delete">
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
                            <td colspan="5" class="px-6 py-8 text-center text-secondary-text">
                                No categories found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($categories->hasPages())
            <div class="px-6 py-4 border-t border-border">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
    </x-admin.bulk-table>

    <!-- Create Modal -->
    <x-modal name="create-category" :show="old('_form_type') === 'create_category'" focusable>
        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            <input type="hidden" name="_form_type" value="create_category">
            <h2 class="text-lg font-medium text-primary-text mb-4">Create Category</h2>
            
            <div class="space-y-4">
                <div>
                    <x-input-label for="create_name" :value="__('Name')" />
                    <x-text-input id="create_name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="create_image" :value="__('Category Image')" />
                    <input class="block w-full mt-1 text-sm text-secondary-text border border-border rounded-lg cursor-pointer bg-gray-50 focus:outline-none" id="create_image" name="image" type="file" accept="image/*">
                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="create_description" :value="__('Description')" />
                    <textarea id="create_description" name="description" rows="3" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm">{{ old('description') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="create_meta_title" :value="__('SEO Meta Title')" />
                    <x-text-input id="create_meta_title" class="block mt-1 w-full" type="text" name="meta_title" :value="old('meta_title')" />
                </div>
                <div>
                    <x-input-label for="create_meta_description" :value="__('SEO Meta Description')" />
                    <textarea id="create_meta_description" name="meta_description" rows="2" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm">{{ old('meta_description') }}</textarea>
                </div>
                <div class="block mt-2">
                    <label for="create_is_active" class="inline-flex items-center cursor-pointer">
                        <input id="create_is_active" type="checkbox" class="rounded border-border text-primary shadow-sm focus:ring-primary w-5 h-5" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-primary-text">{{ __('Active (Visible to public)') }}</span>
                    </label>
                </div>
            </div>
            
            <div class="mt-6 flex justify-end">
                <button type="button" x-on:click="$dispatch('close')" class="text-secondary-text hover:text-primary-text px-4 py-2 font-medium mr-2">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm">Create Category</button>
            </div>
        </form>
    </x-modal>

    <!-- Edit Modals -->
    @foreach($categories as $category)
        <x-modal name="edit-category-{{ $category->id }}" :show="old('_form_type') === 'edit_category_' . $category->id" focusable>
            <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                @method('PUT')
                <input type="hidden" name="_form_type" value="edit_category_{{ $category->id }}">
                <h2 class="text-lg font-medium text-primary-text mb-4">Edit Category</h2>
                
                <div class="space-y-4">
                    <div>
                        <x-input-label for="edit_name_{{ $category->id }}" :value="__('Name')" />
                        <x-text-input id="edit_name_{{ $category->id }}" class="block mt-1 w-full" type="text" name="name" :value="old('name', $category->name)" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="edit_image_{{ $category->id }}" :value="__('Category Image')" />
                        @if($categoryImageUrl = \App\Support\StoredUpload::publicUrl($category->image))
                            <div class="mb-2"><img src="{{ $categoryImageUrl }}" class="w-16 h-16 object-cover rounded-lg border border-border"></div>
                        @endif
                        <input class="block w-full mt-1 text-sm text-secondary-text border border-border rounded-lg cursor-pointer bg-gray-50 focus:outline-none" id="edit_image_{{ $category->id }}" name="image" type="file" accept="image/*">
                        <x-input-error :messages="$errors->get('image')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="edit_description_{{ $category->id }}" :value="__('Description')" />
                        <textarea id="edit_description_{{ $category->id }}" name="description" rows="3" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm">{{ old('description', $category->description) }}</textarea>
                    </div>
                    <div>
                        <x-input-label for="edit_meta_title_{{ $category->id }}" :value="__('SEO Meta Title')" />
                        <x-text-input id="edit_meta_title_{{ $category->id }}" class="block mt-1 w-full" type="text" name="meta_title" :value="old('meta_title', $category->meta_title)" />
                    </div>
                    <div>
                        <x-input-label for="edit_meta_description_{{ $category->id }}" :value="__('SEO Meta Description')" />
                        <textarea id="edit_meta_description_{{ $category->id }}" name="meta_description" rows="2" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm">{{ old('meta_description', $category->meta_description) }}</textarea>
                    </div>
                    <div class="block mt-2">
                        <label for="edit_is_active_{{ $category->id }}" class="inline-flex items-center cursor-pointer">
                            <input id="edit_is_active_{{ $category->id }}" type="checkbox" class="rounded border-border text-primary shadow-sm focus:ring-primary w-5 h-5" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                            <span class="ml-2 text-sm text-primary-text">{{ __('Active (Visible to public)') }}</span>
                        </label>
                    </div>
                </div>
                
                <div class="mt-6 flex justify-end">
                    <button type="button" x-on:click="$dispatch('close')" class="text-secondary-text hover:text-primary-text px-4 py-2 font-medium mr-2">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm">Save Changes</button>
                </div>
            </form>
        </x-modal>
    @endforeach
</x-app-layout>
