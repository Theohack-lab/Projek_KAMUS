<?php $__env->startSection('judul', $bagian['judul'].' · Level '.$level.' - '.config('app.name')); ?>

<?php $__env->startSection('isi'); ?>
<div class="kepala">
    <div>
        <h1><?php echo e($bagian['judul']); ?> · Level <?php echo e($level); ?></h1>
        <p>10 soal pilihan ganda dan esai. Lulus dengan minimal <?php echo e($nilaiLulus); ?> jawaban benar.</p>
    </div>
</div>

<div id="area" style="display:contents">
    <div class="kartu kuis-kartu">
        <div class="hasil">
            <h2>Materi level ini</h2>
            <ul class="materi">
                <?php $__currentLoopData = $materi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><span><?php echo e($m['id']); ?></span><b><?php echo e($m['bj']); ?></b></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <div class="kontrol">
                <a class="tombol garis besar" href="<?php echo e(route('dashboard')); ?>">Kembali</a>
                <button type="button" class="tombol besar" id="mulai">Mulai kuis</button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('skrip'); ?>
<script>
    const area = document.getElementById('area');
    const HURUF = ['A', 'B', 'C', 'D'];
    const SOAL = <?php echo \Illuminate\Support\Js::from($soal)->toHtml() ?>;
    const LULUS = <?php echo \Illuminate\Support\Js::from($nilaiLulus)->toHtml() ?>;
    const URL_SIMPAN = <?php echo \Illuminate\Support\Js::from(route('level.selesai', ['bagian' => $slug, 'level' => $level]))->toHtml() ?>;
    const URL_JALUR = <?php echo \Illuminate\Support\Js::from(route('dashboard'))->toHtml() ?>;
    const MASKOT = <?php echo \Illuminate\Support\Js::from(asset('images/maskot'))->toHtml() ?>;
    ['benar', 'salah', 'berpikir', 'selesai'].forEach((n) => (new Image().src = `${MASKOT}/bekantan_${n}.gif`)); // pramuat
    const URL_ULANG = <?php echo \Illuminate\Support\Js::from(route('level', ['bagian' => $slug, 'level' => $level]).'?mulai=1')->toHtml() ?>;
    const IKON_BENAR = '<svg class="i-benar" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8.5l3.2 3L13 4.5"/></svg>';
    const IKON_SALAH = '<svg class="i-salah" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 4l8 8M12 4l-8 8"/></svg>';
    let indeks = 0, skor = 0;

    document.getElementById('mulai').addEventListener('click', tampil);
    <?php if($langsung): ?> tampil(); <?php endif; ?>

    function el(tag, kelas, isi) {
        const e = document.createElement(tag);
        if (kelas) e.className = kelas;
        if (isi !== undefined) e.textContent = isi;
        return e;
    }

    // Abaikan huruf besar, tanda baca, dan spasi ganda saat memeriksa esai
    const rapikan = (t) => t.toLowerCase().replace(/[^\p{L}\p{N}\s]/gu, ' ').replace(/\s+/g, ' ').trim();

    function tampil() {
        const s = SOAL[indeks];
        area.innerHTML = '';

        const progres = el('div', 'kartu progres-kuis');
        progres.innerHTML = `
            <div class="progres-baris"><span>Soal ${indeks + 1} dari ${SOAL.length}</span><span class="skor">Skor <b>${skor}</b></span></div>
            <div class="trek gradasi"><span style="width:${((indeks + 1) / SOAL.length) * 100}%"></span></div>`;
        // Bar bergerak dari posisi soal sebelumnya ke posisi sekarang
        const bar = progres.querySelector('.trek span');
        bar.style.width = `${(indeks / SOAL.length) * 100}%`;
        requestAnimationFrame(() => requestAnimationFrame(() => {
            bar.style.width = `${((indeks + 1) / SOAL.length) * 100}%`;
        }));

        const kartu = el('div', 'kartu kuis-kartu');
        const tanya = el('div');
        tanya.append(el('div', 'soal-label', s.label), el('div', 'soal-kata' + (s.kata.length > 14 ? ' kalimat' : ''), s.kata));

        const umpan = el('div', 'umpan');
        const lanjut = el('button', 'tombol', indeks + 1 === SOAL.length ? 'Lihat hasil →' : 'Lanjut →');
        lanjut.disabled = true;
        lanjut.addEventListener('click', () => { indeks++; indeks < SOAL.length ? tampil() : selesai(); });

        const berhenti = el('a', 'tombol garis', 'Berhenti');
        berhenti.href = URL_JALUR;
        const aksi = el('div', 'kuis-aksi');
        aksi.append(berhenti, lanjut);

        let isi;
        if (s.tipe === 'pg') {
            isi = el('div', 'opsi-grid');
            s.opsi.forEach((teks, i) => {
                const b = el('button', 'opsi' + (teks.length > 26 ? ' panjang' : ''));
                b.type = 'button';
                b.innerHTML = `<span class="huruf">${HURUF[i]}</span><span class="teks"></span>${IKON_BENAR}${IKON_SALAH}`;
                b.querySelector('.teks').textContent = teks;
                b.addEventListener('click', () => {
                    isi.querySelectorAll('button').forEach((x) => (x.disabled = true));
                    isi.children[i].classList.add(i === s.jawaban ? 'benar' : 'salah');
                    isi.children[s.jawaban].classList.add('benar');
                    nilai(i === s.jawaban, s, umpan, lanjut, progres);
                });
                isi.appendChild(b);
            });
        } else {
            isi = el('form', 'esai');
            const input = el('input', 'esai-isi');
            input.type = 'text';
            input.placeholder = 'Ketik jawabanmu di sini';
            input.autocomplete = 'off';
            input.autocapitalize = 'off';
            input.spellcheck = false;
            input.setAttribute('aria-label', 'Jawaban');
            const periksa = el('button', 'tombol', 'Periksa');
            periksa.type = 'submit';
            isi.append(input, periksa);
            isi.addEventListener('submit', (e) => {
                e.preventDefault();
                if (!input.value.trim()) return;
                input.disabled = true;
                periksa.disabled = true;
                const benar = s.jawaban.some((j) => rapikan(j) === rapikan(input.value));
                input.classList.add(benar ? 'benar' : 'salah');
                nilai(benar, s, umpan, lanjut, progres);
            });
            setTimeout(() => input.focus(), 50);
        }

        const maskot = el('img', 'maskot-kuis');
        maskot.src = `${MASKOT}/bekantan_berpikir.gif`;
        maskot.alt = '';
        maskot.draggable = false;
        kartu.append(maskot, tanya, isi, umpan, aksi);
        area.append(progres, kartu);
    }

    function nilai(benar, s, umpan, lanjut, progres) {
        Ulun.reaksi(benar);
        if (benar) skor++;
        progres.querySelector('.skor b').textContent = skor;

        umpan.className = 'umpan ' + (benar ? 'benar' : 'salah');
        umpan.innerHTML = `<span class="umpan-ikon">${benar
            ? '<svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8.5l3.2 3L13 4.5"/></svg>'
            : '<svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M4 4l8 8M12 4l-8 8"/></svg>'}</span><div><p></p></div>`;
        const judul = document.createElement('b');
        judul.textContent = benar ? 'Bujur!' : 'Belum tepat.';
        umpan.querySelector('p').append(judul, benar ? 'Jawabanmu benar.' : 'Jawabannya: ' + s.benar);
        lanjut.disabled = false;
        lanjut.focus();
    }

    async function selesai() {
        const lulus = skor >= LULUS;
        area.innerHTML = `
            <div class="kartu kuis-kartu"><div class="hasil">
                <img class="maskot-kuis" src="${MASKOT}/bekantan_${lulus ? 'selesai' : 'salah'}.gif" alt="">
                <h2>${lulus ? 'Level tuntas!' : 'Belum lulus'}</h2>
                <div class="skor-besar">${skor}/${SOAL.length}</div>
                <p>${lulus ? 'Bujur banar! Levelmu sekarang bertanda centang.' : `Butuh minimal ${LULUS} jawaban benar. Ayo coba lagi.`}</p>
                <div class="kontrol" id="aksi-hasil"></div>
            </div></div>`;
        if (lulus) Ulun.konfeti(60);
        const aksi = document.getElementById('aksi-hasil');
        const tombol = (teks, href, kelas) => { const a = el('a', 'tombol besar ' + kelas, teks); a.href = href; aksi.append(a); return a; };

        try {
            const data = await Ulun.kirim(URL_SIMPAN, { skor });
            if (data.berikutnya) tombol('Level berikutnya →', data.berikutnya, '');
            else if (!lulus) tombol('Coba lagi', URL_ULANG, '');
            tombol('Kembali ke jalur', URL_JALUR, data.berikutnya || !lulus ? 'garis' : '');
        } catch (e) {
            aksi.append(el('p', 'galat', 'Hasil gagal disimpan. Muat ulang halaman lalu coba lagi.'));
            tombol('Kembali ke jalur', URL_JALUR, 'garis');
        }
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Projek_KAMUS\resources\views/level.blade.php ENDPATH**/ ?>