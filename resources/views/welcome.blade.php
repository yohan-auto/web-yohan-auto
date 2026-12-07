@extends('layouts.store')

@section('title', 'Yohan Auto | Temukan Mobil Impianmu')

@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div>
            <div class="eyebrow">Your trusted automotive partner</div>
            <h1>Temukan mobil yang <em>tepat</em> untuk perjalananmu.</h1>
            <p>Pilihan kendaraan berkualitas, informasi transparan, dan proses pemesanan yang lebih mudah. Mulai perjalanan barumu bersama Yohan Auto.</p>
            <div class="hero-actions">
                <a class="btn" href="#koleksi">Lihat Koleksi Mobil <span>↗</span></a>
                <a class="btn btn-outline" href="#keunggulan">Kenapa Yohan Auto?</a>
            </div>
        </div>
        <div class="hero-visual">
            <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1200&q=85" alt="Mobil pilihan Yohan Auto">
            <div class="hero-note"><strong>Drive with confidence.</strong>Pilihan tepat untuk perjalanan berikutnya.</div>
        </div>
    </div>
</section>

<section class="stats">
    <div class="container stats-grid">
        <div class="stat"><strong>{{ $mobils->count() }}+</strong><span>Mobil tersedia saat ini</span></div>
        <div class="stat"><strong>{{ $brands->count() }}+</strong><span>Merek pilihan</span></div>
        <div class="stat"><strong>01</strong><span>Partner untuk perjalananmu</span></div>
    </div>
</section>

<section class="section" id="koleksi">
    <div class="container">
        <div class="section-head">
            <div><div class="section-kicker">Temukan kendaraanmu</div><h2>Koleksi mobil pilihan</h2><p class="section-sub">Jelajahi mobil yang tersedia dan temukan kendaraan yang paling sesuai dengan kebutuhanmu.</p></div>
        </div>
        <form class="filterbar" method="GET" action="{{ route('home') }}">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama mobil atau merek...">
            <select name="brand">
                <option value="">Semua merek</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" @selected((string) request('brand') === (string) $brand->id)>{{ $brand->nama_merek }}</option>
                @endforeach
            </select>
            <button class="btn" type="submit">Cari Mobil</button>
            @if(request()->hasAny(['q', 'brand']))<a class="btn btn-outline" href="{{ route('home') }}">Reset</a>@endif
        </form>

        <div class="car-grid">
            @forelse($mobils as $mobil)
                @php
                    $mainImage = $mobil->images->firstWhere('foto_utama', true) ?? $mobil->images->first();
                    $imageUrl = $mainImage ? asset('storage/' . $mainImage->foto) : 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=900&q=80';
                @endphp
                <article class="car-card">
                    <a href="{{ route('mobil.show', $mobil) }}">
                        <div class="car-image"><img src="{{ $imageUrl }}" alt="{{ $mobil->nama_mobil }}" loading="lazy"><span class="pill">Tersedia</span></div>
                    </a>
                    <div class="car-body">
                        <div class="car-brand">{{ $mobil->brand?->nama_merek ?? 'Pilihan Yohan Auto' }} • {{ $mobil->tahun }}</div>
                        <h3>{{ $mobil->nama_mobil }}</h3>
                        <div class="specs"><span>⚙ {{ $mobil->transmisi }}</span><span>⛽ {{ $mobil->jenis_bahan_bakar }}</span><span>◉ {{ $mobil->kilometer ? number_format($mobil->kilometer, 0, ',', '.') . ' km' : 'Kilometer -' }}</span></div>
                        <div class="car-foot"><div class="price"><small>Harga mulai</small>Rp {{ number_format((float) $mobil->harga, 0, ',', '.') }}</div><a class="arrow-link" href="{{ route('mobil.show', $mobil) }}" aria-label="Lihat {{ $mobil->nama_mobil }}">↗</a></div>
                    </div>
                </article>
            @empty
                <div class="empty"><div style="font-size:34px;margin-bottom:8px">🚘</div><strong>Belum ada mobil yang ditampilkan.</strong><p>Silakan cek kembali nanti atau ubah kata kunci pencarian.</p>@if(request()->hasAny(['q','brand']))<a class="btn btn-outline" href="{{ route('home') }}">Tampilkan semua mobil</a>@endif</div>
            @endforelse
        </div>
    </div>
</section>

<section class="section benefits" id="keunggulan">
    <div class="container">
        <div class="section-kicker">Pengalaman lebih mudah</div><h2>Kenapa memilih Yohan Auto?</h2><p class="section-sub">Kami ingin proses menemukan kendaraan terasa jelas, nyaman, dan praktis sejak awal.</p>
        <div class="benefit-grid">
            <div class="benefit"><div class="benefit-icon">✓</div><h3>Informasi transparan</h3><p>Detail kendaraan ditampilkan agar kamu bisa mempertimbangkan pilihan dengan lebih yakin.</p></div>
            <div class="benefit"><div class="benefit-icon">⌕</div><h3>Pilihan lebih terarah</h3><p>Cari kendaraan berdasarkan nama atau merek untuk menemukan mobil yang sesuai kebutuhan.</p></div>
            <div class="benefit"><div class="benefit-icon">↗</div><h3>Booking lebih praktis</h3><p>Kirim permintaan pemesanan atau jadwalkan test drive langsung dari halaman kendaraan.</p></div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="container">
        <div class="cta"><div><h2>Siap menemukan mobil berikutnya?</h2><p>Lihat koleksi kendaraan dan pilih yang paling cocok untukmu.</p></div><a class="btn" href="#koleksi">Jelajahi koleksi <span>↗</span></a></div>
    </div>
</section>
@endsection
