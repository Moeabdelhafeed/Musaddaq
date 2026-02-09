<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Carbon\Carbon;

class AssetType extends Model
{
    protected $fillable = ['name', 'name_ar', 'status'];

    public function contractTerms()
    {
        return $this->hasMany(ContractTerm::class);
    }

    public static function getAssetTypesLocale(){
        $assetTypes = self::all();
        if (App::isLocale('ar')) {
            return $assetTypes ->map(function($assetType){
                $assetType->name = $assetType->name_ar;
                return $assetType;
            });
        }
        return $assetTypes;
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
