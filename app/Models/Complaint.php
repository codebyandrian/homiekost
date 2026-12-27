<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_code',
        'tenant_id',
        'kost_id',
        'room_id',
        'category',
        'priority',
        'title',
        'description',
        'photo_path',
        'status',
        'owner_response',
    ];

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function kost()
    {
        return $this->belongsTo(Kost::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}