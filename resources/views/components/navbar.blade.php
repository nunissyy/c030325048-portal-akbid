@php
    $menu = [
        ['label' => 'Beranda', 'url' => route('beranda'), 'aktif' => request()->routeIs('beranda')],
        ['label' => 'Profil', 'url' => route('profil'), 'aktif' => request()->routeIs('profil')],
        ['label' => 'Program Studi', 'url' => route('program-studi'), 'aktif' => request()->routeIs('program-studi')],
        ['label' => 'Berita', 'url' => route('berita.index'), 'aktif' => request()->routeIs('berita.*')],
        ['label' => 'Pengabdian', 'url' => route('pengabdian.index'), 'aktif' => request()->routeIs('pengabdian.*')],
        ['label' => 'Fasilitas', 'url' => route('fasilitas'), 'aktif' => request()->routeIs('fasilitas')],
    ];
@endphp

<header x-data="mobileMenu" @keydown.escape.window="open = false" class="sticky top-0 z-50 bg-primary text-on-primary shadow-sm">
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-3 px-4 sm:px-6 lg:gap-4 lg:px-8">
        <a href="{{ route('beranda') }}"
           class="flex min-w-0 items-center gap-2 rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-primary"
           aria-label="Beranda Akademi Kebidanan Cendekia Medika">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-on-primary/15 text-on-primary">
                <x-icon name="health_and_safety" class="w-6 h-6" />
            </span>
            <span class="flex min-w-0 flex-col">
                <span class="font-label text-[10px] uppercase tracking-wider text-on-primary sm:text-label-sm">Akademi Kebidanan</span>
                <span class="truncate font-headline text-label-lg leading-tight text-on-primary sm:text-title-md">Cendekia Medika</span>
            </span>
        </a>

        <nav aria-label="Navigasi Utama" class="hidden items-center gap-0.5 lg:flex">
            @foreach ($menu as $item)
                <a href="{{ $item['url'] }}"
                   @if ($item['aktif']) aria-current="page" @endif
                   class="rounded px-3 py-2 font-label text-label-md transition-colors duration-150 {{ $item['aktif'] ? 'bg-primary-hover text-on-primary' : 'text-on-primary hover:bg-primary-hover' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="hidden items-center gap-2 lg:flex">
            @auth
                <a href="{{ route('admin.dashboard') }}"
                   class="rounded px-3 py-2 font-label text-label-md text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                    Dashboard Admin
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="rounded px-3 py-2 font-label text-label-md text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                    Login Admin
                </a>
            @endauth
            <a href="{{ route('program-studi') }}"
               class="inline-flex items-center justify-center rounded-[10px] bg-tertiary px-3 py-2.5 font-label text-label-md text-on-tertiary transition-opacity duration-150 hover:opacity-90">
                Info PMB 2027
            </a>
        </div>

        <button type="button"
                class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded bg-on-primary/10 text-on-primary transition-colors hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-primary lg:hidden"
                @click="toggle()"
                :aria-expanded="open ? 'true' : 'false'"
                aria-controls="menu-mobile"
                aria-label="Buka menu navigasi">
            <x-icon name="menu" class="h-6 w-6" x-show="!open" />
            <x-icon name="close" class="h-6 w-6" x-show="open" x-cloak />
        </button>
    </div>

    <div id="menu-mobile"
         x-show="open"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="border-t border-on-primary/15 bg-primary lg:hidden">
        <nav aria-label="Navigasi Mobile" class="mx-auto flex max-w-7xl flex-col gap-1 px-4 py-4 sm:px-6">
            @foreach ($menu as $item)
                <a href="{{ $item['url'] }}"
                   @click="close()"
                   @if ($item['aktif']) aria-current="page" @endif
                   class="rounded px-3 py-2.5 font-label text-label-md transition-colors duration-150 {{ $item['aktif'] ? 'bg-primary-hover text-on-primary' : 'text-on-primary hover:bg-primary-hover' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach

            <div class="mt-2 flex flex-col gap-2 border-t border-on-primary/15 pt-3 sm:flex-row">
                @auth
                    <a href="{{ route('admin.dashboard') }}" @click="close()"
                       class="inline-flex flex-1 items-center justify-center rounded px-3 py-2.5 font-label text-label-md text-on-primary ring-1 ring-inset ring-on-primary/30 transition-colors hover:bg-primary-hover">
                        Dashboard Admin
                    </a>
                @else
                    <a href="{{ route('login') }}" @click="close()"
                       class="inline-flex flex-1 items-center justify-center rounded px-3 py-2.5 font-label text-label-md text-on-primary ring-1 ring-inset ring-on-primary/30 transition-colors hover:bg-primary-hover">
                        Login Admin
                    </a>
                @endauth
                <a href="{{ route('program-studi') }}" @click="close()"
                   class="inline-flex flex-1 items-center justify-center rounded-[10px] bg-tertiary px-3 py-2.5 font-label text-label-md text-on-tertiary transition-opacity hover:opacity-90">
                    Info PMB 2027
                </a>
            </div>
        </nav>
    </div>
</header>
