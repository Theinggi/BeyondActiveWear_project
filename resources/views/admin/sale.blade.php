{{-- @extends('admin.layout')
@section('content')
<table class="table table-dark text-light mt-5">
    <thead>
      <tr>
        <th>Customer</th>
        <th>Phone</th>
        <th>Address</th>
        <th>Category</th>
        <th>Brand</th>
        <th>Color</th>
        <th>Price</th>
        <th>Quantiyt</th>
        <th>Amount</th>
        <th>Payment</th>
        
      </tr>
    </thead>
    <tbody>
        @foreach ($orders as $order )
        <tr>
            <td>{{$order->name}}</td>
            <td>{{$order->phone}}</td>
            <td>{{$order->address}}</td>
            <td>{{$order->category}}</td>
            <td>{{$order->brand}}</td>
            <td>{{$order->color}}</td>
            <td>{{$order->price}}</td>
            <td>{{$order->qty}}</td>
            <td>{{$order->price * $order->qty}}</td>
            <td>{{$order->payment}}</td>
        </tr>
        @endforeach
    </tbody>
    </table>
@endsection --}}

@extends('admin.layout')
@section('content')
<br>
<br>

<div class="container mt-5">
    <h2 class="text-center text-dark mb-4">Customer Orders</h2>

    @if($orders->count() > 0)
        <div class="row">
            @foreach ($orders as $order)
                <div class="col-lg-4 col-md-6 mb-4">
                      <div class="card "  style="background-color:  rgba(224, 127, 176, 0.5)">
                        <div class="card-body">
                            <h5 class="card-title">Customer: {{$order->name}}</h5>
                            <h6 class="card-subtitle mb-2 text-muted">Phone: {{$order->phone}}</h6>
                            <p class="card-text">Address: {{$order->address}}</p>
                            <p class="card-text">Category: {{$order->category}}</p>
                            <p class="card-text">Brand: {{$order->brand}}</p>
                            <p class="card-text">Color: {{$order->color}}</p>
                            <p class="card-text">Price: ${{$order->price}}</p>
                            <p class="card-text">Quantity: {{$order->qty}}</p>
                            <p class="card-text">Amount: ${{$order->price * $order->qty}}</p>
                            <p class="card-text">Payment: {{$order->payment}}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <h3 class="text-danger text-center mt-5">No Orders Found!</h3>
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
