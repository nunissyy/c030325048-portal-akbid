<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HalamanRequest;
use App\Models\Page;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class HalamanController extends Controller
{
    /**
     * Menampilkan formulir sunting halaman sambutan pimpinan.
     */
    public function editSambutan(): View
    {
        $halaman = $this->halaman('sambutan', 'Sambutan Pimpinan');

        Gate::authorize('update', $halaman);

        return view('admin.halaman.sambutan', [
            'halaman' => $halaman,
        ]);
    }

    /**
     * Menyimpan perubahan halaman sambutan.
     */
    public function updateSambutan(HalamanRequest $request): RedirectResponse
    {
        $halaman = $this->halaman('sambutan', 'Sambutan Pimpinan');

        Gate::authorize('update', $halaman);

        $this->simpan($request, $halaman, 'sambutan');

        return redirect()
            ->route('admin.sambutan.edit')
            ->with('status', 'Sambutan pimpinan berhasil diperbarui.');
    }

    /**
     * Menampilkan formulir sunting halaman visi-misi.
     */
    public function editVisiMisi(): View
    {
        $halaman = $this->halaman('visi-misi', 'Visi dan Misi');

        Gate::authorize('update', $halaman);

        return view('admin.halaman.visi-misi', [
            'halaman' => $halaman,
        ]);
    }

    /**
     * Menyimpan perubahan halaman visi-misi.
     */
    public function updateVisiMisi(HalamanRequest $request): RedirectResponse
    {
        $halaman = $this->halaman('visi-misi', 'Visi dan Misi');

        Gate::authorize('update', $halaman);

        $this->simpan($request, $halaman, 'visi-misi');

        return redirect()
            ->route('admin.visi-misi.edit')
            ->with('status', 'Visi dan misi berhasil diperbarui.');
    }

    private function halaman(string $slug, string $judul): Page
    {
        return Page::firstOrNew(
            ['slug' => $slug],
            [
                'judul' => $judul,
                'isi' => '',
                'status' => Page::STATUS_PUBLISHED,
            ]
        );
    }

    private function simpan(HalamanRequest $request, Page $halaman, string $folder): void
    {
        $data = $request->validated();
        $data['status'] = $data['status'] ?? Page::STATUS_PUBLISHED;
        $halaman->slug = $halaman->slug ?: $folder;

        if ($request->hasFile('gambar')) {
            $lama = $halaman->exists ? $halaman->gambar : null;
            $data['gambar'] = Media::simpan($request->file('gambar'), $folder === 'visi-misi' ? 'halaman' : $folder, $lama);
        } else {
            unset($data['gambar']);
        }

        $halaman->fill($data);
        $halaman->save();
    }
}
