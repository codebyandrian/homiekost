<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_code',
        'package_type',
        'amount',
        'payment_status',
        'snap_token',
        'paid_at',
        'expires_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}