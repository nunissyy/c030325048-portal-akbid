<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Hanya admin yang boleh membuka daftar pengguna.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Hanya admin yang boleh melihat detail pengguna.
     */
    public function view(User $user, User $pengguna): bool
    {
        return $user->isAdmin();
    }

    /**
     * Hanya admin yang boleh menambah pengguna.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Hanya admin yang boleh mengubah data pengguna.
     */
    public function update(User $user, User $pengguna): bool
    {
        return $user->isAdmin();
    }

    /**
     * Admin tidak boleh menghapus akunnya sendiri.
     */
    public function delete(User $user, User $pengguna): bool
    {
        return $user->isAdmin() && ! $user->is($pengguna);
    }
}
