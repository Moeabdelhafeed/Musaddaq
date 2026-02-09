<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = ['request_id', 'file'];

    protected $hidden = ['file'];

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
