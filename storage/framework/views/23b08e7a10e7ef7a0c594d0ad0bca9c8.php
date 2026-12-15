<?php $__env->startSection('judul', 'Belajar - '.config('app.name')); ?>

<?php
    $geser = [0, 45, 64, 45, 0, -45, -64, -45, 0, 45]; // zig-zag jalur (px)
    $maskotBagian = [
        'memperkenalkan-diri'       => ['kiri' => 'halo',   'kanan' => 'idle'],
        'bergaul-dengan-orang-lain' => ['kiri' => 'ketawa', 'kanan' => 'joget'],
        'kuliner'                   => ['kiri' => 'benar',  'kanan' => 'berpikir'],
        'piknik'                    => ['kiri' => 'tidur',  'kanan' => 'salah'],
        'menjelajahi-bandara'       => ['kanan' => 'selesai'],
    ];
?>

<?php $__env->startSection('isi'); ?>
<div class="kepala">
    <div>
        <h1>Salamat datang, <?php echo e($user->namaDepan()); ?>!</h1>
        <p>Selesaikan level satu per satu. Lulus dengan minimal <?php echo e($nilaiLulus); ?> jawaban benar dari 10 soal.</p>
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

<div class="jalur-tata">
    
    <div class="kartu jalur">
        <?php $__currentLoopData = $peta; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bagian): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <section class="bagian">
                <div class="bagian-judul">
                    <h2><?php echo e($bagian['judul']); ?></h2>
                    <small><?php echo e($bagian['selesai']); ?>/<?php echo e(count($bagian['level'])); ?></small>
                </div>

                <div class="level-daftar">
                    <?php $__currentLoopData = $maskotBagian[$bagian['slug']] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $posisi => $gif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <img class="maskot maskot-<?php echo e($posisi); ?>" src="<?php echo e(asset('images/maskot/bekantan_'.$gif.'.gif')); ?>" alt="" aria-hidden="true" loading="lazy" decoding="async" draggable="false">
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <?php $__currentLoopData = $bagian['level']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $gaya = '--geser: '.$geser[($lv['no'] - 1) % count($geser)].'px';
                            $tujuan = route('level', ['bagian' => $bagian['slug'], 'level' => $lv['no']]);
                            $kelas = 'level '.$lv['status'].($lv['sekarang'] ? ' sekarang' : '');
                        ?>

                        <?php if($lv['status'] === 'kunci'): ?>
                            <span class="<?php echo e($kelas); ?>" style="<?php echo e($gaya); ?>" aria-disabled="true" title="Selesaikan level sebelumnya dulu">
                                <b><?php echo e($lv['no']); ?></b>
                            </span>
                        <?php else: ?>
                            <a href="<?php echo e($tujuan); ?>" class="<?php echo e($kelas); ?>" style="<?php echo e($gaya); ?>"
                               aria-label="<?php echo e($bagian['judul']); ?>, level <?php echo e($lv['no']); ?><?php echo e($lv['status'] === 'selesai' ? ', tuntas' : ''); ?>"
                               <?php if($lv['skor'] !== null): ?> title="Skor terbaik <?php echo e($lv['skor']); ?>/10" <?php endif; ?>>
                                <?php if($lv['sekarang']): ?><i class="gelembung">MULAI</i><?php endif; ?>
                                <?php if($lv['status'] === 'selesai'): ?>
                                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8.5l3.2 3L13 4.5"/></svg>
                                <?php else: ?>
                                    <b><?php echo e($lv['no']); ?></b>
                                <?php endif; ?>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <aside class="jalur-samping">
        <?php
            $aktifPekan = $pekan->where('aktif', true)->count();
            $isiBar = max(8, (int) round($aktifPekan / 7 * 100));
            $sudahHariIni = (bool) ($pekan->last()['aktif'] ?? false);
            $gelar = match (true) {
                $beruntun >= 30 => 'ANAK BANUA',
                $beruntun >= 7 => 'RAJIN BANAR',
                $beruntun >= 3 => 'MAKIN RAJIN',
                $beruntun >= 1 => 'BARU MEMULAI',
                default => 'AYO MULAI',
            };
        ?>
        <div class="streak-kartu">
            <div class="streak-kepala">
                <div>
                    <span class="streak-lencana"><?php echo e($gelar); ?></span>
                    <h2><?php echo e($beruntun); ?> hari beruntun</h2>
                    <p><?php echo e($sudahHariIni ? 'Kamu sudah belajar hari ini. Mantap!' : 'Belajar hari ini agar streak-mu tidak putus!'); ?></p>
                </div>
                <?php if (isset($component)) { $__componentOriginala7c03ef390938c0f9d16c4932385ee9e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gim','data' => ['nama' => 'api','class' => 'streak-api-besar '.e($beruntun === 0 ? 'mati' : '').'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gim'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'api','class' => 'streak-api-besar '.e($beruntun === 0 ? 'mati' : '').'']); ?>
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
            </div>
            <div class="streak-papan">
                <div class="streak-hari">
                    <?php $__currentLoopData = $pekan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['ini' => $h['hariIni']]); ?>"><?php echo e(mb_substr($h['singkat'], 0, 1)); ?></span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="streak-bar">
                    <span style="width: <?php echo e($isiBar); ?>%"></span>
                    <?php if (isset($component)) { $__componentOriginala7c03ef390938c0f9d16c4932385ee9e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala7c03ef390938c0f9d16c4932385ee9e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gim','data' => ['nama' => 'api','style' => 'left: calc('.e($isiBar).'% - 14px)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gim'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'api','style' => 'left: calc('.e($isiBar).'% - 14px)']); ?>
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
                </div>
            </div>
        </div>

        <div class="kartu">
            <div class="kartu-judul">
                <h2>Misi Harian</h2>
                <a class="tautan-besar" href="<?php echo e(route('misi')); ?>">LIHAT SEMUA</a>
            </div>
            <?php echo $__env->make('partials.misi-daftar', ['misi' => $misi, 'rinci' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </aside>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('skrip'); ?>
<script src="<?php echo e(asset('js/misi.js')); ?>"></script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_new\htdocs\Projek_KAMUS\resources\views/dashboard.blade.php ENDPATH**/ ?>