# Catatan Prompt dan Kendala

Proyek: Portal Akademi Kebidanan Cendekia Medika (Project 12)
Modul khusus: Kegiatan Pengabdian Masyarakat (`community_services`)


## Langkah 4 - Desain di Google Stitch

- Alat dan model: Google Stitch, OpenCode (DeepSeek)
- Prompt:

Buat desain WEBSITE untuk layar DESKTOP (bukan aplikasi mobile).
Rancang antarmuka web portal Akademi Kebidanan Cendekia Medika, akademi kebidanan, bahasa Indonesia.
Gaya: resmi, modern, bersih, ramah. Palet warna:
- Sage #547A63: warna utama (navbar, tombol, footer), teks putih di atasnya
- Green #8EAD91: aksen dan ikon
- Dusty pink #E8B9C3: sorotan dan label
- Soft pink #F8EFF0: latar bagian selang-seling
- Cream #F8F8F3: latar halaman
Teks isi memakai warna gelap #24302A supaya mudah dibaca.
Pengunjung: calon mahasiswa, mahasiswa, orang tua, alumni, dan mitra.
Tampilkan suasana akademi kebidanan: mahasiswi bidan, praktik laboratorium,
dan kegiatan pengabdian.
Halaman desktop: (1) Beranda: navbar, hero slider, sambutan pimpinan, berita,
pengumuman, pengabdian masyarakat terbaru, program studi, fasilitas,
testimoni, footer tautan sistem informasi; (2) Daftar dan detail berita;
(3) Daftar dan detail pengabdian masyarakat; (4) Login admin;
(5) Dashboard admin dengan sidebar; (6) Tabel dan form kelola berita;
(7) Tabel dan form kelola pengabdian masyarakat.
Gunakan komponen dan tipografi yang konsisten di semua halaman.

## Langkah 6 - MCP Stitch di Antigravity IDE

- Prompt:

Dari proyek Stitch portal-institusi, simpan HTML dan tangkapan layar setiap
halaman ke folder design/. Buat design/DESIGN.md berisi warna, font, jarak,
dan komponen. Jangan membuat kode Laravel dulu.

- Hasil: Berhasil
- Kendala: menu MCP tidak langsung ditemukan. API key dipasang lewat plugin Stitch, tab Accounts.

## Langkah 8 - Frontend

- Alat dan model: OpenCode, DeepSeek
- Prompt:

Baca AGENTS.md, docs/PRD.md, dan folder design/.
Tugas: bangun FRONTEND halaman publik saja.
- Layout Blade dengan komponen navbar, footer, card berita, dan judul bagian
- Halaman: beranda, profil, program studi, fasilitas, daftar dan detail
  berita, daftar dan detail pengabdian masyarakat
- Tailwind CSS dan Alpine.js (hero slider, menu mobile) melalui Vite, bukan CDN
- Ikuti design/DESIGN.md
- Responsif: rapi di lebar 360 px dan 1366 px, menu jadi hamburger di HP,
  kartu dan tabel menyesuaikan tanpa geser ke samping pada halaman
- Isi contoh sewajarnya akademi kebidanan
- Nama kampus: Akademi Kebidanan Cendekia Medika. Di footer tulis
  "Proyek UAS, data contoh"
- Data contoh disiapkan di controller; belum ada migration
Tampilkan rencana dulu. Setelah disetujui, kerjakan, jalankan npm run build,
dan periksa semua route.

- Hasil: halaman publik berjalan di localhost:8000.
- Perubahan setelahnya: teks footer "Proyek UAS, data contoh" sudah dihapus.

## Langkah 9 - Backend

### Tahap 1: database

Tahap 1. Berdasarkan docs/PRD.md, buat migration, model, relasi, factory,
dan seeder, termasuk community_services (minimal 6 data contoh: kelas ibu hamil,
posyandu, penyuluhan gizi ibu hamil, edukasi ASI eksklusif). Semua data contoh
(berita, prodi, fasilitas, testimoni) bertema kebidanan, tanpa data pasien asli.
Prodi contoh: D3 Kebidanan. Fasilitas contoh: laboratorium keterampilan
kebidanan, ruang kelas, perpustakaan, asrama. Ambil akun admin awal dari
ADMIN_EMAIL dan ADMIN_PASSWORD di .env.
Buat juga satu akun editor contoh. Kode harus berjalan di MySQL dan PostgreSQL.

Hasil: `php artisan test`, `migrate:fresh --seed` di MySQL berhasil.

### Tahap 2: login dan role

Tahap 2. Buat login, logout, dan role admin/editor dengan middleware dan
Policy. Tanpa registrasi publik. Batasi percobaan login. Buat feature test:
editor mendapat 403 pada manajemen pengguna.

Hasil: editor hanya melihat menu yang diizinkan. Uji 403 di `/admin/pengguna`: berhasil

### Tahap 3: CRUD admin

Tahap 3. Buat CRUD admin untuk semua modul di PRD sesuai desain, termasuk
Pengabdian Masyarakat, dengan Form Request, paginasi, slug unik, dan pencarian
memakai whereLike. Unggah gambar (jpg/png/webp, maks 2 MB) melalui Storage
dengan disk dari konfigurasi, bukan path tetap. Ganti data contoh di halaman
publik dengan data database.

Hasil: berhasil
Kendala: koneksi terputus (ECONNRESET), dilanjutkan di sesi yang sama.

### Tahap 4: feature test

Tahap 4. Tulis minimal 5 feature test: (1) beranda terbuka, (2) tamu tidak bisa
membuka /admin, (3) editor mendapat 403 pada manajemen pengguna, (4) admin bisa
menambah kegiatan pengabdian, (5) kegiatan draft tidak tampil di publik.
Jalankan php artisan test dan perbaiki yang gagal.

Hasil: Berhasil

## Kendala dan solusi

| Kendala | Penyebab | Solusi |
|---|---|---|
| `npm.ps1 cannot be loaded` | PowerShell memblokir skrip | Pakai Command Prompt atau `npm.cmd` |
| `create-project` paket tidak ditemukan | Nama paket salah | `composer create-project laravel/laravel:^13.0 nama-folder` |
| `vendor/autoload.php` tidak ada | Dependensi belum terpasang | `composer install` |
| `MissingAppKeyException` | APP_KEY kosong | `php artisan key:generate` |
| `Cannot redeclare fasilitas()` (kesalahan agen) | Method ditulis dua kali | Method duplikat dihapus |
| `ECONNRESET` di OpenCode | Koneksi terputus | Lanjutkan tahap di sesi yang sama |
| Class `PortableVisibilityConverter` tidak ada | Paket S3 belum terpasang | `composer require league/flysystem-aws-s3-v3` |
| Access key tidak terbaca | Pengaturan `.env` atau server lama | Periksa `.env`, mulai ulang server |
| TLS handshake failure ke Storage | Path style belum aktif | `AWS_USE_PATH_STYLE_ENDPOINT=true` dan nama bucket yang benar |
| `could not translate host name` | Host database tidak dikenali | Cek host Session pooler dan jaringan, mulai ulang server |
| `no password supplied` | `DB_PASSWORD` tidak terbaca | Isi password database di `.env` |
| GET tidak didukung pada halaman pengabdian | Alamat simpan dibuka langsung | Buka kembali `/admin/pengabdian` |
| `remote origin already exists` | Remote lama masih ada | `git remote set-url origin URL` |