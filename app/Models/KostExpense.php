<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KostExpense extends Model
{
    use HasFactory;

    protected $fillable = [
        'kost_id',
        'owner_id',
        'category',
        'title',
        'amount',
        'expense_date',
        'notes',
    ];

    public function kost()
    {
        return $this->belongsTo(Kost::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}