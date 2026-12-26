@props(['paginator'])

@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="mt-6 flex flex-col items-center justify-between gap-3 border-t border-border pt-5 sm:flex-row">
        <p class="text-xs text-ink-muted num-tabular">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
        </p>

        <div class="inline-flex items-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span class="rounded-md border border-border bg-surface-subtle px-3 py-1.5 text-xs font-medium text-ink-muted">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="rounded-md border border-border-strong bg-white px-3 py-1.5 text-xs font-medium text-brand-navy transition-colors hover:bg-surface-subtle">Sebelumnya</a>
            @endif

            <span class="px-2 text-xs font-semibold text-ink num-tabular">
                {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="rounded-md border border-border-strong bg-white px-3 py-1.5 text-xs font-medium text-brand-navy transition-colors hover:bg-surface-subtle">Berikutnya</a>
            @else
                <span class="rounded-md border border-border bg-surface-subtle px-3 py-1.5 text-xs font-medium text-ink-muted">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
