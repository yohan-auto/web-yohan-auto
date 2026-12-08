@extends('layouts.app')

@section('title', 'Profil Yohan Auto')

@section('content')

<!-- HERO PROFIL -->
<section class="bg-neutral-950 text-white">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-20 md:grid-cols-2 md:py-28">

        <div>
            <p class="mb-5 text-sm font-bold uppercase tracking-[0.3em] text-red-500">
                Tentang Kami
            </p>

            <h1 class="text-4xl font-extrabold leading-tight md:text-6xl">
                Mengenal Lebih Dekat
                <span class="text-red-600">Yohan Auto.</span>
            </h1>

            <p class="mt-7 max-w-xl leading-relaxed text-gray-400">
                Yohan Auto hadir sebagai showroom mobil bekas yang
                membantu Anda menemukan kendaraan sesuai kebutuhan.
                Kami mengutamakan kualitas kendaraan, informasi yang
                jelas, dan pelayanan yang mengutamakan kenyamanan pelanggan.
            </p>

            <div class="mt-9 flex flex-wrap gap-4">
                <a href="{{ route('katalog') }}"
                   class="rounded-lg bg-red-600 px-7 py-3 font-semibold transition hover:bg-red-700">
                    Lihat Katalog
                </a>

                <a href="{{ route('kontak') }}"
                   class="rounded-lg border border-white/40 px-7 py-3 font-semibold transition hover:bg-white hover:text-black">
                    Hubungi Kami
                </a>
            </div>
        </div>

        <!-- FOTO KENDARAAN -->
        <div class="relative">
            <div class="absolute -inset-4 rounded-2xl bg-red-600/20 blur-2xl"></div>

            <img
    src="{{ asset('images/yohan auto.jpeg') }}"
    alt="Showroom Yohan Auto"
    class="h-72 w-full rounded-2xl object-cover md:h-[430px]"
>

            <div class="absolute bottom-5 left-5 rounded-lg bg-black/80 px-5 py-4 backdrop-blur">
                <p class="text-sm font-bold text-white">YOHAN AUTO</p>
                <p class="mt-1 text-xs text-gray-300">
                    Your Trusted Automotive Partner
                </p>
            </div>
        </div>

    </div>
</section>

<!-- PROFIL SHOWROOM -->
<section class="bg-white px-6 py-20">
    <div class="mx-auto grid max-w-7xl gap-12 md:grid-cols-2 md:items-center">

        <div>
            <p class="font-bold uppercase tracking-[0.25em] text-red-600">
                Profil Perusahaan
            </p>

            <h2 class="mt-4 text-3xl font-extrabold leading-tight text-gray-900 md:text-4xl">
                Lebih dari Sekadar
                <span class="text-red-600">Jual Beli Mobil.</span>
            </h2>
        </div>

        <div class="space-y-5 leading-relaxed text-gray-600">
            <p>
                Yohan Auto merupakan showroom mobil bekas yang menyediakan
                berbagai pilihan kendaraan untuk membantu pelanggan
                menemukan mobil yang sesuai dengan kebutuhan dan anggaran.
            </p>

            <p>
                Kami percaya bahwa membeli mobil bekas membutuhkan
                pertimbangan yang matang. Karena itu, informasi kendaraan
                dan komunikasi dengan pelanggan menjadi bagian penting
                dalam pelayanan kami.
            </p>

            <p>
                Melalui Yohan Auto, kami ingin memberikan pengalaman
                pencarian kendaraan yang lebih mudah, nyaman, dan
                transparan bagi setiap pelanggan.
            </p>
        </div>

    </div>
</section>

<!-- KEUNGGULAN -->
<section class="bg-gray-50 px-6 py-20">
    <div class="mx-auto max-w-7xl">

        <div class="mx-auto mb-14 max-w-2xl text-center">
            <p class="font-bold uppercase tracking-[0.25em] text-red-600">
                Nilai Kami
            </p>

            <h2 class="mt-4 text-3xl font-extrabold text-gray-900 md:text-4xl">
                Mengapa Memilih Yohan Auto?
            </h2>

            <p class="mt-4 leading-relaxed text-gray-500">
                Kami berkomitmen memberikan pengalaman membeli mobil
                bekas yang lebih baik melalui pelayanan yang mengutamakan
                kebutuhan pelanggan.
            </p>
        </div>

        <div class="grid gap-7 md:grid-cols-3">

            <!-- TRANSPARAN -->
            <div class="rounded-2xl border border-gray-200 bg-white p-8 transition hover:-translate-y-1 hover:shadow-xl">
                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-red-50 text-2xl font-bold text-red-600">
                    01
                </div>

                <h3 class="mt-6 text-xl font-bold text-gray-900">
                    Transparan
                </h3>

                <p class="mt-3 leading-relaxed text-gray-500">
                    Informasi kendaraan disampaikan dengan jelas
                    agar pelanggan dapat mempertimbangkan pilihan
                    sebelum melakukan pembelian.
                </p>
            </div>

            <!-- MUDAH -->
            <div class="rounded-2xl border border-gray-200 bg-white p-8 transition hover:-translate-y-1 hover:shadow-xl">
                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-red-50 text-2xl font-bold text-red-600">
                    02
                </div>

                <h3 class="mt-6 text-xl font-bold text-gray-900">
                    Mudah
                </h3>

                <p class="mt-3 leading-relaxed text-gray-500">
                    Pelanggan dapat melihat katalog kendaraan,
                    mengajukan booking, dan menjadwalkan test drive
                    melalui website.
                </p>
            </div>

            <!-- TERPERCAYA -->
            <div class="rounded-2xl border border-gray-200 bg-white p-8 transition hover:-translate-y-1 hover:shadow-xl">
                <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-red-50 text-2xl font-bold text-red-600">
                    03
                </div>

                <h3 class="mt-6 text-xl font-bold text-gray-900">
                    Terpercaya
                </h3>

                <p class="mt-3 leading-relaxed text-gray-500">
                    Kami mengutamakan komunikasi dan pelayanan
                    yang baik untuk membangun kepercayaan
                    dengan setiap pelanggan.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- CTA -->
<section class="bg-red-700 px-6 py-16 text-center text-white">
    <div class="mx-auto max-w-3xl">

        <p class="font-semibold uppercase tracking-[0.25em] text-red-200">
            Yohan Auto
        </p>

        <h2 class="mt-4 text-3xl font-extrabold md:text-4xl">
            Temukan Kendaraan Pilihan Anda.
        </h2>

        <p class="mt-5 leading-relaxed text-red-100">
            Jelajahi berbagai pilihan mobil dan temukan kendaraan
            yang sesuai dengan kebutuhan Anda bersama Yohan Auto.
        </p>

        <a href="{{ route('katalog') }}"
           class="mt-8 inline-block rounded-lg bg-white px-8 py-3 font-bold text-red-700 transition hover:bg-gray-100">
            Jelajahi Katalog
        </a>

    </div>
</section>

@endsection
