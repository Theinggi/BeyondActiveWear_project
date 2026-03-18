
@extends('Theinggi.layout')

@section('content')
@if($orders->count() > 0)
    <div class="container mt-5">
        <h3 class="text-secondary text-center">Your Order History</h3>
        <div class="table-responsive mt-4">
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="bg-light text-center">
                    <tr>
                        <th scope="col">Category</th>
                        <th scope="col">Brand</th>
                        <th scope="col">Color</th>
                        <th scope="col">Price</th>
                        <th scope="col">Image</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Total Amount</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @foreach ($orders as $order)
                        @csrf
                        <tr>
                            <td><span class="badge bg-info">{{ $order->category }}</span></td>
                            <td>{{ $order->brand }}</td>
                            <td><span class="badge rounded-pill" style="background-color: {{ $order->color }}">{{ ucfirst($order->color) }}</span></td>
                            <td>MMK{{ number_format($order->price, 2) }}</td>
                            <td>
                                <img src="/images/{{ $order->img_name }}" alt="Order Image" class="img-fluid rounded shadow-sm" style="width: 75px; height: 75px;">
                            </td>
                            <td>{{ $order->qty }}</td>
                            <td><strong>MMK{{ number_format($order->price * $order->qty, 2) }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@else
    <h2 class="text-muted text-center mt-5">You have no previous orders.</h2>
@endif
@endsection
