@extends('layouts.admin')

@section('title', ($item->exists ? 'Sunting' : 'Tambah') . ' Fasilitas')
@section('page_title', ($item->exists ? 'Sunting' : 'Tambah') . ' Fasilitas')
@section('page_description', 'Lengkapi informasi fasilitas kampus')

@section('content')
    <form method="POST"
          action="{{ $item->exists ? route('admin.fasilitas.update', $item) : route('admin.fasilitas.store') }}"
          enctype="multipart/form-data"
          class="flex max-w-3xl flex-col gap-gutter-lg">
        @csrf
        @if ($item->exists)
            @method('PUT')
        @endif

        <x-admin.form-error />

        <div class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-card p-gutter-lg shadow-sm">
            <h2 class="font-headline text-headline-sm text-on-surface">Informasi Fasilitas</h2>

            <x-admin.input name="nama" label="Nama Fasilitas" :value="$item->nama" required />
            <x-admin.input name="lokasi" label="Lokasi" :value="$item->lokasi" />
            <x-admin.textarea name="deskripsi" label="Deskripsi" :value="$item->deskripsi" rows="4" required />

            <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                <x-admin.input name="urutan" label="Urutan" type="number" min="0" :value="$item->urutan ?? 0" />
                <x-admin.select name="status" label="Status" :value="$item->status ?? 'published'"
                                :options="['published' => 'Terbit', 'draft' => 'Draf']" required />
            </div>
        </div>

        <div class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-card p-gutter-lg shadow-sm">
            <h2 class="font-headline text-headline-sm text-on-surface">Gambar Fasilitas</h2>
            <x-admin.image-input name="gambar" label="Gambar Fasilitas" :current="$item->gambar" />
            <x-admin.input name="gambar_alt" label="Teks Alternatif Gambar" :value="$item->gambar_alt" />
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="inline-flex items-center justify-center rounded-[10px] bg-primary px-5 py-3 font-label text-label-lg text-on-primary transition-colors hover:bg-primary-hover">
                Simpan Fasilitas
            </button>
            <a href="{{ route('admin.fasilitas.index') }}"
               class="inline-flex items-center justify-center rounded-[10px] border border-outline-variant bg-surface-card px-5 py-3 font-label text-label-lg text-on-surface transition-colors hover:border-primary">
                Batal
            </a>
        </div>
    </form>
@endsection
