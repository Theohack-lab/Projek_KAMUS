// Misi harian: ambil hadiah peti dan tampilkan jendela hadiah
(function () {
    function tampilHadiah(koin) {
        const tpl = document.getElementById('tpl-hadiah');
        if (!tpl) return;
        const latar = tpl.content.firstElementChild.cloneNode(true);
        latar.querySelector('[data-jumlah]').textContent = koin;
        const tutup = () => { latar.remove(); document.removeEventListener('keydown', esc); };
        const esc = (e) => { if (e.key === 'Escape') tutup(); };
        latar.addEventListener('click', (e) => { if (e.target === latar || e.target.closest('[data-tutup]')) tutup(); });
        document.addEventListener('keydown', esc);
        document.body.appendChild(latar);
        latar.querySelector('[data-tutup]').focus();
    }

    document.addEventListener('click', async (e) => {
        const peti = e.target.closest('[data-klaim]');
        if (!peti || peti.disabled) return;

        peti.disabled = true;
        try {
            const data = await Ulun.kirim(peti.dataset.klaim, {});
            peti.classList.replace('peti-siap', 'peti-diklaim');
            peti.removeAttribute('data-klaim');
            peti.title = 'Hadiah sudah diambil';
            document.querySelectorAll('[data-saldo-koin]').forEach((el) => {
                el.textContent = Number(data.saldo).toLocaleString('id-ID');
            });
            const ringkas = document.querySelector('.misi-ringkas');
            if (ringkas) {
                const [n, total] = ringkas.textContent.match(/\d+/g).map(Number);
                ringkas.textContent = `${n + 1}/${total} hadiah diambil`;
            }
            tampilHadiah(data.koin);
        } catch (err) {
            peti.disabled = false;
            alert('Gagal mengambil hadiah. Coba lagi.');
        }
    });
})();