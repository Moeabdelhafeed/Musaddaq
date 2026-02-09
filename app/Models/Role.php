<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Role extends Model
{
    protected $fillable = ['name'];

    public function users()
    {
        return $this->hasMany(User::class);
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
