<?php $__env->startSection('judul', 'Profil - '.config('app.name')); ?>

<?php $__env->startSection('isi'); ?>
<div class="kepala">
    <div>
        <h1>Profil saya</h1>
        <p>Informasi pribadi dan akunmu.</p>
    </div>
    <div class="kepala-aksi">
        <a class="tombol emas" href="<?php echo e(route('profil.edit')); ?>">Edit profil</a>
        <form method="POST" action="<?php echo e(route('keluar')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="tombol bahaya">Keluar</button>
        </form>
    </div>
</div>

<?php if(session('status')): ?> <div class="pesan"><?php echo e(session('status')); ?></div> <?php endif; ?>

<div class="kartu profil-kartu">
    <div class="motif"></div>
    <div class="avatar-besar <?php echo e($user->foto ? 'ada-foto' : ''); ?>">
        <?php if($user->foto): ?><img src="<?php echo e($user->urlFoto()); ?>" alt="Foto profil <?php echo e($user->name); ?>"><?php else: ?><?php echo e($user->inisial()); ?><?php endif; ?>
    </div>
    <div class="profil-info">
        <h2><?php echo e($user->name); ?></h2>
        <div class="chips">
            <span class="chip-info"><b>Lv <?php echo e($user->level()); ?></b><span><?php echo e($user->namaLevel()); ?></span></span>
            <span class="chip-info streak"><?php echo e($beruntun); ?> hari berturut-turut</span>
        </div>
        <div class="xp-baris">
            <b><?php echo e(number_format($user->xp(), 0, ',', '.')); ?> / <?php echo e(number_format($user->xpTarget(), 0, ',', '.')); ?> XP</b>
            <small><?php echo e($user->xpSisa() > 0 ? $user->xpSisa().' XP lagi menuju Level '.($user->level() + 1) : 'Level tertinggi tercapai'); ?></small>
        </div>
        <div class="trek"><span style="width: <?php echo e($user->xpPersen()); ?>%"></span></div>
    </div>
</div>

<div class="profil-tengah">
    <div class="kartu">
        <div class="kartu-judul"><h2>Informasi akun</h2><a class="tautan" href="<?php echo e(route('profil.edit')); ?>">Ubah</a></div>
        <div class="info-akun">
            <div class="info-baris"><span class="info-ikon"></span><div><small>Nama lengkap</small><b><?php echo e($user->name); ?></b></div></div>
            <div class="info-baris"><span class="info-ikon"></span><div><small>Email</small><b><?php echo e($user->email); ?></b></div></div>
            <div class="info-baris"><span class="info-ikon"></span><div><small>Nomor telepon</small><b><?php echo e($user->phone ?: '–'); ?></b></div></div>
        </div>
    </div>

    <div class="kolom-profil">
        <div class="statistik tiga">
            <div class="kartu stat"><span>Kata dipelajari</span><b><?php echo e($ringkas['dipelajari']); ?></b><small>dari <?php echo e($ringkas['totalKata']); ?> kata</small></div>
            <div class="kartu stat"><span>Skor kuis</span><b><?php echo e($ringkas['rataKuis']); ?>%</b><small>rata-rata</small></div>
            <div class="kartu stat"><span>Terjemahan</span><b><?php echo e($ringkas['terjemahan']); ?></b><small>kalimat diterjemahkan</small></div>
        </div>
        <div class="kartu">
            <div class="kartu-judul"><h2>Aktivitas belajar</h2><span class="tautan" style="color:var(--emas-tua)">Streak <?php echo e($beruntun); ?> hari</span></div>
            <div class="isi-kartu" style="gap:14px">
                <div class="pekan besar">
                    <?php $__currentLoopData = $pekan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['hari', 'aktif' => $h['aktif'], 'ini' => $h['hariIni']]); ?>">
                            <span class="hari-lingkar"></span><?php echo e($h['penuh']); ?>

                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <p class="hero-sub"><?php echo e($beruntun > 0 ? "Kamu belajar {$beruntun} hari berturut-turut. Pertahankan!" : 'Selesaikan 1 pelajaran hari ini untuk memulai streak.'); ?></p>
            </div>
        </div>
    </div>
</div>

<div class="kartu">
    <div class="kartu-judul">
        <h2>Lencana motif sasirangan</h2>
        <span class="hero-sub"><?php echo e(collect($lencana)->where('terbuka')->count()); ?> dari <?php echo e(count($lencana)); ?> terbuka</span>
    </div>
    <div class="lencana-daftar">
        <?php $__currentLoopData = $lencana; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['lencana', 'terbuka' => $l['terbuka']]); ?>" title="<?php echo e($l['syarat']); ?>">
                <span class="medali"><?php if (isset($component)) { $__componentOriginal8d917d15c7538e1421c51d0f23f3fc09 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8d917d15c7538e1421c51d0f23f3fc09 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['nama' => $l['ikon'] ?? 'medali']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($l['ikon'] ?? 'medali')]); ?>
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
                <b><?php echo e($l['nama']); ?></b>
                <small><?php echo e($l['terbuka'] ? 'Terbuka' : 'Terkunci'); ?></small>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_new\htdocs\Projek_KAMUS\resources\views/profil/show.blade.php ENDPATH**/ ?>