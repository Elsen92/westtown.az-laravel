<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Monthfilter extends Model
{
    use HasFactory;
    protected $table='monthfilter';
    protected $fillable=['live-cam','month_img', 'month_date','company_id'];

    protected $guarded=[];
      public function company()
    {
        return $this->belongsTo(Company::class,'company_id','id');
    }
      public function images()
    {
        return $this->hasMany(MonthFilterImage::class,'monthfilter_id','id');
    }
}
