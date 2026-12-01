@extends('layouts.app')
@section('title', 'Tour packages')
@section('content')
<div class="container py-5"><h1 class="fw-bold mb-4">Nepal tour packages</h1><div class="row g-4">
@forelse($packages as $package)
<div class="col-md-6 col-lg-4"><div class="card h-100 border-0 shadow-sm"><img class="card-img-top destination-img" src="{{ $package->image ? asset('storage/'.$package->image) : 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?w=900' }}" alt="{{ $package->title }}"><div class="card-body"><h5>{{ $package->title }}</h5><p class="text-secondary">{{ $package->duration_days }} days</p><p>{{ Str::limit($package->description, 120) }}</p><h5 class="text-success">रु. {{ number_format((float)$package->price_npr) }}</h5></div></div></div>
@empty<p>No tour packages available yet.</p>@endforelse
</div><div class="mt-4">{{ $packages->links() }}</div></div>
@endsection
