<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    /**
     * Admin dan editor boleh membuka daftar berita/pengumuman.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    /**
     * Admin dan editor boleh melihat detail berita/pengumuman.
     */
    public function view(User $user, Post $post): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    /**
     * Admin dan editor boleh menambah berita/pengumuman.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    /**
     * Admin dan editor boleh mengubah berita/pengumuman.
     */
    public function update(User $user, Post $post): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    /**
     * Admin dan editor boleh menghapus berita/pengumuman.
     */
    public function delete(User $user, Post $post): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }
}
