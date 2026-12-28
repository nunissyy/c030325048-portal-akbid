@extends('layouts.admin')

@section('title', ($item->exists ? 'Sunting' : 'Tambah') . ' Tautan')
@section('page_title', ($item->exists ? 'Sunting' : 'Tambah') . ' Tautan')
@section('page_description', 'Lengkapi informasi tautan footer')

@section('content')
    <form method="POST"
          action="{{ $item->exists ? route('admin.tautan.update', $item) : route('admin.tautan.store') }}"
          class="flex max-w-3xl flex-col gap-gutter-lg">
        @csrf
        @if ($item->exists)
            @method('PUT')
        @endif

        <x-admin.form-error />

        <div class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-card p-gutter-lg shadow-sm">
            <h2 class="font-headline text-headline-sm text-on-surface">Informasi Tautan</h2>

            <x-admin.input name="label" label="Label Tautan" :value="$item->label" required />
            <x-admin.input name="url" label="URL Tujuan" :value="$item->url" placeholder="https://... atau /halaman" />

            <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                <x-admin.select name="kategori" label="Kategori" :value="$item->kategori ?? 'Layanan Akademik'"
                                :options="['Layanan Akademik' => 'Layanan Akademik', 'Media Sosial' => 'Media Sosial', 'Lainnya' => 'Lainnya']" />
                <x-admin.input name="ikon" label="Ikon (opsional)" :value="$item->ikon" />
            </div>

            <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                <x-admin.input name="urutan" label="Urutan" type="number" min="0" :value="$item->urutan ?? 0" />
                <x-admin.select name="status" label="Status" :value="$item->status ?? 'published'"
                                :options="['published' => 'Terbit', 'draft' => 'Draf']" required />
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="inline-flex items-center justify-center rounded-[10px] bg-primary px-5 py-3 font-label text-label-lg text-on-primary transition-colors hover:bg-primary-hover">
                Simpan Tautan
            </button>
            <a href="{{ route('admin.tautan.index') }}"
               class="inline-flex items-center justify-center rounded-[10px] border border-outline-variant bg-surface-card px-5 py-3 font-label text-label-lg text-on-surface transition-colors hover:border-primary">
                Batal
            </a>
        </div>
    </form>
@endsection
