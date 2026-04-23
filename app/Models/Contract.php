<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Contract extends Model
{
    protected $fillable = ['owner_id', 'owner_phone_number', 'type_id', 'tenant_phone_number', 'tenant_id', 'governorate_id', 'district_id', 'village_id', 'plot_id', 'neighborhood_id', 'exact_location', 'asset_number', 'asset_type_id', 'start_date', 'duration', 'payment_term_id', 'payment_amount', 'status', 'terms', 'owner_signature', 'tenant_signature', 'delegation_id', 'created_by_delegate_id'];

    protected $casts = [
        'terms' => 'array',
        'start_date' => 'date',
    ];

    protected $with = ['owner', 'tenant', 'governorate', 'district', 'village', 'plot', 'neighborhood', 'assetType', 'paymentTerm', 'reason', 'terminate', 'payments', 'type'];
    
    
    public function getOwnerSignatureAttribute()
    {
        if (!$this->attributes['owner_signature']) {
            return null;
        }

        // returns full public URL
            return asset('storage/' . $this->attributes['owner_signature']);
    }

    public function getTenantSignatureAttribute()
    {
        if (!$this->attributes['tenant_signature']) {
            return null;
        }
        // returns full public URL
        return asset('storage/' . $this->attributes['tenant_signature']);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function governorate()
    {
        return $this->belongsTo(Governorate::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function village()
    {
        return $this->belongsTo(Village::class);
    }
    
    public function plot()
    {
        return $this->belongsTo(Plot::class);
    }

    public function neighborhood()
    {
        return $this->belongsTo(Neighborhood::class);
    }
    
    public function assetType()
    {
        return $this->belongsTo(AssetType::class);
    }

    public function paymentTerm()
    {
        return $this->belongsTo(PaymentTerm::class);
    }

    public function reason()
    {
        return $this->hasOne(Reason::class);
    }

    public function terminate()
    {
        return $this->hasOne(Terminate::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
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

    public function type()
    {
        return $this->belongsTo(Type::class);
    }

    public function requests()
    {
        return $this->hasMany(Requests::class);
    }

    public function delegation()
    {
        return $this->belongsTo(Delegation::class);
    }

    public function createdByDelegate()
    {
        return $this->belongsTo(User::class, 'created_by_delegate_id');
    }

    public function getIsViaDelegationAttribute()
    {
        return !is_null($this->delegation_id);
    }
}
