@extends('layouts.app')

@section('title', 'Sell Scrap Electronics in Chennai - sellorax')

@section('content')
<!-- Hero Spotlight & Valuation Entry (No secondary banner here - banner is only on Home screen) -->
<section class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-10">
    <div class="relative rounded-3xl bg-gradient-to-r from-surface-container-low via-surface-container-lowest to-brand-green-surface p-6 sm:p-10 lg:p-14 overflow-hidden border border-slate-100 shadow-sm">
        <div class="relative z-10 max-w-2xl flex flex-col gap-4">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed text-xs font-bold font-headline w-fit uppercase tracking-wider">
                <span class="material-symbols-outlined text-[15px]">recycling</span>
                <span>Zero-Waste Certified Recycling</span>
            </div>
            <h1 class="font-headline text-3xl sm:text-4xl lg:text-5xl font-extrabold text-on-surface tracking-tight leading-tight">
                Sell Your Old Appliances & Scrap for Best Value
            </h1>
            <p class="text-xs sm:text-base text-slate-text-body leading-relaxed">
                Choose your appliance below to evaluate scrap value, receive an instant guaranteed price quote, and schedule doorstep collection in Chennai.
            </p>
            <!-- Trust Badges Bar (Responsive: 1 col on mobile, 3 cols on tablet/desktop) -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-4 border-t border-slate-200/60">
                <div class="flex items-center gap-2.5">
                    <div class="w-10 h-10 rounded-2xl bg-brand-green-surface flex items-center justify-center flex-shrink-0 text-primary">
                        <span class="material-symbols-outlined text-[20px]">currency_rupee</span>
                    </div>
                    <div>
                        <div class="text-xs font-headline font-bold text-on-surface">Fixed Pricing</div>
                        <div class="text-[11px] text-slate-text-subtle">What we quote is paid</div>
                    </div>
                </div>
                <div class="flex items-center gap-2.5">
                    <div class="w-10 h-10 rounded-2xl bg-brand-green-surface flex items-center justify-center flex-shrink-0 text-primary">
                        <span class="material-symbols-outlined text-[20px]">electric_bolt</span>
                    </div>
                    <div>
                        <div class="text-xs font-headline font-bold text-on-surface">Spot Payout</div>
                        <div class="text-[11px] text-slate-text-subtle">Instant UPI or Cash</div>
                    </div>
                </div>
                <div class="flex items-center gap-2.5">
                    <div class="w-10 h-10 rounded-2xl bg-brand-green-surface flex items-center justify-center flex-shrink-0 text-primary">
                        <span class="material-symbols-outlined text-[20px]">eco</span>
                    </div>
                    <div>
                        <div class="text-xs font-headline font-bold text-on-surface">Green Certificate</div>
                        <div class="text-[11px] text-slate-text-subtle">ISO 14001 Compliant</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hero Graphic Badge (Desktop) -->
        <div class="hidden lg:flex absolute right-10 bottom-6 top-6 w-96 items-center justify-center">
            <div class="relative w-full h-full flex items-center justify-end">
                <div class="w-72 h-72 rounded-full bg-primary-fixed/20 blur-3xl absolute -right-6"></div>
                <div class="relative bg-white/95 backdrop-blur-md p-6 rounded-3xl shadow-xl border border-slate-100 flex flex-col gap-4 max-w-xs">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-primary flex items-center justify-center text-white shadow-xs">
                            <span class="material-symbols-outlined text-[26px]">check_circle</span>
                        </div>
                        <div>
                            <span class="text-[11px] text-slate-text-subtle font-medium">Payment Disbursed</span>
                            <div class="font-headline text-lg font-bold text-primary">₹7,500 / ₹9,200</div>
                        </div>
                    </div>
                    <div class="h-2 w-full bg-surface-container rounded-full overflow-hidden">
                        <div class="h-full bg-primary rounded-full w-4/5"></div>
                    </div>
                    <div class="flex justify-between items-center text-xs text-slate-text-body">
                        <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-primary"></span> Pickup Done</span>
                        <span class="font-bold text-primary">Chennai Verified</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Category Filter Toolbar -->
<section class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6">
    <div class="bg-surface-container-lowest p-4 rounded-2xl border border-slate-100 shadow-xs flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2 text-on-surface font-headline font-bold text-base">
            <span class="material-symbols-outlined text-primary text-[24px]">inventory_2</span>
            <h2>Scrap Appliance Catalog <span class="text-xs text-slate-text-subtle font-normal">({{ count($scrapProducts) }} Items Available)</span></h2>
        </div>
        <!-- Filter Pills -->
        <div class="flex flex-wrap items-center gap-2">
            <button onclick="filterScrapCategory('all', this)" class="scrap-pill active px-4 py-1.5 rounded-full bg-primary text-white text-xs font-headline font-bold transition-all shadow-xs">All Appliances</button>
            @foreach($categories as $cat)
                <button onclick="filterScrapCategory('{{ strtolower($cat->slug ?? $cat->name) }}', this)" class="scrap-pill px-4 py-1.5 rounded-full bg-surface-container-low hover:bg-surface-container text-slate-700 text-xs font-headline font-semibold transition-colors">{{ $cat->name }}</button>
            @endforeach
        </div>
    </div>
