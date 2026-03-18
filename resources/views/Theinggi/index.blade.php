@extends('Theinggi.layout')
@section('content')


{{-- <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; height: auto;"> --}}
    {{-- <iframe
        title="Dior Addict - The New Icon of Shine"
        style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"
        src="https://www.youtube.com/embed/Vpozma3GnGw?autoplay=1&loop=1&playlist=Vpozma3GnGw&mute=1"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
        referrerpolicy="strict-origin-when-cross-origin"
        allowfullscreen>
    </iframe> --}}
    
{{-- </div> --}}

<!-- Carousel -->
<div id="demo" class="carousel slide" data-bs-ride="carousel">

  <!-- Indicators/dots -->
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
  </div>

  <!-- The slideshow/carousel -->
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="/images/carsel2.jpg" alt="Los Angeles" class="d-block w-100 m-auto" >
    </div>
    <div class="carousel-item">
      <img src="/images/carsel3.jpg" alt="Chicago" class="d-block w-100 m-auto">
    </div>
    <div class="carousel-item">
      <img src="/images/carsel4.jpg" alt="New York" class="d-block w-100 m-auto" >
    </div>
  </div>

  <!-- Left and right controls/icons -->
  <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
    <span class="carousel-control-prev-icon bg-warning"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
    <span class="carousel-control-next-icon bg-warning"></span>
  </button>
</div>



<!-- Trend Products start -->
<h3 class="mt-5 bg-red" style="text-align:center">Trend Products </h3>
<div class="container mt-5">
<div class="row ">
  <div class="col-md-3">
  
<div class="card bg-light" style="width:300px;">
  <img class="card-img-top" src="/images/trend6.jpg" alt="Card image" style="width:100%; height:300px;">
  <div class="card-body">
  <div>
    <i class="fa fa-star bg-red"></i>
    <i class="fa fa-star bg-red"></i>
    <i class="fa fa-star bg-red"></i>
    <i class="fa fa-star bg-fa"></i>
    <i class="fa fa-star bg-fa"></i>
    </div>
    <h4 class="card-title">Cropprd Hoodie</h4>
    
    {{-- <p class="card-text">59000</p> --}}
   <div>
  
    {{-- <a href="#" class="btn btn-secondary">View Detail</a> --}}
    </div>
  </div>
</div>
</div>
<div class="col-md-3">
<div class="card bg-light" style="width:300px; ">
  <img class="card-img-top" src="/images/trend8.jpg" alt="Card image" style="width:100%; height:300px;">
  <div class="card-body">
  <div>
    <i class="fa fa-star bg-red"></i>
    <i class="fa fa-star bg-red"></i>
    <i class="fa fa-star bg-red"></i>
    <i class="fa fa-star bg-fa"></i>
    <i class="fa fa-star bg-fa"></i>
    </div>
    <h4 class="card-title">Seamless legging</h4>
    {{-- <p class="card-text">49000</p> --}}
    <div>
      {{-- <a href="{{route('detail',1)}}" class="btn btn-secondary">View Detail</a> --}}
    </div>
    
  </div>
</div>
</div>
<div class="col-md-3">
<div class="card bg-light" style="width:300px; ">
  <img class="card-img-top" src="/images/trend5.jpg" alt="Card image" style="width:100%; height:300px;">
  <div class="card-body">
  <div>
    <i class="fa fa-star bg-red"></i>
    <i class="fa fa-star bg-red"></i>
    <i class="fa fa-star bg-red"></i>
    <i class="fa fa-star bg-fa"></i>
    <i class="fa fa-star bg-fa"></i>
    </div>
    <h4 class="card-title">Movement Bra</h4>
    {{-- <p class="card-text">55000</p> --}}
    <div>
      {{-- <a href="{{route('detail',1)}}" class="btn btn-secondary">View Detail</a> --}}
    </div>
    
  </div>
</div>
</div>
<div class="col-md-3">
<div class="card bg-light" style="width:300px; ">
  <img class="card-img-top " src="/images/trend4.jpg" alt="Card image" style="width:100%; height:300px;">
  <div class="card-body">
  <div>
    <i class="fa fa-star bg-red"></i>
    <i class="fa fa-star bg-red"></i>
    <i class="fa fa-star bg-red"></i>
    <i class="fa fa-star bg-fa"></i>
    <i class="fa fa-star bg-fa"></i>
    </div>
    <h4 class="card-title">Everyday Lifting Short</h4>
    {{-- <p class="card-text">55000</p> --}}
    <div>
      {{-- <a href="{{route('detail',1)}}" class="btn btn-secondary">View Detail</a> --}}
    </div>
    
  </div>
</div>
</div>
</div>
</div>
 <!-- Trend Products end -->
 <!--  Avaiable item Start -->
 <h3 class="bg-red mt-5" style="text-align:center">New items</h3>
 <div class="container mt-5">
    <div class="row">
      @foreach($products as $p )
      @csrf
      
      <div class="col-md-3">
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
  </div>
</div>

 <!--  Products end -->

{{-- <div class="container mt-5">
  <h3 class=" bg-red text-center">Visit Us</h3>
  <p class="bg-red text-center">Get ready to meet the new you by visiting our experience stores!</p> 
  <img src="/images/store1.jpg " class="mx-auto d-block" style="width:60% ;height:600px;">
   
</div>
 --}}

 <section class="about" id="about">

  <h1 class="heading">About&nbsp;us</h1>
  <div class="row">

      <div class="video-container">
          <video src="/video/2.mp4"loop autoplay muted></video>
         
             </div>

             <div class="content">
              <h3>Why Choose Us?</h3>
  
              <p class="para">Beyond Sportswear is committed to providing top-notch quality in every piece of clothing. Using high-performance fabrics and innovative manufacturing techniques, their sportswear is designed to withstand the rigors of intense workouts and frequent use. This means you can trust that your gear will last, maintaining its shape, color, and functionality over time.
                    
                    </p>
          </div>       
    </section>

<!-- Review Section start -->
<section class="testimonials" id="contactme">
  <div class=" testimonials-container">
      <div class="section-header bg-red ">

          <h5>CUSTOMER REVIEWS</h5>
      </div>

      <div class="testimonials-content">
         @foreach($reviews as $reviews)
                  <div class=" testimonials-item">
                      <div class="info">
                          {{-- <img src="/images/r2.jpg" alt="img"> --}}

                          <div class="textbox">
                              <h3 class="name">{{$reviews['name']}}</h3>
                              {{-- <div class="review">အစ်မမနေ့ကမှအကျိလေးတွေရလို့shortလေးကိုအကြိုက်ဆူံးပဲအမြဲ၀တ်ဖစ်မှာဈေးနဲ့ပြန်ရတဲ့qualityနဲ့တော်တောိတန်တယ်
                                တခြားlocal brandတွေထက်ပိုကြိုက်တယ်.</div> --}}
                                <div class="review">{{$reviews['msg']}}</div>
                          </div>

                      </div>
                  </div>
                  @endforeach
                  {{-- <div class=" testimonials-item">
                      <div class="info">
                          <img src="/images/r3.jpg" alt="img">

                          <div class="textbox">
                              <h3 class="name">Lara</h3>
                              <div class="review">အထည်လေးတွေရောက်ပီ short လေးတကယ်လှတယ် တအားကြိုက်တယ် အမြဲ၀တ်ဖစ်မှာ beyondကတော့lara favပဲ cutting တအားမိုက်တယ်ထပ်အားပေးဦးမယ်....</div>
                          </div>
                      </div>
                  </div>
                  <div class=" testimonials-item">
                      <div class="info">
                          <img src="/images/cus2.jpg" alt="img">

                          <div class="textbox">
                              <h3 class="name">San Yati</h3>
                              <div class="review">အထည်လေးတွေရောက်လာတာ လုံး၀amazing fabricအသားကလုံး၀လိပ်မတက်ဖူး ဒီနေ့အဲတာ၀တ်ပီးကစားတာတချက်တောင်လိပ်မတက်ဖူးနောက်လည်းအားပေးအုံးမယ်နော်...</div>
                          </div>
                      </div>
                  </div>
              </div> --}}

          </div>
      

      </div>
  </div>
  </div>
</section>




@endsection