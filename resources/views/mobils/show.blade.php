@extends('layouts.store')

@section('title', $mobil->nama_mobil . ' | Yohan Auto')

@section('content')
<section class="detail">
    <div class="container">
        <div class="breadcrumb"><a href="{{ route('home') }}">Beranda</a> &nbsp; / &nbsp; <a href="{{ route('home') }}#koleksi">Koleksi Mobil</a> &nbsp; / &nbsp; {{ $mobil->nama_mobil }}</div>
        @php
            $mainImage = $mobil->images->firstWhere('foto_utama', true) ?? $mobil->images->first();
            $imageUrl = $mainImage ? asset('storage/' . $mainImage->foto) : 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1200&q=85';
        @endphp
        <div class="detail-grid">
            <div class="detail-photo"><img src="{{ $imageUrl }}" alt="{{ $mobil->nama_mobil }}" style="width:100%;height:100%;object-fit:cover"></div>
            <div class="detail-info">
                <div class="car-brand">{{ $mobil->brand?->nama_merek ?? 'Yohan Auto' }} • {{ $mobil->tahun }}</div>
                <h1>{{ $mobil->nama_mobil }}</h1>
                <span class="pill" style="position:static;display:inline-block;background:#e9f8ef;color:#17633a">{{ ucfirst($mobil->status) }}</span>
                <div class="detail-price">Rp {{ number_format((float) $mobil->harga, 0, ',', '.') }}</div>
                <div class="detail-specs">
                    <div class="spec-box"><small>Transmisi</small><strong>{{ $mobil->transmisi }}</strong></div>
                    <div class="spec-box"><small>Bahan bakar</small><strong>{{ $mobil->jenis_bahan_bakar }}</strong></div>
                    <div class="spec-box"><small>Kilometer</small><strong>{{ $mobil->kilometer ? number_format($mobil->kilometer, 0, ',', '.') . ' km' : '-' }}</strong></div>
                    <div class="spec-box"><small>Warna</small><strong>{{ $mobil->warna ?: '-' }}</strong></div>
                </div>
                <p class="detail-description">{{ $mobil->deskripsi ?: 'Hubungi tim Yohan Auto untuk mendapatkan informasi lebih lanjut mengenai kendaraan ini.' }}</p>
                <a class="btn" href="#booking">Ajukan pemesanan <span>↗</span></a>
            </div>
        </div>

        @if($mobil->images->count() > 1)
            <div style="display:flex;gap:12px;overflow:auto;margin-top:15px">
                @foreach($mobil->images as $image)
                    <img src="{{ asset('storage/' . $image->foto) }}" alt="Foto {{ $mobil->nama_mobil }}" style="width:115px;height:78px;object-fit:cover;border-radius:10px">
                @endforeach
            </div>
        @endif

        @if($mobil->status === 'tersedia')
        <div class="forms-grid">
            <form class="form-card" id="booking" method="POST" action="{{ route('booking.store') }}">
                @csrf
                <input type="hidden" name="mobil_id" value="{{ $mobil->id }}">
                <h2>Booking kendaraan</h2><p>Isi data berikut untuk mengajukan pemesanan mobil ini.</p>
                <div class="form-fields">
                    <div class="field full"><label>Nama lengkap *</label><input name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" required maxlength="255" placeholder="Nama kamu"></div>
                    <div class="field"><label>Nomor telepon *</label><input name="nomor_telepon" value="{{ old('nomor_telepon') }}" required maxlength="20" placeholder="08xxxxxxxxxx"></div>
                    <div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com"></div>
                    <div class="field"><label>Tanggal pemesanan *</label><input type="date" name="tanggal_pemesanan" min="{{ now()->toDateString() }}" value="{{ old('tanggal_pemesanan') }}" required></div>
                    <div class="field full"><label>Alamat</label><textarea name="alamat" placeholder="Alamat tempat tinggal">{{ old('alamat') }}</textarea></div>
                    <div class="field full"><label>Catatan</label><textarea name="catatan" placeholder="Catatan tambahan (opsional)">{{ old('catatan') }}</textarea></div>
                </div>
                <button class="btn" type="submit">Kirim permintaan booking</button>
            </form>

            <form class="form-card" method="POST" action="{{ route('test-drive.store') }}">
                @csrf
                <input type="hidden" name="mobil_id" value="{{ $mobil->id }}">
                <h2>Jadwalkan test drive</h2><p>Rasakan langsung pengalaman berkendara sebelum menentukan pilihan.</p>
                <div class="form-fields">
                    <div class="field full"><label>Nama lengkap *</label><input name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" required maxlength="255" placeholder="Nama kamu"></div>
                    <div class="field"><label>Nomor telepon *</label><input name="nomor_telepon" value="{{ old('nomor_telepon') }}" required maxlength="20" placeholder="08xxxxxxxxxx"></div>
                    <div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com"></div>
                    <div class="field"><label>Tanggal test drive *</label><input type="date" name="tanggal_test_drive" min="{{ now()->toDateString() }}" value="{{ old('tanggal_test_drive') }}" required></div>
                    <div class="field"><label>Jam test drive *</label><input type="time" name="jam_test_drive" value="{{ old('jam_test_drive') }}" required></div>
                    <div class="field full"><label>Catatan</label><textarea name="catatan" placeholder="Catatan tambahan (opsional)">{{ old('catatan') }}</textarea></div>
                </div>
                <button class="btn btn-dark" type="submit">Ajukan jadwal test drive</button>
            </form>
        </div>
        @else
            <div class="alert alert-error" style="margin-top:25px">Mobil ini sedang {{ $mobil->status }} sehingga permintaan baru belum dapat dilakukan.</div>
        @endif
    </div>
</section>
@endsection
