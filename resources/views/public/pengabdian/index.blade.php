@extends('layouts.public')

@section('title', 'Pengabdian Masyarakat — Akademi Kebidanan Cendekia Medika')

@section('content')
    <x-page-header title="Program Pengabdian Masyarakat"
                   description="Wujud nyata kontribusi dosen dan mahasiswi Akademi Kebidanan Cendekia Medika dalam meningkatkan derajat kesehatan ibu, bayi, dan keluarga."
                   :breadcrumb="['Beranda' => route('beranda'), 'Pengabdian Masyarakat' => null]">
        <x-slot:samping>
            <div class="flex flex-wrap items-center gap-4 rounded-md border border-outline-variant bg-surface-card px-4 py-3 sm:gap-6 sm:px-5">
                <div>
                    <p class="font-headline text-title-lg text-primary tabular-nums">14 Desa</p>
                    <p class="font-body text-body-sm text-on-surface-muted">Wilayah Binaan</p>
                </div>
                <div class="h-8 w-px bg-outline-variant" aria-hidden="true"></div>
                <div>
                    <p class="font-headline text-title-lg text-primary tabular-nums">1.420+</p>
                    <p class="font-body text-body-sm text-on-surface-muted">Warga Terlayani 2026</p>
                </div>
            </div>
        </x-slot:samping>

        <div class="pt-2">
            <form action="{{ route('pengabdian.index') }}" method="GET" role="search"
                  class="flex w-full flex-col gap-2 sm:flex-row sm:items-center sm:gap-3">
                <label for="pengabdian-search" class="sr-only">Cari kegiatan pengabdian berdasarkan judul atau lokasi</label>
                <div class="relative min-w-0 flex-1 sm:max-w-xl">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-muted">
                        <x-icon name="search" class="w-4 h-4" />
                    </span>
                    <input id="pengabdian-search"
                           type="search"
                           name="q"
                           value="{{ $q }}"
                           placeholder="Cari judul kegiatan atau lokasi..."
                           class="w-full rounded-[10px] border border-outline bg-surface-card py-2.5 pl-9 pr-3 font-body text-body-sm text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-[10px] bg-primary px-4 py-2.5 font-label text-label-md text-on-primary transition-colors duration-150 hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        Cari
                    </button>

                    @if ($q !== '')
                        <a href="{{ route('pengabdian.index') }}"
                           class="inline-flex items-center justify-center rounded-[10px] border border-outline-variant bg-surface-card px-4 py-2.5 font-label text-label-md text-on-surface transition-colors duration-150 hover:border-primary">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </x-page-header>

    <section class="bg-surface py-section-sm sm:py-section-lg">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 sm:px-6 lg:gap-gutter-xl lg:px-8">
            @if ($q !== '')
                <p class="font-body text-body-sm text-on-surface-muted">
                    Menampilkan <span class="font-label text-label-md text-on-surface">{{ $totalHasil }}</span> kegiatan
                    untuk pencarian <span class="font-label text-label-md text-on-surface">"{{ $q }}"</span>.
                </p>
            @endif

            @php
                $halamanKosong = $pengabdian->isEmpty() && $totalHasil > 0;
            @endphp

            @if ($totalHasil === 0 || $pengabdian->isEmpty())
                <div class="rounded-md border border-outline-variant bg-surface-card p-8 text-center shadow-sm">
                    <h2 class="font-headline text-headline-sm text-on-surface">
                        {{ $halamanKosong ? 'Halaman tidak memiliki kegiatan' : 'Kegiatan tidak ditemukan' }}
                    </h2>
                    <p class="mx-auto mt-2 max-w-md font-body text-body-sm text-on-surface-muted">
                        @if ($halamanKosong)
                            Halaman yang Anda buka berada di luar jangkauan daftar kegiatan. Silakan kembali ke halaman pertama.
                        @else
                            Tidak ada kegiatan pengabdian yang cocok dengan judul atau lokasi tersebut. Coba gunakan kata kunci lain.
                        @endif
                    </p>
                    <a href="{{ $halamanKosong ? route('pengabdian.index', array_filter(['q' => $q])) : route('pengabdian.index') }}"
                       class="mt-4 inline-flex items-center justify-center rounded-[10px] bg-primary px-4 py-2.5 font-label text-label-md text-on-primary transition-colors hover:bg-primary-hover">
                        {{ $halamanKosong ? 'Kembali ke Halaman Pertama' : 'Lihat Semua Kegiatan' }}
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 items-stretch gap-gutter-lg sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($pengabdian as $kegiatan)
                        <x-service-card :kegiatan="$kegiatan" />
                    @endforeach
                </div>

                <x-pagination :paginator="$pengabdian" />
            @endif
        </div>
    </section>
@endsection
