<?php

namespace App\Http\Controllers\Frontend\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Country;
use App\Models\Service;
use App\Support\StoredUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::with(['category', 'country'])
            ->where('seller_id', auth()->id())
            ->latest()
            ->paginate(20);

        return view('frontend.seller.services.index', compact('services'));
    }

    public function create()
    {
        return view('frontend.seller.services.create', $this->formData());
    }

    public function store(Request $request)
    {
        $validated = $this->validatedListing($request);
        $validated['seller_id'] = auth()->id();
        $validated['slug'] = $this->uniqueSlug($validated['title']);
        $validated['status'] = 'draft';
        $validated['is_featured'] = false;
        $validated['is_digital_download'] = $request->boolean('is_digital_download');

        $featuredImage = null;
        $documentPath = null;

        try {
            $featuredImage = StoredUpload::storeOrFail($request->file('featured_image'), 'services/featured', 'featured_image');
            $validated['featured_image'] = $featuredImage;

            if ($request->hasFile('document_file')) {
                $documentPath = StoredUpload::storeOrFail($request->file('document_file'), 'services/documents', 'document_file', 'local');
                $validated['document_path'] = $documentPath;
                $validated['document_original_name'] = $request->file('document_file')->getClientOriginalName();
                $validated['is_digital_download'] = true;
            }

            $service = Service::create($validated);
        } catch (\Throwable $exception) {
            StoredUpload::delete($featuredImage);
            StoredUpload::delete($documentPath, 'local');
            throw $exception;
        }

        return redirect()->route('seller.services.index')->with('success', 'Listing submitted for admin review. It will appear publicly after approval.');
    }

    public function edit(Service $service)
    {
        $this->authorizeSellerListing($service);

        return view('frontend.seller.services.edit', $this->formData() + ['service' => $service]);
    }

    public function update(Request $request, Service $service)
    {
        $this->authorizeSellerListing($service);
        $validated = $this->validatedListing($request, $service);
        $oldImage = $service->featured_image;
        $oldDocument = $service->document_path;
        $validated['is_featured'] = $service->is_featured;
        $validated['is_digital_download'] = $request->boolean('is_digital_download');
        $validated['status'] = 'draft';

        $newImage = null;
        $newDocument = null;
        if ($request->hasFile('featured_image')) {
            $newImage = StoredUpload::storeOrFail($request->file('featured_image'), 'services/featured', 'featured_image');
            $validated['featured_image'] = $newImage;
        }

        if ($request->hasFile('document_file')) {
            $newDocument = StoredUpload::storeOrFail($request->file('document_file'), 'services/documents', 'document_file', 'local');
            $validated['document_path'] = $newDocument;
            $validated['document_original_name'] = $request->file('document_file')->getClientOriginalName();
            $validated['is_digital_download'] = true;
        } elseif ($request->boolean('remove_document')) {
            $validated['document_path'] = null;
            $validated['document_original_name'] = null;
            $validated['is_digital_download'] = false;
        }

        if ($validated['title'] !== $service->title) {
            $validated['slug'] = $this->uniqueSlug($validated['title'], $service->id);
        }

        try {
            $service->update($validated);
        } catch (\Throwable $exception) {
            StoredUpload::delete($newImage);
            StoredUpload::delete($newDocument, 'local');
            throw $exception;
        }

        if ($newImage) {
            StoredUpload::delete($oldImage);
        }
        if ($newDocument) {
            StoredUpload::delete($oldDocument, 'local');
        } elseif ($request->boolean('remove_document')) {
            StoredUpload::delete($oldDocument, 'local');
        }

        return redirect()->route('seller.services.index')->with('success', 'Listing updated and sent back for admin review.');
    }

    public function destroy(Service $service)
    {
        $this->authorizeSellerListing($service);

        if (DB::table('order_items')->where('service_id', $service->id)->exists()) {
            $service->update(['status' => 'archived']);

            return redirect()->route('seller.services.index')->with('success', 'Listing archived because it has order history.');
        }

        StoredUpload::delete($service->featured_image);
        StoredUpload::delete($service->document_path, 'local');
        foreach ($service->galleryImages as $image) {
            StoredUpload::delete($image->image_path);
        }
        $service->delete();

        return redirect()->route('seller.services.index')->with('success', 'Listing deleted.');
    }

    public function downloadDocument(Service $service): StreamedResponse
    {
        $this->authorizeSellerListing($service);
        abort_unless($service->hasDocument(), 404);

        return Storage::disk('local')->download(
            $service->document_path,
            $service->document_original_name ?: basename($service->document_path)
        );
    }

    private function formData(): array
    {
        return [
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'countries' => Country::where('is_active', true)->orderBy('name')->get(),
        ];
    }

    private function validatedListing(Request $request, ?Service $service = null): array
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => ['required', Rule::exists('categories', 'id')->where('is_active', true)],
            'country_id' => ['nullable', Rule::exists('countries', 'id')->where('is_active', true)],
            'price' => 'nullable|numeric|min:0|max:99999999',
            'price_type' => 'required|in:fixed,contact',
            'delivery_time' => 'required|string|max:255',
            'featured_image' => [$service ? 'nullable' : 'required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'document_file' => 'nullable|file|mimes:pdf,doc,docx,zip,jpg,jpeg,png|max:20480',
            'remove_document' => 'nullable|boolean',
            'is_digital_download' => 'nullable|boolean',
            'description' => 'required|string|max:20000',
            'requirements' => 'nullable|string|max:10000',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:1000',
        ]);

        if (($request->hasFile('document_file') || $request->boolean('is_digital_download') || ($service?->hasDocument() && ! $request->boolean('remove_document')))
            && (($validated['price_type'] ?? '') !== 'fixed' || (float) ($validated['price'] ?? 0) <= 0)) {
            throw ValidationException::withMessages([
                'price' => 'Downloadable listings need a fixed price greater than zero.',
            ]);
        }

        if ($validated['price_type'] === 'contact') {
            $validated['price'] = null;
        }

        unset($validated['remove_document']);

        return $validated;
    }

    private function uniqueSlug(string $title, ?int $exceptId = null): string
    {
        $base = Str::slug($title) ?: 'listing';
        $slug = $base;
        $suffix = 1;

        while (Service::where('slug', $slug)->when($exceptId, fn ($query) => $query->whereKeyNot($exceptId))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    private function authorizeSellerListing(Service $service): void
    {
        abort_unless((int) $service->seller_id === (int) auth()->id(), 404);
    }
}
