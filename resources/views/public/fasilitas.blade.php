@extends('layouts.public')

@section('title', 'Fasilitas — Akademi Kebidanan Cendekia Medika')

@section('content')
    <x-page-header title="Fasilitas Kampus"
                   description="Lingkungan belajar yang nyaman dan terstandar untuk mendukung penguasaan kompetensi klinik mahasiswi Akademi Kebidanan Cendekia Medika."
                   :breadcrumb="['Beranda' => route('beranda'), 'Fasilitas' => null]" />

    <section class="bg-surface py-section-sm sm:py-section-lg">
        <div class="mx-auto flex max-w-6xl flex-col gap-6 px-4 sm:px-6 lg:gap-gutter-lg lg:px-8">
            <x-section-heading badge="Sarana Pembelajaran"
                               title="Laboratorium & Sarana Pendukung"
                               description="Setiap fasilitas dirancang untuk memperkuat kompetensi klinis, literasi ilmiah, dan kenyamanan mahasiswi." />

            <div class="grid grid-cols-1 items-stretch gap-gutter-lg sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($fasilitas as $item)
                    <x-facility-card :fasilitas="$item" />
                @endforeach
            </div>

            <div class="rounded-md border border-outline-variant bg-surface-alt p-4 sm:p-gutter-lg">
                <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                    <div class="min-w-0">
                        <h2 class="font-headline text-headline-sm text-on-surface">Ingin melihat suasana kampus?</h2>
                        <p class="mt-1 font-body text-body-sm text-on-surface-muted">
                            Kenali program studi dan kegiatan pengabdian masyarakat yang berjalan di kampus kami.
                        </p>
                    </div>
                    <div class="flex w-full flex-wrap gap-3 sm:w-auto">
                        <a href="{{ route('program-studi') }}"
                           class="inline-flex flex-1 items-center justify-center rounded-[10px] bg-primary px-4 py-2.5 font-label text-label-md text-on-primary transition-colors duration-150 hover:bg-primary-hover sm:flex-none">
                            Program Studi
                        </a>
                        <a href="{{ route('pengabdian.index') }}"
                           class="inline-flex flex-1 items-center justify-center rounded-[10px] border border-primary bg-surface-card px-4 py-2.5 font-label text-label-md text-primary transition-colors duration-150 hover:bg-primary-container sm:flex-none">
                            Pengabdian
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
