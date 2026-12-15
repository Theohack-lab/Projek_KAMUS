<?php
    $pengguna = auth()->user();
    $ikonMenu = [
        'rumah' => '<svg viewBox="0 0 32 32" aria-hidden="true"><rect x="6.5" y="15" width="19" height="13" rx="2" fill="#edb458"/><path d="M2.5 15.5 16 3.5l13.5 12-2.5 2.5L16 8.5 5 18z" fill="#9e1b3f"/><rect x="13" y="19" width="6" height="9" rx="3" fill="#2a0a12"/></svg>',
        'kamus' => '<svg viewBox="0 0 32 32" aria-hidden="true"><rect x="5" y="4" width="22" height="24" rx="3" fill="#9e1b3f"/><rect x="8" y="7" width="16" height="17" rx="2" fill="#fbf3e6"/><path d="M11 12h10M11 16h10M11 20h6" stroke="#edb458" stroke-width="2.2" stroke-linecap="round"/><rect x="5" y="25" width="22" height="3" rx="1.5" fill="#6d1129"/></svg>',
        'terjemah' => '<svg viewBox="0 0 32 32" aria-hidden="true"><rect x="2" y="4" width="18" height="14" rx="4" fill="#e8879c"/><path d="M6 17v6l6-6z" fill="#e8879c"/><rect x="12" y="13" width="18" height="14" rx="4" fill="#edb458"/><path d="M26 26v4.5l-6-4.5z" fill="#edb458"/><path d="M6.5 11h8M11.5 8l3 3-3 3" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M26 20h-8M21 17l-3 3 3 3" fill="none" stroke="#2a0a12" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'peringkat' => '<svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 3 5 7v8c0 7 5 11 11 14 6-3 11-7 11-14V7z" fill="#edb458"/><path d="M16 3 5 7v8c0 7 5 11 11 14z" fill="#f6cd85"/><path d="M16 10.5l1.9 3.9 4.3.6-3.1 3 .7 4.3-3.8-2.1-3.8 2.1.7-4.3-3.1-3 4.3-.6z" fill="#9e1b3f"/></svg>',
        'misi' => '<svg viewBox="0 0 32 32" aria-hidden="true"><rect x="4" y="14" width="24" height="14" rx="3" fill="#9e1b3f"/><path d="M4 17v-3a9 9 0 0 1 9-9h6a9 9 0 0 1 9 9v3z" fill="#edb458"/><rect x="4" y="15" width="24" height="3" fill="#6d1129"/><rect x="13" y="14" width="6" height="8" rx="2" fill="#edb458"/><circle cx="16" cy="18.5" r="1.3" fill="#2a0a12"/></svg>',
        'toko' => '<svg viewBox="0 0 32 32" aria-hidden="true"><rect x="5" y="13" width="22" height="15" rx="2" fill="#edb458"/><rect x="13" y="18" width="6" height="10" rx="1" fill="#2a0a12"/><rect x="7" y="17" width="4.5" height="5" rx="1" fill="#fbf3e6"/><rect x="20.5" y="17" width="4.5" height="5" rx="1" fill="#fbf3e6"/><path d="M4 5h24l2.5 8.5H1.5z" fill="#9e1b3f"/><path d="M10 5 8.5 13.5M16 5v8.5M22 5l1.5 8.5" stroke="#fbf3e6" stroke-width="2.2"/></svg>',
    ];

    // [ikon, nama, rute (null = belum ada halamannya), pola rute untuk status aktif]
    $menu = [
        ['rumah', 'Belajar', 'dashboard', ['dashboard', 'level']],
        ['kamus', 'Kamus', 'kamus', 'kamus'],
        ['terjemah', 'Terjemah', 'terjemah', 'terjemah'],
        ['peringkat', 'Peringkat', 'peringkat', 'peringkat'],
        ['misi', 'Misi', 'misi', 'misi'],
        ['toko', 'Toko', 'toko', 'toko'],
    ];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="url-tandai" content="<?php echo e(route('belajar.tandai')); ?>">
    <title><?php echo $__env->yieldContent('judul', config('app.name')); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/ulun.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/animasi.css')); ?>">
    <link rel="icon" href="<?php echo e(asset('images/logo.png')); ?>">

    <style>
        .sisi .nav { gap: 4px; }
        .sisi .nav-item { gap: 14px; padding: 8px 12px; border: 2px solid transparent; }
        .sisi .nav-nama { font-size: 13px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
        .sisi .nav-ikon { width: 36px; height: 36px; flex-shrink: 0; border: 0; border-radius: 0; display: grid; place-items: center; }
        .sisi .nav-ikon svg { width: 36px; height: 36px; display: block; }
        .sisi .nav-item.aktif { background: rgba(237, 180, 88, .2); border-color: #b97f14; color: #9e1b3f; }
        .sisi .nav-item.nonaktif .nav-ikon svg { opacity: .75; filter: saturate(.75); }
        .sisi .nav-item.nonaktif .nav-nama { opacity: .65; }
        .sisi .logo-gambar { width: 44px; height: 44px; border-radius: 12px; flex-shrink: 0; display: block; }
    </style>
</head>
<body>
<div class="tata">
    <aside class="sisi kartu">
        <a class="merek" href="<?php echo e(route('dashboard')); ?>">
            <img class="logo-gambar" src="<?php echo e(asset('images/logo.png')); ?>" alt="<?php echo e(config('app.name')); ?>">
            <span class="merek-teks"><b><?php echo e(config('app.name')); ?></b><small>Belajar bahasa Banjar</small></span>
        </a>

        <nav class="nav">
            <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$kunci, $nama, $rute, $pola]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($rute): ?>
                    <a href="<?php echo e(route($rute)); ?>" class="nav-item <?php echo e(request()->routeIs($pola) ? 'aktif' : ''); ?>">
                        <span class="nav-ikon"><?php echo $ikonMenu[$kunci]; ?></span>
                        <span class="nav-nama"><?php echo e($nama); ?></span>
                    </a>
                <?php else: ?>
                    <span class="nav-item nonaktif" aria-disabled="true" title="Segera hadir">
                        <span class="nav-ikon"><?php echo $ikonMenu[$kunci]; ?></span>
                        <span class="nav-nama"><?php echo e($nama); ?></span>
                    </span>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>

        <div class="pasar">
            <div class="pasar-gambar"></div>
            <div class="pasar-ket"><b>Waja sampai kaputing</b><small>Teguh sampai akhir</small></div>
        </div>

        <a class="pengguna" href="<?php echo e(route('profil')); ?>" title="Profil saya">
            <span class="avatar <?php echo e($pengguna->foto ? 'ada-foto' : ''); ?>"><?php if($pengguna->foto): ?><img src="<?php echo e($pengguna->urlFoto()); ?>" alt=""><?php else: ?><?php echo e($pengguna->inisial()); ?><?php endif; ?></span>
            <span class="pengguna-teks">
                <b><?php echo e($pengguna->name); ?></b>
                <small>Lv <?php echo e($pengguna->level()); ?> · <?php echo e($pengguna->namaLevel()); ?></small>
            </span>
        </a>
    </aside>

    <main class="utama">
        <?php echo $__env->yieldContent('isi'); ?>
    </main>
</div>

<script src="<?php echo e(asset('js/ulun.js')); ?>"></script>
<script src="<?php echo e(asset('js/animasi.js')); ?>"></script>
<?php echo $__env->yieldPushContent('skrip'); ?>
</body>
</html>
<?php /**PATH C:\xampp_new\htdocs\Projek_KAMUS\resources\views/layouts/app.blade.php ENDPATH**/ ?>