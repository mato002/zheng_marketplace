<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <div>
                <h2 class="font-heading font-semibold text-2xl text-primary-text leading-tight">
                    {{ __('Hero Slides') }}
                </h2>
                <p class="mt-1 text-sm text-secondary-text">Manage the rotating banners on the homepage.</p>
            </div>
            <a href="{{ route('admin.hero-slides.create') }}" class="inline-flex justify-center px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium shadow-sm text-sm whitespace-nowrap">
                + Add Slide
            </a>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="mb-4 bg-success/10 border border-success/20 text-success px-4 py-3 rounded-lg" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <x-admin.bulk-table resource="hero-slides">
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        @forelse($slides as $slide)
            <article class="bg-white rounded-xl shadow-sm border border-border overflow-hidden relative">
                <label class="absolute top-3 left-3 z-10 flex items-center gap-2 rounded-full bg-white/95 px-2 py-1 shadow-sm border border-border">
                    <input type="checkbox" name="ids[]" value="{{ $slide->id }}" form="bulk-form-hero-slides" data-bulk-check class="rounded border-border text-primary focus:ring-primary" aria-label="Select slide">
                    <span class="text-[10px] font-semibold uppercase tracking-wide text-secondary-text">Select</span>
                </label>
                <div class="relative h-52 bg-dark">                    @if($slide->imageUrl())
                        <img src="{{ $slide->imageUrl() }}" alt="" class="w-full h-full object-cover opacity-70">
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-dark via-dark/30 to-transparent"></div>
                    <div class="absolute top-3 left-28 px-2.5 py-1 rounded-full text-xs font-semibold {{ $slide->is_active ? 'bg-success text-white' : 'bg-gray-700 text-gray-200' }}">
                        {{ $slide->is_active ? 'Visible' : 'Hidden' }}
                    </div>
                    <div class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-xs font-semibold bg-white/90 text-primary-text">
                        Order {{ $slide->sort_order }}
                    </div>
                    <div class="absolute bottom-4 left-4 right-4">
                        <h3 class="font-heading font-bold text-xl text-white">{{ $slide->title }}</h3>
                        @if($slide->highlighted_text)
                            <p class="font-heading font-bold text-xl text-primary">{{ $slide->highlighted_text }}</p>
                        @endif
                    </div>
                </div>

                <div class="p-5">
                    <p class="text-sm text-secondary-text min-h-10">{{ $slide->description ?: 'No description.' }}</p>
                    <div class="mt-5 pt-4 border-t border-border flex flex-wrap items-center justify-between gap-3">
                        <x-admin.visibility-toggle
                            :action="route('admin.hero-slides.toggle', $slide)"
                            :published="$slide->is_active"
                            published-label="Visible"
                            hidden-label="Hidden"
                        />

                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.hero-slides.edit', $slide) }}" class="px-3 py-2 text-sm font-medium text-primary bg-primary/10 rounded-lg hover:bg-primary/20 transition">Edit</a>
                            <form action="{{ route('admin.hero-slides.destroy', $slide) }}" method="POST" class="require-confirm" data-confirm-title="Delete hero slide?" data-confirm-text="This slide and its uploaded image will be permanently removed.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-2 text-sm font-medium text-danger bg-danger/10 rounded-lg hover:bg-danger/20 transition">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </article>
        @empty
            <div class="xl:col-span-2 bg-white rounded-xl border border-border p-12 text-center">
                <p class="text-secondary-text mb-4">No hero slides yet. The homepage will use its default fallback heading.</p>
                <a href="{{ route('admin.hero-slides.create') }}" class="inline-flex px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-hover transition font-medium text-sm">Add your first slide</a>
            </div>
        @endforelse
    </div>
    </x-admin.bulk-table>
</x-app-layout>
