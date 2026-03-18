@extends('Theinggi.layout')
@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<form action="{{ route('login.Post') }}" method="post" class="mx-auto mt-5 p-4 border rounded shadow-lg" style="max-width: 400px; background-color: #ffffff;">
    @csrf
    <h2 class="text-center mb-4 text-secondary">Sign In</h2>
    
    <div class="mb-4 position-relative">
        <label for="email" class="form-label">Email Address</label>
        <div class="input-group">
            <span class="input-group-text bg-secondary border-0"><i class="bi bi-envelope"></i></span>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="Email" required>
        </div>
        @error('email')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>
    
    <div class="mb-4 position-relative">
        <label for="password" class="form-label">Password</label>
        <div class="input-group">
            <span class="input-group-text bg-secondary border-0"><i class="bi bi-lock"></i></span>
            <input type="password" class="form-control @error('password') is-invali @enderror" id="password" name="password" placeholder="Password" required>
        </div>
        @error('password')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>
    
    <div class="d-grid gap-2 mb-3">
        <button type="submit" class="btn btn-secondary btn-block"><i class="bi bi-box-arrow-in-right"></i> Login</button>
    </div>
    
    <div class="text-center">
        <p>Don't have an account? <a href="{{ route('register') }}" class="text-decoration-none text-secondary">Sign up</a></p>
    </div>
</form>
@endsection
