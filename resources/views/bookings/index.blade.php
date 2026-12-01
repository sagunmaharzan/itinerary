@extends('layouts.app')
@section('title', 'My bookings')
@section('content')
<div class="container py-5"><h1 class="fw-bold mb-4">My bookings</h1><div class="table-responsive bg-white rounded shadow-sm"><table class="table align-middle"><thead><tr><th>Reference</th><th>Itinerary</th><th>Travellers</th><th>Amount</th><th>Status</th></tr></thead><tbody>
@forelse($bookings as $booking)<tr><td>{{ $booking->booking_code }}</td><td>{{ $booking->itinerary->title }}</td><td>{{ $booking->travellers }}</td><td>रु. {{ number_format((float)$booking->total_amount_npr) }}</td><td><span class="badge text-bg-{{ $booking->status === 'confirmed' ? 'success' : ($booking->status === 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($booking->status) }}</span></td></tr>
@empty<tr><td colspan="5" class="text-center py-5">No bookings yet.</td></tr>@endforelse
</tbody></table></div>{{ $bookings->links() }}</div>
@endsection
