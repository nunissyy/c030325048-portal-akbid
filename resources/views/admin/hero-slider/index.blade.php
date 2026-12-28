@extends('layouts.admin')

@section('title', 'Kelola Hero Slider')
@section('page_title', 'Kelola Hero Slider')
@section('page_description', 'Daftar slide hero pada halaman beranda portal')

@section('content')
    <div class="flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col gap-1">
                <h2 class="font-headline text-headline-sm text-on-surface">Daftar Slide Hero</h2>
                <p class="font-body text-body-sm text-on-surface-muted">Total {{ $slides->total() }} slide tersimpan.</p>
            </div>
            <a href="{{ route('admin.hero-slider.create') }}"
               class="inline-flex items-center justify-center gap-1.5 self-start rounded-[10px] bg-primary px-4 py-2.5 font-label text-label-md text-on-primary transition-colors hover:bg-primary-hover">
                <x-icon name="add" class="h-4 w-4" />
                <span>Tambah Slide</span>
            </a>
        </div>

        <form method="GET" action="{{ route('admin.hero-slider.index') }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <div class="relative min-w-0 flex-1 sm:max-w-sm">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-muted">
                    <x-icon name="search" class="h-4 w-4" />
                </span>
                <label for="cari" class="sr-only">Cari slide</label>
                <input id="cari" type="search" name="q" value="{{ $q }}" placeholder="Cari judul atau badge slide..."
                       class="w-full rounded border border-outline bg-surface-card py-2.5 pl-9 pr-3 font-body text-body-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
            </div>
            <button type="submit" class="rounded-[10px] bg-primary px-4 py-2.5 font-label text-label-md text-on-primary transition-colors hover:bg-primary-hover">
                Cari
            </button>
        </form>

        <div class="w-full overflow-x-auto rounded-md border border-outline-variant bg-surface-card">
            <table class="w-full min-w-[720px] border-collapse text-left">
                <thead class="border-b border-outline-variant bg-surface-subtle">
                    <tr>
                        <th scope="col" class="px-gutter-lg py-3 font-label text-label-md text-on-surface">Slide</th>
                        <th scope="col" class="px-gutter-lg py-3 font-label text-label-md text-on-surface">Urutan</th>
                        <th scope="col" class="px-gutter-lg py-3 font-label text-label-md text-on-surface">Status</th>
                        <th scope="col" class="px-gutter-lg py-3 text-right font-label text-label-md text-on-surface">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($slides as $slide)
                        <tr class="transition-colors hover:bg-surface">
                            <td class="px-gutter-lg py-3.5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ \App\Support\Media::url($slide->gambar) }}" alt="{{ $slide->gambar_alt ?: $slide->judul }}"
                                         class="h-14 w-24 shrink-0 rounded border border-outline-variant object-cover">
                                    <div class="min-w-0">
                                        <p class="font-body text-body-sm font-bold text-on-surface">{{ $slide->judul }}</p>
                                        <p class="font-body text-label-sm text-on-surface-muted">{{ $slide->badge ?: '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-gutter-lg py-3.5 font-body text-body-sm text-on-surface-muted tabular-nums">{{ $slide->urutan }}</td>
                            <td class="px-gutter-lg py-3.5">
                                @if ($slide->status === \App\Models\HeroSlide::STATUS_PUBLISHED)
                                    <span class="inline-flex rounded-full bg-primary-container px-2.5 py-0.5 font-label text-label-sm text-on-primary-container">Terbit</span>
                                @else
                                    <span class="inline-flex rounded-full bg-tertiary px-2.5 py-0.5 font-label text-label-sm text-on-tertiary">Draf</span>
                                @endif
                            </td>
                            <td class="px-gutter-lg py-3.5">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.hero-slider.edit', $slide) }}"
                                       class="rounded border border-outline-variant px-3 py-1.5 font-label text-label-sm text-primary transition-colors hover:border-primary">Sunting</a>
                                    <form method="POST" action="{{ route('admin.hero-slider.destroy', $slide) }}" onsubmit="return confirm('Hapus slide hero ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded border border-error/40 px-3 py-1.5 font-label text-label-sm text-error transition-colors hover:bg-error/5">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-gutter-lg py-8 text-center font-body text-body-sm text-on-surface-muted">Belum ada slide hero.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-pagination :paginator="$slides" />
    </div>
@endsection
