<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Itinerary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ItineraryController extends Controller
{
    public function index(Request $request)
    {
        $itineraries = $request->user()->itineraries()->withCount('items')->latest()->paginate(10);
        return view('itineraries.index', compact('itineraries'));
    }

    public function create()
    {
        $destinations = Destination::where('is_active', true)->orderBy('name')->get();
        return view('itineraries.create', compact('destinations'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'nullable|string',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'travellers' => 'required|integer|min:1|max:50',
            'destination_ids' => 'required|array|min:1',
            'destination_ids.*' => 'required|exists:destinations,id',
        ]);

        $itinerary = DB::transaction(function () use ($request, $data) {
            $trip = $request->user()->itineraries()->create([
                'title' => $data['title'], 'description' => $data['description'] ?? null,
                'start_date' => $data['start_date'], 'end_date' => $data['end_date'],
                'travellers' => $data['travellers'], 'status' => 'planned',
            ]);
            $start = \Illuminate\Support\Carbon::parse($data['start_date']);
            foreach ($data['destination_ids'] as $index => $destinationId) {
                $destination = Destination::where('is_active', true)->findOrFail($destinationId);
                $day = $index + 1;
                $visitDate = $start->copy()->addDays($day - 1);
                if ($visitDate->gt($data['end_date'])) break;
                $trip->items()->create([
                    'destination_id' => $destination->id,
                    'day_number' => $day, 'visit_date' => $visitDate,
                    'estimated_cost_npr' => $destination->estimated_cost,
                ]);
            }
            $trip->recalculateTotal();
            return $trip;
        });

        return redirect()->route('itineraries.show', $itinerary)->with('success', 'Your itinerary has been created.');
    }

    public function show(Request $request, Itinerary $itinerary)
    {
        $this->authorizeOwner($request, $itinerary);
        $itinerary->load('items.destination.category', 'bookings');
        return view('itineraries.show', compact('itinerary'));
    }

    public function edit(Request $request, Itinerary $itinerary)
    {
        $this->authorizeOwner($request, $itinerary);
        $destinations = Destination::where('is_active', true)->orderBy('name')->get();
        $itinerary->load('items');
        return view('itineraries.edit', compact('itinerary', 'destinations'));
    }

    public function update(Request $request, Itinerary $itinerary)
    {
        $this->authorizeOwner($request, $itinerary);
        $data = $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'travellers' => 'required|integer|min:1|max:50',
            'destination_ids' => 'required|array|min:1',
            'destination_ids.*' => 'exists:destinations,id',
        ]);

        DB::transaction(function () use ($itinerary, $data) {
            $itinerary->update([
                'title' => $data['title'], 'description' => $data['description'] ?? null,
                'start_date' => $data['start_date'], 'end_date' => $data['end_date'],
                'travellers' => $data['travellers'],
            ]);
            $itinerary->items()->delete();
            $start = \Illuminate\Support\Carbon::parse($data['start_date']);
            foreach ($data['destination_ids'] as $index => $id) {
                $destination = Destination::where('is_active', true)->findOrFail($id);
                $day = $index + 1;
                $date = $start->copy()->addDays($day - 1);
                if ($date->gt($data['end_date'])) break;
                $itinerary->items()->create([
                    'destination_id' => $id, 'day_number' => $day, 'visit_date' => $date,
                    'estimated_cost_npr' => $destination->estimated_cost,
                ]);
            }
            $itinerary->recalculateTotal();
        });

        return redirect()->route('itineraries.show', $itinerary)->with('success', 'Itinerary updated.');
    }

    public function destroy(Request $request, Itinerary $itinerary)
    {
        $this->authorizeOwner($request, $itinerary);
        $itinerary->delete();
        return redirect()->route('itineraries.index')->with('success', 'Itinerary deleted.');
    }

    private function authorizeOwner(Request $request, Itinerary $itinerary): void
    {
        abort_unless($request->user()->id === $itinerary->user_id, 403);
    }
}
