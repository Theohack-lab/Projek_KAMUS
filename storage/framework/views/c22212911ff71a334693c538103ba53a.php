<?php $__env->startSection('judul', 'Masuk - '.config('app.name')); ?>

<?php $__env->startSection('isi'); ?>
<div class="tab">
    <a href="<?php echo e(route('login')); ?>" class="aktif">Masuk</a>
    <a href="<?php echo e(route('daftar')); ?>">Daftar</a>
</div>

<div class="judul-kartu">
    <h1>Salamat datang kembali</h1>
    <p>Masuk untuk melanjutkan streak belajarmu.</p>
</div>

<form method="POST" action="<?php echo e(route('masuk')); ?>" style="display:flex;flex-direction:column;gap:20px">
    <?php echo csrf_field(); ?>
    <div class="medan">
        <div class="medan-label"><label for="email">Email</label></div>
        <div class="isian"><input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" placeholder="nama@email.com" required autofocus></div>
        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="galat"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="medan">
        <div class="medan-label"><label for="password">Kata sandi</label><a href="#" onclick="return false">Lupa kata sandi?</a></div>
        <div class="isian">
            <input id="password" name="password" type="password" placeholder="Masukkan kata sandi" required>
            <button type="button" id="tampil">Tampil</button>
        </div>
        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="galat"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <label class="ingat"><input type="checkbox" name="ingat" value="1"> Ingat saya di perangkat ini</label>

    <button class="tombol besar penuh" type="submit">Masuk <span>→</span></button>
</form>

<div class="pemisah">atau</div>
<div class="tombol-google" aria-disabled="true" title="Segera hadir"><i>G</i> Masuk dengan Google</div>

<p class="bawah-kartu">Belum punya akun? <a href="<?php echo e(route('daftar')); ?>">Daftar sekarang</a></p>
<p class="syarat">Dengan masuk ke <?php echo e(config('app.name')); ?>, kamu menyetujui Ketentuan dan Kebijakan Privasi kami.</p>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('skrip'); ?>
<script>
    const sandi = document.getElementById('password');
    const tombol = document.getElementById('tampil');
    tombol.addEventListener('click', () => {
        const buka = sandi.type === 'password';
        sandi.type = buka ? 'text' : 'password';
        tombol.textContent = buka ? 'Sembunyi' : 'Tampil';
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.tamu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Projek_KAMUS\resources\views/auth/masuk.blade.php ENDPATH**/ ?>