<?php

namespace App\Http\Requests\Admin;

use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    /**
     * Admin dan editor boleh mengelola berita maupun pengumuman.
     */
    public function authorize(): bool
    {
        $post = $this->route('post');

        if ($post instanceof Post && $post->exists) {
            return (bool) $this->user()?->can('update', $post);
        }

        return (bool) $this->user()?->can('create', Post::class);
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
        $post = $this->route('post');
        $id = $post instanceof Post ? $post->getKey() : null;

        return [
            'judul' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:191',
                Rule::unique('posts', 'slug')->ignore($id),
            ],
            'kategori' => ['nullable', 'string', 'max:255'],
            'ringkasan' => ['required', 'string', 'max:2000'],
            'isi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'gambar_alt' => ['nullable', 'string', 'max:255'],
            'gambar_keterangan' => ['nullable', 'string', 'max:1000'],
            'kutipan_teks' => ['nullable', 'string', 'max:2000'],
            'kutipan_sumber' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in([Post::STATUS_DRAFT, Post::STATUS_PUBLISHED])],
            'published_at' => ['nullable', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul wajib diisi.',
            'judul.max' => 'Judul maksimal 255 karakter.',
            'slug.unique' => 'Slug sudah digunakan konten lain.',
            'slug.max' => 'Slug maksimal 191 karakter.',
            'ringkasan.required' => 'Ringkasan wajib diisi.',
            'ringkasan.max' => 'Ringkasan maksimal 2000 karakter.',
            'isi.required' => 'Isi konten wajib diisi.',
            'gambar.image' => 'Berkas harus berupa gambar.',
            'gambar.mimes' => 'Gambar harus berformat JPG, PNG, atau WebP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'status.in' => 'Status konten tidak valid.',
            'published_at.date' => 'Tanggal terbit tidak valid.',
        ];
    }
}
