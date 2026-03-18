<?php 
use  App\Http\Controllers\ProductController;

 if(ProductController::countItem()>0)
     $count=ProductController::countItem();
 else
 $count="";
  
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Dosis:wght@200..800&family=Playball&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  
  
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-pink">
  <div class="container-fluid border-bottom">
    <a class="navbar-brand me-5" href="#"><img src="/images/yondlogo.png" alt="" style="width:80px; height:80px;"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active me-4" aria-current="page" href="{{route('home')}}">Home</a>
        </li>
        
        <li class="nav-item">
          <a class="nav-link me-4 " href="{{route('product')}}">Products</a>
        </li>
       
        <li class="nav-item dropdown ">
          <a class="nav-link dropdown-toggle bg-red" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Order
          </a>
          <ul class="dropdown-menu bg-red" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item bg-red" href="{{route('order')}}">Order History</a></li>
            <li><a class="dropdown-item bg-red" href="{{route('currentOrder')}}">Current Order</a></li>
            
           </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link me-4 " href="{{route('ourreview')}}">Reviews</a>
        </li>


      
        
        <li class="nav-item">
          <a class="nav-link " href="{{route('contact')}}"> Contact</i></a>
        </li>
        @if (session()->get('user'))
        <li class="nav-item dropdown ">
          <a class="nav-link dropdown-toggle bg-red" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          {{session()->get('user')->name}}
          </a>
        <ul class="dropdown-menu bg-red" aria-labelledby="navbarDropdown">
            {{-- <li><a class="dropdown-item bg-red" href="">WishList</a></li> --}}
            <li><a class="dropdown-item bg-red" href="{{route('user.logout')}}">Logout</a></li>
            
           </ul>
        </li>
        @else
        <li class="nav-item">
          <a class="nav-link " href="{{route('login')}}"><i class="fa fa-user"></i>Signin</a>
        </li>
        @endif
      </ul>
      <form class="d-flex w-50 me-2" action="{{route('search')}}" method="post">
        @csrf
        <input class="form-control me-2 btn btn-outline-secondary" id="searchbar" type="search" placeholder="Search Category......" aria-label="Search" name="search" >
        <button class="btn btn-outline-secondary" type="submit">Search</button>
      </form>
     
      <a href="{{route('cartList')}}"><i class=" bg-red fa fa-shopping-cart  me-2 " style="font-size: 25px;"><sup style="vertical-align: super; font-size:smaller; padding-left: 3px; color: red;">{{$count}}</a></i>
     
      @if (!session()->get('user'))
     
      
          <a class="nav-link" href="{{route('register')}}"><i class="d-flex fa fa-user-plus bg-red me-2"> SignUp</i></a>
    @endif
    </div>
  </div>
</nav>
</body>
</html>