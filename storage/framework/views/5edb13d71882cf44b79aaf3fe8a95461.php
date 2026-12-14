
<?php $__env->startSection('judul', 'Toko - '.config('app.name')); ?>

<?php $__env->startSection('isi'); ?>
<div class="kepala">
    <div>
        <h1>Toko</h1>
        <p>Tukarkan koinmu dengan kopi, ramuan, dan peti untuk menunjang belajar.</p>
    </div>
    <?php if (isset($component)) { $__componentOriginal3605d19ab4c5ee7092f249ccb0187233 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3605d19ab4c5ee7092f249ccb0187233 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pil-level','data' => ['user' => $user]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pil-level'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['user' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($user)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3605d19ab4c5ee7092f249ccb0187233)): ?>
<?php $attributes = $__attributesOriginal3605d19ab4c5ee7092f249ccb0187233; ?>
<?php unset($__attributesOriginal3605d19ab4c5ee7092f249ccb0187233); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3605d19ab4c5ee7092f249ccb0187233)): ?>
<?php $component = $__componentOriginal3605d19ab4c5ee7092f249ccb0187233; ?>
<?php unset($__componentOriginal3605d19ab4c5ee7092f249ccb0187233); ?>
<?php endif; ?>
</div>

<?php if(session('galat')): ?>
    <div class="pesan bahaya"><?php echo e(session('galat')); ?></div>
<?php endif; ?>

<div data-toko data-saldo="<?php echo e($saldo); ?>" data-url-beli="<?php echo e(route('toko.beli')); ?>" data-url-ramuan="<?php echo e(route('toko.ramuan')); ?>" style="display:contents">

    
    <div class="kartu toko-tas">
        <div class="tas-blok">
            <?php if (isset($component)) { $__componentOriginala7c03ef390938c0f9d16c4932385ee9e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gim','data' => ['nama' => 'kopi','class' => 'tas-ikon']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gim'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'kopi','class' => 'tas-ikon']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala7c03ef390938c0f9d16c4932385ee9e)): ?>
<?php $attributes = $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e; ?>
<?php unset($__attributesOriginala7c03ef390938c0f9d16c4932385ee9e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala7c03ef390938c0f9d16c4932385ee9e)): ?>
<?php $component = $__componentOriginala7c03ef390938c0f9d16c4932385ee9e; ?>
<?php unset($__componentOriginala7c03ef390938c0f9d16c4932385ee9e); ?>
<?php endif; ?>
            <div class="tas-isi">
                <span class="alis">Kopi energi</span>
                <div class="tas-angka"><b data-kopi-teks><?php echo e($status['kopi']); ?>/<?php echo e($status['maks']); ?></b></div>
                <div class="misi-trek"><span data-kopi-bar style="width: <?php echo e($status['kopi'] / $status['maks'] * 100); ?>%"></span></div>
                <small>Tiap percobaan level memakai 1 kopi. Isi ulang otomatis 1 kopi tiap 10 menit
                    <span class="tas-hitung" data-kopi-info>· berikutnya dalam <b data-kopi-hitung></b></span>.</small>
            </div>
        </div>

        <div class="tas-sekat"></div>

        <div class="tas-blok">
            <?php if (isset($component)) { $__componentOriginala7c03ef390938c0f9d16c4932385ee9e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gim','data' => ['nama' => 'ramuan','class' => 'tas-ikon']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gim'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'ramuan','class' => 'tas-ikon']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala7c03ef390938c0f9d16c4932385ee9e)): ?>
<?php $attributes = $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e; ?>
<?php unset($__attributesOriginala7c03ef390938c0f9d16c4932385ee9e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala7c03ef390938c0f9d16c4932385ee9e)): ?>
<?php $component = $__componentOriginala7c03ef390938c0f9d16c4932385ee9e; ?>
<?php unset($__componentOriginala7c03ef390938c0f9d16c4932385ee9e); ?>
<?php endif; ?>
            <div class="tas-isi">
                <span class="alis">Ramuan Dobel XP</span>
                <div class="tas-angka"><b data-ramuan-jumlah><?php echo e($status['ramuan']); ?></b><em>di tas</em></div>
                <small data-ramuan-status>XP ×2 selama 5 menit setelah dipakai.</small>
                <button type="button" class="tombol kecil" data-pakai-ramuan><span>Pakai ramuan</span></button>
            </div>
        </div>
    </div>

    
    <div class="toko-tab" role="tablist">
        <button type="button" class="aktif" data-tab="semua">Semua</button>
        <button type="button" data-tab="energi">Energi</button>
        <button type="button" data-tab="ramuan">Ramuan</button>
        <button type="button" data-tab="peti">Peti</button>
    </div>

    
    <div class="toko-grid">
        <?php $__currentLoopData = $katalog; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kunci => $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $besar = match ($it['tipe']) {
                    'kopi' => '+'.$it['jumlah'],
                    'kopi_penuh' => 'Penuh',
                    'ramuan' => '×'.$it['jumlah'],
                    'peti' => '?',
                };
            ?>
            <article class="<?php echo \Illuminate\Support\Arr::toCssClasses(['produk', 'istimewa' => $it['tipe'] === 'peti']); ?>" data-kategori="<?php echo e($it['kategori']); ?>">
                <div class="produk-visual">
                    <?php if(isset($it['label'])): ?><i class="produk-label"><?php echo e($it['label']); ?></i><?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginala7c03ef390938c0f9d16c4932385ee9e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gim','data' => ['nama' => $it['ikon'],'class' => 'produk-ikon']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gim'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($it['ikon']),'class' => 'produk-ikon']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala7c03ef390938c0f9d16c4932385ee9e)): ?>
