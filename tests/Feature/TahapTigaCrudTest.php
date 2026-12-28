<?php

namespace Tests\Feature;

use App\Models\CommunityService;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TahapTigaCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'portal.upload_disk' => 'public',
            'portal.upload_folder' => 'uploads',
        ]);

        Storage::fake('public');
    }

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    private function editor(): User
    {
        return User::factory()->editor()->create();
    }

    /**
     * @param  array<string, mixed>  $ganti
     * @return array<string, mixed>
     */
    private function dataBerita(array $ganti = []): array
    {
        return array_merge([
            'judul' => 'Simulasi Asuhan Persalinan Normal Mahasiswi',
            'kategori' => 'Akademik',
            'ringkasan' => 'Mahasiswi semester V mengikuti simulasi asuhan persalinan normal di laboratorium kampus.',
            'isi' => "Paragraf pertama berita kampus.\n\nParagraf kedua berita kampus.",
            'gambar_alt' => 'Mahasiswi berlatih di laboratorium',
            'gambar_keterangan' => 'Kegiatan praktik laboratorium.',
            'status' => Post::STATUS_PUBLISHED,
        ], $ganti);
    }

    /**
     * @param  array<string, mixed>  $ganti
     * @return array<string, mixed>
     */
    private function dataPengabdian(array $ganti = []): array
    {
        return array_merge([
            'judul' => 'Kelas Ibu Hamil Cendekia',
            'kategori' => 'Kesehatan Ibu',
            'ringkasan' => 'Pemeriksaan kehamilan dan edukasi gizi bagi ibu hamil.',
            'deskripsi' => "Paragraf pertama kegiatan pengabdian.\n\nParagraf kedua kegiatan pengabdian.",
            'lokasi' => 'Desa Sukamaju',
            'tanggal_mulai' => '2026-12-10',
            'tanggal_selesai' => '2026-12-11',
            'penanggung_jawab' => 'Bdn. Sri Lestari, M.Keb.',
            'mitra' => 'Puskesmas Melati',
            'jumlah_peserta' => 45,
            'peserta_rincian' => '45 ibu hamil',
            'gambar_alt' => 'Kegiatan kelas ibu hamil',
            'gambar_keterangan' => 'Dokumentasi kelas ibu hamil.',
            'status' => CommunityService::STATUS_PUBLISHED,
        ], $ganti);
    }

    public function test_admin_dapat_membuka_semua_modul_panel(): void
    {
        $admin = $this->admin();
        $berita = Post::factory()->berita()->create(['user_id' => $admin->id]);
        $pengumuman = Post::factory()->pengumuman()->create(['user_id' => $admin->id]);
        $pengabdian = CommunityService::factory()->create();
        $slide = HeroSlide::factory()->create();
        $program = StudyProgram::factory()->create();
        $fasilitas = Facility::factory()->create();
        $testimoni = Testimonial::factory()->create();
        $tautan = SiteLink::factory()->create();
        $pengguna = User::factory()->editor()->create();
        Page::factory()->create(['slug' => 'sambutan']);
        Page::factory()->create(['slug' => 'visi-misi']);

        $halaman = [
            route('admin.dashboard'),
            route('admin.berita.index'),
            route('admin.berita.create'),
            route('admin.berita.edit', $berita),
            route('admin.pengumuman.index'),
            route('admin.pengumuman.create'),
            route('admin.pengumuman.edit', $pengumuman),
            route('admin.hero-slider.index'),
            route('admin.hero-slider.create'),
            route('admin.hero-slider.edit', $slide),
            route('admin.sambutan.edit'),
            route('admin.visi-misi.edit'),
            route('admin.program-studi.index'),
            route('admin.program-studi.create'),
            route('admin.program-studi.edit', $program),
            route('admin.fasilitas.index'),
            route('admin.fasilitas.create'),
            route('admin.fasilitas.edit', $fasilitas),
            route('admin.testimoni.index'),
            route('admin.testimoni.create'),
            route('admin.testimoni.edit', $testimoni),
            route('admin.tautan.index'),
            route('admin.tautan.create'),
            route('admin.tautan.edit', $tautan),
            route('admin.pengabdian.index'),
            route('admin.pengabdian.create'),
            route('admin.pengabdian.edit', $pengabdian),
            route('admin.pengguna.index'),
            route('admin.pengguna.create'),
            route('admin.pengguna.edit', $pengguna),
        ];

        foreach ($halaman as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_admin_dapat_mengelola_berita_dan_pengumuman_dengan_unggahan_gambar(): void
    {
        $admin = $this->admin();
        $gambarLama = UploadedFile::fake()->image('berita-lama.jpg', 640, 480);
        $gambarBaru = UploadedFile::fake()->image('berita-baru.png', 640, 480);

        $this->actingAs($admin)
            ->post(route('admin.berita.store'), $this->dataBerita([
                'judul' => 'Berita Pertama Kampus',
                'kutipan_teks' => 'Pendidikan bidan harus berkarakter.',
                'kutipan_sumber' => 'Direktur Kampus',
                'gambar' => $gambarLama,
            ]))
            ->assertRedirect(route('admin.berita.index'))
            ->assertSessionHas('status');

        $pertama = Post::where('tipe', Post::TIPE_BERITA)->firstOrFail();
        $this->assertSame('berita-pertama-kampus', $pertama->slug);
        $this->assertSame($admin->id, $pertama->user_id);
        $this->assertSame(Post::STATUS_PUBLISHED, $pertama->status);
        $this->assertNotNull($pertama->published_at);
        $this->assertStringStartsWith('uploads/berita/', $pertama->gambar);
        Storage::disk('public')->assertExists($pertama->gambar);

        // Judul sama tanpa slug menghasilkan slug unik berikutnya.
        $this->actingAs($admin)
            ->post(route('admin.berita.store'), $this->dataBerita([
                'judul' => 'Berita Pertama Kampus',
                'status' => Post::STATUS_DRAFT,
            ]))
            ->assertRedirect(route('admin.berita.index'));

        $kedua = Post::where('tipe', Post::TIPE_BERITA)->where('id', '!=', $pertama->id)->firstOrFail();
        $this->assertSame('berita-pertama-kampus-2', $kedua->slug);
        $this->assertSame(Post::STATUS_DRAFT, $kedua->status);

        // Slug yang sudah dipakai ditolak oleh validasi.
        $this->actingAs($admin)
            ->from(route('admin.berita.create'))
            ->post(route('admin.berita.store'), $this->dataBerita([
                'judul' => 'Judul Lain',
                'slug' => 'berita-pertama-kampus',
            ]))
            ->assertRedirect(route('admin.berita.create'))
            ->assertSessionHasErrors('slug');

        $this->assertSame(2, Post::where('tipe', Post::TIPE_BERITA)->count());

        // Validasi field wajib berbahasa Indonesia.
        $this->actingAs($admin)
            ->from(route('admin.berita.create'))
            ->post(route('admin.berita.store'), [
                'judul' => '',
                'ringkasan' => '',
                'isi' => '',
                'gambar' => UploadedFile::fake()->create('dokumen.pdf', 50, 'application/pdf'),
            ])
            ->assertSessionHasErrors(['judul', 'ringkasan', 'isi', 'gambar']);

        // Pencarian daftar admin dan pembaruan dengan penggantian gambar.
        $this->actingAs($admin)
            ->get(route('admin.berita.index', ['q' => 'Pertama']))
            ->assertOk()
            ->assertSee('Berita Pertama Kampus');

        $this->actingAs($admin)
            ->put(route('admin.berita.update', $pertama), $this->dataBerita([
                'judul' => 'Berita Pertama Diperbarui',
                'slug' => '',
                'gambar' => $gambarBaru,
            ]))
            ->assertRedirect(route('admin.berita.index'));

        $pertama->refresh();
        $this->assertSame('Berita Pertama Diperbarui', $pertama->judul);
        $this->assertSame('berita-pertama-diperbarui', $pertama->slug);
        $this->assertStringStartsWith('uploads/berita/', $pertama->gambar);
        Storage::disk('public')->assertExists($pertama->gambar);
        Storage::disk('public')->assertMissing('uploads/berita/berita-lama.jpg');

        // Pengumuman memakai alur CRUD yang sama dengan tipe berbeda.
        $this->actingAs($admin)
            ->post(route('admin.pengumuman.store'), $this->dataBerita([
                'judul' => 'Jadwal KRS Semester Genap',
                'kategori' => 'Akademik',
                'status' => Post::STATUS_PUBLISHED,
            ]))
            ->assertRedirect(route('admin.pengumuman.index'));

        $pengumuman = Post::where('tipe', Post::TIPE_PENGUMUMAN)->firstOrFail();
        $this->assertSame('jadwal-krs-semester-genap', $pengumuman->slug);

        // Berita tidak dapat dibuka lewat rute sunting pengumuman dan sebaliknya.
        $this->actingAs($admin)->get(route('admin.berita.edit', $pengumuman))->assertNotFound();
        $this->actingAs($admin)->get(route('admin.pengumuman.edit', $pertama))->assertNotFound();

        $this->actingAs($admin)
            ->put(route('admin.pengumuman.update', $pengumuman), $this->dataBerita([
                'judul' => 'Jadwal KRS Diperbarui',
                'status' => Post::STATUS_DRAFT,
            ]))
            ->assertRedirect(route('admin.pengumuman.index'));
        $pengumuman->refresh();
        $this->assertSame(Post::STATUS_DRAFT, $pengumuman->status);
        $this->assertSame('jadwal-krs-diperbarui', $pengumuman->slug);

        $this->actingAs($admin)
            ->delete(route('admin.pengumuman.destroy', $pengumuman))
            ->assertRedirect(route('admin.pengumuman.index'));
        $this->assertDatabaseMissing('posts', ['id' => $pengumuman->id]);

        $pathGambar = $pertama->gambar;
        $this->actingAs($admin)
            ->delete(route('admin.berita.destroy', $pertama))
            ->assertRedirect(route('admin.berita.index'));
        $this->assertDatabaseMissing('posts', ['id' => $pertama->id]);
        Storage::disk('public')->assertMissing($pathGambar);
    }

    public function test_admin_dapat_mengelola_pengabdian_masyarakat_dan_pencariannya(): void
    {
        $admin = $this->admin();
        $gambar = UploadedFile::fake()->image('pengabdian.jpg', 640, 480);

        $this->actingAs($admin)
            ->post(route('admin.pengabdian.store'), $this->dataPengabdian([
                'judul' => 'Posyandu Melati Ceria',
                'lokasi' => 'Desa Harjobinangun',
                'gambar' => $gambar,
            ]))
            ->assertRedirect(route('admin.pengabdian.index'))
            ->assertSessionHas('status');

        $kegiatan = CommunityService::firstOrFail();
        $this->assertSame('posyandu-melati-ceria', $kegiatan->slug);
        $this->assertSame(45, $kegiatan->jumlah_peserta);
        $this->assertStringStartsWith('uploads/pengabdian/', $kegiatan->gambar);
        Storage::disk('public')->assertExists($kegiatan->gambar);

        $this->actingAs($admin)
            ->get(route('admin.pengabdian.index', ['q' => 'Harjobinangun']))
            ->assertOk()
            ->assertSee('Posyandu Melati Ceria');

        $this->actingAs($admin)
            ->from(route('admin.pengabdian.create'))
            ->post(route('admin.pengabdian.store'), $this->dataPengabdian([
                'judul' => '',
                'lokasi' => '',
                'penanggung_jawab' => '',
                'tanggal_mulai' => '2026-12-12',
                'tanggal_selesai' => '2026-12-10',
            ]))
            ->assertSessionHasErrors(['judul', 'lokasi', 'penanggung_jawab', 'tanggal_selesai']);

        $this->actingAs($admin)
            ->put(route('admin.pengabdian.update', $kegiatan), $this->dataPengabdian([
                'judul' => 'Posyandu Melati Diperbarui',
                'lokasi' => 'Desa Sukamaju',
                'status' => CommunityService::STATUS_DRAFT,
            ]))
            ->assertRedirect(route('admin.pengabdian.index'));

        $kegiatan->refresh();
        $this->assertSame('Posyandu Melati Diperbarui', $kegiatan->judul);
        $this->assertSame('posyandu-melati-diperbarui', $kegiatan->slug);
        $this->assertSame(CommunityService::STATUS_DRAFT, $kegiatan->status);

        $path = $kegiatan->gambar;
        $this->actingAs($admin)
            ->delete(route('admin.pengabdian.destroy', $kegiatan))
            ->assertRedirect(route('admin.pengabdian.index'));
        $this->assertDatabaseMissing('community_services', ['id' => $kegiatan->id]);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_admin_dapat_mengelola_hero_slider_dan_mengganti_gambar(): void
    {
        $admin = $this->admin();
        $gambar = UploadedFile::fake()->image('hero.jpg', 1280, 720);

        $this->actingAs($admin)
            ->from(route('admin.hero-slider.create'))
            ->post(route('admin.hero-slider.store'), [
                'judul' => 'Slide Baru',
                'deskripsi' => 'Deskripsi slide baru.',
                'status' => HeroSlide::STATUS_PUBLISHED,
                'urutan' => 3,
            ])
            ->assertSessionHasErrors('gambar');

        $this->actingAs($admin)
            ->post(route('admin.hero-slider.store'), [
                'badge' => 'Pendaftaran',
                'judul' => 'Slide Baru Kampus',
                'deskripsi' => 'Deskripsi slide baru kampus.',
                'gambar' => $gambar,
                'gambar_alt' => 'Mahasiswi di kampus',
                'cta_utama_label' => 'Daftar Sekarang',
                'cta_utama_url' => '/program-studi',
                'cta_kedua_label' => '',
                'cta_kedua_url' => '',
                'urutan' => 3,
                'status' => HeroSlide::STATUS_PUBLISHED,
            ])
            ->assertRedirect(route('admin.hero-slider.index'));

        $slide = HeroSlide::firstOrFail();
        $this->assertSame('Slide Baru Kampus', $slide->judul);
        $this->assertSame(3, $slide->urutan);
        Storage::disk('public')->assertExists($slide->gambar);

        $this->actingAs($admin)
            ->get(route('admin.hero-slider.index', ['q' => 'Baru Kampus']))
            ->assertOk()
            ->assertSee('Slide Baru Kampus');

        // Tanpa gambar baru, gambar lama tetap tersimpan.
        $this->actingAs($admin)
            ->put(route('admin.hero-slider.update', $slide), [
                'badge' => 'Pendaftaran Diperbarui',
                'judul' => 'Slide Baru Diperbarui',
                'deskripsi' => 'Deskripsi baru.',
                'gambar_alt' => 'Alt baru',
                'urutan' => 1,
                'status' => HeroSlide::STATUS_DRAFT,
            ])
            ->assertRedirect(route('admin.hero-slider.index'));

        $slide->refresh();
        $this->assertSame('Slide Baru Diperbarui', $slide->judul);
        $this->assertSame(HeroSlide::STATUS_DRAFT, $slide->status);

        // Tanpa unggahan baru, berkas gambar lama tidak berubah.
        $pathLama = $slide->gambar;
        $this->assertStringStartsWith('uploads/hero/', $pathLama);
        Storage::disk('public')->assertExists($pathLama);
        $gambarBaru = UploadedFile::fake()->image('hero-baru.webp', 1280, 720);
        $this->actingAs($admin)
            ->put(route('admin.hero-slider.update', $slide), [
                'judul' => 'Slide Baru Diperbarui',
                'deskripsi' => 'Deskripsi baru.',
                'gambar' => $gambarBaru,
                'status' => HeroSlide::STATUS_PUBLISHED,
            ])
            ->assertRedirect(route('admin.hero-slider.index'));

        $pathBaru = $slide->fresh()->gambar;
        $this->assertNotSame($pathLama, $pathBaru);
        Storage::disk('public')->assertMissing($pathLama);
        Storage::disk('public')->assertExists($pathBaru);

        $this->actingAs($admin)
            ->delete(route('admin.hero-slider.destroy', $slide))
            ->assertRedirect(route('admin.hero-slider.index'));
        $this->assertDatabaseMissing('hero_slides', ['id' => $slide->id]);
        Storage::disk('public')->assertMissing($pathBaru);
    }

    public function test_admin_dapat_mengelola_sambutan_dan_visi_misi(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.sambutan.edit'))
            ->assertOk()
            ->assertSee('Kelola Sambutan Pimpinan');

        $this->actingAs($admin)
            ->put(route('admin.sambutan.update'), [
                'judul' => 'Sambutan Direktur Baru',
                'subjudul' => 'Mendidik Bidan Tangguh',
                'isi' => "Paragraf sambutan pertama.\n\nParagraf sambutan kedua.",
                'gambar_alt' => 'Direktur kampus',
                'status' => Page::STATUS_PUBLISHED,
            ])
            ->assertRedirect(route('admin.sambutan.edit'));

        $sambutan = Page::where('slug', 'sambutan')->firstOrFail();
        $this->assertSame('Sambutan Direktur Baru', $sambutan->judul);
        $this->assertSame('Mendidik Bidan Tangguh', $sambutan->subjudul);

        $this->actingAs($admin)
            ->put(route('admin.visi-misi.update'), [
                'judul' => 'Visi Misi Kampus',
                'subjudul' => 'Arah kampus',
                'isi' => "Visi: Menjadi kampus kebidanan unggul.\n\nMisi: Menyelenggarakan pendidikan bermutu; Melaksanakan pengabdian masyarakat; Menanamkan etika profesi.",
                'status' => Page::STATUS_PUBLISHED,
            ])
            ->assertRedirect(route('admin.visi-misi.edit'));

        $visiMisi = Page::where('slug', 'visi-misi')->firstOrFail();
        $this->assertSame('Visi Misi Kampus', $visiMisi->judul);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Sambutan Direktur Baru')
            ->assertSee('Mendidik Bidan Tangguh')
            ->assertSee('Paragraf sambutan pertama.');

        $this->get(route('profil'))
            ->assertOk()
            ->assertSee('Menjadi kampus kebidanan unggul.')
            ->assertSee('Menyelenggarakan pendidikan bermutu')
            ->assertSee('Melaksanakan pengabdian masyarakat')
            ->assertSee('Menanamkan etika profesi');
    }

    public function test_admin_dapat_mengelola_program_studi(): void
    {
        $admin = $this->admin();
        $gambar = UploadedFile::fake()->image('prodi.jpg', 640, 480);

        $this->actingAs($admin)
            ->post(route('admin.program-studi.store'), [
                'nama' => 'Diploma III Kebidanan Cendekia',
                'jenjang' => 'D3',
                'gelar' => 'Ahli Madya Kebidanan (A.Md.Keb.)',
                'masa_studi' => '6 semester',
                'akreditasi' => 'Baik Sekali',
                'sk' => 'SK LAM-PTKes No. 0412/2025',
                'deskripsi' => "Deskripsi program studi.\n\nParagraf kedua.",
                'keunggulan' => "verified|Keunggulan Satu|Deskripsi keunggulan satu\nclinical_notes|Keunggulan Dua|Deskripsi keunggulan dua",
                'kompetensi' => "Kompetensi pertama\nKompetensi kedua",
                'prospek' => "Bidan di rumah sakit\nBidan desa",
                'catatan_pmb' => 'Informasi PMB melalui pengumuman resmi.',
                'gambar' => $gambar,
                'status' => StudyProgram::STATUS_PUBLISHED,
                'urutan' => 1,
            ])
            ->assertRedirect(route('admin.program-studi.index'));

        $program = StudyProgram::firstOrFail();
        $this->assertSame('diploma-iii-kebidanan-cendekia', $program->slug);
        $this->assertCount(2, $program->keunggulan);
        $this->assertSame('Keunggulan Satu', $program->keunggulan[0]['judul']);
        $this->assertSame(['Kompetensi pertama', 'Kompetensi kedua'], $program->kompetensi);
        $this->assertSame(['Bidan di rumah sakit', 'Bidan desa'], $program->prospek);
        Storage::disk('public')->assertExists($program->gambar);

        $this->actingAs($admin)
            ->from(route('admin.program-studi.create'))
            ->post(route('admin.program-studi.store'), [
                'nama' => 'Program Tidak Lengkap',
                'gelar' => '',
                'masa_studi' => '',
                'akreditasi' => '',
                'deskripsi' => '',
            ])
            ->assertSessionHasErrors(['gelar', 'masa_studi', 'akreditasi', 'deskripsi']);

        $this->actingAs($admin)
            ->get(route('admin.program-studi.index', ['q' => 'Cendekia']))
            ->assertOk()
            ->assertSee('Diploma III Kebidanan Cendekia');

        $this->get(route('program-studi'))
            ->assertOk()
            ->assertSee('Diploma III Kebidanan Cendekia')
            ->assertSee('Keunggulan Satu')
            ->assertSee('Kompetensi kedua');

        $this->actingAs($admin)
            ->put(route('admin.program-studi.update', $program), [
                'nama' => 'Diploma III Kebidanan Diperbarui',
                'gelar' => 'Ahli Madya Kebidanan',
                'masa_studi' => '3 tahun',
                'akreditasi' => 'Unggul',
                'deskripsi' => 'Deskripsi baru program studi.',
                'keunggulan' => 'verified|Keunggulan Baru|Deskripsi baru',
                'kompetensi' => 'Kompetensi baru',
                'prospek' => 'Prospek baru',
                'status' => StudyProgram::STATUS_PUBLISHED,
            ])
            ->assertRedirect(route('admin.program-studi.index'));

        $program->refresh();
        $this->assertSame('Diploma III Kebidanan Diperbarui', $program->nama);
        $this->assertSame('unggul', strtolower($program->akreditasi));

        $path = $program->gambar;
        $this->actingAs($admin)
            ->delete(route('admin.program-studi.destroy', $program))
            ->assertRedirect(route('admin.program-studi.index'));
        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_admin_dapat_mengelola_fasilitas_testimoni_dan_tautan(): void
    {
        $admin = $this->admin();

        // Fasilitas
        $gambar = UploadedFile::fake()->image('fasilitas.jpg', 640, 480);
        $this->actingAs($admin)
            ->post(route('admin.fasilitas.store'), [
                'nama' => 'Laboratorium Kebidanan Baru',
                'lokasi' => 'Gedung Cendekia Lantai 3',
                'deskripsi' => 'Laboratorium praktik kebidanan lengkap.',
                'gambar' => $gambar,
                'gambar_alt' => 'Laboratorium kebidanan',
                'urutan' => 2,
                'status' => Facility::STATUS_PUBLISHED,
            ])
            ->assertRedirect(route('admin.fasilitas.index'));

        $fasilitas = Facility::firstOrFail();
        $this->assertStringStartsWith('uploads/fasilitas/', $fasilitas->gambar);
        $this->get(route('fasilitas'))
            ->assertOk()
            ->assertSee('Laboratorium Kebidanan Baru');

        $this->actingAs($admin)
            ->put(route('admin.fasilitas.update', $fasilitas), [
                'nama' => 'Laboratorium Kebidanan Diperbarui',
                'lokasi' => 'Gedung Cendekia Lantai 3',
                'deskripsi' => 'Deskripsi laboratorium diperbarui.',
                'status' => Facility::STATUS_PUBLISHED,
                'urutan' => 1,
            ])
            ->assertRedirect(route('admin.fasilitas.index'));
        $this->assertSame('Laboratorium Kebidanan Diperbarui', $fasilitas->fresh()->nama);

        $pathFasilitas = $fasilitas->gambar;
        $this->actingAs($admin)
            ->delete(route('admin.fasilitas.destroy', $fasilitas))
            ->assertRedirect(route('admin.fasilitas.index'));
        Storage::disk('public')->assertMissing($pathFasilitas);

        // Testimoni (inisial otomatis bila dikosongkan)
        $this->actingAs($admin)
            ->post(route('admin.testimoni.store'), [
                'kutipan' => 'Kampus yang mendukung praktik klinik dengan baik.',
                'nama' => 'Siti Rahma',
                'peran' => 'Alumni Kebidanan',
                'inisial' => '',
                'warna' => 'primary',
                'urutan' => 1,
                'status' => Testimonial::STATUS_PUBLISHED,
            ])
            ->assertRedirect(route('admin.testimoni.index'));

        $testimoni = Testimonial::firstOrFail();
        $this->assertSame('SR', $testimoni->inisial);
        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Kampus yang mendukung praktik klinik dengan baik.');

        $this->actingAs($admin)
            ->put(route('admin.testimoni.update', $testimoni), [
                'kutipan' => 'Kutipan testimoni diperbarui.',
                'nama' => 'Siti Rahma',
                'peran' => 'Alumni Kebidanan',
                'inisial' => 'SR',
                'warna' => 'tertiary',
                'urutan' => 2,
                'status' => Testimonial::STATUS_DRAFT,
            ])
            ->assertRedirect(route('admin.testimoni.index'));
        $this->assertSame(Testimonial::STATUS_DRAFT, $testimoni->fresh()->status);

        $this->get(route('beranda'))->assertDontSee('Kutipan testimoni diperbarui.');

        $this->actingAs($admin)
            ->delete(route('admin.testimoni.destroy', $testimoni))
            ->assertRedirect(route('admin.testimoni.index'));
        $this->assertDatabaseMissing('testimonials', ['id' => $testimoni->id]);

        // Tautan footer: hanya published yang tampil di portal publik.
        $this->actingAs($admin)
            ->post(route('admin.tautan.store'), [
                'label' => 'SIAKAD Terpadu',
                'url' => 'https://siakad.cendekiamedika.ac.id',
                'kategori' => 'Layanan Akademik',
                'urutan' => 1,
                'status' => SiteLink::STATUS_PUBLISHED,
            ])
            ->assertRedirect(route('admin.tautan.index'));

        $this->actingAs($admin)
            ->post(route('admin.tautan.store'), [
                'label' => 'Tautan Draf Tersembunyi',
                'url' => 'https://draf.example.com',
                'kategori' => 'Lainnya',
                'urutan' => 2,
                'status' => SiteLink::STATUS_DRAFT,
            ])
            ->assertRedirect(route('admin.tautan.index'));

        $tautan = SiteLink::where('label', 'SIAKAD Terpadu')->firstOrFail();
        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('SIAKAD Terpadu')
            ->assertSee('https://siakad.cendekiamedika.ac.id')
            ->assertDontSee('Tautan Draf Tersembunyi');

        $this->actingAs($admin)
            ->put(route('admin.tautan.update', $tautan), [
                'label' => 'SIAKAD Terpadu Diperbarui',
                'url' => 'https://siakad.cendekiamedika.ac.id',
                'kategori' => 'Layanan Akademik',
                'urutan' => 1,
                'status' => SiteLink::STATUS_PUBLISHED,
            ])
            ->assertRedirect(route('admin.tautan.index'));
        $this->assertSame('SIAKAD Terpadu Diperbarui', $tautan->fresh()->label);

        $this->actingAs($admin)
            ->delete(route('admin.tautan.destroy', $tautan))
            ->assertRedirect(route('admin.tautan.index'));
        $this->assertDatabaseMissing('site_links', ['id' => $tautan->id]);
    }

    public function test_admin_dapat_mengelola_pengguna_dan_tidak_dapat_menghapus_diri_sendiri(): void
    {
        $admin = $this->admin();
        $sandiAwal = Hash::make('RahasiaAwal123');

        $this->actingAs($admin)
            ->post(route('admin.pengguna.store'), [
                'name' => 'Editor Baru',
                'email' => 'editor.baru@cendekiamedika.ac.id',
                'role' => User::ROLE_EDITOR,
                'password' => 'RahasiaBaru123',
            ])
            ->assertRedirect(route('admin.pengguna.index'));

        $pengguna = User::where('email', 'editor.baru@cendekiamedika.ac.id')->firstOrFail();
        $this->assertTrue(Hash::check('RahasiaBaru123', $pengguna->password));
        $this->assertSame(User::ROLE_EDITOR, $pengguna->role);

        $this->actingAs($admin)
            ->from(route('admin.pengguna.create'))
            ->post(route('admin.pengguna.store'), [
                'name' => 'Email Ganda',
                'email' => 'editor.baru@cendekiamedika.ac.id',
                'role' => User::ROLE_ADMIN,
                'password' => 'pendek',
            ])
            ->assertSessionHasErrors(['email', 'password']);

        $this->actingAs($admin)
            ->get(route('admin.pengguna.index', ['q' => 'Editor Baru']))
            ->assertOk()
            ->assertSee('editor.baru@cendekiamedika.ac.id');

        // Kata sandi kosong saat pembaruan tidak mengubah kata sandi lama.
        $this->actingAs($admin)
            ->put(route('admin.pengguna.update', $pengguna), [
                'name' => 'Editor Diperbarui',
                'email' => 'editor.baru@cendekiamedika.ac.id',
                'role' => User::ROLE_ADMIN,
                'password' => '',
            ])
            ->assertRedirect(route('admin.pengguna.index'));

        $pengguna->refresh();
        $this->assertSame('Editor Diperbarui', $pengguna->name);
        $this->assertSame(User::ROLE_ADMIN, $pengguna->role);
        $this->assertTrue(Hash::check('RahasiaBaru123', $pengguna->password));

        $this->actingAs($admin)
            ->put(route('admin.pengguna.update', $pengguna), [
                'name' => 'Editor Diperbarui',
                'email' => 'editor.baru@cendekiamedika.ac.id',
                'role' => User::ROLE_ADMIN,
                'password' => 'RahasiaGanti456',
            ])
            ->assertRedirect(route('admin.pengguna.index'));
        $this->assertTrue(Hash::check('RahasiaGanti456', $pengguna->fresh()->password));

        $this->actingAs($admin)
            ->delete(route('admin.pengguna.destroy', $admin))
            ->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $this->actingAs($admin)
            ->delete(route('admin.pengguna.destroy', $pengguna))
            ->assertRedirect(route('admin.pengguna.index'));
        $this->assertDatabaseMissing('users', ['id' => $pengguna->id]);
    }

    public function test_editor_hanya_dapat_mengakses_berita_dan_pengumuman(): void
    {
        $editor = $this->editor();
        $admin = $this->admin();

        $this->actingAs($editor)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('Hero Slider')
            ->assertDontSee('Manajemen Pengguna');

        $this->actingAs($editor)->get(route('admin.berita.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.berita.create'))->assertOk();
        $this->actingAs($editor)->get(route('admin.pengumuman.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.pengumuman.create'))->assertOk();

        $this->actingAs($editor)
            ->post(route('admin.berita.store'), $this->dataBerita([
                'judul' => 'Berita Dari Editor',
            ]))
            ->assertRedirect(route('admin.berita.index'));

        $beritaEditor = Post::where('judul', 'Berita Dari Editor')->firstOrFail();
        $this->assertSame($editor->id, $beritaEditor->user_id);
        $this->assertSame(Post::TIPE_BERITA, $beritaEditor->tipe);

        $this->actingAs($editor)
            ->put(route('admin.berita.update', $beritaEditor), $this->dataBerita([
                'judul' => 'Berita Editor Diperbarui',
            ]))
            ->assertRedirect(route('admin.berita.index'));

        $this->actingAs($editor)
            ->post(route('admin.pengumuman.store'), $this->dataBerita([
                'judul' => 'Pengumuman Dari Editor',
            ]))
            ->assertRedirect(route('admin.pengumuman.index'));

        $pengumumanEditor = Post::where('judul', 'Pengumuman Dari Editor')->firstOrFail();
        $this->actingAs($editor)
            ->delete(route('admin.pengumuman.destroy', $pengumumanEditor))
            ->assertRedirect(route('admin.pengumuman.index'));

        $pengabdian = CommunityService::factory()->create();
        $slide = HeroSlide::factory()->create();
        $program = StudyProgram::factory()->create();
        $fasilitas = Facility::factory()->create();
        $testimoni = Testimonial::factory()->create();
        $tautan = SiteLink::factory()->create();
        $pengguna = User::factory()->create();

        $terlarang = [
            route('admin.hero-slider.index'),
            route('admin.hero-slider.create'),
            route('admin.hero-slider.edit', $slide),
            route('admin.sambutan.edit'),
            route('admin.visi-misi.edit'),
            route('admin.program-studi.index'),
            route('admin.program-studi.create'),
            route('admin.program-studi.edit', $program),
            route('admin.fasilitas.index'),
            route('admin.fasilitas.create'),
            route('admin.fasilitas.edit', $fasilitas),
            route('admin.testimoni.index'),
            route('admin.testimoni.create'),
            route('admin.testimoni.edit', $testimoni),
            route('admin.tautan.index'),
            route('admin.tautan.create'),
            route('admin.tautan.edit', $tautan),
            route('admin.pengabdian.index'),
            route('admin.pengabdian.create'),
            route('admin.pengabdian.edit', $pengabdian),
            route('admin.pengguna.index'),
            route('admin.pengguna.create'),
            route('admin.pengguna.edit', $pengguna),
        ];

        foreach ($terlarang as $url) {
            $this->actingAs($editor)->get($url)->assertForbidden();
        }

        $this->actingAs($editor)
            ->post(route('admin.pengabdian.store'), $this->dataPengabdian())
            ->assertForbidden();
        $this->actingAs($editor)
            ->put(route('admin.sambutan.update'), [
                'judul' => 'Tidak Boleh',
                'isi' => 'Tidak boleh diubah editor.',
            ])
            ->assertForbidden();
        $this->actingAs($editor)
            ->post(route('admin.pengguna.store'), [
                'name' => 'Tidak Boleh',
                'email' => 'tidak.boleh@example.com',
                'role' => User::ROLE_ADMIN,
                'password' => 'Rahasia12345',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('community_services', ['judul' => $this->dataPengabdian()['judul']]);
        $this->assertDatabaseMissing('users', ['email' => 'tidak.boleh@example.com']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Hero Slider')
            ->assertSee('Manajemen Pengguna');
    }

    public function test_halaman_publik_menampilkan_konten_dari_database(): void
    {
        $penulis = $this->admin();

        HeroSlide::factory()->create([
            'judul' => 'Hero Dari Database',
            'gambar' => 'hero_midwifery_students.jpg',
            'status' => HeroSlide::STATUS_PUBLISHED,
        ]);
        HeroSlide::factory()->draft()->create(['judul' => 'Hero Draf Tersembunyi']);

        Page::factory()->create([
            'slug' => 'profil',
            'judul' => 'Profil Kampus Database',
            'subjudul' => 'Deskripsi singkat profil database.',
            'isi' => "Sejarah kampus dari database.\n\nParagraf sejarah kedua.",
            'status' => Page::STATUS_PUBLISHED,
        ]);

        $berita = Post::factory()->berita()->published()->create([
            'user_id' => $penulis->id,
            'judul' => 'Berita Database Utama',
            'slug' => 'berita-database-utama',
            'kategori' => 'Kemitraan',
            'ringkasan' => 'Ringkasan berita database utama.',
            'isi' => "Isi berita paragraf satu.\n\nIsi berita paragraf dua.",
            'kutipan_teks' => 'Kutipan dari database.',
            'kutipan_sumber' => 'Narasumber Database',
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);
        Post::factory()->berita()->draft()->create([
            'user_id' => $penulis->id,
            'judul' => 'Berita Draf Tersembunyi',
            'slug' => 'berita-draf-tersembunyi',
        ]);

        Post::factory()->pengumuman()->published()->create([
            'user_id' => $penulis->id,
            'judul' => 'Pengumuman Database',
            'slug' => 'pengumuman-database',
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        StudyProgram::factory()->create([
            'nama' => 'Prodi Database Kebidanan',
            'status' => StudyProgram::STATUS_PUBLISHED,
        ]);

        Facility::factory()->create([
            'nama' => 'Fasilitas Database',
            'status' => Facility::STATUS_PUBLISHED,
        ]);

        Testimonial::factory()->create([
            'nama' => 'Testimoni Database',
            'kutipan' => 'Kutipan testimoni dari database.',
            'status' => Testimonial::STATUS_PUBLISHED,
        ]);

        SiteLink::factory()->create([
            'label' => 'Tautan Database Footer',
            'url' => 'https://footer.example.com',
            'kategori' => 'Layanan Akademik',
            'status' => SiteLink::STATUS_PUBLISHED,
        ]);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Hero Dari Database')
            ->assertDontSee('Hero Draf Tersembunyi')
            ->assertSee('Berita Database Utama')
            ->assertDontSee('Berita Draf Tersembunyi')
            ->assertSee('Pengumuman Database')
            ->assertSee('Prodi Database Kebidanan')
            ->assertSee('Fasilitas Database')
            ->assertSee('Kutipan testimoni dari database.')
            ->assertSee('Tautan Database Footer');

        $this->get(route('profil'))
            ->assertOk()
            ->assertSee('Profil Kampus Database')
            ->assertSee('Sejarah kampus dari database.')
            ->assertSee('Paragraf sejarah kedua.');

        $this->get(route('berita.index'))
            ->assertOk()
            ->assertSee('Berita Database Utama')
            ->assertDontSee('Berita Draf Tersembunyi');

        $this->get(route('berita.index', ['q' => 'Database Utama']))
            ->assertOk()
            ->assertSee('Berita Database Utama');

        $this->get(route('berita.index', ['kategori' => 'Kemitraan']))
            ->assertOk()
            ->assertSee('Berita Database Utama');

        $this->get(route('berita.index', ['q' => 'tidak-ada-yang-cocok']))
            ->assertOk()
            ->assertSee('Berita tidak ditemukan');

        $this->get(route('berita.show', $berita->slug))
            ->assertOk()
            ->assertSee('Berita Database Utama')
            ->assertSee('Isi berita paragraf satu.')
            ->assertSee('Isi berita paragraf dua.')
            ->assertSee('Kutipan dari database.')
            ->assertSee('Narasumber Database');

        $this->get(route('berita.show', 'berita-draf-tersembunyi'))->assertNotFound();

        $this->get(route('program-studi'))
            ->assertOk()
            ->assertSee('Prodi Database Kebidanan');

        $this->get(route('fasilitas'))
            ->assertOk()
            ->assertSee('Fasilitas Database');
    }

    public function test_pengabdian_publik_hanya_menampilkan_yang_published_dan_dapat_dicari_berdasarkan_judul_atau_lokasi(): void
    {
        $published = CommunityService::factory()->published()->create([
            'judul' => 'Kelas Ibu Hamil Cendekia',
            'slug' => 'kelas-ibu-hamil-cendekia',
            'lokasi' => 'Desa Sukamaju',
            'deskripsi' => "Deskripsi pengabdian pertama.\n\nDeskripsi pengabdian kedua.",
            'tanggal_mulai' => '2026-12-10',
            'tanggal_selesai' => '2026-12-10',
            'status' => CommunityService::STATUS_PUBLISHED,
        ]);

        $draft = CommunityService::factory()->draft()->create([
            'judul' => 'Kegiatan Draf Rahasia',
            'slug' => 'kegiatan-draf-rahasia',
            'lokasi' => 'Lokasi Tersembunyi',
        ]);

        $this->get(route('pengabdian.index'))
            ->assertOk()
            ->assertSee('Kelas Ibu Hamil Cendekia')
            ->assertDontSee('Kegiatan Draf Rahasia')
            ->assertDontSee('Lokasi Tersembunyi');

        $this->get(route('pengabdian.index', ['q' => 'Cendekia']))
            ->assertOk()
            ->assertSee('Kelas Ibu Hamil Cendekia')
            ->assertDontSee('Kegiatan Draf Rahasia');

        $this->get(route('pengabdian.index', ['q' => 'Sukamaju']))
            ->assertOk()
            ->assertSee('Kelas Ibu Hamil Cendekia')
            ->assertDontSee('Kegiatan Draf Rahasia');

        $this->get(route('pengabdian.index', ['q' => 'Tersembunyi']))
            ->assertOk()
            ->assertSee('Kegiatan tidak ditemukan')
            ->assertDontSee('Kegiatan Draf Rahasia');

        $this->get(route('pengabdian.show', $published->slug))
            ->assertOk()
            ->assertSee('Kelas Ibu Hamil Cendekia')
            ->assertSee('Deskripsi pengabdian pertama.')
            ->assertSee('Deskripsi pengabdian kedua.')
            ->assertSee('Desa Sukamaju');

        $this->get(route('pengabdian.show', $draft->slug))->assertNotFound();

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Kelas Ibu Hamil Cendekia')
            ->assertDontSee('Kegiatan Draf Rahasia');
    }

    public function test_semua_halaman_publik_dapat_dibuka_dengan_data_seeder(): void
    {
        $this->seed();

        $berita = Post::published()->where('tipe', Post::TIPE_BERITA)->firstOrFail();
        $kegiatan = CommunityService::published()->firstOrFail();

        $this->get(route('beranda'))->assertOk()->assertSee($berita->judul);
        $this->get(route('profil'))->assertOk()->assertSee('Visi');
        $this->get(route('program-studi'))->assertOk()->assertSee('Kebidanan');
        $this->get(route('fasilitas'))->assertOk()->assertSee('Laboratorium');
        $this->get(route('berita.index'))->assertOk()->assertSee($berita->judul);
        $this->get(route('berita.index', ['page' => 2]))->assertOk();
        $this->get(route('berita.show', $berita->slug))->assertOk()->assertSee($berita->judul);
        $this->get(route('pengabdian.index'))->assertOk()->assertSee($kegiatan->judul);
        $this->get(route('pengabdian.index', ['q' => 'Kelas']))->assertOk()->assertSee('Kelas Ibu Hamil');
        $this->get(route('pengabdian.show', $kegiatan->slug))->assertOk()->assertSee($kegiatan->judul);
    }

    public function test_daftar_admin_menggunakan_paginasi_dan_pencarian(): void
    {
        $admin = $this->admin();

        for ($i = 1; $i <= 12; $i++) {
            $tanggal = sprintf('2026-12-%02d', $i);

            CommunityService::factory()->create([
                'judul' => 'Kegiatan Uji Paginasi '.$i,
                'slug' => 'kegiatan-uji-paginasi-'.$i,
                'lokasi' => 'Lokasi Uji '.$i,
                'tanggal_mulai' => $tanggal,
                'tanggal_selesai' => $tanggal,
                'status' => CommunityService::STATUS_PUBLISHED,
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.pengabdian.index'))
            ->assertOk()
            ->assertSee('Kegiatan Uji Paginasi 12')
            ->assertSee('Berikutnya');

        $this->actingAs($admin)
            ->get(route('admin.pengabdian.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Kegiatan Uji Paginasi 1')
            ->assertSee('Sebelumnya');

        $this->actingAs($admin)
            ->get(route('admin.pengabdian.index', ['q' => 'Paginasi 7']))
            ->assertOk()
            ->assertSee('Kegiatan Uji Paginasi 7')
            ->assertDontSee('Kegiatan Uji Paginasi 8');
    }
}
