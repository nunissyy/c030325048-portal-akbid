@props(['name', 'label', 'type' => 'text', 'value' => '', 'required' => false, 'placeholder' => '', 'step' => null, 'min' => null])

<div class="flex flex-col gap-1.5">
    <label for="{{ $name }}" class="font-label text-label-md text-on-surface">
        {{ $label }}
        @if ($required)
            <span class="text-error" aria-hidden="true">*</span>
        @endif
    </label>
    <input id="{{ $name }}"
           name="{{ $name }}"
           type="{{ $type }}"
           value="{{ old($name, $value) }}"
           placeholder="{{ $placeholder }}"
           @if ($required) required @endif
           @if ($step !== null) step="{{ $step }}" @endif
           @if ($min !== null) min="{{ $min }}" @endif
           {{ $attributes->merge([
               'class' => 'w-full rounded border bg-surface-card px-gutter-md py-2.5 font-body text-body-sm text-on-surface placeholder:text-on-surface-muted focus:outline-none focus:ring-2 focus:ring-primary/20 '
                   . ($errors->has($name) ? 'border-error' : 'border-outline'),
           ]) }}
           @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>
    @error($name)
        <p id="{{ $name }}-error" role="alert" class="font-body text-body-sm text-error">{{ $message }}</p>
    @enderror
</div>
