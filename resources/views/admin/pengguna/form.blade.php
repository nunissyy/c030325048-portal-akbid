@extends('layouts.admin')

@section('title', ($pengguna->exists ? 'Sunting' : 'Tambah') . ' Pengguna')
@section('page_title', ($pengguna->exists ? 'Sunting' : 'Tambah') . ' Pengguna')
@section('page_description', 'Kelola akun admin dan editor panel portal')

@section('content')
    <form method="POST"
          action="{{ $pengguna->exists ? route('admin.pengguna.update', $pengguna) : route('admin.pengguna.store') }}"
          class="flex max-w-2xl flex-col gap-gutter-lg">
        @csrf
        @if ($pengguna->exists)
            @method('PUT')
        @endif

        <x-admin.form-error />

        <div class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-card p-gutter-lg shadow-sm">
            <h2 class="font-headline text-headline-sm text-on-surface">Informasi Akun</h2>

            <x-admin.input name="name" label="Nama Lengkap" :value="$pengguna->name" required />
            <x-admin.input name="email" label="Email" type="email" :value="$pengguna->email" required />

            <x-admin.select name="role" label="Peran" :value="$pengguna->role ?? 'editor'"
                            :options="['admin' => 'Admin', 'editor' => 'Editor']" required />

            <x-admin.input name="password" label="Kata Sandi" type="password" value=""
                           :required="! $pengguna->exists"
                           placeholder="{{ $pengguna->exists ? 'Kosongkan bila tidak diubah' : 'Minimal 8 karakter' }}" />

            @if ($pengguna->exists)
                <p class="font-body text-body-sm text-on-surface-muted">
                    Biarkan kolom kata sandi kosong bila tidak ingin mengubah kata sandi pengguna.
                </p>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="inline-flex items-center justify-center rounded-[10px] bg-primary px-5 py-3 font-label text-label-lg text-on-primary transition-colors hover:bg-primary-hover">
                Simpan Pengguna
            </button>
            <a href="{{ route('admin.pengguna.index') }}"
               class="inline-flex items-center justify-center rounded-[10px] border border-outline-variant bg-surface-card px-5 py-3 font-label text-label-lg text-on-surface transition-colors hover:border-primary">
                Batal
            </a>
        </div>
    </form>
@endsection
