<?php $__env->startSection('judul', 'Terjemah - '.config('app.name')); ?>

<?php $__env->startSection('isi'); ?>
<div class="kepala">
    <div>
        <h1 id="judulHalaman" style="font-size:30px">Penerjemah Indonesia – Banjar</h1>
        <p id="petunjuk">Ketik kalimat berbahasa Indonesia, lalu lihat padanannya dalam bahasa Banjar.</p>
    </div>
    <?php if (isset($component)) { $__componentOriginal3605d19ab4c5ee7092f249ccb0187233 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3605d19ab4c5ee7092f249ccb0187233 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pil-level','data' => ['user' => auth()->user()]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pil-level'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['user' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(auth()->user())]); ?>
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

<div class="penerjemah">
    <div class="kartu penerjemah-utama">
        <div class="motif"></div>
        <div class="baris-atas">
            <span class="alis">Terjemahkan kalimat</span>
            <div class="dialek">
                Dialek
                <div class="segmen" id="dialek">
                    <button type="button" data-dialek="kuala" class="aktif">Banjar Kuala</button>
                    <button type="button" data-dialek="hulu">Banjar Hulu</button>
                </div>
            </div>
        </div>

        <div class="panel-baris">
            <div class="panel">
                <span class="panel-label" id="labelAsal">Bahasa Indonesia</span>
                <textarea id="masukan" maxlength="500" placeholder="Ketik di sini..."></textarea>
                <div class="panel-kaki">
                    <span id="hitung">0 / 500</span>
                    <button type="button" class="tombol kecil samar" id="hapus">Hapus</button>
                </div>
            </div>

            <button type="button" class="tukar" id="tukar" title="Tukar bahasa">↔</button>

            <div class="panel banjar">
                <span class="panel-label" id="labelTujuan">Bahasa Banjar</span>
                <div class="keluaran" id="keluaran"></div>
                <div class="panel-kaki">
                    <span>Hasil terjemahan</span>
                    <div class="aksi">
                        <button type="button" class="tombol kecil" id="dengarkan">Dengarkan</button>
                        <button type="button" class="tombol kecil samar" id="salin">Salin</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="catatan-baris">
            <span>Hasil terjemahan hanyalah bantuan. Kosakata bisa berbeda antar dialek.</span>
            <button type="button" class="tombol" id="terjemahkan">Terjemahkan</button>
        </div>

        <hr class="garis-pisah">
        <h3>Arti per kata</h3>
        <div class="chip-daftar" id="chip">Belum ada terjemahan.</div>
    </div>

    <div class="kolom-kanan">
        <?php echo $__env->make('partials.kata-hari-ini', ['ringkas' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <div class="kartu">
            <div class="kartu-judul"><h2 style="font-size:15px">Riwayat terjemahan</h2></div>
            <div class="riwayat" id="riwayat">
                <?php $__currentLoopData = $riwayat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="riwayat-item">
                        <span class="riwayat-ikon">→</span>
                        <div class="riwayat-teks"><small><?php echo e($r->teks_asal); ?></small><b><?php echo e($r->teks_hasil); ?></b></div>
                        <span class="xp kecil">+<?php echo e($r->xp()); ?> XP</span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <p class="kosong" id="riwayatKosong" <?php if($riwayat->isNotEmpty()): ?> hidden <?php endif; ?> style="padding:12px">Belum ada riwayat.</p>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('skrip'); ?>
<script>
    const $ = (id) => document.getElementById(id);
    let arah = 'id-banjar';
    let dialek = 'kuala';
    const masukan = $('masukan'), keluaran = $('keluaran'), chip = $('chip');
    const KOSONG = 'Belum ada terjemahan.';

    const perbaruiHitung = () => ($('hitung').textContent = masukan.value.length + ' / 500');
    masukan.addEventListener('input', perbaruiHitung);

    document.querySelectorAll('#dialek button').forEach((tombol) => {
        tombol.addEventListener('click', () => {
            document.querySelectorAll('#dialek button').forEach((b) => b.classList.remove('aktif'));
            tombol.classList.add('aktif');
            dialek = tombol.dataset.dialek;
            if (masukan.value.trim()) terjemahkan();
        });
    });

    $('tukar').addEventListener('click', () => {
        const hasil = keluaran.textContent;
        arah = arah === 'id-banjar' ? 'banjar-id' : 'id-banjar';
        const keBanjar = arah === 'id-banjar';
        $('labelAsal').textContent = keBanjar ? 'Bahasa Indonesia' : 'Bahasa Banjar';
        $('labelTujuan').textContent = keBanjar ? 'Bahasa Banjar' : 'Bahasa Indonesia';
        $('judulHalaman').textContent = keBanjar ? 'Penerjemah Indonesia – Banjar' : 'Penerjemah Banjar – Indonesia';
        $('petunjuk').textContent = keBanjar
            ? 'Ketik kalimat berbahasa Indonesia, lalu lihat padanannya dalam bahasa Banjar.'
            : 'Ketik kalimat berbahasa Banjar, lalu lihat artinya dalam bahasa Indonesia.';
        masukan.value = hasil;
        keluaran.textContent = '';
        chip.textContent = KOSONG;
        perbaruiHitung();
        if (hasil.trim()) terjemahkan();
    });

    $('hapus').addEventListener('click', () => {
        masukan.value = '';
        keluaran.textContent = '';
        chip.textContent = KOSONG;
        perbaruiHitung();
        masukan.focus();
    });

    // Kata yang berubah dari kamus diberi warna emas
    function tampilkanHasil(hasil, kata) {
        const beda = new Set(kata.filter((k) => k.arti.toLowerCase() !== k.asal.toLowerCase())
            .flatMap((k) => k.arti.toLowerCase().split(/\s+/)));
        keluaran.replaceChildren();
        hasil.split(/([\p{L}\p{N}]+(?:['’-][\p{L}\p{N}]+)*)/u).forEach((bagian, i) => {
            if (i % 2 && beda.has(bagian.toLowerCase())) {
                const s = document.createElement('span');
                s.className = 'beda';
                s.textContent = bagian;
                keluaran.append(s);
            } else {
                keluaran.append(bagian);
            }
        });
    }

    function tambahRiwayat(asal, hasil) {
        $('riwayatKosong').hidden = true;
        const item = document.createElement('div');
        item.className = 'riwayat-item';
        item.innerHTML = '<span class="riwayat-ikon">→</span><div class="riwayat-teks"><small></small><b></b></div><span class="xp kecil">+5 XP</span>';
        item.querySelector('small').textContent = asal;
        item.querySelector('b').textContent = hasil;
        $('riwayat').prepend(item);
        [...$('riwayat').querySelectorAll('.riwayat-item')].slice(3).forEach((x) => x.remove());
    }

    async function terjemahkan() {
        const teks = masukan.value.trim();
        if (!teks) { masukan.focus(); return; }

        const tombol = $('terjemahkan');
        tombol.disabled = true;
        tombol.textContent = 'Memproses...';

        try {
            const data = await Ulun.kirim(<?php echo \Illuminate\Support\Js::from(route('terjemah.proses'))->toHtml() ?>, { teks, arah, dialek });
            tampilkanHasil(data.hasil, data.kata);

            chip.replaceChildren();
            if (!data.kata.length) chip.textContent = 'Tidak ada kata yang cocok di kamus.';
            data.kata.forEach((k) => {
                const el = document.createElement('div');
                el.className = 'chip-kata' + (k.arti.toLowerCase() !== k.asal.toLowerCase() ? ' beda' : '');
                const kecil = document.createElement('small');
                kecil.textContent = k.asal;
                const tebal = document.createElement('b');
                tebal.textContent = k.arti;
                el.append(kecil, tebal);
                chip.appendChild(el);
            });
            tambahRiwayat(teks, data.hasil);
        } catch (e) {
            keluaran.textContent = 'Terjadi kesalahan. Coba lagi.';
        } finally {
            tombol.disabled = false;
            tombol.textContent = 'Terjemahkan';
        }
    }

    $('terjemahkan').addEventListener('click', terjemahkan);
    masukan.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && (e.ctrlKey || e.metaKey)) terjemahkan();
    });

    $('salin').addEventListener('click', async () => {
        if (!keluaran.textContent) return;
        await navigator.clipboard.writeText(keluaran.textContent);
        $('salin').textContent = 'Tersalin';
        setTimeout(() => ($('salin').textContent = 'Salin'), 1500);
    });

    $('dengarkan').addEventListener('click', () => {
        if (keluaran.textContent) Ulun.dengarkan(keluaran.textContent);
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_new\htdocs\Projek_KAMUS\resources\views/terjemah.blade.php ENDPATH**/ ?>