<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'avatar',
        'package_type',
        'package_expires_at',
        'bank_name', 
        'account_number', 
        'account_holder_name', 
        'is_bank_verified', 
        'available_balance'
    ];

    public function withdrawals() { return $this->hasMany(Withdrawal::class); }
    
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function kosts()
    {
        return $this->hasMany(Kost::class, 'owner_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'tenant_id');
    }

    public function getActivePackage(): string
{
    if ($this->package_expires_at && \Carbon\Carbon::parse($this->package_expires_at)->isPast()) {
        return 'starter';
    }

    return $this->package_type ?? 'starter';
}

public function getPackageLimits(): array
{
    $pkg = $this->getActivePackage();

    return match ($pkg) {
        'enterprise' => [
            'name' => 'Enterprise Ads',
            'max_kosts' => 9999,
            'max_rooms_per_kost' => 9999,
            'priority' => 3,
            'is_featured' => true,
            'badge' => 'Enterprise Partner',
        ],
        'pro' => [
            'name' => 'Pro',
            'max_kosts' => 5,
            'max_rooms_per_kost' => 9999,
            'priority' => 2,
            'is_featured' => false,
            'badge' => 'Mitra Pro Terverifikasi',
        ],
        default => [
            'name' => 'Starter',
            'max_kosts' => 1,
            'max_rooms_per_kost' => 3,
            'priority' => 1,
            'is_featured' => false,
            'badge' => null,
        ],
    };
}
}