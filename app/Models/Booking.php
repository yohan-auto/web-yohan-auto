<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'customer_id',
        'mobil_id',
        'processed_by',
        'tanggal_pemesanan',
        'status',
        'catatan',
        'tanggal_diproses',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pemesanan' => 'date',
            'tanggal_diproses' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function mobil(): BelongsTo
    {
        return $this->belongsTo(Mobil::class);
    }

    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
