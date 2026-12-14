<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('judul', config('app.name')); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/ulun.css')); ?>">
</head>
<body class="masuk-latar">
    <main class="masuk">
        <section class="masuk-kiri">
            <div class="masuk-merek">
                <img class="logo" src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo <?php echo e(config('app.name')); ?>" style="background: none; object-fit: cover;">
                <div><b><?php echo e(config('app.name')); ?></b><small>Kamus &amp; belajar bahasa Banjar</small></div>
            </div>
            <h2 class="judul-besar">Belajar bahasa Banjar, <span>satu kata</span> setiap hari.</h2>
            <p>Kamus, terjemahan, dan kuis interaktif yang dibalut motif sasirangan khas Banjar.</p>
            <div class="fitur"><span>Kamus &amp; terjemah</span><span>Kuis interaktif</span><span>Streak harian</span></div>
            <div class="pratinjau">
                <div class="kartu">
                    <span class="alis">Kata hari ini</span>
                    <span class="kata">Handak</span>
                    <span class="arti-kecil">Mau / ingin</span>
                </div>
                <div class="kartu">
                    <div class="angka"><b>7</b><span>hari berturut-turut</span></div>
                    <div class="titik-hari"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
                </div>
            </div>
        </section>

        <section class="kartu kartu-masuk">
            <?php echo $__env->yieldContent('isi'); ?>
        </section>
    </main>
    <?php echo $__env->yieldPushContent('skrip'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Projek_KAMUS\resources\views/layouts/tamu.blade.php ENDPATH**/ ?>