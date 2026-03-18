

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

<form action="{{ route('user.Message') }}" method="post" class="mx-auto mt-5 p-4 border rounded shadow-lg" style="max-width: 500px; background-color: #f4f4f4;">
    @csrf
    <h2 class="text-center mb-4">Contact Us</h2>
    <div class="mb-4">
        <label for="username" class="form-label">Username:</label>
        <input type="text" class="form-control" id="username" value="{{ session()->get('user')->name }}" required readonly>
    </div>
    <div class="mb-4">
        <label for="email" class="form-label">Email:</label>
        <input type="email" class="form-control" id="email" value="{{ session()->get('user')->email }}" required readonly>
    </div>
    <div class="mb-4">
        <label for="message" class="form-label">Message:</label>
        <textarea class="form-control" id="message" name="msg" rows="6" placeholder="Type your message here..." required></textarea>
    </div>
    <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-secondary w-100 me-2">Send</button>
        <button type="reset" class="btn btn-light w-100 ms-2">Cancel</button>
    </div>
</form>
@endsection 
