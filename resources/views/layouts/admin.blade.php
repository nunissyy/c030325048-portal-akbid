@php
    $penggunaAktif = auth()->user();
    $inisial = collect(explode(' ', trim($penggunaAktif->name)))
        ->filter()
        ->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin') — Akademi Kebidanan Cendekia Medika</title>
    <meta name="description" content="Panel admin Portal Akademi Kebidanan Cendekia Medika.">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface font-body text-on-surface antialiased">
    <a href="#konten-admin"
       class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-[10px] focus:bg-surface-card focus:px-4 focus:py-2 focus:font-label focus:text-label-md focus:text-primary focus:shadow-md">
        Lewati ke konten utama
    </a>

    <div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" class="min-h-screen lg:flex">
        {{-- Latar gelap saat menu samping terbuka di layar kecil --}}
        <div x-show="sidebarOpen"
             x-cloak
             x-transition.opacity
             @click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-ink/50 lg:hidden"
             aria-hidden="true"></div>

        {{-- Menu samping admin --}}
        <aside id="menu-admin" class="fixed inset-y-0 left-0 z-50 flex max-h-screen w-[260px] flex-col justify-between gap-gutter-xl overflow-y-auto overscroll-contain bg-primary p-gutter-lg text-on-primary transition-transform duration-200 lg:static lg:max-h-none lg:translate-x-0"
               :class="{ '-translate-x-full': ! sidebarOpen, 'translate-x-0': sidebarOpen }"
               aria-label="Menu samping admin">
            <div class="flex flex-col gap-gutter-lg">
                <div class="flex items-center justify-between gap-2">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-primary">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-on-primary/15 text-on-primary">
                            <x-icon name="health_and_safety" class="h-5 w-5" />
                        </span>
                        <span class="flex min-w-0 flex-col">
                            <span class="font-headline text-title-md text-on-primary">Cendekia Medika</span>
                            <span class="font-label text-label-sm text-on-primary">Panel Admin Portal</span>
                        </span>
                    </a>
                    <button type="button"
                            @click="sidebarOpen = false"
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-on-primary/10 text-on-primary transition-colors hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-primary lg:hidden"
                            aria-label="Tutup menu admin">
                        <x-icon name="close" class="h-5 w-5" />
                    </button>
                </div>

                @php
                    $menuAdmin = [
                        ['rute' => 'admin.dashboard', 'label' => 'Dashboard', 'ikon' => 'dashboard'],
                        ['rute' => 'admin.berita.*', 'label' => 'Kelola Berita', 'ikon' => 'newspaper'],
                        ['rute' => 'admin.pengumuman.*', 'label' => 'Kelola Pengumuman', 'ikon' => 'campaign'],
                        ['rute' => 'admin.hero-slider.*', 'label' => 'Hero Slider', 'ikon' => 'target', 'khususAdmin' => true],
                        ['rute' => 'admin.sambutan.*', 'label' => 'Sambutan Pimpinan', 'ikon' => 'heart', 'tujuan' => 'admin.sambutan.edit', 'khususAdmin' => true],
                        ['rute' => 'admin.visi-misi.*', 'label' => 'Visi & Misi', 'ikon' => 'verified', 'tujuan' => 'admin.visi-misi.edit', 'khususAdmin' => true],
                        ['rute' => 'admin.program-studi.*', 'label' => 'Program Studi', 'ikon' => 'school', 'khususAdmin' => true],
                        ['rute' => 'admin.fasilitas.*', 'label' => 'Fasilitas', 'ikon' => 'clinical_notes', 'khususAdmin' => true],
                        ['rute' => 'admin.testimoni.*', 'label' => 'Testimoni', 'ikon' => 'info', 'khususAdmin' => true],
                        ['rute' => 'admin.tautan.*', 'label' => 'Tautan Footer', 'ikon' => 'open_in_new', 'khususAdmin' => true],
                        ['rute' => 'admin.pengabdian.*', 'label' => 'Pengabdian Masyarakat', 'ikon' => 'volunteer_activism', 'khususAdmin' => true],
                        ['rute' => 'admin.pengguna.*', 'label' => 'Manajemen Pengguna', 'ikon' => 'users', 'khususAdmin' => true],
                    ];
                @endphp

                <nav aria-label="Menu Admin" class="flex flex-col gap-gutter-xs">
                    @foreach ($menuAdmin as $menu)
                        @php
                            $bolehAkses = empty($menu['khususAdmin']) || $penggunaAktif->isAdmin();
                        @endphp
                        @if ($bolehAkses)
                            @php
                                $aktif = request()->routeIs($menu['rute']);
                            @endphp
                            <a href="{{ route($menu['tujuan'] ?? str_replace('*', 'index', $menu['rute'])) }}"
                               @if ($aktif) aria-current="page" @endif
                               class="flex items-center gap-gutter-sm rounded px-gutter-md py-2.5 font-label text-label-md transition-colors duration-150 {{ $aktif ? 'bg-primary-hover text-on-primary' : 'text-on-primary hover:bg-primary-hover' }}">
                                <x-icon :name="$menu['ikon']" class="h-5 w-5" />
                                <span>{{ $menu['label'] }}</span>
                            </a>
                        @endif
                    @endforeach

                    <a href="{{ route('beranda') }}"
                       class="flex items-center gap-gutter-sm rounded px-gutter-md py-2.5 font-label text-label-md text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                        <x-icon name="open_in_new" class="h-5 w-5" />
                        <span>Lihat Portal Publik</span>
                    </a>
                </nav>
            </div>

            <div aria-label="Profil pengguna" class="mt-gutter-xl flex shrink-0 flex-col gap-gutter-md border-t border-on-primary/20 pt-gutter-lg">
                <div class="flex items-center gap-gutter-sm">
                    <span aria-hidden="true" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-tertiary font-title text-title-md text-on-tertiary">{{ $inisial }}</span>
                    <div class="flex min-w-0 flex-col">
                        <span class="truncate font-title text-body-sm font-bold text-on-primary">{{ $penggunaAktif->name }}</span>
                        <span class="font-body text-label-sm text-on-primary">{{ $penggunaAktif->isAdmin() ? 'Admin' : 'Editor' }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 rounded font-label text-label-sm text-on-primary transition-opacity hover:opacity-80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-primary">
                        <x-icon name="logout" class="h-4 w-4" />
                        <span>Keluar dari Sesi</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Area kerja utama --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex items-center justify-between gap-3 border-b border-outline-variant bg-surface-card px-4 py-4 sm:px-6 lg:px-gutter-xl">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button"
                            @click="sidebarOpen = true"
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-surface-subtle text-primary transition-colors hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary lg:hidden"
                            aria-label="Buka menu admin"
                            aria-controls="menu-admin"
                            :aria-expanded="sidebarOpen.toString()">
                        <x-icon name="menu" class="h-5 w-5" />
                    </button>
                    <div class="min-w-0">
                        <h1 class="truncate font-headline text-headline-sm text-on-surface sm:text-headline-md">@yield('page_title', 'Dashboard Admin')</h1>
                        <p class="hidden font-body text-body-sm text-on-surface-muted sm:block">@yield('page_description', 'Ringkasan aktivitas portal Akademi Kebidanan Cendekia Medika')</p>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                    <span class="hidden rounded-full bg-tertiary px-3 py-1 font-label text-label-sm text-on-tertiary sm:inline-flex">
                        {{ $penggunaAktif->isAdmin() ? 'Admin' : 'Editor' }}
                    </span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-primary font-title text-body-sm text-on-primary" aria-hidden="true">{{ $inisial }}</span>
                </div>
            </header>

            <main id="konten-admin" class="min-w-0 flex-1 p-4 sm:p-6 lg:p-gutter-xl">
                @if (session('status'))
                    <div role="status" class="mb-gutter-lg rounded border border-primary/30 bg-primary-container px-4 py-3 font-body text-body-sm text-on-primary-container">
                        {{ session('status') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
