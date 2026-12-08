<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Mobil;
use App\Models\TestDrive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TestDriveController extends Controller
{
    public function store(Request $request, Mobil $mobil)
    {
        $validated = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:255'],
            'nomor_telepon' => ['required', 'string', 'max:20'],
            'tanggal_test_drive' => ['required', 'date', 'after_or_equal:today'],
            'jam_test_drive' => ['required', 'date_format:H:i'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ], [
            'nama_pelanggan.required' => 'Nama wajib diisi.',
            'nomor_telepon.required' => 'Nomor WhatsApp wajib diisi.',
            'tanggal_test_drive.required' => 'Tanggal Test Drive wajib diisi.',
            'tanggal_test_drive.after_or_equal' => 'Tanggal Test Drive tidak boleh sebelum hari ini.',
            'jam_test_drive.required' => 'Jam Test Drive wajib diisi.',
        ]);

        if ($mobil->status !== 'tersedia') {
            return back()->with(
                'error',
                'Maaf, mobil ini sudah tidak tersedia untuk Test Drive.'
            );
        }

        DB::transaction(function () use ($validated, $mobil) {
            $customer = Customer::create([
                'nama_pelanggan' => $validated['nama_pelanggan'],
                'nomor_telepon' => $validated['nomor_telepon'],
            ]);

            TestDrive::create([
                'customer_id' => $customer->id,
                'mobil_id' => $mobil->id,
                'processed_by' => null,
                'tanggal_test_drive' => $validated['tanggal_test_drive'],
                'jam_test_drive' => $validated['jam_test_drive'],
                'status' => 'menunggu',
                'catatan' => $validated['catatan'] ?? null,
            ]);
        });

        return redirect()
            ->route('mobil.show', $mobil->id)
            ->with(
                'success_test_drive',
                'Pengajuan Test Drive berhasil dikirim! Admin Yohan Auto akan menghubungi Anda.'
            );
    }
}
