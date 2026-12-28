@extends('layouts.public')

@section('title', 'Berita & Kabar Kampus — Akademi Kebidanan Cendekia Medika')

@section('content')
    <x-page-header title="Berita & Kabar Kampus"
                   description="Dokumentasi kegiatan akademik, prestasi mahasiswi, kemitraan klinik, dan informasi resmi Akademi Kebidanan Cendekia Medika."
                   :breadcrumb="['Beranda' => route('beranda'), 'Berita & Informasi' => null]">
        <x-slot:samping>
            <form action="{{ route('berita.index') }}" method="GET" role="search"
                  class="flex w-full items-center gap-2 md:w-80">
                @if ($kategoriAktif !== '')
                    <input type="hidden" name="kategori" value="{{ $kategoriAktif }}">
                @endif

                <label for="berita-search" class="sr-only">Cari berita</label>
                <div class="relative min-w-0 flex-1">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-muted">
                        <x-icon name="search" class="w-4 h-4" />
                    </span>
                    <input id="berita-search"
                           type="search"
                           name="q"
                           value="{{ $q }}"
                           placeholder="Cari judul atau topik berita..."
                           class="w-full rounded-[10px] border border-outline bg-surface-card py-2.5 pl-9 pr-3 font-body text-body-sm text-on-surface placeholder:text-on-surface-muted focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                </div>

                <button type="submit"
                        class="shrink-0 rounded-[10px] bg-primary px-4 py-2.5 font-label text-label-md text-on-primary transition-colors duration-150 hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                    Cari
                </button>
            </form>
        </x-slot:samping>

        <div class="flex flex-wrap items-center gap-2 pt-2">
            <a href="{{ route('berita.index', array_filter(['q' => $q])) }}"
               @if ($kategoriAktif === '') aria-current="true" @endif
               class="inline-flex items-center rounded-full px-3 py-1.5 font-label text-label-md transition-colors duration-150 {{ $kategoriAktif === '' ? 'bg-primary text-on-primary' : 'border border-outline-variant bg-surface-card text-on-surface hover:border-primary' }}">
                Semua ({{ $totalSemua }})
            </a>

            @foreach ($kategoriList as $nama => $jumlah)
                <a href="{{ route('berita.index', array_filter(['q' => $q, 'kategori' => $nama])) }}"
                   @if ($kategoriAktif === $nama) aria-current="true" @endif
                   class="inline-flex items-center rounded-full px-3 py-1.5 font-label text-label-md transition-colors duration-150 {{ $kategoriAktif === $nama ? 'bg-primary text-on-primary' : 'border border-outline-variant bg-surface-card text-on-surface hover:border-primary' }}">
                    {{ $nama }} ({{ $jumlah }})
                </a>
            @endforeach
        </div>
    </x-page-header>

    <section class="bg-surface py-section-sm sm:py-section-lg">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 sm:px-6 lg:gap-gutter-xl lg:px-8">
            @if ($q !== '' || $kategoriAktif !== '')
                <div class="flex flex-wrap items-center justify-between gap-2 rounded-md border border-outline-variant bg-surface-card px-4 py-3">
                    <p class="font-body text-body-sm text-on-surface-muted">
                        Menampilkan <span class="font-label text-label-md text-on-surface">{{ $totalHasil }}</span> berita
                        @if ($q !== '') untuk kata kunci <span class="font-label text-label-md text-on-surface">"{{ $q }}"</span> @endif
                        @if ($kategoriAktif !== '') pada kategori <span class="font-label text-label-md text-on-surface">{{ $kategoriAktif }}</span> @endif
                    </p>
                    <a href="{{ route('berita.index') }}" class="font-label text-label-md text-primary hover:underline">Reset pencarian</a>
                </div>
            @endif

            @php
                $halamanKosong = $berita->isEmpty() && $totalHasil > 0;
            @endphp

            @if ($totalHasil === 0 || $berita->isEmpty())
                <div class="rounded-md border border-outline-variant bg-surface-card p-8 text-center shadow-sm">
                    <h2 class="font-headline text-headline-sm text-on-surface">
                        {{ $halamanKosong ? 'Halaman tidak memiliki berita' : 'Berita tidak ditemukan' }}
                    </h2>
                    <p class="mx-auto mt-2 max-w-md font-body text-body-sm text-on-surface-muted">
                        @if ($halamanKosong)
                            Halaman yang Anda buka berada di luar jangkauan daftar berita. Silakan kembali ke halaman pertama.
                        @else
                            Belum ada berita yang sesuai dengan pencarian atau kategori tersebut. Silakan gunakan kata kunci lain.
                        @endif
                    </p>
                    <a href="{{ $halamanKosong ? route('berita.index', array_filter(['q' => $q, 'kategori' => $kategoriAktif])) : route('berita.index') }}"
                       class="mt-4 inline-flex items-center justify-center rounded-[10px] bg-primary px-4 py-2.5 font-label text-label-md text-on-primary transition-colors hover:bg-primary-hover">
                        {{ $halamanKosong ? 'Kembali ke Halaman Pertama' : 'Lihat Semua Berita' }}
                    </a>
                </div>
            @else
                {{-- Berita utama halaman pertama --}}
                @if ($beritaUtama)
                    <article>
                        <a href="{{ route('berita.show', $beritaUtama['slug']) }}"
                           class="group grid grid-cols-1 items-stretch overflow-hidden rounded-md border border-outline-variant bg-surface-card shadow-sm transition-all duration-150 hover:border-primary hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary lg:grid-cols-12">
                            <div class="min-w-0 lg:col-span-6">
                                <img src="{{ \App\Support\Media::url($beritaUtama['gambar'], 'hero_midwifery_students.jpg') }}"
                                     alt="{{ $beritaUtama['gambar_alt'] ?? $beritaUtama['judul'] }}"
                                     class="h-64 w-full object-cover sm:h-72 lg:h-full"
                                     loading="lazy">
                            </div>

                            <div class="flex min-w-0 flex-col justify-center gap-4 p-5 sm:p-gutter-xl lg:col-span-6">
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-badge>Berita Utama</x-badge>
                                    <span class="font-body text-body-sm text-on-surface-muted tabular-nums">
                                        {{ $beritaUtama['tanggal_label'] }} • {{ $beritaUtama['penulis'] }}
                                    </span>
                                </div>

                                <h2 class="font-headline text-headline-md text-on-surface text-balance transition-colors duration-150 group-hover:text-primary break-words">
                                    {{ $beritaUtama['judul'] }}
                                </h2>

                                <p class="font-body text-body-md text-on-surface-muted text-pretty">
                                    {{ $beritaUtama['ringkasan'] }}
                                </p>

                                <span class="inline-flex items-center gap-1 font-label text-label-lg text-primary">
                                    <span>Baca Selengkapnya</span>
                                    <x-icon name="arrow_forward" class="w-4 h-4" />
                                </span>
                            </div>
                        </a>
                    </article>
                @endif

                {{-- Daftar kartu berita --}}
                @if (count($beritaLain) > 0)
                    <div class="grid grid-cols-1 items-stretch gap-gutter-lg sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($beritaLain as $item)
                            <x-news-card :berita="$item" />
                        @endforeach
                    </div>
                @endif

                <x-pagination :paginator="$berita" />
            @endif
        </div>
    </section>
@endsection
