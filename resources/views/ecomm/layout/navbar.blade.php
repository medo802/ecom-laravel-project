<!DOCTYPE html>
<html class="no-js" lang="zxx">

<!-- Mirrored from demo.graygrids.com/themes/shopgrids/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 05 Dec 2022 23:35:56 GMT -->
<head>
<meta charset="utf-8" />
<meta http-equiv="x-ua-compatible" content="ie=edge" />
<title>ShopGrids - Bootstrap 5 eCommerce HTML Template.</title>
<meta name="description" content="" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link rel="shortcut icon" type="image/x-icon" href="{{asset('web')}}/assets/images/favicon.svg" />

<link rel="stylesheet" href="{{asset('web')}}/assets/css/bootstrap.min.css" />
<link rel="stylesheet" href="{{asset('web')}}/assets/css/LineIcons.3.0.css" />
<link rel="stylesheet" href="{{asset('web')}}/assets/css/tiny-slider.css" />
<link rel="stylesheet" href="{{asset('web')}}/assets/css/glightbox.min.css" />
<link rel="stylesheet" href="{{asset('web')}}/assets/css/main.css" />

<style>

  .Pagination{
    display: flex ;
    justify-content: center ;
  }

</style>
</head>
<body>
<!--[if lte IE 9]>
      <p class="browserupgrade">
        You are using an <strong>outdated</strong> browser. Please
        <a href="https://browsehappy.com/">upgrade your browser</a> to improve
        your experience and security.
      </p>
    <![endif]-->

<div class="preloader">
<div class="preloader-inner">
<div class="preloader-icon">
<span></span>
<span></span>
</div>
</div>
</div>


<header class="header navbar-area">

<div class="topbar">
<div class="container">
<div class="row align-items-center">
<div class="col-lg-4 col-md-4 col-12">
<div class="top-left">
<ul class="menu-top-link">
<li>
<div class="select-position">
<select id="select4">
<option value="0" selected>$ USD</option>
<option value="1">€ EURO</option>
<option value="2">$ CAD</option>
<option value="3">₹ INR</option>
<option value="4">¥ CNY</option>
<option value="5">৳ BDT</option>
</select>
</div>
</li>
<li>
<div class="select-position">
<select id="select5">
<option value="0" selected>English</option>
<option value="1">Español</option>
<option value="2">Filipino</option>
<option value="3">Français</option>
<option value="4">العربية</option>
<option value="5">हिन्दी</option>
<option value="6">বাংলা</option>
</select>
</div>
</li>
</ul>
</div>
</div>
<div class="col-lg-4 col-md-4 col-12">
<div class="top-middle">
<ul class="useful-links">
<li><a href="/">Home</a></li>
<li><a href="/about">About Us</a></li>
<li><a href="/contact">Contact Us</a></li>
</ul>
</div>
</div>
<div class="col-lg-4 col-md-4 col-12">
<div class="top-end">
<div class="user " >
<i class="lni lni-user"></i>
Hello <b class="text-primary">

    @if (Auth::guard('web')->user())
       {{Auth::guard('web')->user()->name}}
    @endif

 </b>
</div>


<?php

if(Auth::guard('web')->user()){ ?>

    <a href="/logout" class="btn btn-danger"> Log out </a>


<?php  }else { ?>

        <ul class="user-login">
<li>
<a href="/login">Sign In</a>
</li>
<li>
<a href="register">Register</a>
</li>
</ul>

 <?php  }

?>



</div>
</div>
</div>
</div>
</div>


<div class="header-middle">
<div class="container">
<div class="row align-items-center">
<div class="col-lg-3 col-md-3 col-7">

<a class="navbar-brand" href="/">
<img src="{{asset('web')}}/assets/images/logo/logo.svg" alt="Logo">
</a>

</div>
<div class="col-lg-5 col-md-7 d-xs-none">

<div class="main-menu-search">

<div class="navbar-search search-style-5">
<div class="search-select">
<div class="select-position">
<select id="select1">
<option selected>All</option>
<option value="1">option 01</option>
<option value="2">option 02</option>
<option value="3">option 03</option>
<option value="4">option 04</option>
<option value="5">option 05</option>
</select>
</div>
</div>
<div class="search-input">
<input type="text" placeholder="Search">
</div>
<div class="search-btn">
<button><i class="lni lni-search-alt"></i></button>
</div>
</div>

</div>

</div>
<div class="col-lg-4 col-md-2 col-5">
<div class="middle-right-area">
<div class="nav-hotline">
<i class="lni lni-phone"></i>
<h3>Hotline:
<span>(+100) 123 456 7890</span>
</h3>
</div>
<div class="navbar-cart">
<div class="cart-items">
<a href="/cart" class="main-btn">
<i class="lni lni-cart"></i>

@if ( Auth::check() && $cartItems->count() > 0)

<span class="total-items"> {{ $cartItems->count()}} </span>

@endif
</a>

