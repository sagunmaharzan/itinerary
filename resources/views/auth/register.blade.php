@extends('layouts.app')
@section('title','Register')
@section('content')
<div class="container py-5"><div class="row justify-content-center"><div class="col-md-6"><div class="card border-0 shadow-sm p-4"><h2 class="fw-bold mb-4">Create your account</h2><form method="POST" action="{{ route('register.store') }}">@csrf
@foreach(['name'=>'Full name','email'=>'Email address','phone'=>'Phone number'] as $field=>$label)<div class="mb-3"><label class="form-label">{{ $label }}</label><input name="{{ $field }}" class="form-control" value="{{ old($field) }}" {{ $field==='email'?'type=email':'' }}></div>@endforeach
<div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
<div class="mb-3"><label class="form-label">Confirm password</label><input type="password" name="password_confirmation" class="form-control" required></div>
@foreach($errors->all() as $error)<p class="text-danger small">{{ $error }}</p>@endforeach
<button class="btn btn-warning w-100">Register</button></form></div></div></div></div>
@endsection
