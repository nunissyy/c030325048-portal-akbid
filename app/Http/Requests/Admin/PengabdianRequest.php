<?php

namespace App\Http\Requests\Admin;

use App\Models\CommunityService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PengabdianRequest extends FormRequest
{
    /**
     * Hanya admin yang boleh mengelola data pengabdian masyarakat.
     */
    public function authorize(): bool
    {
        $pengabdian = $this->route('pengabdian');

        if ($pengabdian instanceof CommunityService && $pengabdian->exists) {
            return (bool) $this->user()?->can('update', $pengabdian);
        }

        return (bool) $this->user()?->can('create', CommunityService::class);
    }

    /**
     * Rapikan slug sebelum divalidasi.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('slug')) {
            $slug = Str::slug((string) $this->input('slug'));
            $this->merge(['slug' => $slug !== '' ? $slug : null]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $pengabdian = $this->route('pengabdian');
        $id = $pengabdian instanceof CommunityService ? $pengabdian->getKey() : null;

        return [
            'judul' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:191',
                Rule::unique('community_services', 'slug')->ignore($id),
            ],
            'kategori' => ['nullable', 'string', 'max:255'],
            'ringkasan' => ['required', 'string', 'max:2000'],
            'deskripsi' => ['required', 'string'],
            'lokasi' => ['required', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'penanggung_jawab' => ['required', 'string', 'max:255'],
            'mitra' => ['nullable', 'string', 'max:255'],
            'jumlah_peserta' => ['nullable', 'integer', 'min:0'],
            'peserta_rincian' => ['nullable', 'string', 'max:255'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'gambar_alt' => ['nullable', 'string', 'max:255'],
            'gambar_keterangan' => ['nullable', 'string', 'max:1000'],
            'status' => ['nullable', Rule::in([CommunityService::STATUS_DRAFT, CommunityService::STATUS_PUBLISHED])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul kegiatan wajib diisi.',
            'judul.max' => 'Judul kegiatan maksimal 255 karakter.',
            'slug.unique' => 'Slug sudah digunakan kegiatan lain.',
            'slug.max' => 'Slug maksimal 191 karakter.',
            'ringkasan.required' => 'Ringkasan wajib diisi.',
            'deskripsi.required' => 'Deskripsi kegiatan wajib diisi.',
            'lokasi.required' => 'Lokasi kegiatan wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_mulai.date' => 'Tanggal mulai tidak valid.',
            'tanggal_selesai.date' => 'Tanggal selesai tidak valid.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'penanggung_jawab.required' => 'Penanggung jawab wajib diisi.',
            'jumlah_peserta.integer' => 'Jumlah peserta harus berupa angka bulat.',
            'jumlah_peserta.min' => 'Jumlah peserta tidak boleh negatif.',
            'gambar.image' => 'Berkas harus berupa gambar.',
            'gambar.mimes' => 'Gambar harus berformat JPG, PNG, atau WebP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'status.in' => 'Status kegiatan tidak valid.',
        ];
    }
}
