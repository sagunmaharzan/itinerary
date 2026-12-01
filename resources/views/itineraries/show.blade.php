@extends('layouts.app')
@section('title', $itinerary->title)
@section('content')
<div class="container py-5">
<div class="d-flex flex-wrap justify-content-between gap-3 align-items-center"><div><h1 class="fw-bold">{{ $itinerary->title }}</h1><p class="text-secondary">{{ $itinerary->start_date->format('d M Y') }} – {{ $itinerary->end_date->format('d M Y') }} · {{ $itinerary->travellers }} traveller(s)</p></div><div><a href="{{ route('itineraries.edit',$itinerary) }}" class="btn btn-outline-dark">Edit</a>
<form class="d-inline" method="POST" action="{{ route('itineraries.destroy',$itinerary) }}" onsubmit="return confirm('Delete this itinerary?')">@csrf @method('DELETE')<button class="btn btn-outline-danger">Delete</button></form></div></div>
@if($itinerary->description)<p>{{ $itinerary->description }}</p>@endif
<div class="card border-0 shadow-sm my-4"><div class="card-body"><h5>Estimated destination cost</h5><div class="display-6 fw-bold text-success">रु. {{ number_format((float)$itinerary->estimated_total_npr,2) }}</div><small class="text-secondary">Destination estimates only; transport, meals and accommodation may be extra.</small></div></div>
<h3 class="mb-3">Your day-by-day plan</h3>
@forelse($itinerary->items as $item)
<div class="card border-0 shadow-sm mb-3"><div class="card-body d-flex gap-3"><span class="badge text-bg-warning align-self-start">Day {{ $item->day_number }}</span><div><h5>{{ $item->destination->name }}</h5><p class="text-secondary mb-1">{{ $item->visit_date->format('d M Y') }} · {{ $item->destination->location }}</p><p class="mb-0">{!! $item->activity ?: $item->destination->description !!}</p><small>Estimate: रु. {{ number_format((float)$item->estimated_cost_npr) }}</small></div></div></div>
@empty <p>No destinations selected.</p>@endforelse
<form method="POST" action="{{ route('bookings.store',$itinerary) }}" class="card p-4 border-0 shadow-sm mt-4">@csrf<h4>Request a booking</h4><p class="text-secondary">An administrator will review your request. No payment is collected online.</p><textarea name="special_request" class="form-control mb-3" placeholder="Special requests (optional)"></textarea><button class="btn btn-warning">Submit booking request</button></form>
</div>
@endsection
