<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DelegationTerminate extends Model
{
    protected $fillable = [
        'delegation_id',
        'owner_terminated',
        'delegate_terminated',
        'previous_status',
        'reason',
        'terminated_at',
    ];

    protected $casts = [
        'owner_terminated' => 'boolean',
        'delegate_terminated' => 'boolean',
        'terminated_at' => 'datetime',
    ];

    public function delegation()
    {
        return $this->belongsTo(Delegation::class);
    }
}
