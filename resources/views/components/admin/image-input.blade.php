@props(['name' => 'gambar', 'label' => 'Gambar', 'current' => null, 'required' => false, 'keterangan' => 'Format JPG, PNG, atau WebP. Ukuran maksimal 2 MB.'])

<div class="flex flex-col gap-2" x-data="{ pratinjau: null }">
    <label for="{{ $name }}" class="font-label text-label-md text-on-surface">
        {{ $label }}
        @if ($required)
            <span class="text-error" aria-hidden="true">*</span>
        @endif
    </label>

    @if (filled($current))
        <img src="{{ \App\Support\Media::url($current) }}"
             alt="Gambar saat ini"
             class="h-32 w-full max-w-xs rounded border border-outline-variant object-cover">
    @endif

    <template x-if="pratinjau">
        <img :src="pratinjau" alt="Pratinjau gambar baru" class="h-32 w-full max-w-xs rounded border border-outline-variant object-cover">
    </template>

    <input id="{{ $name }}"
           name="{{ $name }}"
           type="file"
           accept="image/jpeg,image/png,image/webp"
           @change="pratinjau = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
           @if ($required && blank($current)) required @endif
           {{ $attributes->merge([
               'class' => 'w-full rounded border bg-surface-card px-gutter-md py-2 font-body text-body-sm text-on-surface file:mr-3 file:rounded file:border-0 file:bg-surface-subtle file:px-3 file:py-1.5 file:font-label file:text-label-sm file:text-primary '
                   . ($errors->has($name) ? 'border-error' : 'border-outline'),
           ]) }}
           @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>
    <p class="font-body text-label-sm text-on-surface-muted">{{ $keterangan }}</p>
    @error($name)
        <p id="{{ $name }}-error" role="alert" class="font-body text-body-sm text-error">{{ $message }}</p>
    @enderror
</div>
