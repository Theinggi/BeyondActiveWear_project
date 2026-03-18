{{-- @extends('admin.layout')
@section('content')
<table class="table table-dark text-light mt-5">
    <thead>
      <tr>
        <th>Username</th>
        <th>Email</th>
        <th>Message</th>
        <th>Remove</th>
      </tr>
    </thead>
    <tbody>
        @foreach ($messages as $message)
            <tr>
                <td>{{$message->name}}</td>
                <td>{{$message->email}}</td>
                <td>{{$message->msg}}</td>
                <td><a href="{{route('message.Delete',$message->id)}}" class="btn bg-danger text-light">Delete</a></td>
            </tr>
        
        @endforeach
    </tbody>
    </table>
@endsection --}}

@extends('admin.layout')
@section('content')
<br>
<br>
<br>
<br>
<div class="container mt-5">
    <h2 class="text-center text-dark mb-4">User Messages</h2>

    @if($messages->count() > 0)
        <div class="row">
            @foreach ($messages as $message)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card "  style="background-color:  rgba(224, 127, 176, 0.5)">
                        <div class="card-body">
                            <h5 class="card-title">{{$message->name}}</h5>
                            <h6 class="card-subtitle mb-2 text-muted">{{$message->email}}</h6>
                            <p class="card-text">{{$message->msg}}</p>
                            <div class="d-flex justify-content-between">
                                <a href="{{route('message.Delete', $message->id)}}" class="btn btn-dark">Delete</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <h3 class="text-danger text-center mt-5">No Messages Found!</h3>
    @endif
</div>

<style>
    .card {
        transition: transform 0.2s;
    }
    .card:hover {
        transform: scale(1.05); /* Slightly enlarge card on hover */
    }
</style>

@endsection
