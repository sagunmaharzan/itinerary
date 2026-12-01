<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $query = Destination::with('category')->where('is_active', true);
        if ($request->filled('q')) {
            $term = $request->string('q');
            $query->where(fn($q) => $q->where('name', 'like', "%{$term}%")
                ->orWhere('location', 'like', "%{$term}%")
                ->orWhere('district', 'like', "%{$term}%"));
        }
        if ($request->filled('category')) $query->where('category_id', $request->integer('category'));
        $destinations = $query->latest()->paginate(9)->withQueryString();
        $categories = Category::orderBy('name')->get();
        return view('destinations.index', compact('destinations', 'categories'));
    }

    public function show(Destination $destination)
    {
        abort_unless($destination->is_active, 404);
        $destination->load('category');
        return view('destinations.show', compact('destination'));
    }
}
