<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KostAnnouncement extends Model
{
    use HasFactory;

    protected $fillable = ['kost_id', 'owner_id', 'title', 'content', 'type'];

    public function kost()
    {
        return $this->belongsTo(Kost::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}