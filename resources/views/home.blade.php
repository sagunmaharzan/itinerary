@extends('layouts.app')
@section('title', 'Explore Nepal')
@section('content')
<section class="hero-section">
    <div class="container py-5">
        <div class="row min-vh-50 align-items-center">
            <div class="col-lg-8 text-white">
                <span class="badge text-bg-warning mb-3">Your journey starts here</span>
                <h1 class="display-3 fw-bold">Discover the beauty of Nepal</h1>
                <p class="lead mb-4">Explore mountains, heritage, lakes and wildlife. Build your own travel itinerary.</p>
                <a href="{{ route('destinations.index') }}" class="btn btn-warning btn-lg">Explore destinations</a>
                @auth <a href="{{ route('itineraries.create') }}" class="btn btn-outline-light btn-lg ms-2">Plan my trip</a> @endauth
            </div>
        </div>
    </div>
</section>
<section class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-4"><div><p class="text-warning fw-bold mb-1">EXPLORE</p><h2 class="fw-bold">Popular destinations</h2></div><a href="{{ route('destinations.index') }}">View all →</a></div>
    <div class="row g-4">
        @forelse($destinations as $destination)
        <div class="col-md-6 col-lg-4"><div class="card h-100 shadow-sm border-0 destination-card">
            <img class="card-img-top destination-img" src="{{ $destination->image ? asset('storage/'.$destination->image) : 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?w=900' }}" alt="{{ $destination->name }}">
            <div class="card-body"><span class="badge text-bg-light">{{ $destination->category->name }}</span><h5 class="mt-2">{{ $destination->name }}</h5><p class="text-secondary">{{ $destination->location }}</p>
            <!-- <p class="fw-semibold">From रु. {{ number_format((float)$destination->estimated_cost) }}</p> -->
            <a href="{{ route('destinations.show', $destination) }}" class="btn btn-outline-dark">Explore</a></div>
        </div></div>
        @empty <p>No featured destinations yet. Add some from the admin panel.</p> @endforelse
    </div>
</section>
@endsection
