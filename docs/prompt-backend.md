Tahap 1. Berdasarkan docs/PRD.md, buat migration, model, relasi, factory,
dan seeder, termasuk community_services (minimal 6 data contoh: kelas ibu hamil,
posyandu, penyuluhan gizi ibu hamil, edukasi ASI eksklusif). Semua data contoh
(berita, prodi, fasilitas, testimoni) bertema kebidanan, tanpa data pasien asli.
Prodi contoh: D3 Kebidanan. Fasilitas contoh: laboratorium keterampilan
kebidanan, ruang kelas, perpustakaan, asrama. Ambil akun admin awal dari ADMIN_EMAIL dan ADMIN_PASSWORD di .env.
Buat juga satu akun editor contoh. Kode harus berjalan di MySQL dan PostgreSQL.

Tahap 2. Buat login, logout, dan role admin/editor dengan middleware dan
Policy. Tanpa registrasi publik. Batasi percobaan login. Buat feature test:
editor mendapat 403 pada manajemen pengguna.

Tahap 3. Buat CRUD admin untuk semua modul di PRD sesuai desain, termasuk
Pengabdian Masyarakat, dengan Form Request, paginasi, slug unik, dan pencarian
memakai whereLike. Unggah gambar (jpg/png/webp, maks 2 MB) melalui Storage
dengan disk dari konfigurasi, bukan path tetap. Ganti data contoh di halaman
publik dengan data database.

Tahap 4. Tulis minimal 5 feature test: (1) beranda terbuka, (2) tamu tidak bisa
membuka /admin, (3) editor mendapat 403 pada manajemen pengguna, (4) admin bisa
menambah kegiatan pengabdian, (5) kegiatan draft tidak tampil di publik.
Jalankan php artisan test dan perbaiki yang gagal.