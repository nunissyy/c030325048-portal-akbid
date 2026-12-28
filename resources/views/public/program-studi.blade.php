@extends('layouts.public')

@section('title', 'Program Studi — Akademi Kebidanan Cendekia Medika')

@section('content')
    <x-page-header :title="'Program Studi ' . $prodi['nama']"
                   description="Pendidikan vokasi kebidanan yang memadukan teori, praktik laboratorium, dan praktik klinik di lahan mitra."
                   :breadcrumb="['Beranda' => route('beranda'), 'Program Studi' => null]" />

    <section class="bg-surface py-section-sm sm:py-section-lg">
        <div class="mx-auto flex max-w-6xl flex-col gap-8 px-4 sm:px-6 lg:gap-gutter-xl lg:px-8">
            {{-- Ringkasan informasi prodi --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-md border border-outline-variant bg-surface-card p-4 shadow-sm">
                    <p class="font-label text-label-sm text-on-surface-muted">Jenjang</p>
                    <p class="mt-1 font-title text-title-lg text-on-surface">{{ $prodi['nama'] }}</p>
                </div>
                <div class="rounded-md border border-outline-variant bg-surface-card p-4 shadow-sm">
                    <p class="font-label text-label-sm text-on-surface-muted">Gelar Lulusan</p>
                    <p class="mt-1 font-title text-title-lg text-on-surface">{{ $prodi['gelar'] }}</p>
                </div>
                <div class="rounded-md border border-outline-variant bg-surface-card p-4 shadow-sm">
                    <p class="font-label text-label-sm text-on-surface-muted">Masa Studi</p>
                    <p class="mt-1 font-title text-title-lg text-on-surface">{{ $prodi['masa_studi'] }}</p>
                </div>
                <div class="rounded-md border border-outline-variant bg-surface-card p-4 shadow-sm">
                    <p class="font-label text-label-sm text-on-surface-muted">Akreditasi</p>
                    <p class="mt-1 font-title text-title-lg text-primary">{{ $prodi['akreditasi'] }}</p>
                    <p class="font-body text-body-sm text-on-surface-muted">{{ $prodi['sk'] }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-gutter-xl">
                {{-- Konten utama --}}
                <div class="flex min-w-0 flex-col gap-6 lg:col-span-8">
                    <div class="flex flex-col gap-4">
                        <x-badge class="self-start">Gambaran Umum</x-badge>
                        <h2 class="font-headline text-headline-lg-mobile text-on-surface text-balance sm:text-headline-lg">
                            Kurikulum Berbasis Kompetensi Klinik
                        </h2>

                        @foreach ($prodi['deskripsi'] as $paragraf)
                            <p class="max-w-prose font-body text-body-md text-on-surface text-pretty leading-relaxed">
                                {{ $paragraf }}
                            </p>
                        @endforeach
                    </div>

                    <div class="grid grid-cols-1 gap-gutter-lg sm:grid-cols-2">
                        @foreach ($prodi['keunggulan'] as $item)
                            <article class="flex flex-col gap-2 rounded-md border border-outline-variant bg-surface-card p-4 shadow-sm sm:p-gutter-lg">
                                <span class="flex h-10 w-10 items-center justify-center rounded bg-surface-subtle text-secondary">
                                    <x-icon :name="$item['ikon']" class="w-5 h-5" />
                                </span>
                                <h3 class="font-title text-title-md text-on-surface break-words sm:text-title-lg">{{ $item['judul'] }}</h3>
                                <p class="font-body text-body-sm text-on-surface-muted leading-relaxed">{{ $item['deskripsi'] }}</p>
                            </article>
                        @endforeach
                    </div>

                    <div class="rounded-md border border-outline-variant bg-surface-card p-4 shadow-sm sm:p-gutter-lg">
                        <h2 class="font-headline text-headline-sm text-on-surface">Kompetensi Lulusan</h2>
                        <ul class="mt-4 flex flex-col gap-3">
                            @foreach ($prodi['kompetensi'] as $kompetensi)
                                <li class="flex items-start gap-3">
                                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-primary-container text-primary">
                                        <x-icon name="check" class="w-3.5 h-3.5" />
                                    </span>
                                    <span class="min-w-0 font-body text-body-md text-on-surface leading-relaxed">{{ $kompetensi }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                {{-- Sidebar --}}
                <aside class="flex min-w-0 flex-col gap-gutter-lg lg:col-span-4">
                    <div class="rounded-md border border-outline-variant bg-surface-card p-4 shadow-sm sm:p-gutter-lg">
                        <h2 class="font-headline text-headline-sm text-on-surface">Prospek Karier</h2>
                        <ul class="mt-3 flex flex-col gap-2.5">
                            @foreach ($prodi['prospek'] as $karier)
                                <li class="flex items-start gap-2.5 font-body text-body-sm text-on-surface">
                                    <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-secondary" aria-hidden="true"></span>
                                    <span class="min-w-0">{{ $karier }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="flex flex-col gap-3 rounded-md border border-outline-variant bg-surface-alt p-4 sm:p-gutter-lg">
                        <h3 class="font-title text-title-lg text-on-surface">Informasi PMB 2027</h3>
                        <p class="font-body text-body-sm text-on-surface-muted leading-relaxed">
                            {{ $prodi['catatan_pmb'] }}
                        </p>
                        <a href="{{ route('berita.index') }}"
                           class="inline-flex items-center justify-center rounded-[10px] bg-primary px-4 py-2.5 font-label text-label-md text-on-primary transition-colors duration-150 hover:bg-primary-hover">
                            Baca Pengumuman Terbaru
                        </a>
                        <a href="{{ route('fasilitas') }}"
                           class="inline-flex items-center justify-center rounded-[10px] border border-primary bg-surface-card px-4 py-2.5 font-label text-label-md text-primary transition-colors duration-150 hover:bg-primary-container">
                            Lihat Fasilitas Kampus
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
