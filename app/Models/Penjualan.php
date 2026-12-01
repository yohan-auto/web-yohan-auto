<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class Penjualan extends Model
{
    protected $fillable = [
        'customer_id',
        'mobil_id',
        'booking_id',
        'recorded_by',
        'nomor_faktur',
        'tanggal_penjualan',
        'total_harga',
        'metode_pembayaran',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_penjualan' => 'date',
            'total_harga' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Penjualan $penjualan) {

            // Membuat nomor faktur otomatis
            if (blank($penjualan->nomor_faktur)) {
                $year = $penjualan->tanggal_penjualan
                    ? date('Y', strtotime($penjualan->tanggal_penjualan))
                    : now()->year;

                $prefix = 'INV-' . $year . '-';

                $lastInvoice = static::where(
                    'nomor_faktur',
                    'like',
                    $prefix . '%'
                )
                    ->orderByDesc('id')
                    ->value('nomor_faktur');

                $lastNumber = 0;

                if ($lastInvoice && preg_match('/-(\d+)$/', $lastInvoice, $matches)) {
                    $lastNumber = (int) $matches[1];
                }

                $penjualan->nomor_faktur = $prefix . str_pad(
                    $lastNumber + 1,
                    3,
                    '0',
                    STR_PAD_LEFT
                );
            }

            // Mengisi admin yang mencatat transaksi
            if (Auth::check() && blank($penjualan->recorded_by)) {
                $penjualan->recorded_by = Auth::id();
            }
        });
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function mobil(): BelongsTo
    {
        return $this->belongsTo(Mobil::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
