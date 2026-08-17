@props([
    'resource',
])

@php
    $actions = \App\Support\AdminBulkActions::actionLabels($resource);
    $bulkFormId = 'bulk-form-'.preg_replace('/[^a-z0-9-]/', '-', $resource);
@endphp

@if($actions === [])
    {{ $slot }}
@else
    <div
        x-data="adminBulkForm(@js($bulkFormId))"
        x-on:change="refreshCount()"
        data-bulk-form-id="{{ $bulkFormId }}"
    >
        <form
            id="{{ $bulkFormId }}"
            method="POST"
            action="{{ route('admin.bulk', $resource) }}"
            x-ref="bulkForm"
            x-on:submit="if (!submitBulk($event)) $event.preventDefault()"
            data-turbo="false"
        >
            @csrf

            <div
                x-show="count > 0"
                x-cloak
                class="mb-4 flex flex-wrap items-center gap-3 rounded-xl border border-primary/20 bg-primary/5 px-4 py-3"
            >
                <span class="text-sm font-medium text-primary-text">
                    <span x-text="count"></span> selected
                </span>

                <select
                    name="action"
                    x-model="action"
                    required
                    class="text-sm border-border rounded-lg focus:border-primary focus:ring-primary min-w-[12rem]"
                >
                    <option value="">Choose bulk action…</option>
                    @foreach($actions as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>

                <button
                    type="submit"
                    class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-hover transition text-sm font-medium shadow-sm"
                >
                    Apply
                </button>

                <button
                    type="button"
                    x-on:click="clearSelection()"
                    class="text-sm text-secondary-text hover:text-primary-text font-medium"
                >
                    Clear selection
                </button>
            </div>
        </form>

        <div x-ref="bulkTable">
            {{ $slot }}
        </div>
    </div>
@endif
