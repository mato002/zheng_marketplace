@props([
    'action',
    'published' => false,
    'publishedLabel' => 'Published',
    'hiddenLabel' => 'Hidden',
    'disabled' => false,
    'disabledLabel' => null,
])

@if($disabled)
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border bg-secondary-text/10 text-secondary-text border-border">
        {{ $disabledLabel ?? $hiddenLabel }}
    </span>
@else
    <form action="{{ $action }}" method="POST" class="inline">
        @csrf
        @method('PATCH')
        <button
            type="submit"
            class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full text-xs font-medium border transition {{ $published ? 'bg-success/10 text-success border-success/20 hover:bg-success/20' : 'bg-secondary-text/10 text-secondary-text border-border hover:bg-gray-200' }}"
            title="{{ $published ? 'Click to hide from website' : 'Click to publish on website' }}"
        >
            <span class="relative inline-flex h-4 w-7 rounded-full transition {{ $published ? 'bg-success' : 'bg-gray-300' }}">
                <span class="absolute top-0.5 h-3 w-3 rounded-full bg-white shadow transition-all {{ $published ? 'left-3.5' : 'left-0.5' }}"></span>
            </span>
            {{ $published ? $publishedLabel : $hiddenLabel }}
        </button>
    </form>
@endif
