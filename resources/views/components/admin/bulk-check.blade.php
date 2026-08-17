@props([
    'id',
    'form' => null,
])

<td {{ $attributes->merge(['class' => 'px-4 py-4 w-10']) }} onclick="event.stopPropagation()">
    <input
        type="checkbox"
        name="ids[]"
        value="{{ $id }}"
        @if($form) form="{{ $form }}" @endif
        data-bulk-check
        class="rounded border-border text-primary focus:ring-primary"
        aria-label="Select row"
    >
</td>
