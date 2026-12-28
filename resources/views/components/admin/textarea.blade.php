@props(['name', 'label', 'value' => '', 'required' => false, 'rows' => 4, 'placeholder' => '', 'hint' => null])

<div class="flex flex-col gap-1.5">
    <label for="{{ $name }}" class="font-label text-label-md text-on-surface">
        {{ $label }}
        @if ($required)
            <span class="text-error" aria-hidden="true">*</span>
        @endif
    </label>
    <textarea id="{{ $name }}"
              name="{{ $name }}"
              rows="{{ $rows }}"
              placeholder="{{ $placeholder }}"
              @if ($required) required @endif
              {{ $attributes->merge([
                  'class' => 'w-full rounded border bg-surface-card px-gutter-md py-2.5 font-body text-body-sm text-on-surface placeholder:text-on-surface-muted focus:outline-none focus:ring-2 focus:ring-primary/20 '
                      . ($errors->has($name) ? 'border-error' : 'border-outline'),
              ]) }}
              @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>{{ old($name, $value) }}</textarea>
    @if ($hint)
        <p class="font-body text-label-sm text-on-surface-muted">{{ $hint }}</p>
    @endif
    @error($name)
        <p id="{{ $name }}-error" role="alert" class="font-body text-body-sm text-error">{{ $message }}</p>
    @enderror
</div>
