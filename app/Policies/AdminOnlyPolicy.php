<?php

namespace App\Policies;

use App\Models\User;

class AdminOnlyPolicy
{
    /**
     * Hanya admin yang boleh mengelola modul konten selain berita dan pengumuman.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Hanya admin yang boleh melihat detail data modul.
     */
    public function view(User $user, mixed $model = null): bool
    {
        return $user->isAdmin();
    }

    /**
     * Hanya admin yang boleh menambah data modul.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Hanya admin yang boleh mengubah data modul.
     */
    public function update(User $user, mixed $model = null): bool
    {
        return $user->isAdmin();
    }

    /**
     * Hanya admin yang boleh menghapus data modul.
     */
    public function delete(User $user, mixed $model = null): bool
    {
        return $user->isAdmin();
    }
}
