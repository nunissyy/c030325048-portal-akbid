<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Menampilkan daftar pengguna panel admin (khusus admin).
     */
    public function index(): View
    {
        Gate::authorize('viewAny', User::class);

        $pengguna = User::orderBy('role')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.pengguna.index', [
            'pengguna' => $pengguna,
        ]);
    }
}
