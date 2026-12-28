<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'tenant_id',
        'room_id',
        'start_date',
        'duration_months',
        'total_price',
        'status',
        'payment_method', 
        'payment_status', 
        'snap_token',    
        'due_date',       
        'payment_scheme',
        'paid_months',
        'payment_scheme',
        'dp_amount',
        'remaining_amount',
        'platform_fee',
        'is_dp_paid',
        'payment_expires_at',
        'payout_status', 
        'checked_in_at',
        'checkout_date',
        'checkout_reason',
        'checked_out_at',
        'refund_bank_name',
        'refund_account_number',
        'refund_account_name',
        'refunded_at',
        'refund_proof_image',
        'room_unit_id'
    ];

    protected $casts = [
        'is_dp_paid' => 'boolean',
        'payment_expires_at' => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id');
    }

    public function review()
    {
        return $this->hasOne(Review::class, 'booking_id');
    }

    public function roomUnit()
{
    return $this->belongsTo(\App\Models\RoomUnit::class, 'room_unit_id');
}
}