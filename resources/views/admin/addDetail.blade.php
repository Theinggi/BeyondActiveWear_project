
@extends('admin.layout')
@section('content')
<br>
<br>
<br>
<br>

@if($errors->any())
  <div class="alert alert-danger text-danger border-0 shadow-sm rounded p-3 mb-4">
    <ul class="mb-0">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="card shadow-sm border-light mx-auto mt-5" style="max-width: 600px;">
    <div class="card-header  text-light"  style="background-color:  rgba(224, 127, 176, 0.5)">
        <h4 class="text-center">Add Product Detail</h4>
    </div>
    <div class="card-body bg-light">
        <form action="{{ route('saveDetail') }}" method="post" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="form-label">Color</label>
                <input type="text" class="form-control border-0 shadow-sm rounded-pill" name="color" placeholder="Enter product color" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Quantity</label>
                <input type="number" class="form-control border-0 shadow-sm rounded-pill" name="stock_qty" placeholder="Enter quantity" required>
            </div>


            <div class="d-flex justify-content-between mt-4">
                <button type="submit" class="btn btn-dark px-5 py-2 rounded-pill">Save</button>
                <button type="reset" class="btn btn-secondary px-5 py-2 rounded-pill">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
 
</script>
@endsection
