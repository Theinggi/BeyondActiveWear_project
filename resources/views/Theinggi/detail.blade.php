@extends('Theinggi.layout')

@section('content')

@if ($errors->any())
    <div class="alert alert-warning text-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@foreach ($product as $p)
    <div class="container my-5">
        <div class="row">
            <div class="col-lg-5 mb-4 mb-lg-0">
                <img src="/images/{{ $p['img_name'] }}" alt="Product Image" class="img-fluid" style="max-width: 100%;">
            </div>

            <div class="col-lg-2">
                <form action="{{ route('cart', $p->id) }}" method="POST" class="product-form text-secondary">
                    @csrf
                    <h4>{{ $p['category'] }}</h4>
                    <p><strong>Brand:</strong> {{ $p['brand'] }}</p>
                    <p><strong>Price:</strong> MMK{{ number_format($p['price']) }}</p>

                    <div class="form-group mt-4">
                        <label for="color">Select Color:</label>
                        <select name="color" id="color" class="form-control">
                            <option value="">Choose a color...</option>
                            @foreach ($color as $detail)
                                <option value="{{ $detail['color'] }}">{{ ucfirst($detail['color']) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mt-4">
                        <label for="quantity">Quantity:</label>
                        <input type="number" name="quantity" id="quantity" class="form-control" min="1" value="1">
                    </div>

                    <div class="mt-4">
                        <button type="submit" name="addToCart" class="btn btn-secondary btn-block">
                            Add to Cart
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

@endsection
