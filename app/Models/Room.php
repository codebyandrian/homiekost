<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'kost_id',
        'room_name',
        'price_per_month',
        'total_rooms',
        'available_rooms',
        'facilities',
        'images',
        'categorized_images',
    ];

    protected $casts = [
        'facilities' => 'array',
        'images' => 'array',
        'categorized_images' => 'array',
    ];

    public function kost()
    {
        return $this->belongsTo(Kost::class);
    }

    public function units()
    {
        return $this->hasMany(RoomUnit::class);
    }
}