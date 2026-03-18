{{-- @extends('admin.layout')
@section('content')
@if($products->count()>0)
<table class="table table-dark text-light mt-5">
    <thead>
      <tr>
        <th>No:</th>
        <th>Category</th>
        <th>Brand</th>
        <th>Color</th>
        <th>Price</th>
        <th>Quantity</th>
      </tr>
    </thead>
    <tbody>
        @foreach ($products as $product)
            <tr>
                <td>{{$product->id}}</td>
                <td>{{$product->category}}</td>
                <td>{{$product->brand}}</td>
                <td>{{$product->color}}</td>
                <td>{{$product->price}}</td>
                <td>{{$product->stock_qty}}</td>
                
            </tr>
        
        @endforeach
    </tbody>
    </table>
    @else
    <div class="text-center text-danger mt-5"><h3><i class="fa fa-search"> search data is not found</i></h3></div>
    @endif
@endsection --}}

{{-- @extends('admin.layout')
@section('content')
@if($products->count()>0)
<div class="container mt-5">
    <h2 class="text-center mb-4 text-primary">Product Inventory</h2>
    <table class="table table-hover table-bordered shadow-sm">
        <thead class="thead-dark">
            <tr>
                <th scope="col">#</th>
                <th scope="col">Category</th>
                <th scope="col">Brand</th>
                <th scope="col">Color</th>
                <th scope="col">Price</th>
                <th scope="col">Quantity</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $product->category }}</td>
                <td>{{ $product->brand }}</td>
                <td>{{ $product->color }}</td>
                <td>${{ number_format($product->price, 2) }}</td>
                <td>{{ $product->stock_qty }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@else
<div class="text-center text-danger mt-5">
    <h3><i class="fa fa-search"></i> No products found</h3>
</div>
@endif
@endsection --}}

@extends('admin.layout')
@section('content')
@if($products->count()>0)
<div class="container mt-5">
    <h2 class="text-center mb-4 text-dark">Product Collection</h2>
    <div class="row">
        @foreach ($products as $product)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">{{ $product->brand }} - {{ $product->category }}</h5>
                    <p class="card-text">
                        <strong>Color:</strong> {{ $product->color }} <br>
                        <strong>Price:</strong> ${{ number_format($product->price, 2) }} <br>
                        <strong>Quantity:</strong> {{ $product->stock_qty }}
                    </p>
                </div>
                <div class="card-footer bg-transparent border-top-0">
                    <button class="btn btn-outline-secondary w-100">View Details</button>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@else
<div class="text-center text-warning mt-5">
    <h3><i class="fa fa-exclamation-circle"></i> No products available</h3>
</div>
@endif
@endsection

