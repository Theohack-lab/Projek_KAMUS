<?php $__env->startSection('judul', 'Kamus - '.config('app.name')); ?>

<?php
    $keBanjar = $arah === 'banjar';
    $tanpa = fn (array $buang, array $tambah = []) => route('kamus', array_merge(request()->except(array_merge(['page'], $buang)), $tambah));
?>

<?php $__env->startSection('isi'); ?>
<div class="kepala">
    <div>
        <h1>Kamus Banjar</h1>
        <p>Cari arti kata Banjar, lihat contoh kalimat, dan tandai kata yang sudah kamu pelajari.</p>
    </div>
    <div class="sakelar">
        <a href="<?php echo e($tanpa(['arah'], ['arah' => 'banjar'])); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['aktif' => $keBanjar]); ?>">Banjar → Indonesia</a>
        <a href="<?php echo e($tanpa(['arah'], ['arah' => 'indonesia'])); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['aktif' => ! $keBanjar]); ?>">Indonesia → Banjar</a>
    </div>
</div>

<form class="cari" method="GET" action="<?php echo e(route('kamus')); ?>">
    <?php if (isset($component)) { $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['nama' => 'cari']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'cari']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $attributes = $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $component = $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?>
    <input type="search" name="q" value="<?php echo e($q); ?>" data-cari placeholder="Cari kata, misalnya “handak” atau “mau”" autocomplete="off">
    <?php if($kategori): ?> <input type="hidden" name="kategori" value="<?php echo e($kategori); ?>"> <?php endif; ?>
    <?php if(! $keBanjar): ?> <input type="hidden" name="arah" value="indonesia"> <?php endif; ?>
    <span class="kbd">/</span>
</form>

<div class="saring">
    <a href="<?php echo e($tanpa(['kategori'])); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['aktif' => $kategori === '']); ?>">Semua <span><?php echo e($totalKata); ?></span></a>
    <?php $__currentLoopData = $daftarKategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e($tanpa(['kategori'], ['kategori' => $k->kategori])); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['aktif' => $kategori === $k->kategori]); ?>">
            <?php echo e($k->kategori); ?> <span><?php echo e($k->total); ?></span>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="meta">
    <span>Menampilkan <?php echo e($kata->count()); ?> dari <?php echo e($kata->total()); ?> <?php echo e($kategori !== '' ? mb_strtolower($kategori) : 'kata'); ?></span>
    <span>Dipelajari <span data-jumlah-hafal><?php echo e($hafal->count()); ?></span> dari <?php echo e($totalKata); ?> kata</span>
    <div class="meta-bar"><span data-bar-hafal="<?php echo e(max($totalKata, 1)); ?>" style="width: <?php echo e($totalKata > 0 ? round($hafal->count() / $totalKata * 100) : 0); ?>%"></span></div>
</div>

<div class="kamus-grid">
    <?php $__empty_1 = true; $__currentLoopData = $kata; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
            $sudah = $hafal->has($w->id);
            $utama = $keBanjar ? $w->banjar_kuala : $w->indonesia;
            $arti = $keBanjar ? $w->indonesia : $w->banjar_kuala;
            $contoh1 = $keBanjar ? $w->contoh_banjar : $w->contoh_indonesia;
            $contoh2 = $keBanjar ? $w->contoh_indonesia : $w->contoh_banjar;
        ?>
        <article class="<?php echo \Illuminate\Support\Arr::toCssClasses(['kartu', 'kata-kartu', 'hafal' => $sudah]); ?>" data-kartu>
            <div class="kata-atas">
                <span class="badge"><?php echo e($w->kategori); ?></span>
                <span class="titik-hafal"><?php if (isset($component)) { $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['nama' => 'centang','width' => '14','height' => '14']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'centang','width' => '14','height' => '14']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $attributes = $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $component = $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?></span>
            </div>
            <div>
                <div class="kata-utama"><?php echo e($utama); ?></div>
                <div class="kata-arti"><?php echo e($arti); ?></div>
            </div>
            <div class="sekat"></div>
            <div>
                <div class="contoh-label">CONTOH</div>
                <?php if($contoh1): ?>
                    <div class="contoh-1">“<?php echo e($contoh1); ?>”</div>
                    <div class="contoh-2"><?php echo e($contoh2); ?></div>
                <?php else: ?>
                    <div class="contoh-2">Belum ada contoh kalimat.</div>
                <?php endif; ?>
            </div>
            <div class="aksi-kartu">
                <button type="button" class="tombol dengar" data-dengarkan="<?php echo e($w->banjar_kuala); ?>"><?php if (isset($component)) { $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['nama' => 'suara']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'suara']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $attributes = $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $component = $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?> Dengarkan</button>
                <button type="button" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['tombol', 'hafal', 'sudah' => $sudah]); ?>" data-hafal="<?php echo e($w->id); ?>" data-label-sudah="Sudah dipelajari">
                    <?php if (isset($component)) { $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['nama' => 'centang','class' => 'i-centang']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'centang','class' => 'i-centang']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $attributes = $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09)): ?>
<?php $component = $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09; ?>
<?php unset($__componentOriginal8d917d15c7538e1421c51d0f23f3fc09); ?>
<?php endif; ?><span><?php echo e($sudah ? 'Sudah dipelajari' : 'Tandai dipelajari'); ?></span>
                </button>
            </div>
        </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="kartu kosong">Kata tidak ditemukan.</p>
    <?php endif; ?>
</div>

<?php if($kata->hasPages()): ?>
    <div class="halaman">
        <?php if($kata->onFirstPage()): ?> <span class="mati">← Sebelumnya</span>
        <?php else: ?> <a href="<?php echo e($kata->previousPageUrl()); ?>">← Sebelumnya</a> <?php endif; ?>

        <span class="info">Halaman <?php echo e($kata->currentPage()); ?> dari <?php echo e($kata->lastPage()); ?></span>

        <?php if($kata->hasMorePages()): ?> <a href="<?php echo e($kata->nextPageUrl()); ?>">Berikutnya →</a>
        <?php else: ?> <span class="mati">Berikutnya →</span> <?php endif; ?>
    </div>
<?php endif; ?>

<p class="catatan">Tombol “Dengarkan” memutar suara bahasa Indonesia sebagai pelafalan pembanding.</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_new\htdocs\Projek_KAMUS\resources\views/kamus.blade.php ENDPATH**/ ?>