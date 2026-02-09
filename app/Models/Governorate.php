<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Carbon\Carbon;

class Governorate extends Model
{
    protected $fillable = ['name', 'name_ar', 'status'];


    public function districts()
    {
        return $this->hasMany(District::class);
    }

    public static function getGovernoratesLocale(){
        $governorates = self::all();
        if (App::isLocale('ar')) {

            foreach ($governorates as $governorate) {
                $governorate->name = $governorate->name_ar;
            }

            return $governorates;
        }
        return $governorates;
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
