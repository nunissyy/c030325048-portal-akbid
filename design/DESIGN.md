---
name: "Cendekia Medika Design System"
description: "Sistem desain resmi, modern, bersih, dan ramah untuk portal web Akademi Kebidanan Cendekia Medika."
source_project: "Portal Akademi Kebidanan Cendekia (Stitch ID: 3800965617419123315)"
---

# Sistem Desain — Portal Akademi Kebidanan Cendekia Medika

## 1. Gambaran Umum

Sistem desain **Cendekia Medika** dirancang untuk menghadirkan nuansa institusi pendidikan kesehatan yang resmi, modern, bersih, dan ramah bagi calon mahasiswa, mahasiswi aktif, orang tua, alumni, serta mitra layanan kesehatan (rumah sakit, puskesmas, dan praktik mandiri bidan).

Pendekatan **Corporate / Modern Editorial** memadukan tipografi serif berwibawa (**Charis SIL**) pada judul utama dengan sans-serif humanis (**Lato**) pada teks isi, navigasi, dan tabel data, dibingkai oleh palet botani yang tenang dan hangat.

- **Proyek sumber Stitch**: [Portal Akademi Kebidanan Cendekia](https://stitch.google.com/projects/3800965617419123315) (`3800965617419123315`)
- **Konfigurasi token Tailwind**: [tailwind.config.js](tailwind.config.js)

---

## 2. Warna (Colors)

Palet warna berakar pada identitas **Sage** (`#547A63`) sebagai warna utama institusi untuk bilah navigasi, sidebar admin, tombol aksi utama, dan footer dengan teks putih (`#FFFFFF`). **Cream** (`#F8F8F3`) menjadi latar dasar halaman yang nyaman dibaca, diselingi **Soft Pink** (`#F8EFF0`) untuk ritme antarbagian. **Green** (`#8EAD91`) berperan sebagai aksen dan ikon, sedangkan **Dusty Pink** (`#E8B9C3`) dipakai untuk sorotan dan label kategori. Seluruh teks isi menggunakan **Ink** (`#24302A`) demi keterbacaan tinggi.

### Token YAML
colors:
  sage: "#547A63"
  green: "#8EAD91"
  dusty-pink: "#E8B9C3"
  soft-pink: "#F8EFF0"
  cream: "#F8F8F3"
  ink: "#24302A"
  primary: "#547A63"
  on-primary: "#FFFFFF"
  primary-hover: "#416650"
  primary-container: "#E6F4EB"
  on-primary-container: "#121E18"
  secondary: "#8EAD91"
  on-secondary: "#121E18"
  tertiary: "#E8B9C3"
  on-tertiary: "#24302A"
  surface: "#F8F8F3"
  surface-alt: "#F8EFF0"
  surface-card: "#FFFFFF"
  surface-subtle: "#ECF3EB"
  on-surface: "#24302A"
  on-surface-muted: "#54615A"
  outline: "#BCCAC1"
  outline-variant: "#D8E6DD"
  success: "#294E3A"
  on-success: "#FFFFFF"
  warning: "#8C5A00"
  on-warning: "#FFFFFF"
  error: "#BA1A1A"
  on-error: "#FFFFFF"

### Panduan Penggunaan Warna

| Kelompok | Token | Hex | Peran / Penggunaan |
| :--- | :--- | :--- | :--- |
| Merek | `sage` / `primary` | `#547A63` | Navbar publik, sidebar admin, footer, tombol utama, badge angka |
| Merek | `primary-hover` | `#416650` | Status hover/aktif pada tombol utama dan menu navigasi |
| Merek | `primary-container` | `#E6F4EB` | Latar badge status *Terbit*, hover tombol sekunder, baris terpilih |
| Merek | `on-primary` | `#FFFFFF` | Teks dan ikon di atas latar `primary` |
| Merek | `on-primary-container` | `#121E18` | Teks di atas `primary-container` |
| Aksen | `green` / `secondary` | `#8EAD91` | Ikon penanda, aksen pendukung, indikator KPI |
| Aksen | `dusty-pink` / `tertiary` | `#E8B9C3` | Badge kategori/sorotan, tombol CTA di navbar, garis aksen footer |
| Aksen | `on-tertiary` | `#24302A` | Teks dan ikon di atas `tertiary` |
| Permukaan | `cream` / `surface` | `#F8F8F3` | Latar dasar halaman publik dan area kerja admin |
| Permukaan | `soft-pink` / `surface-alt` | `#F8EFF0` | Bagian selang-seling beranda, header halaman daftar, latar login |
| Permukaan | `surface-card` | `#FFFFFF` | Kartu konten, header admin, formulir, tabel |
| Permukaan | `surface-subtle` | `#ECF3EB` | Header tabel, latar tombol ikon, wadah ikon KPI |
| Teks | `ink` / `on-surface` | `#24302A` | Teks utama dan overlay gelap hero (`bg-ink/60`) |
| Teks | `on-surface-muted` | `#54615A` | Subjudul, metadata tanggal, placeholder input, teks bantu |
| Garis Tepi | `outline` | `#BCCAC1` | Garis tepi input, select, checkbox |
| Garis Tepi | `outline-variant` | `#D8E6DD` | Garis tepi kartu, pembatas baris tabel, divider bagian |
| Status | `success` | `#294E3A` | Tautan kembali/aksi halus dan status sukses |
| Status | `warning` | `#8C5A00` | Peringatan (teks putih `on-warning: #FFFFFF`) |
| Status | `error` | `#BA1A1A` | Pesan validasi galat dan tombol destruktif (hapus) |

---

## 3. Tipografi (Typography)

Sistem tipografi memadukan:
- **Charis SIL** (`700`) untuk tajuk utama agar terasa akademis dan tepercaya.
- **Lato** (`400`, `700`) untuk teks isi, navigasi, label, kartu, dan antarmuka tabel.
- **Spline Sans Mono** (`500`) untuk kode referensi, alamat surel teknis, label sistem, dan angka tabular.
- **Material Symbols Outlined** untuk ikon antarmuka (ukuran `1em`, `line-height: 1`).

> [!NOTE]
> Pada [tailwind.config.js](tailwind.config.js) hasil ekspor Stitch, fallback untuk `font-display` dan `font-headline` tertulis `['"Charis SIL"', 'sans-serif']`. Saat implementasi nanti, disarankan mengganti fallback ke `'serif'` agar tampilan cadangan tetap selaras secara editorial bila Google Fonts gagal dimuat.

### Skala Tipografi YAML

typography:
  display-lg:
    fontFamily: "Charis SIL"
    fontSize: 48px
    fontWeight: 700
    lineHeight: 56px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Charis SIL"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Charis SIL"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Charis SIL"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: 0px
  headline-md:
    fontFamily: "Charis SIL"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Charis SIL"
    fontSize: 22px
    fontWeight: 700
    lineHeight: 30px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Lato"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: 0px
  title-md:
    fontFamily: "Lato"
    fontSize: 16px
    fontWeight: 700
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Lato"
    fontSize: 18px
    fontWeight: 400
    lineHeight: 28px
    letterSpacing: 0px
  body-md:
    fontFamily: "Lato"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Lato"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Lato"
    fontSize: 15px
    fontWeight: 700
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Lato"
    fontSize: 13px
    fontWeight: 700
    lineHeight: 18px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Lato"
    fontSize: 12px
    fontWeight: 700
    lineHeight: 16px
    letterSpacing: 0.3px
  mono-sm:
    fontFamily: "Spline Sans Mono"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```


## 4. Jarak, Tata Letak, Bentuk & Gerak

### Tata Letak
- **Portal Publik**: memakai kontainer **Fixed-Max-Width Grid** (`max-w-7xl` / `1240px`, hero `max-w-6xl`), padding horizontal `px-gutter-xl` (`32px`), grid 12 kolom dengan gutter `24px`. Bagian penuh (*full-bleed sections*) bergantian antara `cream` (`#F8F8F3`) dan `soft-pink` (`#F8EFF0`).
- **Tinggi Navbar Publik**: `h-20` (`80px`), lengket di atas (`sticky top-0 z-50 bg-primary text-on-primary shadow-sm`).
- **Tinggi Hero Slider**: `min-h-[520px]` dengan overlay `bg-ink/60`.
- **Panel Admin**: sidebar kiri tetap `w-[260px]` (`bg-primary text-on-primary min-h-screen`), dipasangkan dengan area kerja utama `flex-1 min-w-0` dan top bar putih berborder bawah `outline-variant`.
- **Responsivitas Target PRD**: wajib rapi di lebar `360 px` (perlu drawer/toggle menu mobile pada navbar & sidebar responsif saat implementasi) hingga `1366 px`.

### Token Jarak (Spacing)

spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section-sm: 48px
  section-lg: 72px
  page-margin: 32px

### Elevasi & Kedalaman
- Hierarki utama dibangun dari perbedaan lapisan permukaan (*tonal layers*) dan garis tepi tipis `outline-variant` (`#D8E6DD`).
- Bayangan lembut berwarna sage gelap beropasitas rendah (`0 8px 24px -6px rgba(36, 48, 42, 0.08)`) digunakan selektif pada kartu interaktif saat hover, modal, dan navbar lengket.

### Sudut Membulat (Shapes)

rounded:
  sm: 6px
  DEFAULT: 10px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px

### Gerak & Mikro-interaksi (Motion)


motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 300ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 180ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)

