<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Carbon\Carbon;

class Plot extends Model
{
    protected $fillable = ['name', 'name_ar', 'village_id', 'status'];


    public function village(){
        return $this->belongsTo(Village::class);
    }

    public function neighborhoods(){
        return $this->hasMany(Neighborhood::class);
    }

    public static function getPlotsLocale(){
        $plots = self::all();
        if (App::isLocale('ar')) {
            return $plots ->map(function($plot){
                $plot->name = $plot->name_ar;
                return $plot;
            });
        }
        return $plots;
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
