
<?php $__env->startSection('judul', 'Misi - '.config('app.name')); ?>

<?php $__env->startSection('isi'); ?>
<div class="kepala">
    <div>
        <h1>Misi Harian</h1>
        <p>Selesaikan misi, lalu buka peti untuk mendapatkan koin. Misi diperbarui setiap hari.</p>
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

<div class="kartu misi-halaman">
    <div class="kartu-judul">
        <h2>Misi hari ini</h2>
        <span class="misi-ringkas"><?php echo e($diambil); ?>/<?php echo e(count($misi)); ?> hadiah diambil</span>
    </div>
    <?php echo $__env->make('partials.misi-daftar', ['misi' => $misi, 'rinci' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('skrip'); ?>
<script src="<?php echo e(asset('js/misi.js')); ?>"></script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_new\htdocs\bahasa-ulun\resources\views/misi.blade.php ENDPATH**/ ?>