<?php $attributes = $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e; ?>
<?php unset($__attributesOriginala7c03ef390938c0f9d16c4932385ee9e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala7c03ef390938c0f9d16c4932385ee9e)): ?>
<?php $component = $__componentOriginala7c03ef390938c0f9d16c4932385ee9e; ?>
<?php unset($__componentOriginala7c03ef390938c0f9d16c4932385ee9e); ?>
<?php endif; ?>
                    <span class="produk-besar"><?php echo e($besar); ?></span>
                </div>
                <div class="produk-isi">
                    <b><?php echo e($it['nama']); ?></b>
                    <small><?php echo e($it['deskripsi']); ?></small>
                    <div class="produk-harga"><?php if (isset($component)) { $__componentOriginala7c03ef390938c0f9d16c4932385ee9e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gim','data' => ['nama' => 'koin']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gim'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'koin']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala7c03ef390938c0f9d16c4932385ee9e)): ?>
<?php $attributes = $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e; ?>
<?php unset($__attributesOriginala7c03ef390938c0f9d16c4932385ee9e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala7c03ef390938c0f9d16c4932385ee9e)): ?>
<?php $component = $__componentOriginala7c03ef390938c0f9d16c4932385ee9e; ?>
<?php unset($__componentOriginala7c03ef390938c0f9d16c4932385ee9e); ?>
<?php endif; ?> <?php echo e(number_format($it['harga'], 0, ',', '.')); ?></div>
                    <button type="button" class="tombol penuh" data-beli="<?php echo e($kunci); ?>" data-harga="<?php echo e($it['harga']); ?>" data-tipe="<?php echo e($it['tipe']); ?>"><span>Beli</span></button>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div hidden data-gudang>
        <span data-ikon="koin"><?php if (isset($component)) { $__componentOriginala7c03ef390938c0f9d16c4932385ee9e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gim','data' => ['nama' => 'tumpukan','class' => 'hadiah-gambar']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gim'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'tumpukan','class' => 'hadiah-gambar']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala7c03ef390938c0f9d16c4932385ee9e)): ?>
<?php $attributes = $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e; ?>
<?php unset($__attributesOriginala7c03ef390938c0f9d16c4932385ee9e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala7c03ef390938c0f9d16c4932385ee9e)): ?>
<?php $component = $__componentOriginala7c03ef390938c0f9d16c4932385ee9e; ?>
<?php unset($__componentOriginala7c03ef390938c0f9d16c4932385ee9e); ?>
<?php endif; ?></span>
        <span data-ikon="kopi"><?php if (isset($component)) { $__componentOriginala7c03ef390938c0f9d16c4932385ee9e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gim','data' => ['nama' => 'kopi','class' => 'hadiah-gambar kecil']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gim'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'kopi','class' => 'hadiah-gambar kecil']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala7c03ef390938c0f9d16c4932385ee9e)): ?>
<?php $attributes = $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e; ?>
<?php unset($__attributesOriginala7c03ef390938c0f9d16c4932385ee9e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala7c03ef390938c0f9d16c4932385ee9e)): ?>
<?php $component = $__componentOriginala7c03ef390938c0f9d16c4932385ee9e; ?>
<?php unset($__componentOriginala7c03ef390938c0f9d16c4932385ee9e); ?>
<?php endif; ?></span>
        <span data-ikon="ramuan"><?php if (isset($component)) { $__componentOriginala7c03ef390938c0f9d16c4932385ee9e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gim','data' => ['nama' => 'ramuan','class' => 'hadiah-gambar kecil']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gim'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'ramuan','class' => 'hadiah-gambar kecil']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala7c03ef390938c0f9d16c4932385ee9e)): ?>
<?php $attributes = $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e; ?>
<?php unset($__attributesOriginala7c03ef390938c0f9d16c4932385ee9e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala7c03ef390938c0f9d16c4932385ee9e)): ?>
<?php $component = $__componentOriginala7c03ef390938c0f9d16c4932385ee9e; ?>
<?php unset($__componentOriginala7c03ef390938c0f9d16c4932385ee9e); ?>
<?php endif; ?></span>
    </div>
</div>

<div class="toast" data-toast hidden></div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('skrip'); ?>
<script src="<?php echo e(asset('js/toko.js')); ?>"></script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_new\htdocs\bahasa-ulun\resources\views/toko.blade.php ENDPATH**/ ?>