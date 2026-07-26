<x-modal name="quick-create-category" focusable zIndex="z-[60]">
    <form
        class="p-6"
        enctype="multipart/form-data"
        x-data="quickCreateForm('category', '{{ route('admin.quick-create.categories') }}')"
        x-on:submit.prevent="submit"
    >
        <h2 class="text-lg font-medium text-primary-text mb-1">Create Category</h2>
        <p class="text-sm text-secondary-text mb-4">Add a category without leaving your current form.</p>

        <div class="space-y-4">
            <div>
                <x-input-label for="quick_category_name" :value="__('Name')" />
                <x-text-input id="quick_category_name" class="block mt-1 w-full" type="text" name="name" required x-ref="name" />
            </div>
            <div>
                <x-input-label for="quick_category_image" :value="__('Category Image (optional)')" />
                <input id="quick_category_image" name="image" type="file" accept="image/*" class="block w-full mt-1 text-sm text-secondary-text border border-border rounded-lg cursor-pointer bg-gray-50">
            </div>
            <div>
                <x-input-label for="quick_category_description" :value="__('Description (optional)')" />
                <textarea id="quick_category_description" name="description" rows="2" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm"></textarea>
            </div>
            <label class="inline-flex items-center cursor-pointer">
                <input type="checkbox" name="is_active" value="1" checked class="rounded border-border text-primary shadow-sm focus:ring-primary w-5 h-5">
                <span class="ml-2 text-sm text-primary-text">Active</span>
            </label>
            <p x-show="errorMessage" x-text="errorMessage" class="text-sm text-danger"></p>
        </div>

        <div class="mt-6 flex justify-end gap-2">
            <button type="button" class="text-secondary-text px-4 py-2" x-on:click="$dispatch('close-modal', 'quick-create-category')">Cancel</button>
            <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg disabled:opacity-60" :disabled="submitting">
                <span x-show="!submitting">Create Category</span>
                <span x-show="submitting">Saving...</span>
            </button>
        </div>
    </form>
</x-modal>

<x-modal name="quick-create-country" focusable zIndex="z-[60]">
    <form
        class="p-6"
        enctype="multipart/form-data"
        x-data="quickCreateForm('country', '{{ route('admin.quick-create.countries') }}')"
        x-on:submit.prevent="submit"
    >
        <h2 class="text-lg font-medium text-primary-text mb-1">Create Country</h2>
        <p class="text-sm text-secondary-text mb-4">Add a country without leaving your current form.</p>

        <div class="space-y-4">
            <x-admin.country-picker
                :catalog-url="route('admin.countries.catalog')"
                name-input-id="quick_country_name"
                iso-input-id="quick_country_iso"
            />
            <label class="inline-flex items-center cursor-pointer">
                <input type="checkbox" name="is_active" value="1" checked class="rounded border-border text-primary shadow-sm focus:ring-primary w-5 h-5">
                <span class="ml-2 text-sm text-primary-text">Active</span>
            </label>
            <p x-show="errorMessage" x-text="errorMessage" class="text-sm text-danger"></p>
        </div>

        <div class="mt-6 flex justify-end gap-2">
            <button type="button" class="text-secondary-text px-4 py-2" x-on:click="$dispatch('close-modal', 'quick-create-country')">Cancel</button>
            <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg disabled:opacity-60" :disabled="submitting">
                <span x-show="!submitting">Create Country</span>
                <span x-show="submitting">Saving...</span>
            </button>
        </div>
    </form>
</x-modal>
