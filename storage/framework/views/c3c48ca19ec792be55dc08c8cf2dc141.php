
<?php $__env->startSection('judul', 'Peringkat - '.config('app.name')); ?>

<?php $__env->startSection('isi'); ?>
<?php use \App\Services\Liga; ?>
<?php
    $info = Liga::PANGKAT[$pangkat];
    $indeks = array_search($pangkat, Liga::URUTAN, true);
    $depan = Liga::berikutnya($pangkat);
    $batas = Liga::bertahan($pangkat);
    $batasDepan = $depan ? Liga::bertahan($depan) : null;

    $hari = intdiv($sisa, 86400);
    $jam = intdiv($sisa % 86400, 3600);
    $menit = intdiv($sisa % 3600, 60);
    $sisaTeks = $hari > 0 ? "{$hari} hari {$jam} jam" : ($jam > 0 ? "{$jam} jam {$menit} menit" : "{$menit} menit");

    $xpSaya = $aku->xp ?? 0;
    $posSaya = $aku->posisi ?? 1;
    $zonaNaik = $depan && $posSaya <= Liga::JUMLAH_NAIK;
    $naikTercapai = $zonaNaik && $xpSaya > 0 && $xpSaya >= $batasDepan;
    $aman = $xpSaya >= $batas;

    $bataNaik = min($papan->count(), Liga::JUMLAH_NAIK);
    $barisTurun = $batas > 0 ? $papan->first(fn ($p) => $p->xp < $batas)?->posisi : null;

    $medali = [1 => ['#f6cf62', '#a8740a'], 2 => ['#d6dce5', '#68707d'], 3 => ['#e3a06a', '#7a3f17']];
?>

<div class="kepala">
    <div>
        <h1>Peringkat</h1>
        <p>Bersaing mingguan dengan sesama pelajar Banjar. Kumpulkan XP, naikkan pangkat ligamu.</p>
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

<div class="liga-tata">
    
    <section class="kartu liga-papan">
        <div class="liga-rak" role="list">
            <?php $__currentLoopData = Liga::URUTAN; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $kode): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="liga-sel <?php echo e($i === $indeks ? 'sekarang' : ($i < $indeks ? 'lewat' : 'kunci')); ?>" role="listitem" title="<?php echo e(Liga::PANGKAT[$kode]['nama']); ?>">
                    <?php if (isset($component)) { $__componentOriginal38419f356f372ef237e08fab91d3990e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal38419f356f372ef237e08fab91d3990e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.lencana-liga','data' => ['pangkat' => $kode,'terkunci' => $i > $indeks]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lencana-liga'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['pangkat' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kode),'terkunci' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($i > $indeks)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal38419f356f372ef237e08fab91d3990e)): ?>
