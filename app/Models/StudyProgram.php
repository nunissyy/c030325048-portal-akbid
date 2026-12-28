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
}
