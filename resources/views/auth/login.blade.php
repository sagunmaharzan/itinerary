@extends('layouts.app')
@section('title','Login')
@section('content')
<div class="container py-5"><div class="row justify-content-center"><div class="col-md-5"><div class="card border-0 shadow-sm p-4"><h2 class="fw-bold mb-4">Welcome back</h2><form method="POST" action="{{ route('login.store') }}">@csrf
<div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
<div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
<div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label for="remember">Remember me</label></div>
@error('email')<p class="text-danger">{{ $message }}</p>@enderror
<button class="btn btn-warning w-100">Login</button></form><p class="mt-3 mb-0">No account? <a href="{{ route('register') }}">Register</a></p></div></div></div></div>
@endsection