<?php $attributes = $__attributesOriginal38419f356f372ef237e08fab91d3990e; ?>
<?php unset($__attributesOriginal38419f356f372ef237e08fab91d3990e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal38419f356f372ef237e08fab91d3990e)): ?>
<?php $component = $__componentOriginal38419f356f372ef237e08fab91d3990e; ?>
<?php unset($__componentOriginal38419f356f372ef237e08fab91d3990e); ?>
<?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="liga-judul">
            <h2>Liga <?php echo e($info['nama']); ?></h2>
            <?php if($depan): ?>
                <p><?php echo e(Liga::JUMLAH_NAIK); ?> teratas dengan minimal <b><?php echo e($batasDepan); ?> XP</b> akan naik ke Liga <?php echo e(Liga::PANGKAT[$depan]['nama']); ?></p>
            <?php else: ?>
                <p>Puncak liga! Kumpulkan minimal <b><?php echo e($batas); ?> XP</b> tiap pekan untuk bertahan.</p>
            <?php endif; ?>
            <span class="liga-waktu">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                Berakhir dalam <?php echo e($sisaTeks); ?>

            </span>
        </div>

        <ol class="liga-daftar">
            <?php $__currentLoopData = $papan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($depan && $p->posisi === $bataNaik + 1 && $papan->count() > $bataNaik): ?>
                    <li class="liga-sekat naik"><span>▲ Zona naik · <?php echo e(Liga::JUMLAH_NAIK); ?> teratas</span></li>
                <?php endif; ?>
                <?php if($barisTurun && $p->posisi === $barisTurun): ?>
                    <li class="liga-sekat turun"><span>▼ Zona turun · di bawah <?php echo e($batas); ?> XP</span></li>
                <?php endif; ?>
                <li class="liga-baris <?php echo e($p->saya ? 'saya' : ''); ?>">
                    <span class="liga-pos">
                        <?php if(isset($medali[$p->posisi])): ?>
                            <svg viewBox="0 0 28 28" width="30" height="30" aria-label="Peringkat <?php echo e($p->posisi); ?>">
                                <path d="M9 1h4l2 8h-4zM19 1h-4l-2 8h4z" fill="<?php echo e($medali[$p->posisi][1]); ?>" opacity=".7"/>
                                <circle cx="14" cy="17" r="9.5" fill="<?php echo e($medali[$p->posisi][1]); ?>"/>
                                <circle cx="14" cy="17" r="7.6" fill="<?php echo e($medali[$p->posisi][0]); ?>"/>
                                <text x="14" y="21.4" text-anchor="middle" font-size="12" font-weight="800" fill="<?php echo e($medali[$p->posisi][1]); ?>"><?php echo e($p->posisi); ?></text>
                            </svg>
                        <?php else: ?>
                            <?php echo e($p->posisi); ?>

                        <?php endif; ?>
                    </span>
                    <span class="avatar warna-<?php echo e($p->id % 6); ?>"><?php echo e($p->inisial); ?></span>
                    <span class="liga-nama"><?php echo e($p->nama); ?><?php if($p->saya): ?> <em>Kamu</em><?php endif; ?></span>
                    <span class="liga-xp"><?php echo e(number_format($p->xp, 0, ',', '.')); ?> <small>XP</small></span>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ol>

        <?php if($papan->count() < 2): ?>
            <div class="liga-sepi">
                <b>Kamu masih sendirian di grup ini.</b>
                <span>Ajak teman memakai Ulun Banjar. Pemain aktif akan otomatis masuk grup dan bersaing denganmu.</span>
            </div>
        <?php endif; ?>
    </section>

    
    <aside class="liga-sisi">
        <div class="kartu liga-kartu">
            <div class="liga-kartu-kepala">
                <h3>Targetmu pekan ini</h3>
                <span class="liga-cip <?php echo e($aman ? 'aman' : 'bahaya'); ?>"><?php echo e($aman ? 'Aman' : 'Terancam turun'); ?></span>
            </div>

            <?php if($batas > 0): ?>
                <div class="liga-target">
                    <div><span>Bertahan di liga</span><b><?php echo e(min($xpSaya, $batas)); ?>/<?php echo e($batas); ?> XP</b></div>
                    <div class="misi-trek"><span style="width: <?php echo e(min(100, $xpSaya / $batas * 100)); ?>%"></span></div>
                    <small><?php echo e($aman ? 'Kamu sudah aman dari turun pangkat.' : 'Kurang '.($batas - $xpSaya).' XP lagi supaya tidak turun.'); ?></small>
                </div>
            <?php else: ?>
                <p class="liga-catatan">Perunggu adalah liga awal, tidak ada batas turun.</p>
            <?php endif; ?>

            <?php if($depan): ?>
                <div class="liga-target">
                    <div><span>Naik ke <?php echo e(Liga::PANGKAT[$depan]['nama']); ?></span><b><?php echo e(min($xpSaya, $batasDepan)); ?>/<?php echo e($batasDepan); ?> XP</b></div>
                    <div class="misi-trek"><span style="width: <?php echo e(min(100, $xpSaya / $batasDepan * 100)); ?>%"></span></div>
                    <small>
                        Posisimu #<?php echo e($posSaya); ?>.
                        <?php if($naikTercapai): ?> Kamu di jalur naik, pertahankan! <?php elseif(! $zonaNaik): ?> Butuh masuk <?php echo e(Liga::JUMLAH_NAIK); ?> besar. <?php else: ?> Butuh <?php echo e($batasDepan - $xpSaya); ?> XP lagi. <?php endif; ?>
                    </small>
                </div>
            <?php endif; ?>
        </div>

        <div class="kartu liga-kartu">
            <h3>Pekan lalu</h3>
            <?php if($lalu): ?>
                <?php
                    $kata = ['naik' => 'Naik pangkat', 'tetap' => 'Bertahan', 'turun' => 'Turun pangkat'][$lalu->hasil];
                ?>
                <div class="liga-lalu <?php echo e($lalu->hasil); ?>">
                    <?php if (isset($component)) { $__componentOriginal38419f356f372ef237e08fab91d3990e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal38419f356f372ef237e08fab91d3990e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.lencana-liga','data' => ['pangkat' => $lalu->pangkat]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lencana-liga'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['pangkat' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($lalu->pangkat)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal38419f356f372ef237e08fab91d3990e)): ?>
<?php $attributes = $__attributesOriginal38419f356f372ef237e08fab91d3990e; ?>
<?php unset($__attributesOriginal38419f356f372ef237e08fab91d3990e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal38419f356f372ef237e08fab91d3990e)): ?>
<?php $component = $__componentOriginal38419f356f372ef237e08fab91d3990e; ?>
<?php unset($__componentOriginal38419f356f372ef237e08fab91d3990e); ?>
<?php endif; ?>
                    <div>
                        <b><?php echo e($kata); ?></b>
                        <span>Liga <?php echo e(Liga::PANGKAT[$lalu->pangkat]['nama']); ?> · peringkat #<?php echo e($lalu->posisi); ?> · <?php echo e($lalu->xp_akhir); ?> XP</span>
                    </div>
                </div>
            <?php else: ?>
                <p class="liga-catatan">Ini pekan pertamamu di liga. Hasilnya muncul setelah pekan berakhir.</p>
            <?php endif; ?>
        </div>
    </aside>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_new\htdocs\Projek_KAMUS\resources\views/peringkat.blade.php ENDPATH**/ ?>