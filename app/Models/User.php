<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Carbon\Carbon;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'name_ar',
        'national_id',
        'phone_number',
        'password',
        'role_id',
        'phone_number_verified_at',
        'id_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $with = ['role'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'phone_number_verified_at' => 'datetime',
            'id_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }



    public function otps()
    {
        return $this->hasMany(OTP::class);
    }

    public function activeOtps()
    {
        return $this->hasMany(OTP::class)->where('expires_at', '>', now());
    }

    public function forgotPasswordOtps()
    {
        return $this->hasMany(ForgotPasswordOtp::class);
    }

    public function activeForgotPasswordOtps()
    {
        return $this->hasMany(ForgotPasswordOtp::class)->where('expires_at', '>', now());
    }

    public function changePhoneOtps()
    {
        return $this->hasMany(ChangePhoneOtp::class);
    }

    public function activeChangePhoneOtps()
    {
        return $this->hasMany(ChangePhoneOtp::class)->where('expires_at', '>', now());
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class, 'owner_id');
    }

    public function contractsAsTenant()
    {
        return $this->hasMany(Contract::class, 'tenant_id');
    }

    public function allContracts()
    {
        return Contract::where(function ($query) {
            $query->where('owner_id', $this->id)
                ->orWhere('tenant_id', $this->id);
        });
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

    public function certificates()
    {
        return $this->hasManyThrough(Certificate::class, Requests::class, 'user_id', 'request_id', 'id', 'id');
    }

    public function payments()
    {
        return $this->hasManyThrough(
            Payment::class,   // Final model
            Contract::class,  // Intermediate model
            'tenant_id',      // Foreign key on the contracts table (refers to users.id)
            'contract_id',    // Foreign key on the payments table (refers to contracts.id)
        );
    }

    public function routeNotificationForFcm()
    {
        return $this->fcm_token;
    }

    public function requests()
    {
        return $this->hasMany(Requests::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function delegationsAsOwner()
    {
        return $this->hasMany(Delegation::class, 'owner_id');
    }

    public function delegationsAsDelegate()
    {
        return $this->hasMany(Delegation::class, 'delegate_id');
    }

    public function contractsAsDelegate()
    {
        return $this->hasMany(Contract::class, 'created_by_delegate_id');
    }
}
