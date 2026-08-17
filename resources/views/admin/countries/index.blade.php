<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
                {{ __('Countries') }}
            </h2>
        <div class="flex flex-wrap items-center gap-2">
            @if($missingFromCatalog > 0)
                <form action="{{ route('admin.countries.import-all') }}" method="POST" class="require-confirm" data-confirm-title="Import all countries?" data-confirm-text="This will add {{ $missingFromCatalog }} countries from the ISO catalog with flags. New imports start inactive so your public country pages stay clean." data-confirm-button="Yes, import all">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-secondary-text text-white rounded-lg hover:bg-gray-700 transition font-medium shadow-sm">
                        Import all countries ({{ $missingFromCatalog }})
                    </button>
                </form>
            @endif
            <button x-data x-on:click.prevent="$dispatch('open-modal', 'create-country')" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm">
                + Add Country
            </button>
        </div>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="mb-4 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="mb-4 rounded-lg border border-border bg-white px-4 py-3 text-sm text-secondary-text">
        {{ $countries->total() }} countries in the system. ISO catalog has {{ $totalInCatalog }} countries available.
        Use <strong>Import all countries</strong> to add the full list at once, or search the catalog when adding a single country.
    </div>

    <x-admin.data-toolbar resource="countries" :paginator="$countries" placeholder="Search countries or ISO codes..." />

    <x-admin.bulk-table resource="countries">
    <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-secondary-text">
                <thead class="text-xs text-primary-text uppercase bg-gray-50 border-b border-border">
                    <tr>
                        <x-admin.bulk-check-all />
                        <th scope="col" class="px-6 py-4">Flag</th>
                        <th scope="col" class="px-6 py-4">Name</th>
                        <th scope="col" class="px-6 py-4">ISO Code</th>
                        <th scope="col" class="px-6 py-4 text-center">Website</th>
                        <th scope="col" class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($countries as $country)
                        <tr class="bg-white border-b border-border hover:bg-gray-50 transition">
                            <x-admin.bulk-check :id="$country->id" />
                            <td class="px-6 py-4">
                                @if($country->flag)
                                    <img src="{{ $country->flag_url }}" alt="{{ $country->name }}" class="w-10 h-10 object-cover rounded shadow-sm border border-border">
                                @else
                                    <div class="w-10 h-10 bg-gray-100 rounded flex items-center justify-center border border-border text-secondary-text text-xs">
                                        No Flag
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-medium text-primary-text">
                                {{ $country->name }}
                            </td>
                            <td class="px-6 py-4 text-secondary-text font-mono">
                                {{ $country->iso_code }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <x-admin.visibility-toggle
                                    :action="route('admin.countries.visibility', $country)"
                                    :published="$country->is_active"
                                />
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end space-x-2">
                                    @if($country->is_active)
                                        <a href="{{ route('countries.show', $country->iso_code) }}" target="_blank" class="text-secondary-text hover:text-primary p-2 hover:bg-primary/10 rounded-lg transition" title="View on website">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                        </a>
                                    @endif
                                    <button x-data x-on:click.prevent="$dispatch('open-modal', 'edit-country-{{ $country->id }}')" class="text-primary hover:text-primary-hover p-2 hover:bg-primary/10 rounded-lg transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <form action="{{ route('admin.countries.destroy', $country) }}" method="POST" class="inline require-confirm" data-confirm-title="Delete country?" data-confirm-text="This will permanently remove the country." data-confirm-button="Yes, delete">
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
                                No countries found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($countries->hasPages())
            <div class="px-6 py-4 border-t border-border">
                {{ $countries->links() }}
            </div>
        @endif
    </div>
    </x-admin.bulk-table>

    <!-- Create Modal -->
    <x-modal name="create-country" :show="old('_form_type') === 'create_country'" focusable>
        <form action="{{ route('admin.countries.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            <input type="hidden" name="_form_type" value="create_country">
            <h2 class="text-lg font-medium text-primary-text mb-4">Create Country</h2>
            
            <div class="space-y-4">
                <x-admin.country-picker
                    :catalog-url="route('admin.countries.catalog')"
                    name-input-id="create_name"
                    iso-input-id="create_iso_code"
                />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                <x-input-error :messages="$errors->get('iso_code')" class="mt-2" />
                <div>
                    <x-input-label for="create_flag" :value="__('Custom flag image (optional)')" />
                    <input class="block w-full mt-1 text-sm text-secondary-text border border-border rounded-lg cursor-pointer bg-gray-50 focus:outline-none" id="create_flag" name="flag" type="file" accept="image/*">
                    <p class="mt-1 text-xs text-secondary-text">Leave empty to use the automatic flag from the catalog.</p>
                    <x-input-error :messages="$errors->get('flag')" class="mt-2" />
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
                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm">Create Country</button>
            </div>
        </form>
    </x-modal>

    <!-- Edit Modals -->
    @foreach($countries as $country)
        <x-modal name="edit-country-{{ $country->id }}" :show="old('_form_type') === 'edit_country_' . $country->id" focusable>
            <form action="{{ route('admin.countries.update', $country) }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                @method('PUT')
                <input type="hidden" name="_form_type" value="edit_country_{{ $country->id }}">
                <h2 class="text-lg font-medium text-primary-text mb-4">Edit Country</h2>
                
                <div class="space-y-4">
                    <div>
                        <x-input-label for="edit_name_{{ $country->id }}" :value="__('Name')" />
                        <x-text-input id="edit_name_{{ $country->id }}" class="block mt-1 w-full" type="text" name="name" :value="old('name', $country->name)" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="edit_iso_code_{{ $country->id }}" :value="__('ISO Code')" />
                        <x-text-input id="edit_iso_code_{{ $country->id }}" class="block mt-1 w-full" type="text" name="iso_code" :value="old('iso_code', $country->iso_code)" required />
                        <x-input-error :messages="$errors->get('iso_code')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="edit_flag_{{ $country->id }}" :value="__('Flag Image')" />
                        @if($country->flag)
                            <div class="mb-2"><img src="{{ $country->flag_url }}" class="w-16 h-12 object-cover rounded shadow-sm border border-border"></div>
                        @endif
                        <input class="block w-full mt-1 text-sm text-secondary-text border border-border rounded-lg cursor-pointer bg-gray-50 focus:outline-none" id="edit_flag_{{ $country->id }}" name="flag" type="file" accept="image/*">
                        <x-input-error :messages="$errors->get('flag')" class="mt-2" />
                    </div>
                    <div class="block mt-2">
                        <label for="edit_is_active_{{ $country->id }}" class="inline-flex items-center cursor-pointer">
                            <input id="edit_is_active_{{ $country->id }}" type="checkbox" class="rounded border-border text-primary shadow-sm focus:ring-primary w-5 h-5" name="is_active" value="1" {{ old('is_active', $country->is_active) ? 'checked' : '' }}>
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
