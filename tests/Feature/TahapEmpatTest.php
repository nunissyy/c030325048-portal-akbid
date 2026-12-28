<?php

namespace Tests\Feature;

use App\Models\CommunityService;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TahapEmpatTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    private function editor(): User
    {
        return User::factory()->editor()->create();
    }

    /**
     * (1) Beranda portal dapat dibuka oleh pengunjung.
     */
    public function test_beranda_dapat_terbuka(): void
    {
        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Akademi Kebidanan Cendekia Medika');
    }

    /**
     * (2) Tamu tidak dapat membuka area admin dan diarahkan ke halaman login.
     */
    public function test_tamu_tidak_dapat_membuka_area_admin(): void
    {
        $this->get('/admin/dashboard')
            ->assertRedirect(route('login'));

        $this->get('/admin/pengabdian')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    /**
     * (3) Editor ditolak dengan status 403 pada manajemen pengguna.
     */
    public function test_editor_mendapat_403_pada_manajemen_pengguna(): void
    {
        $editor = $this->editor();

        $this->actingAs($editor)
            ->get(route('admin.pengguna.index'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->get(route('admin.pengguna.create'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->post(route('admin.pengguna.store'), [
                'name' => 'Pengguna Baru',
                'email' => 'pengguna.baru@cendekiamedika.ac.id',
                'role' => User::ROLE_EDITOR,
                'password' => 'RahasiaBaru123',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('users', [
            'email' => 'pengguna.baru@cendekiamedika.ac.id',
        ]);
    }

    /**
     * (4) Admin dapat menambahkan kegiatan pengabdian masyarakat baru.
     */
    public function test_admin_dapat_menambah_kegiatan_pengabdian(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.pengabdian.store'), [
                'judul' => 'Penyuluhan Gizi Ibu Hamil',
                'kategori' => 'Kesehatan Ibu',
                'ringkasan' => 'Edukasi gizi seimbang bagi ibu hamil di desa binaan.',
                'deskripsi' => "Kegiatan penyuluhan gizi berlangsung di balai desa.\n\nIbu hamil mendapatkan materi gizi seimbang.",
                'lokasi' => 'Desa Sukamaju',
                'tanggal_mulai' => '2026-12-15',
                'tanggal_selesai' => '2026-12-16',
                'penanggung_jawab' => 'Bdn. Sri Lestari, M.Keb.',
                'mitra' => 'Puskesmas Melati',
                'jumlah_peserta' => 40,
                'peserta_rincian' => '40 ibu hamil',
                'status' => CommunityService::STATUS_PUBLISHED,
            ])
            ->assertRedirect(route('admin.pengabdian.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('community_services', [
            'judul' => 'Penyuluhan Gizi Ibu Hamil',
            'slug' => 'penyuluhan-gizi-ibu-hamil',
            'lokasi' => 'Desa Sukamaju',
            'status' => CommunityService::STATUS_PUBLISHED,
        ]);
    }

    /**
     * (5) Kegiatan pengabdian berstatus draft tidak tampil di halaman publik.
     */
    public function test_kegiatan_draft_tidak_tampil_di_publik(): void
    {
        $draft = CommunityService::factory()->draft()->create([
            'judul' => 'Kegiatan Draf Internal',
            'slug' => 'kegiatan-draf-internal',
            'lokasi' => 'Lokasi Internal',
        ]);

        $publik = CommunityService::factory()->published()->create([
            'judul' => 'Kegiatan Terbit Publik',
            'slug' => 'kegiatan-terbit-publik',
        ]);

        $this->get(route('pengabdian.index'))
            ->assertOk()
            ->assertSee($publik->judul)
            ->assertDontSee($draft->judul);

        $this->get(route('pengabdian.show', $draft->slug))
            ->assertNotFound();

        $this->get(route('pengabdian.show', $publik->slug))
            ->assertOk()
            ->assertSee($publik->judul);
    }
}
