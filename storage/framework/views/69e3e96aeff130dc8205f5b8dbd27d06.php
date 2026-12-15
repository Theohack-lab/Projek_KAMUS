
<div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['kartu', 'kata-hari', 'ringkas' => ($ringkas ?? false), 'lega' => ! ($ringkas ?? false)]); ?>">
    <div class="motif"></div>
    <?php if($kataHariIni): ?>
        <div class="isi-kartu">
            <div class="jenis-baris">
                <span class="alis">Kata hari ini</span>
                <span class="jenis"><?php echo e(mb_strtolower($kataHariIni->kategori)); ?></span>
            </div>
            <div class="kata-besar"><?php echo e(ucfirst($kataHariIni->banjar_kuala)); ?></div>
            <div class="arti"><b><?php echo e(ucfirst($kataHariIni->indonesia)); ?></b></div>
            <?php if($kataHariIni->contoh_banjar): ?>
                <div class="contoh">
                    <b><?php echo e($kataHariIni->contoh_banjar); ?></b>
                    <small><?php echo e($kataHariIni->contoh_indonesia); ?></small>
                </div>
            <?php endif; ?>
            <div class="aksi">
                <button type="button" class="tombol" data-dengarkan="<?php echo e($kataHariIni->banjar_kuala); ?>">Dengarkan</button>
                <button type="button" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['tombol', 'samar', 'sudah' => $hariIniHafal]); ?>"
                        data-hafal="<?php echo e($kataHariIni->id); ?>" data-label-sudah="Sudah dihafal">
                    <span><?php echo e($hariIniHafal ? 'Sudah dihafal' : 'Simpan ke hafalan'); ?></span>
                </button>
            </div>
        </div>
    <?php else: ?>
        <p class="kosong">Belum ada kata. Jalankan <code>php artisan db:seed</code>.</p>
    <?php endif; ?>
</div>
<?php /**PATH C:\xampp_new\htdocs\Projek_KAMUS\resources\views/partials/kata-hari-ini.blade.php ENDPATH**/ ?>