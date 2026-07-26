<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use App\Support\StoredUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    public function index(): View
    {
        $slides = HeroSlide::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.hero-slides.index', compact('slides'));
    }

    public function create(): View
    {
        $nextSortOrder = (HeroSlide::max('sort_order') ?? 0) + 1;

        return view('admin.hero-slides.create', compact('nextSortOrder'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);
        $validated['is_active'] = $request->boolean('is_active');

        $newImage = null;
        if ($request->hasFile('image')) {
            $newImage = StoredUpload::storeOrFail(
                $request->file('image'),
                'hero-slides',
                'image'
            );
            $validated['image_path'] = $newImage;
            $validated['image_url'] = null;
        }

        unset($validated['image']);

        try {
            HeroSlide::create($validated);
        } catch (\Throwable $exception) {
            StoredUpload::delete($newImage);
            throw $exception;
        }

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('success', 'Hero slide created successfully.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        return view('admin.hero-slides.edit', compact('heroSlide'));
    }

    public function update(Request $request, HeroSlide $heroSlide): RedirectResponse
    {
        $validated = $this->validated($request, $heroSlide);
        $validated['is_active'] = $request->boolean('is_active');

        $newImage = null;
        $oldImageToDelete = null;

        if ($request->hasFile('image')) {
            $newImage = StoredUpload::storeOrFail(
                $request->file('image'),
                'hero-slides',
                'image'
            );
            $validated['image_path'] = $newImage;
            $validated['image_url'] = null;
            $oldImageToDelete = $heroSlide->image_path;
        } elseif ($request->filled('image_url') && $request->input('image_url') !== $heroSlide->image_url) {
            $oldImageToDelete = $heroSlide->image_path;
            $validated['image_path'] = null;
        } elseif (! $request->filled('image_url')) {
            unset($validated['image_url']);
        }

        unset($validated['image']);

        try {
            $heroSlide->update($validated);
        } catch (\Throwable $exception) {
            StoredUpload::delete($newImage);
            throw $exception;
        }

        StoredUpload::delete($oldImageToDelete);

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('success', 'Hero slide updated successfully.');
    }

    public function toggle(HeroSlide $heroSlide): RedirectResponse
    {
        $heroSlide->update(['is_active' => ! $heroSlide->is_active]);

        return back()->with('success', $heroSlide->is_active
            ? 'Hero slide is now visible.'
            : 'Hero slide is now hidden.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        $this->deleteStoredImage($heroSlide);
        $heroSlide->delete();

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('success', 'Hero slide deleted successfully.');
    }

    private function validated(Request $request, ?HeroSlide $heroSlide = null): array
    {
        $imageRequired = ! $heroSlide?->imageUrl();

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'highlighted_text' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => [$imageRequired ? 'required_without:image_url' : 'nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
            'image_url' => [$imageRequired ? 'required_without:image' : 'nullable', 'nullable', 'url', 'max:2048'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    private function deleteStoredImage(HeroSlide $heroSlide): void
    {
        if ($heroSlide->image_path) {
            StoredUpload::delete($heroSlide->image_path);
        }
    }
}
