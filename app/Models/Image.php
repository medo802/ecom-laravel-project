<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $fillable = ["img" , "product_id"] ;



   public function product()
{
    return $this->belongsTo(Product::class, 'product_id');
}





    public static function saveImg($img , $product_id){

        $files = $_FILES['img']['name'] ;



    foreach ($_FILES['img']['name'] as $key => $value) {
        $tmp = $_FILES["img"]["tmp_name"][$key];
        $name = $_FILES["img"]["name"][$key];
        $extention = pathinfo($name, PATHINFO_EXTENSION);

        $newName = uniqid() . "." . $extention;

        // تخزين في DB
        Image::create([
            "img" => $newName,
            "product_id" => $product_id,
        ]);

        // نقل الملف
        move_uploaded_file($tmp, storage_path("app/public/images/$newName"));
    }
}

public static function deleteImg($product_id)
{
    // هات كل الصور الخاصة بالمنتج
    $files = Image::where("product_id", $product_id)->get();

    foreach ($files as $img) {
        $path = storage_path("app/public/images/" . $img->img);

        if (file_exists($path)) {
            unlink($path); // امسح الصورة من الفولدر
        }

        $img->delete(); // امسح الريكورد من الداتا بيز
    }
}

    }

