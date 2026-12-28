@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna')
@section('page_description', 'Daftar akun admin dan editor yang dapat mengakses panel portal')

@section('content')
    @php
        $bulanSingkat = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    @endphp

    <div class="flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-1">
            <h2 class="font-headline text-headline-sm text-on-surface">Daftar Pengguna</h2>
            <p class="font-body text-body-sm text-on-surface-muted">
                Manajemen pengguna hanya dapat diakses oleh admin. Editor hanya mengelola berita dan pengumuman.
            </p>
        </div>

        <div class="w-full overflow-x-auto rounded-md border border-outline-variant bg-surface-card">
            <table class="w-full min-w-[640px] border-collapse text-left">
                <thead class="border-b border-outline-variant bg-surface-subtle">
                    <tr>
                        <th scope="col" class="px-gutter-lg py-3"><span class="font-label text-label-md text-on-surface">Nama</span></th>
                        <th scope="col" class="px-gutter-lg py-3"><span class="font-label text-label-md text-on-surface">Email</span></th>
                        <th scope="col" class="px-gutter-lg py-3"><span class="font-label text-label-md text-on-surface">Peran</span></th>
                        <th scope="col" class="px-gutter-lg py-3"><span class="font-label text-label-md text-on-surface">Terdaftar</span></th>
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
                                    {{ $item->created_at ? $item->created_at->format('d').' '.$bulanSingkat[$item->created_at->month].' '.$item->created_at->year : '-' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-gutter-lg py-8 text-center font-body text-body-sm text-on-surface-muted">
                                Belum ada pengguna terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-pagination :paginator="$pengguna" />
    </div>
@endsection
