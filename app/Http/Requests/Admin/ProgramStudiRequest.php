<?php

namespace App\Http\Requests\Admin;

use App\Models\StudyProgram;
use App\Support\Teks;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProgramStudiRequest extends FormRequest
{
    /**
     * Hanya admin yang boleh mengelola program studi.
     */
    public function authorize(): bool
    {
        $program = $this->route('programStudi');

        if ($program instanceof StudyProgram && $program->exists) {
            return (bool) $this->user()?->can('update', $program);
        }

        return (bool) $this->user()?->can('create', StudyProgram::class);
    }

    /**
     * Menormalkan slug dan daftar keunggulan/kompetensi/prospek dari formulir.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('slug')) {
            $slug = Str::slug((string) $this->input('slug'));
            $this->merge(['slug' => $slug !== '' ? $slug : null]);
        }

        if (is_string($this->input('keunggulan'))) {
            $daftar = [];
            foreach (Teks::baris($this->input('keunggulan')) as $baris) {
                $bagian = array_map('trim', explode('|', $baris));
                $daftar[] = [
                    'ikon' => $bagian[0] ?? '',
                    'judul' => $bagian[1] ?? '',
                    'deskripsi' => $bagian[2] ?? '',
                ];
            }
            $this->merge(['keunggulan' => $daftar]);
        } elseif (is_array($this->input('keunggulan'))) {
            $nilai = $this->input('keunggulan');

            if (isset($nilai['judul']) || isset($nilai['ikon'])) {
                $nilai = [$nilai];
            }

            $daftar = [];
            foreach ($nilai as $item) {
                if (is_string($item)) {
                    $daftar[] = ['ikon' => 'verified', 'judul' => $item, 'deskripsi' => ''];
                } elseif (is_array($item)) {
                    $daftar[] = [
                        'ikon' => (string) ($item['ikon'] ?? 'verified'),
                        'judul' => (string) ($item['judul'] ?? ''),
                        'deskripsi' => (string) ($item['deskripsi'] ?? ''),
                    ];
                }
            }
            $this->merge(['keunggulan' => $daftar]);
        }

        foreach (['kompetensi', 'prospek'] as $kolom) {
            if (is_string($this->input($kolom))) {
                $this->merge([$kolom => Teks::baris($this->input($kolom))]);
            }
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $program = $this->route('programStudi');
        $id = $program instanceof StudyProgram ? $program->getKey() : null;

        return [
            'nama' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:191',
                Rule::unique('study_programs', 'slug')->ignore($id),
            ],
            'jenjang' => ['nullable', 'string', 'max:20'],
            'gelar' => ['required', 'string', 'max:255'],
            'masa_studi' => ['required', 'string', 'max:255'],
            'akreditasi' => ['required', 'string', 'max:255'],
            'sk' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'keunggulan' => ['nullable', 'array'],
            'keunggulan.*.ikon' => ['nullable', 'string', 'max:100'],
            'keunggulan.*.judul' => ['nullable', 'string', 'max:255'],
            'keunggulan.*.deskripsi' => ['nullable', 'string', 'max:1000'],
            'kompetensi' => ['nullable', 'array'],
            'kompetensi.*' => ['nullable', 'string', 'max:1000'],
            'prospek' => ['nullable', 'array'],
            'prospek.*' => ['nullable', 'string', 'max:1000'],
            'catatan_pmb' => ['nullable', 'string', 'max:2000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['nullable', Rule::in([StudyProgram::STATUS_DRAFT, StudyProgram::STATUS_PUBLISHED])],
            'urutan' => ['nullable', 'integer', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama program studi wajib diisi.',
            'slug.unique' => 'Slug sudah digunakan program studi lain.',
            'gelar.required' => 'Gelar lulusan wajib diisi.',
            'masa_studi.required' => 'Masa studi wajib diisi.',
            'akreditasi.required' => 'Akreditasi wajib diisi.',
            'deskripsi.required' => 'Deskripsi program studi wajib diisi.',
            'gambar.image' => 'Berkas harus berupa gambar.',
            'gambar.mimes' => 'Gambar harus berformat JPG, PNG, atau WebP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'status.in' => 'Status program studi tidak valid.',
            'urutan.integer' => 'Urutan harus berupa angka bulat.',
        ];
    }
}
