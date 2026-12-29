# Neoverse

Portofolio pribadi berbasis Laravel. Konten beranda, CV, daftar proyek, dan informasi kontak dibaca dari database. Beranda juga menyediakan enam mini games interaktif.
Tipografi situs memakai Exo 2 dengan judul miring untuk mendekati gaya futuristik logo Neoverse.
Semua halaman menggunakan favicon dari `public/favicon.png`.

## Halaman

- `/` — beranda portofolio.
- `/cv` — halaman CV dengan unduhan PNG, JPG, dan PDF satu halaman A4.
- `/admin` — login dan ringkasan panel admin.
- `/admin/profile`, `/admin/content`, `/admin/contact`, `/admin/projects` — halaman admin terpisah untuk masing-masing jenis data.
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

Setelah login di `/admin`, pilih halaman konten untuk mengelola pendidikan, keahlian, pengalaman, dan prestasi. Teks pendidikan, pengalaman, dan prestasi menerima satu entri per baris dengan kolom dipisahkan `|`:

- Pendidikan: `jenjang | institusi | periode`
- Pengalaman: `organisasi | kegiatan/peran | periode | deskripsi`
- Prestasi: `nama prestasi | penyelenggara | tahun`
- Keahlian: satu nama keahlian per baris

Informasi kontak dikelola di halaman Kontak. Pengalaman pada beranda dikelompokkan berdasarkan nama organisasi, dengan kegiatan/peran ditampilkan di bawahnya. Perubahan disimpan ke tabel relasional dan ditampilkan pada beranda/CV. Beranda menampilkan loader dengan kecepatan jaringan yang dilaporkan browser atau estimasi dari waktu transfer aset situs.
