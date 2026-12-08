@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

{{-- ===================================================== --}}
{{-- HERO SECTION --}}
{{-- ===================================================== --}}

<section class="relative isolate min-h-[650px] overflow-hidden bg-[#101010] text-white">

    {{-- BACKGROUND DECORATION --}}
    <div class="absolute -right-40 -top-40 -z-10 h-[550px] w-[550px] rounded-full bg-red-700/20 blur-[120px]"></div>
    <div class="absolute -bottom-40 -left-40 -z-10 h-[450px] w-[450px] rounded-full bg-neutral-700/20 blur-[100px]"></div>

    <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-20 md:grid-cols-2 md:py-28">

        {{-- HERO TEXT --}}
        <div class="relative z-10">

            <div class="mb-7 inline-flex items-center gap-3 rounded-full border border-white/10 bg-white/5 px-4 py-2 backdrop-blur">
                <span class="h-2 w-2 animate-pulse rounded-full bg-red-500"></span>
                <span class="text-[10px] font-bold uppercase tracking-[0.25em] text-gray-300">
                    Yohan Auto Showroom
                </span>
            </div>

            <h1 class="max-w-2xl font-serif text-5xl font-bold leading-[1.12] tracking-tight md:text-6xl lg:text-7xl">
                Temukan Mobil
                <span class="text-red-600">Impianmu.</span>
                <span class="mt-2 block text-3xl font-normal text-gray-400 md:text-4xl">
                    Mulai Perjalanan Baru.
                </span>
            </h1>

            <p class="mt-7 max-w-lg text-sm leading-8 text-gray-400 md:text-base">
                Temukan pilihan mobil bekas berkualitas bersama Yohan Auto.
                Kami menghadirkan pilihan kendaraan dengan informasi transparan
                dan pelayanan yang mengutamakan kenyamanan Anda.
            </p>

            {{-- BUTTONS --}}
            <div class="mt-9 flex flex-wrap gap-4">

                <a href="{{ route('katalog') }}"
                   class="group inline-flex items-center gap-3 rounded-lg bg-red-700 px-7 py-4 text-sm font-bold text-white shadow-lg shadow-red-950/30 transition duration-300 hover:-translate-y-1 hover:bg-red-600">
                    Jelajahi Koleksi
                    <span class="transition-transform group-hover:translate-x-1">→</span>
                </a>

                <a href="{{ route('kontak') }}"
                   class="inline-flex items-center gap-3 rounded-lg border border-white/20 px-7 py-4 text-sm font-semibold text-white transition duration-300 hover:border-white hover:bg-white hover:text-black">
                    Hubungi Kami
                    <span>↗</span>
                </a>

            </div>

            {{-- TRUST LABEL --}}
            <div class="mt-12 flex items-center gap-4 border-t border-white/10 pt-7">
                <div class="flex -space-x-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-[#101010] bg-neutral-700 text-xs">✓</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-[#101010] bg-neutral-800 text-xs">★</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-[#101010] bg-red-700 text-xs">YA</span>
                </div>

                <div>
                    <p class="text-sm font-semibold text-white">
                        Pilihan untuk Perjalanan Anda
                    </p>
                    <p class="mt-1 text-xs text-gray-500">
                        Temukan kendaraan sesuai kebutuhan.
                    </p>
                </div>
            </div>

        </div>

        {{-- HERO IMAGE --}}
        <div class="relative">

            <div class="absolute inset-0 rounded-full bg-red-600/20 blur-[90px]"></div>

            <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-neutral-900 shadow-2xl">

                <img
                    src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1400&q=85"
                    alt="Mobil premium Yohan Auto"
                    class="h-[350px] w-full object-cover md:h-[480px]"
                >

                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/10 to-transparent"></div>

                <div class="absolute bottom-0 left-0 right-0 p-7 md:p-9">
                    <p class="text-xs font-bold uppercase tracking-[0.3em] text-red-500">
                        Your Automotive Destination
                    </p>

                    <h2 class="mt-3 text-2xl font-bold md:text-3xl">
                        Drive With Confidence.
                    </h2>

                    <p class="mt-2 text-sm text-gray-300">
                        Discover your next journey with Yohan Auto.
                    </p>
                </div>

                <div class="absolute right-5 top-5 rounded-lg border border-white/20 bg-black/40 px-4 py-2 backdrop-blur-md">
                    <p class="text-[10px] font-bold tracking-[0.2em] text-white">
                        YOHAN AUTO
                    </p>
                </div>

            </div>

            {{-- DECORATIVE LINE --}}
            <div class="absolute -bottom-4 -right-4 -z-10 h-full w-full rounded-2xl border border-red-600/30"></div>

        </div>

    </div>

    {{-- BOTTOM ACCENT --}}
    <div class="h-1 w-full bg-gradient-to-r from-transparent via-red-700 to-transparent"></div>

</section>


{{-- ===================================================== --}}
{{-- FEATURED ADVANTAGES --}}
{{-- ===================================================== --}}

<section class="bg-white px-6 py-20 md:py-24">

    <div class="mx-auto max-w-7xl">

        <div class="mb-12 max-w-2xl">
            <p class="text-xs font-bold uppercase tracking-[0.25em] text-red-700">
                Why Yohan Auto
            </p>

            <h2 class="mt-4 font-serif text-3xl font-bold leading-tight text-neutral-900 md:text-4xl">
                Lebih dari Sekadar
                <span class="text-red-700">Memilih Mobil.</span>
            </h2>

            <p class="mt-4 text-sm leading-7 text-neutral-500">
                Kami ingin membantu Anda menemukan kendaraan yang tepat
                melalui pengalaman pembelian yang nyaman dan informatif.
            </p>
        </div>

        <div class="grid gap-5 md:grid-cols-3">

            {{-- FEATURE 1 --}}
            <div class="group rounded-xl border border-gray-200 bg-white p-8 transition duration-300 hover:-translate-y-2 hover:border-red-200 hover:shadow-xl">

                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-red-50 text-red-700 transition duration-300 group-hover:bg-red-700 group-hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3 4 7v5c0 5 3.5 8 8 9 4.5-1 8-4 8-9V7l-8-4Z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                </div>

                <h3 class="mt-6 text-xl font-bold text-neutral-900">
                    Pilihan Berkualitas
                </h3>

                <p class="mt-3 text-sm leading-7 text-neutral-500">
                    Temukan kendaraan bekas dengan informasi
                    kondisi dan spesifikasi yang jelas.
                </p>

                <div class="mt-6 h-[2px] w-10 bg-red-700 transition-all duration-300 group-hover:w-full"></div>

            </div>

            {{-- FEATURE 2 --}}
            <div class="group rounded-xl border border-gray-200 bg-white p-8 transition duration-300 hover:-translate-y-2 hover:border-red-200 hover:shadow-xl">

                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-red-50 text-red-700 transition duration-300 group-hover:bg-red-700 group-hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="10" cy="7" r="4"/>
                        <path d="M20 8v6M23 11h-6"/>
                    </svg>
                </div>

                <h3 class="mt-6 text-xl font-bold text-neutral-900">
                    Pelayanan Terpercaya
                </h3>

                <p class="mt-3 text-sm leading-7 text-neutral-500">
                    Kami mengutamakan komunikasi yang jelas
                    dan kenyamanan selama proses pemesanan.
                </p>

                <div class="mt-6 h-[2px] w-10 bg-red-700 transition-all duration-300 group-hover:w-full"></div>

            </div>

            {{-- FEATURE 3 --}}
            <div class="group rounded-xl border border-gray-200 bg-white p-8 transition duration-300 hover:-translate-y-2 hover:border-red-200 hover:shadow-xl">

                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-red-50 text-red-700 transition duration-300 group-hover:bg-red-700 group-hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                    </svg>
                </div>

                <h3 class="mt-6 text-xl font-bold text-neutral-900">
                    Harga Kompetitif
                </h3>

                <p class="mt-3 text-sm leading-7 text-neutral-500">
                    Bandingkan pilihan kendaraan dan temukan
                    harga yang sesuai dengan anggaran Anda.
                </p>

                <div class="mt-6 h-[2px] w-10 bg-red-700 transition-all duration-300 group-hover:w-full"></div>

            </div>

        </div>

    </div>

</section>


{{-- ===================================================== --}}
{{-- FEATURED CARS FROM DATABASE --}}
{{-- ===================================================== --}}

<section class="bg-[#f7f7f7] px-6 py-20 md:py-24">

    <div class="mx-auto max-w-7xl">

        <div class="mb-10 flex flex-wrap items-end justify-between gap-5">

            <div>
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-red-700">
                    Our Collection
                </p>

                <h2 class="mt-3 font-serif text-3xl font-bold text-neutral-900 md:text-4xl">
                    Mobil Pilihan Kami
                </h2>

                <p class="mt-3 max-w-lg text-sm leading-7 text-neutral-500">
                    Jelajahi koleksi kendaraan yang tersedia
                    dan temukan pilihan terbaik untuk perjalanan Anda.
                </p>
            </div>

            <a href="{{ route('katalog') }}"
               class="inline-flex items-center gap-3 rounded-lg border border-neutral-300 bg-white px-5 py-3 text-sm font-semibold text-neutral-800 transition hover:border-red-700 hover:text-red-700">
                Lihat Semua Mobil
                <span>→</span>
            </a>

        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

            @forelse ($mobils as $mobil)

                <article class="group overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl">

                    {{-- CAR IMAGE --}}
                    <div class="relative h-56 overflow-hidden bg-neutral-200">

                        @if ($mobil->images->isNotEmpty())

                            @php
                                $fotoUtama = $mobil->images->firstWhere('foto_utama', true)
                                    ?? $mobil->images->first();
                            @endphp

                            <img
                                src="{{ asset('storage/' . $fotoUtama->foto) }}"
                                alt="{{ $mobil->nama_mobil }}"
                                class="h-full w-full object-cover transition duration-700 group-hover:scale-110"
                                loading="lazy"
                            >

                        @else

                            <div class="flex h-full flex-col items-center justify-center text-neutral-400">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M5 17h14l1-6-2-5H6l-2 5 1 6Z"/>
                                    <path d="M5 17v2M19 17v2M4 11h16M7 14h2M15 14h2"/>
                                </svg>
                                <p class="mt-3 text-xs">Foto belum tersedia</p>
                            </div>

                        @endif

                        {{-- STATUS --}}
                        <span class="absolute right-4 top-4 rounded-full px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider shadow-sm
                            {{ $mobil->status === 'tersedia'
                                ? 'bg-green-100 text-green-700'
                                : 'bg-neutral-100 text-neutral-600' }}">
                            {{ ucfirst($mobil->status) }}
                        </span>

                    </div>

                    {{-- CAR INFORMATION --}}
                    <div class="p-6">

                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-red-700">
                            {{ $mobil->brand->nama_merek ?? 'Merek tidak tersedia' }}
                        </p>

                        <h3 class="mt-2 text-xl font-bold text-neutral-900">
                            {{ $mobil->nama_mobil }}
                        </h3>

                        <div class="mt-2 flex items-center gap-2 text-sm text-neutral-500">
                            <span>{{ $mobil->tahun }}</span>
                            <span class="h-1 w-1 rounded-full bg-neutral-400"></span>
                            <span>{{ ucfirst($mobil->transmisi) }}</span>
                        </div>

                        <div class="my-5 border-t border-gray-100"></div>

                        <div class="flex items-end justify-between gap-3">

                            <div>
                                <p class="text-xs text-neutral-400">
                                    Harga kendaraan
                                </p>

                                <p class="mt-1 text-xl font-bold text-red-700">
                                    Rp{{ number_format($mobil->harga, 0, ',', '.') }}
                                </p>
                            </div>

                            <a href="{{ route('mobil.show', $mobil->id) }}"
                               class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-neutral-900 text-white transition duration-300 hover:bg-red-700"
                               aria-label="Lihat detail {{ $mobil->nama_mobil }}">
                                <span class="text-xl">→</span>
                            </a>

                        </div>

                    </div>

                </article>

            @empty

                <div class="col-span-full rounded-xl border border-gray-200 bg-white px-6 py-16 text-center">

                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-red-50 text-red-700">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M5 17h14l1-6-2-5H6l-2 5 1 6Z"/>
                            <path d="M5 17v2M19 17v2M4 11h16"/>
                        </svg>
                    </div>

                    <h3 class="mt-5 text-xl font-bold text-neutral-900">
                        Koleksi Sedang Dipersiapkan
                    </h3>

                    <p class="mt-2 text-sm text-neutral-500">
                        Silakan kunjungi katalog kami untuk melihat kendaraan.
                    </p>

                    <a href="{{ route('katalog') }}"
                       class="mt-6 inline-block rounded-lg bg-red-700 px-6 py-3 text-sm font-semibold text-white transition hover:bg-red-800">
                        Buka Katalog
                    </a>

                </div>

            @endforelse

        </div>

    </div>

</section>


{{-- ===================================================== --}}
{{-- FINAL CALL TO ACTION --}}
{{-- ===================================================== --}}

<section class="relative isolate overflow-hidden bg-[#151515] px-6 py-20 text-white md:py-24">

    <div class="absolute -right-32 -top-32 -z-10 h-96 w-96 rounded-full bg-red-700/20 blur-[100px]"></div>

    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-8 text-center md:flex-row md:text-left">

        <div>
            <p class="text-xs font-bold uppercase tracking-[0.25em] text-red-500">
                Start Your Journey
            </p>

            <h2 class="mt-4 max-w-2xl font-serif text-3xl font-bold leading-tight md:text-4xl">
                Saatnya Menemukan Kendaraan yang Tepat untuk Anda.
            </h2>

            <p class="mt-4 max-w-xl text-sm leading-7 text-neutral-400">
                Jelajahi pilihan mobil Yohan Auto dan temukan kendaraan
                yang sesuai dengan kebutuhan perjalanan Anda.
            </p>
        </div>

        <a href="{{ route('katalog') }}"
           class="inline-flex shrink-0 items-center gap-3 rounded-lg bg-red-700 px-8 py-4 text-sm font-bold text-white shadow-lg shadow-red-950/40 transition duration-300 hover:-translate-y-1 hover:bg-red-600">
            Jelajahi Katalog
            <span>→</span>
        </a>

    </div>

</section>

@endsection
