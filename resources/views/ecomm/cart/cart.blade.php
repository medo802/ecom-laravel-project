@include("ecomm.layout.navbar")








<div class="breadcrumbs">
<div class="container">
<div class="row align-items-center">
<div class="col-lg-6 col-md-6 col-12">
<div class="breadcrumbs-content">
<h1 class="page-title">Cart</h1>
</div>
</div>
<div class="col-lg-6 col-md-6 col-12">
<ul class="breadcrumb-nav">
<li><a href="index-2.html"><i class="lni lni-home"></i> Home</a></li>
<li><a href="index-2.html">Shop</a></li>
<li>Cart</li>
</ul>
</div>
</div>
</div>
</div>


<div class="shopping-cart section">
<div class="container">
<div class="cart-list-head">

<div class="cart-list-title">
<div class="row">
<div class="col-lg-1 col-md-1 col-12">
</div>
<div class="col-lg-4 col-md-3 col-12">
<p>Product Name</p>
</div>
<div class="col-lg-2 col-md-2 col-12">
<p>Quantity</p>
</div>
<div class="col-lg-2 col-md-2 col-12">
<p>Subtotal</p>
</div>
<div class="col-lg-2 col-md-2 col-12">
<p>Discount</p>
</div>
<div class="col-lg-1 col-md-2 col-12">
<p>Remove</p>
</div>
</div>
</div>
@foreach ($cartItems as $cartItem)
    <div class="cart-single-list">
        <div class="row align-items-center">
            <div class="col-lg-1 col-md-1 col-12">
                @if(isset($images[$cartItem->product->id]) && count($images[$cartItem->product->id]) > 0)
                    <a href="product-details.html">
                        <img src="{{ asset('storage/images/'.$images[$cartItem->product->id][0]->img) }}"
                             alt="{{ $cartItem->product->name }}">
                    </a>
                @else
                    <a href="product-details.html">
                        <img src="{{ asset('default.png') }}" alt="No image">
                    </a>
                @endif
            </div>

            <div class="col-lg-4 col-md-3 col-12">
                <h5 class="product-name">
                    <a href="product-details.html">{{ $cartItem->product->name }}</a>
                </h5>
                <p class="product-des">
                    <span><em>Price:</em> {{ $cartItem->product->price }} EGP</span>
                    <span><em>Qty:</em> {{ $cartItem->quantity }}</span>
                </p>
            </div>

            <div class="col-lg-2 col-md-2 col-12">
                <div class="count-input">
                    <a href="increment/{{$cartItem->product->id}}" class="btn btn-primary"> + </a>
                    <b class="btn btn-light"> {{ $cartItem->quantity }} </b>
                    <a href="decrement/{{$cartItem->product->id}}" class="btn btn-danger"> - </a>
                </div>
            </div>

            <div class="col-lg-2 col-md-2 col-12">
                <p>{{ $cartItem->product->price * $cartItem->quantity }} EGP</p>
            </div>

            <div class="col-lg-2 col-md-2 col-12">
                <p>{{ $cartItem->product->sale }}%</p>
            </div>

            <div class="col-lg-1 col-md-2 col-12">
                <a class="remove-item" href="delete_cart/{{$cartItem->product->id}}">
                    <i class="lni lni-close"></i>
                </a>
            </div>
        </div>
    </div>
@endforeach




</div>
<div class="row">
<div class="col-12">

<div class="total-amount">
<div class="row">
<div class="col-lg-8 col-md-6 col-12">
<div class="left">
<div class="coupon">
 <form action="#" target="_blank">
<input name="Coupon" placeholder="Enter Your Coupon">
<div class="button">
<button class="btn">Apply Coupon</button>
</div>
</form>
</div>
</div>
</div>
<div class="col-lg-4 col-md-6 col-12">
<div class="right">
<ul>
<li>Cart Subtotal<span>$

    @php

           $subtotal = 0;
    foreach ($cartItems as $item) {
        $subtotal += $item->product->price * $item->quantity;
    }

    echo $subtotal

    @endphp

</span></li>
<li>Shipping<span>Free</span></li>
<li class="last">You Pay<span>$


        @php

           $subtotal = 0;
    foreach ($cartItems as $item) {
        $subtotal += $item->product->price * $item->quantity;
    }

    echo $subtotal

    @endphp

</span></li>
</ul>
<div class="button">
<a href="#" class="btn">Checkout</a>
<a href="/" class="btn btn-alt">Continue shopping</a>
</div>
</div>
</div>
</div>
</div>

</div>
</div>
</div>
</div>










@include("ecomm.layout.footer")
