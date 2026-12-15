@php($editing = $editing ?? false)
@php($service = $service ?? null)
@php($value = fn (string $key, mixed $default = '') => old($key, $service?->{$key} ?? $default))
<div class="grid gap-5 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label for="title" class="mb-1 block text-sm font-medium">Listing title</label>
        <input id="title" name="title" value="{{ $value('title') }}" required maxlength="255" class="form-input w-full">
        @error('title')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="category_id" class="mb-1 block text-sm font-medium">Category</label>
        <select id="category_id" name="category_id" required class="form-select w-full">
            <option value="">Choose a category</option>
            @foreach($categories as $category)<option value="{{ $category->id }}" @selected((string)$value('category_id') === (string)$category->id)>{{ $category->name }}</option>@endforeach
        </select>
        @error('category_id')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="country_id" class="mb-1 block text-sm font-medium">Country (optional)</label>
        <select id="country_id" name="country_id" class="form-select w-full">
            <option value="">Global / not applicable</option>
            @foreach($countries as $country)<option value="{{ $country->id }}" @selected((string)$value('country_id') === (string)$country->id)>{{ $country->name }}</option>@endforeach
        </select>
        @error('country_id')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="price_type" class="mb-1 block text-sm font-medium">Pricing</label>
        <select id="price_type" name="price_type" x-data x-on:change="$dispatch('price-type-changed', $event.target.value)" required class="form-select w-full">
            <option value="fixed" @selected($value('price_type', 'fixed') === 'fixed')>Fixed price (USD)</option>
            <option value="contact" @selected($value('price_type') === 'contact')>Contact for price</option>
        </select>
        @error('price_type')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="price" class="mb-1 block text-sm font-medium">Price (USD)</label>
        <input id="price" name="price" type="number" step="0.01" min="0" value="{{ $value('price') }}" class="form-input w-full">
        @error('price')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="delivery_time" class="mb-1 block text-sm font-medium">Expected delivery time</label>
        <input id="delivery_time" name="delivery_time" value="{{ $value('delivery_time') }}" required maxlength="255" placeholder="e.g. 2 business days" class="form-input w-full">
        @error('delivery_time')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="featured_image" class="mb-1 block text-sm font-medium">Listing image {{ $editing ? '(optional)' : '' }}</label>
        <input id="featured_image" name="featured_image" type="file" accept="image/jpeg,image/png,image/webp" {{ $editing ? '' : 'required' }} class="block w-full text-sm">
        @if($editing)<p class="mt-1 text-xs text-secondary-text">Current: {{ basename($service->featured_image) }}</p>@endif
        @error('featured_image')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
    </div>
    <div class="sm:col-span-2">
        <label for="description" class="mb-1 block text-sm font-medium">Description</label>
        <textarea id="description" name="description" rows="7" required maxlength="20000" class="form-textarea w-full">{{ $value('description') }}</textarea>
        @error('description')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
    </div>
    <div class="sm:col-span-2">
        <label for="requirements" class="mb-1 block text-sm font-medium">Buyer requirements (optional)</label>
        <textarea id="requirements" name="requirements" rows="3" maxlength="10000" class="form-textarea w-full">{{ $value('requirements') }}</textarea>
        @error('requirements')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
    </div>
    <div class="sm:col-span-2 rounded-xl border border-border p-4">
        <label class="flex items-start gap-3">
            <input type="checkbox" name="is_digital_download" value="1" @checked(old('is_digital_download', $service?->is_digital_download)) class="mt-1 rounded border-border text-primary">
            <span><span class="block text-sm font-medium">Deliver a downloadable file after purchase</span><span class="mt-1 block text-xs text-secondary-text">Requires a fixed price greater than $0.00.</span></span>
        </label>
        <label for="document_file" class="mb-1 mt-4 block text-sm font-medium">Download file {{ $editing ? '(optional replacement)' : '(optional)' }}</label>
        <input id="document_file" name="document_file" type="file" accept=".pdf,.doc,.docx,.zip,.jpg,.jpeg,.png" class="block w-full text-sm">
        @if($editing && $service->hasDocument())
            <label class="mt-3 flex items-center gap-2 text-sm text-danger"><input type="checkbox" name="remove_document" value="1"> Remove the current downloadable file</label>
        @endif
        @error('document_file')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
        @error('is_digital_download')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
    </div>
</div>
