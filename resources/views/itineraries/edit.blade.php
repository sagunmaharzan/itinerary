@extends('layouts.app')
@section('title', $itinerary->exists ? 'Edit itinerary' : 'Create itinerary')
@section('content')
<div class="container py-5"><div class="row justify-content-center"><div class="col-lg-9">
<h1 class="fw-bold mb-4">{{ $itinerary->exists ? 'Edit itinerary' : 'Create your Nepal trip' }}</h1>
<form method="POST" action="{{ $itinerary->exists ? route('itineraries.update',$itinerary) : route('itineraries.store') }}" class="card border-0 shadow-sm p-4">
@csrf @if($itinerary->exists) @method('PUT') @endif
<div class="mb-3"><label class="form-label">Trip title</label><input name="title" class="form-control" required value="{{ old('title',$itinerary->title) }}" placeholder="e.g. Pokhara and Kathmandu adventure"></div>
<div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2">{{ old('description',$itinerary->description) }}</textarea></div>
<div class="row"><div class="col-md-4 mb-3"><label class="form-label">Start date</label><input type="date" name="start_date" class="form-control" required value="{{ old('start_date',$itinerary->start_date?->format('Y-m-d')) }}"></div>
<div class="col-md-4 mb-3"><label class="form-label">End date</label><input type="date" name="end_date" class="form-control" required value="{{ old('end_date',$itinerary->end_date?->format('Y-m-d')) }}"></div>
<div class="col-md-4 mb-3"><label class="form-label">Travellers</label><input type="number" min="1" max="50" name="travellers" class="form-control" required value="{{ old('travellers',$itinerary->travellers ?: 1) }}"></div></div>
<label class="form-label fw-semibold">Choose destinations (selection order becomes Day 1, Day 2, etc.)</label>
<div class="row g-2 mb-3">@foreach($destinations as $destination)
<div class="col-md-6"><label class="border rounded p-3 d-flex gap-2 w-100"><input type="checkbox" name="destination_ids[]" value="{{ $destination->id }}" @checked(in_array($destination->id, old('destination_ids', $itinerary->items->pluck('destination_id')->all())))><span><strong>{{ $destination->name }}</strong><br><small class="text-secondary">{{ $destination->location }} · रु. {{ number_format((float)$destination->estimated_cost) }}</small></span></label></div>
@endforeach</div>
@foreach($errors->all() as $error)<div class="text-danger small">{{ $error }}</div>@endforeach
<button class="btn btn-warning btn-lg">{{ $itinerary->exists ? 'Save changes' : 'Create itinerary' }}</button>
</form></div></div></div>
@endsection
