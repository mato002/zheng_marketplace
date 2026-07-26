<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\AdminTable;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageController extends Controller
{
    public function index(Request $request)
    {
        $pages = AdminTable::query('pages', $request)
            ->latest()
            ->paginate(AdminTable::perPage($request))
            ->withQueryString();

        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['slug'] = $this->uniqueSlug($validated['slug'] ?? null, $validated['title']);

        Page::create($validated);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Page created successfully.');
    }

    public function show(Page $page)
    {
        return view('admin.pages.show', compact('page'));
    }

    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $validated = $this->validated($request, $page);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['slug'] = $this->uniqueSlug($validated['slug'] ?? null, $validated['title'], $page->id);

        $page->update($validated);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Page updated successfully.');
    }

    public function toggleVisibility(Page $page)
    {
        $page->update(['is_active' => ! $page->is_active]);

        return back()->with(
            'success',
            $page->is_active
                ? "\"{$page->title}\" is now published on the website."
                : "\"{$page->title}\" is now hidden from the website."
        );
    }

    public function destroy(Page $page)
    {
        $page->delete();

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Page deleted successfully.');
    }

    private function validated(Request $request, ?Page $page = null): array
    {
        $request->merge([
            'slug' => $request->filled('slug') ? $request->input('slug') : null,
        ]);

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('pages', 'slug')->ignore($page?->id),
            ],
            'content' => ['required', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    private function uniqueSlug(?string $slug, string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($slug ?: $title) ?: 'page';
        $candidate = $base;
        $i = 1;

        while (
            Page::where('slug', $candidate)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $candidate = $base . '-' . $i++;
        }

        return $candidate;
    }
}
