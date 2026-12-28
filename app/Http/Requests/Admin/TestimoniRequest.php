<?php

namespace App\Http\Requests\Admin;

use App\Models\Testimonial;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TestimoniRequest extends FormRequest
{
    /**
     * Hanya admin yang boleh mengelola testimoni.
     */
    public function authorize(): bool
    {
        $testimoni = $this->route('testimoni');

        if ($testimoni instanceof Testimonial && $testimoni->exists) {
            return (bool) $this->user()?->can('update', $testimoni);
        }

        return (bool) $this->user()?->can('create', Testimonial::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'kutipan' => ['required', 'string', 'max:2000'],
            'nama' => ['required', 'string', 'max:255'],
            'peran' => ['required', 'string', 'max:255'],
            'inisial' => ['nullable', 'string', 'max:5'],
            'warna' => ['nullable', Rule::in(['primary', 'tertiary'])],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', Rule::in([Testimonial::STATUS_DRAFT, Testimonial::STATUS_PUBLISHED])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kutipan.required' => 'Kutipan testimoni wajib diisi.',
            'nama.required' => 'Nama pemberi testimoni wajib diisi.',
            'peran.required' => 'Peran pemberi testimoni wajib diisi.',
            'foto.image' => 'Berkas harus berupa gambar.',
            'foto.mimes' => 'Gambar harus berformat JPG, PNG, atau WebP.',
            'foto.max' => 'Ukuran gambar maksimal 2 MB.',
            'warna.in' => 'Pilihan warna tidak valid.',
            'urutan.integer' => 'Urutan harus berupa angka bulat.',
            'status.in' => 'Status testimoni tidak valid.',
        ];
    }
}
