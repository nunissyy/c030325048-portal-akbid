@extends('layouts.admin')

@section('title', ($item->exists ? 'Sunting' : 'Tambah') . ' Testimoni')
@section('page_title', ($item->exists ? 'Sunting' : 'Tambah') . ' Testimoni')
@section('page_description', 'Lengkapi informasi testimoni')

@section('content')
    <form method="POST"
          action="{{ $item->exists ? route('admin.testimoni.update', $item) : route('admin.testimoni.store') }}"
          enctype="multipart/form-data"
          class="flex max-w-3xl flex-col gap-gutter-lg">
        @csrf
        @if ($item->exists)
            @method('PUT')
        @endif

        <x-admin.form-error />

        <div class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-card p-gutter-lg shadow-sm">
            <h2 class="font-headline text-headline-sm text-on-surface">Konten Testimoni</h2>

            <x-admin.textarea name="kutipan" label="Kutipan" :value="$item->kutipan" rows="4" required />
            <x-admin.input name="nama" label="Nama Pemberi Testimoni" :value="$item->nama" required />
            <x-admin.input name="peran" label="Peran" :value="$item->peran" required />

            <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-3">
                <x-admin.input name="inisial" label="Inisial (opsional)" :value="$item->inisial" placeholder="Otomatis dari nama" />
                <x-admin.select name="warna" label="Warna Avatar" :value="$item->warna ?? 'primary'"
                                :options="['primary' => 'Hijau Sage', 'tertiary' => 'Merah Muda']" />
                <x-admin.input name="urutan" label="Urutan" type="number" min="0" :value="$item->urutan ?? 0" />
            </div>

            <x-admin.select name="status" label="Status" :value="$item->status ?? 'published'"
                            :options="['published' => 'Terbit', 'draft' => 'Draf']" required />
        </div>

        <div class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-card p-gutter-lg shadow-sm">
            <h2 class="font-headline text-headline-sm text-on-surface">Foto (opsional)</h2>
            <x-admin.image-input name="foto" label="Foto Pemberi Testimoni" :current="$item->foto" />
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="inline-flex items-center justify-center rounded-[10px] bg-primary px-5 py-3 font-label text-label-lg text-on-primary transition-colors hover:bg-primary-hover">
                Simpan Testimoni
            </button>
            <a href="{{ route('admin.testimoni.index') }}"
               class="inline-flex items-center justify-center rounded-[10px] border border-outline-variant bg-surface-card px-5 py-3 font-label text-label-lg text-on-surface transition-colors hover:border-primary">
                Batal
            </a>
        </div>
    </form>
@endsection
