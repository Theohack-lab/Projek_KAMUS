// Misi harian: ambil hadiah peti dan tampilkan jendela hadiah
(function () {
    const format = (n) => Number(n).toLocaleString("id-ID");

    function tampilHadiah(koin, pemicu) {
        const isi =
            document.getElementById("tpl-hadiah")?.content.firstElementChild;
        if (!isi) return;

        const latar = isi.cloneNode(true);
        const jumlah = latar.querySelector("[data-jumlah]");
        if (jumlah) jumlah.textContent = format(koin);

        function tutup() {
            latar.remove();
            document.removeEventListener("keydown", esc);
            pemicu?.focus?.(); // fokus kembali ke peti agar pengguna keyboard tidak "tersesat"
        }
        function esc(e) {
            if (e.key === "Escape") tutup();
        }

        latar.addEventListener("click", (e) => {
            if (e.target === latar || e.target.closest("[data-tutup]")) tutup();
        });
        document.addEventListener("keydown", esc);
        document.body.appendChild(latar);
        latar.querySelector("[data-tutup]")?.focus();
    }

    document.addEventListener("click", async (e) => {
        const peti = e.target.closest("[data-klaim]");
        if (!peti || peti.disabled) return;

        peti.disabled = true;

        // 1) Kirim permintaan ke server. Hanya kegagalan di tahap ini yang dianggap "gagal klaim".
        let data;
        try {
            data = await Ulun.kirim(peti.dataset.klaim, {});
        } catch (err) {
            peti.disabled = false;
            alert("Gagal mengambil hadiah. Coba lagi.");
            return;
        }

        // 2) Hadiah sudah tercatat di server, jadi sisanya hanya memperbarui tampilan.
        peti.classList.replace("peti-siap", "peti-diklaim");
        peti.removeAttribute("data-klaim");
        peti.title = "Hadiah sudah diambil";

        const saldo = Number(data.saldo);
        document.querySelectorAll("[data-saldo-koin]").forEach((el) => {
            if (typeof Ulun.hitung === "function")
                Ulun.hitung(el, saldo); // angka naik pelan-pelan
            else el.textContent = format(saldo);
        });

        const ringkas = document.querySelector(".misi-ringkas");
        const angka = ringkas?.textContent.match(/\d+/g)?.map(Number);
        if (angka && angka.length >= 2) {
            ringkas.textContent = `${angka[0] + 1}/${angka[1]} hadiah diambil`;
        }

        Ulun.konfeti?.(50);
        tampilHadiah(data.koin, peti);
    });
})();
