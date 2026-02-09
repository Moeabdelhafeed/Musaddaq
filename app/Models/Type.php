<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Type extends Model
{
    protected $fillable = ['name', 'name_ar', 'status'];


    public static function getTypesLocale(){
        $types = self::all();
        if (App::isLocale('ar')) {

            foreach ($types as $type) {
                $type->name = $type->name_ar;
            }

            return $types;
        }
        return $types;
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
