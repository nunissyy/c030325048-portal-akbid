<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class TahapDuaAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_tersedia_tanpa_registrasi_publik(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk Panel Admin')
            ->assertDontSee('Daftar Akun');

        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Pendaftar Liar',
            'email' => 'liar@example.com',
            'password' => 'rahasia123',
        ])->assertNotFound();

        $this->assertFalse(Route::has('register'));
        $this->assertDatabaseMissing('users', ['email' => 'liar@example.com']);
    }

    public function test_admin_dapat_login_dan_membuka_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@cendekiamedika.ac.id',
            'password' => Hash::make('Rahasia2026!'),
        ]);

        $this->post(route('login.store'), [
            'email' => 'admin@cendekiamedika.ac.id',
            'password' => 'Rahasia2026!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee($admin->name);
    }

    public function test_login_dengan_email_dan_kata_sandi_kosong_masuk_sebagai_admin(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->editor()->create();

        $this->post(route('login.store'), [
            'email' => '',
            'password' => '',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee($admin->name);
    }

    public function test_login_tanpa_kredensial_gagal_jika_akun_admin_belum_ada(): void
    {
        User::factory()->editor()->create();

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => '',
                'password' => '',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_dengan_kredensial_salah_ditolak(): void
    {
        $user = User::factory()->editor()->create([
            'email' => 'editor@cendekiamedika.ac.id',
            'password' => Hash::make('Rahasia2026!'),
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'kata-sandi-salah',
            ])
            ->assertRedirect(route('login'));

        $this->assertGuest();

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Email atau kata sandi yang Anda masukkan salah.')
            ->assertSee($user->email);
    }

    public function test_validasi_form_login_berbahasa_indonesia(): void
    {
        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'bukan-email',
                'password' => '',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_percobaan_login_dibatasi_setelah_lima_kali_gagal(): void
    {
        $user = User::factory()->admin()->create([
            'email' => 'admin@cendekiamedika.ac.id',
            'password' => Hash::make('Rahasia2026!'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'kata-sandi-salah',
            ])->assertSessionHasErrors('email');
        }

        $this->assertGuest();

        // Percobaan keenam harus dikunci meskipun kata sandinya benar.
        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'Rahasia2026!',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertStringContainsString(
            'Terlalu banyak percobaan masuk',
            (string) session('errors')->first('email')
        );
    }

    public function test_tamu_diarahkan_ke_login_dari_area_admin(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.pengguna.index'))->assertRedirect(route('login'));
    }

    public function test_pengguna_yang_sudah_login_diarahkan_dari_halaman_login(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('login'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_logout_mengakhiri_sesi(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('logout'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $this->assertGuest();

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_editor_mendapat_403_pada_manajemen_pengguna(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.pengguna.index'))
            ->assertForbidden();

        $this->assertFalse($editor->can('viewAny', User::class));
        $this->assertFalse($editor->can('create', User::class));
        $this->assertFalse($editor->can('update', $editor));
        $this->assertFalse($editor->can('delete', $editor));
    }

    public function test_editor_dapat_membuka_dashboard_tetapi_tanpa_menu_pengguna(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertDontSee('Manajemen Pengguna');
    }

    public function test_admin_dapat_membuka_manajemen_pengguna(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin Utama']);
        $editor = User::factory()->editor()->create(['name' => 'Editor Konten']);

        $this->actingAs($admin)
            ->get(route('admin.pengguna.index'))
            ->assertOk()
            ->assertSee('Manajemen Pengguna')
            ->assertSee('Admin Utama')
            ->assertSee('Editor Konten')
            ->assertSee($admin->email)
            ->assertSee($editor->email);

        $this->assertTrue($admin->can('viewAny', User::class));
        $this->assertTrue($admin->can('update', $editor));
        $this->assertTrue($admin->can('delete', $editor));
        $this->assertFalse($admin->can('delete', $admin));
    }
}
