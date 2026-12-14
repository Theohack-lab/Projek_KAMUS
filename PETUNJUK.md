# Ulun Banjar - petunjuk menjalankan

Salin isi paket ini ke folder proyek `bahasa-ulun` (timpa file yang sama), lalu:

```bash
php artisan migrate        # tabel baru: words, learned_words, quiz_results, activities + kolom phone
php artisan db:seed        # kosakata awal + akun contoh
php artisan serve          # buka http://localhost:8000
```

Akun contoh: `aulia@example.com` / `password`

Hapus file lama `resources/views/welcome.blade.php` (sudah tidak dipakai).
Pastikan `.env` berisi `APP_LOCALE=id` (dan `APP_NAME="Ulun Banjar"`).

## Halaman
| URL | Isi |
|---|---|
| /masuk, /daftar | Masuk & daftar akun |
| /dashboard | Ringkasan belajar, menu cepat, kata hari ini, aktivitas |
| /kamus | Cari kosakata (filter kategori) |
| /terjemah | Penerjemah Indonesia <-> Banjar berbasis kamus |
| /kuis | Kuis pilihan ganda 10 soal |
| /belajar | Kartu belajar per topik (tandai "sudah hafal") |
| /profil | Profil, edit profil, keluar |

## Catatan
- Kosakata di `database/seeders/WordSeeder.php` adalah data awal; mohon dicek penutur Banjar.
- Kolom `banjar_hulu` masih kosong, jadi dialek Hulu sementara sama dengan Kuala.
- Latar `public/images/sasirangan.svg` hanya pendekatan. Ekspor "Latar sasirangan" dari Figma
  ke `public/images/sasirangan.jpg`, lalu ubah variabel `--sasirangan` di `public/css/ulun.css`.
- Tanpa Vite/Tailwind: CSS dan JS dimuat langsung dari folder `public/`.

## Pembaruan tampilan (desain Figma "Dashboard Kamus Banjar - Redesign")
Salin file paket ini ke proyek (timpa file yang sama), lalu:

```bash
php artisan migrate   # kolom baru teks_asal & teks_hasil di tabel activities (riwayat terjemahan)
```

Ekspor dua gambar dari Figma ke `public/images/`:
- `sasirangan.png`  <- node "Background Sasirangan" (33:122)
- `pasar-terapung.png` <- node "Ilustrasi Pasar Terapung (untuk diekspor)" (42:68)

Tanpa kedua file itu, halaman tetap jalan dengan latar `sasirangan.svg` dan gradasi matahari terbenam sebagai pengganti.

Catatan: XP, level, lencana, dan streak dihitung dari tabel `activities` (lihat `App\Models\User`).
Menu "Peringkat", tombol "Masuk dengan Google", dan "Lupa kata sandi?" belum punya fitur, jadi hanya tampilan.
