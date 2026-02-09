<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Carbon\Carbon;
class Neighborhood extends Model
{
    protected $fillable = ['name', 'name_ar', 'plot_id', 'status'];
   
    
    public function plot(){
        return $this->belongsTo(Plot::class);
    }


    public static function getNeighborhoodsLocale(){
        $neighborhoods = self::all();
        if (App::isLocale('ar')) {
            return $neighborhoods ->map(function($neighborhood){
                $neighborhood->name = $neighborhood->name_ar;
                return $neighborhood;
            });
        }
        return $neighborhoods;
    }

    public function getCreatedAtLocalAttribute()
    {
        return Carbon::parse($this->attributes['created_at'])
            ->timezone(config('app.timezone_name'))
            ->format('Y-m-d H:i:s');
    }

    public function getUpdatedAtLocalAttribute()
    {
        return Carbon::parse($this->attributes['updated_at'])
            ->timezone(config('app.timezone_name'))
            ->format('Y-m-d H:i:s');
    }
}
