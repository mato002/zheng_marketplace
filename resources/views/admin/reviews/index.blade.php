<x-app-layout>
    <x-slot name="header">
        <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
            {{ __('Reviews Management') }}
        </h2>
    </x-slot>

    @if(session('success'))
        <div class="mb-4 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <x-admin.data-toolbar resource="reviews" :paginator="$reviews" placeholder="Search reviewers, comments or services..." />

    <x-admin.bulk-table resource="reviews">
    <div class="bg-white rounded-xl shadow-sm border border-border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-secondary-text">
                <thead class="text-xs text-primary-text uppercase bg-gray-50 border-b border-border">
                    <tr>
                        <x-admin.bulk-check-all />
                        <th scope="col" class="px-6 py-4">Reviewer</th>
                        <th scope="col" class="px-6 py-4">Service</th>
                        <th scope="col" class="px-6 py-4">Rating</th>
                        <th scope="col" class="px-6 py-4 text-center">Website</th>
                        <th scope="col" class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                        <tr class="bg-white border-b border-border hover:bg-gray-50 transition">
                            <x-admin.bulk-check :id="$review->id" />
                            <td class="px-6 py-4 font-medium text-primary-text">
                                {{ $review->reviewer_name }}
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('services.show', $review->service->slug ?? '#') }}" class="text-primary hover:underline" target="_blank">
                                    {{ Str::limit($review->service->title ?? 'Deleted Service', 30) }}
                                </a>
                            </td>
                            <td class="px-6 py-4 font-medium text-dark">
                                <div class="flex items-center text-warning">
                                    {{ $review->rating }} <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <x-admin.visibility-toggle
                                    :action="route('admin.reviews.visibility', $review)"
                                    :published="$review->is_approved"
                                    published-label="Visible"
                                    hidden-label="Hidden"
                                />
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end space-x-2">
                                    <button x-data x-on:click.prevent="$dispatch('open-modal', 'edit-review-{{ $review->id }}')" class="text-primary hover:text-primary-hover p-2 hover:bg-primary/10 rounded-lg transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="inline require-confirm" data-confirm-title="Delete review?" data-confirm-text="This will permanently remove the review." data-confirm-button="Yes, delete">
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
                                No reviews found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($reviews->hasPages())
            <div class="px-6 py-4 border-t border-border">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>
    </x-admin.bulk-table>

    <!-- Edit Modals -->
    @foreach($reviews as $review)
        <x-modal name="edit-review-{{ $review->id }}" :show="old('_form_type') === 'edit_review_' . $review->id" focusable maxWidth="2xl">
            <div class="p-6 border-b border-border bg-gray-50">
                <h3 class="font-semibold text-dark">{{ $review->reviewer_name }}</h3>
                <div class="text-sm text-secondary-text mt-1">For Service: {{ $review->service->title ?? 'Unknown' }}</div>
                <div class="flex items-center mt-2 text-warning">
                    <span class="font-bold mr-1">{{ $review->rating }}/5</span>
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                </div>
                <div class="mt-4 p-4 bg-white border border-border rounded-lg text-secondary-text">
                    "{{ $review->comment }}"
                </div>
            </div>

            <form action="{{ route('admin.reviews.update', $review) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')
                <input type="hidden" name="_form_type" value="edit_review_{{ $review->id }}">
                
                <div class="block mt-2 mb-6">
                    <label for="is_approved_{{ $review->id }}" class="inline-flex items-center cursor-pointer">
                        <input id="is_approved_{{ $review->id }}" type="checkbox" class="rounded border-border text-primary shadow-sm focus:ring-primary w-5 h-5" name="is_approved" value="1" {{ old('is_approved', $review->is_approved) ? 'checked' : '' }}>
                        <span class="ml-2 text-base font-medium text-primary-text">{{ __('Approve and show on public website') }}</span>
                    </label>
                    <x-input-error :messages="$errors->get('is_approved')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end pt-4 border-t border-border">
                    <button type="button" x-on:click="$dispatch('close')" class="text-secondary-text px-4 py-2 mr-2">Cancel</button>
                    <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm">
                        Save Changes
                    </button>
                </div>
            </form>
        </x-modal>
    @endforeach
</x-app-layout>
