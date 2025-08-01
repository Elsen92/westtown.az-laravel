<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class MonthFilterImageRequest extends FormRequest
{
   
    public function rules(): array
    {
         $data= [
            'monthfilter_id'=>'numeric|exists:monthfilter,id',
            'active'=>'nullable|boolean',
            'image'=>[Rule::requiredIf(request()->method==self::METHOD_POST),'image','mimes:jpg,jpeg,png,svg,webp'],
        ];
//                dd(request()->toArray());
        return $data;
    }
}
