<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TautanRequest;
use App\Models\SiteLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TautanController extends Controller
{
    /**
     * Menampilkan daftar tautan situs.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', SiteLink::class);

        $q = trim((string) $request->query('q', ''));

        $tautan = SiteLink::query()
            ->when($q !== '', fn ($query) => $query->cari($q))
            ->urut()
            ->paginate(10)
            ->withQueryString();

        return view('admin.tautan.index', [
            'tautan' => $tautan,
            'q' => $q,
        ]);
    }

    /**
     * Menampilkan formulir tambah tautan.
     */
    public function create(): View
    {
        Gate::authorize('create', SiteLink::class);

        return view('admin.tautan.form', [
            'item' => new SiteLink([
                'status' => SiteLink::STATUS_PUBLISHED,
                'kategori' => 'Layanan Akademik',
                'urutan' => (int) SiteLink::max('urutan') + 1,
            ]),
        ]);
    }

    /**
     * Menyimpan tautan baru.
     */
    public function store(TautanRequest $request): RedirectResponse
    {
        Gate::authorize('create', SiteLink::class);

        $data = $request->validated();
        $data['status'] = $data['status'] ?? SiteLink::STATUS_PUBLISHED;
        $data['urutan'] = $data['urutan'] ?? 0;

        SiteLink::create($data);

        return redirect()
            ->route('admin.tautan.index')
            ->with('status', 'Tautan berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir sunting tautan.
     */
    public function edit(SiteLink $tautan): View
    {
        Gate::authorize('update', $tautan);

        return view('admin.tautan.form', [
            'item' => $tautan,
        ]);
    }

    /**
     * Memperbarui tautan.
     */
    public function update(TautanRequest $request, SiteLink $tautan): RedirectResponse
    {
        Gate::authorize('update', $tautan);

        $data = $request->validated();
        $data['status'] = $data['status'] ?? $tautan->status;
        $data['urutan'] = $data['urutan'] ?? $tautan->urutan;

        $tautan->update($data);

        return redirect()
            ->route('admin.tautan.index')
            ->with('status', 'Tautan berhasil diperbarui.');
    }

    /**
     * Menghapus tautan.
     */
    public function destroy(SiteLink $tautan): RedirectResponse
    {
        Gate::authorize('delete', $tautan);

        $tautan->delete();

        return redirect()
            ->route('admin.tautan.index')
            ->with('status', 'Tautan berhasil dihapus.');
    }
}
