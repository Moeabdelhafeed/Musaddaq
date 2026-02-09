<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Carbon\Carbon;

class PaymentTerm extends Model
{
    protected $fillable = ['name', 'name_ar', 'duration'];

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }

    public static function getPaymentTermsLocale(){
        $paymentTerms = self::all();
        if (App::isLocale('ar')) {
            return $paymentTerms ->map(function($paymentTerm){
                $paymentTerm->name = $paymentTerm->name_ar;
                return $paymentTerm;
            });
        }
        return $paymentTerms;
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
