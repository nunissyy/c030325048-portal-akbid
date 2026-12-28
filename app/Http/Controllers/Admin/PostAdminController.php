<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Support\Media;
use App\Support\Slug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

abstract class PostAdminController extends Controller
{
    protected string $tipe;

    protected string $modul;

    protected string $label;

    /**
     * Menampilkan daftar berita atau pengumuman dengan pencarian dan paginasi.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Post::class);

        $q = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $daftar = Post::query()
            ->where('tipe', $this->tipe)
            ->with('author')
            ->when($q !== '', fn ($query) => $query->cari($q))
            ->when(in_array($status, [Post::STATUS_DRAFT, Post::STATUS_PUBLISHED], true), fn ($query) => $query->where('status', $status))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', [
            'daftar' => $daftar,
            'q' => $q,
            'status' => $status,
            'modul' => $this->modul,
            'label' => $this->label,
            'tipe' => $this->tipe,
        ]);
    }

    /**
     * Menampilkan formulir tambah konten.
     */
    public function create(): View
    {
        Gate::authorize('create', Post::class);

        return view('admin.posts.form', [
            'post' => new Post(['tipe' => $this->tipe, 'status' => Post::STATUS_DRAFT]),
            'modul' => $this->modul,
            'label' => $this->label,
            'tipe' => $this->tipe,
        ]);
    }

    /**
     * Menyimpan konten baru ke database.
     */
    public function store(PostRequest $request): RedirectResponse
    {
        Gate::authorize('create', Post::class);

        $data = $this->siapkanData($request);
        $data['tipe'] = $this->tipe;
        $data['user_id'] = $request->user()->id;
        $data['slug'] = Slug::pilih(Post::class, $data['slug'] ?? null, $data['judul']);
        $data['status'] = $data['status'] ?? Post::STATUS_DRAFT;

        if ($data['status'] === Post::STATUS_PUBLISHED && blank($data['published_at'] ?? null)) {
            $data['published_at'] = now();
        }

        Post::create($data);

        return redirect()
            ->route('admin.'.$this->modul.'.index')
            ->with('status', $this->label.' berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir sunting konten.
     */
    public function edit(Post $post): View
    {
        abort_unless($post->tipe === $this->tipe, 404);

        Gate::authorize('update', $post);

        return view('admin.posts.form', [
            'post' => $post,
            'modul' => $this->modul,
            'label' => $this->label,
            'tipe' => $this->tipe,
        ]);
    }

    /**
     * Memperbarui konten di database.
     */
    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        abort_unless($post->tipe === $this->tipe, 404);

        Gate::authorize('update', $post);

        $data = $this->siapkanData($request, $post);
        $data['slug'] = Slug::pilih(Post::class, $data['slug'] ?? null, $data['judul'], $post->id);
        $data['status'] = $data['status'] ?? $post->status;

        if ($data['status'] === Post::STATUS_PUBLISHED && blank($data['published_at'] ?? $post->published_at)) {
            $data['published_at'] = now();
        }

        $post->update($data);

        return redirect()
            ->route('admin.'.$this->modul.'.index')
            ->with('status', $this->label.' berhasil diperbarui.');
    }

    /**
     * Menghapus konten beserta gambar unggahannya.
     */
    public function destroy(Post $post): RedirectResponse
    {
        abort_unless($post->tipe === $this->tipe, 404);

        Gate::authorize('delete', $post);

        Media::hapus($post->gambar);
        $post->delete();

        return redirect()
            ->route('admin.'.$this->modul.'.index')
            ->with('status', $this->label.' berhasil dihapus.');
    }

    /**
     * Menyiapkan data tervalidasi dan menangani unggahan gambar.
     *
     * @return array<string, mixed>
     */
    private function siapkanData(PostRequest $request, ?Post $post = null): array
    {
        $data = $request->validated();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = Media::simpan($request->file('gambar'), $this->modul, $post?->gambar);
        } else {
            unset($data['gambar']);
        }

        return $data;
    }
}
