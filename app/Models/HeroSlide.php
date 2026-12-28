<?php

namespace App\Models;

use Database\Factories\HeroSlideFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'badge',
    'judul',
    'deskripsi',
    'gambar',
    'gambar_alt',
    'cta_utama_label',
    'cta_utama_url',
    'cta_kedua_label',
    'cta_kedua_url',
    'urutan',
    'status',
])]
class HeroSlide extends Model
{
    /** @use HasFactory<HeroSlideFactory> */
    use HasFactory;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
        ];
    }

    /**
     * Hanya slide berstatus published.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    /**
     * Urutkan berdasarkan kolom urutan.
     */
    public function scopeUrut(Builder $query): Builder
    {
        return $query->orderBy('urutan')->orderBy('id');
    }

    /**
     * Pencarian slide berdasarkan judul, badge, atau deskripsi.
     */
    public function scopeCari(Builder $query, ?string $kataKunci): Builder
    {
        $kataKunci = trim((string) $kataKunci);

        if ($kataKunci === '') {
            return $query;
        }

        $pola = '%'.$kataKunci.'%';

        return $query->where(function (Builder $subQuery) use ($pola) {
            $subQuery->whereLike('judul', $pola, caseSensitive: false)
                ->orWhereLike('badge', $pola, caseSensitive: false)
                ->orWhereLike('deskripsi', $pola, caseSensitive: false);
        });
    }
}
