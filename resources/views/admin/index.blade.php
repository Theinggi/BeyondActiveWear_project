 

@extends('admin.loginLayout')
@section('content')
<br>
<br>
<br>
@if($errors->any())
  <div class="alert alert-warning text-secondary border border-secondary rounded p-2">
    <ul class="mb-0">
      @foreach($errors->all() as $error)
        <li>{{$error}}</li>
      @endforeach
    </ul>
  </div>
@endif
<form action="{{route('indexPost')}}" method="post" style="max-width: 400px" class="m-auto mt-5 p-4 shadow rounded bg-light">
@csrf

  <div class="mb-4">
    <label class="form-label fw-bold text-dark">Email Address</label>
    <input type="email" class="form-control border border-secondary rounded-pill" name="email" placeholder="Enter your email" required>
  </div>
  <div class="mb-4">
    <label class="form-label fw-bold text-">Password</label>
    <input type="password" class="form-control border border-secondary rounded-pill" name="password" placeholder="Enter your password" required>
  </div>
  <div class="d-flex justify-content-center mt-4">
    <input type="submit" class="btn btn-secondary px-5 py-2 rounded-pill" value="Login">
  </div>
</form>
@endsection 


