<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all() ;
        return view("dashboard.users.user" , compact("users")) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("dashboard.users.add") ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([

            "name" => "required|string|min:2" ,
            "email" => "required|email|string|min:2|unique:users,email" ,
            "password" => "required|min:3|confirmed" ,

        ]);

         User::create($request->toArray()) ;

        return to_route("user.index") ;
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::where('id', $id)->first();

         return view("dashboard.users.edit" , compact('user')) ;

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {


        $request->validate([

            "name" => "required|string|min:2" ,
            "email" => "required|email|string|min:2|unique:users,email" ,

        ]);


      User::where("id", $id)->update([
    "name"  => $request->name,
    "email" => $request->email,
]);



        return to_route("user.index") ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         User::where("id" , $id)->delete() ;
         return to_route("user.index") ;
    }
}
