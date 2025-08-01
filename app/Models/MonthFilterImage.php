<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonthFilterImage extends Model
{
     protected $table='monthfilter_images';
    protected $guarded=[];
    public $timestamps=false;
    
    public function monthfilter()
    {
        return $this->belongsTo(Monthfilter::class,'monthfilter_id','id');
    }
    public function company()
    {
        return $this->belongsTo(Company::class,'monthfilter_id','id');;
    }
}
