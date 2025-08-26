<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "name" => 'required|string|min:1|max:30' ,
            "price" => 'required|numeric' ,
            "sale" => 'required|numeric|between:0,100' ,
            "count" => 'required|numeric' ,
            "img" => "required|array" ,
            "img.*" => "required|mimes:png,jpg" , 
        ];
    }
}
