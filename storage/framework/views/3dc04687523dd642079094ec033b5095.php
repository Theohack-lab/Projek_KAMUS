<?php $__env->startSection('judul', 'Daftar - '.config('app.name')); ?>

<?php $__env->startSection('isi'); ?>
<div class="tab">
    <a href="<?php echo e(route('login')); ?>">Masuk</a>
    <a href="<?php echo e(route('daftar')); ?>" class="aktif">Daftar</a>
</div>

<div class="judul-kartu">
    <h1>Buat akun baru</h1>
    <p>Daftar untuk mulai belajar bahasa Banjar.</p>
</div>

<form method="POST" action="<?php echo e(route('daftar.simpan')); ?>" style="display:flex;flex-direction:column;gap:16px">
    <?php echo csrf_field(); ?>
    <div class="medan">
        <div class="medan-label"><label for="name">Nama lengkap</label></div>
        <div class="isian"><input id="name" name="name" type="text" value="<?php echo e(old('name')); ?>" required autofocus></div>
        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="galat"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="medan">
        <div class="medan-label"><label for="email">Email</label></div>
        <div class="isian"><input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" placeholder="nama@email.com" required></div>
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
        <div class="medan-label"><label for="password">Kata sandi</label></div>
        <div class="isian"><input id="password" name="password" type="password" placeholder="Minimal 8 karakter" required></div>
        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="galat"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="medan">
        <div class="medan-label"><label for="password_confirmation">Ulangi kata sandi</label></div>
        <div class="isian"><input id="password_confirmation" name="password_confirmation" type="password" required></div>
    </div>
    <button class="tombol besar penuh" type="submit">Daftar <span>→</span></button>
</form>

<p class="bawah-kartu">Sudah punya akun? <a href="<?php echo e(route('login')); ?>">Masuk</a></p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.tamu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Projek_KAMUS\resources\views/auth/daftar.blade.php ENDPATH**/ ?>