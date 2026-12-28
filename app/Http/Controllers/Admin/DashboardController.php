<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommunityService;
use App\Models\Post;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan ringkasan portal pada panel admin.
     */
    public function index(): View
    {
        $statistik = [
            'berita' => Post::published()->where('tipe', Post::TIPE_BERITA)->count(),
            'pengumuman' => Post::published()->where('tipe', Post::TIPE_PENGUMUMAN)->count(),
            'pengabdian' => CommunityService::published()->count(),
            'pengguna' => User::count(),
        ];

        $publikasiTerbaru = Post::with('author')
            ->latest('published_at')
            ->latest('id')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'statistik' => $statistik,
            'publikasiTerbaru' => $publikasiTerbaru,
        ]);
    }
}
