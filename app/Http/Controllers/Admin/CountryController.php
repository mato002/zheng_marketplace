<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Support\AdminTable;
use App\Support\AdminVisibility;
use App\Support\CountryCatalog;
use App\Support\StoredUpload;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function index(Request $request)
    {
        $countries = AdminTable::query('countries', $request)
            ->latest()
            ->paginate(AdminTable::perPage($request))
            ->withQueryString();

        $totalInCatalog = count(CountryCatalog::all());
        $missingFromCatalog = max(0, $totalInCatalog - Country::query()->count());

        return view('admin.countries.index', compact('countries', 'totalInCatalog', 'missingFromCatalog'));
    }

    public function catalog(Request $request): JsonResponse
    {
        $existing = Country::query()
            ->pluck('iso_code')
            ->map(fn (string $code) => strtoupper($code))
            ->all();

        $results = collect(CountryCatalog::search($request->string('q')->toString(), 20))
            ->map(fn (array $country) => [
                'name' => $country['name'],
                'iso_code' => $country['iso_code'],
                'flag_url' => CountryCatalog::flagUrl($country['iso_code']),
                'exists' => in_array($country['iso_code'], $existing, true),
            ])
            ->values();

        return response()->json(['results' => $results]);
    }

    public function importAll(Request $request)
    {
        $result = CountryCatalog::syncMissing($request->boolean('active', false));

        $message = $result['imported'] > 0
            ? "Imported {$result['imported']} countries with flags. {$result['skipped']} were already in the system."
            : 'All catalog countries are already in the system.';

        return redirect()
            ->route('admin.countries.index')
            ->with('success', $message);
    }

    public function create()
    {
        return view('admin.countries.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'iso_code' => 'required|string|size:2|unique:countries,iso_code',
            'flag' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'boolean',
        ]);

        $validated['iso_code'] = strtoupper($validated['iso_code']);

        $newFlag = null;
        if ($request->hasFile('flag')) {
            $newFlag = StoredUpload::storeOrFail(
                $request->file('flag'),
                'countries',
                'flag'
            );
            $validated['flag'] = $newFlag;
        }

        $validated['is_active'] = $request->has('is_active') ? true : false;
        $validated = CountryCatalog::applyDefaultFlag($validated);

        try {
            Country::create($validated);
        } catch (\Throwable $exception) {
            StoredUpload::delete($newFlag);
            throw $exception;
        }

        return redirect()->route('admin.countries.index')->with('success', 'Country created successfully.');
    }

    public function edit(Country $country)
    {
        return view('admin.countries.edit', compact('country'));
    }

    public function update(Request $request, Country $country)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'iso_code' => 'required|string|size:2|unique:countries,iso_code,' . $country->id,
            'flag' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'boolean',
        ]);

        $validated['iso_code'] = strtoupper($validated['iso_code']);

        $newFlag = null;
        $oldFlag = $country->flag;
        if ($request->hasFile('flag')) {
            $newFlag = StoredUpload::storeOrFail(
                $request->file('flag'),
                'countries',
                'flag'
            );
            $validated['flag'] = $newFlag;
        }

        $validated['is_active'] = $request->has('is_active') ? true : false;

        try {
            $country->update($validated);
        } catch (\Throwable $exception) {
            StoredUpload::delete($newFlag);
            throw $exception;
        }

        if ($newFlag) {
            StoredUpload::delete($oldFlag);
        }

        return redirect()->route('admin.countries.index')->with('success', 'Country updated successfully.');
    }

    public function toggleVisibility(Country $country)
    {
        $country->update(['is_active' => ! $country->is_active]);

        return AdminVisibility::flashToggleResult($country->name, $country->is_active);
    }

    public function destroy(Country $country)
    {
        StoredUpload::delete($country->flag);
        $country->delete();

        return redirect()->route('admin.countries.index')->with('success', 'Country deleted successfully.');
    }
}
