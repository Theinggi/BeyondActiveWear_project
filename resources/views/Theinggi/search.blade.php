@extends('Theinggi.layout')
@section('content')
@if($searchProducts->count())
<div class="container">
    <div class="row">
        @foreach ($searchProducts as $p)
        @csrf
        <div class="col-md-3 mt-5">
            <div class="card bg-light" style="width:300px; ">
            <img class="card-img-top " src="/images/{{$p['img_name']}}" alt="Card image" style="width:100%; height:300px;">
                <div class="card-body">
                <h4 class="card-title">{{$p['brand']}}</h4>
                <p class="card-text">{{$p['price']}}</p>
                <a href="{{route('detail',$p->id)}}" class="btn btn-secondary">View Detail</a>
                </div>
            </div>
        </div>
        @endforeach
        <div class="mt-5">{{ $searchProducts->appends(['search' => request()->input('search')])->links() }}</div>
    </div>
 </div>
 @else
 <div class="text-center text-danger mt-5"><h3><i class="fa fa-search"> search data is not found</i></h3></div>
 @endif
@endsection