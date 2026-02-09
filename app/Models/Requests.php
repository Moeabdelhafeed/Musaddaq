<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Requests extends Model
{
    protected $fillable = [
        'user_id',
        'billing_no',
        'bill_no',
        'contract_id',
        'service_type',
        'amount',
        'status',
        'issue_date',
        'due_date',
        'expiry_date',
        'paid_at',
        'joebpps_trx',
        'bank_trx_id',
    ];

    protected $casts = [
        'amount' => 'decimal:3',
        'issue_date' => 'datetime',
        'due_date' => 'datetime',
        'expiry_date' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function certificate()
    {
        return $this->hasOne(Certificate::class, 'request_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'request_id');
    }


    public function contractCertificate()
    {
        return $this->hasOne(ContractCertificate::class, 'request_id');
    }

    public function contract()
    {
        return $this->belongsTo(Contract::class, 'contract_id');
    }
}
