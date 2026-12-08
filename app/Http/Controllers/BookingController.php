<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Mobil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function store(Request $request, Mobil $mobil)
    {
        $validated = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:255'],
            'nomor_telepon' => ['required', 'string', 'max:20'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ], [
            'nama_pelanggan.required' => 'Nama wajib diisi.',
            'nomor_telepon.required' => 'Nomor WhatsApp wajib diisi.',
        ]);

        if ($mobil->status !== 'tersedia') {
            return back()->with(
                'error',
                'Maaf, mobil ini sudah tidak tersedia untuk booking.'
            );
        }

        DB::transaction(function () use ($validated, $mobil) {
            $customer = Customer::create([
                'nama_pelanggan' => $validated['nama_pelanggan'],
                'nomor_telepon' => $validated['nomor_telepon'],
            ]);

            Booking::create([
                'customer_id' => $customer->id,
                'mobil_id' => $mobil->id,
                'processed_by' => null,
                'tanggal_pemesanan' => now()->toDateString(),
                'status' => 'menunggu',
                'catatan' => $validated['catatan'] ?? null,
            ]);
        });

        return redirect()
            ->route('mobil.show', $mobil->id)
            ->with('success', 'Booking berhasil dikirim! Admin Yohan Auto akan menghubungi Anda.');
    }
}
