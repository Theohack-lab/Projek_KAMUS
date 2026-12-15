<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['user']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['user']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $beruntun = $user->hariBeruntun();
    $toko = \App\Services\Toko::status($user);
?>
<div class="kepala-aksi" data-kopi-awal data-kopi="<?php echo e($toko['kopi']); ?>" data-maks="<?php echo e($toko['maks']); ?>"
     data-detik="<?php echo e($toko['detik'] ?? ''); ?>" data-ramuan="<?php echo e($toko['ramuan']); ?>" data-ramuan-sisa="<?php echo e($toko['ramuan_sisa']); ?>">
    <div class="pil-ramuan" data-ramuan-pil <?php if($toko['ramuan_sisa'] <= 0): ?> hidden <?php endif; ?> title="Ramuan Dobel XP sedang aktif">
        <?php if (isset($component)) { $__componentOriginala7c03ef390938c0f9d16c4932385ee9e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gim','data' => ['nama' => 'ramuan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gim'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'ramuan']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala7c03ef390938c0f9d16c4932385ee9e)): ?>
<?php $attributes = $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e; ?>
<?php unset($__attributesOriginala7c03ef390938c0f9d16c4932385ee9e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala7c03ef390938c0f9d16c4932385ee9e)): ?>
<?php $component = $__componentOriginala7c03ef390938c0f9d16c4932385ee9e; ?>
<?php unset($__componentOriginala7c03ef390938c0f9d16c4932385ee9e); ?>
<?php endif; ?><b>XP ×2</b><small data-ramuan-hitung></small>
    </div>
    <a class="pil-stat kopi" href="<?php echo e(route('toko')); ?>" title="Kopi energi belajar. Isi ulang otomatis 1 kopi tiap 10 menit.">
        <?php if (isset($component)) { $__componentOriginala7c03ef390938c0f9d16c4932385ee9e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gim','data' => ['nama' => 'kopi']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gim'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'kopi']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala7c03ef390938c0f9d16c4932385ee9e)): ?>
<?php $attributes = $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e; ?>
<?php unset($__attributesOriginala7c03ef390938c0f9d16c4932385ee9e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala7c03ef390938c0f9d16c4932385ee9e)): ?>
<?php $component = $__componentOriginala7c03ef390938c0f9d16c4932385ee9e; ?>
<?php unset($__componentOriginala7c03ef390938c0f9d16c4932385ee9e); ?>
<?php endif; ?><b data-kopi-teks><?php echo e($toko['kopi']); ?>/<?php echo e($toko['maks']); ?></b><small data-kopi-hitung></small>
    </a>
    <div class="pil-stat api <?php echo e($beruntun === 0 ? 'mati' : ''); ?>" title="Hari beruntun">
        <?php if (isset($component)) { $__componentOriginala7c03ef390938c0f9d16c4932385ee9e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gim','data' => ['nama' => 'api']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gim'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'api']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala7c03ef390938c0f9d16c4932385ee9e)): ?>
<?php $attributes = $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e; ?>
<?php unset($__attributesOriginala7c03ef390938c0f9d16c4932385ee9e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala7c03ef390938c0f9d16c4932385ee9e)): ?>
<?php $component = $__componentOriginala7c03ef390938c0f9d16c4932385ee9e; ?>
<?php unset($__componentOriginala7c03ef390938c0f9d16c4932385ee9e); ?>
<?php endif; ?><b><?php echo e($beruntun); ?></b>
    </div>
    <a class="pil-stat koin" href="<?php echo e(route('toko')); ?>" title="Koin. Tukarkan di toko.">
        <?php if (isset($component)) { $__componentOriginala7c03ef390938c0f9d16c4932385ee9e = $component; } ?>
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
<?php endif; ?><b data-saldo-koin><?php echo e(number_format($user->koin(), 0, ',', '.')); ?></b>
    </a>
    <div class="pil-level">
        <b>Lv <?php echo e($user->level()); ?></b>
        <span><?php echo e($user->namaLevel()); ?></span>
        <small><?php echo e(number_format($user->xp(), 0, ',', '.')); ?> XP</small>
    </div>
</div>

<?php if (! $__env->hasRenderedOnce('5dfa655c-e703-4d43-b65f-7d16aba0b33d')): $__env->markAsRenderedOnce('5dfa655c-e703-4d43-b65f-7d16aba0b33d'); ?>
<script>
    // Kopi & ramuan: hitung mundur langsung di layar (angka asli tetap dihitung server)
    window.Kopi = (() => {
        const awal = document.querySelector('[data-kopi-awal]');
        const st = {
            kopi: +awal.dataset.kopi, maks: +awal.dataset.maks,
            detik: awal.dataset.detik === '' ? null : +awal.dataset.detik,
            ramuan: +awal.dataset.ramuan, ramuan_sisa: +awal.dataset.ramuanSisa,
        };
        const waktu = (s) => String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0');
        const isi = (sel, fn) => document.querySelectorAll(sel).forEach(fn);

        function gambar() {
            isi('[data-kopi-teks]', (e) => (e.textContent = st.kopi + '/' + st.maks));
            isi('[data-kopi-hitung]', (e) => (e.textContent = st.detik === null ? '' : waktu(st.detik)));
            isi('[data-kopi-bar]', (e) => (e.style.width = (st.kopi / st.maks) * 100 + '%'));
            isi('[data-ramuan-jumlah]', (e) => (e.textContent = st.ramuan));
            isi('[data-ramuan-hitung]', (e) => (e.textContent = st.ramuan_sisa > 0 ? waktu(st.ramuan_sisa) : ''));
            isi('[data-ramuan-pil]', (e) => (e.hidden = st.ramuan_sisa <= 0));
            document.dispatchEvent(new CustomEvent('kopi:berubah'));
        }

        setInterval(() => {
            if (st.detik !== null && --st.detik <= 0) {
                st.kopi = Math.min(st.maks, st.kopi + 1);
                st.detik = st.kopi >= st.maks ? null : 600;
            }
            if (st.ramuan_sisa > 0) st.ramuan_sisa--;
            gambar();
        }, 1000);

        gambar();
        document.addEventListener('DOMContentLoaded', gambar); // isi elemen di bawah komponen ini
        return { ambil: () => st, set: (baru) => { Object.assign(st, baru); gambar(); } };
    })();
</script>
<?php endif; ?><?php /**PATH C:\xampp_new\htdocs\Projek_KAMUS\resources\views/components/pil-level.blade.php ENDPATH**/ ?>