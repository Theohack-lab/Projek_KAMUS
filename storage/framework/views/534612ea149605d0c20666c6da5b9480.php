<?php $__env->startSection('judul', 'Edit Profil - '.config('app.name')); ?>

<?php $__env->startSection('isi'); ?>
<div class="kepala">
    <div>
        <h1>Edit profil</h1>
        <p>Perbarui nama dan nomor telepon kamu.</p>
    </div>
</div>

<form class="kartu kartu-form" method="POST" action="<?php echo e(route('profil.update')); ?>" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <div class="medan">
        <div class="medan-label"><span>Foto profil</span></div>
        <div class="foto-unggah">
            <div class="avatar-besar foto-pratinjau <?php echo e($user->foto ? 'ada-foto' : ''); ?>" id="fotoPratinjau">
                <?php if($user->foto): ?><img src="<?php echo e($user->urlFoto()); ?>" alt=""><?php else: ?><span><?php echo e($user->inisial()); ?></span><?php endif; ?>
            </div>
            <div class="foto-aksi">
                <label class="tombol garis kecil" for="foto">Pilih foto</label>
                <input id="foto" name="foto" type="file" accept="image/png,image/jpeg,image/webp" hidden>
                <?php if($user->foto): ?>
                    <label class="foto-hapus"><input type="checkbox" name="hapus_foto" value="1"> Hapus foto</label>
                <?php endif; ?>
                <small>JPG, PNG, atau WebP. Maksimal 2 MB.</small>
            </div>
        </div>
        <?php $__errorArgs = ['foto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="galat"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="medan">
        <div class="medan-label"><label for="name">Nama lengkap</label></div>
        <div class="isian"><input id="name" name="name" type="text" value="<?php echo e(old('name', $user->name)); ?>" required></div>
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
        <div class="isian"><input id="email" type="email" value="<?php echo e($user->email); ?>" disabled></div>
    </div>
    <div class="medan">
        <div class="medan-label"><label for="phone">Nomor telepon</label></div>
        <div class="isian"><input id="phone" name="phone" type="text" value="<?php echo e(old('phone', $user->phone)); ?>"></div>
        <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="galat"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="aksi">
        <button class="tombol" type="submit">Simpan</button>
        <a class="tombol garis" href="<?php echo e(route('profil')); ?>">Batal</a>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('skrip'); ?>
<script>
document.getElementById('foto').addEventListener('change', function () {
    const berkas = this.files[0];
    if (!berkas) return;
    if (berkas.size > 2 * 1024 * 1024) {
        alert('Ukuran foto maksimal 2 MB.');
        this.value = '';
        return;
    }
    const kotak = document.getElementById('fotoPratinjau');
    kotak.classList.add('ada-foto');
    kotak.innerHTML = '';
    const gambar = new Image();
    gambar.alt = '';
    gambar.src = URL.createObjectURL(berkas);
    kotak.appendChild(gambar);
    const hapus = document.querySelector('input[name="hapus_foto"]');
    if (hapus) hapus.checked = false;
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_new\htdocs\Projek_KAMUS\resources\views/profil/edit.blade.php ENDPATH**/ ?>