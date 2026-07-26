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

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        @forelse($slides as $slide)
            <article class="bg-white rounded-xl shadow-sm border border-border overflow-hidden">
                <div class="relative h-52 bg-dark">
                    @if($slide->imageUrl())
                        <img src="{{ $slide->imageUrl() }}" alt="" class="w-full h-full object-cover opacity-70">
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-dark via-dark/30 to-transparent"></div>
                    <div class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-xs font-semibold {{ $slide->is_active ? 'bg-success text-white' : 'bg-gray-700 text-gray-200' }}">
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
                        <form action="{{ route('admin.hero-slides.toggle', $slide) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium border border-border hover:bg-gray-50 transition">
                                <span class="relative inline-flex h-4 w-7 rounded-full {{ $slide->is_active ? 'bg-success' : 'bg-gray-300' }}">
                                    <span class="absolute top-0.5 h-3 w-3 rounded-full bg-white shadow transition-all {{ $slide->is_active ? 'left-3.5' : 'left-0.5' }}"></span>
                                </span>
                                {{ $slide->is_active ? 'Hide' : 'Show' }}
                            </button>
                        </form>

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
</x-app-layout>
