@extends('layouts.app')

@section('title', 'Kontak')

@section('content')

<section class="relative isolate overflow-hidden bg-[#f8f8f8] px-6 py-16 md:py-20">

    <!-- DECORATIVE BACKGROUND -->
    <div class="pointer-events-none absolute -right-32 -top-32 -z-10 h-96 w-96 rounded-full bg-red-100/50 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-40 -left-32 -z-10 h-96 w-96 rounded-full bg-neutral-200/60 blur-3xl"></div>

    <div class="mx-auto max-w-6xl">

        <!-- HEADER -->
        <div class="mb-10">
            <div class="mb-5 flex items-center gap-3">
                <span class="h-[2px] w-10 bg-red-600"></span>
                <span class="text-xs font-bold uppercase tracking-[0.25em] text-red-600">
                    Contact & Location
                </span>
            </div>

            <h1 class="font-serif text-4xl font-semibold leading-tight tracking-tight text-neutral-900 md:text-5xl lg:text-6xl">
                Mari Temukan
                <span class="text-red-600">Mobil Anda.</span>
            </h1>

            <p class="mt-5 max-w-xl text-sm leading-7 text-neutral-500 md:text-base">
                Punya pertanyaan tentang kendaraan pilihan Anda?
                Tim Yohan Auto siap membantu memberikan informasi
                dan pengalaman terbaik dalam menemukan mobil impian.
            </p>
        </div>

        <!-- MAIN CONTENT -->
        <div class="grid items-stretch gap-6 lg:grid-cols-12">

            <!-- CONTACT CARDS -->
            <div class="flex flex-col gap-4 lg:col-span-4">

                <!-- WHATSAPP -->
                <div class="group relative overflow-hidden rounded-xl border border-neutral-200/80 bg-white p-6 shadow-[0_5px_25px_rgba(0,0,0,0.03)] transition-all duration-300 hover:-translate-y-1 hover:border-red-200 hover:shadow-[0_15px_35px_rgba(185,28,28,0.09)]">

                    <div class="absolute right-0 top-0 h-24 w-24 rounded-bl-full bg-red-50/70 transition-transform duration-300 group-hover:scale-125"></div>

                    <div class="relative">
                        <div class="mb-5 flex h-11 w-11 items-center justify-center rounded-xl bg-red-50 text-red-600 transition-colors group-hover:bg-red-600 group-hover:text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.36 1.9.7 2.8a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.84.58 2.8.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                        </div>

                        <p class="mb-1 text-xs font-semibold uppercase tracking-widest text-neutral-400">
                            Get in touch
                        </p>

                        <h2 class="text-lg font-semibold text-neutral-900">
                            WhatsApp
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-neutral-500">
                            Hubungi kami untuk informasi stok, harga,
                            dan detail kendaraan.
                        </p>

                        <p class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-red-600">
                            08xx-xxxx-xxxx
                            <span>→</span>
                        </p>
                    </div>
                </div>

                <!-- ADDRESS -->
                <div class="group relative overflow-hidden rounded-xl border border-neutral-200/80 bg-white p-6 shadow-[0_5px_25px_rgba(0,0,0,0.03)] transition-all duration-300 hover:-translate-y-1 hover:border-red-200 hover:shadow-[0_15px_35px_rgba(185,28,28,0.09)]">

                    <div class="absolute right-0 top-0 h-24 w-24 rounded-bl-full bg-red-50/70 transition-transform duration-300 group-hover:scale-125"></div>

                    <div class="relative">
                        <div class="mb-5 flex h-11 w-11 items-center justify-center rounded-xl bg-red-50 text-red-600 transition-colors group-hover:bg-red-600 group-hover:text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                <circle cx="12" cy="10" r="2.5"/>
                            </svg>
                        </div>

                        <p class="mb-1 text-xs font-semibold uppercase tracking-widest text-neutral-400">
                            Visit our showroom
                        </p>

                        <h2 class="text-lg font-semibold text-neutral-900">
                            Alamat Showroom
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-neutral-500">
                            Kunjungi showroom Yoan Auto melalui lokasi
                            Google Maps berikut.
                        </p>

                        <a href="https://www.google.com/maps/search/?api=1&query=-1.6212287,103.6036594"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-red-600 transition-colors hover:text-red-800">
                            Buka petunjuk arah
                            <span>→</span>
                        </a>
                    </div>
                </div>

                <!-- OPERATING HOURS -->
                <div class="group relative overflow-hidden rounded-xl border border-neutral-200/80 bg-white p-6 shadow-[0_5px_25px_rgba(0,0,0,0.03)] transition-all duration-300 hover:-translate-y-1 hover:border-red-200 hover:shadow-[0_15px_35px_rgba(185,28,28,0.09)]">

                    <div class="absolute right-0 top-0 h-24 w-24 rounded-bl-full bg-red-50/70 transition-transform duration-300 group-hover:scale-125"></div>

                    <div class="relative">
                        <div class="mb-5 flex h-11 w-11 items-center justify-center rounded-xl bg-red-50 text-red-600 transition-colors group-hover:bg-red-600 group-hover:text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 7v5l3 2"/>
                            </svg>
                        </div>

                        <p class="mb-1 text-xs font-semibold uppercase tracking-widest text-neutral-400">
                            We are available
                        </p>

                        <h2 class="text-lg font-semibold text-neutral-900">
                            Jam Operasional
                        </h2>

                        <div class="mt-3 space-y-2 text-sm text-neutral-500">
                            <div class="flex items-center justify-between gap-3">
                                <span>Senin – Sabtu</span>
                                <span class="font-medium text-neutral-800">08.00 – 17.00</span>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <span>Minggu</span>
                                <span class="font-medium text-neutral-800">Dengan perjanjian</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- MAP -->
            <div class="group relative min-h-[450px] overflow-hidden rounded-2xl border border-neutral-200 bg-white p-2 shadow-[0_10px_40px_rgba(0,0,0,0.06)] lg:col-span-8 lg:min-h-full">

                <div class="relative h-full min-h-[450px] overflow-hidden rounded-xl bg-neutral-100">

                    <iframe
                        src="https://maps.google.com/maps?q=-1.6212287,103.6036594&z=16&output=embed"
                        width="100%"
                        height="100%"
                        style="border:0; min-height:450px;"
                        allowfullscreen
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>

                    <!-- MAP LABEL -->
                    <div class="absolute bottom-5 left-5 right-5 rounded-xl border border-white/60 bg-white/95 p-4 shadow-lg backdrop-blur-md">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-red-600">
                                    Our Location
                                </p>
                                <h3 class="mt-1 text-sm font-bold text-neutral-900">
                                    Yoan Auto
                                </h3>
                                <p class="mt-1 text-xs text-neutral-500">
                                    Lokasi showroom kami
                                </p>
                            </div>

                            <a href="https://www.google.com/maps/search/?api=1&query=-1.6212287,103.6036594"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-600 text-white shadow-lg transition-all hover:scale-110 hover:bg-red-700"
                               aria-label="Buka Google Maps">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M7 17 17 7M7 7h10v10"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- BOTTOM DECORATION -->
        <div class="mt-10 flex items-center gap-3">
            <span class="h-[2px] w-10 bg-red-600"></span>
            <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-neutral-400">
                Yohan Auto · Your Trusted Automotive Partner
            </p>
        </div>

    </div>
</section>

@endsection
