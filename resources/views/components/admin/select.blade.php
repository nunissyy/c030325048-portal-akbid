@props(['name', 'label', 'value' => '', 'options' => [], 'required' => false])

<div class="flex flex-col gap-1.5">
    <label for="{{ $name }}" class="font-label text-label-md text-on-surface">
        {{ $label }}
        @if ($required)
            <span class="text-error" aria-hidden="true">*</span>
        @endif
    </label>
    <select id="{{ $name }}"
            name="{{ $name }}"
            @if ($required) required @endif
            {{ $attributes->merge([
                'class' => 'w-full rounded border bg-surface-card px-gutter-md py-2.5 font-body text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 '
                    . ($errors->has($name) ? 'border-error' : 'border-outline'),
            ]) }}>
        @foreach ($options as $nilai => $teks)
            <option value="{{ $nilai }}" @selected((string) old($name, $value) === (string) $nilai)>{{ $teks }}</option>
        @endforeach
    </select>
    @error($name)
        <p id="{{ $name }}-error" role="alert" class="font-body text-body-sm text-error">{{ $message }}</p>
    @enderror
</div>
