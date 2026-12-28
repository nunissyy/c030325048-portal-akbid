<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HeroSlideRequest;
use App\Models\HeroSlide;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    /**
     * Menampilkan daftar slide hero.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', HeroSlide::class);

        $q = trim((string) $request->query('q', ''));

        $slides = HeroSlide::query()
            ->when($q !== '', fn ($query) => $query->cari($q))
            ->urut()
            ->paginate(10)
            ->withQueryString();

        return view('admin.hero-slider.index', [
            'slides' => $slides,
            'q' => $q,
        ]);
    }

    /**
     * Menampilkan formulir tambah slide.
     */
    public function create(): View
    {
        Gate::authorize('create', HeroSlide::class);

        return view('admin.hero-slider.form', [
            'slide' => new HeroSlide([
                'status' => HeroSlide::STATUS_PUBLISHED,
                'urutan' => (int) HeroSlide::max('urutan') + 1,
            ]),
        ]);
    }

    /**
     * Menyimpan slide baru.
     */
    public function store(HeroSlideRequest $request): RedirectResponse
    {
        Gate::authorize('create', HeroSlide::class);

        $data = $request->validated();
        $data['status'] = $data['status'] ?? HeroSlide::STATUS_PUBLISHED;
        $data['urutan'] = $data['urutan'] ?? 0;
        $data['gambar'] = Media::simpan($request->file('gambar'), 'hero');

        HeroSlide::create($data);

        return redirect()
            ->route('admin.hero-slider.index')
            ->with('status', 'Slide hero berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir sunting slide.
     */
    public function edit(HeroSlide $heroSlide): View
    {
        Gate::authorize('update', $heroSlide);

        return view('admin.hero-slider.form', [
            'slide' => $heroSlide,
        ]);
    }

    /**
     * Memperbarui slide.
     */
    public function update(HeroSlideRequest $request, HeroSlide $heroSlide): RedirectResponse
    {
        Gate::authorize('update', $heroSlide);

        $data = $request->validated();
        $data['status'] = $data['status'] ?? $heroSlide->status;
        $data['urutan'] = $data['urutan'] ?? $heroSlide->urutan;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = Media::simpan($request->file('gambar'), 'hero', $heroSlide->gambar);
        } else {
            unset($data['gambar']);
        }

        $heroSlide->update($data);

        return redirect()
            ->route('admin.hero-slider.index')
            ->with('status', 'Slide hero berhasil diperbarui.');
    }

    /**
     * Menghapus slide.
     */
    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        Gate::authorize('delete', $heroSlide);

        Media::hapus($heroSlide->gambar);
        $heroSlide->delete();

        return redirect()
            ->route('admin.hero-slider.index')
            ->with('status', 'Slide hero berhasil dihapus.');
    }
}
