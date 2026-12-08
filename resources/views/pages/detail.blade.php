@extends('layouts.app')

@section('title', $mobil->nama_mobil)

@section('content')

@php
    $fotoUtama = $mobil->images->firstWhere('foto_utama', true)
        ?? $mobil->images->first();
@endphp

{{-- DETAIL MOBIL --}}
<section class="bg-gray-50 py-10">
    <div class="mx-auto max-w-7xl px-6">

        {{-- Navigasi --}}
        <div class="mb-6 text-sm text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-red-600">
                Beranda
            </a>
            <span class="mx-2">/</span>
            <a href="{{ route('katalog') }}" class="hover:text-red-600">
                Katalog
            </a>
            <span class="mx-2">/</span>
            <span class="text-gray-900">{{ $mobil->nama_mobil }}</span>
        </div>

        <div class="grid gap-10 lg:grid-cols-2">

            {{-- Galeri Foto --}}
            <div>
                <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
                    @if ($fotoUtama)
                        <img
                            src="{{ asset('storage/' . $fotoUtama->foto) }}"
                            alt="{{ $mobil->nama_mobil }}"
                            class="h-[420px] w-full object-cover"
                        >
                    @else
                        <div class="flex h-[420px] items-center justify-center text-gray-400">
                            Foto belum tersedia
                        </div>
                    @endif
                </div>

                @if ($mobil->images->count() > 1)
                    <div class="mt-4 grid grid-cols-3 gap-3 sm:grid-cols-5">
                        @foreach ($mobil->images as $image)
                            <img
                                src="{{ asset('storage/' . $image->foto) }}"
                                alt="Foto {{ $mobil->nama_mobil }}"
                                class="h-24 w-full rounded-lg object-cover"
                            >
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Informasi Mobil --}}
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-red-600">
                    {{ $mobil->brand->nama_merek ?? 'Merek tidak tersedia' }}
                </p>

                <h1 class="mt-2 text-3xl font-bold text-gray-900">
                    {{ $mobil->nama_mobil }}
                </h1>

                <p class="mt-3 text-3xl font-bold text-red-600">
                    Rp{{ number_format($mobil->harga, 0, ',', '.') }}
                </p>

                {{-- Status --}}
                <div class="mt-5">
                    @if ($mobil->status === 'tersedia')
                        <span class="rounded-full bg-green-100 px-4 py-2 text-sm font-semibold text-green-700">
                            Tersedia
                        </span>
                    @elseif ($mobil->status === 'dipesan')
                        <span class="rounded-full bg-yellow-100 px-4 py-2 text-sm font-semibold text-yellow-700">
                            Sedang Dipesan
                        </span>
                    @else
                        <span class="rounded-full bg-red-100 px-4 py-2 text-sm font-semibold text-red-700">
                            Terjual
                        </span>
                    @endif
                </div>

                {{-- Spesifikasi --}}
                <div class="mt-8 border-t border-gray-200 pt-6">
                    <h2 class="text-lg font-bold">Spesifikasi Mobil</h2>

                    <div class="mt-4 grid grid-cols-2 gap-5">
                        <div>
                            <p class="text-sm text-gray-500">Tahun</p>
                            <p class="mt-1 font-semibold">{{ $mobil->tahun }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Transmisi</p>
                            <p class="mt-1 font-semibold">{{ $mobil->transmisi }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Bahan Bakar</p>
                            <p class="mt-1 font-semibold">{{ $mobil->jenis_bahan_bakar }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Kilometer</p>
                            <p class="mt-1 font-semibold">
                                {{ number_format($mobil->kilometer, 0, ',', '.') }} km
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Warna</p>
                            <p class="mt-1 font-semibold">{{ $mobil->warna }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Merek</p>
                            <p class="mt-1 font-semibold">
                                {{ $mobil->brand->nama_merek ?? '-' }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div class="mt-8 border-t border-gray-200 pt-6">
                    <h2 class="text-lg font-bold">Deskripsi Mobil</h2>

                    <p class="mt-3 leading-relaxed text-gray-600">
                        {{ $mobil->deskripsi ?: 'Belum ada deskripsi untuk mobil ini.' }}
                    </p>
                </div>

                {{-- Tombol Booking dan Test Drive --}}
                @if ($mobil->status === 'tersedia')
                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a
                            href="#booking"
                            class="rounded-lg bg-red-600 px-6 py-3 text-center font-semibold text-white hover:bg-red-700"
                        >
                            Booking Mobil
                        </a>

                        <a
                            href="#test-drive"
                            class="rounded-lg border border-gray-900 px-6 py-3 text-center font-semibold text-gray-900 hover:bg-gray-900 hover:text-white"
                        >
                            Jadwalkan Test Drive
                        </a>
                    </div>
                @else
                    <div class="mt-8 rounded-lg bg-gray-100 p-4 text-sm text-gray-600">
                        Mobil ini sedang tidak tersedia untuk booking atau test drive.
                    </div>
                @endif

            </div>
        </div>
    </div>
</section>

{{-- FORM BOOKING MOBIL --}}
@if ($mobil->status === 'tersedia')
    <section id="booking" class="bg-white py-12">
        <div class="mx-auto max-w-3xl px-6">
            <div class="rounded-2xl border border-gray-200 p-6 shadow-sm sm:p-8">

                <h2 class="text-2xl font-bold text-gray-900">
                    Booking Mobil
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    Isi formulir berikut untuk mengajukan pemesanan mobil.
                </p>

                {{-- Pesan berhasil --}}
                @if (session('success'))
                    <div class="mt-5 rounded-lg bg-green-100 p-4 text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Pesan error --}}
                @if (session('error'))
                    <div class="mt-5 rounded-lg bg-red-100 p-4 text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                <form
                    action="{{ route('mobil.booking', $mobil->id) }}"
                    method="POST"
                    class="mt-6 space-y-5"
                >
                    @csrf

                    {{-- Nama Pelanggan --}}
                    <div>
                        <label
                            for="nama_pelanggan"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Nama Lengkap
                        </label>

                        <input
                            type="text"
                            id="nama_pelanggan"
                            name="nama_pelanggan"
                            value="{{ old('nama_pelanggan') }}"
                            required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-600 focus:outline-none"
                            placeholder="Masukkan nama lengkap"
                        >

                        @error('nama_pelanggan')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Nomor WhatsApp --}}
                    <div>
                        <label
                            for="nomor_telepon"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Nomor WhatsApp
                        </label>

                        <input
                            type="tel"
                            id="nomor_telepon"
                            name="nomor_telepon"
                            value="{{ old('nomor_telepon') }}"
                            required
                            maxlength="20"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-600 focus:outline-none"
                            placeholder="Contoh: 081234567890"
                        >

                        @error('nomor_telepon')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Catatan --}}
                    <div>
                        <label
                            for="catatan"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Catatan Pemesanan
                            <span class="font-normal text-gray-400">
                                (Opsional)
                            </span>
                        </label>

                        <textarea
                            id="catatan"
                            name="catatan"
                            rows="4"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-600 focus:outline-none"
                            placeholder="Tuliskan pertanyaan atau catatan pemesanan..."
                        >{{ old('catatan') }}</textarea>

                        @error('catatan')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Tombol Submit --}}
                    <button
                        type="submit"
                        class="w-full rounded-lg bg-red-600 px-6 py-3 font-semibold text-white transition hover:bg-red-700"
                    >
                        Kirim Booking
                    </button>

                </form>
            </div>
        </div>
    </section>

    {{-- FORM TEST DRIVE --}}
    <section id="test-drive" class="bg-gray-50 py-12">
        <div class="mx-auto max-w-3xl px-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

                <h2 class="text-2xl font-bold text-gray-900">
                    Jadwalkan Test Drive
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    Isi formulir berikut untuk mengajukan jadwal mencoba mobil.
                </p>

                {{-- Pesan berhasil --}}
                @if (session('success_test_drive'))
                    <div class="mt-5 rounded-lg bg-green-100 p-4 text-green-700">
                        {{ session('success_test_drive') }}
                    </div>
                @endif

                <form
                    action="{{ route('mobil.test-drive', $mobil->id) }}"
                    method="POST"
                    class="mt-6 space-y-5"
                >
                    @csrf

                    {{-- Nama Pelanggan --}}
                    <div>
                        <label
                            for="nama_pelanggan_test_drive"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Nama Lengkap
                        </label>

                        <input
                            type="text"
                            id="nama_pelanggan_test_drive"
                            name="nama_pelanggan"
                            value="{{ old('nama_pelanggan') }}"
                            required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-600 focus:outline-none"
                            placeholder="Masukkan nama lengkap"
                        >

                        @error('nama_pelanggan')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Nomor WhatsApp --}}
                    <div>
                        <label
                            for="nomor_telepon_test_drive"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Nomor WhatsApp
                        </label>

                        <input
                            type="tel"
                            id="nomor_telepon_test_drive"
                            name="nomor_telepon"
                            value="{{ old('nomor_telepon') }}"
                            required
                            maxlength="20"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-600 focus:outline-none"
                            placeholder="Contoh: 081234567890"
                        >

                        @error('nomor_telepon')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Tanggal Test Drive --}}
                    <div>
                        <label
                            for="tanggal_test_drive"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Tanggal Test Drive
                        </label>

                        <input
                            type="date"
                            id="tanggal_test_drive"
                            name="tanggal_test_drive"
                            value="{{ old('tanggal_test_drive') }}"
                            min="{{ date('Y-m-d') }}"
                            required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-600 focus:outline-none"
                        >

                        @error('tanggal_test_drive')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Jam Test Drive --}}
                    <div>
                        <label
                            for="jam_test_drive"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Jam Test Drive
                        </label>

                        <input
                            type="time"
                            id="jam_test_drive"
                            name="jam_test_drive"
                            value="{{ old('jam_test_drive') }}"
                            required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-600 focus:outline-none"
                        >

                        @error('jam_test_drive')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Catatan --}}
                    <div>
                        <label
                            for="catatan_test_drive"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Catatan
                            <span class="font-normal text-gray-400">
                                (Opsional)
                            </span>
                        </label>

                        <textarea
                            id="catatan_test_drive"
                            name="catatan"
                            rows="4"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-red-600 focus:outline-none"
                            placeholder="Tuliskan catatan tambahan..."
                        >{{ old('catatan') }}</textarea>

                        @error('catatan')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Tombol Submit --}}
                    <button
                        type="submit"
                        class="w-full rounded-lg bg-gray-900 px-6 py-3 font-semibold text-white transition hover:bg-red-700"
                    >
                        Kirim Pengajuan Test Drive
                    </button>

                </form>
            </div>
        </div>
    </section>
@endif

@endsection