Animasi hanya mengubah `opacity`, `transform`, dan warna tanpa memicu tata letak ulang, serta menghormati preferensi `prefers-reduced-motion`.

## 5. Gaya Bahasa & Strategi Konten

- **Nada suara**: resmi, hangat, informatif, dan mudah dipahami dalam **Bahasa Indonesia baku**.
- **Kapitalisasi**: *Title Case* untuk nama institusi, menu navigasi, dan label tombol; *Sentence case* untuk judul berita, paragraf, dan deskripsi program.
- **Label aksi**: kata kerja jelas dan spesifik (mis. `Jelajahi Program Studi`, `Lihat Detail`, `Simpan Berita`, `Tambah Kegiatan`).
- **Format tanggal & angka**: format tanggal Indonesia (`26 Desember 2026` / ringkas `18 Des 2026`) serta `tabular-nums` untuk statistik, jumlah peserta, dan kolom tabel.

---

## 6. Komponen

Seluruh lembar referensi komponen HTML tersimpan di folder `components/` dengan penanda `<!-- COMPONENT: nama -->`.

| Komponen | Berkas | Varian | Ciri Utama / Kelas Tailwind |
| :--- | :--- | :--- | :--- |
| **Badge** | [badge.html](components/badge.html) | `badge-status`, `badge-success`, `badge-numeric`, `badge-dot` | `rounded-full px-3 py-1 label-sm`; sorotan memakai `bg-tertiary text-on-tertiary`, terbit memakai `bg-primary-container text-on-primary-container`, angka memakai `bg-primary text-on-primary tabular-nums` |
| **Button** | [button.html](components/button.html) | `button-primary`, `button-primary-disabled`, `button-secondary`, `button-tertiary`, `button-destructive`, `button-icon`, `button-with-icon` | `rounded px-gutter-lg py-3 label-lg`; fokus `focus-visible:ring-2`; tombol ikon `w-10 h-10 bg-surface-subtle` wajib `aria-label` |
| **Card** | [card.html](components/card.html) | `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2` | `bg-surface-card border border-outline-variant rounded-md shadow-sm`; varian interaktif menambah `hover:border-primary hover:shadow-md` |
| **Input Field** | [input-field.html](components/input-field.html) | `input-field-text`, `input-field-error`, `input-field-icon` | `rounded border border-outline bg-surface-card px-gutter-md py-2.5`; error memakai `border-error text-error` + `role="alert"`; ikon di posisi `left-3` dengan `pl-10` |
| **Table** | [table.html](components/table.html) | `table-standard`, `table-interactive`, `table-selectable` | Header `bg-surface-subtle border-b border-outline-variant`; baris dipisah `divide-y divide-outline-variant`; hover `hover:bg-surface`; baris terpilih `bg-primary-container/40` |
| **Typography** | [typography.html](components/typography.html) | `typography-display`, `typography-body`, `typography-label` | `font-display text-display-lg text-balance`, `font-body text-body-md max-w-prose text-pretty`, `font-label text-label-md text-on-surface-muted` |

