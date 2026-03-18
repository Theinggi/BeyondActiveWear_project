@extends('Theinggi.layout')
@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
@if($errors->any())
  <div class="alert alert-danger">
    <ul>
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="d-flex justify-content-center align-items-center ">
  <div class="card shadow-lg" style="width: 100%; max-width: 450px;">
    {{-- <div class="card-header bg-secondary text-white text-center">
      <h3 class="mb-0">Register</h3>
    </div> --}}
    <div class="card-body p-4">
      <form action="{{ route('registerPost') }}" method="post">
        @csrf

        <div class="mb-3">
          <label for="name" class="form-label">Username</label>
          <div class="input-group">
            <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Enter your username" value="{{ old('name') }}" required>
          </div>
          @error('name')
            <div class="invalid-feedback">
              {{ $message }}
            </div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email Address</label>
          <div class="input-group">
            <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="Enter your email" value="{{ old('email') }}" required>
          </div>
          @error('email')
            <div class="invalid-feedback">
              {{ $message }}
            </div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <div class="input-group">
            <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Enter your password" required>
          </div>
          @error('password')
            <div class="invalid-feedback">
              {{ $message }}
            </div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="password_confirmation" class="form-label">Confirm Password</label>
          <div class="input-group">
            <span class="input-group-text bg-light"><i class="bi bi-check2-square"></i></span>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm your password" required>
          </div>
        </div>
        
        <div class="d-grid gap-2">
          <button type="submit" class="btn btn-secondary btn-block">Register</button>
          <button type="reset" class="btn btn-secondary btn-block">Cancel</button>
        </div>
      </form>
    </div>
    <div class="card-footer text-center">
      <p class="mb-0">Already have an account? <a href="{{ route('login') }}" class="text-decoration-none">Login</a></p>
    </div>
  </div>
</div>
@endsection

