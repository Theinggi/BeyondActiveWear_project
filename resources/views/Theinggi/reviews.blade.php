{{-- @extends('Theinggi.layout')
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
<form action="{{route('saveReview')}}" method="post" style="width:500px" class="m-auto mt-5">
    @csrf
    <div class="mb-3">
        <label  class="form-label">Username:</label>
        <input type="text" class="form-control" value="{{session()->get('user')->name}}" required>
    </div>
    <div class="mb-3">
        <label  class="form-label">Email:</label>
        <input type="email" class="form-control" value="{{session()->get('user')->email}}" required>
    </div>
    <div class="mb-3">
        <label  class="form-label">Review:</label>
        <textarea class="form-control" rows="6"  name="msg" required></textarea>
    </div>
    <div class="input-group w-50 m-auto">
        <input type="submit" class="form-control bg-secondary text-light me-3" value="Send">
        <input type="reset" class="form-control bg-secondary text-light me-3" value="Cancel">
  </div>
</form>
@endsection --}}

@extends('Theinggi.layout')
@section('content')
@if($errors->any())
  <div class="alert alert-warning text-danger">
    <ul>
    @foreach($errors->all() as $error)
      <li>{{ $error }}</li>
    @endforeach
    </ul>
  </div>
@endif 

<form action="{{ route('saveReview') }}" method="post" class="mx-auto mt-5 p-4 shadow-sm rounded" style="max-width: 500px; background-color: #f8f9fa;">
    @csrf
    <div class="mb-4">
        <label for="username" class="form-label">Username:</label>
        <input type="text" class="form-control" id="username" value="{{ session()->get('user')->name }}" required readonly>
    </div>
    <div class="mb-4">
        <label for="email" class="form-label">Email:</label>
        <input type="email" class="form-control" id="email" value="{{ session()->get('user')->email }}" required readonly>
    </div>
    <div class="mb-4">
        <label for="review" class="form-label">Review:</label>
        <textarea class="form-control" id="review" name="msg" rows="6" placeholder="Write your review here..." required></textarea>
    </div>
    <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-secondary w-100 me-2">Send</button>
        <button type="reset" class="btn btn-light w-100 ms-2">Cancel</button>
    </div>
</form>
@endsection
