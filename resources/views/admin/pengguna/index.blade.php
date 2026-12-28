@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna')
@section('page_description', 'Daftar akun admin dan editor yang dapat mengakses panel portal')

@section('content')
    <div class="flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col gap-1">
                <h2 class="font-headline text-headline-sm text-on-surface">Daftar Pengguna</h2>
                <p class="font-body text-body-sm text-on-surface-muted">
                    Manajemen pengguna hanya dapat diakses oleh admin. Editor hanya mengelola berita dan pengumuman.
                </p>
            </div>
            <a href="{{ route('admin.pengguna.create') }}"
               class="inline-flex items-center justify-center gap-1.5 self-start rounded-[10px] bg-primary px-4 py-2.5 font-label text-label-md text-on-primary transition-colors hover:bg-primary-hover">
                <x-icon name="add" class="h-4 w-4" />
                <span>Tambah Pengguna</span>
            </a>
        </div>

        <form method="GET" action="{{ route('admin.pengguna.index') }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <div class="relative min-w-0 flex-1 sm:max-w-sm">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-muted">
                    <x-icon name="search" class="h-4 w-4" />
                </span>
                <label for="cari" class="sr-only">Cari pengguna</label>
                <input id="cari" type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau email..."
                       class="w-full rounded border border-outline bg-surface-card py-2.5 pl-9 pr-3 font-body text-body-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
            </div>
            <button type="submit" class="rounded-[10px] bg-primary px-4 py-2.5 font-label text-label-md text-on-primary transition-colors hover:bg-primary-hover">Cari</button>
        </form>

        <div class="w-full overflow-x-auto rounded-md border border-outline-variant bg-surface-card">
            <table class="w-full min-w-[720px] border-collapse text-left">
                <thead class="border-b border-outline-variant bg-surface-subtle">
                    <tr>
                        <th scope="col" class="px-gutter-lg py-3"><span class="font-label text-label-md text-on-surface">Nama</span></th>
                        <th scope="col" class="px-gutter-lg py-3"><span class="font-label text-label-md text-on-surface">Email</span></th>
                        <th scope="col" class="px-gutter-lg py-3"><span class="font-label text-label-md text-on-surface">Peran</span></th>
                        <th scope="col" class="px-gutter-lg py-3"><span class="font-label text-label-md text-on-surface">Terdaftar</span></th>
                        <th scope="col" class="px-gutter-lg py-3 text-right"><span class="font-label text-label-md text-on-surface">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($pengguna as $item)
                        <tr class="transition-colors hover:bg-surface">
                            <td class="px-gutter-lg py-3.5">
                                <span class="font-body text-body-sm font-bold text-on-surface">{{ $item->name }}</span>
                                @if ($item->is(auth()->user()))
                                    <span class="ml-1 inline-flex rounded-full bg-surface-subtle px-2 py-0.5 font-label text-label-sm text-on-surface-muted">Anda</span>
                                @endif
                            </td>
                            <td class="px-gutter-lg py-3.5">
                                <span class="font-body text-body-sm text-on-surface-muted">{{ $item->email }}</span>
                            </td>
                            <td class="px-gutter-lg py-3.5">
                                @if ($item->isAdmin())
                                    <span class="inline-flex rounded-full bg-primary-container px-2.5 py-0.5 font-label text-label-sm text-on-primary-container">Admin</span>
                                @else
                                    <span class="inline-flex rounded-full bg-tertiary px-2.5 py-0.5 font-label text-label-sm text-on-tertiary">Editor</span>
                                @endif
                            </td>
                            <td class="px-gutter-lg py-3.5 tabular-nums">
                                <span class="font-body text-body-sm text-on-surface-muted">
                                    {{ \App\Support\Tanggal::ringkas($item->created_at) }}
                                </span>
                            </td>
                            <td class="px-gutter-lg py-3.5">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.pengguna.edit', $item) }}"
                                       class="rounded border border-outline-variant px-3 py-1.5 font-label text-label-sm text-primary transition-colors hover:border-primary">
                                        Sunting
                                    </a>
                                    @if (! $item->is(auth()->user()))
                                        <form method="POST" action="{{ route('admin.pengguna.destroy', $item) }}" onsubmit="return confirm('Hapus pengguna ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded border border-error/40 px-3 py-1.5 font-label text-label-sm text-error transition-colors hover:bg-error/5">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-gutter-lg py-8 text-center font-body text-body-sm text-on-surface-muted">
                                Belum ada pengguna yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-pagination :paginator="$pengguna" />
    </div>
@endsection
