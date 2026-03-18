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
        <th>Status</th>
        <th>Payment</th>
        <th>Order Date</th>
        <th>Edit</th>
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
            <td>{{$order->created_at->format('m-d-Y')}}</td>
            <td>
                
                <select name="status" id="">
                    <option value="pending">pending</option>
                    <option value="deliver">deliver</option>
                </select>
            </td>
            <td><a href="{{route('status',$order->order_id)}}"><input type="button" value="Change Status" class="btn bg-danger text-light"></a></td>
           
        </tr>
        @endforeach
     
      </tbody>
  </table>
@endsection --}}

@extends('admin.layout')
@section('content')
<div class="container mt-5">
    <div class="row">
        @foreach ($orders as $order)
        <div class="col-md-4">
             <div class="card "  style="background-color:  rgba(224, 127, 176, 0.5)">
                <div class="card-body">
                    <h5 class="card-title">Order for {{$order->name}}</h5>
                    <p class="card-text">Phone: {{$order->phone}}</p>
                    <p class="card-text">Address: {{$order->address}}</p>
                    <p class="card-text">Category: {{$order->category}}</p>
                    <p class="card-text">Brand: {{$order->brand}}</p>
                    <p class="card-text">Color: {{$order->color}}</p>
                    <p class="card-text">Price: {{$order->price}}</p>
                    <p class="card-text">Quantity: {{$order->qty}}</p>
                    <p class="card-text">Amount: {{$order->price * $order->qty}}</p>
                    <p class="card-text">Payment: {{$order->payment}}</p>
                    <p class="card-text">Order Date: {{$order->created_at->format('m-d-Y')}}</p>
                    <label>Status:</label>
                    <select name="status" class="form-control mb-2">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="deliver" {{ $order->status == 'deliver' ? 'selected' : '' }}>Delivered</option>
                    </select>
                    <a href="{{route('status', $order->order_id)}}" class="btn btn-dark">Change Status</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
