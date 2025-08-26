<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class messageController extends Controller
{

    public function index(){
     $messages =   Message::all() ;
        return view("dashboard.messages.messages" , compact("messages")) ;
    }


    public function update_ms(Request $request){

        $id = $request->id ;

        Message::where("id" , $id)->update([

            "status" => "1"  ,
        ]);


        return to_route("message") ;
    }



    public function delete_ms($id){

        Message::where("id" , $id)->delete() ;
        return to_route("message") ; 

    }

}
