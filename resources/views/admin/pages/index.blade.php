<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
                {{ __('Static Pages') }}
            </h2>
            <div class="flex items-center gap-2">
                <button type="button" x-data x-on:click.prevent="$dispatch('open-modal', 'create-page')" class="px-4 py-2 bg-white border border-border text-primary-text rounded-lg hover:bg-gray-50 transition font-medium shadow-sm text-sm whitespace-nowrap">
                    Quick Add
                </button>
                <a href="{{ route('admin.pages.create') }}" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm text-sm whitespace-nowrap">
                    + New Page
                </a>
            </div>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="mb-4 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <x-admin.data-toolbar resource="pages" :paginator="$pages" placeholder="Search page titles, slugs or content..." />

    <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-secondary-text">
                <thead class="text-xs text-primary-text uppercase bg-gray-50 border-b border-border">
                    <tr>
                        <th scope="col" class="px-6 py-4">Title</th>
                        <th scope="col" class="px-6 py-4">URL</th>
                        <th scope="col" class="px-6 py-4 text-center">Status</th>
                        <th scope="col" class="px-6 py-4">Updated</th>
                        <th scope="col" class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pages as $page)
                        <tr
                            class="bg-white border-b border-border hover:bg-primary/5 transition cursor-pointer"
                            role="link"
                            tabindex="0"
                            onclick="window.location.href='{{ route('admin.pages.show', $page) }}'"
                            onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); window.location.href='{{ route('admin.pages.show', $page) }}'; }"
                            title="Open {{ $page->title }}"
                        >
                            <td class="px-6 py-4 font-medium text-primary-text">
                                <a href="{{ route('admin.pages.show', $page) }}" class="hover:text-primary transition">{{ $page->title }}</a>
                            </td>
                            <td class="px-6 py-4 text-secondary-text font-mono text-xs">/p/{{ $page->slug }}</td>
                            <td class="px-6 py-4 text-center" onclick="event.stopPropagation()">
                                <form action="{{ route('admin.pages.visibility', $page) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full text-xs font-medium border transition {{ $page->is_active ? 'bg-success/10 text-success border-success/20 hover:bg-success/20' : 'bg-secondary-text/10 text-secondary-text border-border hover:bg-gray-200' }}"
                                        title="{{ $page->is_active ? 'Click to hide from website' : 'Click to publish on website' }}"
                                    >
                                        <span class="relative inline-flex h-4 w-7 rounded-full transition {{ $page->is_active ? 'bg-success' : 'bg-gray-300' }}">
                                            <span class="absolute top-0.5 h-3 w-3 rounded-full bg-white shadow transition-all {{ $page->is_active ? 'left-3.5' : 'left-0.5' }}"></span>
                                        </span>
                                        {{ $page->is_active ? 'Published' : 'Hidden' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $page->updated_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4 text-right" onclick="event.stopPropagation()">
                                <div class="flex justify-end items-center space-x-1">
                                    @if($page->is_active)
                                        <a href="{{ $page->publicUrl() }}" target="_blank" class="text-secondary-text hover:text-primary p-2 hover:bg-primary/10 rounded-lg transition" title="View public page">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.pages.show', $page) }}" class="text-secondary-text hover:text-primary p-2 hover:bg-primary/10 rounded-lg transition" title="Preview">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </a>
                                    <a href="{{ route('admin.pages.edit', $page) }}" class="text-primary hover:text-primary-hover p-2 hover:bg-primary/10 rounded-lg transition" title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <button type="button" x-data x-on:click.prevent="$dispatch('open-modal', 'edit-page-{{ $page->id }}')" class="text-primary hover:text-primary-hover p-2 hover:bg-primary/10 rounded-lg transition" title="Quick edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                                    </button>
                                    <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" class="inline require-confirm" data-confirm-title="Delete page?" data-confirm-text="“{{ $page->title }}” will be permanently removed." data-confirm-button="Yes, delete">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-danger hover:text-red-700 p-2 hover:bg-danger/10 rounded-lg transition" title="Delete">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-secondary-text">
                                <p class="mb-4">No pages yet.</p>
                                <a href="{{ route('admin.pages.create') }}" class="inline-flex px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium text-sm">Create your first page</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($pages->hasPages())
            <div class="px-6 py-4 border-t border-border">
                {{ $pages->links() }}
            </div>
        @endif
    </div>

    <!-- Quick Create Modal -->
    <x-modal name="create-page" :show="old('_form_type') === 'create_page'" focusable maxWidth="3xl">
        <form action="{{ route('admin.pages.store') }}" method="POST" class="p-6">
            @csrf
            <input type="hidden" name="_form_type" value="create_page">
            <h2 class="text-lg font-medium text-primary-text mb-4">Quick Create Page</h2>
            <div class="space-y-4 max-h-[70vh] overflow-y-auto pr-1">
                <div>
                    <x-input-label for="create_page_title" :value="__('Page Title')" />
                    <x-text-input id="create_page_title" class="block mt-1 w-full" type="text" name="title" :value="old('title')" required autofocus />
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="create_page_slug" :value="__('URL Slug (optional)')" />
                    <x-text-input id="create_page_slug" class="block mt-1 w-full" type="text" name="slug" :value="old('slug')" />
                    <x-input-error :messages="$errors->get('slug')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="create_page_content" :value="__('Page Content')" />
                    <textarea id="create_page_content" name="content" rows="10" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm" required>{{ old('content') }}</textarea>
                    <x-input-error :messages="$errors->get('content')" class="mt-2" />
                </div>
                <label for="create_page_active" class="inline-flex items-center cursor-pointer">
                    <input id="create_page_active" type="checkbox" class="rounded border-border text-primary shadow-sm focus:ring-primary w-5 h-5" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                    <span class="ml-2 text-sm font-medium text-primary-text">Published</span>
                </label>
            </div>
            <div class="mt-6 flex justify-end gap-3 border-t border-border pt-4">
                <button type="button" x-on:click="$dispatch('close')" class="px-4 py-2 bg-white border border-border rounded-lg text-secondary-text hover:bg-gray-50 transition font-medium">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm">Create Page</button>
            </div>
        </form>
    </x-modal>

    @foreach($pages as $page)
        <x-modal name="edit-page-{{ $page->id }}" :show="old('_form_type') === 'edit_page_' . $page->id" focusable maxWidth="3xl">
            <form action="{{ route('admin.pages.update', $page) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')
                <input type="hidden" name="_form_type" value="edit_page_{{ $page->id }}">
                <h2 class="text-lg font-medium text-primary-text mb-4">Quick Edit: {{ $page->title }}</h2>
                <div class="space-y-4 max-h-[70vh] overflow-y-auto pr-1">
                    <div>
                        <x-input-label for="edit_page_title_{{ $page->id }}" :value="__('Page Title')" />
                        <x-text-input id="edit_page_title_{{ $page->id }}" class="block mt-1 w-full" type="text" name="title" :value="old('title', $page->title)" required />
                    </div>
                    <div>
                        <x-input-label for="edit_page_slug_{{ $page->id }}" :value="__('URL Slug')" />
                        <x-text-input id="edit_page_slug_{{ $page->id }}" class="block mt-1 w-full" type="text" name="slug" :value="old('slug', $page->slug)" />
                    </div>
                    <div>
                        <x-input-label for="edit_page_content_{{ $page->id }}" :value="__('Page Content')" />
                        <textarea id="edit_page_content_{{ $page->id }}" name="content" rows="10" class="block mt-1 w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm" required>{{ old('content', $page->content) }}</textarea>
                    </div>
                    <label for="edit_page_active_{{ $page->id }}" class="inline-flex items-center cursor-pointer">
                        <input id="edit_page_active_{{ $page->id }}" type="checkbox" class="rounded border-border text-primary shadow-sm focus:ring-primary w-5 h-5" name="is_active" value="1" {{ old('is_active', $page->is_active) ? 'checked' : '' }}>
                        <span class="ml-2 text-sm font-medium text-primary-text">Published</span>
                    </label>
                </div>
                <div class="mt-6 flex justify-end gap-3 border-t border-border pt-4">
                    <button type="button" x-on:click="$dispatch('close')" class="px-4 py-2 bg-white border border-border rounded-lg text-secondary-text hover:bg-gray-50 transition font-medium">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm">Save Changes</button>
                </div>
            </form>
        </x-modal>
    @endforeach
</x-app-layout>
