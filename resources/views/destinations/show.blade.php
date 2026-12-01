@extends('layouts.app')
@section('title', $destination->name)
@section('content')
<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-7"><img class="img-fluid rounded-4 w-100 detail-img" src="{{ $destination->image ? asset('storage/'.$destination->image) : 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?w=1200' }}" alt="{{ $destination->name }}"></div>
        <div class="col-lg-5"><span class="badge text-bg-warning">{{ $destination->category->name }}</span><h1 class="fw-bold mt-3">{{ $destination->name }}</h1><p class="text-secondary">{{ $destination->location }} @if($destination->district), {{ $destination->district }}@endif</p><p>{{ $destination->description }}</p><h4 class="text-success">रु. {{ number_format((float)$destination->estimated_cost) }}</h4><p class="text-secondary">Estimated cost per traveller • Best time: {{ $destination->best_time ?: 'Ask locally' }}</p>
            @auth <a href="{{ route('itineraries.create') }}" class="btn btn-warning btn-lg">Add to a new itinerary</a> @else <a href="{{ route('login') }}" class="btn btn-warning btn-lg">Login to plan a trip</a> @endauth
        </div>
    </div>
</div>
@endsection
