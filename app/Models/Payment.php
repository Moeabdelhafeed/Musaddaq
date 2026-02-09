<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;


class Payment extends Model
{
    protected $fillable = ['contract_id', 'request_id', 'amount', 'paid_amount', 'end_date', 'paid_at', 'status'];

    protected $with = ['request'];

    public function contract()
    {
        return $this->belongsTo(Contract::class);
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

    public function request()
    {
        return $this->belongsTo(Requests::class, 'request_id');
    }
}
