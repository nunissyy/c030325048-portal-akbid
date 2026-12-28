@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Admin')
@section('page_description', 'Ringkasan publikasi berita, pengumuman, pengabdian masyarakat, dan aktivitas portal')

@section('content')
    @php
        $bulanSingkat = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    @endphp

    <div class="flex flex-col gap-gutter-xl">
        {{-- Kartu statistik --}}
        <section aria-label="Statistik Portal" class="grid grid-cols-1 gap-gutter-lg sm:grid-cols-2 xl:grid-cols-4">
            <article class="flex flex-col gap-1 rounded-md border border-outline-variant bg-surface-card p-gutter-lg shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <span class="font-label text-label-md text-on-surface-muted">Berita Terbit</span>
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-surface-subtle text-secondary">
                        <x-icon name="newspaper" class="h-5 w-5" />
                    </span>
                </div>
                <p class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $statistik['berita'] }}</p>
                <p class="font-body text-body-sm text-on-surface-muted">Artikel berita yang tampil di portal publik</p>
            </article>

            <article class="flex flex-col gap-1 rounded-md border border-outline-variant bg-surface-card p-gutter-lg shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <span class="font-label text-label-md text-on-surface-muted">Pengumuman Aktif</span>
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-surface-alt text-on-tertiary">
                        <x-icon name="campaign" class="h-5 w-5" />
                    </span>
                </div>
                <p class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $statistik['pengumuman'] }}</p>
                <p class="font-body text-body-sm text-on-surface-muted">Pengumuman resmi yang telah diterbitkan</p>
            </article>

            <article class="flex flex-col gap-1 rounded-md border border-outline-variant bg-surface-card p-gutter-lg shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <span class="font-label text-label-md text-on-surface-muted">Kegiatan Pengabdian</span>
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-surface-subtle text-secondary">
                        <x-icon name="volunteer_activism" class="h-5 w-5" />
                    </span>
                </div>
                <p class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $statistik['pengabdian'] }}</p>
                <p class="font-body text-body-sm text-on-surface-muted">Kegiatan pengabdian masyarakat berstatus terbit</p>
            </article>

            @can('viewAny', App\Models\User::class)
                <article class="flex flex-col gap-1 rounded-md border border-outline-variant bg-surface-card p-gutter-lg shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <span class="font-label text-label-md text-on-surface-muted">Pengguna Terdaftar</span>
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-surface-subtle text-secondary">
                            <x-icon name="users" class="h-5 w-5" />
                        </span>
                    </div>
                    <p class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $statistik['pengguna'] }}</p>
                    <p class="font-body text-body-sm text-on-surface-muted">Admin dan editor panel portal</p>
                </article>
            @endcan
        </section>

        <div class="grid grid-cols-1 items-start gap-gutter-xl lg:grid-cols-12">
            {{-- Publikasi terbaru --}}
            <section class="flex min-w-0 flex-col gap-gutter-md lg:col-span-8">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="font-headline text-headline-sm text-on-surface">Publikasi Terbaru</h2>
                    <span class="font-label text-label-sm text-on-surface-muted">5 data terakhir</span>
                </div>

                <div class="w-full overflow-x-auto rounded-md border border-outline-variant bg-surface-card">
                    <table class="w-full min-w-[560px] border-collapse text-left">
                        <thead class="border-b border-outline-variant bg-surface-subtle">
                            <tr>
                                <th scope="col" class="px-gutter-lg py-3"><span class="font-label text-label-md text-on-surface">Judul Konten</span></th>
                                <th scope="col" class="px-gutter-lg py-3"><span class="font-label text-label-md text-on-surface">Modul</span></th>
                                <th scope="col" class="px-gutter-lg py-3"><span class="font-label text-label-md text-on-surface">Tanggal</span></th>
                                <th scope="col" class="px-gutter-lg py-3"><span class="font-label text-label-md text-on-surface">Status</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            @forelse ($publikasiTerbaru as $post)
                                @php
                                    $tanggal = $post->published_at ?? $post->created_at;
                                @endphp
                                <tr class="transition-colors hover:bg-surface">
                                    <td class="px-gutter-lg py-3.5">
                                        <span class="font-body text-body-sm font-bold text-on-surface">{{ $post->judul }}</span>
                                    </td>
                                    <td class="px-gutter-lg py-3.5">
                                        <span class="font-body text-body-sm text-on-surface-muted">{{ $post->tipe === App\Models\Post::TIPE_BERITA ? 'Berita' : 'Pengumuman' }}</span>
                                    </td>
                                    <td class="px-gutter-lg py-3.5 tabular-nums">
                                        <span class="font-body text-body-sm text-on-surface-muted">
                                            {{ $tanggal ? $tanggal->format('d').' '.$bulanSingkat[$tanggal->month].' '.$tanggal->year : '-' }}
                                        </span>
                                    </td>
                                    <td class="px-gutter-lg py-3.5">
                                        @if ($post->status === App\Models\Post::STATUS_PUBLISHED)
                                            <span class="inline-flex rounded-full bg-primary-container px-2.5 py-0.5 font-label text-label-sm text-on-primary-container">Terbit</span>
                                        @else
                                            <span class="inline-flex rounded-full bg-tertiary px-2.5 py-0.5 font-label text-label-sm text-on-tertiary">Draf</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-gutter-lg py-8 text-center font-body text-body-sm text-on-surface-muted">
                                        Belum ada publikasi berita atau pengumuman.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Akses cepat --}}
            <section class="flex min-w-0 flex-col gap-gutter-md lg:col-span-4">
                <h2 class="font-headline text-headline-sm text-on-surface">Akses Cepat</h2>
                <div class="flex flex-col gap-gutter-md">
                    @can('viewAny', App\Models\User::class)
                        <a href="{{ route('admin.pengguna.index') }}"
                           class="flex items-center justify-between gap-gutter-md rounded-md border border-outline-variant bg-surface-alt p-gutter-lg transition-colors hover:border-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                            <div>
                                <h3 class="font-title text-title-md text-on-surface">Manajemen Pengguna</h3>
                                <p class="font-body text-body-sm text-on-surface-muted">Lihat daftar akun admin dan editor portal</p>
                            </div>
                            <x-icon name="arrow_forward" class="h-5 w-5 shrink-0 text-primary" />
                        </a>
                    @endcan

                    <a href="{{ route('beranda') }}"
                       class="flex items-center justify-between gap-gutter-md rounded-md border border-outline-variant bg-surface-alt p-gutter-lg transition-colors hover:border-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <div>
                            <h3 class="font-title text-title-md text-on-surface">Lihat Portal Publik</h3>
                            <p class="font-body text-body-sm text-on-surface-muted">Periksa tampilan halaman portal sebagai pengunjung</p>
                        </div>
                        <x-icon name="arrow_forward" class="h-5 w-5 shrink-0 text-primary" />
                    </a>
                </div>
            </section>
        </div>
    </div>
@endsection
