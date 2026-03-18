
@extends('Theinggi.layout')

@section('content')
<div class="container my-5">
    @if ($orders->count() > 0)
        <div class="accordion" id="orderAccordion">
            @foreach ($orders as $index => $order)
                <div class="accordion-item mb-3">
                    <h2 class="accordion-header" id="heading{{ $index }}">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}" aria-expanded="true" aria-controls="collapse{{ $index }}">
                            <div class="d-flex align-items-center">
                                <img src="/images/{{ $order->img_name }}" alt="Product Image" class="img-thumbnail me-3" style="width: 80px; height: 80px; object-fit: cover;">
                                <div>
                                    <h5 class="mb-0">{{ $order->category }} - {{ $order->brand }}</h5>
                                    <p class="mb-0 text-muted">Price: MMK{{ number_format($order->price) }}</p>
                                </div>
                            </div>
                        </button>
                    </h2>
                    <div id="collapse{{ $index }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $index }}" data-bs-parent="#orderAccordion">
                        <div class="accordion-body">
                            <p><strong>Color:</strong> {{ $order->color }}</p>
                            <p><strong>Quantity:</strong> {{ $order->qty }}</p>
                            <p><strong>Amount:</strong> MMK{{ number_format($order->price * $order->qty) }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center my-5">
            <h2 class="text-secondary">No Current Orders!</h2>
        </div>
    @endif
</div>
@endsection
