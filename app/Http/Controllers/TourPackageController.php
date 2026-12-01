<?php

namespace App\Http\Controllers;

use App\Models\TourPackage;

class TourPackageController extends Controller
{
    public function index()
    {
        $packages = TourPackage::where('is_active', true)->latest()->paginate(9);
        return view('packages.index', compact('packages'));
    }

    public function show(TourPackage $package)
    {
        abort_unless($package->is_active, 404);
        return view('packages.show', compact('package'));
    }
}
