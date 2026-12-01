<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\TourPackage;

class HomeController extends Controller
{
    public function index()
    {
        $destinations = Destination::with('category')->where('is_active', true)
            ->where('is_featured', true)->latest()->take(6)->get();
        $packages = TourPackage::where('is_active', true)->latest()->take(3)->get();
        return view('home', compact('destinations', 'packages'));
    }
}
