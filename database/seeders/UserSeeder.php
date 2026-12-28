<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    /**
     * Membuat akun admin awal dan satu akun editor contoh dari konfigurasi .env.
     */
    public function run(): void
    {
        $adminEmail = config('portal.admin_email');
        $adminPassword = config('portal.admin_password');

        if (blank($adminEmail) || blank($adminPassword)) {
            throw new RuntimeException('ADMIN_EMAIL dan ADMIN_PASSWORD wajib diisi di berkas .env.');
        }

        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Administrator Akademi Kebidanan',
                'password' => Hash::make($adminPassword),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        $editorEmail = config('portal.editor_email');
        $editorPassword = config('portal.editor_password');

        if (blank($editorEmail) || blank($editorPassword)) {
            throw new RuntimeException('EDITOR_EMAIL dan EDITOR_PASSWORD wajib diisi di berkas .env.');
        }

        User::updateOrCreate(
            ['email' => $editorEmail],
            [
                'name' => 'Editor Konten Akademi Kebidanan',
                'password' => Hash::make($editorPassword),
                'role' => User::ROLE_EDITOR,
                'email_verified_at' => now(),
            ]
        );
    }
}
