<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FasilitasRequest;
use App\Models\Facility;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FasilitasController extends Controller
{
    /**
     * Menampilkan daftar fasilitas.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Facility::class);

        $q = trim((string) $request->query('q', ''));

        $fasilitas = Facility::query()
            ->when($q !== '', fn ($query) => $query->cari($q))
            ->urut()
            ->paginate(10)
            ->withQueryString();

        return view('admin.fasilitas.index', [
            'fasilitas' => $fasilitas,
            'q' => $q,
        ]);
    }

    /**
     * Menampilkan formulir tambah fasilitas.
     */
    public function create(): View
    {
        Gate::authorize('create', Facility::class);

        return view('admin.fasilitas.form', [
            'item' => new Facility([
                'status' => Facility::STATUS_PUBLISHED,
                'urutan' => (int) Facility::max('urutan') + 1,
            ]),
        ]);
    }

    /**
     * Menyimpan fasilitas baru.
     */
    public function store(FasilitasRequest $request): RedirectResponse
    {
        Gate::authorize('create', Facility::class);

        $data = $request->validated();
        $data['status'] = $data['status'] ?? Facility::STATUS_PUBLISHED;
        $data['urutan'] = $data['urutan'] ?? 0;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = Media::simpan($request->file('gambar'), 'fasilitas');
        } else {
            unset($data['gambar']);
        }

        Facility::create($data);

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir sunting fasilitas.
     */
    public function edit(Facility $fasilitas): View
    {
        Gate::authorize('update', $fasilitas);

        return view('admin.fasilitas.form', [
            'item' => $fasilitas,
        ]);
    }

    /**
     * Memperbarui fasilitas.
     */
    public function update(FasilitasRequest $request, Facility $fasilitas): RedirectResponse
    {
        Gate::authorize('update', $fasilitas);

        $data = $request->validated();
        $data['status'] = $data['status'] ?? $fasilitas->status;
        $data['urutan'] = $data['urutan'] ?? $fasilitas->urutan;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = Media::simpan($request->file('gambar'), 'fasilitas', $fasilitas->gambar);
        } else {
            unset($data['gambar']);
        }

        $fasilitas->update($data);

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('status', 'Fasilitas berhasil diperbarui.');
    }

    /**
     * Menghapus fasilitas.
     */
    public function destroy(Facility $fasilitas): RedirectResponse
    {
        Gate::authorize('delete', $fasilitas);

        Media::hapus($fasilitas->gambar);
        $fasilitas->delete();

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('status', 'Fasilitas berhasil dihapus.');
    }
}
