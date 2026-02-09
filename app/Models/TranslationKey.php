<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TranslationKey extends Model
{
    protected $fillable = ['key'];

    public function translationArValue(){
        return $this->hasOne(TranslationValue::class)->where('locale', 'ar');
    }

    public function translationEnValue(){
        return $this->hasOne(TranslationValue::class)->where('locale', 'en');
    }

    public function translationValues(){
        return $this->hasMany(TranslationValue::class);
    }
}
