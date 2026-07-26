<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <a href="{{ route('admin.buy-requests.index') }}" class="text-secondary-text hover:text-primary transition mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
                {{ __('Create Buy Request') }}
            </h2>
        </div>
    </x-slot>

    <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden max-w-4xl">
        <form action="{{ route('admin.buy-requests.store') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Title -->
                <div class="md:col-span-2">
                    <x-input-label for="title" :value="__('What are you looking for? (Title)')" />
                    <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title')" required autofocus placeholder="e.g. Need 100 Turkey Verified Accounts" />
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

                <!-- Budget -->
                <div>
                    <x-input-label for="budget" :value="__('Budget (Optional)')" />
                    <x-text-input id="budget" class="block mt-1 w-full" type="text" name="budget" :value="old('budget')" placeholder="e.g. $50 per account, $1000 Total" />
                    <x-input-error :messages="$errors->get('budget')" class="mt-2" />
                </div>

                <!-- Quantity -->
                <div>
                    <x-input-label for="quantity" :value="__('Quantity Needed (Optional)')" />
                    <x-text-input id="quantity" class="block mt-1 w-full" type="text" name="quantity" :value="old('quantity')" placeholder="e.g. 100 Accounts, Ongoing" />
                    <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                </div>

                <!-- Brand Domain -->
                <div>
                    <x-input-label for="domain" :value="__('Brand Domain (Optional)')" />
                    <x-text-input id="domain" class="block mt-1 w-full" type="text" name="domain" :value="old('domain')" placeholder="e.g. binance.com" />
                    <p class="mt-1 text-xs text-secondary-text">Used for brand logo when no image is uploaded.</p>
                    <x-input-error :messages="$errors->get('domain')" class="mt-2" />
                </div>

                <!-- Featured Image -->
                <div>
                    <x-input-label for="featured_image" :value="__('Featured Image (Optional)')" />
                    <input class="block w-full mt-1 text-sm text-secondary-text border border-border rounded-lg cursor-pointer bg-gray-50" id="featured_image" name="featured_image" type="file" accept="image/*">
                    <x-input-error :messages="$errors->get('featured_image')" class="mt-2" />
                </div>

                <!-- Description -->
                <div class="md:col-span-2 mt-2">
                    <x-input-label for="description" :value="__('Detailed Description')" />
                    <textarea id="description" name="description" rows="5" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm" required placeholder="Describe exactly what you need and any specific requirements...">{{ old('description') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <!-- Status -->
                <div class="md:col-span-2">
                    <x-input-label for="status" :value="__('Status')" />
                    <select id="status" name="status" class="block mt-1 w-full md:w-1/2 border-border focus:border-primary focus:ring-primary rounded-md shadow-sm text-primary-text" required>
                        <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending review</option>
                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active (Looking to buy)</option>
                        <option value="fulfilled" {{ old('status') == 'fulfilled' ? 'selected' : '' }}>Fulfilled (Found supplier)</option>
                        <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>Archived (No longer needed)</option>
                    </select>
                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                </div>
            </div>

            <div class="flex items-center justify-end mt-8 pt-6 border-t border-border">
                <a href="{{ route('admin.buy-requests.index') }}" class="text-secondary-text hover:text-primary-text px-4 py-2 font-medium mr-4">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm">
                    Create Buy Request
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
