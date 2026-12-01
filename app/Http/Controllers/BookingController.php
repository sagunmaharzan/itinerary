<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Itinerary;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = $request->user()->bookings()->with('itinerary')->latest()->paginate(10);
        return view('bookings.index', compact('bookings'));
    }

    public function store(Request $request, Itinerary $itinerary)
    {
        abort_unless($request->user()->id === $itinerary->user_id, 403);
        $data = $request->validate(['special_request' => 'nullable|string|max:1000']);
        $itinerary->load('items');
        abort_if($itinerary->items->isEmpty(), 422, 'Add at least one destination before booking.');

        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'itinerary_id' => $itinerary->id,
            'booking_code' => 'NE-' . strtoupper(Str::random(8)),
            'travellers' => $itinerary->travellers,
            'total_amount_npr' => $itinerary->estimated_total_npr,
            'status' => 'pending',
            'special_request' => $data['special_request'] ?? null,
        ]);

        return redirect()->route('bookings.index')->with('success', 'Booking request submitted. Reference: ' . $booking->booking_code);
    }
}
