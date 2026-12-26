@props(['paginator'])

@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="mt-6 flex flex-col items-center justify-between gap-3 border-t border-slate-200 pt-5 sm:flex-row">
        <p class="text-xs font-medium text-slate-500 num-tabular">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
        </p>

        <div class="inline-flex items-center gap-2">
            @if ($paginator->onFirstPage())
                <span class="inline-flex min-h-10 items-center rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-1.5 text-xs font-semibold text-slate-400">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex min-h-10 items-center rounded-xl border border-slate-300 bg-white px-3.5 py-1.5 text-xs font-semibold text-brand-navy transition-colors hover:bg-slate-50">Sebelumnya</a>
            @endif

            <span class="px-2 text-xs font-bold text-brand-navy num-tabular">
                {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex min-h-10 items-center rounded-xl border border-slate-300 bg-white px-3.5 py-1.5 text-xs font-semibold text-brand-navy transition-colors hover:bg-slate-50">Berikutnya</a>
            @else
                <span class="inline-flex min-h-10 items-center rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-1.5 text-xs font-semibold text-slate-400">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
