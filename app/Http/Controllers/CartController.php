<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Image;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class CartController extends Controller
{
  public function addToCart($product_id)
{
    $product = Product::findOrFail($product_id);

    $cartItem = Cart::where('user_id', Auth::id())
                    ->where('product_id', $product->id)
                    ->first();

    if ($cartItem) {
        $cartItem->quantity += 1;
        $cartItem->save();
    } else {
        Cart::create([
            "user_id" => Auth::id(),
            "product_id" => $product->id,
            "quantity" => 1,
        ]);
    }

    return redirect()->route("cart.index")->with("success", $product->name . " added to cart!");
}

public function index()
{

    $cartItems = Cart::with('product')
                 ->where('user_id', Auth::id())
                 ->get();


    // نجمع الصور باستخدام الـ product_id
    $images = [];
    foreach ($cartItems as $item) {
         $images[$item->product->id] = Image::where('product_id', $item->product->id)->get();
    }

     $images ;



    View::share(compact('cartItems', 'images'));

    return view('ecomm.cart.cart');
}



    public function remove($id)
    {
        $cartItem = Cart::where('user_id', Auth::id())
                        ->where('product_id', $id)
                        ->first();

        if ($cartItem) {
            $cartItem->delete();
        }

        return redirect()->route('cart.index')->with('success', 'Item removed successfully!');
    }



    public function updateQuantity(Request $request, $cart_id)
{
    $cartItem = Cart::findOrFail($cart_id);
    $cartItem->quantity = $request->quantity;
    $cartItem->save();

    return redirect()->route('cart.index')->with('success', 'Quantity updated successfully!');
}



public function increment($product_id){

    $product = Product::findOrFail($product_id);


     $cartItem = Cart::where('user_id', Auth::id())
                    ->where('product_id', $product->id)
                    ->first();



                    $cartItem->quantity +=1 ;

                     $cartItem->save();

                     return redirect()->route("cart.index") ;

}





public function decrement($product_id){

    $product = Product::findOrFail($product_id);


     $cartItem = Cart::where('user_id', Auth::id())
                    ->where('product_id', $product->id)
                    ->first();



                    $cartItem->quantity -=1 ;

                     $cartItem->save();

                     return redirect()->route("cart.index") ;

}





public function index_nav()
{

    $cartItems = Cart::with('product')
                 ->where('user_id', Auth::id())
                 ->get();


    // نجمع الصور باستخدام الـ product_id
    $images = [];
    foreach ($cartItems as $item) {
         $images[$item->product->id] = Image::where('product_id', $item->product->id)->get();
    }

     $images ;


     return view('ecomm.layout.navbar', compact('cartItems', 'images'));






 }


}
