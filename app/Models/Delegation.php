<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Delegation extends Model
{
    protected $fillable = [
        'owner_id',
        'delegate_id',
        'delegate_type',
        'bar_number',
        'status',
        'governorate_id',
        'district_id',
        'village_id',
        'plot_id',
        'neighborhood_id',
        'exact_location',
        'asset_number',
        'asset_type_id',
        'owner_signature',
        'delegate_signature',
        'terminated_at',
        'terminated_by',
        'termination_reason',
    ];

    protected $casts = [
        'terminated_at' => 'datetime',
    ];

    protected $with = ['owner', 'delegate', 'governorate', 'district', 'village', 'plot', 'neighborhood', 'assetType'];

    public function getOwnerSignatureAttribute()
    {
        if (!isset($this->attributes['owner_signature']) || !$this->attributes['owner_signature']) {
            return null;
        }
        return asset('storage/' . $this->attributes['owner_signature']);
    }

    public function getDelegateSignatureAttribute()
    {
        if (!isset($this->attributes['delegate_signature']) || !$this->attributes['delegate_signature']) {
            return null;
        }
        return asset('storage/' . $this->attributes['delegate_signature']);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function delegate()
    {
        return $this->belongsTo(User::class, 'delegate_id');
    }

    public function terminatedByUser()
    {
        return $this->belongsTo(User::class, 'terminated_by');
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

    public function clauses()
    {
        return $this->hasMany(DelegationClause::class);
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }

    public function currentContract()
    {
        return $this->hasOne(Contract::class)->whereIn('status', ['pending', 'not_started', 'active']);
    }

    public function terminate()
    {
        return $this->hasOne(DelegationTerminate::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeForOwner($query, $userId)
    {
        return $query->where('owner_id', $userId);
    }

    public function scopeForDelegate($query, $userId)
    {
        return $query->where('delegate_id', $userId);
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
