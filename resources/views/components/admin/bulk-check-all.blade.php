<th scope="col" class="px-4 py-4 w-10">
    <input
        type="checkbox"
        data-bulk-check-all
        class="rounded border-border text-primary focus:ring-primary"
        aria-label="Select all on this page"
        x-on:change="toggleAll($event.target.checked)"
    >
</th>
