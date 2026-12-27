# PRD Portal Institusi Akademi Kebidanan Cendekia Medika

## 1. Latar belakang dan tujuan
Portal resmi akademi kebidanan sebagai pusat informasi kampus, kontennya
dikelola admin.

## 2. Pengguna
- Pengunjung: calon mahasiswa, mahasiswa, orang tua, alumni, mitra lahan praktik (rumah sakit, puskesmas, praktik mandiri bidan)
- Editor: mengelola berita dan pengumuman
- Admin: mengelola seluruh konten dan pengguna

## 3. Fitur publik
Beranda (hero slider, sambutan pimpinan, berita, pengumuman, testimoni),
profil (visi-misi), program studi, fasilitas, detail dan pencarian berita,
Kegiatan Pengabdian Masyarakat (daftar, pencarian, detail: kelas ibu hamil,
posyandu, penyuluhan gizi, edukasi ASI, lengkap dengan jadwal dan lokasi),
footer berisi tautan sistem informasi.

## 4. Fitur admin
Login, dashboard, CRUD: hero slider, sambutan, visi-misi, berita, pengumuman,
program studi, fasilitas, testimoni, tautan, pengabdian masyarakat, pengguna.

## 5. Hak akses
Admin: semua modul. Editor: hanya berita dan pengumuman.

## 6. Data
users, posts, pages, study_programs, facilities, hero_slides,
testimonials, site_links, community_services

community_services: judul, slug unik, ringkasan, deskripsi, lokasi,
tanggal_mulai, tanggal_selesai, penanggung_jawab, jumlah_peserta, gambar,
status (draft/published)

## 7. Kebutuhan non-fungsional
Responsif, validasi di server, CSRF, hash password, paginasi, slug unik.

## 8. Teknologi
Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal).
Kode portabel ke PostgreSQL: pakai Eloquent, hindari SQL khusus MySQL.

## 9. Di luar lingkup
PMB online, SIAKAD, pembayaran, rekam medis pasien, konsultasi medis online.

## 10. Kriteria selesai
- Konten yang disimpan admin tampil di halaman publik
- Kegiatan pengabdian berstatus published tampil, draft tidak tampil
- Pencarian pengabdian menemukan kegiatan berdasarkan judul atau lokasi
- Editor ditolak (403) saat membuka manajemen pengguna
- Tampilan rapi pada lebar 360 px dan 1366 px