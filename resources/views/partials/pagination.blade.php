@if(isset($paginator) && $paginator->total() > 0)
@php
    $currentPerPage = (int) ($perPage ?? request()->query('per_page', $paginator->perPage() ?: 10));
    $options = $perPageOptions ?? [5, 10, 25, 50];
    $preservedParams = request()->except(['page', 'per_page']);
@endphp
<div class="mt-8 px-4 sm:px-6 py-4 bg-white rounded-2xl border border-slate-200/80 shadow-xs grid grid-cols-1 md:grid-cols-3 items-center gap-4">
    <!-- Left: Entry Summary -->
    <div class="text-xs text-slate-500 font-medium text-center md:text-left order-2 md:order-1">
        Showing <strong class="text-slate-900 font-bold">{{ $paginator->firstItem() }}</strong> to <strong class="text-slate-900 font-bold">{{ $paginator->lastItem() }}</strong> of <strong class="text-slate-900 font-bold">{{ $paginator->total() }}</strong> {{ $label ?? 'items' }}
    </div>

    <!-- Center: Modern Clean Page Buttons -->
    <div class="flex justify-center order-1 md:order-2">
        @if($paginator->hasPages())
            {{ $paginator->onEachSide(1)->links('partials.tailwind-pagination') }}
        @else
            <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-center gap-2">
                <span aria-disabled="true" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-slate-50 text-slate-300 border border-slate-200/80 cursor-not-allowed">
                    <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                </span>
                <span aria-current="page" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-primary text-white text-sm font-headline font-bold shadow-[0_6px_16px_rgba(0,106,52,0.28)]">1</span>
                <span aria-disabled="true" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-slate-50 text-slate-300 border border-slate-200/80 cursor-not-allowed">
                    <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                </span>
            </nav>
        @endif
    </div>

    <!-- Right: Bottom Per-Page Selector (5, 10, 25, 50) -->
    <form method="GET" action="{{ url()->current() }}" class="flex items-center justify-center md:justify-end gap-2 order-3">
        @foreach($preservedParams as $key => $val)
            @if(is_array($val))
                @foreach($val as $item)
                    <input type="hidden" name="{{ $key }}[]" value="{{ $item }}" />
                @endforeach
            @elseif($val !== null && $val !== '')
                <input type="hidden" name="{{ $key }}" value="{{ $val }}" />
            @endif
        @endforeach
        <label for="bottomPerPageSelect" class="text-xs text-slate-500 font-medium whitespace-nowrap">Per page:</label>
        <select id="bottomPerPageSelect" name="per_page" onchange="this.form.submit()" class="bg-slate-50 hover:bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-headline font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary cursor-pointer transition-colors">
            @foreach($options as $opt)
                <option value="{{ $opt }}" {{ $currentPerPage === (int) $opt ? 'selected' : '' }}>{{ $opt }}</option>
            @endforeach
        </select>
    </form>
</div>
@endif
