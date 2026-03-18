 

@extends('admin.layout') 
@section('content')
<div class="container mt-5 text-dark">
    <h2 class="text-center text-dark mb-4">Product Inventory</h2>
    <div class="table-responsive">
        <table class="table table-hover text-dark" style="background-color: rgb(239, 223, 226)">
            <thead class="bg-secondary">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Image</th>
                    <th scope="col">Category</th>
                    <th scope="col">Brand</th>
                    <th scope="col">Price</th>
                    <th scope="col">Stock</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $index => $product)
                <tr data-toggle="collapse" data-target="#product-details-{{$index}}" aria-expanded="false" class="accordion-toggle">
                    <td>{{ $index + 1 }}</td>
                    <td><img src="/images/{{$product->img_name}}" alt="" style="width:70px; height:70px;"></td>
                    <td>{{ $product->category }}</td>
                    <td>{{ $product->brand }}</td>
                    <td>MMK{{ number_format($product->price, 2) }}</td>
                    <td>{{ $product->stock_qty }}</td>
                    <td>
                        <a href="{{ route('edit', ['pid' => $product->id, 'detailId' => $product->detailId]) }}" class="btn btn-outline-dark btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('deleteP',['pid' => $product->id]) }}" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-trash-alt"></i> Delete
                        </a>
                    </td>
                </tr>
                <tr>
                    <td colspan="7" class="hiddenRow">
                        <div class="collapse bg-secondary p-3" id="product-details-{{$index}}">
                            <strong>Color:</strong> {{ $product->color }} <br>
                            <strong>Description:</strong> {{ $product->description }} <br>
                            <img src="/images/{{$product->img_name}}" alt="Product Image" class="img-thumbnail mt-3" style="width: 100px; height: 100px;">
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $products->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection


  