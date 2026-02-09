<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Carbon\Carbon;

class ContractTerm extends Model
{
    protected $fillable = ['term', 'term_ar', 'status', 'asset_type_id'];

    public function assetType()
    {
        return $this->belongsTo(AssetType::class);
    }

    public static function getContractTermsLocale(){
        $contractTerms = self::all();
        if (App::isLocale('ar')) {
            return $contractTerms ->map(function($contractTerm){
                $contractTerm->term = $contractTerm->term_ar;
                return $contractTerm;
            });
        }
        return $contractTerms;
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
