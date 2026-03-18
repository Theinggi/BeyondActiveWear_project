{{-- @extends('admin.layout')
@section('content')
<form action="{{route('updateProfile')}}" method="post" style="width:500px" class="m-auto mt-5 ">
    @csrf
    @foreach($admins as $admin)
<div class="mb-3 ">
    <label class="form-label">Username</label>
    <input type="text" class="form-control" name="name" value="{{$admin->name}} " required>
  </div>
  <div class="mb-3 ">
    <label class="form-label">Email address</label>
    <input type="email" class="form-control" name="email" value="{{$admin->email}} " required>
  </div>
  <div class="mb-3">
    <label class="form-label">Password</label>
    <input type="password" class="form-control" name="password" value="{{$admin->password}} " required>
  </div>

 
  <div class="input-group w-50 mt-2">
    <input type="submit" class="form-control bg-danger text-light me-3" value="Update">
    <input type="reset" class="form-control bg-danger text-light " value="cancel">
  </div>
  @endforeach
</form>

@endsection --}}

@extends('admin.layout')
@section('content')
<br>
<br>
<br>

<div class="container mt-5">
    <h2 class="text-center text-dark mb-4">Update Profile</h2>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card bg-dark text-light shadow-lg">
                <div class="card-body p-4">
                    <form action="{{ route('updateProfile') }}" method="post">
                        @csrf
                        @foreach($admins as $admin)
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control border-0 shadow-sm" name="name" value="{{ $admin->name }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control border-0 shadow-sm" name="email" value="{{ $admin->email }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control border-0 shadow-sm" name="password" placeholder="Leave blank to keep current password">
                            </div>
                        @endforeach

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <button type="submit" class="btn btn-light px-4 py-2 rounded-pill shadow">Update</button>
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
