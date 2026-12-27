<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    protected $fillable = [
        'tenant_id',
        'kost_id',
        'survey_date',
        'survey_time',
        'status',
        'notes'
    ];

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function kost()
    {
        return $this->belongsTo(Kost::class, 'kost_id');
    }
}