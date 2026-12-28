<?php

namespace App\Http\Requests\Admin;

use App\Models\Facility;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FasilitasRequest extends FormRequest
{
    /**
     * Hanya admin yang boleh mengelola fasilitas.
     */
    public function authorize(): bool
    {
        $fasilitas = $this->route('fasilitas');

        if ($fasilitas instanceof Facility && $fasilitas->exists) {
            return (bool) $this->user()?->can('update', $fasilitas);
        }

        return (bool) $this->user()?->can('create', Facility::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'gambar_alt' => ['nullable', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', Rule::in([Facility::STATUS_DRAFT, Facility::STATUS_PUBLISHED])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama fasilitas wajib diisi.',
            'deskripsi.required' => 'Deskripsi fasilitas wajib diisi.',
            'gambar.image' => 'Berkas harus berupa gambar.',
            'gambar.mimes' => 'Gambar harus berformat JPG, PNG, atau WebP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'urutan.integer' => 'Urutan harus berupa angka bulat.',
            'status.in' => 'Status fasilitas tidak valid.',
        ];
    }
}
