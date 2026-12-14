
<div class="misi-daftar">
    <?php $__currentLoopData = $misi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="misi-baris">
            <span class="misi-ikon"><?php if (isset($component)) { $__componentOriginala7c03ef390938c0f9d16c4932385ee9e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gim','data' => ['nama' => $m['ikon']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gim'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($m['ikon'])]); ?>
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
            <div class="misi-isi">
                <b><?php echo e($m['judul']); ?></b>
                <div class="misi-trek" role="progressbar" aria-valuemin="0" aria-valuemax="<?php echo e($m['target']); ?>" aria-valuenow="<?php echo e($m['nilai']); ?>">
                    <span style="width: <?php echo e($m['persen']); ?>%"></span>
                    <em><?php echo e($m['nilai']); ?> / <?php echo e($m['target']); ?></em>
                </div>
                <?php if($rinci): ?>
                    <small class="misi-hadiah"><?php if (isset($component)) { $__componentOriginala7c03ef390938c0f9d16c4932385ee9e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gim','data' => ['nama' => 'koin','class' => 'koin-kecil']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gim'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'koin','class' => 'koin-kecil']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala7c03ef390938c0f9d16c4932385ee9e)): ?>
<?php $attributes = $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e; ?>
<?php unset($__attributesOriginala7c03ef390938c0f9d16c4932385ee9e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala7c03ef390938c0f9d16c4932385ee9e)): ?>
<?php $component = $__componentOriginala7c03ef390938c0f9d16c4932385ee9e; ?>
<?php unset($__componentOriginala7c03ef390938c0f9d16c4932385ee9e); ?>
<?php endif; ?> Hadiah <?php echo e($m['koin']); ?> koin</small>
                <?php endif; ?>
            </div>
            <button type="button" class="peti-tombol peti-<?php echo e($m['status']); ?>"
                    <?php if($m['status'] === 'siap'): ?> data-klaim="<?php echo e(route('misi.klaim', $m['kode'])); ?>" data-koin="<?php echo e($m['koin']); ?>" <?php else: ?> disabled <?php endif; ?>
                    title="<?php echo e(['kunci' => 'Selesaikan misi untuk membuka peti', 'siap' => 'Ambil hadiahmu!', 'diklaim' => 'Hadiah sudah diambil'][$m['status']]); ?>">
                <?php if (isset($component)) { $__componentOriginala7c03ef390938c0f9d16c4932385ee9e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gim','data' => ['nama' => 'peti']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gim'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'peti']); ?>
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
            </button>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<template id="tpl-hadiah">
    <div class="hadiah-latar" role="dialog" aria-modal="true" aria-label="Hadiah misi">
        <div class="hadiah">
            <span class="alis">Hadiah misi</span>
            <?php if (isset($component)) { $__componentOriginala7c03ef390938c0f9d16c4932385ee9e = $component; } ?>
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
<?php endif; ?>
            <h2>+<span data-jumlah></span> koin</h2>
            <p>Peti berhasil dibuka. Koin sudah masuk ke dompetmu.</p>
            <button type="button" class="tombol besar" data-tutup>Ambil</button>
        </div>
    </div>
</template><?php /**PATH C:\xampp_new\htdocs\bahasa-ulun\resources\views/partials/misi-daftar.blade.php ENDPATH**/ ?>