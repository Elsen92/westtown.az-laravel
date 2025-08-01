<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NewsRequest extends FormRequest
{
    public function rules(): array
    {
        $data= [
            'news_img'=> [Rule::requiredIf(request()->method == self::METHOD_POST),'image','mimes:jpg,jpeg,png'],
            'news_date'=>'nullable',
        ];

        return $this->mapLanguageValidations($data);
    }
    private function mapLanguageValidations($data){
        foreach (config('app.languages') as $lang){
            $data[$lang]='required|array';
            $data["$lang.news_title"]='string';
            $data["$lang.news_text"]='nullable';
            $data["$lang.news_source"]='nullable';

        }
        return $data;
    }
}
