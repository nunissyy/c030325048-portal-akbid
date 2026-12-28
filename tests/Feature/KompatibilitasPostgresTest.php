<?php

namespace Tests\Feature;

use App\Models\CommunityService;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class KompatibilitasPostgresTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Pencarian publik tidak membedakan huruf besar dan kecil.
     */
    public function test_pencarian_publik_tidak_peka_huruf(): void
    {
        $admin = User::factory()->admin()->create();

        Post::factory()->berita()->published()->create([
            'user_id' => $admin->id,
            'judul' => 'Kegiatan Kampus Cendekia',
            'slug' => 'kegiatan-kampus-cendekia',
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        $kegiatan = CommunityService::factory()->published()->create([
            'judul' => 'Kelas Ibu Hamil Cendekia',
            'slug' => 'kelas-ibu-hamil-cendekia',
            'lokasi' => 'Desa Sukamaju',
            'status' => CommunityService::STATUS_PUBLISHED,
        ]);

        $this->get(route('berita.index', ['q' => 'kegiatan kampus cendekia']))
            ->assertOk()
            ->assertSee('Kegiatan Kampus Cendekia');

        $this->get(route('pengabdian.index', ['q' => 'desa sukamaju']))
            ->assertOk()
            ->assertSee($kegiatan->judul);
    }

    /**
     * Scope pencarian dikompilasi menjadi ILIKE pada PostgreSQL, bukan LIKE yang peka huruf.
     */
    public function test_scope_pencarian_postgresql_memakai_ilike_tanpa_backtick(): void
    {
        config([
            'database.connections.pgsql_uji' => [
                'driver' => 'pgsql',
                'host' => '127.0.0.1',
                'port' => '5432',
                'database' => 'postgres',
                'username' => 'postgres',
                'password' => '',
                'charset' => 'utf8',
                'prefix' => '',
                'prefix_indexes' => true,
                'search_path' => 'public',
                'sslmode' => 'prefer',
            ],
        ]);

        try {
            $sqlBerita = Post::on('pgsql_uji')->cari('Kampus')->toSql();
            $this->assertStringContainsString('ilike', strtolower($sqlBerita));
            $this->assertStringNotContainsString('`', $sqlBerita);

            $sqlPengabdian = CommunityService::on('pgsql_uji')->cari('Sukamaju')->toSql();
            $this->assertStringContainsString('ilike', strtolower($sqlPengabdian));
            $this->assertStringNotContainsString('`', $sqlPengabdian);
        } finally {
            DB::purge('pgsql_uji');
        }
    }

    /**
     * Contoh konfigurasi lingkungan mengarah ke PostgreSQL tanpa kredensial asli.
     */
    public function test_contoh_konfigurasi_memakai_postgresql(): void
    {
        $contoh = file_get_contents(base_path('.env.example'));

        $this->assertStringContainsString('DB_CONNECTION=pgsql', $contoh);
        $this->assertStringContainsString('DB_PORT=5432', $contoh);
        $this->assertStringContainsString('DB_SSLMODE=', $contoh);
        $this->assertStringNotContainsString('DB_CONNECTION=sqlite', $contoh);
        $this->assertStringNotContainsString('DB_CONNECTION=mysql', $contoh);
    }
}
