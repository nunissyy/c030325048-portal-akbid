<?php

namespace App\Models;

use Database\Factories\CommunityServiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'slug',
    'judul',
    'kategori',
    'ringkasan',
    'deskripsi',
    'lokasi',
    'tanggal_mulai',
    'tanggal_selesai',
    'penanggung_jawab',
    'mitra',
    'jumlah_peserta',
    'peserta_rincian',
    'gambar',
    'gambar_alt',
    'gambar_keterangan',
    'status',
])]
class CommunityService extends Model
{
    /** @use HasFactory<CommunityServiceFactory> */
    use HasFactory;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'jumlah_peserta' => 'integer',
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
     * Hanya kegiatan berstatus published.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    /**
     * Pencarian berdasarkan judul atau lokasi.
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
                ->orWhereLike('lokasi', $pola, caseSensitive: false);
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
