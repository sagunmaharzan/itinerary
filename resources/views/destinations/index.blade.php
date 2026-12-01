@extends('layouts.app')
@section('title', 'Destinations')
@section('content')
<div class="container py-5">
    <h1 class="fw-bold mb-4">Explore destinations</h1>
    <form class="row g-2 mb-4" method="GET">
        <div class="col-md-6"><input name="q" value="{{ request('q') }}" class="form-control form-control-lg" placeholder="Search place, district or location"></div>
        <div class="col-md-4"><select name="category" class="form-select form-select-lg"><option value="">All categories</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(request('category')==$category->id)>{{ $category->name }}</option>@endforeach</select></div>
        <div class="col-md-2"><button class="btn btn-warning btn-lg w-100">Search</button></div>
    </form>
    <div class="row g-4">
        @forelse($destinations as $destination)
        <div class="col-md-6 col-lg-4"><div class="card h-100 border-0 shadow-sm">
            <img class="card-img-top destination-img" src="{{ $destination->image ? asset('storage/'.$destination->image) : 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?w=900' }}" alt="{{ $destination->name }}">
            <div class="card-body"><span class="badge text-bg-light">{{ $destination->category->name }}</span><h5 class="mt-2">{{ $destination->name }}</h5><p class="text-secondary">{{ $destination->location }}</p><p>Estimated cost: <strong>रु. {{ number_format((float)$destination->estimated_cost) }}</strong></p><a class="btn btn-dark" href="{{ route('destinations.show',$destination) }}">View details</a></div>
        </div></div>
        @empty <p>No destinations found.</p> @endforelse
    </div>
    <div class="mt-4">{{ $destinations->links() }}</div>
</div>
@endsection
