<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContractCertificate extends Model
{
    protected $fillable = ['contract_id', 'request_id', 'file'];

    protected $hidden = ['file'];

    public function contract()
    {
        return $this->belongsTo(Contract::class, 'contract_id');
    }

    public function request()
    {
        return $this->belongsTo(Requests::class, 'request_id');
    }

    public function user()
    {
        return $this->hasOneThrough(User::class, Requests::class, 'id', 'id', 'request_id', 'user_id');
    }

    public function getFileAttribute()
    {
        return asset('storage/' . $this->attributes['file']);
    }
}
