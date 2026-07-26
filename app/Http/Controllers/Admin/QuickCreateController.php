<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Country;
use App\Support\CountryCatalog;
use App\Support\StoredUpload;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class QuickCreateController extends Controller
{
    public function category(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['slug'] = $this->uniqueCategorySlug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active', true);

        $newImage = null;
        if ($request->hasFile('image')) {
            $newImage = StoredUpload::storeOrFail(
                $request->file('image'),
                'categories',
                'image'
            );
            $validated['image'] = $newImage;
        }

        try {
            $category = Category::create($validated);
        } catch (\Throwable $exception) {
            StoredUpload::delete($newImage);
            throw $exception;
        }

        return response()->json([
            'message' => 'Category created.',
            'item' => [
                'id' => $category->id,
                'label' => $category->name,
            ],
        ], 201);
    }

    public function country(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'iso_code' => 'required|string|size:2|unique:countries,iso_code',
            'flag' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['iso_code'] = strtoupper($validated['iso_code']);
        $validated['is_active'] = $request->boolean('is_active', true);

        $newFlag = null;
        if ($request->hasFile('flag')) {
            $newFlag = StoredUpload::storeOrFail(
                $request->file('flag'),
                'countries',
                'flag'
            );
            $validated['flag'] = $newFlag;
        }

        $validated = CountryCatalog::applyDefaultFlag($validated);

        try {
            $country = Country::create($validated);
        } catch (\Throwable $exception) {
            StoredUpload::delete($newFlag);
            throw $exception;
        }

        return response()->json([
            'message' => 'Country created.',
            'item' => [
                'id' => $country->id,
                'label' => $country->name,
            ],
        ], 201);
    }

    private function uniqueCategorySlug(string $name): string
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $count = 1;

        while (Category::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$count}";
            $count++;
        }

        return $slug;
    }
}
