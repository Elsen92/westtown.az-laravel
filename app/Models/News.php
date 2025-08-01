<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model implements TranslatableContract
{
    use Translatable;
    use HasFactory;
    protected $table='news';
    protected $guarded=[];
    public $translationModel=NewsTranslation::class;
    public $translatedAttributes = ['news_title','news_text','news_source',];
}
