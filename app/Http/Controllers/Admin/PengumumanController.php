<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;

class PengumumanController extends PostAdminController
{
    protected string $tipe = Post::TIPE_PENGUMUMAN;

    protected string $modul = 'pengumuman';

    protected string $label = 'Pengumuman';
}
