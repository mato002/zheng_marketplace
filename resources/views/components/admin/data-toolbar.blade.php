@props([
    'resource',
    'paginator',
    'filters' => null,
    'placeholder' => 'Search records...',
])

@php
    $filters ??= \App\Support\AdminTable::filters($resource);
    $exportQuery = request()->except('page');
    $hasControls = request()->filled('q')
        || request()->filled('date_from')
        || request()->filled('date_to')
        || collect(array_keys($filters))->contains(fn ($key) => request()->filled($key));
    $activeFilterCount = collect(['q', 'date_from', 'date_to', ...array_keys($filters)])
        ->filter(fn ($key) => request()->filled($key))
        ->count();
@endphp

<div
    class="mb-5"
    x-data="{ exportOpen: false, filterOpen: false }"
    x-on:keydown.escape.window="filterOpen = false; exportOpen = false"
>
    <!-- Compact mobile trigger -->
    <div class="lg:hidden bg-white rounded-xl border border-border shadow-sm p-3">
        <button
            type="button"
            x-on:click="filterOpen = true"
            class="w-full flex items-center justify-between gap-3 px-4 py-3 bg-primary text-white rounded-lg font-medium text-sm shadow-sm"
        >
            <span class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                Search, Filter &amp; Export
                @if($activeFilterCount)
                    <span class="inline-flex items-center justify-center min-w-5 h-5 px-1.5 rounded-full bg-white text-primary text-xs font-bold">{{ $activeFilterCount }}</span>
                @endif
            </span>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </button>
        <p class="mt-2 text-xs text-center text-secondary-text">
            {{ number_format($paginator->total()) }} {{ \Illuminate\Support\Str::plural('record', $paginator->total()) }}
        </p>
    </div>

    <!-- Desktop toolbar -->
    <div class="hidden lg:block bg-white rounded-xl border border-border shadow-sm p-4">
        <form method="GET" action="{{ url()->current() }}" x-ref="tableFilters">
            <div class="flex flex-col xl:flex-row gap-3 xl:items-center">
                <div class="relative flex-1 min-w-[220px]">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-secondary-text" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ $placeholder }}" class="w-full pl-10 pr-3 py-2.5 text-sm border-border rounded-lg focus:border-primary focus:ring-primary" x-on:input.debounce.600ms="$refs.tableFilters.requestSubmit()">
                </div>

                <div class="flex flex-wrap gap-2">
                    @foreach($filters as $name => $filter)
                        <x-admin.entity-filter-select
                            :name="$name"
                            :filter="$filter"
                            x-on:change="$refs.tableFilters.requestSubmit()"
                        />
                    @endforeach

                    <input type="date" name="date_from" value="{{ request('date_from') }}" title="Created from" aria-label="Created from" class="text-sm border-border rounded-lg focus:border-primary focus:ring-primary" x-on:change="$refs.tableFilters.requestSubmit()">
                    <input type="date" name="date_to" value="{{ request('date_to') }}" title="Created to" aria-label="Created to" class="text-sm border-border rounded-lg focus:border-primary focus:ring-primary" x-on:change="$refs.tableFilters.requestSubmit()">

                    <select name="per_page" aria-label="Rows per page" class="text-sm border-border rounded-lg focus:border-primary focus:ring-primary" x-on:change="$refs.tableFilters.requestSubmit()">
                        @foreach(\App\Support\AdminTable::PER_PAGE_OPTIONS as $size)
                            <option value="{{ $size }}" @selected((int) request('per_page', 15) === $size)>{{ $size }} rows</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    @if($hasControls)
                        <a href="{{ url()->current() }}" class="px-3 py-2.5 text-sm font-medium text-secondary-text border border-border rounded-lg hover:bg-gray-50 transition">Reset</a>
                    @endif

                    <div class="relative" x-on:click.outside="exportOpen = false">
                        <button type="button" x-on:click="exportOpen = ! exportOpen" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-white bg-primary rounded-lg hover:bg-primary-hover transition shadow-sm">
                            Export
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-cloak x-show="exportOpen" x-transition class="absolute right-0 z-30 mt-2 w-44 bg-white border border-border rounded-lg shadow-lg overflow-hidden">
                            <a href="{{ route('admin.exports', array_merge(['resource' => $resource, 'format' => 'csv'], $exportQuery)) }}" class="block px-4 py-2.5 text-sm text-primary-text hover:bg-gray-50">Export CSV</a>
                            <a href="{{ route('admin.exports', array_merge(['resource' => $resource, 'format' => 'pdf'], $exportQuery)) }}" class="block px-4 py-2.5 text-sm text-primary-text hover:bg-gray-50">Export PDF</a>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <div class="mt-3 pt-3 border-t border-border flex flex-wrap items-center justify-between gap-2 text-xs text-secondary-text">
            <span>
                @if($paginator->total())
                    Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ number_format($paginator->total()) }} records
                @else
                    No matching records
                @endif
            </span>
            @if($hasControls)
                <span>Filters and exports use the same result set.</span>
            @endif
        </div>
    </div>

    <!-- Mobile bottom-sheet modal -->
    <div x-cloak x-show="filterOpen" x-transition.opacity class="fixed inset-0 z-[80] bg-black/50 lg:hidden" x-on:click="filterOpen = false"></div>
    <div
        x-cloak
        x-show="filterOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="translate-y-full"
        x-transition:enter-end="translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="translate-y-0"
        x-transition:leave-end="translate-y-full"
        class="fixed inset-x-0 bottom-0 z-[90] lg:hidden"
        role="dialog"
        aria-modal="true"
        aria-label="Search, filter and export records"
    >
        <form method="GET" action="{{ url()->current() }}" class="bg-white rounded-t-2xl shadow-2xl max-h-[90vh] flex flex-col">
            <div class="flex justify-center pt-3"><span class="w-10 h-1 rounded-full bg-gray-300"></span></div>
            <div class="flex items-center justify-between px-5 py-4 border-b border-border">
                <div>
                    <h3 class="font-heading font-semibold text-lg text-primary-text">Search &amp; Filters</h3>
                    <p class="text-xs text-secondary-text">{{ number_format($paginator->total()) }} matching {{ \Illuminate\Support\Str::plural('record', $paginator->total()) }}</p>
                </div>
                <button type="button" x-on:click="filterOpen = false" class="p-2 -mr-2 text-secondary-text hover:text-primary-text" aria-label="Close filters">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="overflow-y-auto px-5 py-5 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-primary-text mb-1.5">Search</label>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ $placeholder }}" class="w-full text-sm border-border rounded-lg focus:border-primary focus:ring-primary">
                </div>

                @foreach($filters as $name => $filter)
                    <div>
                        <label class="block text-sm font-medium text-primary-text mb-1.5">{{ $filter['label'] }}</label>
                        <x-admin.entity-filter-select
                            :name="$name"
                            :filter="$filter"
                            full-width
                            select-class="w-full text-sm border-border rounded-lg focus:border-primary focus:ring-primary"
                        />
                    </div>
                @endforeach

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-primary-text mb-1.5">From date</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full text-sm border-border rounded-lg focus:border-primary focus:ring-primary">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-primary-text mb-1.5">To date</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full text-sm border-border rounded-lg focus:border-primary focus:ring-primary">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-primary-text mb-1.5">Rows per page</label>
                    <select name="per_page" class="w-full text-sm border-border rounded-lg focus:border-primary focus:ring-primary">
                        @foreach(\App\Support\AdminTable::PER_PAGE_OPTIONS as $size)
                            <option value="{{ $size }}" @selected((int) request('per_page', 15) === $size)>{{ $size }} rows</option>
                        @endforeach
                    </select>
                </div>

                <div class="pt-4 border-t border-border">
                    <p class="text-xs font-semibold uppercase tracking-wider text-secondary-text mb-3">Export current results</p>
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('admin.exports', array_merge(['resource' => $resource, 'format' => 'csv'], $exportQuery)) }}" class="text-center px-4 py-2.5 border border-border rounded-lg text-sm font-medium text-primary-text hover:bg-gray-50">CSV</a>
                        <a href="{{ route('admin.exports', array_merge(['resource' => $resource, 'format' => 'pdf'], $exportQuery)) }}" class="text-center px-4 py-2.5 border border-border rounded-lg text-sm font-medium text-primary-text hover:bg-gray-50">PDF</a>
                    </div>
                </div>
            </div>

            <div class="flex gap-3 px-5 py-4 border-t border-border bg-white pb-[max(1rem,env(safe-area-inset-bottom))]">
                @if($hasControls)
                    <a href="{{ url()->current() }}" class="flex-1 text-center px-4 py-3 border border-border rounded-xl text-sm font-medium text-secondary-text">Reset</a>
                @endif
                <button type="submit" class="flex-1 px-4 py-3 bg-primary text-white rounded-xl text-sm font-medium hover:bg-primary-hover shadow-sm">Apply Filters</button>
            </div>
        </form>
    </div>
</div>
