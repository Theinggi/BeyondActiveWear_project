{{-- @extends('admin.layout')
@section('content')
@if($errors->any())
  <div class="alert alert-warning   text-danger">
    <ul>
    @foreach($errors->all() as $error)
    <li>{{$error}}</li>
  @endforeach
    </ul>

  </div>
@endif
<form action="{{route('create')}}" method="post" style="width:500px" class="m-auto mt-5 ">
    @csrf
<div class="mb-3 ">
    <label class="form-label">Username</label>
    <input type="text" class="form-control" name="name">
  </div>
  <div class="mb-3 ">
    <label class="form-label">Email address</label>
    <input type="email" class="form-control" name="email" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Password</label>
    <input type="password" class="form-control" name="password" required>
  </div>

 
  <div class="input-group w-50 mt-2">
    <input type="submit" class="form-control bg-danger text-light me-3" value="Register">
    <input type="reset" class="form-control bg-danger text-light " value="cancel">
  </div>
</form>

@endsection --}}



{{-- @extends('admin.layout')
@section('content')
@if($errors->any())
  <div class="alert alert-warning text-danger border border-danger rounded p-2">
    <ul class="mb-0">
      @foreach($errors->all() as $error)
        <li>{{$error}}</li>
      @endforeach
    </ul>
  </div>
@endif
<form action="{{route('create')}}" method="post" style="max-width: 450px" class="m-auto mt-5 p-4 shadow-sm rounded bg-light">
    @csrf
    <div class="mb-4">
        <label class="form-label fw-bold text-primary">Username</label>
        <input type="text" class="form-control border border-primary rounded-pill" name="name" placeholder="Enter your username">
    </div>
    <div class="mb-4">
        <label class="form-label fw-bold text-primary">Email Address</label>
        <input type="email" class="form-control border border-primary rounded-pill" name="email" placeholder="Enter your email" required>
    </div>
    <div class="mb-4">
        <label class="form-label fw-bold text-primary">Password</label>
        <input type="password" class="form-control border border-primary rounded-pill" name="password" placeholder="Enter your password" required>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <input type="submit" class="btn btn-success px-4 py-2 rounded-pill" value="Register">
        <input type="reset" class="btn btn-secondary px-4 py-2 rounded-pill" value="Cancel">
    </div>
</form>
@endsection --}}

{{-- @extends('admin.layout')
@section('content')
@if($errors->any())
  <div class="alert alert-danger rounded-lg shadow-sm p-3">
    <ul class="mb-0">
      @foreach($errors->all() as $error)
        <li class="text-dark fw-bold">{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif
<form action="{{ route('create') }}" method="post" class="m-auto mt-5" style="max-width: 600px;">
    @csrf
    <div class="mb-4 position-relative">
        <label class="form-label d-block text-muted">Username</label>
        <input type="text" class="form-control border-0 shadow-sm py-3" name="name" placeholder="Enter your username">
        <div class="position-absolute top-50 end-0 translate-middle-y pe-3">
            <i class="bi bi-person-fill text-secondary"></i>
        </div>
    </div>
    <div class="mb-4 position-relative">
        <label class="form-label d-block text-muted">Email Address</label>
        <input type="email" class="form-control border-0 shadow-sm py-3" name="email" placeholder="Enter your email" required>
        <div class="position-absolute top-50 end-0 translate-middle-y pe-3">
            <i class="bi bi-envelope-fill text-secondary"></i>
        </div>
    </div>
    <div class="mb-4 position-relative">
        <label class="form-label d-block text-muted">Password</label>
        <input type="password" class="form-control border-0 shadow-sm py-3" name="password" placeholder="Enter your password" required>
        <div class="position-absolute top-50 end-0 translate-middle-y pe-3">
            <i class="bi bi-lock-fill text-secondary"></i>
        </div>
    </div>
    <div class="d-flex justify-content-between align-items-center mt-4">
        <button type="submit" class="btn btn-secondary px-4 py-2 rounded-pill shadow">Register</button>
        <button type="reset" class="btn btn-outline-secondary px-4 py-2 rounded-pill">Cancel</button>
    </div>
</form>
@endsection
 --}}
 
 @extends('admin.layout')
@section('content')
<br>
<br>
<br>

<div class="container mt-5">
    <h2 class="text-center text-dark mb-4">Create Your Account</h2>

    @if($errors->any())
        <div class="alert alert-danger rounded-lg shadow-sm p-3">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li class="text-dark fw-bold">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card bg-dark text-light shadow-lg">
                <div class="card-body p-5">
                    <form action="{{ route('create') }}" method="post">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control border-0 shadow-sm" name="name" placeholder="Enter your username" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control border-0 shadow-sm" name="email" placeholder="Enter your email" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control border-0 shadow-sm" name="password" placeholder="Enter your password" required>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <button type="submit" class="btn btn-light px-4 py-2 rounded-pill shadow">Register</button>
                            <button type="reset" class="btn btn-outline-light px-4 py-2 rounded-pill">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 1rem;
    }
    .form-control {
        border-radius: 0.5rem;
    }
    .btn-light {
        background-color: #6c757d; /* Bootstrap secondary color */
        color: white;
    }
    .btn-outline-light {
        color: white;
        border: 1px solid white;
    }
</style>

@endsection

