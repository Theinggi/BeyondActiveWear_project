{{-- @extends('admin.layout')
@section('content')
<div class="bg-ones">
<table class="table table-info text-dark mt-5">
    <thead>
      <tr>
        <th>Username</th>
        <th>Email</th>
        <th>Remove</th>
      </tr>
    </thead>
    <tbody>
        @foreach ($users as $user)
            <tr>
                <td>{{$user->name}}</td>
                <td>{{$user->email}}</td>
                <td><a href="{{route('delete',$user->id)}}" class="btn bg-secondary text-dark">Delete</a></td>
            </tr>
        
        @endforeach
    </tbody>
    </table>
    <div>{{$users->links()}}</div>
  </div>
@endsection --}}


@extends('admin.layout')
@section('content')
<br>
<br>
<br>
<div class="container mt-5">
    <div class="row">
        @foreach ($users as $user)
        <div class="col-md-4">
            <div class="card text-dark mb-3 shadow" style="background-color:  rgba(224, 127, 176, 0.5)">
                <div class="card-body">
                    <h5 class="card-title">{{ $user->name }}</h5>
                    <p class="card-text"><strong>Email:</strong> {{ $user->email }}</p>
                    <a href="{{ route('delete', $user->id) }}" class="btn btn-dark btn-sm">Remove User</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="d-flex justify-content-center mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection
