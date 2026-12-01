<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'nama_pelanggan',
        'nomor_telepon',
        'email',
        'alamat',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
