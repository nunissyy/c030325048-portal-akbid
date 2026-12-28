<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Media
{
    /**
     * Disk penyimpanan unggahan yang dibaca dari konfigurasi.
     */
    public static function disk(): string
    {
        $disk = config('portal.upload_disk');

        if (filled($disk)) {
            return (string) $disk;
        }

        return (string) config('filesystems.default', 'public');
    }

    /**
     * Folder dasar unggahan dari konfigurasi.
     */
    public static function folderDasar(): string
    {
        return trim((string) config('portal.upload_folder', 'uploads'), '/');
    }

    /**
     * Menyimpan berkas unggahan ke disk dari konfigurasi.
     */
    public static function simpan(UploadedFile $file, string $folder, ?string $ganti = null): string
    {
        $folder = trim($folder, '/');
        $folderLengkap = self::folderDasar() === ''
            ? $folder
            : self::folderDasar().'/'.$folder;

        $path = $file->store($folderLengkap, self::disk());

        if ($ganti !== null) {
            self::hapus($ganti);
        }

        return $path;
    }

    /**
     * Menghapus berkas unggahan tanpa menyentuh gambar contoh di public/images.
     */
    public static function hapus(?string $path): void
    {
        if (! self::milikUnggahan($path)) {
            return;
        }

        $disk = Storage::disk(self::disk());

        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }

    /**
     * Memeriksa apakah path merupakan berkas hasil unggahan aplikasi.
     */
    public static function milikUnggahan(?string $path): bool
    {
        if (blank($path) || ! Str::contains($path, '/')) {
            return false;
        }

        $dasar = self::folderDasar();

        return $dasar === '' || Str::startsWith($path, $dasar.'/');
    }

    /**
     * URL publik untuk gambar lama (public/images) maupun unggahan Storage.
     */
    public static function url(?string $path, ?string $fallback = null): string
    {
        $path = filled($path) ? $path : $fallback;

        if (blank($path)) {
            return '';
        }

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        if (Str::startsWith($path, ['images/', '/images/', 'storage/', '/storage/'])) {
            return asset(ltrim($path, '/'));
        }

        // Data contoh lama hanya menyimpan nama berkas di public/images.
        if (! Str::contains($path, '/')) {
            return asset('images/'.$path);
        }

        return Storage::disk(self::disk())->url($path);
    }
}
