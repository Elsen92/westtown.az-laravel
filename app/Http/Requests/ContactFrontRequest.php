<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactFrontRequest extends FormRequest
{
    public function rules(): array
    {
        $data= [
            'phone'=>'required',
            'name'=>'nullable',
        ];
        return $data;
    }
}
