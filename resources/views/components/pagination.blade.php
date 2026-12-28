@props(['paginator'])

@if ($paginator->total() > 0)
    @php
        $halamanAwal = max(1, $paginator->currentPage() - 1);
        $halamanAkhir = min($paginator->lastPage(), $paginator->currentPage() + 1);
    @endphp

    <div class="flex flex-col items-center justify-between gap-4 border-t border-outline-variant pt-4 sm:flex-row">
        <p class="font-body text-body-sm text-on-surface-muted tabular-nums">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
        </p>

        @if ($paginator->hasPages())
            <nav aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-center gap-1.5">
                @if ($paginator->onFirstPage())
                    <span class="rounded-sm border border-outline-variant px-3 py-1.5 font-label text-label-sm text-on-surface-muted opacity-50">
                        Sebelumnya
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                       class="rounded-sm border border-outline-variant bg-surface-card px-3 py-1.5 font-label text-label-sm text-on-surface transition-colors hover:border-primary">
                        Sebelumnya
                    </a>
                @endif

                @foreach ($paginator->getUrlRange($halamanAwal, $halamanAkhir) as $halaman => $url)
                    @if ($halaman === $paginator->currentPage())
                        <span aria-current="page" class="rounded-sm bg-primary px-3 py-1.5 font-label text-label-sm text-on-primary tabular-nums">
                            {{ $halaman }}
                        </span>
                    @else
                        <a href="{{ $url }}"
                           class="rounded-sm border border-outline-variant bg-surface-card px-3 py-1.5 font-label text-label-sm text-on-surface tabular-nums transition-colors hover:border-primary">
                            {{ $halaman }}
                        </a>
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                       class="rounded-sm border border-outline-variant bg-surface-card px-3 py-1.5 font-label text-label-sm text-on-surface transition-colors hover:border-primary">
                        Berikutnya
                    </a>
                @else
                    <span class="rounded-sm border border-outline-variant px-3 py-1.5 font-label text-label-sm text-on-surface-muted opacity-50">
                        Berikutnya
                    </span>
                @endif
            </nav>
        @endif
    </div>
@endif
