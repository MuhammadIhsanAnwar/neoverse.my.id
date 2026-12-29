# Neoverse

Portofolio pribadi berbasis Laravel. Konten beranda, CV, daftar proyek, dan informasi kontak dibaca dari database. Beranda juga menyediakan enam mini games interaktif.

## Halaman

- `/` — beranda portofolio.
- `/cv` — halaman CV.
- `/admin` — panel untuk mengubah profil, pendidikan, keahlian, pengalaman, prestasi, kontak, dan proyek.
- `/artisan` — konsol web Artisan untuk menjalankan perintah Laravel.
- `/api/profile` dan `/api/projects` — data portofolio dalam format JSON.

## Konfigurasi

Atur `APP_KEY`, koneksi database, dan PIN panel pada environment hosting:

```dotenv
ADMIN_PANEL_PIN=PIN-ADMIN-YANG-KUAT
ARTISAN_CONSOLE_PIN=PIN-ARTISAN-YANG-KUAT
```

Gunakan PIN yang berbeda dan rahasiakan keduanya. Panel admin dan konsol Artisan hanya dapat digunakan setelah login dengan PIN masing-masing. Panel admin memiliki pembatasan percobaan login.

Folder `public/storage` harus dapat ditulis oleh PHP; foto profil dan gambar proyek yang diunggah disimpan di sana. Setelah menyiapkan database, jalankan migrasi biasa:

```bash
php artisan migrate --force
```

Jangan gunakan `migrate:fresh` pada database hosting karena perintah itu menghapus seluruh tabel.

## Mengelola konten

Di `/admin`, teks pendidikan, pengalaman, dan prestasi menerima satu entri per baris dengan kolom dipisahkan `|`:

- Pendidikan: `jenjang | institusi | periode`
- Pengalaman: `jabatan | organisasi | periode | deskripsi`
- Prestasi: `nama prestasi | penyelenggara | tahun`
- Keahlian: satu nama keahlian per baris

Perubahan disimpan ke tabel relasional dan ditampilkan pada beranda/CV.
