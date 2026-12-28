<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PengabdianRequest;
use App\Models\CommunityService;
use App\Support\Media;
use App\Support\Slug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PengabdianController extends Controller
{
    /**
     * Menampilkan daftar kegiatan pengabdian dengan pencarian judul/lokasi.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', CommunityService::class);

        $q = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $pengabdian = CommunityService::query()
            ->when($q !== '', fn ($query) => $query->cari($q))
            ->when(in_array($status, [CommunityService::STATUS_DRAFT, CommunityService::STATUS_PUBLISHED], true), fn ($query) => $query->where('status', $status))
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengabdian.index', [
            'pengabdian' => $pengabdian,
            'q' => $q,
            'status' => $status,
        ]);
    }

    /**
     * Menampilkan formulir tambah kegiatan.
     */
    public function create(): View
    {
        Gate::authorize('create', CommunityService::class);

        return view('admin.pengabdian.form', [
            'kegiatan' => new CommunityService([
                'status' => CommunityService::STATUS_DRAFT,
                'tanggal_mulai' => now()->toDateString(),
            ]),
        ]);
    }

    /**
     * Menyimpan kegiatan baru.
     */
    public function store(PengabdianRequest $request): RedirectResponse
    {
        Gate::authorize('create', CommunityService::class);

        $data = $request->validated();
        $data['slug'] = Slug::pilih(CommunityService::class, $data['slug'] ?? null, $data['judul']);
        $data['status'] = $data['status'] ?? CommunityService::STATUS_DRAFT;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = Media::simpan($request->file('gambar'), 'pengabdian');
        } else {
            unset($data['gambar']);
        }

        CommunityService::create($data);

        return redirect()
            ->route('admin.pengabdian.index')
            ->with('status', 'Kegiatan pengabdian berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir sunting kegiatan.
     */
    public function edit(CommunityService $pengabdian): View
    {
        Gate::authorize('update', $pengabdian);

        return view('admin.pengabdian.form', [
            'kegiatan' => $pengabdian,
        ]);
    }

    /**
     * Memperbarui data kegiatan.
     */
    public function update(PengabdianRequest $request, CommunityService $pengabdian): RedirectResponse
    {
        Gate::authorize('update', $pengabdian);

        $data = $request->validated();
        $data['slug'] = Slug::pilih(CommunityService::class, $data['slug'] ?? null, $data['judul'], $pengabdian->id);
        $data['status'] = $data['status'] ?? $pengabdian->status;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = Media::simpan($request->file('gambar'), 'pengabdian', $pengabdian->gambar);
        } else {
            unset($data['gambar']);
        }

        $pengabdian->update($data);

        return redirect()
            ->route('admin.pengabdian.index')
            ->with('status', 'Kegiatan pengabdian berhasil diperbarui.');
    }

    /**
     * Menghapus kegiatan beserta gambar unggahannya.
     */
    public function destroy(CommunityService $pengabdian): RedirectResponse
    {
        Gate::authorize('delete', $pengabdian);

        Media::hapus($pengabdian->gambar);
        $pengabdian->delete();

        return redirect()
            ->route('admin.pengabdian.index')
            ->with('status', 'Kegiatan pengabdian berhasil dihapus.');
    }
}
