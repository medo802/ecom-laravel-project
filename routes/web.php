<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\WebController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view("welcome");
// });


Route::controller(WebController::class)->group(function(){
    Route::get("/" , "index")->name("index") ;
    Route::get("details/{id}" , "details") ;
    Route::get("contact" , "contact_form") ;
    Route::post("contact_save" , "contact_save" ) ;
    Route::get("register" , "register") ;
    Route::post("register_save" , "register_save") ;
    Route::get("logout" , "logout") ;
    Route::get("login" , "login")->name("login") ;
    Route::post("login_check" , "login_check") ;
    Route::get("grids" , "grids") ;
    Route::get("about" , "about") ;
    Route::get("faq" , "faq") ; 


});




Route::controller(CartController::class)->group(function(){
    Route::post('cart/add/{product_id}', 'addToCart')->name('cart.add');
    Route::get('/cart', 'index')->name('cart.index');
    Route::post('/cart/update/{cart_id}', 'updateQuantity')->name('cart.update');
    Route::get("delete_cart/{product_id}" , "remove") ;
    Route::get("increment/{id}" , "increment") ;
    Route::get("decrement/{id}" , "decrement") ;
    Route::get("/cart_nav" , "index_nav")->name("cart.nav") ;
});


