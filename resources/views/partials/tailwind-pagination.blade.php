@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-center gap-2 flex-wrap">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span aria-disabled="true" aria-label="Previous" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-slate-50 text-slate-300 border border-slate-200/80 cursor-not-allowed">
                <span class="material-symbols-outlined text-[18px]">chevron_left</span>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white hover:bg-emerald-50 text-slate-700 hover:text-primary border border-slate-200 hover:border-primary/40 transition-all shadow-2xs active:scale-95">
                <span class="material-symbols-outlined text-[18px]">chevron_left</span>
            </a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span aria-disabled="true" class="inline-flex items-center justify-center w-8 h-10 text-xs font-bold text-slate-400 select-none">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-primary text-white text-sm font-headline font-bold shadow-[0_6px_16px_rgba(0,106,52,0.28)] select-none">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white hover:bg-emerald-50 text-slate-800 hover:text-primary border border-slate-200 hover:border-primary/40 text-sm font-headline font-bold transition-all shadow-2xs active:scale-95">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white hover:bg-emerald-50 text-slate-700 hover:text-primary border border-slate-200 hover:border-primary/40 transition-all shadow-2xs active:scale-95">
                <span class="material-symbols-outlined text-[18px]">chevron_right</span>
            </a>
        @else
            <span aria-disabled="true" aria-label="Next" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-slate-50 text-slate-300 border border-slate-200/80 cursor-not-allowed">
                <span class="material-symbols-outlined text-[18px]">chevron_right</span>
            </span>
        @endif
    </nav>
@endif
