<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin — Akademi Kebidanan Cendekia Medika</title>
    <meta name="description" content="Halaman login panel admin Portal Akademi Kebidanan Cendekia Medika.">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface-alt font-body text-on-surface antialiased">
    <div class="flex min-h-screen flex-col justify-between">
        <div class="mx-auto flex w-full max-w-7xl items-center justify-between gap-4 px-4 pt-5 sm:px-6 sm:pt-gutter-lg lg:px-gutter-xl">
            <a href="{{ route('beranda') }}"
               class="inline-flex items-center gap-1.5 font-label text-label-md text-success transition-colors hover:text-on-surface">
                <x-icon name="arrow_back" class="h-5 w-5" />
                <span>Kembali ke Portal Publik</span>
            </a>
            <span class="hidden font-mono text-mono-sm text-on-surface-muted sm:inline">PORTAL ADMIN AKADEMIK</span>
        </div>

        <main class="flex flex-1 items-center justify-center px-4 py-8 sm:px-6 sm:py-gutter-xl">
            <div class="flex w-full max-w-md flex-col gap-gutter-lg rounded-lg border border-outline-variant bg-surface-card p-6 shadow-sm sm:p-gutter-xl">
                <div class="flex flex-col items-center gap-2 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-primary text-on-primary">
                        <x-icon name="health_and_safety" class="h-7 w-7" />
                    </span>
                    <div>
                        <p class="font-label text-label-sm uppercase tracking-wider text-success">Akademi Kebidanan Cendekia Medika</p>
                        <h1 class="mt-1 font-headline text-headline-md text-on-surface">Masuk Panel Admin</h1>
                    </div>
                </div>

                @if (session('status'))
                    <div role="status" class="rounded border border-primary/30 bg-primary-container px-4 py-3 font-body text-body-sm text-on-primary-container">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-gutter-md" novalidate>
                    @csrf

                    <div class="flex flex-col gap-1">
                        <label for="email" class="font-label text-label-md text-on-surface">Email Institusi</label>
                        <div class="relative flex items-center">
                            <span aria-hidden="true" class="pointer-events-none absolute left-3 text-on-surface-muted">
                                <x-icon name="mail" class="h-5 w-5" />
                            </span>
                            <input id="email"
                                   name="email"
                                   type="email"
                                   inputmode="email"
                                   autocomplete="username"
                                   required
                                   autofocus
                                   value="{{ old('email') }}"
                                   placeholder="admin@cendekiamedika.ac.id"
                                   @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                                   class="w-full rounded border bg-surface-card py-2.5 pl-10 pr-gutter-md font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 {{ $errors->has('email') ? 'border-error' : 'border-outline' }}">
                        </div>
                        @error('email')
                            <p id="email-error" role="alert" class="font-body text-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-1" x-data="{ tampilSandi: false }">
                        <label for="password" class="font-label text-label-md text-on-surface">Kata Sandi</label>
                        <div class="relative flex items-center">
                            <span aria-hidden="true" class="pointer-events-none absolute left-3 text-on-surface-muted">
                                <x-icon name="lock" class="h-5 w-5" />
                            </span>
                            <input id="password"
                                   name="password"
                                   type="password"
                                   x-bind:type="tampilSandi ? 'text' : 'password'"
                                   autocomplete="current-password"
                                   required
                                   placeholder="Masukkan kata sandi"
                                   @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                                   class="w-full rounded border bg-surface-card py-2.5 pl-10 pr-12 font-body text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 {{ $errors->has('password') ? 'border-error' : 'border-outline' }}">
                            <button type="button"
                                    @click="tampilSandi = ! tampilSandi"
                                    x-bind:aria-label="tampilSandi ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                    aria-label="Tampilkan kata sandi"
                                    class="absolute right-2.5 flex h-8 w-8 items-center justify-center rounded text-on-surface-muted transition-colors hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                <x-icon name="visibility" class="h-5 w-5" x-show="!tampilSandi" />
                                <x-icon name="visibility_off" class="h-5 w-5" x-show="tampilSandi" x-cloak />
                            </button>
                        </div>
                        @error('password')
                            <p id="password-error" role="alert" class="font-body text-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between gap-4">
                        <label class="inline-flex cursor-pointer items-center gap-1.5">
                            <input type="checkbox"
                                   name="remember"
                                   value="1"
                                   @checked(old('remember'))
                                   class="h-4 w-4 rounded border-outline text-primary focus:ring-primary">
                            <span class="font-body text-body-sm text-on-surface-muted">Ingat perangkat ini</span>
                        </label>
                    </div>

                    <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                        <span>Masuk ke Dashboard</span>
                    </button>
                </form>

                <p class="rounded border border-outline-variant bg-surface-alt px-4 py-3 text-center font-body text-body-sm text-on-surface-muted">
                    <strong class="font-semibold text-on-surface">Admin:</strong>
                    Untuk penilaian dosen, biarkan email dan kata sandi kosong, lalu tekan
                    <span class="font-semibold text-on-surface">Masuk ke Dashboard</span>
                    <br>
                    <strong class="font-semibold text-on-surface">Editor:</strong>
                    email editor@cendekiamedika.ac.id, kata sandi 91011121
                </p>

                <div class="border-t border-outline-variant pt-gutter-md text-center">
                    <p class="font-body text-body-sm text-on-surface-muted">
                        Kendala akses akun? Hubungi Unit TI di
                        <span class="break-all font-mono text-mono-sm text-on-surface">it@cendekiamedika.ac.id</span>
                    </p>
                </div>
            </div>
        </main>

        <footer class="py-gutter-lg text-center">
            <p class="font-body text-body-sm text-on-surface-muted">© 2026 Akademi Kebidanan Cendekia Medika</p>
        </footer>
    </div>
</body>
</html>
