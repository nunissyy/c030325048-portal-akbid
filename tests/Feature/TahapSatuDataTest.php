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
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TahapSatuDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_migrasi_membuat_semua_tabel_yang_dibutuhkan(): void
    {
        $tabel = [
            'users',
            'posts',
            'pages',
            'study_programs',
            'facilities',
            'hero_slides',
            'testimonials',
            'site_links',
            'community_services',
        ];

        foreach ($tabel as $nama) {
            $this->assertTrue(Schema::hasTable($nama), "Tabel {$nama} seharusnya tersedia.");
        }

        $this->assertTrue(Schema::hasColumn('users', 'role'));
    }

    public function test_seeder_mengisi_data_contoh_dan_akun_sesuai_env(): void
    {
        $this->seed();

        $admin = User::where('email', env('ADMIN_EMAIL'))->firstOrFail();
        $editor = User::where('role', User::ROLE_EDITOR)->firstOrFail();

        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertTrue(Hash::check((string) env('ADMIN_PASSWORD'), $admin->password));
        $this->assertSame(env('EDITOR_EMAIL'), $editor->email);
        $this->assertTrue(Hash::check((string) env('EDITOR_PASSWORD'), $editor->password));

        $this->assertSame(1, StudyProgram::published()->count());
        $this->assertSame('Diploma III (D3) Kebidanan', StudyProgram::firstOrFail()->nama);
        $this->assertGreaterThanOrEqual(4, Facility::published()->count());

        $namaFasilitas = Facility::pluck('nama')->implode(' | ');
        foreach (['Laboratorium Keterampilan Kebidanan', 'Ruang Kelas', 'Perpustakaan', 'Asrama'] as $kataKunci) {
            $this->assertStringContainsString($kataKunci, $namaFasilitas);
        }

        $this->assertGreaterThanOrEqual(6, CommunityService::published()->count());
        $this->assertSame(1, CommunityService::where('status', CommunityService::STATUS_DRAFT)->count());

        $judulPengabdian = CommunityService::pluck('judul')->implode(' | ');
        foreach (['Kelas Ibu Hamil', 'Posyandu', 'Gizi Ibu Hamil', 'ASI Eksklusif'] as $kataKunci) {
            $this->assertStringContainsString($kataKunci, $judulPengabdian);
        }

        $this->assertGreaterThanOrEqual(3, Page::published()->count());
        $this->assertGreaterThanOrEqual(8, Post::published()->where('tipe', Post::TIPE_BERITA)->count());
        $this->assertGreaterThanOrEqual(3, Post::published()->where('tipe', Post::TIPE_PENGUMUMAN)->count());
    }

    public function test_relasi_user_dan_post_serta_scope_published(): void
    {
        $user = User::factory()->admin()->create();
        $post = Post::factory()->berita()->draft()->create(['user_id' => $user->id]);

        $this->assertTrue($post->author->is($user));
        $this->assertSame(1, $user->posts()->count());
        $this->assertSame(0, Post::published()->count());

        $post->update(['status' => Post::STATUS_PUBLISHED]);
        $this->assertSame(1, Post::published()->count());
    }

    public function test_scope_published_dan_pencarian_pengabdian(): void
    {
        CommunityService::factory()->published()->create([
            'judul' => 'Kelas Ibu Hamil di Balai Desa',
            'slug' => 'kelas-ibu-hamil-test',
            'lokasi' => 'Balai Desa Sukamaju',
        ]);

        CommunityService::factory()->draft()->create([
            'judul' => 'Kegiatan Draf Posyandu',
            'slug' => 'kegiatan-draf-test',
            'lokasi' => 'Posyandu Tersembunyi',
        ]);

        $this->assertSame(1, CommunityService::published()->count());
        $this->assertSame(1, CommunityService::published()->cari('kelas ibu')->count());
        $this->assertSame(1, CommunityService::published()->cari('SUKAMAJU')->count());
        $this->assertSame(0, CommunityService::published()->cari('tersembunyi')->count());
    }

    public function test_factory_semua_model_dapat_membuat_data(): void
    {
        $program = StudyProgram::factory()->create();
        $this->assertIsArray($program->fresh()->keunggulan);

        $layanan = CommunityService::factory()->create();
        $this->assertNotNull($layanan->fresh()->tanggal_mulai);
        $this->assertIsInt($layanan->fresh()->jumlah_peserta);

        Page::factory()->create();
        Facility::factory()->create();
        HeroSlide::factory()->create();
        Testimonial::factory()->create();
        SiteLink::factory()->create();

        $this->assertSame(1, Page::count());
        $this->assertSame(1, Facility::count());
        $this->assertSame(1, HeroSlide::count());
        $this->assertSame(1, Testimonial::count());
        $this->assertSame(1, SiteLink::count());
    }
}
