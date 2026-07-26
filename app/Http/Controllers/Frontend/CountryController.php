<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function index()
    {
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        return view('frontend.countries.index', compact('countries'));
    }

    public function show($iso_code)
    {
        $country = Country::where('iso_code', strtoupper($iso_code))
            ->where('is_active', true)
            ->firstOrFail();

        $services = $country->services()->with('category')
            ->where('status', 'active')
            ->latest()
            ->paginate(16);

        return view('frontend.countries.show', compact('country', 'services'));
    }
}
