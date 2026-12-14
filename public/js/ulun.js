// Ulun Banjar - fungsi bersama (suara, tandai hafal, pintasan pencarian)
window.Ulun = {
    csrf: document.querySelector('meta[name="csrf-token"]')?.content ?? '',

    dengarkan(teks) {
        if (!('speechSynthesis' in window)) return alert('Peramban tidak mendukung suara.');
        const u = new SpeechSynthesisUtterance(teks);
        u.lang = 'id-ID';
        speechSynthesis.cancel();
        speechSynthesis.speak(u);
    },

    async kirim(url, data) {
        const res = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrf },
            body: JSON.stringify(data),
        });
        if (!res.ok) throw new Error('Permintaan gagal.');
        return res.json();
    },

    async tandaiHafal(tombol) {
        if (tombol.classList.contains('sudah')) return;
        tombol.disabled = true;
        try {
            const data = await this.kirim(document.querySelector('meta[name="url-tandai"]').content, { word_id: Number(tombol.dataset.hafal) });
            tombol.classList.add('sudah');
            tombol.querySelector('span').textContent = tombol.dataset.labelSudah;
            tombol.closest('[data-kartu]')?.classList.add('hafal');
            document.querySelectorAll('[data-jumlah-hafal]').forEach((el) => (el.textContent = data.dipelajari));
            document.querySelectorAll('[data-bar-hafal]').forEach((el) => {
                el.style.width = Math.round((data.dipelajari / Number(el.dataset.barHafal)) * 100) + '%';
            });
        } catch (e) {
            alert('Gagal menyimpan. Coba lagi.');
        } finally {
            tombol.disabled = false;
        }
    },
};

document.addEventListener('click', (e) => {
    const suara = e.target.closest('[data-dengarkan]');
    if (suara) return Ulun.dengarkan(suara.dataset.dengarkan);

    const hafal = e.target.closest('[data-hafal]');
    if (hafal) Ulun.tandaiHafal(hafal);
});

// Tekan "/" untuk langsung menulis di kotak cari
document.addEventListener('keydown', (e) => {
    const cari = document.querySelector('[data-cari]');
    if (cari && e.key === '/' && !['INPUT', 'TEXTAREA'].includes(document.activeElement.tagName)) {
        e.preventDefault();
        cari.focus();
    }
});
