
@extends('Theinggi.layout')
@section('content')

<section class="about" id="about">

  <div class="row">

      <div class="video-container">
          <video src="/video/vd2.mp4"loop autoplay muted></video>
         
             </div>

            
    </section>

<div class="container mt-3 ">
    <h3 class="text-center bg-red">Products For You</h3>
    <div class="row">
        @foreach ($products as $p)
        @csrf
        <div class="col-md-3 mt-5 ">
            <div class="card " style="width:300px; ">
            <img class="card-img-top " src="/images/{{$p['img_name']}}" alt="Card image " style="width:100%; height:300px; ">
                <div class="card-body">
                <h4 class="card-title bg-red">{{$p['brand']}}</h4>
                <p class="card-text bg-red">{{$p['price']}}</p>
                <a href="{{route('detail',$p->id)}}" class="btn btn-secondary">View Detail</a>
                </div>
            </div>
        </div>
        @endforeach
       <div class="mt-5"> {{ $products->links('') }}</div>
    </div>
 </div>

 
@endsection