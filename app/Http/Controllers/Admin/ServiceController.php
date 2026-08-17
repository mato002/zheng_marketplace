<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Country;
use App\Models\Service;
use App\Models\ServiceGalleryImage;
use App\Models\User;
use App\Support\AdminTable;
use App\Support\AdminVisibility;
use App\Support\StoredUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $services = AdminTable::query('services', $request)
            ->latest()
            ->paginate(AdminTable::perPage($request))
            ->withQueryString();
        $categories = Category::where('is_active', true)->get();
        $countries = Country::orderBy('name')->get();
        return view('admin.services.index', compact('services', 'categories', 'countries'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        $countries = Country::orderBy('name')->get();
        $sellers = User::whereIn('role', ['admin', 'seller'])->orderBy('name')->get();

        return view('admin.services.create', compact('categories', 'countries', 'sellers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'country_id' => 'nullable|exists:countries,id',
            'seller_id' => 'nullable|exists:users,id',
            'price' => 'nullable|numeric|min:0',
            'price_type' => 'required|in:fixed,contact',
            'delivery_time' => 'required|string|max:255',
            'featured_image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'document_file' => 'nullable|file|mimes:pdf,doc,docx,zip,jpg,jpeg,png|max:20480',
            'is_digital_download' => 'boolean',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'is_featured' => 'boolean',
            'status' => 'required|in:active,draft,archived',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'gallery_images' => 'nullable|array|max:12',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $this->assertDigitalDocumentPricing($request, $validated);
        $this->assertDocumentCategoryRequirements($request, $validated);

        $validated['slug'] = Str::slug($validated['title']);
        
        $originalSlug = $validated['slug'];
        $count = 1;
        while (Service::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = "{$originalSlug}-{$count}";
            $count++;
        }

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_digital_download'] = $request->boolean('is_digital_download');
        unset($validated['document_file']);

        $publicFiles = [];
        $privateFiles = [];
        DB::beginTransaction();

        try {
            if ($request->hasFile('featured_image')) {
                $validated['featured_image'] = StoredUpload::storeOrFail(
                    $request->file('featured_image'),
                    'services/featured',
                    'featured_image'
                );
                $publicFiles[] = $validated['featured_image'];
            }

            if ($request->hasFile('document_file')) {
                $file = $request->file('document_file');
                $validated['document_path'] = StoredUpload::storeOrFail(
                    $file,
                    'services/documents',
                    'document_file',
                    'local'
                );
                $privateFiles[] = $validated['document_path'];
                $validated['document_original_name'] = $file->getClientOriginalName();
                $validated['is_digital_download'] = true;
            }

            $service = Service::create($validated);

            foreach ($request->file('gallery_images', []) as $index => $image) {
                $path = StoredUpload::storeOrFail(
                    $image,
                    'services/gallery',
                    "gallery_images.{$index}"
                );
                $publicFiles[] = $path;
                $service->galleryImages()->create([
                    'image_path' => $path,
                    'sort_order' => $index,
                ]);
            }

            DB::commit();
        } catch (\Throwable $exception) {
            DB::rollBack();
            foreach ($publicFiles as $path) {
                StoredUpload::delete($path);
            }
            foreach ($privateFiles as $path) {
                StoredUpload::delete($path, 'local');
            }
            throw $exception;
        }

        return redirect()->route('admin.services.index')->with('success', 'Service created successfully.');
    }

    public function show(Service $service)
    {
        return redirect()->route('admin.services.edit', $service);
    }

    public function edit(Service $service)
    {
        $categories = Category::where('is_active', true)->get();
        $countries = Country::orderBy('name')->get();
        $sellers = User::whereIn('role', ['admin', 'seller'])->orderBy('name')->get();

        return view('admin.services.edit', compact('service', 'categories', 'countries', 'sellers'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'country_id' => 'nullable|exists:countries,id',
            'seller_id' => 'nullable|exists:users,id',
            'price' => 'nullable|numeric|min:0',
            'price_type' => 'required|in:fixed,contact',
            'delivery_time' => 'required|string|max:255',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'document_file' => 'nullable|file|mimes:pdf,doc,docx,zip,jpg,jpeg,png|max:20480',
            'remove_document' => 'nullable|boolean',
            'is_digital_download' => 'boolean',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'is_featured' => 'boolean',
            'status' => 'required|in:active,draft,archived',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'gallery_images' => 'nullable|array|max:12',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $this->assertDigitalDocumentPricing($request, $validated, $service);
        $this->assertDocumentCategoryRequirements($request, $validated, $service);

        if ($validated['title'] !== $service->title) {
            $validated['slug'] = Str::slug($validated['title']);
            $originalSlug = $validated['slug'];
            $count = 1;
            while (Service::where('slug', $validated['slug'])->where('id', '!=', $service->id)->exists()) {
                $validated['slug'] = "{$originalSlug}-{$count}";
                $count++;
            }
        }

        $newFeaturedImage = null;
        $oldFeaturedImage = null;
        if ($request->hasFile('featured_image')) {
            $newFeaturedImage = StoredUpload::storeOrFail(
                $request->file('featured_image'),
                'services/featured',
                'featured_image'
            );
            $validated['featured_image'] = $newFeaturedImage;
            $oldFeaturedImage = $service->featured_image;
        }

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_digital_download'] = $request->boolean('is_digital_download');

        $newDocument = null;
        $oldDocument = null;
        if ($request->hasFile('document_file')) {
            $file = $request->file('document_file');
            $newDocument = StoredUpload::storeOrFail(
                $file,
                'services/documents',
                'document_file',
                'local'
            );
            $validated['document_path'] = $newDocument;
            $validated['document_original_name'] = $file->getClientOriginalName();
            $validated['is_digital_download'] = true;
            $oldDocument = $service->document_path;
        } elseif ($request->boolean('remove_document') && $service->document_path) {
            $validated['document_path'] = null;
            $validated['document_original_name'] = null;
            $validated['is_digital_download'] = false;
            $oldDocument = $service->document_path;
        }

        unset($validated['document_file'], $validated['remove_document']);

        try {
            $service->update($validated);
        } catch (\Throwable $exception) {
            StoredUpload::delete($newFeaturedImage);
            StoredUpload::delete($newDocument, 'local');
            throw $exception;
        }

        StoredUpload::delete($oldFeaturedImage);
        StoredUpload::delete($oldDocument, 'local');

        if ($request->hasFile('gallery_images')) {
            $nextSortOrder = ((int) $service->galleryImages()->max('sort_order')) + 1;
            $newGalleryPaths = [];
            DB::beginTransaction();

            try {
                foreach ($request->file('gallery_images') as $index => $image) {
                    $path = StoredUpload::storeOrFail(
                        $image,
                        'services/gallery',
                        "gallery_images.{$index}"
                    );
                    $newGalleryPaths[] = $path;
                    $service->galleryImages()->create([
                        'image_path' => $path,
                        'sort_order' => $nextSortOrder + $index,
                    ]);
                }

                DB::commit();
            } catch (\Throwable $exception) {
                DB::rollBack();
                foreach ($newGalleryPaths as $path) {
                    StoredUpload::delete($path);
                }
                throw $exception;
            }
        }

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }

    public function toggleVisibility(Service $service)
    {
        $service->update([
            'status' => AdminVisibility::toggleActiveStatus($service->status),
        ]);

        return AdminVisibility::flashToggleResult(
            $service->title,
            AdminVisibility::isPublishedStatus($service->status)
        );
    }

    public function destroy(Service $service)
    {
        StoredUpload::delete($service->featured_image);
        StoredUpload::delete($service->document_path, 'local');
        foreach ($service->galleryImages as $galleryImage) {
            StoredUpload::delete($galleryImage->image_path);
        }
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully.');
    }

    public function destroyGalleryImage(Service $service, ServiceGalleryImage $galleryImage)
    {
        abort_unless($galleryImage->service_id === $service->id, 404);

        StoredUpload::delete($galleryImage->image_path);
        $galleryImage->delete();

        return back()->with('success', 'Gallery image removed successfully.');
    }

    /**
     * Admin preview/download of the attached digital document.
     */
    public function downloadDocument(Service $service): StreamedResponse
    {
        abort_unless($service->hasDocument(), 404);

        return Storage::disk('local')->download(
            $service->document_path,
            $service->document_original_name ?: basename($service->document_path)
        );
    }

    /**
     * Pay-to-download products must have a fixed amount buyers can pay.
     */
    private function assertDigitalDocumentPricing(Request $request, array $validated, ?Service $service = null): void
    {
        $isDigital = $request->hasFile('document_file')
            || $request->boolean('is_digital_download')
            || ($service?->hasDocument() && ! $request->boolean('remove_document'));

        if (! $isDigital) {
            return;
        }

        if (($validated['price_type'] ?? null) !== 'fixed' || ! isset($validated['price']) || (float) $validated['price'] <= 0) {
            throw ValidationException::withMessages([
                'price' => 'Digital documents require a fixed price greater than 0 so buyers can pay to unlock the download.',
            ]);
        }
    }

    /**
     * Active Document Services listings must include a file and a purchasable price.
     */
    private function assertDocumentCategoryRequirements(Request $request, array $validated, ?Service $service = null): void
    {
        if (($validated['status'] ?? null) !== 'active') {
            return;
        }

        $category = Category::find($validated['category_id'] ?? null);
        if (! $category || $category->slug !== 'document-services') {
            return;
        }

        $hasDocument = $request->hasFile('document_file')
            || ($service?->hasDocument() && ! $request->boolean('remove_document'));

        if (! $hasDocument) {
            throw ValidationException::withMessages([
                'document_file' => 'Active Document Services must include a downloadable file (template) buyers unlock after payment.',
            ]);
        }

        if (($validated['price_type'] ?? null) !== 'fixed' || ! isset($validated['price']) || (float) $validated['price'] <= 0) {
            throw ValidationException::withMessages([
                'price' => 'Document Services require a fixed price. Buyers pay this amount to unlock the download.',
            ]);
        }
    }
}
