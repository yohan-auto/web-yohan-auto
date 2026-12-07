{{-- 
    Halaman katalog Yohan Auto.
    Saat integrasi backend dilakukan, data dummy $cars dapat diganti
    dengan data kendaraan yang dikirim oleh controller.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Mobil - Yohan Auto</title>

    {{-- Google Fonts: Serif untuk judul utama & Sans-serif untuk UI --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F7F6F2;
            color: #18181B;
        }
        .font-display {
            font-family: 'Instrument Serif', Georgia, serif;
        }
        .photo-placeholder-bg {
            background-color: #F3F4F6;
            background-image: repeating-linear-gradient(
                -45deg,
                #E5E7EB,
                #E5E7EB 10px,
                #F3F4F6 10px,
                #F3F4F6 20px
            );
        }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased">

    {{-- DATA DUMMY SEMENTARA (Nanti diganti dengan data $cars dari Controller Laravel) --}}
    @php
        $cars = $cars ?? [
            [
                'id' => 1,
                'brand' => 'Toyota',
                'model' => 'Avanza 1.5 G CVT',
                'year' => 2022,
                'price' => 215000000,
                'mileage' => 28500,
                'transmission' => 'Otomatis',
                'fuel' => 'Bensin',
                'color' => 'Putih Mutiara',
                'status' => 'Tersedia',
                'photo_count' => 6,
                'image' => null,
                'description' => 'Kondisi sangat terawat, servis rutin bengkel resmi, bebas tabrak dan banjir, pajak hidup.'
            ],
            [
                'id' => 2,
                'brand' => 'Honda',
                'model' => 'Brio RS Urbanite',
                'year' => 2023,
                'price' => 192000000,
                'mileage' => 14200,
                'transmission' => 'Otomatis',
                'fuel' => 'Bensin',
                'color' => 'Merah',
                'status' => 'Tersedia',
                'photo_count' => 6,
                'image' => null,
                'description' => 'Tangan pertama dari baru, kilometer rendah, interior bersih dan wangi, siap pakai.'
            ],
            [
                'id' => 3,
                'brand' => 'Mitsubishi',
                'model' => 'Xpander Ultimate',
                'year' => 2021,
                'price' => 245000000,
                'mileage' => 41000,
                'transmission' => 'Otomatis',
                'fuel' => 'Bensin',
                'color' => 'Hitam Metalik',
                'status' => 'Tersedia',
                'photo_count' => 6,
                'image' => null,
                'description' => 'Kaki-kaki senyap, ban masih tebal, dokumen lengkap BPKB dan faktur asli.'
            ],
            [
                'id' => 4,
                'brand' => 'Suzuki',
                'model' => 'Ertiga GX Hybrid',
                'year' => 2023,
                'price' => 228000000,
                'mileage' => 19800,
                'transmission' => 'Manual',
                'fuel' => 'Hybrid',
                'color' => 'Abu-abu',
                'status' => 'Tersedia',
                'photo_count' => 6,
                'image' => null,
                'description' => 'Irit bahan bakar, fitur lengkap, garansi mesin dan baterai resmi masih berlaku.'
            ],
        ];
    @endphp

    {{-- NAVBAR --}}
    <header class="bg-white border-b border-zinc-200/80 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            {{-- Logo --}}
            <a href="/" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-zinc-900 flex items-center justify-center relative overflow-hidden shadow-sm">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l1.5-4.5A2 2 0 018.4 7h7.2a2 2 0 011.9 1.5L19 13m-14 0h14m-14 0v4a1 1 0 001 1h1a1 1 0 001-1v-1h8v1a1 1 0 001 1h1a1 1 0 001-1v-4m-11 0h.01M16 13h.01" />
                    </svg>
                    <span class="absolute bottom-0 inset-x-0 h-1 bg-red-600"></span>
                </div>
                <div class="leading-tight">
                    <span class="block text-sm font-bold tracking-wide text-zinc-900">YOHAN AUTO</span>
                    <span class="block text-[11px] text-zinc-500">Mobil bekas berkualitas</span>
                </div>
            </a>

            {{-- Desktop Menu --}}
            <nav class="hidden md:flex items-center gap-2 text-sm">
                <a href="/" class="px-3.5 py-2 rounded-lg text-zinc-600 hover:text-zinc-900 hover:bg-zinc-100 transition">
                    Beranda
                </a>
                <a href="/katalog" class="px-4 py-2 rounded-xl font-medium text-red-700 bg-red-50/40 border border-zinc-900/80 transition">
                    Katalog
                </a>
                <a href="/profil" class="px-3.5 py-2 rounded-lg text-zinc-600 hover:text-zinc-900 hover:bg-zinc-100 transition">
                    Profil
                </a>
                <a href="/kontak" class="px-3.5 py-2 rounded-lg text-zinc-600 hover:text-zinc-900 hover:bg-zinc-100 transition">
                    Kontak
                </a>
            </nav>

            {{-- Tombol Pengelola & Mobile Menu Toggle --}}
            <div class="flex items-center gap-2">
                <a href="/admin" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-zinc-200 bg-white text-sm font-medium text-zinc-700 hover:bg-zinc-50 hover:border-zinc-300 transition">
                    <svg class="w-4 h-4 text-zinc-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                    <span>Pengelola</span>
                </a>
                <button id="mobileMenuBtn" type="button" class="md:hidden p-2 rounded-lg border border-zinc-200 text-zinc-600 hover:bg-zinc-100" aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu Dropdown --}}
        <div id="mobileMenu" class="hidden md:hidden border-t border-zinc-200 bg-white px-4 py-3 space-y-1 text-sm">
            <a href="/" class="block px-3 py-2 rounded-lg text-zinc-600 hover:bg-zinc-100">Beranda</a>
            <a href="/katalog" class="block px-3 py-2 rounded-lg font-semibold text-red-700 bg-red-50">Katalog</a>
            <a href="/profil" class="block px-3 py-2 rounded-lg text-zinc-600 hover:bg-zinc-100">Profil</a>
            <a href="/kontak" class="block px-3 py-2 rounded-lg text-zinc-600 hover:bg-zinc-100">Kontak</a>
        </div>
    </header>

    {{-- KONTEN UTAMA --}}
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        {{-- Heading Halaman --}}
        <div class="mb-8">
            <h1 class="font-display text-4xl sm:text-5xl text-zinc-900 tracking-tight">
                Temukan mobil pilihan Anda
            </h1>
            <p class="mt-2 text-sm sm:text-base text-zinc-500">
                Informasi lengkap dan transparan untuk membantu Anda memilih.
            </p>
        </div>

        {{-- Tombol Toggle Filter di Mobile --}}
        <div class="lg:hidden mb-4">
            <button id="toggleFilterBtn" type="button" class="w-full flex items-center justify-between px-4 py-3 bg-white border border-zinc-200 rounded-xl text-sm font-medium text-zinc-800 shadow-xs">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-zinc-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18M6 12h12m-9 8h6" />
                    </svg>
                    Filter Pencarian
                </span>
                <span id="filterToggleText" class="text-xs text-zinc-500">Tampilkan</span>
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- SIDEBAR FILTER (KIRI) --}}
            <aside id="filterSidebar" class="hidden lg:block lg:col-span-3 bg-white border border-zinc-200/90 rounded-2xl p-5 shadow-xs lg:sticky lg:top-24">
                <div class="flex items-center justify-between pb-4 mb-5 border-b border-zinc-100">
                    <div class="flex items-center gap-2 text-sm font-semibold text-zinc-800">
                        <svg class="w-4 h-4 text-zinc-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18M6 12h12m-9 8h6" />
                        </svg>
                        <span>Filter</span>
                    </div>
                    <button id="resetFilterBtn" type="button" class="text-xs font-medium text-red-600 hover:text-red-700 cursor-pointer">
                        Reset
                    </button>
                </div>

                <div class="space-y-5">
                    {{-- Filter Merek --}}
                    <div>
                        <label for="filterBrand" class="block text-xs font-semibold text-zinc-700 mb-2">
                            Merek
                        </label>
                        <select id="filterBrand" class="w-full rounded-xl border border-zinc-200 bg-white px-3.5 py-2.5 text-sm text-zinc-800 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-400">
                            <option value="">Semua merek</option>
                            <option value="Toyota">Toyota</option>
                            <option value="Honda">Honda</option>
                            <option value="Mitsubishi">Mitsubishi</option>
                            <option value="Suzuki">Suzuki</option>
                            <option value="Daihatsu">Daihatsu</option>
                        </select>
                    </div>

                    {{-- Filter Tahun Minimal --}}
                    <div>
                        <label for="filterMinYear" class="block text-xs font-semibold text-zinc-700 mb-2">
                            Tahun minimal
                        </label>
                        <select id="filterMinYear" class="w-full rounded-xl border border-zinc-200 bg-white px-3.5 py-2.5 text-sm text-zinc-800 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-400">
                            <option value="">Semua tahun</option>
                            <option value="2023">2023 ke atas</option>
                            <option value="2022">2022 ke atas</option>
                            <option value="2021">2021 ke atas</option>
                            <option value="2020">2020 ke atas</option>
                            <option value="2018">2018 ke atas</option>
                        </select>
                    </div>

                    {{-- Filter Harga Maksimal --}}
                    <div>
                        <label for="filterMaxPrice" class="block text-xs font-semibold text-zinc-700 mb-2">
                            Harga maksimal
                        </label>
                        <select id="filterMaxPrice" class="w-full rounded-xl border border-zinc-200 bg-white px-3.5 py-2.5 text-sm text-zinc-800 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-400">
                            <option value="">Semua harga</option>
                            <option value="150000000">Maks Rp 150 juta</option>
                            <option value="200000000">Maks Rp 200 juta</option>
                            <option value="230000000">Maks Rp 230 juta</option>
                            <option value="250000000">Maks Rp 250 juta</option>
                            <option value="300000000">Maks Rp 300 juta</option>
                        </select>
                    </div>
                </div>
            </aside>

            {{-- AREA KATALOG (KANAN) --}}
            <section class="lg:col-span-9 space-y-5">
                {{-- Search Bar --}}
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-zinc-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input
                        id="searchInput"
                        type="text"
                        placeholder="Cari merek atau tipe mobil..."
                        class="w-full bg-white border border-zinc-200/90 rounded-2xl pl-12 pr-4 py-3.5 text-sm text-zinc-800 placeholder:text-zinc-400 shadow-xs focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-400"
                    >
                </div>

                {{-- Info Jumlah Mobil & Dropdown Sort --}}
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-sm text-zinc-600">
                        <span id="carCount" class="font-bold text-zinc-900">{{ count($cars) }}</span> mobil ditemukan
                    </p>

                    <select id="sortSelect" class="rounded-xl border border-zinc-200 bg-white px-3.5 py-2 text-sm text-zinc-700 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-400">
                        <option value="newest">Terbaru</option>
                        <option value="price_asc">Harga Terendah</option>
                        <option value="price_desc">Harga Tertinggi</option>
                        <option value="year_desc">Tahun Terbaru</option>
                    </select>
                </div>

                {{-- Grid Daftar Mobil --}}
                <div id="carGrid" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    {{-- Kartu mobil dirender oleh JavaScript agar filter & sort langsung interaktif --}}
                </div>

                {{-- Empty State jika filter tidak menemukan hasil --}}
                <div id="emptyState" class="hidden bg-white border border-zinc-200 rounded-2xl p-10 text-center">
                    <svg class="w-10 h-10 mx-auto text-zinc-300 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <h3 class="text-base font-semibold text-zinc-900">Mobil tidak ditemukan</h3>
                    <p class="mt-1 text-sm text-zinc-500">Coba ubah kata kunci pencarian atau reset filter Anda.</p>
                    <button id="emptyResetBtn" type="button" class="mt-4 inline-flex items-center px-4 py-2 rounded-xl bg-zinc-900 text-white text-sm font-medium hover:bg-zinc-800 transition cursor-pointer">
                        Reset semua filter
                    </button>
                </div>
            </section>
        </div>
    </main>

    {{-- MODAL DETAIL KENDARAAN (UX Preview) --}}
    <div id="carModal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-[2px] flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-xl border border-zinc-200">
            <div class="flex items-center justify-between px-5 py-4 border-b border-zinc-100">
                <div>
                    <span id="modalBrandYear" class="text-xs font-medium text-zinc-500"></span>
                    <h3 id="modalTitle" class="text-lg font-bold text-zinc-900"></h3>
                </div>
                <button id="closeModalBtn" type="button" class="p-1.5 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-100 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="p-5 space-y-4">
                <div class="h-48 rounded-xl photo-placeholder-bg flex flex-col items-center justify-center text-zinc-400 relative">
                    <span id="modalStatus" class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700"></span>
                    <svg class="w-8 h-8 mb-1.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 19.5h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z" />
                    </svg>
                    <span class="text-xs">Foto kendaraan</span>
                </div>

                <div class="flex items-baseline justify-between">
                    <span class="text-xs text-zinc-500">Harga Tunai</span>
                    <span id="modalPrice" class="text-xl font-bold text-red-700"></span>
                </div>

                <div class="grid grid-cols-2 gap-3 text-xs bg-zinc-50 p-3.5 rounded-xl border border-zinc-100">
                    <div>
                        <span class="text-zinc-500 block">Kilometer</span>
                        <span id="modalMileage" class="font-semibold text-zinc-800"></span>
                    </div>
                    <div>
                        <span class="text-zinc-500 block">Transmisi</span>
                        <span id="modalTransmission" class="font-semibold text-zinc-800"></span>
                    </div>
                    <div>
                        <span class="text-zinc-500 block">Bahan Bakar</span>
                        <span id="modalFuel" class="font-semibold text-zinc-800"></span>
                    </div>
                    <div>
                        <span class="text-zinc-500 block">Warna</span>
                        <span id="modalColor" class="font-semibold text-zinc-800"></span>
                    </div>
                </div>

                <p id="modalDescription" class="text-sm text-zinc-600 leading-relaxed"></p>

                <div class="pt-2 flex gap-3">
                    <a href="/kontak" class="flex-1 text-center px-4 py-2.5 rounded-xl bg-zinc-900 text-white text-sm font-medium hover:bg-zinc-800 transition">
                        Hubungi Penjual
                    </a>
                    <button id="closeModalFooterBtn" type="button" class="px-4 py-2.5 rounded-xl border border-zinc-200 text-sm font-medium text-zinc-700 hover:bg-zinc-50 transition cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const carsData = @json($cars);

        const carGrid = document.getElementById('carGrid');
        const emptyState = document.getElementById('emptyState');
        const carCount = document.getElementById('carCount');

        const searchInput = document.getElementById('searchInput');
        const filterBrand = document.getElementById('filterBrand');
        const filterMinYear = document.getElementById('filterMinYear');
        const filterMaxPrice = document.getElementById('filterMaxPrice');
        const sortSelect = document.getElementById('sortSelect');
        const resetFilterBtn = document.getElementById('resetFilterBtn');
        const emptyResetBtn = document.getElementById('emptyResetBtn');

        // Mobile toggles
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const toggleFilterBtn = document.getElementById('toggleFilterBtn');
        const filterSidebar = document.getElementById('filterSidebar');
        const filterToggleText = document.getElementById('filterToggleText');

        // Modal elements
        const carModal = document.getElementById('carModal');
        const closeModalBtn = document.getElementById('closeModalBtn');
        const closeModalFooterBtn = document.getElementById('closeModalFooterBtn');

        // Escape text before inserting dynamic values into HTML templates.
        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[character]);
        }

        // Allow local image paths and HTTP(S) URLs only.
        function safeImageUrl(value) {
            const url = String(value ?? '').trim();

            if (url.startsWith('/') && !url.startsWith('//')) {
                return url;
            }

            try {
                const parsedUrl = new URL(url, window.location.origin);
                return ['http:', 'https:'].includes(parsedUrl.protocol) ? parsedUrl.href : '';
            } catch {
                return '';
            }
        }

        function formatRupiah(number) {
            const value = Number(number);
            return 'Rp ' + (Number.isFinite(value) ? value : 0).toLocaleString('id-ID');
        }

        function formatKm(number) {
            const value = Number(number);
            return (Number.isFinite(value) ? value : 0).toLocaleString('id-ID') + ' km';
        }

        function renderCars(list) {
            carCount.textContent = list.length;

            if (list.length === 0) {
                carGrid.innerHTML = '';
                emptyState.classList.remove('hidden');
                return;
            }

            emptyState.classList.add('hidden');
            carGrid.innerHTML = list.map(car => `
                <article class="bg-white border border-zinc-200/90 rounded-2xl overflow-hidden shadow-xs hover:shadow-md hover:border-zinc-300 transition flex flex-col">
                    {{-- Area Foto --}}
                    <div class="relative h-52 photo-placeholder-bg flex flex-col items-center justify-center text-zinc-400">
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                            ${escapeHtml(car.status)}
                        </span>

                        ${safeImageUrl(car.image) ? `
                            <img src="${escapeHtml(safeImageUrl(car.image))}" alt="${escapeHtml(`${car.brand} ${car.model}`)}" class="w-full h-full object-cover">
                        ` : `
                            <svg class="w-8 h-8 mb-1.5 text-zinc-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 19.5h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z" />
                            </svg>
                            <span class="text-xs text-zinc-500">Foto kendaraan</span>
                        `}

                        <span class="absolute bottom-3 right-3 inline-flex items-center gap-1 px-2 py-1 rounded-md bg-zinc-900/80 text-white text-xs font-medium">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 19.5h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z" />
                            </svg>
                            ${escapeHtml(Number(car.photo_count) || 0)}
                        </span>
                    </div>

                    {{-- Detail Kartu --}}
                    <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                        <div>
                            <p class="text-xs font-medium text-zinc-500">${escapeHtml(car.brand)} • ${escapeHtml(car.year)}</p>
                            <h2 class="mt-1 text-base font-bold text-zinc-900">${escapeHtml(car.brand)} ${escapeHtml(car.model)}</h2>

                            <div class="mt-3 flex flex-wrap gap-2 text-xs text-zinc-600">
                                <span class="px-2.5 py-1 rounded-lg bg-zinc-100">${escapeHtml(formatKm(car.mileage))}</span>
                                <span class="px-2.5 py-1 rounded-lg bg-zinc-100">${escapeHtml(car.transmission)}</span>
                                <span class="px-2.5 py-1 rounded-lg bg-zinc-100">${escapeHtml(car.fuel)}</span>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-zinc-100 flex items-center justify-between gap-3">
                            <div>
                                <span class="block text-[11px] text-zinc-400">Harga</span>
                                <span class="text-lg font-bold text-zinc-900">${formatRupiah(car.price)}</span>
                            </div>
                            <button
                                type="button"
                                data-car-id="${escapeHtml(car.id)}"
                                class="px-4 py-2 rounded-xl border border-zinc-200 text-xs font-semibold text-zinc-800 hover:bg-zinc-900 hover:text-white hover:border-zinc-900 transition cursor-pointer"
                            >
                                Lihat Detail
                            </button>
                        </div>
                    </div>
                </article>
            `).join('');
        }

        function applyFilters() {
            const query = searchInput.value.trim().toLowerCase();
            const brand = filterBrand.value;
            const minYear = filterMinYear.value ? parseInt(filterMinYear.value, 10) : null;
            const maxPrice = filterMaxPrice.value ? parseInt(filterMaxPrice.value, 10) : null;
            const sortBy = sortSelect.value;

            let filtered = carsData.filter(car => {
                const brandName = String(car.brand ?? '').toLowerCase();
                const modelName = String(car.model ?? '').toLowerCase();
                const matchSearch = !query ||
                    brandName.includes(query) ||
                    modelName.includes(query);
                const matchBrand = !brand || car.brand === brand;
                const matchYear = !minYear || car.year >= minYear;
                const matchPrice = !maxPrice || car.price <= maxPrice;

                return matchSearch && matchBrand && matchYear && matchPrice;
            });

            if (sortBy === 'price_asc') {
                filtered.sort((a, b) => a.price - b.price);
            } else if (sortBy === 'price_desc') {
                filtered.sort((a, b) => b.price - a.price);
            } else if (sortBy === 'year_desc') {
                filtered.sort((a, b) => b.year - a.year);
            } else {
                filtered.sort((a, b) => b.id - a.id);
            }

            renderCars(filtered);
        }

        function resetFilters() {
            searchInput.value = '';
            filterBrand.value = '';
            filterMinYear.value = '';
            filterMaxPrice.value = '';
            sortSelect.value = 'newest';
            applyFilters();
        }

        function openCarModal(id) {
            const car = carsData.find(item => String(item.id) === String(id));
            if (!car) return;

            document.getElementById('modalBrandYear').textContent = `${car.brand} • ${car.year}`;
            document.getElementById('modalTitle').textContent = `${car.brand} ${car.model}`;
            document.getElementById('modalStatus').textContent = car.status;
            document.getElementById('modalPrice').textContent = formatRupiah(car.price);
            document.getElementById('modalMileage').textContent = formatKm(car.mileage);
            document.getElementById('modalTransmission').textContent = car.transmission;
            document.getElementById('modalFuel').textContent = car.fuel;
            document.getElementById('modalColor').textContent = car.color;
            document.getElementById('modalDescription').textContent = car.description;

            carModal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeCarModal() {
            carModal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        // Event delegation keeps detail buttons working after cards are re-rendered.
        carGrid.addEventListener('click', (event) => {
            const detailButton = event.target.closest('[data-car-id]');
            if (detailButton) {
                openCarModal(detailButton.dataset.carId);
            }
        });

        searchInput.addEventListener('input', applyFilters);
        filterBrand.addEventListener('change', applyFilters);
        filterMinYear.addEventListener('change', applyFilters);
        filterMaxPrice.addEventListener('change', applyFilters);
        sortSelect.addEventListener('change', applyFilters);
        resetFilterBtn.addEventListener('click', resetFilters);
        emptyResetBtn.addEventListener('click', resetFilters);

        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        toggleFilterBtn.addEventListener('click', () => {
            const isHidden = filterSidebar.classList.contains('hidden');
            filterSidebar.classList.toggle('hidden');
            filterToggleText.textContent = isHidden ? 'Sembunyikan' : 'Tampilkan';
        });

        closeModalBtn.addEventListener('click', closeCarModal);
        closeModalFooterBtn.addEventListener('click', closeCarModal);
        carModal.addEventListener('click', (e) => {
            if (e.target === carModal) closeCarModal();
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !carModal.classList.contains('hidden')) {
                closeCarModal();
            }
        });

        // Render awal
        applyFilters();
    </script>
</body>
</html>