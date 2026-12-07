<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Brand;
use App\Models\Customer;
use App\Models\Mobil;
use App\Models\TestDrive;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FrontendController extends Controller
{
    public function index(Request $request): View
    {
        $mobils = Mobil::query()
            ->with(['brand', 'images'])
            ->where('status', 'tersedia')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->string('q')->toString();
                $query->where(function ($subQuery) use ($term) {
                    $subQuery->where('nama_mobil', 'like', "%{$term}%")
                        ->orWhereHas('brand', fn ($brandQuery) => $brandQuery->where('nama_merek', 'like', "%{$term}%"));
                });
            })
            ->when($request->filled('brand'), fn ($query) => $query->where('brand_id', $request->integer('brand')))
            ->latest()
            ->get();

        $brands = Brand::query()->orderBy('nama_merek')->get();

        return view('welcome', compact('mobils', 'brands'));
    }

    public function show(Mobil $mobil): View
    {
        abort_if($mobil->status === 'terjual', 404);

        $mobil->load(['brand', 'images']);

        return view('mobils.show', compact('mobil'));
    }

    public function booking(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'mobil_id' => ['required', 'exists:mobils,id'],
            'nama_pelanggan' => ['required', 'string', 'max:255'],
            'nomor_telepon' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'alamat' => ['nullable', 'string', 'max:2000'],
            'tanggal_pemesanan' => ['required', 'date', 'after_or_equal:today'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);

        $mobil = Mobil::findOrFail($data['mobil_id']);
        if ($mobil->status !== 'tersedia') {
            return back()->withErrors(['mobil_id' => 'Mobil ini sudah tidak tersedia.'])->withInput();
        }

        DB::transaction(function () use ($data) {
            $customer = Customer::create([
                'nama_pelanggan' => $data['nama_pelanggan'],
                'nomor_telepon' => $data['nomor_telepon'],
                'email' => $data['email'] ?? null,
                'alamat' => $data['alamat'] ?? null,
            ]);

            Booking::create([
                'customer_id' => $customer->id,
                'mobil_id' => $data['mobil_id'],
                'tanggal_pemesanan' => $data['tanggal_pemesanan'],
                'status' => 'menunggu',
                'catatan' => $data['catatan'] ?? null,
            ]);
        });

        return redirect()->route('mobil.show', $mobil)->with('success', 'Permintaan pemesanan berhasil dikirim. Tim Yohan Auto akan menghubungi kamu.');
    }

    public function testDrive(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'mobil_id' => ['required', 'exists:mobils,id'],
            'nama_pelanggan' => ['required', 'string', 'max:255'],
            'nomor_telepon' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'tanggal_test_drive' => ['required', 'date', 'after_or_equal:today'],
            'jam_test_drive' => ['required', 'date_format:H:i'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);

        $mobil = Mobil::findOrFail($data['mobil_id']);
        if ($mobil->status !== 'tersedia') {
            return back()->withErrors(['mobil_id' => 'Mobil ini sudah tidak tersedia.'])->withInput();
        }

        DB::transaction(function () use ($data) {
            $customer = Customer::create([
                'nama_pelanggan' => $data['nama_pelanggan'],
                'nomor_telepon' => $data['nomor_telepon'],
                'email' => $data['email'] ?? null,
            ]);

            TestDrive::create([
                'customer_id' => $customer->id,
                'mobil_id' => $data['mobil_id'],
                'tanggal_test_drive' => $data['tanggal_test_drive'],
                'jam_test_drive' => $data['jam_test_drive'],
                'status' => 'menunggu',
                'catatan' => $data['catatan'] ?? null,
            ]);
        });

        return redirect()->route('mobil.show', $mobil)->with('success', 'Permintaan test drive berhasil dikirim. Tim Yohan Auto akan menghubungi kamu untuk konfirmasi.');
    }
}
