@extends('layouts.app')
@section('title', 'My itineraries')
@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4"><h1 class="fw-bold">My itineraries</h1><a href="{{ route('itineraries.create') }}" class="btn btn-warning">+ Create itinerary</a></div>
    <div class="table-responsive bg-white rounded shadow-sm"><table class="table align-middle mb-0"><thead><tr><th>Trip</th><th>Dates</th><th>Destinations</th><th>Estimate</th><th></th></tr></thead><tbody>
    @forelse($itineraries as $trip)<tr><td class="fw-semibold">{{ $trip->title }}</td><td>{{ $trip->start_date->format('d M Y') }} – {{ $trip->end_date->format('d M Y') }}</td><td>{{ $trip->items_count }}</td><td>रु. {{ number_format((float)$trip->estimated_total_npr) }}</td><td><a href="{{ route('itineraries.show',$trip) }}" class="btn btn-sm btn-outline-dark">Open</a></td></tr>
    @empty <tr><td colspan="5" class="text-center py-5">You haven't created an itinerary yet.</td></tr>@endforelse
    </tbody></table></div><div class="mt-3">{{ $itineraries->links() }}</div>
</div>
@endsection
