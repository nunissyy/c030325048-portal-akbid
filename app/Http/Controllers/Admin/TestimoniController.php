<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimoniRequest;
use App\Models\Testimonial;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TestimoniController extends Controller
{
    /**
     * Menampilkan daftar testimoni.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Testimonial::class);

        $q = trim((string) $request->query('q', ''));

        $testimoni = Testimonial::query()
            ->when($q !== '', fn ($query) => $query->cari($q))
            ->urut()
            ->paginate(10)
            ->withQueryString();

        return view('admin.testimoni.index', [
            'testimoni' => $testimoni,
            'q' => $q,
        ]);
    }

    /**
     * Menampilkan formulir tambah testimoni.
     */
    public function create(): View
    {
        Gate::authorize('create', Testimonial::class);

        return view('admin.testimoni.form', [
            'item' => new Testimonial([
                'status' => Testimonial::STATUS_PUBLISHED,
                'warna' => 'primary',
                'urutan' => (int) Testimonial::max('urutan') + 1,
            ]),
        ]);
    }

    /**
     * Menyimpan testimoni baru.
     */
    public function store(TestimoniRequest $request): RedirectResponse
    {
        Gate::authorize('create', Testimonial::class);

        $data = $request->validated();
        $data['status'] = $data['status'] ?? Testimonial::STATUS_PUBLISHED;
        $data['urutan'] = $data['urutan'] ?? 0;
        $data['warna'] = $data['warna'] ?? 'primary';
        $data['inisial'] = filled($data['inisial'] ?? null) ? mb_strtoupper((string) $data['inisial']) : $this->inisial($data['nama']);

        if ($request->hasFile('foto')) {
            $data['foto'] = Media::simpan($request->file('foto'), 'testimoni');
        } else {
            unset($data['foto']);
        }

        Testimonial::create($data);

        return redirect()
            ->route('admin.testimoni.index')
            ->with('status', 'Testimoni berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir sunting testimoni.
     */
    public function edit(Testimonial $testimoni): View
    {
        Gate::authorize('update', $testimoni);

        return view('admin.testimoni.form', [
            'item' => $testimoni,
        ]);
    }

    /**
     * Memperbarui testimoni.
     */
    public function update(TestimoniRequest $request, Testimonial $testimoni): RedirectResponse
    {
        Gate::authorize('update', $testimoni);

        $data = $request->validated();
        $data['status'] = $data['status'] ?? $testimoni->status;
        $data['urutan'] = $data['urutan'] ?? $testimoni->urutan;
        $data['warna'] = $data['warna'] ?? $testimoni->warna;
        $data['inisial'] = filled($data['inisial'] ?? null) ? mb_strtoupper((string) $data['inisial']) : $this->inisial($data['nama']);

        if ($request->hasFile('foto')) {
            $data['foto'] = Media::simpan($request->file('foto'), 'testimoni', $testimoni->foto);
        } else {
            unset($data['foto']);
        }

        $testimoni->update($data);

        return redirect()
            ->route('admin.testimoni.index')
            ->with('status', 'Testimoni berhasil diperbarui.');
    }

    /**
     * Menghapus testimoni.
     */
    public function destroy(Testimonial $testimoni): RedirectResponse
    {
        Gate::authorize('delete', $testimoni);

        Media::hapus($testimoni->foto);
        $testimoni->delete();

        return redirect()
            ->route('admin.testimoni.index')
            ->with('status', 'Testimoni berhasil dihapus.');
    }

    private function inisial(string $nama): string
    {
        return collect(preg_split('/\s+/', trim($nama)) ?: [])
            ->filter()
            ->take(2)
            ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
            ->implode('');
    }
}
