@props([
    'title',
    'description' => null,
    'breadcrumb' => [],
])

<section class="bg-surface-alt border-b border-outline-variant py-10 sm:py-section-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-4">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1 font-body text-body-sm text-on-surface-muted">
            @foreach ($breadcrumb as $label => $url)
                @if (! $loop->first)
                    <x-icon name="chevron_right" class="w-4 h-4 shrink-0" />
                @endif

                @if ($url)
                    <a href="{{ $url }}" class="transition-colors hover:text-primary">{{ $label }}</a>
                @else
                    <span class="font-label text-label-md text-on-surface">{{ $label }}</span>
                @endif
            @endforeach
        </nav>

        <div class="grid grid-cols-1 items-end gap-6 lg:grid-cols-12">
            <div class="{{ isset($samping) ? 'lg:col-span-8' : 'lg:col-span-12' }} min-w-0">
                <h1 class="font-headline text-headline-lg-mobile text-on-surface text-balance sm:text-headline-lg">
                    {{ $title }}
                </h1>

                @if ($description)
                    <p class="mt-2 max-w-3xl font-body text-body-md text-on-surface-muted text-pretty">
                        {{ $description }}
                    </p>
                @endif
            </div>

            @if (isset($samping))
                <div class="min-w-0 lg:col-span-4">
                    {{ $samping }}
                </div>
            @endif
        </div>

        {{ $slot }}
    </div>
</section>
