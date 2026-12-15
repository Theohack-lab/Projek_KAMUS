// Animasi & reaksi kuis Ulun Banjar
(function () {
    const MASKOT = document.querySelector('meta[name="url-maskot"]')?.content;

    // Ganti gambar maskot + animasi kartu saat jawaban dinilai
    Ulun.reaksi = function (benar) {
        const kartu = document.querySelector(".kuis-kartu");
        if (!kartu) return;

        kartu.classList.remove("anim-benar", "anim-salah");
        void kartu.offsetWidth; // restart animasi
        kartu.classList.add(benar ? "anim-benar" : "anim-salah");

        const maskot = kartu.querySelector(".maskot-kuis");
        if (maskot && maskot.src) {
            maskot.src = maskot.src.replace(
                /bekantan_[a-z]+\.gif/,
                `bekantan_${benar ? "benar" : "salah"}.gif`,
            );
        }
    };

    // Hujan konfeti
    Ulun.konfeti = function (jumlah = 50) {
        const warna = ["#9e1b3f", "#edb458", "#e8879c", "#ffc800", "#c8793c"];
        const wadah = document.createElement("div");
        wadah.className = "konfeti";

        for (let i = 0; i < jumlah; i++) {
            const k = document.createElement("i");
            k.style.setProperty("--x", Math.random() * 100 + "vw");
            k.style.setProperty("--dx", Math.random() * 160 - 80 + "px");
            k.style.setProperty("--r", Math.random() * 720 - 360 + "deg");
            k.style.setProperty("--d", 1.8 + Math.random() * 1.6 + "s");
            k.style.background = warna[i % warna.length];
            wadah.appendChild(k);
        }

        document.body.appendChild(wadah);
        setTimeout(() => wadah.remove(), 3800);
    };
})();