<div class="shopping-item">
<div class="dropdown-cart-header">

<a href="/cart">View Cart</a>
</div>
<ul class="shopping-list">

{{-- cart --}}

@if($cartItems->count() > 0)

@foreach ($cartItems as $item )


<li>

    <a href="javascript:void(0)" class="remove" title="Remove this item"><i class="lni lni-close"></i></a>
    <div class="cart-img-head">
        <a class="cart-img" href=''><img src="{{asset('storage/images/'.$images[$item->product->id][0]['img'])}}" alt="#"></a>
    </div>
    <div class="content">
        <h4><a href="/details/{{$item->product->id}}">
            {{$item['product']['name']}}</a></h4>
            <p class="quantity"> {{$item->quantity}}x - <span class="amount">${{$item["product"]["price"]}}</span></p>
        </div>
    </li>






    @endforeach

    @else
    <li><p>Cart is empty</p></li>

    @endif


{{-- cart --}}



</ul>
<div class="bottom">
<div class="total">
<span>Total</span>
<span class="total-amount">$



    @php

           $subtotal = 0;
    foreach ($cartItems as $item) {
        $subtotal += $item->product->price * $item->quantity;
    }

    echo $subtotal

    @endphp

</span>
</div>
<div class="button">
<a href="/cart" class="btn animate">Go To Cart </a>
</div>
</div>
</div>

</div>
</div>
</div>
</div>
</div>
</div>
</div>


<div class="container">
<div class="row align-items-center">
<div class="col-lg-8 col-md-6 col-12">
<div class="nav-inner">

<div class="mega-category-menu">
<span class="cat-button"><i class="lni lni-menu"></i>All Categories</span>
<ul class="sub-category">
<li><a href="/grids">Electronics <i class="lni lni-chevron-right"></i></a>
<ul class="inner-sub-category">
<li><a href="/grids">Digital Cameras</a></li>
<li><a href="/grids">Camcorders</a></li>
<li><a href="/grids">Camera Drones</a></li>
<li><a href="/grids">Smart Watches</a></li>
<li><a href="/grids">Headphones</a></li>
<li><a href="/grids">MP3 Players</a></li>
<li><a href="/grids">Microphones</a></li>
<li><a href="/grids">Chargers</a></li>
<li><a href="/grids">Batteries</a></li>
<li><a href="/grids">Cables & Adapters</a></li>
</ul>
</li>
<li><a href="/grids">accessories</a></li>
<li><a href="/grids">Televisions</a></li>
<li><a href="/grids">best selling</a></li>
<li><a href="/grids">top 100 offer</a></li>
<li><a href="/grids">sunglass</a></li>
<li><a href="/grids">watch</a></li>
<li><a href="/grids">man’s product</a></li>
<li><a href="/grids">Home Audio & Theater</a></li>
<li><a href="/grids">Computers & Tablets </a></li>
<li><a href="/grids">Video Games </a></li>
<li><a href="/grids">Home Appliances </a></li>
</ul>
</div>


<nav class="navbar navbar-expand-lg">
<button class="navbar-toggler mobile-menu-btn" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
<span class="toggler-icon"></span>
<span class="toggler-icon"></span>
<span class="toggler-icon"></span>
</button>
<div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
<ul id="nav" class="navbar-nav ms-auto">
<li class="nav-item">
<a href="/" class="active" aria-label="Toggle navigation">Home</a>
</li>
<li class="nav-item">
<a class="dd-menu collapsed" href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#submenu-1-2" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">Pages</a>
<ul class="sub-menu collapse" id="submenu-1-2">
<li class="nav-item"><a href="/about">About Us</a></li>
 <li class="nav-item"><a href="/faq">Faq</a></li>


 @if ( ! Auth::check())

 <li class="nav-item"><a href="/login">Login</a></li>
<li class="nav-item"><a href="register">Register</a></li>

 @endif

</ul>
</li>
<li class="nav-item">
<a class="dd-menu collapsed" href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#submenu-1-3" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">Shop</a>
<ul class="sub-menu collapse" id="submenu-1-3">
<li class="nav-item"><a href="/grids">Shop Grid</a></li>
</ul>
</li>
<li class="nav-item">
<a href="contact" aria-label="Toggle navigation">Contact Us</a>
</li>
</ul>
</div>
</nav>

</div>
</div>
<div class="col-lg-4 col-md-6 col-12">

<div class="nav-social">
<h5 class="title">Follow Us:</h5>
<ul>
<li>
<a href="javascript:void(0)"><i class="lni lni-facebook-filled"></i></a>
</li>
<li>
<a href="javascript:void(0)"><i class="lni lni-twitter-original"></i></a>
</li>
<li>
<a href="javascript:void(0)"><i class="lni lni-instagram"></i></a>
</li>
<li>
<a href="javascript:void(0)"><i class="lni lni-skype"></i></a>
</li>
</ul>
</div>

</div>
</div>
</div>

</header>
