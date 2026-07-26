@props([
    'catalogUrl',
    'nameInputId' => 'country_name',
    'isoInputId' => 'country_iso_code',
    'nameInputName' => 'name',
    'isoInputName' => 'iso_code',
    'required' => true,
])

<div
    x-data="countryPicker(@js($catalogUrl))"
    x-on:click.outside="open = false"
    class="relative"
>
    <x-input-label for="{{ $nameInputId }}_search" :value="__('Search country catalog')" />
    <div class="relative mt-1">
        <input
            id="{{ $nameInputId }}_search"
            type="search"
            x-model="query"
            x-on:focus="openResults()"
            x-on:input.debounce.250ms="search"
            placeholder="Type a country name or ISO code, e.g. Kenya or KE"
            class="block w-full border-border focus:border-primary focus:ring-primary rounded-md shadow-sm text-primary-text"
            autocomplete="off"
        >
        <div
            x-cloak
            x-show="open && results.length"
            class="absolute z-20 mt-1 w-full max-h-56 overflow-y-auto rounded-lg border border-border bg-white shadow-lg"
        >
            <template x-for="country in results" :key="country.iso_code">
                <button
                    type="button"
                    class="flex w-full items-center gap-3 px-3 py-2 text-left border-b border-border/60 last:border-0"
                    :class="country.exists ? 'opacity-50 cursor-not-allowed bg-gray-50' : 'hover:bg-gray-50'"
                    :disabled="country.exists"
                    x-on:click="select(country)"
                >
                    <img :src="country.flag_url" :alt="country.name" class="w-8 h-6 object-cover rounded border border-border">
                    <span class="flex-1 text-sm text-primary-text" x-text="country.name"></span>
                    <span class="text-xs font-mono text-secondary-text" x-text="country.iso_code"></span>
                    <span x-show="country.exists" class="text-[10px] uppercase tracking-wide text-secondary-text">Added</span>
                </button>
            </template>
        </div>
    </div>

    <div x-show="selected" x-cloak class="mt-3 flex items-center gap-3 rounded-lg border border-primary/20 bg-primary/5 px-3 py-2">
        <img :src="selected?.flag_url" :alt="selected?.name" class="w-10 h-7 object-cover rounded border border-border">
        <div class="min-w-0">
            <p class="text-sm font-medium text-primary-text" x-text="selected?.name"></p>
            <p class="text-xs text-secondary-text">ISO: <span x-text="selected?.iso_code"></span></p>
        </div>
        <button type="button" class="ml-auto text-xs text-secondary-text hover:text-primary" x-on:click="clearSelection()">Clear</button>
    </div>

    <input type="hidden" id="{{ $nameInputId }}" name="{{ $nameInputName }}" :value="selected?.name || ''" @if($required) required @endif>
    <input type="hidden" id="{{ $isoInputId }}" name="{{ $isoInputName }}" :value="selected?.iso_code || ''" @if($required) required @endif>

    <p class="mt-2 text-xs text-secondary-text">Pick from the built-in ISO country catalog. Flags are added automatically.</p>
</div>
