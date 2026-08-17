<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
                {{ __('Buy Requests') }}
            </h2>
            <button x-data x-on:click.prevent="$dispatch('open-modal', 'create-buy-request')" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm">
                + Add Buy Request
            </button>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="mb-4 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 bg-danger/10 border border-danger/20 text-danger px-4 py-3 rounded-lg" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <x-admin.data-toolbar resource="buy-requests" :paginator="$buyRequests" placeholder="Search buy requests..." />

    <x-admin.bulk-table resource="buy-requests">
    <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-secondary-text">
                <thead class="text-xs text-primary-text uppercase bg-gray-50 border-b border-border">
                    <tr>
                        <x-admin.bulk-check-all />
                        <th scope="col" class="px-6 py-4">Title</th>
                        <th scope="col" class="px-6 py-4">Category</th>
                        <th scope="col" class="px-6 py-4">Budget</th>
                        <th scope="col" class="px-6 py-4 text-center">Website</th>
                        <th scope="col" class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($buyRequests as $request)
                        <tr class="bg-white border-b border-border hover:bg-gray-50 transition">
                            <x-admin.bulk-check :id="$request->id" />
                            <td class="px-6 py-4 font-medium text-primary-text">
                                {{ $request->title }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $request->category->name ?? 'N/A' }}
                                <div class="text-xs text-secondary-text mt-0.5">{{ $request->country->name ?? 'Global' }}</div>
                            </td>
                            <td class="px-6 py-4 font-semibold text-primary-text">
                                {{ $request->budget ?? 'Contact' }}
                                @if($request->quantity)
                                    <div class="text-xs text-secondary-text font-normal mt-0.5">Qty: {{ $request->quantity }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <x-admin.visibility-toggle
                                    :action="route('admin.buy-requests.visibility', $request)"
                                    :published="$request->status === 'active'"
                                    :disabled="$request->status === 'fulfilled'"
                                    disabled-label="Fulfilled"
                                />
                                @if($request->status === 'pending')
                                    <div class="mt-1 text-[10px] uppercase tracking-wide text-warning">Pending</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end space-x-2">
                                    @if($request->status === 'active')
                                        <a href="{{ route('buy-requests.show', $request) }}" target="_blank" class="text-secondary-text hover:text-primary p-2 hover:bg-primary/10 rounded-lg transition" title="View on website">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                        </a>
                                    @endif
                                    <button x-data x-on:click.prevent="$dispatch('open-modal', 'edit-buy-request-{{ $request->id }}')" class="text-primary hover:text-primary-hover p-2 hover:bg-primary/10 rounded-lg transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <form action="{{ route('admin.buy-requests.destroy', $request) }}" method="POST" class="inline require-confirm" data-confirm-title="Delete buy request?" data-confirm-text="This will permanently remove the buy request." data-confirm-button="Yes, delete">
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
                            <td colspan="6" class="px-6 py-8 text-center text-secondary-text">
                                No buy requests found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($buyRequests->hasPages())
            <div class="px-6 py-4 border-t border-border">
                {{ $buyRequests->links() }}
            </div>
        @endif
    </div>
    </x-admin.bulk-table>

    <!-- Create Modal -->
    <x-modal name="create-buy-request" :show="old('_form_type') === 'create_buy_request'" focusable maxWidth="3xl">
        <form action="{{ route('admin.buy-requests.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            <input type="hidden" name="_form_type" value="create_buy_request">
            <h2 class="text-lg font-medium text-primary-text mb-4">Create Buy Request</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <x-input-label for="create_title" :value="__('Title')" />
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
                    <x-input-label for="create_budget" :value="__('Budget (Optional)')" />
                    <x-text-input id="create_budget" class="block mt-1 w-full" type="text" name="budget" :value="old('budget')" placeholder="e.g. $50 per item" />
                </div>
                <div>
                    <x-input-label for="create_quantity" :value="__('Quantity (Optional)')" />
                    <x-text-input id="create_quantity" class="block mt-1 w-full" type="text" name="quantity" :value="old('quantity')" />
                </div>
                <div>
                    <x-input-label for="create_domain" :value="__('Brand Domain (Optional)')" />
                    <x-text-input id="create_domain" class="block mt-1 w-full" type="text" name="domain" :value="old('domain')" placeholder="e.g. binance.com" />
                    <p class="mt-1 text-xs text-secondary-text">Used for brand logo when no image is uploaded.</p>
                </div>
                <div>
                    <x-input-label for="create_featured_image" :value="__('Featured Image (Optional)')" />
                    <input class="block w-full mt-1 text-sm text-secondary-text border border-border rounded-lg cursor-pointer" id="create_featured_image" name="featured_image" type="file" accept="image/*">
                    <x-input-error :messages="$errors->get('featured_image')" class="mt-2" />
                </div>
                <div class="md:col-span-2">
                    <x-input-label for="create_description" :value="__('Description')" />
                    <textarea id="create_description" name="description" rows="4" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm" required>{{ old('description') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>
                <div class="md:col-span-2">
                    <x-input-label for="create_status" :value="__('Status')" />
                    <select id="create_status" name="status" class="block mt-1 w-full md:w-1/2 border-border focus:border-primary focus:ring-primary rounded-md shadow-sm text-primary-text" required>
                        <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="fulfilled" {{ old('status') == 'fulfilled' ? 'selected' : '' }}>Fulfilled</option>
                        <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>
            </div>
            
            <div class="mt-6 flex justify-end">
                <button type="button" x-on:click="$dispatch('close')" class="text-secondary-text px-4 py-2 mr-2">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg">Create Buy Request</button>
            </div>
        </form>
    </x-modal>

    <!-- Edit Modals -->
    @foreach($buyRequests as $request)
        <x-modal name="edit-buy-request-{{ $request->id }}" :show="old('_form_type') === 'edit_buy_request_' . $request->id" focusable maxWidth="3xl">
            <form action="{{ route('admin.buy-requests.update', $request) }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                @method('PUT')
                <input type="hidden" name="_form_type" value="edit_buy_request_{{ $request->id }}">
                <h2 class="text-lg font-medium text-primary-text mb-4">Edit Buy Request</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <x-input-label for="edit_title_{{ $request->id }}" :value="__('Title')" />
                        <x-text-input id="edit_title_{{ $request->id }}" class="block mt-1 w-full" type="text" name="title" :value="old('title', $request->title)" required />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>
                    <x-admin.select-with-create
                        label="Category"
                        name="category_id"
                        :id="'edit_category_id_' . $request->id"
                        create-type="category"
                        :options="$categories"
                        :selected="old('category_id', $request->category_id)"
                        :required="true"
                        placeholder="Select Category"
                    />
                    <x-admin.select-with-create
                        label="Country"
                        name="country_id"
                        :id="'edit_country_id_' . $request->id"
                        create-type="country"
                        :options="$countries"
                        :selected="old('country_id', $request->country_id)"
                        empty-label="Global / Any Country"
                    />
                    <div>
                        <x-input-label for="edit_budget_{{ $request->id }}" :value="__('Budget (Optional)')" />
                        <x-text-input id="edit_budget_{{ $request->id }}" class="block mt-1 w-full" type="text" name="budget" :value="old('budget', $request->budget)" />
                    </div>
                    <div>
                        <x-input-label for="edit_quantity_{{ $request->id }}" :value="__('Quantity (Optional)')" />
                        <x-text-input id="edit_quantity_{{ $request->id }}" class="block mt-1 w-full" type="text" name="quantity" :value="old('quantity', $request->quantity)" />
                    </div>
                    <div>
                        <x-input-label for="edit_domain_{{ $request->id }}" :value="__('Brand Domain (Optional)')" />
                        <x-text-input id="edit_domain_{{ $request->id }}" class="block mt-1 w-full" type="text" name="domain" :value="old('domain', $request->domain)" placeholder="e.g. binance.com" />
                    </div>
                    <div>
                        <x-input-label for="edit_featured_image_{{ $request->id }}" :value="__('Featured Image')" />
                        @if($request->featured_image)
                            <div class="mb-2"><img src="{{ \App\Support\StoredUpload::publicUrl($request->featured_image) }}" class="h-16 object-cover rounded border" alt=""></div>
                        @endif
                        <input class="block w-full mt-1 text-sm text-secondary-text border border-border rounded-lg cursor-pointer" id="edit_featured_image_{{ $request->id }}" name="featured_image" type="file" accept="image/*">
                    </div>
                    <div class="md:col-span-2">
                        <x-input-label for="edit_description_{{ $request->id }}" :value="__('Description')" />
                        <textarea id="edit_description_{{ $request->id }}" name="description" rows="4" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm" required>{{ old('description', $request->description) }}</textarea>
                    </div>
                    <div class="md:col-span-2">
                        <x-input-label for="edit_status_{{ $request->id }}" :value="__('Status')" />
                        <select id="edit_status_{{ $request->id }}" name="status" class="block mt-1 w-full md:w-1/2 border-border focus:border-primary focus:ring-primary rounded-md shadow-sm text-primary-text" required>
                            <option value="pending" {{ old('status', $request->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="active" {{ old('status', $request->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="fulfilled" {{ old('status', $request->status) == 'fulfilled' ? 'selected' : '' }}>Fulfilled</option>
                            <option value="archived" {{ old('status', $request->status) == 'archived' ? 'selected' : '' }}>Archived</option>
                        </select>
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
