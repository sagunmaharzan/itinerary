@extends('layouts.app')
@section('title', $package->title)
@section('content')
<div class="container py-5"><div class="row g-4"><div class="col-lg-7"><img class="img-fluid rounded-4 w-100 detail-img" src="{{ $package->image ? asset('storage/'.$package->image) : 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?w=1200' }}" alt="{{ $package->title }}"></div><div class="col-lg-5"><h1 class="fw-bold">{{ $package->title }}</h1><p>{{ $package->duration_days }} days</p><p>{{ $package->description }}</p><h3 class="text-success">रु. {{ number_format((float)$package->price_npr) }}</h3><p class="text-secondary">Package price shown in NPR. Contact the operator to confirm inclusions and availability.</p><a href="{{ route('destinations.index') }}" class="btn btn-warning">Explore destinations</a></div></div></div>
@endsection
