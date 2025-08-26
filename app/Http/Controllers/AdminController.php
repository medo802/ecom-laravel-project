<?php

namespace App\Http\Controllers;

use App\Http\Requests\adminRequest;
use App\Models\admin;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admins = admin::all() ;
        return view("dashboard.admins.view" , compact("admins")) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("dashboard.admins.add") ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(adminRequest $request)
    {

        // return $request ;
        admin::create($request->toArray()) ;
        return to_route("admin.index") ;
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $admin = admin::findOrFail($id) ;
        return view("dashboard.admins.edit" , compact("admin")) ;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
          $data = $request->except("_token" , "_method") ;
        $data['permisstion'] = implode("+" , $request->permisstion) ;

         admin::where("id" , $id)->update($data) ;
         return to_route("admin.index") ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // return $id ;
        admin::where("id" , $id)->delete() ;

        return to_route("admin.index") ;
    }
}
