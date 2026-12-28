<?php

namespace App\Models;

use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'tipe',
    'slug',
    'judul',
    'kategori',
    'ringkasan',
    'isi',
    'gambar',
    'gambar_alt',
    'gambar_keterangan',
    'kutipan_teks',
    'kutipan_sumber',
    'status',
    'published_at',
])]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    public const TIPE_BERITA = 'berita';

    public const TIPE_PENGUMUMAN = 'pengumuman';

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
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
     * Penulis berita atau pengumuman.
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Hanya berita/pengumuman berstatus published.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    /**
     * Filter berdasarkan tipe konten.
     */
    public function scopeTipe(Builder $query, string $tipe): Builder
    {
        return $query->where('tipe', $tipe);
    }

    /**
     * Pencarian berita/pengumuman berdasarkan judul, ringkasan, atau kategori.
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
                ->orWhereLike('ringkasan', $pola, caseSensitive: false)
                ->orWhereLike('kategori', $pola, caseSensitive: false);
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
