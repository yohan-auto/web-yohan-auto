<?php $__env->startSection('title', 'Yohan Auto | Temukan Mobil Impianmu'); ?>

<?php $__env->startSection('content'); ?>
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
        <div class="stat"><strong><?php echo e($mobils->count()); ?>+</strong><span>Mobil tersedia saat ini</span></div>
        <div class="stat"><strong><?php echo e($brands->count()); ?>+</strong><span>Merek pilihan</span></div>
        <div class="stat"><strong>01</strong><span>Partner untuk perjalananmu</span></div>
    </div>
</section>

<section class="section" id="koleksi">
    <div class="container">
        <div class="section-head">
            <div><div class="section-kicker">Temukan kendaraanmu</div><h2>Koleksi mobil pilihan</h2><p class="section-sub">Jelajahi mobil yang tersedia dan temukan kendaraan yang paling sesuai dengan kebutuhanmu.</p></div>
        </div>
        <form class="filterbar" method="GET" action="<?php echo e(route('home')); ?>">
            <input type="search" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nama mobil atau merek...">
            <select name="brand">
                <option value="">Semua merek</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <option value="<?php echo e($brand->id); ?>" <?php if((string) request('brand') === (string) $brand->id): echo 'selected'; endif; ?>><?php echo e($brand->nama_merek); ?></option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </select>
            <button class="btn" type="submit">Cari Mobil</button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request()->hasAny(['q', 'brand'])): ?><a class="btn btn-outline" href="<?php echo e(route('home')); ?>">Reset</a><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </form>

        <div class="car-grid">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $mobils; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mobil): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php
                    $mainImage = $mobil->images->firstWhere('foto_utama', true) ?? $mobil->images->first();
                    $imageUrl = $mainImage ? asset('storage/' . $mainImage->foto) : 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=900&q=80';
                ?>
                <article class="car-card">
                    <a href="<?php echo e(route('mobil.show', $mobil)); ?>">
                        <div class="car-image"><img src="<?php echo e($imageUrl); ?>" alt="<?php echo e($mobil->nama_mobil); ?>" loading="lazy"><span class="pill">Tersedia</span></div>
                    </a>
                    <div class="car-body">
                        <div class="car-brand"><?php echo e($mobil->brand?->nama_merek ?? 'Pilihan Yohan Auto'); ?> • <?php echo e($mobil->tahun); ?></div>
                        <h3><?php echo e($mobil->nama_mobil); ?></h3>
                        <div class="specs"><span>⚙ <?php echo e($mobil->transmisi); ?></span><span>⛽ <?php echo e($mobil->jenis_bahan_bakar); ?></span><span>◉ <?php echo e($mobil->kilometer ? number_format($mobil->kilometer, 0, ',', '.') . ' km' : 'Kilometer -'); ?></span></div>
                        <div class="car-foot"><div class="price"><small>Harga mulai</small>Rp <?php echo e(number_format((float) $mobil->harga, 0, ',', '.')); ?></div><a class="arrow-link" href="<?php echo e(route('mobil.show', $mobil)); ?>" aria-label="Lihat <?php echo e($mobil->nama_mobil); ?>">↗</a></div>
                    </div>
                </article>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <div class="empty"><div style="font-size:34px;margin-bottom:8px">🚘</div><strong>Belum ada mobil yang ditampilkan.</strong><p>Silakan cek kembali nanti atau ubah kata kunci pencarian.</p><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request()->hasAny(['q','brand'])): ?><a class="btn btn-outline" href="<?php echo e(route('home')); ?>">Tampilkan semua mobil</a><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.store', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\web-yohan-auto\resources\views/welcome.blade.php ENDPATH**/ ?>