</section>

<!-- Product Catalog Grid: Admin Scrap Products -->
<section class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16">
    <div id="scrapGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @if(count($scrapProducts) === 0)
        <div class="sm:col-span-2 lg:col-span-4 bg-surface-container-lowest rounded-3xl p-12 border border-slate-100 text-center space-y-3 flex flex-col items-center justify-center">
            <div class="w-14 h-14 rounded-2xl bg-brand-green-surface text-primary flex items-center justify-center">
                <span class="material-symbols-outlined text-[28px]">recycling</span>
            </div>
            <h3 class="font-headline font-bold text-base text-on-surface">No Scrap Appliances Listed Yet</h3>
            <p class="text-xs text-slate-text-subtle max-w-sm">
                Products added under SELL PRODUCTS in the Admin Console will appear here automatically.
            </p>
        </div>
        @endif
        @foreach($scrapProducts as $item)
        @php
            $id = $item->id;
            $name = $item->name ?? ($item->subCategory?->name ?? 'Appliance');
            $slug = $item->slug ?: $item->id;
            $categoryName = $item->category?->name ?? 'Appliance';
            $categorySlug = $item->category?->slug ?? strtolower($categoryName);
            $image = $item->subCategory?->image ?? $item->image ?? asset('sellorax_logo.png');
            $tag = $categoryName;
            $badge = ($item->brand?->name ?? 'sellorax') . ' Verified';
            $specs = ($item->attribute?->name ? ($item->attribute->name . ' Options Available') : 'Doorstep Inspection & Spot UPI');
            $maxPrice = (float) ($item->subCategory?->price ?? $item->price ?? 7500);
        @endphp
        <div class="scrap-card bg-surface-container-lowest rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden group" data-category="{{ $categorySlug }}">
            <div class="relative bg-surface-container-low p-4 h-60 flex items-center justify-center overflow-hidden">
                <img src="{{ $image }}" alt="{{ $name }}" onload="if(this.naturalWidth<=380||this.naturalHeight<=380) this.classList.add('scale-125')" class="max-h-52 w-auto object-contain transition-transform duration-300 group-hover:scale-110" onerror="this.src='https://placehold.co/400x300?text=Appliance';" />
                <span class="absolute top-3 left-3 bg-secondary-container text-on-secondary-container text-[11px] font-headline font-bold px-2.5 py-0.5 rounded-full shadow-xs">
                    {{ $tag }}
                </span>
            </div>
            <div class="p-5 flex flex-col flex-1 justify-between gap-4">
                <div>
                    <h3 class="font-headline font-bold text-base text-on-surface line-clamp-1 group-hover:text-primary transition-colors">
                        {{ $name }}
                    </h3>
                    <p class="text-xs text-slate-text-subtle mt-1 line-clamp-1">{{ $specs }}</p>
                </div>
                <div class="flex items-baseline justify-between pt-2 border-t border-slate-100">
                    <div>
                        <span class="text-[10px] text-slate-text-subtle font-medium block">Scrap Value</span>
                        <span class="font-headline text-xl text-primary font-extrabold">Up to ₹{{ number_format($maxPrice) }}</span>
                    </div>
                    <span class="text-[11px] text-orange-700 font-semibold bg-orange-50 border border-orange-200 px-2.5 py-0.5 rounded-md">
                        Any Brand
                    </span>
                </div>
                <a href="{{ route('product-show', $slug) }}" onclick="event.preventDefault(); if(requireAuth()) { window.location.href = '{{ route('product-show', $slug) }}'; }" class="w-full py-3 px-4 rounded-xl bg-primary hover:bg-brand-green-deep text-white font-headline font-bold text-xs flex items-center justify-center gap-2 transition-all shadow-xs active:scale-95">
                    <span>Calculate Scrap Price & Sell</span>
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </a>
            </div>
        </div>
        @endforeach

        <!-- Bulk Trade-In Card -->
        <div class="bg-gradient-to-br from-primary to-brand-green-deep rounded-3xl shadow-md text-white p-6 sm:p-8 flex flex-col justify-between sm:col-span-2 lg:col-span-2 border border-primary/20">
            <div class="space-y-3">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 backdrop-blur-sm text-white text-xs font-headline font-semibold w-fit">
                    <span class="material-symbols-outlined text-[16px]">domain</span> Commercial / Bulk Trade-in
                </span>
                <h3 class="font-headline text-2xl font-extrabold mt-2">Have 5 or More Scrap Appliances in Chennai?</h3>
                <p class="text-xs sm:text-sm text-white/80 leading-relaxed">
                    Get priority commercial pickups, certified digital weight slips, and institutional recycling compliance reports under extended producer responsibility.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 pt-6">
                <a href="{{ route('contact-us') }}" class="px-5 py-2.5 rounded-xl bg-secondary-fixed text-on-secondary-fixed font-headline font-bold text-xs hover:bg-secondary-fixed-dim transition-colors shadow-sm flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">call</span>
                    <span>Request Bulk Valuation</span>
                </a>
                <span class="text-xs text-white/90 font-medium">Chennai Executive Callback in 30 mins</span>
            </div>
        </div>
    </div>
