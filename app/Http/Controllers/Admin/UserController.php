<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PenggunaRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Menampilkan daftar pengguna panel admin (khusus admin).
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $q = trim((string) $request->query('q', ''));

        $pengguna = User::query()
            ->when($q !== '', fn ($query) => $query->cari($q))
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengguna.index', [
            'pengguna' => $pengguna,
            'q' => $q,
        ]);
    }

    /**
     * Menampilkan formulir tambah pengguna.
     */
    public function create(): View
    {
        Gate::authorize('create', User::class);

        return view('admin.pengguna.form', [
            'pengguna' => new User(['role' => User::ROLE_EDITOR]),
        ]);
    }

    /**
     * Menyimpan pengguna baru dengan kata sandi ter-hash.
     */
    public function store(PenggunaRequest $request): RedirectResponse
    {
        Gate::authorize('create', User::class);

        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('status', 'Pengguna berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir sunting pengguna.
     */
    public function edit(User $pengguna): View
    {
        Gate::authorize('update', $pengguna);

        return view('admin.pengguna.form', [
            'pengguna' => $pengguna,
        ]);
    }

    /**
     * Memperbarui pengguna; kata sandi hanya diganti bila diisi.
     */
    public function update(PenggunaRequest $request, User $pengguna): RedirectResponse
    {
        Gate::authorize('update', $pengguna);

        $data = $request->validated();

        if (filled($data['password'] ?? null)) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $pengguna->update($data);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('status', 'Pengguna berhasil diperbarui.');
    }

    /**
     * Menghapus pengguna selain akun yang sedang masuk.
     */
    public function destroy(User $pengguna): RedirectResponse
    {
        Gate::authorize('delete', $pengguna);

        $pengguna->delete();

        return redirect()
            ->route('admin.pengguna.index')
            ->with('status', 'Pengguna berhasil dihapus.');
    }
}
