<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    use HasFactory;

    protected $fillable = ['tenant_id', 'kost_id'];

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function kost()
    {
        return $this->belongsTo(Kost::class);
    }
}