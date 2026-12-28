<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class SidebarProfilTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_view_admin_dan_editor_memakai_layout_bersama(): void
    {
        $berkas = File::allFiles(resource_path('views/admin'));

        $this->assertNotEmpty($berkas);

        foreach ($berkas as $view) {
            $isi = $view->getContents();

            $this->assertStringContainsString(
                "@extends('layouts.admin')",
                $isi,
                "View {$view->getRelativePathname()} tidak memakai layout layouts.admin."
            );
        }
    }

    public function test_sidebar_admin_dan_editor_menampilkan_profil_dan_logout_post_dengan_csrf(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin Utama']);
        $editor = User::factory()->editor()->create(['name' => 'Editor Konten']);

        $halamanAdmin = [
            route('admin.dashboard'),
            route('admin.berita.index'),
            route('admin.pengumuman.index'),
            route('admin.hero-slider.index'),
            route('admin.sambutan.edit'),
            route('admin.visi-misi.edit'),
            route('admin.program-studi.index'),
            route('admin.fasilitas.index'),
            route('admin.testimoni.index'),
            route('admin.tautan.index'),
            route('admin.pengabdian.index'),
            route('admin.pengguna.index'),
        ];

        foreach ($halamanAdmin as $url) {
            $this->actingAs($admin)
                ->get($url)
                ->assertOk()
                ->assertSee('Admin Utama')
                ->assertSee('AU')
                ->assertSee('Keluar dari Sesi')
                ->assertSee('action="'.route('logout').'"', false)
                ->assertSee('name="_token"', false)
                ->assertSee('Buka menu admin');
        }

        $halamanEditor = [
            route('admin.dashboard'),
            route('admin.berita.index'),
            route('admin.berita.create'),
            route('admin.pengumuman.index'),
            route('admin.pengumuman.create'),
        ];

        foreach ($halamanEditor as $url) {
            $this->actingAs($editor)
                ->get($url)
                ->assertOk()
                ->assertSee('Editor Konten')
                ->assertSee('EK')
                ->assertSee('Keluar dari Sesi')
                ->assertSee('action="'.route('logout').'"', false)
                ->assertSee('name="_token"', false)
                ->assertSee('Buka menu admin');
        }
    }

    public function test_sidebar_dapat_dibuka_lewat_menu_hamburger_di_layar_hp(): void
    {
        $admin = User::factory()->admin()->create();

        $respons = $this->actingAs($admin)->get(route('admin.dashboard'));

        $respons->assertOk()
            ->assertSee('x-data="{ sidebarOpen: false }"', false)
            ->assertSee('aria-controls="menu-admin"', false)
            ->assertSee('aria-label="Buka menu admin"', false)
            ->assertSee('lg:hidden', false)
            ->assertSee('@click="sidebarOpen = true"', false)
            ->assertSee('id="menu-admin"', false)
            ->assertSee('overflow-y-auto', false);
    }

    public function test_logout_hanya_diterima_melalui_post(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('logout'))
            ->assertStatus(405);

        $this->assertAuthenticatedAs($admin);
    }
}
