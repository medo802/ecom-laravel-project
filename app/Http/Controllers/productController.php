<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Image;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Stmt\TryCatch;

class productController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products =  Product::with("image")->get() ;
         return view("dashboard.products.view" , compact('products')) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view("dashboard.products.add") ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {

        try {

            DB::beginTransaction();
           $product = $request->except("_token" , "_method") ;
           $img = $request->only("img");
           $data = Product::create($product) ;
            $product_id = $data->id  ;

            Image::saveImg($img , $product_id) ;



           DB::commit() ;

           return to_route("product.index") ;

        } catch (\Throwable $e) {


            DB::rollBack() ;

            return to_route("product.create") ;
        }


    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::findOrfail($id) ;

        return view("dashboard.products.edit" , compact('product')) ;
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
        if($request->hasFile("img")){

            $product = $request->except('_method' , "_token" , "img") ;
        $img =  $request->only("img") ;
        Product::where("id" , $id)->update($product) ;

        Image::deleteImg($id) ;
        Image::where("product_id" , $id)->delete() ;
        Image::saveImg($img , $id) ;
            return to_route("product.index") ;



        }else{
            $product = $request->except('_method' , "_token" , "img") ;
            Product::where("id" , $id)->update($product) ;
            return to_route("product.index") ;

        }


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Product::findOrfail($id)->delete() ;
        Image::deleteImg($id);
        return to_route("product.index") ;
    }
}
