<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;

class BeritaController extends PostAdminController
{
    protected string $tipe = Post::TIPE_BERITA;

    protected string $modul = 'berita';

    protected string $label = 'Berita';
}
