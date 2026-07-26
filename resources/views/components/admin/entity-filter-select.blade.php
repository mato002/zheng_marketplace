@props([
    'name',
    'filter',
    'selected' => null,
    'selectClass' => 'min-w-[130px] text-sm border-border rounded-lg focus:border-primary focus:ring-primary',
    'fullWidth' => false,
])

@php
    $createType = $filter['quick_create'] ?? \App\Support\AdminQuickCreate::typeForField($name);
    $selectId = 'admin_filter_'.$name;
@endphp

<div @class(['flex items-stretch gap-1', 'w-full' => $fullWidth])>
    <select
        id="{{ $selectId }}"
        name="{{ $name }}"
        aria-label="{{ $filter['label'] }}"
        @if($createType) data-quick-select="{{ $createType }}" @endif
        @class([$selectClass, 'w-full' => $fullWidth, 'min-w-0 flex-1' => $createType && ! $fullWidth])
        {{ $attributes }}
    >
        <option value="">All {{ $filter['label'] }}</option>
        @foreach($filter['options'] as $value => $label)
            <option value="{{ $value }}" @selected((string) ($selected ?? request($name)) === (string) $value)>{{ $label }}</option>
        @endforeach
    </select>
    @if($createType)
        <button
            type="button"
            title="Add {{ $createType }}"
            class="inline-flex items-center justify-center w-9 flex-shrink-0 rounded-lg border border-primary/30 bg-primary/5 text-primary hover:bg-primary hover:text-white transition"
            x-on:click.prevent="$store.quickCreate.open('{{ $createType }}', '{{ $selectId }}')"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        </button>
    @endif
</div>