</section>

<!-- How Scrap Valuation Works Infographic Section -->
<section class="w-full bg-surface-container-low py-16 border-t border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs uppercase tracking-wider text-primary font-bold font-headline">100% Transparent Methodology</span>
            <h2 class="font-headline text-3xl font-extrabold text-on-surface">How sellorax Scrap Valuation Works</h2>
            <p class="text-xs sm:text-sm text-slate-text-body">From your doorstep quote to verified green dismantling.</p>
        </div>

        <!-- 4-Step Track -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-surface-container-lowest p-6 rounded-3xl border border-slate-100 shadow-sm flex flex-col gap-3">
                <div class="flex items-center justify-between">
                    <div class="w-10 h-10 rounded-xl bg-brand-green-surface text-primary flex items-center justify-center font-headline font-extrabold text-base">
                        01
                    </div>
                    <span class="material-symbols-outlined text-primary text-[28px]">calculate</span>
                </div>
                <h3 class="font-headline font-bold text-base text-on-surface">Digital Diagnostics</h3>
                <p class="text-xs text-slate-text-body leading-relaxed">
                    Select your appliance type and answer diagnostic questions regarding brand, compressor, or coil status for an automated baseline quote.
                </p>
                <div class="mt-auto pt-2 flex items-center gap-1 text-xs text-primary font-semibold">
                    <span class="material-symbols-outlined text-[16px]">check</span> Instant locked quote
                </div>
            </div>

            <div class="bg-surface-container-lowest p-6 rounded-3xl border border-slate-100 shadow-sm flex flex-col gap-3">
                <div class="flex items-center justify-between">
                    <div class="w-10 h-10 rounded-xl bg-brand-green-surface text-primary flex items-center justify-center font-headline font-extrabold text-base">
                        02
                    </div>
                    <span class="material-symbols-outlined text-primary text-[28px]">scale</span>
                </div>
                <h3 class="font-headline font-bold text-base text-on-surface">Digital Scale Verification</h3>
                <p class="text-xs text-slate-text-body leading-relaxed">
                    Background-verified field technicians arrive with certified digital hanging scales to evaluate copper coils, chassis metal, and motor weights right before you.
                </p>
                <div class="mt-auto pt-2 flex items-center gap-1 text-xs text-primary font-semibold">
                    <span class="material-symbols-outlined text-[16px]">check</span> Zero weight tampering
                </div>
            </div>

            <div class="bg-surface-container-lowest p-6 rounded-3xl border border-slate-100 shadow-sm flex flex-col gap-3">
                <div class="flex items-center justify-between">
                    <div class="w-10 h-10 rounded-xl bg-brand-green-surface text-primary flex items-center justify-center font-headline font-extrabold text-base">
                        03
                    </div>
                    <span class="material-symbols-outlined text-primary text-[28px]">payments</span>
                </div>
                <h3 class="font-headline font-bold text-base text-on-surface">Spot Payout Disbursed</h3>
                <p class="text-xs text-slate-text-body leading-relaxed">
                    Receive your complete payout on the spot via instant UPI transfer or cash before the heavy appliance is dismantled or loaded into our recovery truck.
                </p>
                <div class="mt-auto pt-2 flex items-center gap-1 text-xs text-primary font-semibold">
                    <span class="material-symbols-outlined text-[16px]">check</span> Direct bank credit
                </div>
            </div>

            <div class="bg-surface-container-lowest p-6 rounded-3xl border border-slate-100 shadow-sm flex flex-col gap-3">
                <div class="flex items-center justify-between">
                    <div class="w-10 h-10 rounded-xl bg-brand-green-surface text-primary flex items-center justify-center font-headline font-extrabold text-base">
                        04
                    </div>
                    <span class="material-symbols-outlined text-primary text-[28px]">workspace_premium</span>
                </div>
                <h3 class="font-headline font-bold text-base text-on-surface">Green Certificate</h3>
                <p class="text-xs text-slate-text-body leading-relaxed">
                    Download your serialized Green Recycling Certificate certifying 98% material recovery and formal e-waste data destruction under Indian regulations.
                </p>
                <div class="mt-auto pt-2 flex items-center gap-1 text-xs text-primary font-semibold">
                    <span class="material-symbols-outlined text-[16px]">check</span> ISO 14001 certified
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function filterScrapCategory(cat, btn) {
        document.querySelectorAll('.scrap-pill').forEach(p => {
            p.classList.remove('bg-primary', 'text-white');
            p.classList.add('bg-surface-container-low', 'text-slate-700');
        });
        btn.classList.remove('bg-surface-container-low', 'text-slate-700');
        btn.classList.add('bg-primary', 'text-white');

        const cards = document.querySelectorAll('.scrap-card');
        cards.forEach(card => {
            const cardCat = card.getAttribute('data-category');
            if (cat === 'all' || cardCat === cat) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }
</script>
@endpush