### Pola Shell Bersama
- **Header Publik**: sticky `bg-primary` (`80px`), logo lingkaran `health_and_safety` + judul institusi di kiri, 5 menu utama (`Beranda`, `Program Studi`, `Berita`, `Pengabdian`, `Fasilitas`) di tengah, serta `Login Admin` dan tombol aksen `tertiary` di kanan.
- **Footer Publik**: `bg-primary text-on-primary`, grid 3 kolom (`Identitas Kampus` 5 col, `Layanan Akademik` 3 col dengan garis aksen `bg-tertiary`, `Hubungi Kami` 4 col + ikon media sosial), diikuti baris hak cipta berborder `border-on-primary/20`.
- **Sidebar Admin**: `w-[260px]` `bg-primary`, brand header di atas, menu navigasi ikon + teks dengan indikator aktif `bg-primary-hover`, serta profil pengguna (inisial `rounded-full bg-tertiary`) dan tautan keluar di bagian bawah.

---

## 7. Daftar Halaman, HTML & Tangkapan Layar

Seluruh 9 layar dari proyek Stitch telah disimpan dalam format HTML beserta tangkapan layar resolusi penuh (lebar `1280px`).

| # | Halaman | Kelompok | HTML | Tangkapan Layar | Ukuran Layar |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | Beranda | Publik | [Beranda.html](screens/beranda/Beranda.html) | [beranda.png](screenshots/beranda.png) | 1280 × 4688 |
| 2 | Daftar Berita | Publik | [DaftarBerita.html](screens/daftar-berita/DaftarBerita.html) | [daftar-berita.png](screenshots/daftar-berita.png) | 1280 × 2122 |
| 3 | Detail Berita | Publik | [DetailBerita.html](screens/detail-berita/DetailBerita.html) | [detail-berita.png](screenshots/detail-berita.png) | 1280 × 1867 |
| 4 | Daftar Pengabdian Masyarakat | Publik | [DaftarPengabdian.html](screens/daftar-pengabdian/DaftarPengabdian.html) | [daftar-pengabdian.png](screenshots/daftar-pengabdian.png) | 1280 × 1630 |
| 5 | Detail Pengabdian Masyarakat | Publik | [DetailPengabdian.html](screens/detail-pengabdian/DetailPengabdian.html) | [detail-pengabdian.png](screenshots/detail-pengabdian.png) | 1280 × 1681 |
| 6 | Login Admin | Admin | [LoginAdmin.html](screens/login-admin/LoginAdmin.html) | [login-admin.png](screenshots/login-admin.png) | 1280 × 1024 |
| 7 | Dashboard Admin | Admin | [DashboardAdmin.html](screens/dashboard-admin/DashboardAdmin.html) | [dashboard-admin.png](screenshots/dashboard-admin.png) | 1280 × 1024 |
| 8 | Kelola Berita | Admin | [KelolaBerita.html](screens/kelola-berita/KelolaBerita.html) | [kelola-berita.png](screenshots/kelola-berita.png) | 1280 × 1024 |
| 9 | Kelola Pengabdian Masyarakat | Admin | [KelolaPengabdian.html](screens/kelola-pengabdian/KelolaPengabdian.html) | [kelola-pengabdian.png](screenshots/kelola-pengabdian.png) | 1280 × 1024 |

