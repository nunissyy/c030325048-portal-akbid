<?php

namespace App\Models;

use Database\Factories\StudyProgramFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'slug',
    'nama',
    'jenjang',
    'gelar',
    'masa_studi',
    'akreditasi',
    'sk',
    'deskripsi',
    'keunggulan',
    'kompetensi',
    'prospek',
    'catatan_pmb',
    'gambar',
    'status',
    'urutan',
])]
class StudyProgram extends Model
{
    /** @use HasFactory<StudyProgramFactory> */
    use HasFactory;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'keunggulan' => 'array',
            'kompetensi' => 'array',
            'prospek' => 'array',
            'urutan' => 'integer',
        ];
    }

    /**
     * Slug menjadi kunci rute.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Hanya program studi berstatus published.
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
     * Pencarian program studi berdasarkan nama, gelar, atau akreditasi.
     */
    public function scopeCari(Builder $query, ?string $kataKunci): Builder
    {
        $kataKunci = trim((string) $kataKunci);

        if ($kataKunci === '') {
            return $query;
        }

        $pola = '%'.$kataKunci.'%';

        return $query->where(function (Builder $subQuery) use ($pola) {
            $subQuery->whereLike('nama', $pola, caseSensitive: false)
                ->orWhereLike('gelar', $pola, caseSensitive: false)
                ->orWhereLike('akreditasi', $pola, caseSensitive: false);
        });
    }

    /**
     * Menerima pencarian rute berdasarkan slug atau ID.
     */
    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where($field ?? $this->getRouteKeyName(), $value)->first()
            ?? (ctype_digit((string) $value) ? $this->whereKey($value)->first() : null);
    }
}
