<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Jumlah maksimal percobaan login sebelum dikunci sementara.
     */
    public const MAX_ATTEMPTS = 5;

    /**
     * Lama penguncian percobaan login dalam detik.
     */
    public const DECAY_SECONDS = 60;

    /**
     * Semua pengunjung boleh mencoba masuk melalui formulir login.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi formulir login.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        // Email dan kata sandi yang sama-sama kosong diperbolehkan untuk masuk
        // otomatis sebagai admin melalui mode akses tanpa kredensial.
        if ($this->tanpaKredensial()) {
            return [
                'email' => ['nullable', 'string'],
                'password' => ['nullable', 'string'],
                'remember' => ['nullable', 'boolean'],
            ];
        }

        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Menentukan apakah email dan kata sandi sama-sama dikosongkan.
     */
    public function tanpaKredensial(): bool
    {
        return blank($this->input('email')) && blank($this->input('password'));
    }

    /**
     * Pesan validasi berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required' => 'Email institusi wajib diisi.',
            'email.string' => 'Email institusi tidak valid.',
            'email.email' => 'Format email institusi tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.string' => 'Kata sandi tidak valid.',
            'remember.boolean' => 'Pilihan ingat perangkat tidak valid.',
        ];
    }

    /**
     * Memproses percobaan login dengan pembatasan laju.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        if ($this->tanpaKredensial()) {
            $admin = User::query()
                ->where('role', User::ROLE_ADMIN)
                ->orderBy('id')
                ->first();

            if (! $admin) {
                throw ValidationException::withMessages([
                    'email' => 'Akun admin belum tersedia. Silakan jalankan seeder pengguna terlebih dahulu.',
                ]);
            }

            Auth::login($admin, $this->boolean('remember'));
            RateLimiter::clear($this->throttleKey());

            return;
        }

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey(), self::DECAY_SECONDS);

            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi yang Anda masukkan salah.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Memastikan pengguna belum melewati batas percobaan login.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), self::MAX_ATTEMPTS)) {
            return;
        }

        event(new Lockout($this));

        $detik = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => "Terlalu banyak percobaan masuk. Silakan coba lagi dalam {$detik} detik.",
        ]);
    }

    /**
     * Kunci pembatas percobaan berdasarkan email dan alamat IP.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