### Aset Gambar (`design/images/`)

Agar setiap berkas HTML dapat dibuka secara lokal tanpa gambar rusak, 8 aset foto proyek Stitch juga disimpan di `design/images/`:
`director_portrait.jpg`, `hero_community_service.jpg`, `hero_lab_practice.jpg`, `hero_midwifery_students.jpg`, `lab_obstetri.jpg`, `library_campus.jpg`, `news_yudisium.jpg`, dan `pengabdian_posyandu.jpg`.

---

## 8. Catatan Keselarasan dengan PRD (`docs/PRD.md`)

Catatan berikut dipakai sebagai acuan ketika nanti mulai mengimplementasikan kode Laravel (belum ada kode Laravel yang dibuat pada tahap ini):

- **Modul yang sudah ada desain layarnya di Stitch**: Beranda, Daftar & Detail Berita, Daftar & Detail Pengabdian Masyarakat, Login Admin, Dashboard Admin, Kelola Berita, serta Kelola Pengabdian Masyarakat.
- **Modul di PRD yang perlu mengikuti pola desain ini saat implementasi**: halaman publik Profil (Visi-Misi), pencarian di daftar Berita & Pengabdian, serta CRUD admin untuk Hero Slider, Sambutan, Visi-Misi, Pengumuman, Program Studi, Fasilitas, Testimoni, Tautan Footer, dan Pengguna (dengan pembatasan akses 403 untuk peran Editor).
- **Di luar lingkup PRD**: tombol `Info PMB 2027` pada mockup navbar dapat diarahkan ke informasi statis Program Studi/pengumuman, bukan sistem PMB online.
- **Tanggung jawab responsif**: desain Stitch saat ini berfokus pada desktop (`1280px`); saat implementasi Tailwind/Alpine.js wajib ditambahkan navigasi responsif agar rapi pada lebar `360px` dan `1366px`.
