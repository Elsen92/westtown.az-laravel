<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CompanyRequest extends FormRequest
{
    public function rules(): array
    {
        $data= [
            'email'=>'required',
            'phone'=>'required',
            'iframe'=>'required',
            'image'=>[Rule::requiredIf(request()->method==self::METHOD_POST),'image','mimes:jpg,jpeg,png,svg,webp'],
            'logo'=>[Rule::requiredIf(request()->method==self::METHOD_POST),'image','mimes:jpg,jpeg,png,svg,webp'],
            'map_image'=>[Rule::requiredIf(request()->method==self::METHOD_POST),'image','mimes:jpg,jpeg,png,svg,webp'],
            'visual'=>'nullable',//kamera
            'visual1'=>'nullable',//kamera1
            'project_count'=>'nullable',
            'block_count'=>'nullable',
            'house_count'=>'nullable',
            'latitude'=>'required',
            'longitude'=>'required',
            'date'=>'date',
            'color'=>'nullable',
            'options'=>'nullable|array',
            'options.*'=>'nullable'
        ];
        return $this->mapLanguageValidations($data);
    }
    private function mapLanguageValidations($data){
        foreach (config('app.languages') as $lang){
            $data[$lang]='required|array';
            $data["$lang.title"]='required|string|min:2';
            $data["$lang.name"]='required|string|min:2';
            $data["$lang.description"]='required|string|min:2';
            $data["$lang.content"]='required|string|min:2';
            $data["$lang.address"]='required|string|min:2';
            $data["$lang.worked"]='required|string|min:2';
            $data["$lang.price"]='required|string|min:2';
//            $data["$lang.zone"]='nullable';
//            $data["$lang.territory"]='nullable';
        }
        return $data;
    }
}
