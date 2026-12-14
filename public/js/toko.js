// Toko: beli item, pakai ramuan, tab, jendela hadiah peti
(function () {
    const akar = document.querySelector('[data-toko]');
    if (!akar) return;

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    let saldo = Number(akar.dataset.saldo);
    let sibuk = false;

    async function kirim(url, data) {
        const res = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify(data ?? {}),
        });
        const json = await res.json().catch(() => ({}));
        if (!res.ok) throw new Error(json.pesan || 'Terjadi kesalahan. Coba lagi.');
        return json;
    }

    // ---------- Tampilan ----------
    function terapkan(data) {
        saldo = data.saldo;
        document.querySelectorAll('[data-saldo-koin]').forEach((e) => (e.textContent = saldo.toLocaleString('id-ID')));
        Kopi.set(data.status);
    }

    function segarkan() {
        const st = Kopi.ambil();

        document.querySelectorAll('[data-beli]').forEach((b) => {
            const kopiPenuh = (b.dataset.tipe === 'kopi' || b.dataset.tipe === 'kopi_penuh') && st.kopi >= st.maks;
            const kurang = saldo < Number(b.dataset.harga);
            b.disabled = sibuk || kopiPenuh || kurang;
            b.querySelector('span').textContent = kopiPenuh ? 'Kopi penuh' : kurang ? 'Koin kurang' : 'Beli';
        });

        const pakai = document.querySelector('[data-pakai-ramuan]');
        const aktif = st.ramuan_sisa > 0;
        pakai.disabled = sibuk || aktif || st.ramuan < 1;
        pakai.querySelector('span').textContent = aktif ? 'Sedang aktif' : 'Pakai ramuan';

        const ket = document.querySelector('[data-ramuan-status]');
        ket.textContent = aktif ? 'XP ×2 aktif! Sisa waktu ' + waktu(st.ramuan_sisa) + '.' : 'XP ×2 selama 5 menit setelah dipakai.';
        ket.classList.toggle('aktif', aktif);

        document.querySelector('[data-kopi-info]').hidden = st.detik === null;
    }

    const waktu = (s) => String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0');

    function toast(teks, galat) {
        const t = document.querySelector('[data-toast]');
        t.textContent = teks;
        t.classList.toggle('galat', !!galat);
        t.hidden = false;
        clearTimeout(t._w);
        t._w = setTimeout(() => (t.hidden = true), 3200);
    }

    function jendelaPeti(hadiah, nama) {
        const gudang = akar.querySelector(`[data-gudang] [data-ikon="${hadiah.jenis === 'koin' ? 'koin' : hadiah.jenis}"]`);
        const teks = { koin: [`+${hadiah.jumlah} koin`, 'Koin sudah masuk ke dompetmu.'], kopi: [`+${hadiah.jumlah} kopi`, 'Kopi energi bertambah.'], ramuan: [`+${hadiah.jumlah} ramuan`, 'Ramuan Dobel XP masuk ke tasmu.'] }[hadiah.jenis];

        const latar = document.createElement('div');
        latar.className = 'hadiah-latar';
        latar.setAttribute('role', 'dialog');
        latar.setAttribute('aria-modal', 'true');
        latar.innerHTML = '<div class="hadiah"><span class="alis">Isi ' + nama + '</span><div class="hadiah-ikon"></div><h2></h2><p></p><button type="button" class="tombol besar">Ambil</button></div>';
        latar.querySelector('.hadiah-ikon').append(gudang.firstElementChild.cloneNode(true));
        latar.querySelector('h2').textContent = teks[0];
        latar.querySelector('p').textContent = teks[1];

        const tutup = () => { latar.remove(); document.removeEventListener('keydown', esc); };
        const esc = (e) => { if (e.key === 'Escape') tutup(); };
        latar.addEventListener('click', (e) => { if (e.target === latar || e.target.closest('button')) tutup(); });
        document.addEventListener('keydown', esc);
        document.body.appendChild(latar);
        latar.querySelector('button').focus();
    }

    // ---------- Aksi ----------
    document.addEventListener('click', async (e) => {
        const beli = e.target.closest('[data-beli]');
        const pakai = e.target.closest('[data-pakai-ramuan]');
        const tab = e.target.closest('[data-tab]');

        if (tab) {
            document.querySelectorAll('[data-tab]').forEach((t) => t.classList.toggle('aktif', t === tab));
            document.querySelectorAll('.produk').forEach((p) => {
                p.hidden = tab.dataset.tab !== 'semua' && p.dataset.kategori !== tab.dataset.tab;
            });
            return;
        }

        if ((!beli && !pakai) || sibuk) return;
        if ((beli || pakai).disabled) return;

        sibuk = true;
        segarkan();
        try {
            if (beli) {
                const data = await kirim(akar.dataset.urlBeli, { item: beli.dataset.beli });
                terapkan(data);
                if (data.hadiah) jendelaPeti(data.hadiah, data.nama);
                else toast('Berhasil membeli ' + data.nama + '!');
            } else {
                terapkan(await kirim(akar.dataset.urlRamuan));
                toast('Ramuan diminum! XP ×2 aktif selama 5 menit.');
            }
        } catch (err) {
            toast(err.message, true);
        } finally {
            sibuk = false;
            segarkan();
        }
    });

    document.addEventListener('kopi:berubah', segarkan);
    segarkan();
})();