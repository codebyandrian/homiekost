<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomUnit extends Model
{
    protected $fillable = [
        'room_id',
        'unit_number',
        'status',
        'tenant_name',
        'tenant_phone',
        'start_date',
        'end_date',
        'payment_status',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    // Helper: cek apakah jatuh tempo dalam <= 7 hari
    public function isDueSoon(): bool
    {
        return $this->status === 'occupied'
            && $this->end_date
            && now()->diffInDays($this->end_date, false) <= 7
            && now()->diffInDays($this->end_date, false) >= 0;
    }

    // Helper: buat link WA otomatis untuk tagihan
    public function waBillingUrl(string $kostName, int $price): ?string
    {
        if (!$this->tenant_phone) return null;
        $phone = preg_replace('/[^0-9]/', '', $this->tenant_phone);
        if (str_starts_with($phone, '0')) $phone = '62' . substr($phone, 1);

        $nominal = 'Rp' . number_format($price, 0, ',', '.');
        $due = $this->end_date ? $this->end_date->format('d M Y') : '-';
        $msg = "Halo Kak {$this->tenant_name}, pengingat sewa *{$kostName}* (Kamar {$this->unit_number}) sebesar *{$nominal}* jatuh tempo pada *{$due}*. Terima kasih!";

        return "https://wa.me/{$phone}?text=" . urlencode($msg);
    }
}