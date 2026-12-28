<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Data contoh berita dan pengumuman bertema kebidanan tanpa data pasien asli.
     */
    public function run(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        $editor = User::where('role', User::ROLE_EDITOR)->first();
        $penulisBerita = $admin ?? $editor;
        $penulisPengumuman = $editor ?? $admin;

        $berita = [
            [
                'slug' => 'yudisium-angkatan-xviii-112-lulusan-siap-mengabdi',
                'judul' => 'Yudisium Angkatan XVIII: 112 Lulusan Siap Mengabdi di Layanan Kesehatan',
                'kategori' => 'Akademik',
                'ringkasan' => 'Sebanyak 112 mahasiswi D3 Kebidanan resmi menyandang gelar Ahli Madya Kebidanan dengan kelulusan uji kompetensi 98,4%.',
                'isi' => implode("\n\n", [
                    'Akademi Kebidanan Cendekia Medika resmi menggelar Rapat Senat Terbuka dalam rangka Yudisium Angkatan XVIII Tahun Akademik 2025/2026. Sebanyak 112 mahasiswi Diploma III Kebidanan dinyatakan lulus dan berhak menyandang gelar Ahli Madya Kebidanan (A.Md.Keb).',
                    'Wakil Direktur Bidang Akademik menyampaikan bahwa tingkat kelulusan Uji Kompetensi Mahasiswa mencapai 98,4% pada gelombang pertama. Capaian ini mencerminkan efektivitas pendampingan praktik laboratorium serta simulasi OSCE.',
                    'Sebanyak 38 lulusan telah menerima surat penempatan kerja dari rumah sakit mitra, klinik bersalin, dan puskesmas di wilayah sekitar.',
                ]),
                'gambar' => 'news_yudisium.jpg',
                'gambar_alt' => 'Suasana yudisium lulusan Akademi Kebidanan Cendekia Medika',
                'gambar_keterangan' => 'Para lulusan Angkatan XVIII berfoto bersama usai prosesi yudisium.',
                'kutipan_teks' => 'Profesi bidan adalah panggilan kemanusiaan. Jagalah ketelitian klinis, kerendahan hati, dan kehangatan komunikasi setiap kali mendampingi ibu dan bayi.',
                'kutipan_sumber' => 'Dr. Hj. Siti Aminah, S.Si.T., M.Keb., Direktur Akbid Cendekia Medika',
                'published_at' => '2026-12-22 09:00:00',
            ],
            [
                'slug' => 'workshop-kegawatdaruratan-maternal-bersama-rumah-sakit-mitra',
                'judul' => 'Workshop Kegawatdaruratan Maternal Bersama Rumah Sakit Mitra',
                'kategori' => 'Kemitraan',
                'ringkasan' => 'Pelatihan intensif penanganan persalinan risiko tinggi bagi mahasiswi tingkat akhir sebelum praktik klinik.',
                'isi' => implode("\n\n", [
                    'Akademi Kebidanan Cendekia Medika bersama rumah sakit mitra menyelenggarakan workshop kegawatdaruratan maternal selama dua hari di ruang simulasi kampus. Kegiatan ini diikuti 64 mahasiswi semester V yang sebentar lagi memasuki praktik klinik.',
                    'Materi mencakup deteksi dini preeklamsia, penanganan perdarahan pascasalin, resusitasi bayi baru lahir, serta komunikasi efektif dalam tim rujukan.',
                    'Peserta melakukan simulasi kasus secara bergiliran dengan evaluasi langsung dari instruktur klinik.',
                ]),
                'gambar' => 'hero_lab_practice.jpg',
                'gambar_alt' => 'Workshop simulasi kegawatdaruratan maternal',
                'gambar_keterangan' => 'Mahasiswi tingkat akhir berlatih penanganan perdarahan pascasalin menggunakan manekin.',
                'kutipan_teks' => 'Latihan berulang di ruang simulasi membuat mahasiswi lebih tenang dan terampil ketika menghadapi kasus nyata di lapangan.',
                'kutipan_sumber' => 'Bdn. Rina Kusumawati, M.Keb., Ketua Program Studi Kebidanan',
                'published_at' => '2026-12-15 09:00:00',
            ],
            [
                'slug' => 'penambahan-6-unit-manekin-simulasi-persalinan-berbasis-sensor',
                'judul' => 'Penambahan 6 Unit Manekin Simulasi Persalinan Berbasis Sensor',
                'kategori' => 'Akademik',
                'ringkasan' => 'Laboratorium keterampilan kebidanan kini dilengkapi perangkat umpan balik digital untuk evaluasi OSCE.',
                'isi' => implode("\n\n", [
                    'Laboratorium Keterampilan Kebidanan Akademi Kebidanan Cendekia Medika menerima penambahan enam unit manekin simulasi persalinan berbasis sensor. Perangkat ini memberikan umpan balik langsung mengenai posisi tangan, tekanan, dan tahapan persalinan.',
                    'Dosen kebidanan dapat memantau hasil latihan setiap mahasiswi melalui aplikasi penilaian, sehingga evaluasi keterampilan klinis menjadi lebih objektif dan terukur.',
                    'Penambahan alat ini diharapkan semakin mendukung kesiapan mahasiswi dalam menghadapi ujian OSCE dan praktik klinik di lahan mitra.',
                ]),
                'gambar' => 'lab_obstetri.jpg',
                'gambar_alt' => 'Pembaruan alat Laboratorium Keterampilan Kebidanan',
                'gambar_keterangan' => 'Laboratorium Keterampilan Kebidanan setelah penambahan manekin simulasi terbaru.',
                'kutipan_teks' => null,
                'kutipan_sumber' => null,
                'published_at' => '2026-12-10 09:00:00',
            ],
            [
                'slug' => 'tim-karya-tulis-ilmiah-raih-juara-ii-nasional',
                'judul' => 'Tim Karya Tulis Ilmiah Raih Juara II Nasional',
                'kategori' => 'Kemahasiswaan',
                'ringkasan' => 'Inovasi media edukasi laktasi berbasis kartu bergambar berhasil memikat dewan juri.',
                'isi' => implode("\n\n", [
                    'Tim karya tulis ilmiah Akademi Kebidanan Cendekia Medika meraih Juara II pada ajang lomba karya tulis ilmiah mahasiswa kesehatan tingkat nasional. Tim terdiri atas tiga mahasiswi semester IV yang mengangkat tema edukasi laktasi bagi ibu muda.',
                    'Karya mereka berupa kartu bergambar interaktif yang memuat langkah menyusui, tanda bayi cukup ASI, dan cara mengatasi puting lecet.',
                    'Media ini telah diuji coba di posyandu desa binaan dan mendapat respons positif dari ibu menyusui.',
                ]),
                'gambar' => 'hero_midwifery_students.jpg',
                'gambar_alt' => 'Mahasiswi berprestasi tingkat nasional',
                'gambar_keterangan' => 'Tim karya tulis ilmiah saat mengikuti presentasi akhir di ajang nasional.',
                'kutipan_teks' => null,
                'kutipan_sumber' => null,
                'published_at' => '2026-12-04 09:00:00',
            ],
            [
                'slug' => 'perpustakaan-digital-terhubung-basis-data-jurnal-kebidanan',
                'judul' => 'Perpustakaan Digital Kini Terhubung ke Basis Data Jurnal Kebidanan',
                'kategori' => 'Akademik',
                'ringkasan' => 'Mahasiswi dan dosen dapat mengakses ribuan referensi ilmiah secara luring maupun daring.',
                'isi' => implode("\n\n", [
                    'Perpustakaan Akademi Kebidanan Cendekia Medika kini terhubung dengan basis data jurnal kebidanan dan kesehatan nasional maupun internasional.',
                    'Koleksi cetak juga terus diperbarui dengan penambahan buku ajar asuhan kebidanan, manajemen pelayanan kesehatan reproduksi, serta panduan praktik klinis terbaru.',
                    'Pustakawan menyediakan sesi literasi informasi setiap awal semester untuk membantu mahasiswi menyusun tugas dan penelitian akhir.',
                ]),
                'gambar' => 'library_campus.jpg',
                'gambar_alt' => 'Akses jurnal kesehatan di perpustakaan',
                'gambar_keterangan' => 'Ruang baca Perpustakaan Akademi Kebidanan Cendekia Medika.',
                'kutipan_teks' => null,
                'kutipan_sumber' => null,
                'published_at' => '2026-11-27 09:00:00',
            ],
            [
                'slug' => 'dinas-kesehatan-apresiasi-program-desa-binaan-bebas-stunting',
                'judul' => 'Dinas Kesehatan Apresiasi Program Desa Binaan Bebas Stunting',
                'kategori' => 'Kemitraan',
                'ringkasan' => 'Kolaborasi tiga tahun di Kecamatan Ngemplak menurunkan angka risiko gizi kurang hingga 42%.',
                'isi' => implode("\n\n", [
                    'Dinas Kesehatan Kabupaten memberikan apresiasi kepada Akademi Kebidanan Cendekia Medika atas konsistensi program desa binaan bebas stunting di Kecamatan Ngemplak.',
                    'Selama tiga tahun pelaksanaan, tercatat penurunan angka risiko gizi kurang pada balita sebesar 42%. Kegiatan meliputi penimbangan rutin, konseling gizi ibu hamil, serta demonstrasi pengolahan makanan pendamping ASI berbahan lokal.',
                    'Akademi akan memperluas pendampingan ke dua desa baru pada tahun akademik berikutnya bersama pemerintah kecamatan.',
                ]),
                'gambar' => 'pengabdian_posyandu.jpg',
                'gambar_alt' => 'Penghargaan kampus peduli gizi',
                'gambar_keterangan' => 'Kader posyandu bersama mahasiswi melakukan penimbangan dan pencatatan tumbuh kembang balita.',
                'kutipan_teks' => null,
                'kutipan_sumber' => null,
                'published_at' => '2026-11-19 09:00:00',
            ],
            [
                'slug' => 'kuota-beasiswa-prestasi-yayasan-cendekia-medika-2027-dibuka',
                'judul' => 'Kuota Beasiswa Prestasi Yayasan Cendekia Medika Tahun 2027 Dibuka',
                'kategori' => 'Beasiswa & PMB',
                'ringkasan' => 'Tersedia potongan biaya pengembangan pendidikan hingga 50% bagi pendaftar jalur rapor.',
                'isi' => implode("\n\n", [
                    'Yayasan Cendekia Medika membuka kuota beasiswa prestasi bagi calon mahasiswi baru Program Studi Diploma III Kebidanan tahun akademik 2027/2028.',
                    'Beasiswa diberikan dalam bentuk potongan biaya pengembangan pendidikan hingga 50% bagi pendaftar jalur prestasi berdasarkan nilai rapor, prestasi akademik, atau prestasi nonakademik.',
                    'Informasi persyaratan lengkap dapat ditanyakan kepada panitia penerimaan mahasiswa baru di kampus pada hari dan jam kerja.',
                ]),
                'gambar' => 'hero_community_service.jpg',
                'gambar_alt' => 'Pembukaan beasiswa yayasan 2027',
                'gambar_keterangan' => 'Kegiatan sosialisasi beasiswa dan penerimaan mahasiswa baru di lingkungan kampus.',
                'kutipan_teks' => null,
                'kutipan_sumber' => null,
                'published_at' => '2026-11-12 09:00:00',
            ],
            [
                'slug' => 'kelas-ibu-hamil-hadir-di-14-desa-binaan',
                'judul' => 'Kelas Ibu Hamil Hadir di 14 Desa Binaan Sepanjang Tahun 2026',
                'kategori' => 'Kemahasiswaan',
                'ringkasan' => 'Lebih dari 400 ibu hamil mengikuti edukasi kehamilan, senam hamil, dan pemeriksaan rutin bersama mahasiswi.',
                'isi' => implode("\n\n", [
                    'Sepanjang tahun 2026, Akademi Kebidanan Cendekia Medika menyelenggarakan kelas ibu hamil di 14 desa binaan. Kegiatan ini diikuti lebih dari 400 ibu hamil.',
                    'Setiap kelas didampingi dosen pembimbing, mahasiswi semester V, dan bidan desa. Peserta memperoleh edukasi tanda bahaya kehamilan, gizi seimbang, senam hamil, dan persiapan persalinan.',
                    'Program ini akan dilanjutkan pada tahun berikutnya dengan penambahan materi perawatan bayi baru lahir dan dukungan menyusui.',
                ]),
                'gambar' => 'hero_community_service.jpg',
                'gambar_alt' => 'Kelas ibu hamil di desa binaan',
                'gambar_keterangan' => 'Mahasiswi mendampingi pemeriksaan kehamilan dalam kegiatan kelas ibu hamil di balai desa.',
                'kutipan_teks' => null,
                'kutipan_sumber' => null,
                'published_at' => '2026-11-05 09:00:00',
            ],
        ];

        $pengumuman = [
            [
                'slug' => 'pengumuman-seleksi-jalur-prestasi-beasiswa-gelombang-i',
                'judul' => 'Seleksi Jalur Prestasi & Beasiswa Gelombang I',
                'kategori' => 'PMB 2027',
                'ringkasan' => 'Pendaftaran daring dibuka 4 Januari 2027 sampai 28 Februari 2027.',
                'isi' => implode("\n\n", [
                    'Pendaftaran mahasiswi baru Program Studi Diploma III Kebidanan jalur prestasi dan beasiswa Gelombang I dibuka mulai 4 Januari 2027 sampai 28 Februari 2027.',
                    'Calon mahasiswi dapat menyiapkan berkas nilai rapor, sertifikat prestasi, dan dokumen identitas. Informasi lengkap disampaikan melalui panitia penerimaan mahasiswa baru di kampus.',
                ]),
                'gambar' => 'hero_midwifery_students.jpg',
                'gambar_alt' => 'Sosialisasi penerimaan mahasiswi baru',
                'gambar_keterangan' => 'Sosialisasi penerimaan mahasiswi baru di lingkungan kampus.',
                'kutipan_teks' => null,
                'kutipan_sumber' => null,
                'published_at' => '2026-12-24 08:00:00',
            ],
            [
                'slug' => 'pengumuman-pengisian-krs-semester-genap-2026-2027',
                'judul' => 'Pengisian KRS Semester Genap 2026/2027',
                'kategori' => 'Akademik',
                'ringkasan' => 'Perwalian wajib melalui SIAKAD sebelum 10 Januari 2027.',
                'isi' => implode("\n\n", [
                    'Seluruh mahasiswi diwajibkan mengisi Kartu Rencana Studi (KRS) Semester Genap 2026/2027 melalui SIAKAD bersama dosen pembimbing akademik.',
                    'Pengisian KRS dibuka sampai 10 Januari 2027. Mahasiswi yang belum melakukan perwalian diminta menghubungi program studi masing-masing.',
                ]),
                'gambar' => 'library_campus.jpg',
                'gambar_alt' => 'Pengisian KRS di perpustakaan kampus',
                'gambar_keterangan' => 'Mahasiswi mengakses layanan akademik di perpustakaan kampus.',
                'kutipan_teks' => null,
                'kutipan_sumber' => null,
                'published_at' => '2026-12-19 08:00:00',
            ],
            [
                'slug' => 'pengumuman-pemutakhiran-data-tracer-study-2023-2025',
                'judul' => 'Pemutakhiran Data Tracer Study 2023–2025',
                'kategori' => 'Alumni',
                'ringkasan' => 'Pengisian survei karier alumni melalui Portal Alumni.',
                'isi' => implode("\n\n", [
                    'Akademi Kebidanan Cendekia Medika mengundang alumni lulusan tahun 2023 sampai 2025 untuk memperbarui data karier melalui Portal Alumni.',
                    'Data tracer study digunakan untuk evaluasi kurikulum dan pengembangan jejaring kerja sama lahan praktik. Pengisian dapat dilakukan hingga akhir Januari 2027.',
                ]),
                'gambar' => 'hero_community_service.jpg',
                'gambar_alt' => 'Kegiatan alumni kebidanan',
                'gambar_keterangan' => 'Kegiatan silaturahmi dan pemutakhiran data alumni.',
                'kutipan_teks' => null,
                'kutipan_sumber' => null,
                'published_at' => '2026-12-11 08:00:00',
            ],
        ];

        foreach ($berita as $item) {
            Post::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $penulisBerita?->id,
                    'tipe' => Post::TIPE_BERITA,
                    'judul' => $item['judul'],
                    'kategori' => $item['kategori'],
                    'ringkasan' => $item['ringkasan'],
                    'isi' => $item['isi'],
                    'gambar' => $item['gambar'],
                    'gambar_alt' => $item['gambar_alt'],
                    'gambar_keterangan' => $item['gambar_keterangan'],
                    'kutipan_teks' => $item['kutipan_teks'],
                    'kutipan_sumber' => $item['kutipan_sumber'],
                    'status' => Post::STATUS_PUBLISHED,
                    'published_at' => $item['published_at'],
                ]
            );
        }

        foreach ($pengumuman as $item) {
            Post::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $penulisPengumuman?->id,
                    'tipe' => Post::TIPE_PENGUMUMAN,
                    'judul' => $item['judul'],
                    'kategori' => $item['kategori'],
                    'ringkasan' => $item['ringkasan'],
                    'isi' => $item['isi'],
                    'gambar' => $item['gambar'],
                    'gambar_alt' => $item['gambar_alt'],
                    'gambar_keterangan' => $item['gambar_keterangan'],
                    'kutipan_teks' => $item['kutipan_teks'],
                    'kutipan_sumber' => $item['kutipan_sumber'],
                    'status' => Post::STATUS_PUBLISHED,
                    'published_at' => $item['published_at'],
                ]
            );
        }
    }
}
