<?php

namespace App\Http\Controllers\Frontend\Seller;

use App\Http\Controllers\Controller;
use App\Models\Service;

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
}
