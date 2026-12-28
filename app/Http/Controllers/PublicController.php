<?php

namespace App\Http\Controllers;

use App\Models\CommunityService;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Support\Tanggal;
use App\Support\Teks;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    /**
     * Halaman beranda portal.
     */
    public function beranda(): View
    {
        $program = $this->programStudiData();

        return view('public.beranda', [
            'heroSlides' => $this->heroSlides(),
            'sambutan' => $this->sambutan(),
            'beritaTerbaru' => $this->beritaQuery()->take(2)->get()->map(fn (Post $post) => $this->formatBerita($post))->all(),
            'pengumuman' => $this->pengumuman(),
            'pengabdianTerbaru' => $this->pengabdianQuery()->take(3)->get()->map(fn (CommunityService $item) => $this->formatKegiatan($item))->all(),
            'prodi' => $program,
            'keunggulanProdi' => array_slice($program['keunggulan'], 0, 4),
            'fasilitas' => $this->fasilitasKampus(4),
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

        $dasar = $this->beritaQuery();

        $kategoriList = (clone $dasar)
            ->pluck('kategori')
            ->filter(fn ($nilai) => filled($nilai))
            ->countBy()
            ->sortKeys()
            ->all();

        $totalSemua = (clone $dasar)->count();

        $hasilQuery = (clone $dasar)
            ->when($kategoriAktif !== '', fn (Builder $query) => $query->where('kategori', $kategoriAktif))
            ->when($q !== '', fn (Builder $query) => $query->cari($q));

        $totalHasil = (clone $hasilQuery)->count();

        $daftarBerita = $hasilQuery->paginate(7)->withQueryString();
        $daftarBerita->setCollection(
            collect($daftarBerita->items())->map(fn (Post $post) => $this->formatBerita($post))
        );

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
            'kategoriList' => $kategoriList,
            'totalSemua' => $totalSemua,
            'totalHasil' => $totalHasil,
        ]);
    }

    /**
     * Detail berita berdasarkan slug.
     */
    public function detailBerita(string $slug): View
    {
        $post = $this->beritaQuery()->where('slug', $slug)->firstOrFail();

        $beritaTerkait = $this->beritaQuery()
            ->where('slug', '!=', $slug)
            ->take(3)
            ->get()
            ->map(fn (Post $item) => $this->formatBerita($item))
            ->all();

        return view('public.berita.show', [
            'berita' => $this->formatBerita($post),
            'beritaTerkait' => $beritaTerkait,
        ]);
    }

    /**
     * Daftar pengabdian masyarakat berstatus published dengan pencarian judul/lokasi.
     */
    public function daftarPengabdian(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $dasar = CommunityService::query()->published();

        $totalSemua = (clone $dasar)->count();

        $hasilQuery = (clone $dasar)
            ->when($q !== '', fn (Builder $query) => $query->cari($q));

        $totalHasil = (clone $hasilQuery)->count();

        $pengabdian = $hasilQuery->paginate(6)->withQueryString();
        $pengabdian->setCollection(
            collect($pengabdian->items())->map(fn (CommunityService $item) => $this->formatKegiatan($item))
        );

        return view('public.pengabdian.index', [
            'pengabdian' => $pengabdian,
            'q' => $q,
            'totalHasil' => $totalHasil,
            'totalSemua' => $totalSemua,
        ]);
    }

    /**
     * Detail kegiatan pengabdian masyarakat berdasarkan slug.
     */
    public function detailPengabdian(string $slug): View
    {
        $kegiatan = CommunityService::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $kegiatanLain = CommunityService::query()
            ->published()
            ->where('slug', '!=', $slug)
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id')
            ->take(3)
            ->get()
            ->map(fn (CommunityService $item) => $this->formatKegiatan($item))
            ->all();

        return view('public.pengabdian.show', [
            'kegiatan' => $this->formatKegiatan($kegiatan),
            'kegiatanLain' => $kegiatanLain,
        ]);
    }

    private function beritaQuery(): Builder
    {
        return Post::query()
            ->published()
            ->where('tipe', Post::TIPE_BERITA)
            ->with('author')
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    private function pengabdianQuery(): Builder
    {
        return CommunityService::query()
            ->published()
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function heroSlides(): array
    {
        return HeroSlide::query()
            ->published()
            ->urut()
            ->get()
            ->map(function (HeroSlide $slide): array {
                $ctaUtama = filled($slide->cta_utama_label)
                    ? ['label' => $slide->cta_utama_label, 'url' => $slide->cta_utama_url ?: '#']
                    : null;
                $ctaKedua = filled($slide->cta_kedua_label)
                    ? ['label' => $slide->cta_kedua_label, 'url' => $slide->cta_kedua_url ?: '#']
                    : null;

                return [
                    'badge' => $slide->badge ?: 'Akademi Kebidanan Cendekia Medika',
                    'judul' => $slide->judul,
                    'deskripsi' => $slide->deskripsi,
                    'gambar' => $slide->gambar,
                    'alt' => $slide->gambar_alt ?: $slide->judul,
                    'cta_utama' => $ctaUtama,
                    'cta_kedua' => $ctaKedua,
                ];
            })
            ->all();
    }

    /**
     * @return array<string, mixed>|null
     */
    private function sambutan(): ?array
    {
        $halaman = Page::query()
            ->published()
            ->where('slug', 'sambutan')
            ->first();

        if (! $halaman) {
            return null;
        }

        return [
            'badge' => $halaman->judul,
            'judul' => $halaman->subjudul ?: $halaman->judul,
            'paragraf' => Teks::paragraf($halaman->isi),
            'foto' => $halaman->gambar,
            'alt' => $halaman->gambar_alt ?: $halaman->judul,
        ];
    }

    /**
     * @return array<int, array<string, string|null>>
     */
    private function pengumuman(): array
    {
        return Post::query()
            ->published()
            ->where('tipe', Post::TIPE_PENGUMUMAN)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get()
            ->map(fn (Post $post): array => [
                'slug' => $post->slug,
                'kategori' => $post->kategori ?: 'Pengumuman',
                'tanggal_ringkas' => Tanggal::ringkas($post->published_at ?? $post->created_at),
                'judul' => $post->judul,
                'ringkasan' => $post->ringkasan,
            ])
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function formatBerita(Post $post): array
    {
        $tanggal = $post->published_at ?? $post->created_at;
        $kutipan = filled($post->kutipan_teks)
            ? [
                'teks' => $post->kutipan_teks,
                'sumber' => $post->kutipan_sumber ?: ($post->author?->name ?? 'Akademi Kebidanan Cendekia Medika'),
            ]
            : null;

        return [
            'slug' => $post->slug,
            'judul' => $post->judul,
            'kategori' => $post->kategori ?: 'Berita',
            'tanggal_label' => Tanggal::panjang($tanggal),
            'tanggal_ringkas' => Tanggal::ringkas($tanggal),
            'penulis' => $post->author?->name ?? 'Tim Humas Akbid Cendekia Medika',
            'gambar' => $post->gambar,
            'gambar_alt' => $post->gambar_alt,
            'gambar_keterangan' => $post->gambar_keterangan,
            'ringkasan' => $post->ringkasan,
            'isi' => Teks::paragraf($post->isi),
            'kutipan' => $kutipan,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formatKegiatan(CommunityService $item): array
    {
        $mulai = $item->tanggal_mulai;
        $selesai = $item->tanggal_selesai ?? $mulai;

        return [
            'slug' => $item->slug,
            'judul' => $item->judul,
            'kategori' => $item->kategori ?: 'Pengabdian Masyarakat',
            'ringkasan' => $item->ringkasan,
            'deskripsi' => [
                [
                    'judul' => 'Deskripsi Kegiatan',
                    'paragraf' => Teks::paragraf($item->deskripsi),
                ],
            ],
            'lokasi' => $item->lokasi,
            'tanggal_mulai' => $mulai?->toDateString(),
            'tanggal_selesai' => $selesai?->toDateString(),
            'tanggal_mulai_label' => Tanggal::panjang($mulai),
            'tanggal_mulai_ringkas' => Tanggal::ringkas($mulai),
            'tanggal_selesai_label' => Tanggal::panjang($selesai),
            'tanggal_selesai_ringkas' => Tanggal::ringkas($selesai),
            'penanggung_jawab' => $item->penanggung_jawab,
            'mitra' => $item->mitra,
            'jumlah_peserta' => $item->jumlah_peserta,
            'peserta_rincian' => $item->peserta_rincian,
            'gambar' => $item->gambar,
            'gambar_alt' => $item->gambar_alt,
            'gambar_keterangan' => $item->gambar_keterangan,
            'status' => $item->status,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function profilKampus(): array
    {
        $profil = Page::query()->published()->where('slug', 'profil')->first();
        $visiMisi = Page::query()->published()->where('slug', 'visi-misi')->first();

        $visi = '';
        $misi = [];

        if ($visiMisi) {
            [$visi, $misi] = $this->uraikanVisiMisi((string) $visiMisi->isi);
        }

        return [
            'nama' => $profil?->judul ?? '',
            'judul' => $profil?->judul ?? '',
            'singkat' => $profil?->subjudul ?? '',
            'sejarah' => $profil ? Teks::paragraf($profil->isi) : [],
            'visi' => $visi,
            'misi' => $misi,
            'gambar' => $profil?->gambar,
            'gambar_alt' => $profil?->gambar_alt,
            'nilai' => [],
        ];
    }

    /**
     * Memecah isi halaman visi-misi menjadi teks visi dan daftar misi.
     *
     * @return array{0: string, 1: array<int, string>}
     */
    private function uraikanVisiMisi(string $isi): array
    {
        $paragraf = Teks::paragraf($isi);
        $visi = '';
        $misi = [];
        $sisa = [];

        foreach ($paragraf as $bagian) {
            if (preg_match('/^\s*Visi\s*:\s*(.*)$/isu', $bagian, $cocok)) {
                $visi = trim($cocok[1]);
                continue;
            }

            if (preg_match('/^\s*Misi\s*:\s*(.*)$/isu', $bagian, $cocok)) {
                $misi = array_merge($misi, $this->pecahButir($cocok[1]));
                continue;
            }

            $sisa[] = $bagian;
        }

        if ($visi === '' && count($sisa) > 0) {
            $visi = array_shift($sisa);
        }

        if (count($misi) === 0 && count($sisa) > 0) {
            $misi = $sisa;
        }

        return [$visi, array_values($misi)];
    }

    /**
     * @return array<int, string>
     */
    private function pecahButir(string $teks): array
    {
        $baris = preg_split('/\R|;/u', $teks) ?: [];

        return array_values(array_filter(array_map(function (string $item): string {
            return trim(preg_replace('/^\s*[-*•\d.)]+\s*/u', '', $item) ?? '');
        }, $baris), fn (string $item) => $item !== ''));
    }

    /**
     * @return array<string, mixed>
     */
    private function programStudiData(): array
    {
        $program = StudyProgram::query()
            ->published()
            ->urut()
            ->first();

        if (! $program) {
            return [
                'nama' => '',
                'jenjang' => '',
                'gelar' => '',
                'masa_studi' => '',
                'akreditasi' => '',
                'sk' => '',
                'deskripsi' => [],
                'keunggulan' => [],
                'kompetensi' => [],
                'prospek' => [],
                'catatan_pmb' => '',
                'gambar' => null,
            ];
        }

        $keunggulan = collect($program->keunggulan ?? [])
            ->map(function ($item): array {
                if (is_string($item)) {
                    return ['ikon' => 'verified', 'judul' => $item, 'deskripsi' => ''];
                }

                return [
                    'ikon' => $item['ikon'] ?? 'verified',
                    'judul' => $item['judul'] ?? '',
                    'deskripsi' => $item['deskripsi'] ?? '',
                ];
            })
            ->all();

        return [
            'nama' => $program->nama,
            'jenjang' => $program->jenjang ?: '',
            'gelar' => $program->gelar,
            'masa_studi' => $program->masa_studi,
            'akreditasi' => $program->akreditasi,
            'sk' => $program->sk ?: '',
            'deskripsi' => Teks::paragraf($program->deskripsi),
            'keunggulan' => $keunggulan,
            'kompetensi' => array_values($program->kompetensi ?? []),
            'prospek' => array_values($program->prospek ?? []),
            'catatan_pmb' => $program->catatan_pmb ?: '',
            'gambar' => $program->gambar,
        ];
    }

    /**
     * @return array<int, array<string, string|null>>
     */
    private function fasilitasKampus(?int $batas = null): array
    {
        $query = Facility::query()->published()->urut();

        if ($batas !== null) {
            $query->limit($batas);
        }

        return $query->get()
            ->map(fn (Facility $item): array => [
                'nama' => $item->nama,
                'lokasi' => $item->lokasi,
                'deskripsi' => $item->deskripsi,
                'gambar' => $item->gambar,
                'alt' => $item->gambar_alt ?: $item->nama,
            ])
            ->all();
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function testimoni(): array
    {
        return Testimonial::query()
            ->published()
            ->urut()
            ->get()
            ->map(function (Testimonial $item): array {
                $inisial = $item->inisial;
                if (blank($inisial)) {
                    $inisial = collect(preg_split('/\s+/', trim($item->nama)) ?: [])
                        ->filter()
                        ->take(2)
                        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
                        ->implode('');
                }

                return [
                    'kutipan' => $item->kutipan,
                    'nama' => $item->nama,
                    'peran' => $item->peran,
                    'inisial' => mb_strtoupper($inisial),
                    'warna' => $item->warna ?: 'primary',
                ];
            })
            ->all();
    }
}
