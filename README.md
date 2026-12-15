# Bahasa Ulun

**Web Translate, Kuis dan Kamus Bahasa Banjar**

Bahasa Ulun adalah aplikasi web berbasis Laravel untuk membantu orang memahami dan mempelajari bahasa Banjar (dialek Banjarmasin). Aplikasi ini menggabungkan tiga fitur dalam satu tempat: penerjemah, kamus, dan kuis berpoin.

> Proyek Akhir Mata Kuliah Pemrograman Web
> Program Studi Pendidikan Komputer, FKIP, Universitas Lambung Mangkurat (2026/2027)

---

## Latar Belakang Singkat

- Sekitar 22,7% penduduk Kota Banjarmasin (151.222 dari 667.489 jiwa) bukan lahir di kota ini, menurut hasil Long Form Sensus Penduduk 2020 (BPS, 2023).
- Bahasa Banjar memiliki perbedaan sekitar 82% sampai 98% dengan bahasa-bahasa di sekitarnya (Peta Bahasa, Badan Bahasa).
- Penelitian di Banjarbaru menunjukkan generasi muda Banjar mulai beralih ke sapaan bahasa Indonesia dan bahasa asing (Suryatin, 2020).
- Google Translate belum menyediakan bahasa Banjar (uji coba tim, [tanggal]).

Aplikasi ini dibuat untuk dua kelompok pengguna: **pendatang** yang ingin memahami bahasa Banjar, dan **generasi muda Banjar** yang ingin kembali dekat dengan bahasanya.

## Fitur

| Fitur | Keterangan |
|---|---|
| Penerjemah | Menerjemahkan teks Banjar ↔ Indonesia |
| Kamus | Mencari arti kata dan melihat daftar kosakata |
| Kuis | Latihan soal dengan sistem poin |
| [Fitur lain] | [Tambahkan jika ada, misalnya level, streak, atau papan peringkat] |

## Status Proyek

Dalam pengembangan. Beberapa bug sedang diperbaiki dan aplikasi belum di-hosting.

- [x] Penerjemah
- [x] Database kosakata
- [ ] Perbaikan bug
- [ ] Hosting / rilis publik

## Teknologi yang Digunakan

| Kategori | Teknologi |
|---|---|
| Framework | Laravel [versi] |
| Bahasa | PHP [versi], HTML, CSS, JavaScript |
| Database | [Misal: MySQL] |
| Tools | [Misal: VS Code, GitHub, Figma, Composer] |

## Cara Menjalankan di Komputer

Kebutuhan: PHP, Composer, dan database [MySQL] yang sudah terpasang.

```bash
# 1. Clone repositori
git clone [URL-repositori]
cd [nama-folder]

# 2. Pasang dependensi
composer install

# 3. Salin file pengaturan lalu buat kunci aplikasi
cp .env.example .env
php artisan key:generate

# 4. Atur koneksi database di file .env
# DB_DATABASE=[nama-database]
# DB_USERNAME=[username]
# DB_PASSWORD=[password]

# 5. Buat tabel dan isi data kosakata
php artisan migrate --seed
# (atau import file .sql jika tidak memakai seeder)

# 6. Jalankan aplikasi
php artisan serve
```

Lalu buka `http://localhost:8000` di browser.

## Tim Pengembang

**Kelompok [Nomor/Nama Kelompok]**

| No | Nama | NIM |
|---|---|---|
| 1 | Kristoforus Theo Garardo | 2510131210027 |
| 2 | Muhammad Fadillah | 2510131210029 |
| 3 | Adinda Pasha Abdul Aziz | 2510131110007 |

**Dosen Pengampu:**
- Drs. Harja Santana Purba, M.Kom., Ph.D.
- Novan Alkaf Bahraini Saputra, S.Kom., M.T.

## Sumber Data dan Referensi

- Badan Pusat Statistik (2023). *Statistik Migrasi Provinsi Kalimantan Selatan Hasil Long Form Sensus Penduduk 2020.* https://kalsel.bps.go.id/id/publication/2023/07/14/1b87faf44f46ab63da9e262f/statistik-migrasi-provinsi-kalimantan-selatan-hasil-long-form-sensus-penduduk-2020.html
- Badan Bahasa, Kemendikdasmen. *Peta Bahasa: Bahasa Banjar.* https://petabahasa.kemendikdasmen.go.id/infobahasa.php?idb=105
- Suryatin, E. (2020). Pergeseran penggunaan kata sapaan oleh generasi milenial Banjar di Kota Banjarbaru. *Prasasti: Journal of Linguistics, 5*(1), 39-50. https://jurnal.uns.ac.id/pjl/article/download/39383/27295
- detikInet. *Darurat! Peneliti BRIN Ungkap Bahasa Daerah Indonesia Kian Menyusut.* https://inet.detik.com/science/d-7792342/darurat-peneliti-brin-ungkap-bahasa-daerah-indonesia-kian-menyusut

## Lisensi

[Pilih lisensi, misalnya MIT, atau tulis "Dibuat untuk keperluan tugas perkuliahan".]

---

*Bahasa Ulun, supaya bahasa Banjar tetap hidup dan mudah dipelajari.*
