
@extends('Theinggi.layout')

@section('content')

@php 
    $total = 0;
@endphp

@if ($list->count() > 0)
    <div class="container mt-5">
        <h3 class="text-center text-secondary">Your Cart</h3>
        <div class="table-responsive mt-4">
            <table class="table table-bordered table-hover table-striped align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">Category</th>
                        <th scope="col">Brand</th>
                        <th scope="col">Color</th>
                        <th scope="col">Price (MMK)</th>
                        <th scope="col">Image</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Amount (MMK)</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($list as $cart)
                        @csrf
                        <tr>
                            <td><span class="badge bg-info">{{ $cart->category }}</span></td>
                            <td>{{ $cart->brand }}</td>
                            <td><span class="badge rounded-pill" style="background-color: {{ $cart->color }}">{{ ucfirst($cart->color) }}</span></td>
                            <td>{{ number_format($cart->price) }}</td>
                            <td>
                                <img src="/images/{{ $cart->img_name }}" alt="Product Image" class="img-fluid rounded" style="width: 80px; height: 80px;">
                            </td>
                            <td>
                                <div class="d-flex justify-content-center align-items-center">
                                    <a href="{{ route('decrease', ['id' => $cart->cart_id, 'qty' => $cart->qty]) }}" class="btn btn-sm btn-outline-danger me-2">-</a>
                                    <span>{{ $cart->qty }}</span>
                                    <a href="{{ route('increase', ['id' => $cart->cart_id, 'qty' => $cart->qty]) }}" class="btn btn-sm btn-outline-secondary ms-2">+</a>
                                </div>
                            </td>
                            <td>{{ number_format($cart->price * $cart->qty, 2) }}</td>
                            <td>
                                <a href="{{ route('remove', $cart->cart_id) }}" class="btn btn-sm btn-outline-danger">Remove</a>
                            </td>
                        </tr>
                        @php
                            $total += $cart->price * $cart->qty;
                        @endphp
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="text-center mt-5">
            <form action="{{ route('checkOut', $total) }}" method="post">
                @csrf
                @if ($total > 0)
                    <button type="submit" class="btn btn-secondary px-5 py-2">
                        Checkout (Total: MMK{{ number_format($total, 2) }})
                    </button>
                @endif
            </form>
        </div>
    </div>
@else
    <div class="text-center mt-5">
        <h1 class="text-muted">No Cart Items Available</h1>
        <p class="text-secondary">Add items to your cart to proceed with checkout.</p>
    </div>
@endif

@endsection

