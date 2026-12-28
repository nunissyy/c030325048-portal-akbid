<?php

namespace App\Http\Requests\Admin;

use App\Models\HeroSlide;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HeroSlideRequest extends FormRequest
{
    /**
     * Hanya admin yang boleh mengelola hero slider.
     */
    public function authorize(): bool
    {
        $slide = $this->route('heroSlide');

        if ($slide instanceof HeroSlide && $slide->exists) {
            return (bool) $this->user()?->can('update', $slide);
        }

        return (bool) $this->user()?->can('create', HeroSlide::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $slide = $this->route('heroSlide');
        $wajibGambar = ! ($slide instanceof HeroSlide && $slide->exists);

        return [
            'badge' => ['nullable', 'string', 'max:255'],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'gambar' => [
                $wajibGambar ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'gambar_alt' => ['nullable', 'string', 'max:255'],
            'cta_utama_label' => ['nullable', 'string', 'max:255'],
            'cta_utama_url' => ['nullable', 'string', 'max:255'],
            'cta_kedua_label' => ['nullable', 'string', 'max:255'],
            'cta_kedua_url' => ['nullable', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', Rule::in([HeroSlide::STATUS_DRAFT, HeroSlide::STATUS_PUBLISHED])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul slide wajib diisi.',
            'deskripsi.required' => 'Deskripsi slide wajib diisi.',
            'gambar.required' => 'Gambar slide wajib diunggah.',
            'gambar.image' => 'Berkas harus berupa gambar.',
            'gambar.mimes' => 'Gambar harus berformat JPG, PNG, atau WebP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'urutan.integer' => 'Urutan harus berupa angka bulat.',
            'urutan.min' => 'Urutan tidak boleh negatif.',
            'status.in' => 'Status slide tidak valid.',
        ];
    }
}
