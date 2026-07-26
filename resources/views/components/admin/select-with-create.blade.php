@props([
    'label',
    'name',
    'id',
    'createType',
    'options',
    'selected' => null,
    'required' => false,
    'placeholder' => 'Select an option',
    'emptyLabel' => null,
])

<div>
    <x-input-label :for="$id" :value="$label" />
    <div class="mt-1 flex items-stretch gap-2">
        <select
            id="{{ $id }}"
            name="{{ $name }}"
            data-quick-select="{{ $createType }}"
            @if($required) required @endif
            class="block w-full min-w-0 border-border focus:border-primary focus:ring-primary rounded-md shadow-sm text-primary-text"
        >
            @if($emptyLabel !== null)
                <option value="">{{ $emptyLabel }}</option>
            @else
                <option value="">{{ $placeholder }}</option>
            @endif
            @foreach($options as $option)
                <option value="{{ $option->id }}" @selected((string) old($name, $selected) === (string) $option->id)>{{ $option->name }}</option>
            @endforeach
        </select>
        <button
            type="button"
            title="Add {{ $createType }}"
            class="inline-flex items-center justify-center w-10 flex-shrink-0 rounded-md border border-primary/30 bg-primary/5 text-primary hover:bg-primary hover:text-white transition"
            x-on:click.prevent="$store.quickCreate.open('{{ $createType }}', '{{ $id }}')"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        </button>
    </div>
    <x-input-error :messages="$errors->get($name)" class="mt-2" />
</div>
