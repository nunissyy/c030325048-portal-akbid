<?php

namespace App\Http\Requests\Admin;

use App\Models\SiteLink;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TautanRequest extends FormRequest
{
    /**
     * Hanya admin yang boleh mengelola tautan situs.
     */
    public function authorize(): bool
    {
        $tautan = $this->route('tautan');

        if ($tautan instanceof SiteLink && $tautan->exists) {
            return (bool) $this->user()?->can('update', $tautan);
        }

        return (bool) $this->user()?->can('create', SiteLink::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:255'],
            'url' => ['nullable', 'string', 'max:255'],
            'kategori' => ['nullable', 'string', 'max:255'],
            'ikon' => ['nullable', 'string', 'max:100'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', Rule::in([SiteLink::STATUS_DRAFT, SiteLink::STATUS_PUBLISHED])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'label.required' => 'Label tautan wajib diisi.',
            'label.max' => 'Label tautan maksimal 255 karakter.',
            'url.max' => 'URL maksimal 255 karakter.',
            'urutan.integer' => 'Urutan harus berupa angka bulat.',
            'status.in' => 'Status tautan tidak valid.',
        ];
    }
}
