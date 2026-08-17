<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\AdminTable;
use App\Support\AdminVisibility;
use App\Support\StoredUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = AdminTable::query('categories', $request)
            ->latest()
            ->paginate(AdminTable::perPage($request))
            ->withQueryString();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'description' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        
        // Ensure slug uniqueness
        $originalSlug = $validated['slug'];
        $count = 1;
        while (Category::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = "{$originalSlug}-{$count}";
            $count++;
        }

        $newImage = null;
        if ($request->hasFile('image')) {
            $newImage = StoredUpload::storeOrFail(
                $request->file('image'),
                'categories',
                'image'
            );
            $validated['image'] = $newImage;
        }

        $validated['is_active'] = $request->has('is_active') ? true : false;

        try {
            Category::create($validated);
        } catch (\Throwable $exception) {
            StoredUpload::delete($newImage);
            throw $exception;
        }

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'description' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        if ($validated['name'] !== $category->name) {
            $validated['slug'] = Str::slug($validated['name']);
            $originalSlug = $validated['slug'];
            $count = 1;
            while (Category::where('slug', $validated['slug'])->where('id', '!=', $category->id)->exists()) {
                $validated['slug'] = "{$originalSlug}-{$count}";
                $count++;
            }
        }

        $newImage = null;
        $oldImage = $category->image;
        if ($request->hasFile('image')) {
            $newImage = StoredUpload::storeOrFail(
                $request->file('image'),
                'categories',
                'image'
            );
            $validated['image'] = $newImage;
        }

        $validated['is_active'] = $request->has('is_active') ? true : false;

        try {
            $category->update($validated);
        } catch (\Throwable $exception) {
            StoredUpload::delete($newImage);
            throw $exception;
        }

        if ($newImage) {
            StoredUpload::delete($oldImage);
        }

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function toggleVisibility(Category $category)
    {
        $category->update(['is_active' => ! $category->is_active]);

        return AdminVisibility::flashToggleResult($category->name, $category->is_active);
    }

    public function destroy(Category $category)
    {
        StoredUpload::delete($category->image);
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
    }
}
