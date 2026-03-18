
@extends('admin.layout')
@section('content')
@if($errors->any())
  <div class="alert alert-danger border-0 shadow-sm rounded mb-4">
    <ul class="mb-0">
      @foreach($errors->all() as $error)
      <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="card shadow-sm border-light mx-auto mt-5" style="max-width: 600px;">
    <div class="card-header  text-light "  style="background-color:  rgba(224, 127, 176, 0.5)">
        <h4 class="text-center">Add New Product</h4>
    </div>
    <div class="card-body bg-light">
        <form action="{{ route('saveProduct') }}" method="post" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="form-label">Category</label>
                <input type="text" class="form-control border-0 shadow-sm rounded-pill" name="category" placeholder="Enter product category" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Brand</label>
                <input type="text" class="form-control border-0 shadow-sm rounded-pill" name="brand" placeholder="Enter brand name" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Color</label>
                <input type="text" class="form-control border-0 shadow-sm rounded-pill" name="color" placeholder="Enter product color" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Price</label>
                <input type="number" step="0.01" class="form-control border-0 shadow-sm rounded-pill" name="price" placeholder="Enter product price" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Quantity</label>
                <input type="number" class="form-control border-0 shadow-sm rounded-pill" name="stock_qty" placeholder="Enter available quantity" required>
            </div>

            <div class="mb-4 text-center">
                <label class="form-label">Product Image</label>
                <div>
                    <img id="imgPreview" src="#" alt="Image Preview" class="img-thumbnail" style="display:none; width: 150px; height: 150px; object-fit: cover;">
                </div>
                <input type="file" class="form-control mt-3" name="img_name" id="imgInput" required>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <button type="submit" class="btn btn-dark px-5 py-2 rounded-pill">Save</button>
                <button type="reset" class="btn btn-secondary px-5 py-2 rounded-pill">Cancel</button>
                <a href="{{ route('newColor') }}" class="btn btn-dark px-4 py-2 rounded-pill">Add New Color</a>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('imgInput').addEventListener('change', function(event) {
        const [file] = event.target.files;
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const imgPreview = document.getElementById('imgPreview');
                imgPreview.src = e.target.result;
                imgPreview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
