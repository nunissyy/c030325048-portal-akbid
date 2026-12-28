@props([
    'badge' => null,
    'tone' => 'pink',
    'title',
    'description' => null,
    'link' => null,
    'linkText' => null,
    'align' => 'left',
])

<div {{ $attributes->merge(['class' => 'flex flex-wrap items-end justify-between gap-4']) }}>
    <div class="{{ $align === 'center' ? 'mx-auto max-w-2xl text-center' : 'max-w-2xl min-w-0' }}">
        @if ($badge)
            <x-badge :tone="$tone" class="mb-2">{{ $badge }}</x-badge>
        @endif

        <h2 class="font-headline text-headline-lg-mobile text-on-surface text-balance sm:text-headline-lg">
            {{ $title }}
        </h2>

        @if ($description)
            <p class="mt-2 font-body text-body-md text-on-surface-muted text-pretty leading-relaxed">
                {{ $description }}
            </p>
        @endif
    </div>

    @if ($link && $linkText)
        <a href="{{ $link }}" class="inline-flex shrink-0 items-center gap-1 font-label text-label-lg text-success transition-colors duration-150 hover:text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded">
            <span>{{ $linkText }}</span>
            <x-icon name="arrow_forward" class="w-5 h-5" />
        </a>
    @endif
</div>
