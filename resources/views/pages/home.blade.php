@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

<!-- HERO SECTION -->
<section class="relative overflow-hidden bg-neutral-950 text-white">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-24 md:grid-cols-2 md:py-32">

        <div>
            <p class="mb-5 font-semibold uppercase tracking-[0.3em] text-red-500">
                Welcome to Yohan Auto
            </p>

            <h1 class="text-4xl font-extrabold leading-tight md:text-6xl">
                Temukan Mobil
                <span class="text-red-600">Impianmu</span>
                Bersama Kami.
            </h1>

            <p class="mt-6 max-w-lg leading-relaxed text-gray-400">
                Pilihan mobil bekas berkualitas dengan kondisi terbaik,
                harga kompetitif, dan pelayanan terpercaya.
            </p>

            <div class="mt-9 flex flex-wrap gap-4">
                <a href="{{ route('katalog') }}"
                   class="rounded-lg bg-red-600 px-7 py-3 font-semibold transition hover:bg-red-700">
                    Lihat Katalog
                </a>

                <a href="{{ route('kontak') }}"
                   class="rounded-lg border border-white px-7 py-3 font-semibold transition hover:bg-white hover:text-black">
                    Hubungi Kami
                </a>
            </div>
        </div>

        <!-- VISUAL HERO -->
        <div class="relative flex min-h-72 items-center justify-center md:min-h-96">
            <div class="absolute h-64 w-64 rounded-full bg-red-600/20 blur-3xl md:h-80 md:w-80"></div>

            <div class="relative w-full rounded-2xl border border-white/10 bg-gradient-to-br from-neutral-800 to-neutral-950 p-10 text-center shadow-2xl">
                <p class="text-sm font-semibold tracking-[0.4em] text-red-500">
                    YOHAN AUTO
                </p>

                <div class="my-8 text-7xl md:text-8xl">
                    🚘
                </div>

                <h2 class="text-2xl font-bold">
                    Quality Used Cars
                </h2>

                <p class="mt-2 text-sm text-gray-400">
                    Your Trusted Automotive Partner
                </p>
            </div>
        </div>

    </div>
</section>

<!-- KEUNGGULAN -->
<section class="bg-white px-6 py-20">
    <div class="mx-auto max-w-7xl">

        <div class="mb-12 text-center">
            <p class="font-semibold uppercase tracking-widest text-red-600">
                Why Choose Us
            </p>

            <h2 class="mt-3 text-3xl font-bold text-gray-900">
                Mengapa Memilih Yohan Auto?
            </h2>
        </div>

        <div class="grid gap-8 md:grid-cols-3">

            <div class="rounded-xl border border-gray-200 p-8 text-center">
                <div class="text-4xl">🚗</div>
                <h3 class="mt-5 text-xl font-bold">Pilihan Berkualitas</h3>
                <p class="mt-3 text-gray-500">
                    Pilihan kendaraan bekas yang dapat disesuaikan
                    dengan kebutuhan Anda.
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 p-8 text-center">
                <div class="text-4xl">🤝</div>
                <h3 class="mt-5 text-xl font-bold">Pelayanan Terpercaya</h3>
                <p class="mt-3 text-gray-500">
                    Kami mengutamakan kenyamanan dan kepercayaan
                    dalam setiap transaksi.
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 p-8 text-center">
                <div class="text-4xl">💰</div>
                <h3 class="mt-5 text-xl font-bold">Harga Kompetitif</h3>
                <p class="mt-3 text-gray-500">
                    Temukan kendaraan dengan harga yang sesuai
                    dengan kebutuhan dan anggaran Anda.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- CTA -->
<section class="bg-red-700 px-6 py-16 text-center text-white">
    <h2 class="text-3xl font-bold">
        Siap Menemukan Mobil Impianmu?
    </h2>

    <p class="mx-auto mt-4 max-w-xl text-red-100">
        Jelajahi katalog kendaraan Yohan Auto dan temukan
        pilihan terbaik untuk perjalanan Anda.
    </p>

    <a href="{{ route('katalog') }}"
       class="mt-8 inline-block rounded-lg bg-white px-8 py-3 font-bold text-red-700 transition hover:bg-gray-100">
        Jelajahi Katalog
    </a>
</section>

@endsection
