<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DelegationClause extends Model
{
    protected $fillable = [
        'delegation_id',
        'clause_text',
        'sort_order',
    ];

    public function delegation()
    {
        return $this->belongsTo(Delegation::class);
    }
}
