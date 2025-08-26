<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\messageController;
use App\Http\Controllers\productController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminAuth;
use App\Http\Middleware\LoginAuth;
use Illuminate\Support\Facades\Route;


Route::middleware(AdminAuth::class)->group(function(){


Route::resource("admin" , AdminController::class) ;

Route::resource("product" , productController::class) ;

Route::resource("user" , UserController::class) ; 

});



Route::controller(messageController::class)->group(function(){

Route::get("message" , "index")->name("message") ;
Route::post("save_ms" , "update_ms") ;
Route::get("delete_ms/{id}" , "delete_ms") ;

});

Route::controller(AuthController::class)->group(function(){

    Route::get("login" , "login_form")->name("log")->middleware(LoginAuth::class) ;
    Route::post("login_check" , "login_check") ;
    Route::get("logout" , "logout") ;

})





?>
