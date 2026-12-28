<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicController extends Controller
{
    /**
     * Halaman beranda portal.
     */
    public function beranda(): View
    {
        return view('public.beranda', [
            'heroSlides' => $this->heroSlides(),
            'sambutan' => $this->sambutan(),
            'beritaTerbaru' => array_slice($this->berita(), 0, 2),
            'pengumuman' => $this->pengumuman(),
            'pengabdianTerbaru' => array_slice($this->pengabdianDipublikasikan(), 0, 3),
            'keunggulanProdi' => array_slice($this->keunggulanProdi(), 0, 4),
            'fasilitas' => array_slice($this->fasilitasKampus(), 0, 4),
            'testimoni' => $this->testimoni(),
        ]);
    }

    /**
     * Halaman profil dan visi-misi.
     */
    public function profil(): View
    {
        return view('public.profil', [
            'profil' => $this->profilKampus(),
            'sambutan' => $this->sambutan(),
        ]);
    }

    /**
     * Halaman program studi.
     */
    public function programStudi(): View
    {
        return view('public.program-studi', [
            'prodi' => $this->programStudiData(),
        ]);
    }

    /**
     * Halaman fasilitas kampus.
     */
    public function fasilitas(): View
    {
        return view('public.fasilitas', [
            'fasilitas' => $this->fasilitasKampus(),
        ]);
    }

    /**
     * Daftar berita dengan pencarian dan filter kategori.
     */
    public function daftarBerita(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategoriAktif = trim((string) $request->query('kategori', ''));

        $semua = collect($this->berita());

        $hasil = $semua
            ->when($kategoriAktif !== '', fn (Collection $koleksi) => $koleksi->where('kategori', $kategoriAktif))
            ->when($q !== '', function (Collection $koleksi) use ($q) {
                $kunci = Str::lower($q);

                return $koleksi->filter(function (array $item) use ($kunci) {
                    return Str::contains(Str::lower($item['judul']), $kunci)
                        || Str::contains(Str::lower($item['ringkasan']), $kunci)
                        || Str::contains(Str::lower($item['kategori']), $kunci);
                });
            })
            ->values();

        $daftarBerita = $this->paginasi($hasil, 7, $request);
        $itemHalaman = collect($daftarBerita->items());

        $beritaUtama = $daftarBerita->currentPage() === 1 && $itemHalaman->isNotEmpty()
            ? $itemHalaman->first()
            : null;

        $beritaLain = $beritaUtama
            ? $itemHalaman->slice(1)->values()->all()
            : $itemHalaman->all();

        return view('public.berita.index', [
            'berita' => $daftarBerita,
            'beritaUtama' => $beritaUtama,
            'beritaLain' => $beritaLain,
            'q' => $q,
            'kategoriAktif' => $kategoriAktif,
            'kategoriList' => $semua->countBy('kategori')->all(),
            'totalSemua' => $semua->count(),
            'totalHasil' => $hasil->count(),
        ]);
    }

    /**
     * Detail berita berdasarkan slug.
     */
    public function detailBerita(string $slug): View
    {
        $semua = collect($this->berita());
        $berita = $semua->firstWhere('slug', $slug);

        abort_if(! $berita, 404);

        $beritaTerkait = $semua
            ->where('slug', '!=', $slug)
            ->take(3)
            ->values()
            ->all();

        return view('public.berita.show', [
            'berita' => $berita,
            'beritaTerkait' => $beritaTerkait,
        ]);
    }

    /**
     * Daftar pengabdian masyarakat berstatus published dengan pencarian judul/lokasi.
     */
    public function daftarPengabdian(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $semua = collect($this->pengabdianDipublikasikan());

        $hasil = $semua
            ->when($q !== '', function (Collection $koleksi) use ($q) {
                $kunci = Str::lower($q);

                return $koleksi->filter(function (array $item) use ($kunci) {
                    return Str::contains(Str::lower($item['judul']), $kunci)
                        || Str::contains(Str::lower($item['lokasi']), $kunci);
                });
            })
            ->values();

        $pengabdian = $this->paginasi($hasil, 6, $request);

        return view('public.pengabdian.index', [
            'pengabdian' => $pengabdian,
            'q' => $q,
            'totalHasil' => $hasil->count(),
            'totalSemua' => $semua->count(),
        ]);
    }

    /**
     * Detail kegiatan pengabdian masyarakat berdasarkan slug.
     */
    public function detailPengabdian(string $slug): View
    {
        $semua = collect($this->pengabdianDipublikasikan());
        $kegiatan = $semua->firstWhere('slug', $slug);

        abort_if(! $kegiatan, 404);

        $kegiatanLain = $semua
            ->where('slug', '!=', $slug)
            ->take(3)
            ->values()
            ->all();

        return view('public.pengabdian.show', [
            'kegiatan' => $kegiatan,
            'kegiatanLain' => $kegiatanLain,
        ]);
    }

    /**
     * Membuat paginasi dari koleksi data contoh.
     */
    private function paginasi(Collection $koleksi, int $perHalaman, Request $request): LengthAwarePaginator
    {
        $halaman = LengthAwarePaginator::resolveCurrentPage('page');
        $item = $koleksi->forPage($halaman, $perHalaman)->values()->all();

        return new LengthAwarePaginator($item, $koleksi->count(), $perHalaman, $halaman, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);
    }

    private function formatTanggal(string $tanggal): array
    {
        $carbon = Carbon::parse($tanggal)->locale('id');

        return [
            'panjang' => $carbon->translatedFormat('j F Y'),
            'ringkas' => $carbon->translatedFormat('j M Y'),
        ];
    }

    private function heroSlides(): array
    {
        return [
            [
                'badge' => 'Penerimaan Mahasiswa Baru 2027/2028',
                'judul' => 'Mencetak Bidan Profesional, Beretika, dan Mengabdi',
                'deskripsi' => 'Pendidikan vokasi kebidanan terakreditasi Baik Sekali yang memadukan teori klinis, praktik laboratorium modern, dan pengabdian masyarakat.',
                'gambar' => 'hero_midwifery_students.jpg',
                'alt' => 'Mahasiswi Akademi Kebidanan Cendekia Medika berjalan bersama di halaman kampus',
                'cta_utama' => ['label' => 'Jelajahi Program Studi', 'url' => route('program-studi')],
                'cta_kedua' => ['label' => 'Profil Akademi', 'url' => route('profil')],
            ],
            [
                'badge' => 'Praktik Laboratorium Terpadu',
                'judul' => 'Keterampilan Klinis Matang Sejak Bangku Kuliah',
                'deskripsi' => 'Didampingi dosen praktisi berpengalaman di laboratorium obstetri, neonatal, dan ruang simulasi OSCE berstandar nasional.',
                'gambar' => 'hero_lab_practice.jpg',
                'alt' => 'Mahasiswi kebidanan berlatih di laboratorium klinik bersama dosen pembimbing',
                'cta_utama' => ['label' => 'Lihat Fasilitas Kampus', 'url' => route('fasilitas')],
                'cta_kedua' => null,
            ],
            [
                'badge' => 'Pengabdian Masyarakat',
                'judul' => 'Hadir Mendampingi Ibu dan Anak di Tengah Masyarakat',
                'deskripsi' => 'Program desa binaan, kelas ibu hamil, dan pendampingan posyandu bersama puskesmas mitra di berbagai kecamatan.',
                'gambar' => 'hero_community_service.jpg',
                'alt' => 'Kegiatan pengabdian masyarakat pemeriksaan ibu hamil di posyandu desa',
                'cta_utama' => ['label' => 'Telusuri Program Pengabdian', 'url' => route('pengabdian.index')],
                'cta_kedua' => null,
            ],
        ];
    }

    private function sambutan(): array
    {
        return [
            'nama' => 'Dr. Hj. Siti Aminah, S.Si.T., M.Keb.',
            'jabatan' => 'Direktur Akademi Kebidanan Cendekia Medika',
            'foto' => 'director_portrait.jpg',
            'alt' => 'Direktur Akademi Kebidanan Cendekia Medika Dr. Hj. Siti Aminah, S.Si.T., M.Keb.',
            'badge' => 'Sambutan Pimpinan',
            'judul' => 'Menumbuhkan Bidan Terampil di Klinik dan Hangat di Masyarakat',
            'paragraf' => [
                'Selama lebih dari dua dekade, Akademi Kebidanan Cendekia Medika mendidik calon bidan agar cakap secara klinis sekaligus berempati saat mendampingi ibu dan keluarga.',
                'Melalui praktik laboratorium intensif, jejaring rumah sakit mitra, dan pengabdian masyarakat berkelanjutan, kami mengajak mahasiswi, orang tua, serta alumni bertumbuh bersama.',
            ],
            'statistik' => [
                ['nilai' => '98,4%', 'label' => 'Kelulusan Uji Kompetensi'],
                ['nilai' => '34 Mitra', 'label' => 'RSUD, Klinik & Puskesmas'],
                ['nilai' => '2.150+', 'label' => 'Alumni Bidan Mengabdi'],
            ],
        ];
    }

    private function pengumuman(): array
    {
        $data = [
            [
                'kategori' => 'PMB 2027',
                'tanggal' => '2026-12-24',
                'judul' => 'Seleksi Jalur Prestasi & Beasiswa Gelombang I',
                'ringkasan' => 'Pendaftaran daring dibuka 4 Januari–28 Februari 2027.',
            ],
            [
                'kategori' => 'Akademik',
                'tanggal' => '2026-12-19',
                'judul' => 'Pengisian KRS Semester Genap 2026/2027',
                'ringkasan' => 'Perwalian wajib melalui SIAKAD sebelum 10 Januari 2027.',
            ],
            [
                'kategori' => 'Alumni',
                'tanggal' => '2026-12-11',
                'judul' => 'Pemutakhiran Data Tracer Study 2023–2025',
                'ringkasan' => 'Pengisian survei karier alumni melalui Portal Alumni.',
            ],
        ];

        return array_map(function (array $item): array {
            $tanggal = $this->formatTanggal($item['tanggal']);
            $item['tanggal_ringkas'] = $tanggal['ringkas'];

            return $item;
        }, $data);
    }

    private function beritaMentah(): array
    {
        return [
            [
                'slug' => 'yudisium-angkatan-xviii-112-lulusan-siap-mengabdi',
                'judul' => 'Yudisium Angkatan XVIII: 112 Lulusan Siap Mengabdi di Layanan Kesehatan',
                'kategori' => 'Akademik',
                'tanggal' => '2026-12-22',
                'penulis' => 'Tim Humas Akbid Cendekia Medika',
                'gambar' => 'news_yudisium.jpg',
                'gambar_alt' => 'Suasana yudisium lulusan Akademi Kebidanan Cendekia Medika',
                'gambar_keterangan' => 'Para lulusan Angkatan XVIII berfoto bersama usai prosesi pengukuhan yudisium di Auditorium Cendekia Medika.',
                'ringkasan' => 'Sebanyak 112 mahasiswi D3 Kebidanan resmi menyandang gelar Ahli Madya Kebidanan dengan kelulusan uji kompetensi 98,4%.',
                'isi' => [
                    'Akademi Kebidanan Cendekia Medika resmi menggelar Rapat Senat Terbuka dalam rangka Yudisium Angkatan XVIII Tahun Akademik 2025/2026. Sebanyak 112 mahasiswi Diploma III Kebidanan dinyatakan lulus dan berhak menyandang gelar Ahli Madya Kebidanan (A.Md.Keb).',
                    'Dalam laporannya, Wakil Direktur Bidang Akademik menyampaikan bahwa tingkat kelulusan Uji Kompetensi Mahasiswa tahun ini mencapai 98,4% pada gelombang pertama. Capaian ini mencerminkan efektivitas pendampingan praktik laboratorium serta simulasi OSCE yang dijalankan secara berkala sejak semester ketiga.',
                    'Pada kesempatan yang sama, tercatat 38 lulusan telah menerima surat penempatan kerja dari rumah sakit mitra, klinik bersalin, dan puskesmas di wilayah sekitar. Acara ditutup dengan penyerahan penghargaan kepada tiga lulusan berprestasi akademik dan nonakademik terbaik.',
                ],
                'kutipan' => [
                    'teks' => 'Profesi bidan adalah panggilan kemanusiaan. Jagalah ketelitian klinis, kerendahan hati, dan kehangatan komunikasi setiap kali mendampingi ibu dan bayi.',
                    'sumber' => 'Dr. Hj. Siti Aminah, S.Si.T., M.Keb., Direktur Akbid Cendekia Medika',
                ],
            ],
            [
                'slug' => 'workshop-kegawatdaruratan-maternal-bersama-rsud-mitra-sehat',
                'judul' => 'Workshop Kegawatdaruratan Maternal Bersama RSUD Mitra Sehat',
                'kategori' => 'Kemitraan',
                'tanggal' => '2026-12-15',
                'penulis' => 'Tim Humas Akbid Cendekia Medika',
                'gambar' => 'hero_lab_practice.jpg',
                'gambar_alt' => 'Workshop simulasi kegawatdaruratan maternal',
                'gambar_keterangan' => 'Mahasiswi tingkat akhir berlatih penanganan perdarahan pascasalin menggunakan manekin di ruang simulasi.',
                'ringkasan' => 'Pelatihan intensif penanganan persalinan risiko tinggi bagi mahasiswi tingkat akhir sebelum praktik klinik.',
                'isi' => [
                    'Akademi Kebidanan Cendekia Medika bersama RSUD Mitra Sehat menyelenggarakan workshop kegawatdaruratan maternal selama dua hari di ruang simulasi kampus. Kegiatan ini diikuti 64 mahasiswi semester V yang sebentar lagi memasuki praktik klinik di lahan mitra.',
                    'Materi mencakup deteksi dini preeklamsia, penanganan perdarahan pascasalin, resusitasi bayi baru lahir, serta komunikasi efektif dalam tim rujukan. Peserta melakukan simulasi kasus secara bergilom dengan evaluasi langsung dari instruktur klinik.',
                    'Kegiatan ini merupakan bagian dari kerja sama berkelanjutan antara akademi dan rumah sakit mitra untuk memperkuat kesiapan kerja lulusan.',
                ],
                'kutipan' => [
                    'teks' => 'Latihan berulang di ruang simulasi membuat mahasiswi lebih tenang dan terampil ketika menghadapi kasus nyata di lapangan.',
                    'sumber' => 'Bdn. Rina Kusumawati, M.Keb., Ketua Program Studi Kebidanan',
                ],
            ],
            [
                'slug' => 'penambahan-6-unit-manekin-simulasi-persalinan-berbasis-sensor',
                'judul' => 'Penambahan 6 Unit Manekin Simulasi Persalinan Berbasis Sensor',
                'kategori' => 'Akademik',
                'tanggal' => '2026-12-10',
                'penulis' => 'Tim Humas Akbid Cendekia Medika',
                'gambar' => 'lab_obstetri.jpg',
                'gambar_alt' => 'Pembaruan alat Laboratorium Obstetri',
                'gambar_keterangan' => 'Laboratorium Obstetri dan Neonatal Cendekia Medika setelah penambahan manekin simulasi terbaru.',
                'ringkasan' => 'Laboratorium obstetri kini dilengkapi perangkat umpan balik digital untuk evaluasi OSCE.',
                'isi' => [
                    'Laboratorium Obstetri dan Neonatal Akademi Kebidanan Cendekia Medika menerima penambahan enam unit manekin simulasi persalinan berbasis sensor. Perangkat ini memberikan umpan balik langsung mengenai posisi tangan, tekanan, dan tahapan persalinan.',
                    'Dosen kebidanan dapat memantau hasil latihan setiap mahasiswi melalui aplikasi penilaian, sehingga evaluasi keterampilan klinis menjadi lebih objektif dan terukur.',
                    'Penambahan alat ini diharapkan semakin mendukung kesiapan mahasiswi dalam menghadapi ujian OSCE dan praktik klinik di lahan mitra.',
                ],
                'kutipan' => null,
            ],
            [
                'slug' => 'tim-karya-tulis-ilmiah-raih-juara-ii-nasional',
                'judul' => 'Tim Karya Tulis Ilmiah Akbid Cendekia Medika Raih Juara II Nasional',
                'kategori' => 'Kemahasiswaan',
                'tanggal' => '2026-12-04',
                'penulis' => 'Tim Humas Akbid Cendekia Medika',
                'gambar' => 'hero_midwifery_students.jpg',
                'gambar_alt' => 'Mahasiswi berprestasi tingkat nasional',
                'gambar_keterangan' => 'Tim karya tulis ilmiah Akademi Kebidanan Cendekia Medika saat mengikuti presentasi akhir di ajang nasional.',
                'ringkasan' => 'Inovasi media edukasi laktasi berbasis kartu bergambar berhasil memikat dewan juri.',
                'isi' => [
                    'Tim karya tulis ilmiah Akademi Kebidanan Cendekia Medika meraih Juara II pada ajang lomba karya tulis ilmiah mahasiswa kesehatan tingkat nasional. Tim terdiri atas tiga mahasiswi semester IV yang mengangkat tema edukasi laktasi bagi ibu muda.',
                    'Karya mereka berupa kartu bergambar interaktif yang memuat langkah menyusui, tanda bayi cukup ASI, dan cara mengatasi puting lecet. Media ini telah diuji coba di Posyandu Mawar Merah dan mendapat respons positif dari ibu menyusui.',
                    'Capaian ini menjadi motivasi bagi mahasiswi lain untuk terus mengembangkan inovasi yang bermanfaat bagi masyarakat.',
                ],
                'kutipan' => null,
            ],
            [
                'slug' => 'perpustakaan-digital-terhubung-basis-data-jurnal-kebidanan',
                'judul' => 'Perpustakaan Digital Kini Terhubung ke Basis Data Jurnal Kebidanan',
                'kategori' => 'Akademik',
                'tanggal' => '2026-11-27',
                'penulis' => 'Tim Humas Akbid Cendekia Medika',
                'gambar' => 'library_campus.jpg',
                'gambar_alt' => 'Akses jurnal kesehatan internasional di perpustakaan',
                'gambar_keterangan' => 'Ruang baca Perpustakaan Terpadu Akademi Kebidanan Cendekia Medika.',
                'ringkasan' => 'Mahasiswi dan dosen dapat mengakses ribuan referensi ilmiah secara luring maupun daring.',
                'isi' => [
                    'Perpustakaan Terpadu Akademi Kebidanan Cendekia Medika kini terhubung dengan basis data jurnal kebidanan dan kesehatan nasional maupun internasional. Akses dapat digunakan di dalam kampus melalui jaringan perpustakaan maupun dari luar kampus menggunakan akun mahasiswa.',
                    'Koleksi cetak juga terus diperbarui dengan penambahan buku ajar asuhan kebidanan, manajemen pelayanan kesehatan reproduksi, serta panduan praktik klinis terbaru.',
                    'Pustakawan menyediakan sesi literasi informasi setiap awal semester untuk membantu mahasiswi menyusun tugas dan penelitian akhir.',
                ],
                'kutipan' => null,
            ],
            [
                'slug' => 'dinas-kesehatan-apresiasi-program-desa-binaan-bebas-stunting',
                'judul' => 'Dinas Kesehatan Apresiasi Program Desa Binaan Bebas Stunting',
                'kategori' => 'Kemitraan',
                'tanggal' => '2026-11-19',
                'penulis' => 'Tim Humas Akbid Cendekia Medika',
                'gambar' => 'pengabdian_posyandu.jpg',
                'gambar_alt' => 'Penghargaan kampus peduli gizi',
                'gambar_keterangan' => 'Kader posyandu bersama mahasiswi melakukan penimbangan dan pencatatan tumbuh kembang balita.',
                'ringkasan' => 'Kolaborasi tiga tahun di Kecamatan Ngemplak menurunkan angka risiko gizi kurang hingga 42%.',
                'isi' => [
                    'Dinas Kesehatan Kabupaten memberikan apresiasi kepada Akademi Kebidanan Cendekia Medika atas konsistensi program desa binaan bebas stunting di Kecamatan Ngemplak. Program ini melibatkan dosen, mahasiswi, kader posyandu, dan puskesmas setempat.',
                    'Selama tiga tahun pelaksanaan, tercatat penurunan angka risiko gizi kurang pada balita sebesar 42%. Kegiatan meliputi penimbangan rutin, konseling gizi ibu hamil, serta demonstrasi pengolahan makanan pendamping ASI berbahan lokal.',
                    'Akademi akan memperluas pendampingan ke dua desa baru pada tahun akademik berikutnya bersama pemerintah kecamatan.',
                ],
                'kutipan' => null,
            ],
            [
                'slug' => 'kuota-beasiswa-prestasi-yayasan-cendekia-medika-2027-dibuka',
                'judul' => 'Kuota Beasiswa Prestasi Yayasan Cendekia Medika Tahun 2027 Dibuka',
                'kategori' => 'Beasiswa & PMB',
                'tanggal' => '2026-11-12',
                'penulis' => 'Tim Humas Akbid Cendekia Medika',
                'gambar' => 'hero_community_service.jpg',
                'gambar_alt' => 'Pembukaan beasiswa yayasan 2027',
                'gambar_keterangan' => 'Kegiatan sosialisasi beasiswa dan penerimaan mahasiswa baru di lingkungan kampus.',
                'ringkasan' => 'Tersedia potongan biaya pengembangan pendidikan hingga 50% bagi pendaftar jalur rapor.',
                'isi' => [
                    'Yayasan Cendekia Medika membuka kuota beasiswa prestasi bagi calon mahasiswi baru Program Studi Diploma III Kebidanan tahun akademik 2027/2028. Beasiswa diberikan dalam bentuk potongan biaya pengembangan pendidikan hingga 50%.',
                    'Pendaftar jalur prestasi dapat mengajukan beasiswa berdasarkan nilai rapor, prestasi akademik, atau prestasi nonakademik di bidang kesehatan dan sosial. Seleksi meliputi penilaian berkas dan wawancara.',
                    'Informasi persyaratan lengkap dapat ditanyakan kepada panitia penerimaan mahasiswa baru di kampus pada hari dan jam kerja.',
                ],
                'kutipan' => null,
            ],
            [
                'slug' => 'kelas-ibu-hamil-hadir-di-14-desa-binaan',
                'judul' => 'Kelas Ibu Hamil Hadir di 14 Desa Binaan Sepanjang Tahun 2026',
                'kategori' => 'Kemahasiswaan',
                'tanggal' => '2026-11-05',
                'penulis' => 'Tim Humas Akbid Cendekia Medika',
                'gambar' => 'hero_community_service.jpg',
                'gambar_alt' => 'Kelas ibu hamil di desa binaan',
                'gambar_keterangan' => 'Mahasiswi mendampingi pemeriksaan kehamilan dalam kegiatan kelas ibu hamil di balai desa.',
                'ringkasan' => 'Lebih dari 400 ibu hamil mengikuti edukasi kehamilan, senam hamil, dan pemeriksaan rutin bersama mahasiswi.',
                'isi' => [
                    'Sepanjang tahun 2026, Akademi Kebidanan Cendekia Medika menyelenggarakan kelas ibu hamil di 14 desa binaan. Kegiatan ini diikuti lebih dari 400 ibu hamil yang mendapat edukasi tanda bahaya kehamilan, gizi seimbang, senam hamil, dan persiapan persalinan.',
                    'Setiap kelas didampingi dosen pembimbing, mahasiswi semester V, dan bidan desa. Selain penyuluhan, peserta memperoleh pemeriksaan tekanan darah, lingkar lengan atas, dan deteksi dini risiko preeklamsia.',
                    'Program ini akan dilanjutkan pada tahun berikutnya dengan penambahan materi perawatan bayi baru lahir dan dukungan menyusui.',
                ],
                'kutipan' => null,
            ],
            [
                'slug' => 'kunjungan-studi-tiru-program-studi-kebidanan-kampus-mitra',
                'judul' => 'Kunjungan Studi Tiru Program Studi Kebidanan dari Kampus Mitra',
                'kategori' => 'Kemitraan',
                'tanggal' => '2026-10-28',
                'penulis' => 'Tim Humas Akbid Cendekia Medika',
                'gambar' => 'library_campus.jpg',
                'gambar_alt' => 'Kunjungan studi tiru kampus mitra',
                'gambar_keterangan' => 'Delegasi kampus mitra berdiskusi mengenai pengelolaan laboratorium dan kurikulum kebidanan.',
                'ringkasan' => 'Delegasi dosen dan pengelola laboratorium bertukar praktik baik pembelajaran kebidanan berbasis kompetensi.',
                'isi' => [
                    'Akademi Kebidanan Cendekia Medika menerima kunjungan studi tiru dari delegasi program studi kebidanan kampus mitra. Kegiatan ini membahas pengelolaan laboratorium, penjadwalan praktik klinik, dan sistem evaluasi OSCE.',
                    'Delegasi diajak meninjau langsung Laboratorium Obstetri dan Neonatal, Ruang Simulasi OSCE, serta Perpustakaan Terpadu. Diskusi dilanjutkan dengan pemaparan kurikulum berbasis kompetensi dan program pengabdian masyarakat.',
                    'Kedua institusi sepakat menjajaki kerja sama pertukaran penguji OSCE dan kolaborasi pengabdian lintas kampus pada tahun depan.',
                ],
                'kutipan' => null,
            ],
        ];
    }

    private function berita(): array
    {
        return array_map(function (array $item): array {
            $tanggal = $this->formatTanggal($item['tanggal']);
            $item['tanggal_label'] = $tanggal['panjang'];
            $item['tanggal_ringkas'] = $tanggal['ringkas'];

            return $item;
        }, $this->beritaMentah());
    }

    private function pengabdianMentah(): array
    {
        return [
            [
                'slug' => 'pendampingan-gizi-1000-hpk-desa-sukamaju',
                'judul' => 'Pendampingan Gizi 1000 Hari Pertama Kehidupan di Desa Sukamaju',
                'kategori' => 'Desa Binaan',
                'ringkasan' => 'Konseling MP-ASI, penimbangan balita, dan edukasi pencegahan stunting bersama kader posyandu.',
                'deskripsi' => [
                    [
                        'judul' => 'Latar Belakang & Tujuan Kegiatan',
                        'paragraf' => [
                            'Program Pendampingan Gizi 1000 Hari Pertama Kehidupan (HPK) merupakan bagian dari agenda rutin Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM) Akademi Kebidanan Cendekia Medika. Kegiatan ini menyasar ibu hamil, ibu menyusui, serta keluarga yang memiliki balita usia 0–24 bulan di Desa Sukamaju, Kecamatan Ngemplak.',
                            'Tujuan utama kegiatan adalah meningkatkan pemahaman keluarga tentang pemenuhan gizi seimbang sejak masa kehamilan hingga usia dua tahun, serta memperkuat peran kader posyandu dalam pemantauan tumbuh kembang balita.',
                        ],
                    ],
                    [
                        'judul' => 'Rangkaian Pelaksanaan',
                        'paragraf' => [
                            'Sebanyak 3 dosen pembimbing dan 24 mahasiswi semester V bekerja sama dengan kader Posyandu Mawar Merah melaksanakan pengukuran antropometri, pemeriksaan lingkar lengan atas (LILA) ibu hamil, serta demonstrasi pengolahan pangan lokal tinggi protein hewani sebagai Makanan Pendamping ASI.',
                            'Selain layanan langsung, tim juga menyerahkan buku saku pemantauan gizi keluarga dan membentuk kelompok pendampingan daring agar kader desa dapat berkonsultasi secara berkala dengan dosen kebidanan.',
                        ],
                    ],
                ],
                'lokasi' => 'Balai Desa Sukamaju, Sleman',
                'tanggal_mulai' => '2026-12-18',
                'tanggal_selesai' => '2026-12-20',
                'penanggung_jawab' => 'Bdn. Rina Kusumawati, M.Keb.',
                'mitra' => 'Puskesmas Ngemplak I & PKK Desa',
                'jumlah_peserta' => 80,
                'peserta_rincian' => '68 ibu & balita, 12 kader',
                'gambar' => 'pengabdian_posyandu.jpg',
                'gambar_alt' => 'Kegiatan pendampingan gizi ibu dan balita di Desa Sukamaju',
                'gambar_keterangan' => 'Mahasiswi kebidanan memberikan penyuluhan menu MP-ASI bergizi seimbang kepada para ibu di Balai Desa Sukamaju.',
                'status' => 'published',
            ],
            [
                'slug' => 'kelas-ibu-hamil-deteksi-dini-preeklamsia',
                'judul' => 'Kelas Ibu Hamil & Deteksi Dini Preeklamsia',
                'kategori' => 'Kesehatan Ibu',
                'ringkasan' => 'Pemeriksaan tekanan darah, protein urin, dan senam hamil bagi 45 ibu hamil trimester II–III.',
                'deskripsi' => [
                    [
                        'judul' => 'Latar Belakang & Tujuan Kegiatan',
                        'paragraf' => [
                            'Preeklamsia masih menjadi salah satu penyebab utama kematian ibu di Indonesia. Melalui kelas ibu hamil ini, Akademi Kebidanan Cendekia Medika bersama Puskesmas Melati berupaya meningkatkan kesadaran ibu hamil terhadap tanda bahaya kehamilan dan pentingnya pemeriksaan kehamilan rutin.',
                        ],
                    ],
                    [
                        'judul' => 'Rangkaian Pelaksanaan',
                        'paragraf' => [
                            'Kegiatan diawali dengan pemeriksaan tekanan darah, protein urin, dan penimbangan berat badan, dilanjutkan senam hamil bersama instruktur. Mahasiswi semester IV mendampingi peserta dalam diskusi kelompok mengenai gizi rendah garam dan pemantauan gerakan janin.',
                            'Ibu hamil dengan hasil pemeriksaan berisiko dirujuk ke Puskesmas Melati untuk tindak lanjut oleh bidan dan dokter.',
                        ],
                    ],
                ],
                'lokasi' => 'Puskesmas Melati, Ngemplak',
                'tanggal_mulai' => '2026-12-09',
                'tanggal_selesai' => '2026-12-09',
                'penanggung_jawab' => 'Bdn. Sri Lestari, S.Si.T., M.Keb.',
                'mitra' => 'Puskesmas Melati',
                'jumlah_peserta' => 45,
                'peserta_rincian' => '45 ibu hamil trimester II–III',
                'gambar' => 'hero_community_service.jpg',
                'gambar_alt' => 'Pemeriksaan tekanan darah ibu hamil di Posyandu Melati',
                'gambar_keterangan' => 'Pemeriksaan kehamilan dan senam hamil terpadu bersama Puskesmas Melati.',
                'status' => 'published',
            ],
            [
                'slug' => 'gerakan-cegah-anemia-remaja-putri-sman-2-cendekia',
                'judul' => 'Gerakan Cegah Anemia Remaja Putri di SMAN 2 Cendekia',
                'kategori' => 'Edukasi Remaja',
                'ringkasan' => 'Skrining kadar Hb dan edukasi konsumsi tablet tambah darah bagi 180 siswi sekolah menengah.',
                'deskripsi' => [
                    [
                        'judul' => 'Latar Belakang & Tujuan Kegiatan',
                        'paragraf' => [
                            'Anemia pada remaja putri berisiko terbawa hingga masa kehamilan dan memengaruhi kesehatan ibu serta bayi. Program ini menyasar siswi kelas X–XII SMAN 2 Cendekia untuk meningkatkan pengetahuan gizi dan kepatuhan mengonsumsi tablet tambah darah.',
                        ],
                    ],
                    [
                        'judul' => 'Rangkaian Pelaksanaan',
                        'paragraf' => [
                            'Tim dosen dan mahasiswi melakukan skrining kadar hemoglobin, pengukuran tinggi dan berat badan, serta penyuluhan interaktif mengenai menu kaya zat besi. Siswi juga diajak menyusun jadwal minum tablet tambah darah bersama guru UKS.',
                            'Hasil skrining diserahkan kepada pihak sekolah untuk ditindaklanjuti bersama puskesmas setempat.',
                        ],
                    ],
                ],
                'lokasi' => 'SMAN 2 Cendekia, Yogyakarta',
                'tanggal_mulai' => '2026-12-02',
                'tanggal_selesai' => '2026-12-02',
                'penanggung_jawab' => 'Ns. Ratna Dewi, S.Kep., M.Keb.',
                'mitra' => 'SMAN 2 Cendekia & UKS',
                'jumlah_peserta' => 180,
                'peserta_rincian' => '180 siswi kelas X–XII',
                'gambar' => 'hero_midwifery_students.jpg',
                'gambar_alt' => 'Penyuluhan kesehatan reproduksi remaja putri',
                'gambar_keterangan' => 'Sosialisasi pencegahan anemia dan edukasi gizi remaja putri di SMAN 2 Cendekia.',
                'status' => 'published',
            ],
            [
                'slug' => 'penyegaran-kader-posyandu-pencatatan-kia-digital',
                'judul' => 'Penyegaran Kader Posyandu dalam Pencatatan KIA Digital',
                'kategori' => 'Pelatihan Kader',
                'ringkasan' => 'Pelatihan penggunaan buku KIA terbaru dan pencatatan digital bagi 30 kader desa binaan.',
                'deskripsi' => [
                    [
                        'judul' => 'Latar Belakang & Tujuan Kegiatan',
                        'paragraf' => [
                            'Kader posyandu memiliki peran penting dalam pemantauan tumbuh kembang balita dan kesehatan ibu. Penyegaran ini bertujuan memperbarui keterampilan kader dalam menggunakan buku KIA terbaru serta aplikasi pencatatan digital.',
                        ],
                    ],
                    [
                        'judul' => 'Rangkaian Pelaksanaan',
                        'paragraf' => [
                            'Sebanyak 30 kader dari empat posyandu mengikuti pelatihan di Balai Desa Harjobinangun. Materi meliputi pengisian grafik pertumbuhan, pencatatan imunisasi, dan pelaporan bulanan berbasis aplikasi.',
                            'Peserta melakukan simulasi pencatatan kasus balita dan berdiskusi mengenai kendala di lapangan bersama dosen serta bidan puskesmas.',
                        ],
                    ],
                ],
                'lokasi' => 'Balai Desa Harjobinangun, Pakem',
                'tanggal_mulai' => '2026-11-24',
                'tanggal_selesai' => '2026-11-24',
                'penanggung_jawab' => 'Bdn. Rina Kusumawati, M.Keb.',
                'mitra' => 'Puskesmas Pakem',
                'jumlah_peserta' => 30,
                'peserta_rincian' => '30 kader posyandu',
                'gambar' => 'hero_lab_practice.jpg',
                'gambar_alt' => 'Pelatihan kader posyandu di balai desa',
                'gambar_keterangan' => 'Kader posyandu mengikuti simulasi pencatatan buku KIA digital.',
                'status' => 'published',
            ],
            [
                'slug' => 'kunjungan-rumah-konseling-menyusui-ibu-nifas',
                'judul' => 'Kunjungan Rumah & Konseling Menyusui Ibu Nifas',
                'kategori' => 'Kesehatan Ibu',
                'ringkasan' => 'Pendampingan teknik menyusui eksklusif dan perawatan tali pusat bayi baru lahir.',
                'deskripsi' => [
                    [
                        'judul' => 'Latar Belakang & Tujuan Kegiatan',
                        'paragraf' => [
                            'Masa nifas merupakan periode rawan terjadinya masalah menyusui dan infeksi tali pusat. Melalui kunjungan rumah, tim pengabdian memberikan pendampingan langsung kepada ibu nifas dan keluarganya.',
                        ],
                    ],
                    [
                        'judul' => 'Rangkaian Pelaksanaan',
                        'paragraf' => [
                            'Mahasiswi semester VI mendampingi dosen melakukan kunjungan ke 42 rumah ibu nifas di Kecamatan Pakem. Setiap kunjungan mencakup penilaian pelekatan menyusui, perawatan payudara, dan edukasi perawatan tali pusat kering bersih.',
                            'Ibu dengan keluhan lanjutan dirujuk ke puskesmas untuk pemeriksaan lebih lanjut oleh bidan.',
                        ],
                    ],
                ],
                'lokasi' => 'Kecamatan Pakem, Sleman',
                'tanggal_mulai' => '2026-11-14',
                'tanggal_selesai' => '2026-11-14',
                'penanggung_jawab' => 'Bdn. Anisa Rahmawati, M.Keb.',
                'mitra' => 'Kader Posyandu & Puskesmas Pakem',
                'jumlah_peserta' => 42,
                'peserta_rincian' => '42 ibu nifas',
                'gambar' => 'lab_obstetri.jpg',
                'gambar_alt' => 'Bakti sosial pemeriksaan ibu nifas',
                'gambar_keterangan' => 'Pendampingan perawatan bayi baru lahir dan konseling menyusui di rumah ibu nifas.',
                'status' => 'published',
            ],
            [
                'slug' => 'sosialisasi-perencanaan-keluarga-sehat-imunisasi-dasar',
                'judul' => 'Sosialisasi Perencanaan Keluarga Sehat & Imunisasi Dasar',
                'kategori' => 'Keluarga Sehat',
                'ringkasan' => 'Diskusi interaktif bersama pasangan usia subur mengenai pentingnya imunisasi lengkap bayi.',
                'deskripsi' => [
                    [
                        'judul' => 'Latar Belakang & Tujuan Kegiatan',
                        'paragraf' => [
                            'Cakupan imunisasi dasar yang belum merata menjadi tantangan di beberapa wilayah. Sosialisasi ini menghadirkan pasangan usia subur dan orang tua balita untuk berdiskusi mengenai perencanaan keluarga dan jadwal imunisasi dasar.',
                        ],
                    ],
                    [
                        'judul' => 'Rangkaian Pelaksanaan',
                        'paragraf' => [
                            'Kegiatan berlangsung di Klinik Pratama Cendekia dengan metode diskusi kelompok dan pemutaran video edukasi. Peserta berbagi pengalaman mengenai kekhawatiran terhadap efek samping imunisasi dan mendapat penjelasan berbasis bukti dari dosen kebidanan.',
                            'Tim juga membantu peserta memahami buku KIA dan jadwal imunisasi lanjutan.',
                        ],
                    ],
                ],
                'lokasi' => 'Klinik Pratama Cendekia, Sleman',
                'tanggal_mulai' => '2026-11-03',
                'tanggal_selesai' => '2026-11-03',
                'penanggung_jawab' => 'Bdn. Dewi Wahyuni, S.Tr.Keb.',
                'mitra' => 'Klinik Pratama Cendekia',
                'jumlah_peserta' => 60,
                'peserta_rincian' => '60 pasangan usia subur & orang tua',
                'gambar' => 'library_campus.jpg',
                'gambar_alt' => 'Penyuluhan kesehatan keluarga',
                'gambar_keterangan' => 'Diskusi interaktif perencanaan keluarga sehat dan imunisasi dasar di Klinik Pratama Cendekia.',
                'status' => 'published',
            ],
            [
                'slug' => 'edukasi-asi-eksklusif-ibu-menyusui',
                'judul' => 'Edukasi ASI Eksklusif untuk Ibu Menyusui',
                'kategori' => 'Kesehatan Ibu',
                'ringkasan' => 'Draf kegiatan edukasi ASI eksklusif yang masih dalam tahap penyusunan jadwal.',
                'deskripsi' => [
                    [
                        'judul' => 'Rencana Kegiatan',
                        'paragraf' => [
                            'Kegiatan ini masih berstatus draf dan belum dipublikasikan ke halaman publik. Rencana kegiatan mencakup penyuluhan ASI eksklusif dan konseling menyusui di posyandu desa binaan.',
                        ],
                    ],
                ],
                'lokasi' => 'Posyandu Mawar Merah, Ngemplak',
                'tanggal_mulai' => '2026-10-20',
                'tanggal_selesai' => '2026-10-20',
                'penanggung_jawab' => 'Bdn. Anisa Rahmawati, M.Keb.',
                'mitra' => 'Posyandu Mawar Merah',
                'jumlah_peserta' => 35,
                'peserta_rincian' => '35 ibu menyusui',
                'gambar' => 'pengabdian_posyandu.jpg',
                'gambar_alt' => 'Edukasi ASI eksklusif untuk ibu menyusui',
                'gambar_keterangan' => 'Rencana kegiatan edukasi ASI eksklusif di Posyandu Mawar Merah.',
                'status' => 'draft',
            ],
        ];
    }

    private function semuaPengabdian(): array
    {
        return array_map(function (array $item): array {
            $mulai = $this->formatTanggal($item['tanggal_mulai']);
            $selesai = $this->formatTanggal($item['tanggal_selesai']);

            $item['tanggal_mulai_label'] = $mulai['panjang'];
            $item['tanggal_mulai_ringkas'] = $mulai['ringkas'];
            $item['tanggal_selesai_label'] = $selesai['panjang'];
            $item['tanggal_selesai_ringkas'] = $selesai['ringkas'];

            return $item;
        }, $this->pengabdianMentah());
    }

    private function pengabdianDipublikasikan(): array
    {
        return array_values(array_filter(
            $this->semuaPengabdian(),
            fn (array $item) => $item['status'] === 'published'
        ));
    }

    private function profilKampus(): array
    {
        return [
            'nama' => 'Akademi Kebidanan Cendekia Medika',
            'singkat' => 'Institusi pendidikan vokasi kebidanan yang berkomitmen mencetak bidan profesional, beretika, dan siap mengabdi bagi masyarakat.',
            'sejarah' => [
                'Akademi Kebidanan Cendekia Medika berdiri sebagai lembaga pendidikan vokasi di bawah Yayasan Cendekia Medika. Sejak awal penyelenggaraan, kampus mengedepankan pembelajaran berbasis praktik klinik dan pengabdian masyarakat.',
                'Dengan dukungan dosen praktisi, laboratorium terpadu, serta jejaring lahan praktik di rumah sakit, puskesmas, dan praktik mandiri bidan, akademi terus berupaya menghasilkan lulusan yang kompeten dan berkarakter.',
            ],
            'visi' => 'Menjadi program studi kebidanan vokasi yang unggul, terpercaya, dan berdaya saing dalam menghasilkan bidan profesional yang beretika serta peduli terhadap kesehatan ibu dan anak.',
            'misi' => [
                'Menyelenggarakan pendidikan kebidanan berbasis kompetensi yang memadukan teori dan praktik klinik secara terpadu.',
                'Mengembangkan penelitian terapan yang mendukung peningkatan mutu asuhan kebidanan dan kesehatan reproduksi.',
                'Melaksanakan pengabdian masyarakat yang bermanfaat bagi peningkatan derajat kesehatan ibu, bayi, dan keluarga.',
                'Menanamkan nilai beretika, profesional, dan mengabdi dalam seluruh kegiatan akademik maupun kemahasiswaan.',
            ],
            'nilai' => [
                ['judul' => 'Beretika', 'deskripsi' => 'Menjunjung tinggi kode etik profesi dan hak setiap pasien.'],
                ['judul' => 'Profesional', 'deskripsi' => 'Bekerja dengan kompetensi klinis dan tanggung jawab.'],
                ['judul' => 'Mengabdi', 'deskripsi' => 'Hadir dan bermanfaat bagi masyarakat luas.'],
            ],
            'akreditasi' => 'Terakreditasi Baik Sekali • SK LAM-PTKes No. 0412/2025',
        ];
    }

    private function keunggulanProdi(): array
    {
        return [
            [
                'ikon' => 'pregnant_woman',
                'judul' => 'Asuhan Kebidanan Komprehensif',
                'deskripsi' => 'Asuhan kehamilan, persalinan normal, masa nifas, bayi baru lahir, serta KB berbasis bukti ilmiah.',
            ],
            [
                'ikon' => 'clinical_notes',
                'judul' => 'Praktik Klinik Rumah Sakit & PMB',
                'deskripsi' => 'Penempatan praktik di 34 RSUD, Puskesmas PONED, dan Praktik Mandiri Bidan mitra.',
            ],
            [
                'ikon' => 'verified',
                'judul' => 'Sertifikasi Kompetensi',
                'deskripsi' => 'Pembekalan Midwifery Update, Resusitasi Neonatus, dan Pijat Bayi untuk lulusan siap kerja.',
            ],
            [
                'ikon' => 'school',
                'judul' => 'Beasiswa Prestasi & KIP Kuliah',
                'deskripsi' => 'Keringanan biaya pendidikan dari Yayasan Cendekia Medika serta beasiswa pemerintah.',
            ],
        ];
    }

    private function programStudiData(): array
    {
        return [
            'nama' => 'Diploma III (D3) Kebidanan',
            'gelar' => 'Ahli Madya Kebidanan (A.Md.Keb.)',
            'masa_studi' => '6 semester (3 tahun)',
            'akreditasi' => 'Baik Sekali',
            'sk' => 'SK LAM-PTKes No. 0412/2025',
            'deskripsi' => [
                'Program Studi Diploma III Kebidanan Akademi Kebidanan Cendekia Medika menyiapkan lulusan yang mampu memberikan asuhan kebidanan kepada ibu, bayi, dan keluarga secara aman, etis, dan berbasis bukti.',
                'Kurikulum memadukan 60% praktik laboratorium dan klinik serta 40% teori kebidanan. Mahasiswi belajar melalui simulasi kasus, praktik di lahan mitra, serta kegiatan pengabdian masyarakat sejak semester awal.',
            ],
            'keunggulan' => $this->keunggulanProdi(),
            'kompetensi' => [
                'Memberikan asuhan kebidanan komprehensif pada masa kehamilan, bersalin, nifas, dan bayi baru lahir.',
                'Melakukan deteksi dini komplikasi kehamilan serta rujukan tepat waktu.',
                'Memberikan edukasi kesehatan reproduksi, gizi, imunisasi, dan keluarga berencana.',
                'Menerapkan komunikasi efektif, etika profesi, dan keselamatan pasien dalam praktik kebidanan.',
                'Mendokumentasikan asuhan secara akurat dan melakukan pencatatan pelaporan kesehatan.',
                'Berkolaborasi dalam tim multidisiplin di fasilitas pelayanan kesehatan dan komunitas.',
            ],
            'prospek' => [
                'Bidan di rumah sakit, puskesmas, klinik bersalin, dan praktik mandiri bidan.',
                'Bidan desa dan pengelola posyandu serta program kesehatan ibu dan anak.',
                'Tenaga pendidik pendamping praktik atau konselor menyusui dan kesehatan reproduksi.',
                'Pengelola layanan kesehatan ibu dan anak pada lembaga pemerintah maupun swasta.',
                'Melanjutkan studi ke jenjang pendidikan profesi bidan atau sarjana kesehatan.',
            ],
            'catatan_pmb' => 'Informasi penerimaan mahasiswa baru tahun akademik 2027/2028 disampaikan melalui pengumuman resmi kampus. Pendaftaran daring tidak tersedia pada portal ini.',
        ];
    }

    private function fasilitasKampus(): array
    {
        return [
            [
                'nama' => 'Lab. Obstetri & Neonatal',
                'lokasi' => 'Gedung Cendekia Lantai 2',
                'deskripsi' => 'Manekin persalinan interaktif, inkubator bayi, dan alat pemeriksaan ANC modern untuk praktik asuhan kebidanan.',
                'gambar' => 'lab_obstetri.jpg',
                'alt' => 'Laboratorium Obstetri dan Neonatal Akbid Cendekia Medika',
            ],
            [
                'nama' => 'Ruang Simulasi OSCE',
                'lokasi' => 'Gedung Cendekia Lantai 2',
                'deskripsi' => '12 bilik uji keterampilan klinik terstruktur dengan sistem pemantauan dosen dan umpan balik penilaian.',
                'gambar' => 'hero_lab_practice.jpg',
                'alt' => 'Ruang Simulasi OSCE Kebidanan',
            ],
            [
                'nama' => 'Perpustakaan Terpadu',
                'lokasi' => 'Gedung Cendekia Lantai 1',
                'deskripsi' => 'Koleksi lebih dari 6.500 buku teks kebidanan, jurnal elektronik, dan ruang baca tenang.',
                'gambar' => 'library_campus.jpg',
                'alt' => 'Perpustakaan Kesehatan Cendekia Medika',
            ],
            [
                'nama' => 'Asrama & Klinik Pratama',
                'lokasi' => 'Kompleks Kampus Cendekia',
                'deskripsi' => 'Hunian asrama mahasiswi yang aman serta klinik pratama kampus untuk layanan kesehatan dasar.',
                'gambar' => 'hero_midwifery_students.jpg',
                'alt' => 'Asrama Mahasiswi dan Klinik Pratama Kampus',
            ],
            [
                'nama' => 'Laboratorium Komunitas',
                'lokasi' => 'Gedung Cendekia Lantai 1',
                'deskripsi' => 'Ruang belajar simulasi penyuluhan dan pendampingan masyarakat dengan perlengkapan media edukasi kesehatan.',
                'gambar' => 'hero_community_service.jpg',
                'alt' => 'Laboratorium Komunitas dan Ruang Penyuluhan',
            ],
            [
                'nama' => 'Auditorium & Ruang Kelas',
                'lokasi' => 'Gedung Cendekia Lantai 3',
                'deskripsi' => 'Auditorium untuk yudisium, seminar, dan kuliah tamu, didukung ruang kelas berproyektor dan pendingin udara.',
                'gambar' => 'news_yudisium.jpg',
                'alt' => 'Auditorium Cendekia Medika',
            ],
        ];
    }

    private function testimoni(): array
    {
        return [
            [
                'kutipan' => 'Praktik laboratorium di sini sangat intensif. Saat turun dinas di RSUD, saya sudah percaya diri karena sering berlatih di ruang OSCE.',
                'nama' => 'Nadia Safitri',
                'peran' => 'Mahasiswi Semester V',
                'inisial' => 'NS',
                'warna' => 'primary',
            ],
            [
                'kutipan' => 'Sebagai orang tua dari luar kota, kami tenang karena kampus memiliki asrama yang tertib, lingkungan ramah, serta laporan akademik transparan.',
                'nama' => 'Bapak Hendra Santoso',
                'peran' => 'Orang Tua Wali Mahasiswi',
                'inisial' => 'HS',
                'warna' => 'tertiary',
            ],
            [
                'kutipan' => 'Lulusan Akbid Cendekia Medika di puskesmas kami memiliki komunikasi yang santun kepada ibu hamil dan cekatan dalam pencatatan KIA.',
                'nama' => 'Bidan Dewi Wahyuni, S.Tr.Keb',
                'peran' => 'Mitra Puskesmas Melati & Alumni',
                'inisial' => 'DW',
                'warna' => 'primary',
            ],
        ];
    }
}
