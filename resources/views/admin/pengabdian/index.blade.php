@extends('layouts.admin')

@section('title', 'Kelola Pengabdian Masyarakat')
@section('page_title', 'Kelola Pengabdian Masyarakat')
@section('page_description', 'Daftar kegiatan pengabdian, pencarian judul/lokasi, dan pengelolaan konten')

@section('content')
    <div class="flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col gap-1">
                <h2 class="font-headline text-headline-sm text-on-surface">Daftar Kegiatan Pengabdian</h2>
                <p class="font-body text-body-sm text-on-surface-muted">
                    Total {{ $pengabdian->total() }} kegiatan tersimpan.
                </p>
            </div>
            <a href="{{ route('admin.pengabdian.create') }}"
               class="inline-flex items-center justify-center gap-1.5 self-start rounded-[10px] bg-primary px-4 py-2.5 font-label text-label-md text-on-primary transition-colors hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                <x-icon name="add" class="h-4 w-4" />
                <span>Tambah Kegiatan</span>
            </a>
        </div>

        <form method="GET" action="{{ route('admin.pengabdian.index') }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <div class="relative min-w-0 flex-1 sm:max-w-sm">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-muted">
                    <x-icon name="search" class="h-4 w-4" />
                </span>
                <label for="cari" class="sr-only">Cari kegiatan berdasarkan judul atau lokasi</label>
                <input id="cari" type="search" name="q" value="{{ $q }}" placeholder="Cari judul atau lokasi kegiatan..."
                       class="w-full rounded border border-outline bg-surface-card py-2.5 pl-9 pr-3 font-body text-body-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
            </div>
            <label for="status" class="sr-only">Filter status</label>
            <select id="status" name="status"
                    class="rounded border border-outline bg-surface-card px-gutter-md py-2.5 font-body text-body-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                <option value="">Semua Status</option>
                <option value="published" @selected($status === 'published')>Terbit</option>
                <option value="draft" @selected($status === 'draft')>Draf</option>
            </select>
            <button type="submit" class="rounded-[10px] bg-primary px-4 py-2.5 font-label text-label-md text-on-primary transition-colors hover:bg-primary-hover">
                Terapkan
            </button>
        </form>

        <div class="w-full overflow-x-auto rounded-md border border-outline-variant bg-surface-card">
            <table class="w-full min-w-[820px] border-collapse text-left">
                <thead class="border-b border-outline-variant bg-surface-subtle">
                    <tr>
                        <th scope="col" class="px-gutter-lg py-3 font-label text-label-md text-on-surface">Judul</th>
                        <th scope="col" class="px-gutter-lg py-3 font-label text-label-md text-on-surface">Lokasi</th>
                        <th scope="col" class="px-gutter-lg py-3 font-label text-label-md text-on-surface">Jadwal</th>
                        <th scope="col" class="px-gutter-lg py-3 font-label text-label-md text-on-surface">Peserta</th>
                        <th scope="col" class="px-gutter-lg py-3 font-label text-label-md text-on-surface">Status</th>
                        <th scope="col" class="px-gutter-lg py-3 text-right font-label text-label-md text-on-surface">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($pengabdian as $item)
                        <tr class="transition-colors hover:bg-surface">
                            <td class="px-gutter-lg py-3.5">
                                <p class="font-body text-body-sm font-bold text-on-surface">{{ $item->judul }}</p>
                                <p class="font-body text-label-sm text-on-surface-muted">{{ $item->kategori ?: 'Umum' }} · /{{ $item->slug }}</p>
                            </td>
                            <td class="px-gutter-lg py-3.5 font-body text-body-sm text-on-surface-muted">{{ $item->lokasi }}</td>
                            <td class="px-gutter-lg py-3.5 font-body text-body-sm text-on-surface-muted tabular-nums">
                                {{ \App\Support\Tanggal::ringkas($item->tanggal_mulai) }}
                                @if ($item->tanggal_selesai && $item->tanggal_selesai->toDateString() !== $item->tanggal_mulai->toDateString())
                                    – {{ \App\Support\Tanggal::ringkas($item->tanggal_selesai) }}
                                @endif
                            </td>
                            <td class="px-gutter-lg py-3.5 font-body text-body-sm text-on-surface-muted tabular-nums">{{ $item->jumlah_peserta }}</td>
                            <td class="px-gutter-lg py-3.5">
                                @if ($item->status === \App\Models\CommunityService::STATUS_PUBLISHED)
                                    <span class="inline-flex rounded-full bg-primary-container px-2.5 py-0.5 font-label text-label-sm text-on-primary-container">Terbit</span>
                                @else
                                    <span class="inline-flex rounded-full bg-tertiary px-2.5 py-0.5 font-label text-label-sm text-on-tertiary">Draf</span>
                                @endif
                            </td>
                            <td class="px-gutter-lg py-3.5">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.pengabdian.edit', $item) }}"
                                       class="rounded border border-outline-variant px-3 py-1.5 font-label text-label-sm text-primary transition-colors hover:border-primary">
                                        Sunting
                                    </a>
                                    <form method="POST" action="{{ route('admin.pengabdian.destroy', $item) }}" onsubmit="return confirm('Hapus kegiatan pengabdian ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded border border-error/40 px-3 py-1.5 font-label text-label-sm text-error transition-colors hover:bg-error/5">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-gutter-lg py-8 text-center font-body text-body-sm text-on-surface-muted">
                                Belum ada kegiatan pengabdian yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-pagination :paginator="$pengabdian" />
    </div>
@endsection
