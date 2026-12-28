<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProgramStudiRequest;
use App\Models\StudyProgram;
use App\Support\Media;
use App\Support\Slug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProgramStudiController extends Controller
{
    /**
     * Menampilkan daftar program studi.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', StudyProgram::class);

        $q = trim((string) $request->query('q', ''));

        $programStudi = StudyProgram::query()
            ->when($q !== '', fn ($query) => $query->cari($q))
            ->urut()
            ->paginate(10)
            ->withQueryString();

        return view('admin.program-studi.index', [
            'programStudi' => $programStudi,
            'q' => $q,
        ]);
    }

    /**
     * Menampilkan formulir tambah program studi.
     */
    public function create(): View
    {
        Gate::authorize('create', StudyProgram::class);

        return view('admin.program-studi.form', [
            'program' => new StudyProgram([
                'status' => StudyProgram::STATUS_PUBLISHED,
                'jenjang' => 'D3',
                'urutan' => (int) StudyProgram::max('urutan') + 1,
            ]),
        ]);
    }

    /**
     * Menyimpan program studi baru.
     */
    public function store(ProgramStudiRequest $request): RedirectResponse
    {
        Gate::authorize('create', StudyProgram::class);

        $data = $request->validated();
        $data['slug'] = Slug::pilih(StudyProgram::class, $data['slug'] ?? null, $data['nama']);
        $data['status'] = $data['status'] ?? StudyProgram::STATUS_PUBLISHED;
        $data['urutan'] = $data['urutan'] ?? 0;
        $data['keunggulan'] = $this->rapikanKeunggulan($data['keunggulan'] ?? []);
        $data['kompetensi'] = array_values($data['kompetensi'] ?? []);
        $data['prospek'] = array_values($data['prospek'] ?? []);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = Media::simpan($request->file('gambar'), 'program-studi');
        } else {
            unset($data['gambar']);
        }

        StudyProgram::create($data);

        return redirect()
            ->route('admin.program-studi.index')
            ->with('status', 'Program studi berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir sunting program studi.
     */
    public function edit(StudyProgram $programStudi): View
    {
        Gate::authorize('update', $programStudi);

        return view('admin.program-studi.form', [
            'program' => $programStudi,
        ]);
    }

    /**
     * Memperbarui program studi.
     */
    public function update(ProgramStudiRequest $request, StudyProgram $programStudi): RedirectResponse
    {
        Gate::authorize('update', $programStudi);

        $data = $request->validated();
        $data['slug'] = Slug::pilih(StudyProgram::class, $data['slug'] ?? null, $data['nama'], $programStudi->id);
        $data['status'] = $data['status'] ?? $programStudi->status;
        $data['urutan'] = $data['urutan'] ?? $programStudi->urutan;
        $data['keunggulan'] = $this->rapikanKeunggulan($data['keunggulan'] ?? []);
        $data['kompetensi'] = array_values($data['kompetensi'] ?? []);
        $data['prospek'] = array_values($data['prospek'] ?? []);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = Media::simpan($request->file('gambar'), 'program-studi', $programStudi->gambar);
        } else {
            unset($data['gambar']);
        }

        $programStudi->update($data);

        return redirect()
            ->route('admin.program-studi.index')
            ->with('status', 'Program studi berhasil diperbarui.');
    }

    /**
     * Menghapus program studi.
     */
    public function destroy(StudyProgram $programStudi): RedirectResponse
    {
        Gate::authorize('delete', $programStudi);

        Media::hapus($programStudi->gambar);
        $programStudi->delete();

        return redirect()
            ->route('admin.program-studi.index')
            ->with('status', 'Program studi berhasil dihapus.');
    }

    /**
     * Menyaring daftar keunggulan agar hanya memuat butir yang terisi.
     *
     * @param  array<int, mixed>  $daftar
     * @return array<int, array<string, string>>
     */
    private function rapikanKeunggulan(array $daftar): array
    {
        return collect($daftar)
            ->filter(fn ($item) => is_array($item) && filled($item['judul'] ?? null))
            ->map(fn ($item) => [
                'ikon' => filled($item['ikon'] ?? null) ? (string) $item['ikon'] : 'verified',
                'judul' => trim((string) $item['judul']),
                'deskripsi' => trim((string) ($item['deskripsi'] ?? '')),
            ])
            ->values()
            ->all();
    }
}
