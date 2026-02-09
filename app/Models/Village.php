<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Carbon\Carbon;

class Village extends Model
{
    protected $fillable = ['name', 'name_ar', 'district_id', 'status'];
  

    public function district(){
        return $this->belongsTo(District::class);
    }

    public function plots(){
        return $this->hasMany(Plot::class);
    }

    public static function getVillagesLocale(){
        $villages = self::all();
        if (App::isLocale('ar')) {
            return $villages ->map(function($village){
                $village->name = $village->name_ar;
                return $village;
            });
        }
        return $villages;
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
