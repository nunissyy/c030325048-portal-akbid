@extends('layouts.admin')

@section('title', ($slide->exists ? 'Sunting' : 'Tambah') . ' Slide Hero')
@section('page_title', ($slide->exists ? 'Sunting' : 'Tambah') . ' Slide Hero')
@section('page_description', 'Atur konten dan gambar slide utama beranda')

@section('content')
    <form method="POST"
          action="{{ $slide->exists ? route('admin.hero-slider.update', $slide) : route('admin.hero-slider.store') }}"
          enctype="multipart/form-data"
          class="flex max-w-3xl flex-col gap-gutter-lg">
        @csrf
        @if ($slide->exists)
            @method('PUT')
        @endif

        <x-admin.form-error />

        <div class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-card p-gutter-lg shadow-sm">
            <h2 class="font-headline text-headline-sm text-on-surface">Konten Slide</h2>

            <x-admin.input name="badge" label="Badge" :value="$slide->badge" placeholder="Contoh: Pendaftaran Mahasiswa Baru" />
            <x-admin.input name="judul" label="Judul Slide" :value="$slide->judul" required />
            <x-admin.textarea name="deskripsi" label="Deskripsi" :value="$slide->deskripsi" rows="3" required />

            <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                <x-admin.input name="cta_utama_label" label="Label Tombol Utama" :value="$slide->cta_utama_label" />
                <x-admin.input name="cta_utama_url" label="URL Tombol Utama" :value="$slide->cta_utama_url" placeholder="/program-studi" />
                <x-admin.input name="cta_kedua_label" label="Label Tombol Kedua" :value="$slide->cta_kedua_label" />
                <x-admin.input name="cta_kedua_url" label="URL Tombol Kedua" :value="$slide->cta_kedua_url" placeholder="/profil" />
            </div>

            <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                <x-admin.input name="urutan" label="Urutan" type="number" min="0" :value="$slide->urutan ?? 0" />
                <x-admin.select name="status" label="Status" :value="$slide->status ?? 'published'"
                                :options="['published' => 'Terbit', 'draft' => 'Draf']" required />
            </div>
        </div>

        <div class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-card p-gutter-lg shadow-sm">
            <h2 class="font-headline text-headline-sm text-on-surface">Gambar Slide</h2>
            <x-admin.image-input name="gambar" label="Gambar Slide" :current="$slide->gambar" :required="true" />
            <x-admin.input name="gambar_alt" label="Teks Alternatif Gambar" :value="$slide->gambar_alt" />
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="inline-flex items-center justify-center rounded-[10px] bg-primary px-5 py-3 font-label text-label-lg text-on-primary transition-colors hover:bg-primary-hover">
                Simpan Slide
            </button>
            <a href="{{ route('admin.hero-slider.index') }}"
               class="inline-flex items-center justify-center rounded-[10px] border border-outline-variant bg-surface-card px-5 py-3 font-label text-label-lg text-on-surface transition-colors hover:border-primary">
                Batal
            </a>
        </div>
    </form>
@endsection
