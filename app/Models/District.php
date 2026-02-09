<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Carbon\Carbon;

class District extends Model
{
    protected $fillable = ['name', 'name_ar', 'governorate_id', 'status'];
  

    public function governorate()
    {
        return $this->belongsTo(Governorate::class);
    }

    public function villages()
    {
        return $this->hasMany(Village::class);
    }

    public static function getDistrictsLocale(){
        $districts = self::all();
        if (App::isLocale('ar')) {
            return $districts ->map(function($district){
                $district->name = $district->name_ar;
                return $district;
            });
        }
        return $districts;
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
