<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Message;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WebController extends Controller
{
    public function index(){
           $products =  Product::with('image')->paginate(4) ;
          return view("ecomm.index" , compact('products')) ;
    }




    public function details($id){
        $product = Product::with("image")->findOrFail($id) ;
        return view("ecomm.details" , compact('product')) ;
    }


    public function contact_form(){
        return view("ecomm.contact") ;
    }


    public function contact_save (Request $request){

        Message::create([
            "name" => $request->name ,
            "email" => $request->email ,
            "phone" => $request->phone ,
            "subject" => $request->subject ,
            "message" => $request->message ,
            "status" =>  "0"
        ]) ;


        echo "<div class='alert alert-success'> send successfully  </div>" ;
    }



    public function register(){

        return view("ecomm.auth.register") ;
    }



    public function register_save(Request $request){

        $request->validate([
            "name" => "required|string|min:2|max:30" ,
            "email" => "required|email|min:2|unique:users,email" ,
            "password" => "required|confirmed"
        ]) ;


        $user =  User::create($request->toArray()) ;

         Auth::login($user) ;

         return to_route("index") ;

    }


    public function logout(){
        // $id = Auth::guard("web")->user()->id ;
        Auth::guard('web')->logout() ;

        return to_route("login") ;
    }




    public function login(){

        return view("ecomm.auth.login") ;
    }




    public function login_check(Request $request){

        $request->validate([
            "email" => "required|email" ,
            "password" => "required" ,
        ]);



        if(Auth::guard("web")->attempt($request->except("_token"))){
            return to_route("index") ;

        }else{

            return to_route("login") ;
        }
    }



    public function grids(){

        $products =  Product::with('image')->paginate(8) ;
        return view("ecomm.product-grids" , compact('products')) ;
    }


    public function about(){

        return view("ecomm.about") ;
    }


    public function faq(){
        return view("ecomm.faq") ;
    }

}
