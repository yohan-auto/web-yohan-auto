@extends('layouts.app')

@section('title', 'Katalog Mobil')

@section('content')

<section class="min-h-[70vh] bg-gray-50">
    <div class="mx-auto max-w-7xl px-5 py-10 lg:px-8">

        {{-- HEADER KATALOG --}}
        <div class="mb-8">
            <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-red-700">
                Yohan Auto Showroom
            </p>

            <h1 class="text-3xl font-bold tracking-tight text-gray-900 md:text-4xl">
                Katalog Mobil Bekas
            </h1>

            <p class="mt-2 max-w-xl text-sm leading-relaxed text-gray-500">
                Temukan mobil bekas berkualitas dengan pilihan harga
                dan merek sesuai kebutuhan Anda.
            </p>
        </div>

        {{-- SIDEBAR DAN KATALOG --}}
        <div class="grid grid-cols-1 items-start gap-7 lg:grid-cols-[260px_minmax(0,1fr)]">

            {{-- SIDEBAR FILTER --}}
            <aside class="lg:sticky lg:top-6">

                <form action="{{ route('katalog') }}" method="GET"
                    class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                    <details open>
                        <summary class="mb-5 flex cursor-pointer list-none items-center justify-between text-base font-bold text-gray-900 lg:pointer-events-none">
                            Filter Mobil
                            <span class="text-xs font-normal text-gray-400 lg:hidden">
                                Buka / Tutup
                            </span>
                        </summary>

                        <div class="space-y-5">

                            {{-- PENCARIAN --}}
                            <div>
                                <label for="search"
                                    class="mb-2 block text-sm font-semibold text-gray-700">
                                    Cari Nama Mobil
                                </label>

                                <input
                                    type="text"
                                    name="search"
                                    id="search"
                                    value="{{ $search }}"
                                    placeholder="Contoh: Avanza..."
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none transition focus:border-red-600 focus:ring-2 focus:ring-red-100"
                                >
                            </div>

                            {{-- MEREK --}}
                            <div>
                                <label for="brand"
                                    class="mb-2 block text-sm font-semibold text-gray-700">
                                    Merek Mobil
                                </label>

                                <select
                                    name="brand"
                                    id="brand"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm outline-none transition focus:border-red-600 focus:ring-2 focus:ring-red-100"
                                >
                                    <option value="">Semua Merek</option>

                                    @foreach ($brands as $brand)
                                        <option
                                            value="{{ $brand->id }}"
                                            {{ $brandId == $brand->id ? 'selected' : '' }}
                                        >
                                            {{ $brand->nama_merek }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- HARGA --}}
                            <div>
                                <label for="price"
                                    class="mb-2 block text-sm font-semibold text-gray-700">
                                    Rentang Harga
                                </label>

                                <select
                                    name="price"
                                    id="price"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm outline-none transition focus:border-red-600 focus:ring-2 focus:ring-red-100"
                                >
                                    <option value="">Semua Harga</option>

                                    @foreach ($priceRanges as $value => $label)
                                        <option
                                            value="{{ $value }}"
                                            {{ $priceRange === $value ? 'selected' : '' }}
                                        >
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- TOMBOL --}}
                            <div class="space-y-2 border-t border-gray-100 pt-4">

                                <button
                                    type="submit"
                                    class="w-full rounded-lg bg-red-700 px-4 py-3 text-sm font-semibold text-white transition hover:bg-red-800"
                                >
                                    Terapkan Filter
                                </button>

                                <a
                                    href="{{ route('katalog') }}"
                                    class="block w-full rounded-lg border border-gray-300 px-4 py-3 text-center text-sm font-semibold text-gray-600 transition hover:bg-gray-50"
                                >
                                    Reset Filter
                                </a>

                            </div>

                        </div>
                    </details>
                </form>
            </aside>

            {{-- AREA DAFTAR MOBIL --}}
            <div class="min-w-0">

                {{-- JUDUL DAN JUMLAH MOBIL --}}
                <div class="mb-5 flex flex-wrap items-end justify-between gap-2 border-b border-gray-200 pb-4">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">
                            Pilihan Mobil
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Temukan kendaraan yang sesuai dengan kebutuhan Anda.
                        </p>
                    </div>

                    <p class="text-sm font-medium text-gray-500">
                        {{ $mobils->total() }} mobil ditemukan
                    </p>
                </div>

                {{-- GRID KARTU --}}
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

                    @forelse ($mobils as $mobil)

                        <article class="group overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">

                            {{-- FOTO MOBIL --}}
                            <div class="relative h-44 overflow-hidden bg-gray-100">

                                @if ($mobil->images->isNotEmpty())
                                    <img
                                        src="{{ asset('storage/' . $mobil->images->first()->foto) }}"
                                        alt="{{ $mobil->nama_mobil }}"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                    >
                                @else
                                    <div class="flex h-full flex-col items-center justify-center text-gray-400">
                                        <span class="text-4xl">🚗</span>
                                        <p class="mt-2 text-xs">Foto belum tersedia</p>
                                    </div>
                                @endif

                                {{-- STATUS --}}
                                <span class="absolute right-3 top-3 rounded-full px-3 py-1 text-xs font-semibold shadow-sm
                                    {{ $mobil->status === 'tersedia'
                                        ? 'bg-green-100 text-green-700'
                                        : ($mobil->status === 'dipesan'
                                            ? 'bg-yellow-100 text-yellow-700'
                                            : 'bg-red-100 text-red-700') }}">
                                    {{ ucfirst($mobil->status) }}
                                </span>

                            </div>

                            {{-- INFORMASI MOBIL --}}
                            <div class="p-4">

                                <p class="text-xs font-bold uppercase tracking-wider text-red-700">
                                    {{ $mobil->brand->nama_merek ?? 'Merek tidak tersedia' }}
                                </p>

                                <h3 class="mt-1 text-lg font-bold text-gray-900">
                                    {{ $mobil->nama_mobil }}
                                </h3>

                                <p class="mt-1 text-sm text-gray-500">
                                    Tahun {{ $mobil->tahun }}
                                </p>

                                {{-- SPESIFIKASI --}}
                                <div class="mt-4 grid grid-cols-2 gap-y-3 border-y border-gray-100 py-3">

                                    <div>
                                        <p class="text-xs text-gray-400">Kilometer</p>
                                        <p class="mt-1 text-sm font-semibold text-gray-700">
                                            {{ number_format($mobil->kilometer, 0, ',', '.') }} km
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-gray-400">Transmisi</p>
                                        <p class="mt-1 text-sm font-semibold text-gray-700">
                                            {{ ucfirst($mobil->transmisi) }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-gray-400">Bahan Bakar</p>
                                        <p class="mt-1 text-sm font-semibold text-gray-700">
                                            {{ ucfirst($mobil->jenis_bahan_bakar) }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-gray-400">Warna</p>
                                        <p class="mt-1 text-sm font-semibold text-gray-700">
                                            {{ ucfirst($mobil->warna) }}
                                        </p>
                                    </div>

                                </div>

                                {{-- HARGA --}}
                                <div class="pt-4">
                                    <p class="text-xs text-gray-500">
                                        Harga
                                    </p>

                                    <p class="mt-1 text-xl font-bold text-red-700">
                                        Rp{{ number_format($mobil->harga, 0, ',', '.') }}
                                    </p>
                                </div>

                                {{-- TOMBOL DETAIL --}}
                                <a
                                    href="{{ route('mobil.show', $mobil->id) }}"
                                    class="mt-4 block w-full rounded-lg bg-red-700 px-4 py-3 text-center text-sm font-semibold text-white transition hover:bg-red-800"
                                >
                                    Lihat Detail Mobil
                                </a>

                            </div>
                        </article>

                    @empty

                        {{-- JIKA TIDAK ADA MOBIL --}}
                        <div class="col-span-full rounded-xl border border-gray-200 bg-white px-5 py-14 text-center">

                            <p class="text-4xl">🚗</p>

                            <h3 class="mt-4 text-lg font-bold text-gray-800">
                                Mobil tidak ditemukan
                            </h3>

                            <p class="mt-2 text-sm text-gray-500">
                                Coba ubah kata kunci, merek, atau rentang harga.
                            </p>

                            <a
                                href="{{ route('katalog') }}"
                                class="mt-5 inline-block rounded-lg bg-red-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-red-800"
                            >
                                Lihat Semua Mobil
                            </a>

                        </div>

                    @endforelse

                </div>

                {{-- PAGINATION --}}
                @if ($mobils->hasPages())
                    <div class="mt-8">
                        {{ $mobils->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</section>

@endsection
