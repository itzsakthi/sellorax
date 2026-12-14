@extends('layouts.app')

@section('title', 'sellorax - Sell Old Appliances & Buy Refurbished Electronics in Chennai')

@section('content')
<style>
    /* Apple-inspired 3D Depth & Specular Card Surfaces */
    .perspective-stage {
        perspective: 1100px;
    }
    .tilt-3d {
        transform-style: preserve-3d;
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        will-change: transform;
        position: relative;
    }
    .tilt-3d::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: inherit;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.25s ease;
        background: radial-gradient(420px circle at var(--mx, 50%) var(--my, 50%), rgba(255, 255, 255, 0.38), transparent 60%);
        z-index: 20;
    }
    .tilt-3d:hover::after {
        opacity: 1;
    }
    .tilt-3d-pop {
        transform: translateZ(18px);
        transform-style: preserve-3d;
    }
    @media (prefers-reduced-motion: reduce) {
        .tilt-3d,
        .tilt-3d-pop {
            transform: none !important;
            transition: none !important;
        }
        .tilt-3d::after {
            display: none !important;
        }
    }
</style>

<!-- Single Animated Ticker Banner with Lighthouse Sweep (Home Screen Alone) -->
<div class="relative w-full bg-secondary-container text-on-secondary-fixed py-2.5 overflow-hidden shadow-xs border-b border-secondary/20 select-none">
    <!-- Lighthouse Light Beam Effect -->
    <div class="lighthouse-beam"></div>

    <!-- Infinite Seamless Running Marquee -->
    <div class="marquee-track flex items-center text-xs md:text-sm font-semibold tracking-wide">
        <!-- Sequence 1 -->
        <div class="flex items-center gap-6 whitespace-nowrap px-4">
            <span class="inline-flex items-center gap-1.5 font-bold uppercase text-primary">
                <span class="material-symbols-outlined text-[18px] fill-1">bolt</span> Fast Doorstep Pick-up in Chennai
            </span>
            <span class="text-on-secondary-fixed/40">•</span>
            <span>Get Up to <span class="font-bold text-primary">₹9,200</span> for Your Used Split AC</span>
            <span class="text-on-secondary-fixed/40">•</span>
            <span class="font-bold">🎉 Celebrating 4,00,000+ Verified Orders</span>
            <span class="text-on-secondary-fixed/40">•</span>
            <span>Instant UPI Payment & Doorstep Inspection</span>
            <span class="text-on-secondary-fixed/40">•</span>
            <span class="inline-flex items-center gap-1 text-slate-text-body font-medium">
                <span class="material-symbols-outlined text-[16px] text-primary">verified</span> ISO 14001 Certified Recycler
            </span>
            <span class="text-on-secondary-fixed/40">•</span>
        </div>
        <!-- Sequence 2 (Duplicate for smooth infinite scroll) -->
        <div class="flex items-center gap-6 whitespace-nowrap px-4" aria-hidden="true">
            <span class="inline-flex items-center gap-1.5 font-bold uppercase text-primary">
                <span class="material-symbols-outlined text-[18px] fill-1">bolt</span> Fast Doorstep Pick-up in Chennai
            </span>
            <span class="text-on-secondary-fixed/40">•</span>
            <span>Get Up to <span class="font-bold text-primary">₹9,200</span> for Your Used Split AC</span>
            <span class="text-on-secondary-fixed/40">•</span>
            <span class="font-bold">🎉 Celebrating 4,00,000+ Verified Orders</span>
            <span class="text-on-secondary-fixed/40">•</span>
            <span>Instant UPI Payment &  Doorstep Inspection</span>
            <span class="text-on-secondary-fixed/40">•</span>
            <span class="inline-flex items-center gap-1 text-slate-text-body font-medium">
                <span class="material-symbols-outlined text-[16px] text-primary">verified</span> ISO 14001 Certified Recycler
            </span>
            <span class="text-on-secondary-fixed/40">•</span>
        </div>
    </div>
</div>

<!-- Global Appliance Fast-Search & Trust Bar -->
<div class="w-full bg-surface-container-lowest border-b border-slate-100 py-3 sm:py-4 shadow-xs overflow-hidden">
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-3 sm:gap-4 w-full">
        <!-- Search bar -->
        <div class="w-full md:flex-1 max-w-2xl min-w-0">
            <div class="flex items-center bg-surface-container-low rounded-2xl px-3 sm:px-4 py-2 border border-slate-200/60 focus-within:ring-2 focus-within:ring-primary/20 focus-within:bg-white transition-all shadow-xs w-full">
                <span class="material-symbols-outlined text-slate-text-subtle text-[20px] sm:text-[22px] mr-2 flex-shrink-0">search</span>
                <input id="homeApplianceSearch" type="text" onkeydown="if(event.key === 'Enter') searchAppliance()" placeholder="Search appliance to sell (e.g. Split AC, TV)..." class="w-full min-w-0 bg-transparent text-on-surface text-xs sm:text-sm focus:outline-none placeholder:text-slate-text-subtle font-medium truncate" />
                <button onclick="searchAppliance()" class="bg-primary hover:bg-brand-green-deep text-white font-headline font-semibold text-xs px-3 sm:px-4 py-2 rounded-xl transition-all flex items-center gap-1.5 ml-1.5 sm:ml-2 shadow-xs active:scale-95 flex-shrink-0">
                    <span class="hidden xs:inline sm:inline">Find Quote</span>
                    <span class="xs:hidden">Find</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </button>
            </div>
        </div>
        <!-- Quick Trust Badges -->
        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-4 sm:gap-6 w-full md:w-auto py-1">
            <div class="flex items-center gap-2 text-on-surface flex-shrink-0">
                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-brand-green-surface flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined text-[16px] sm:text-[18px]">verified_user</span>
                </div>
                <div>
                    <p class="text-[11px] sm:text-xs font-bold font-headline text-on-surface">100% Guaranteed</p>
                    <p class="text-[10px] sm:text-[11px] text-slate-text-subtle">No On-Spot Bargaining</p>
                </div>
            </div>
            <div class="flex items-center gap-2 text-on-surface flex-shrink-0">
                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-secondary-container flex items-center justify-center text-on-secondary-fixed">
                    <span class="material-symbols-outlined text-[16px] sm:text-[18px]">account_balance_wallet</span>
                </div>
                <div>
                    <p class="text-[11px] sm:text-xs font-bold font-headline text-on-surface">Instant Bank/UPI</p>
                    <p class="text-[10px] sm:text-[11px] text-slate-text-subtle">Paid Prior to Handover</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hero Section -->
<section class="w-full bg-gradient-to-br from-slate-100 via-emerald-50/40 to-slate-100 border-b border-slate-200/80 py-8 sm:py-12 lg:py-16 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl shadow-xl shadow-slate-900/[0.05] border border-slate-200/80 p-6 sm:p-10 lg:p-14 relative overflow-hidden flex flex-col lg:flex-row items-center justify-between gap-10">
            <!-- Left Hero Content -->
            <div class="w-full lg:w-1/2 flex flex-col gap-6 z-10">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-brand-green-surface text-primary w-fit border border-primary/10">
                    <span class="w-2 h-2 rounded-full bg-primary animate-ping"></span>
                    <span class="text-xs uppercase tracking-wider font-bold font-headline">Chennai's #1 Appliance Trade-In & Refurbished Store</span>
                </div>
                <div class="space-y-3">
                    <h1 class="font-headline text-3xl sm:text-4xl lg:text-5xl font-extrabold text-on-surface tracking-tight leading-tight">
                        Get Fixed Price.<br>
                        <span class="text-primary">What We Show Is What We Pay.</span>
                    </h1>
                    <p class="text-sm sm:text-base text-slate-text-body font-normal leading-relaxed max-w-lg">
                        Say goodbye to unverified scrap dealers and endless haggling. Get guaranteed certified scrap value and doorstep pickup backed by green recycling technology.
                    </p>
                </div>
                <div class="pt-2 flex flex-wrap items-center gap-3 sm:gap-4">
                    <a href="#appliances-grid" class="inline-flex items-center gap-2 px-7 py-3.5 sm:px-8 sm:py-4 rounded-2xl bg-primary hover:bg-brand-green-deep text-white font-headline font-bold text-xs sm:text-sm transition-all shadow-md hover:shadow-lg active:scale-95">
                        <span>Sell Scrap Now</span>
                        <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                    </a>
                    <a href="{{ route('buy-product') }}" class="inline-flex items-center gap-2 px-6 py-3.5 sm:px-7 sm:py-4 rounded-2xl bg-surface-container hover:bg-surface-container-high text-on-surface font-headline font-bold text-xs sm:text-sm transition-colors border border-slate-200/60">
                        <span class="material-symbols-outlined text-[20px] text-primary">shopping_bag</span>
                        <span>Buy Refurbished (Up to 70% Off)</span>
                    </a>
                </div>
                <!-- 3 Feature Badges (Responsive: 1 col on mobile, 3 cols on tablet/desktop) -->
                <div class="pt-2 sm:pt-4 grid grid-cols-1 sm:grid-cols-3 gap-2 sm:gap-3">
                    <div class="flex items-center gap-2 p-2.5 sm:p-3 rounded-2xl bg-surface-container-low border border-slate-200/50">
                        <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-white flex items-center justify-center text-primary flex-shrink-0 shadow-xs">
                            <span class="material-symbols-outlined text-[16px] sm:text-[18px]">thumb_up</span>
                        </div>
                        <span class="text-[11px] sm:text-xs font-headline font-bold text-on-surface">Best Price</span>
                    </div>
                    <div class="flex items-center gap-2 p-2.5 sm:p-3 rounded-2xl bg-surface-container-low border border-slate-200/50">
                        <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-white flex items-center justify-center text-primary flex-shrink-0 shadow-xs">
                            <span class="material-symbols-outlined text-[16px] sm:text-[18px]">home_repair_service</span>
                        </div>
                        <span class="text-[11px] sm:text-xs font-headline font-bold text-on-surface">Doorstep Pickup</span>
                    </div>
                    <div class="flex items-center gap-2 p-2.5 sm:p-3 rounded-2xl bg-surface-container-low border border-slate-200/50">
                        <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-white flex items-center justify-center text-primary flex-shrink-0 shadow-xs">
                            <span class="material-symbols-outlined text-[16px] sm:text-[18px]">currency_rupee</span>
                        </div>
                        <span class="text-[11px] sm:text-xs font-headline font-bold text-on-surface">Instant Payment</span>
                    </div>
                </div>
            </div>

            <!-- Right Visual Mockup Showcase -->
            <div class="w-full lg:w-1/2 flex items-center justify-center relative min-h-[340px] sm:min-h-[420px] perspective-stage">
                <div class="absolute w-80 h-80 rounded-full bg-emerald-200/40 blur-3xl -z-0"></div>
                
                <div class="relative z-10 flex items-center justify-center">
                    <div class="tilt-3d w-72 bg-white rounded-3xl shadow-2xl shadow-slate-900/10 p-5 border border-slate-200/80 flex flex-col gap-3.5">
                        <div class="flex items-center justify-between pb-1">
                            <div class="flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-primary text-[20px]">eco</span>
                                <span class="text-xs font-headline font-bold text-primary">sellorax App</span>
                            </div>
                            <span class="text-[11px] font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-full">Chennai Hub</span>
                        </div>
                        <div class="bg-surface-container-low rounded-2xl p-3.5 space-y-2 border border-slate-200/60">
                            <span class="text-[10px] font-bold text-slate-text-subtle uppercase tracking-wider">Appliance Selected</span>
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-on-surface font-headline">Window Air Conditioner</span>
                                <span class="material-symbols-outlined text-primary text-[18px]">ac_unit</span>
                            </div>
                            <div class="flex items-center justify-between text-xs pt-0.5">
                                <span class="text-slate-text-subtle">Capacity:</span>
                                <span class="font-bold text-on-surface">1.5 Ton (Working)</span>
                            </div>
                        </div>
                        <div class="bg-brand-green-surface rounded-2xl p-3.5 flex items-center justify-between border border-primary/10">
                            <div>
                                <p class="text-[11px] font-semibold text-primary">Calculated Fixed Value</p>
                                <p class="text-2xl font-headline font-extrabold text-primary">₹7,500</p>
                            </div>
                            <span class="material-symbols-outlined text-primary text-[32px] fill-1">verified</span>
                        </div>
                        <button onclick="openHomeValuationModal('Window Air Conditioner', '7,500')" class="w-full bg-primary hover:bg-brand-green-deep text-white py-3 rounded-2xl font-headline font-bold text-xs flex items-center justify-center gap-1.5 transition-all shadow-md active:scale-95">
                            <span>Confirm Pickup Slot</span>
                            <span class="material-symbols-outlined text-[16px]">schedule</span>
                        </button>
                    </div>

                    <!-- Customer Delight Photo Overlay -->
                    <div class="hidden sm:block absolute -right-6 bottom-0 w-48 h-64 overflow-hidden rounded-3xl shadow-xl border-4 border-white bg-surface-container">
                        <img class="w-full h-full object-cover object-top" data-alt="Satisfied customer" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDReSpph3nNjA2VlE5m0jVNSp4Xm5dwTVM6QfINE27Nnv3nqLxIJckqNv9NmPnGLO04IjpB5le-N4ah90jk5EtVFn59k-dXRuhQTe0UhC98P8VgHYIdd-CC7n_oEBBNz_5uaC_jz093rxRfOZzbSdspgKxweX1aCBL8v92jvKrsfuh4OBN5YevCFZdsgp3Zs-vYQXPKOuBuElFuIdO6dkJxYAP431SXepIrc4CWYm6L" />
                    </div>

                    <!-- Floated Badge: Payment Received (Desktop / Tablet alone to prevent mobile horizontal bleed) -->
                    <div class="hidden sm:flex absolute -top-4 -right-4 sm:-right-8 bg-white rounded-2xl shadow-xl p-3.5 items-center gap-3 z-20 border border-slate-100 animate-bounce">
                        <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-white flex-shrink-0">
                            <span class="material-symbols-outlined text-[24px]">task_alt</span>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-text-subtle font-semibold uppercase">Instant UPI Disbursed</p>
                            <p class="text-base font-headline font-extrabold text-on-surface">₹7,500/-</p>
                            <p class="text-[11px] text-primary font-bold">Payment Received</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sell Large Appliances Grid -->
<section class="w-full py-12 sm:py-16 bg-slate-100/90 border-b border-slate-200/80" id="appliances-grid">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-12 space-y-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200/80 text-xs font-bold font-headline uppercase tracking-wider text-primary">Doorstep Valuation & Pickup</span>
            <h2 class="font-headline text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                Sell Large Appliances in Chennai
            </h2>
            <p class="text-xs sm:text-sm text-slate-600">
                Select your appliance to configure diagnostics, lock your guaranteed doorstep price, and schedule an inspection slot.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 perspective-stage">
            @if(count($scrapProducts) === 0)
            <div class="col-span-full py-12 text-center space-y-2 bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6">
                <div class="w-12 h-12 rounded-xl bg-brand-green-surface text-primary flex items-center justify-center mx-auto">
                    <span class="material-symbols-outlined text-[24px]">recycling</span>
                </div>
                <div class="font-headline font-bold text-sm text-on-surface">No Scrap Appliances Added Yet</div>
                <p class="text-xs text-slate-text-subtle max-w-sm mx-auto">
                    Add appliances in the Admin Console to show instant scrap price calculators here.
                </p>
            </div>
            @endif
            @foreach($scrapProducts as $item)
            @php
                $name = $item->name ?? ($item->subCategory?->name ?? 'Appliance');
                $slug = $item->slug ?: $item->id;
                $categoryName = $item->category?->name ?? 'Appliance';
                $image = $item->subCategory?->image ?? $item->image ?? asset('sellorax_logo.png');
                $specs = $item->attribute?->name ? ($item->attribute->name . ' Options Available') : 'Doorstep Inspection & Spot UPI';
                $maxPrice = (float) ($item->subCategory?->price ?? $item->price ?? 0);
            @endphp
            <div class="tilt-3d bg-white rounded-3xl border border-slate-200/90 shadow-md shadow-slate-900/[0.04] hover:shadow-2xl hover:shadow-emerald-900/10 transition-all duration-300 flex flex-col overflow-hidden group">
                <div class="relative bg-gradient-to-b from-slate-50 to-slate-100/80 p-4 h-52 flex items-center justify-center overflow-hidden border-b border-slate-100">
                    <img src="{{ $image }}" alt="{{ $name }}" onload="if(this.naturalWidth<=380||this.naturalHeight<=380) this.classList.add('scale-110')" class="tilt-3d-pop max-h-44 w-auto object-contain transition-transform duration-300 group-hover:scale-105" onerror="this.src='https://placehold.co/400x300?text=Appliance';" />
                    <span class="absolute top-3 left-3 bg-secondary-container/95 backdrop-blur-md text-on-secondary-container text-[11px] font-headline font-bold px-2.5 py-0.5 rounded-full shadow-xs border border-secondary/15">
                        {{ $categoryName }}
                    </span>
                </div>
                <div class="p-5 flex flex-col flex-1 justify-between gap-4">
                    <div>
                        <h3 class="font-headline font-bold text-base text-slate-900 line-clamp-1 group-hover:text-primary transition-colors">
                            {{ $name }}
                        </h3>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-1">{{ $specs }}</p>
                    </div>
                    <div class="flex items-baseline justify-between pt-2.5 border-t border-slate-100">
                        <div>
                            <span class="text-[10px] text-slate-500 font-medium block">Scrap Value</span>
                            <span class="font-headline text-xl text-primary font-extrabold">Up to ₹{{ number_format($maxPrice) }}</span>
                        </div>
                        <span class="text-[11px] text-orange-700 font-semibold bg-orange-50 border border-orange-200 px-2.5 py-0.5 rounded-md">
                            Any Brand
                        </span>
                    </div>
                    <a href="{{ route('product-show', $slug) }}" onclick="event.preventDefault(); if(requireAuth()) { window.location.href = '{{ route('product-show', $slug) }}'; }" class="w-full py-3 px-4 rounded-xl bg-primary hover:bg-brand-green-deep text-white font-headline font-bold text-xs flex items-center justify-center gap-2 transition-all shadow-xs active:scale-[0.97]">
                        <span>Calculate Scrap Price & Sell</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        @if(count($scrapProducts) > 0)
        <div class="text-center mt-10">
            <a href="{{ route('sell-scrap') }}" class="inline-flex items-center gap-2 px-8 py-3.5 rounded-2xl bg-white text-primary hover:bg-primary hover:text-white font-headline font-bold text-sm transition-all border border-primary/25 shadow-sm active:scale-[0.97]">
                <span>View All Scrap Appliances</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>
        @endif
    </div>
</section>

<!-- Featured Refurbished Appliances Showcase -->
<section class="w-full py-14 bg-gradient-to-b from-emerald-50/45 via-slate-50 to-slate-100/80 border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-emerald-200 text-xs font-bold font-headline uppercase tracking-wider text-primary shadow-2xs">Certified Quality Store</span>
                <h2 class="font-headline text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2 tracking-tight">Buy Certified Refurbished Electronics</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-1">Inspected with our 24-point audit, 6 months warranty, and free Chennai delivery.</p>
            </div>
            <a href="{{ route('buy-product') }}" class="inline-flex items-center gap-1.5 text-xs font-headline font-bold text-primary hover:underline">
                <span>Explore All Refurbished</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 perspective-stage">
            @if(count($refurbishedProducts) === 0)
            <div class="col-span-full py-12 text-center space-y-2 bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6">
                <div class="w-12 h-12 rounded-xl bg-brand-green-surface text-primary flex items-center justify-center mx-auto">
                    <span class="material-symbols-outlined text-[24px]">storefront</span>
                </div>
                <div class="font-headline font-bold text-sm text-on-surface">No Refurbished Appliances Currently Listed</div>
                <p class="text-xs text-slate-text-subtle max-w-sm mx-auto">
                    Certified refurbished products added from the Admin Panel will appear here.
                </p>
            </div>
            @endif
            @foreach($refurbishedProducts as $refurb)
            @php
                $rId = $refurb->id;
                $rType = $refurb->buy_type ?? 'second_hand';
                $rIsClearance = ($rType === 'clearance');
                $rTitle = $refurb->title ?? 'Certified Appliance';
                $rCategory = $refurb->category ?? 'Electronics';
                $rSize = $refurb->size ?? 'Standard Unit';
                $rBrand = $refurb->brand ?? 'OEM';
                $rPrice = (float) $refurb->price;
                $rOrigPrice = (float) ($refurb->original_price ?? 0);
                $rImage = $refurb->image ?: 'https://placehold.co/400x300?text=Appliance';
                $rGrade = $refurb->condition_grade ?? ($rIsClearance ? 'Brand New Clearance' : 'Grade A (Certified)');
                $rWarranty = $refurb->warranty ?? ($rIsClearance ? '1 Year Brand Warranty' : '6 Months Standard');
                $rDiscountPct = ($rOrigPrice > $rPrice && $rOrigPrice > 0) ? (int) round((($rOrigPrice - $price = $rPrice) / $rOrigPrice) * 100) : 0;
            @endphp
            <div class="tilt-3d bg-white rounded-3xl border border-slate-200/90 hover:border-primary/40 shadow-md shadow-slate-900/[0.04] hover:shadow-2xl hover:shadow-emerald-900/10 transition-all duration-300 flex flex-col overflow-hidden group">
                <a href="{{ route('buy-product.show', ['type' => $rType, 'id' => $rId]) }}" class="relative bg-gradient-to-b from-slate-50 to-slate-100/80 h-56 flex items-center justify-center p-3 overflow-hidden border-b border-slate-100 block">
                    <span class="absolute top-3 left-3 bg-white/95 backdrop-blur-md {{ $rIsClearance ? 'text-amber-800 border-amber-200' : 'text-primary border-slate-200/80' }} text-[10px] font-bold px-2.5 py-1 rounded-full z-10 border shadow-xs flex items-center gap-1">
                        <span class="material-symbols-outlined text-[13px] {{ $rIsClearance ? 'text-amber-600' : 'text-emerald-600' }}">{{ $rIsClearance ? 'local_offer' : 'verified' }}</span>
                        {{ $rGrade }}
                    </span>
                    @if($rDiscountPct > 0)
                    <span class="absolute top-3 right-3 bg-emerald-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full z-10 shadow-xs">
                        {{ $rDiscountPct }}% OFF
                    </span>
                    @endif
                    <img src="{{ $rImage }}" alt="{{ $rTitle }}" class="tilt-3d-pop w-full h-full object-contain group-hover:scale-105 transition-transform duration-300" onerror="this.src='https://placehold.co/400x300?text=Appliance';" />
                </a>
                <div class="p-5 flex-1 flex flex-col justify-between gap-3">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <span class="text-[11px] {{ $rIsClearance ? 'text-amber-700' : 'text-primary' }} uppercase font-bold tracking-wider font-headline">{{ $rCategory }} • {{ $rSize }}</span>
                        </div>
                        <a href="{{ route('buy-product.show', ['type' => $rType, 'id' => $rId]) }}" class="block">
                            <h3 class="font-headline font-semibold text-xs text-slate-900 line-clamp-2 group-hover:text-primary transition-colors">
                                {{ $rTitle }}
                            </h3>
                        </a>
                        <p class="text-[11px] text-slate-500 mt-1">Brand: <strong class="text-slate-700">{{ $rBrand }}</strong></p>
                    </div>
                    <div>
                        <div class="flex items-center justify-between py-2 text-xs text-slate-500 border-t border-slate-100">
                            <span class="flex items-center gap-1 text-brand-green-deep font-semibold text-[11px]">
                                <span class="material-symbols-outlined text-[15px]">verified_user</span>
                                {{ $rWarranty }}
                            </span>
                            <span class="text-[11px] text-slate-500">Certified Unit</span>
                        </div>
                        <div class="flex flex-wrap items-baseline gap-x-2 gap-y-1 pt-1 mb-3">
                            <span class="text-lg font-headline font-semibold text-slate-900 whitespace-nowrap">₹{{ number_format($rPrice) }}</span>
                            @if($rOrigPrice > $rPrice)
                                <span class="text-xs text-slate-400 line-through whitespace-nowrap">₹{{ number_format($rOrigPrice) }}</span>
                                <span class="text-[10px] text-amber-700 font-semibold bg-amber-50 border border-amber-200 px-2 py-0.5 rounded-full whitespace-nowrap shrink-0">Save ₹{{ number_format($rOrigPrice - $rPrice) }}</span>
                            @else
                                <span class="text-[11px] text-emerald-700 font-semibold bg-emerald-50 px-2 py-0.5 rounded-full whitespace-nowrap shrink-0">All-inclusive Price</span>
                            @endif
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" onclick="homeBuyAction({{ $rId }}, '{{ addslashes($rTitle) }}', false, '{{ $rType }}')" class="flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-slate-100 hover:bg-emerald-50 hover:text-primary text-slate-900 text-xs font-bold font-headline transition-all active:scale-[0.97]">
                                <span class="material-symbols-outlined text-[16px]">add_shopping_cart</span>
                                <span>Add Cart</span>
                            </button>
                            <a href="{{ route('buy-product.show', ['type' => $rType, 'id' => $rId]) }}" class="flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-primary hover:bg-brand-green-deep text-white text-xs font-bold font-headline transition-all shadow-xs active:scale-[0.97]">
                                <span>Buy Now</span>
                                <span class="material-symbols-outlined text-[16px]">bolt</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- How sellorax Works -->
<section class="w-full py-16 bg-slate-100/75 border-b border-slate-200/80" id="how-it-works">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-xl mx-auto mb-12 space-y-2">
            <span class="text-primary font-headline text-xs font-bold uppercase tracking-wider">Fast & Transparent</span>
            <h2 class="font-headline text-3xl sm:text-4xl font-extrabold text-slate-900">How sellorax Works</h2>
            <p class="text-xs sm:text-sm text-slate-600">Zero hassle, guaranteed price, and doorstep transfer in 3 effortless steps.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 perspective-stage">
            <div class="tilt-3d bg-white rounded-3xl p-8 border border-slate-200/80 shadow-md shadow-slate-900/[0.04] flex flex-col gap-4">
                <div class="w-12 h-12 rounded-2xl bg-primary text-white flex items-center justify-center font-headline font-extrabold text-xl shadow-xs">
                    1
                </div>
                <h3 class="font-headline font-bold text-lg text-on-surface">Select Appliance & Questions</h3>
                <p class="text-xs sm:text-sm text-slate-text-body leading-relaxed">
                    Pick your appliance type (AC, TV, Refrigerator) and answer quick diagnostic questions regarding condition and operational status.
                </p>
                <div class="mt-auto pt-2 text-primary text-xs font-semibold flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px]">touch_app</span>
                    <span>Takes under 45 seconds</span>
                </div>
            </div>

            <div class="bg-surface-container-lowest rounded-3xl p-8 border border-slate-100 shadow-sm flex flex-col gap-4">
                <div class="w-12 h-12 rounded-2xl bg-secondary-container text-on-secondary-fixed flex items-center justify-center font-headline font-extrabold text-xl shadow-xs">
                    2
                </div>
                <h3 class="font-headline font-bold text-lg text-on-surface">Get Instant Fixed Price</h3>
                <p class="text-xs sm:text-sm text-slate-text-body leading-relaxed">
                    Our algorithmic price engine calculates maximum fair market & scrap metal exchange value. What is quoted online is the exact payout.
                </p>
                <div class="mt-auto pt-2 text-primary text-xs font-semibold flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px]">price_check</span>
                    <span>Guaranteed price quote</span>
                </div>
            </div>

            <div class="bg-surface-container-lowest rounded-3xl p-8 border border-slate-100 shadow-sm flex flex-col gap-4">
                <div class="w-12 h-12 rounded-2xl bg-primary-container text-white flex items-center justify-center font-headline font-extrabold text-xl shadow-xs">
                    3
                </div>
                <h3 class="font-headline font-bold text-lg text-on-surface">Doorstep Pickup & Payout</h3>
                <p class="text-xs sm:text-sm text-slate-text-body leading-relaxed">
                    Our verified Chennai technician arrives at your doorstep, verifies the item, and transfers payment via UPI or IMPS bank transfer on the spot.
                </p>
                <div class="mt-auto pt-2 text-primary text-xs font-semibold flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px]">payments</span>
                    <span>Instant money in your bank</span>
                </div>
            </div>
        </div>

        <!-- Trust Stats Bar -->
        <div class="mt-12 bg-surface-container-lowest rounded-3xl p-6 md:p-8 border border-slate-100 shadow-sm grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div>
                <p class="font-headline text-3xl lg:text-4xl font-extrabold text-primary">4,00,000+</p>
                <p class="text-xs text-slate-text-subtle font-medium mt-1">Orders Completed</p>
            </div>
            <div>
                <p class="font-headline text-3xl lg:text-4xl font-extrabold text-primary">₹35 Cr+</p>
                <p class="text-xs text-slate-text-subtle font-medium mt-1">Direct Customer Payouts</p>
            </div>
            <div>
                <p class="font-headline text-3xl lg:text-4xl font-extrabold text-primary">12,500 MT</p>
                <p class="text-xs text-slate-text-subtle font-medium mt-1">E-Waste Responsibly Recycled</p>
            </div>
            <div>
                <p class="font-headline text-3xl lg:text-4xl font-extrabold text-primary">4.8 / 5</p>
                <p class="text-xs text-slate-text-subtle font-medium mt-1">Customer Review Rating</p>
            </div>
        </div>
    </div>
</section>

<!-- Our Trusted Partners Running Banner Section -->
<section class="w-full py-12 bg-surface-container-lowest border-y border-slate-100 overflow-hidden select-none">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6 text-center space-y-2">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-green-surface text-primary text-xs font-bold uppercase tracking-wider font-headline">
            <span class="material-symbols-outlined text-[16px] fill-1">handshake</span>
            <span>Authorized Trade-in & Circular Network</span>
        </div>
        <h3 class="font-headline text-2xl sm:text-3xl font-extrabold text-on-surface">Our Authorized Brand Partners</h3>
        <p class="text-xs sm:text-sm text-slate-text-subtle max-w-xl mx-auto">
            Direct reverse-logistics and recycling compliance partnerships with India's leading consumer tech manufacturers.
        </p>
    </div>

    <!-- Running Partners Marquee with subtle Apple glass cards -->
    <div class="relative w-full overflow-hidden py-3">
        <!-- Edge Gradient Mask for Apple-like soft fading edges -->
        <div class="absolute left-0 top-0 bottom-0 w-24 bg-gradient-to-r from-surface-container-lowest to-transparent z-10 pointer-events-none"></div>
        <div class="absolute right-0 top-0 bottom-0 w-24 bg-gradient-to-l from-surface-container-lowest to-transparent z-10 pointer-events-none"></div>

        <div class="marquee-track flex items-center gap-6">
            <!-- Sequence 1 -->
            <div class="flex items-center gap-6 whitespace-nowrap px-4">
                <!-- Samsung -->
                <div class="flex items-center gap-3 px-5 py-3 rounded-2xl bg-surface-container-low/80 border border-slate-200/70 shadow-xs hover:border-primary/40 transition-all hover:bg-white">
                    <div class="w-8 h-8 rounded-xl bg-[#034ea2]/10 flex items-center justify-center text-[#034ea2] flex-shrink-0">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M4 10.5C4 9.67 6.69 9 10 9s6 .67 6 1.5S13.31 12 10 12s-6-.67-6-1.5zm0 3C4 12.67 6.69 12 10 12s6 .67 6 1.5S13.31 15 10 15s-6-.67-6-1.5zm8 4.5c-3.31 0-6-.67-6-1.5V15c1.47.62 3.61 1 6 1s4.53-.38 6-1v1.5c0 .83-2.69 1.5-6 1.5z"/></svg>
                    </div>
                    <span class="font-headline font-bold text-sm text-on-surface">Samsung</span>
                    <span class="text-[10px] uppercase font-bold text-slate-500 bg-white px-2 py-0.5 rounded-full border border-slate-200/60">Authorized</span>
                </div>

                <!-- LG -->
                <div class="flex items-center gap-3 px-5 py-3 rounded-2xl bg-surface-container-low/80 border border-slate-200/70 shadow-xs hover:border-primary/40 transition-all hover:bg-white">
                    <div class="w-8 h-8 rounded-xl bg-[#a50034]/10 flex items-center justify-center text-[#a50034] flex-shrink-0 font-bold text-xs font-headline">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="9" cy="9" r="1.5"/><path d="M12 7v5h4" fill="none" stroke="currentColor" stroke-width="2"/></svg>
                    </div>
                    <span class="font-headline font-bold text-sm text-on-surface">LG Electronics</span>
                    <span class="text-[10px] uppercase font-bold text-slate-500 bg-white px-2 py-0.5 rounded-full border border-slate-200/60">Recycler</span>
                </div>

                <!-- Daikin -->
                <div class="flex items-center gap-3 px-5 py-3 rounded-2xl bg-surface-container-low/80 border border-slate-200/70 shadow-xs hover:border-primary/40 transition-all hover:bg-white">
                    <div class="w-8 h-8 rounded-xl bg-[#0097e6]/10 flex items-center justify-center text-[#0097e6] flex-shrink-0 font-bold text-xs">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M3 5l9 14 9-14H3zm3.5 2.5h11L12 16.2 6.5 7.5z"/></svg>
                    </div>
                    <span class="font-headline font-bold text-sm text-on-surface">Daikin Airconditioning</span>
                    <span class="text-[10px] uppercase font-bold text-slate-500 bg-white px-2 py-0.5 rounded-full border border-slate-200/60">Eco-Partner</span>
                </div>

                <!-- Voltas -->
                <div class="flex items-center gap-3 px-5 py-3 rounded-2xl bg-surface-container-low/80 border border-slate-200/70 shadow-xs hover:border-primary/40 transition-all hover:bg-white">
                    <div class="w-8 h-8 rounded-xl bg-[#008080]/10 flex items-center justify-center text-[#008080] flex-shrink-0 font-bold text-xs">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M4 4h4l4 12 4-12h4l-6 16H10L4 4z"/></svg>
                    </div>
                    <span class="font-headline font-bold text-sm text-on-surface">Voltas • Tata</span>
                    <span class="text-[10px] uppercase font-bold text-slate-500 bg-white px-2 py-0.5 rounded-full border border-slate-200/60">HVAC Buyback</span>
                </div>

                <!-- Sony -->
                <div class="flex items-center gap-3 px-5 py-3 rounded-2xl bg-surface-container-low/80 border border-slate-200/70 shadow-xs hover:border-primary/40 transition-all hover:bg-white">
                    <div class="w-8 h-8 rounded-xl bg-slate-900/10 flex items-center justify-center text-slate-900 flex-shrink-0 font-bold text-xs">
                        <span class="font-mono font-black text-xs tracking-tighter">SONY</span>
                    </div>
                    <span class="font-headline font-bold text-sm text-on-surface">Sony Bravia</span>
                    <span class="text-[10px] uppercase font-bold text-slate-500 bg-white px-2 py-0.5 rounded-full border border-slate-200/60">AV Recovery</span>
                </div>

                <!-- Whirlpool -->
                <div class="flex items-center gap-3 px-5 py-3 rounded-2xl bg-surface-container-low/80 border border-slate-200/70 shadow-xs hover:border-primary/40 transition-all hover:bg-white">
                    <div class="w-8 h-8 rounded-xl bg-[#ed7d31]/10 flex items-center justify-center text-[#ed7d31] flex-shrink-0 font-bold text-xs">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/></svg>
                    </div>
                    <span class="font-headline font-bold text-sm text-on-surface">Whirlpool</span>
                    <span class="text-[10px] uppercase font-bold text-slate-500 bg-white px-2 py-0.5 rounded-full border border-slate-200/60">Certified</span>
                </div>

                <!-- Bosch -->
                <div class="flex items-center gap-3 px-5 py-3 rounded-2xl bg-surface-container-low/80 border border-slate-200/70 shadow-xs hover:border-primary/40 transition-all hover:bg-white">
                    <div class="w-8 h-8 rounded-xl bg-[#e20015]/10 flex items-center justify-center text-[#e20015] flex-shrink-0 font-bold text-xs">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><rect x="3" y="6" width="18" height="12" rx="2" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="3"/></svg>
                    </div>
                    <span class="font-headline font-bold text-sm text-on-surface">Bosch</span>
                    <span class="text-[10px] uppercase font-bold text-slate-500 bg-white px-2 py-0.5 rounded-full border border-slate-200/60">Refurbish</span>
                </div>

                <!-- Panasonic -->
                <div class="flex items-center gap-3 px-5 py-3 rounded-2xl bg-surface-container-low/80 border border-slate-200/70 shadow-xs hover:border-primary/40 transition-all hover:bg-white">
                    <div class="w-8 h-8 rounded-xl bg-[#004098]/10 flex items-center justify-center text-[#004098] flex-shrink-0 font-bold text-xs">
                        <span class="font-headline font-black text-[10px]">PAN</span>
                    </div>
                    <span class="font-headline font-bold text-sm text-on-surface">Panasonic</span>
                    <span class="text-[10px] uppercase font-bold text-slate-500 bg-white px-2 py-0.5 rounded-full border border-slate-200/60">Verified</span>
                </div>

                <!-- Blue Star -->
                <div class="flex items-center gap-3 px-5 py-3 rounded-2xl bg-surface-container-low/80 border border-slate-200/70 shadow-xs hover:border-primary/40 transition-all hover:bg-white">
                    <div class="w-8 h-8 rounded-xl bg-[#00529b]/10 flex items-center justify-center text-[#00529b] flex-shrink-0">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    </div>
                    <span class="font-headline font-bold text-sm text-on-surface">Blue Star</span>
                    <span class="text-[10px] uppercase font-bold text-slate-500 bg-white px-2 py-0.5 rounded-full border border-slate-200/60">Freon Recovery</span>
                </div>

                <!-- Godrej -->
                <div class="flex items-center gap-3 px-5 py-3 rounded-2xl bg-surface-container-low/80 border border-slate-200/70 shadow-xs hover:border-primary/40 transition-all hover:bg-white">
                    <div class="w-8 h-8 rounded-xl bg-[#800080]/10 flex items-center justify-center text-[#800080] flex-shrink-0">
                        <span class="font-serif italic font-bold text-xs">G</span>
                    </div>
                    <span class="font-headline font-bold text-sm text-on-surface">Godrej</span>
                    <span class="text-[10px] uppercase font-bold text-slate-500 bg-white px-2 py-0.5 rounded-full border border-slate-200/60">EPR Compliant</span>
                </div>
            </div>

            <!-- Sequence 2 (Identical Clone for Infinite Seamless Loop) -->
            <div class="flex items-center gap-6 whitespace-nowrap px-4" aria-hidden="true">
                <!-- Samsung -->
                <div class="flex items-center gap-3 px-5 py-3 rounded-2xl bg-surface-container-low/80 border border-slate-200/70 shadow-xs hover:border-primary/40 transition-all hover:bg-white">
                    <div class="w-8 h-8 rounded-xl bg-[#034ea2]/10 flex items-center justify-center text-[#034ea2] flex-shrink-0">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M4 10.5C4 9.67 6.69 9 10 9s6 .67 6 1.5S13.31 12 10 12s-6-.67-6-1.5zm0 3C4 12.67 6.69 12 10 12s6 .67 6 1.5S13.31 15 10 15s-6-.67-6-1.5zm8 4.5c-3.31 0-6-.67-6-1.5V15c1.47.62 3.61 1 6 1s4.53-.38 6-1v1.5c0 .83-2.69 1.5-6 1.5z"/></svg>
                    </div>
                    <span class="font-headline font-bold text-sm text-on-surface">Samsung</span>
                    <span class="text-[10px] uppercase font-bold text-slate-500 bg-white px-2 py-0.5 rounded-full border border-slate-200/60">Authorized</span>
                </div>

                <!-- LG -->
                <div class="flex items-center gap-3 px-5 py-3 rounded-2xl bg-surface-container-low/80 border border-slate-200/70 shadow-xs hover:border-primary/40 transition-all hover:bg-white">
                    <div class="w-8 h-8 rounded-xl bg-[#a50034]/10 flex items-center justify-center text-[#a50034] flex-shrink-0 font-bold text-xs font-headline">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="9" cy="9" r="1.5"/><path d="M12 7v5h4" fill="none" stroke="currentColor" stroke-width="2"/></svg>
                    </div>
                    <span class="font-headline font-bold text-sm text-on-surface">LG Electronics</span>
                    <span class="text-[10px] uppercase font-bold text-slate-500 bg-white px-2 py-0.5 rounded-full border border-slate-200/60">Recycler</span>
                </div>

                <!-- Daikin -->
                <div class="flex items-center gap-3 px-5 py-3 rounded-2xl bg-surface-container-low/80 border border-slate-200/70 shadow-xs hover:border-primary/40 transition-all hover:bg-white">
                    <div class="w-8 h-8 rounded-xl bg-[#0097e6]/10 flex items-center justify-center text-[#0097e6] flex-shrink-0 font-bold text-xs">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M3 5l9 14 9-14H3zm3.5 2.5h11L12 16.2 6.5 7.5z"/></svg>
                    </div>
                    <span class="font-headline font-bold text-sm text-on-surface">Daikin Airconditioning</span>
                    <span class="text-[10px] uppercase font-bold text-slate-500 bg-white px-2 py-0.5 rounded-full border border-slate-200/60">Eco-Partner</span>
                </div>

                <!-- Voltas -->
                <div class="flex items-center gap-3 px-5 py-3 rounded-2xl bg-surface-container-low/80 border border-slate-200/70 shadow-xs hover:border-primary/40 transition-all hover:bg-white">
                    <div class="w-8 h-8 rounded-xl bg-[#008080]/10 flex items-center justify-center text-[#008080] flex-shrink-0 font-bold text-xs">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M4 4h4l4 12 4-12h4l-6 16H10L4 4z"/></svg>
                    </div>
                    <span class="font-headline font-bold text-sm text-on-surface">Voltas • Tata</span>
                    <span class="text-[10px] uppercase font-bold text-slate-500 bg-white px-2 py-0.5 rounded-full border border-slate-200/60">HVAC Buyback</span>
                </div>

                <!-- Sony -->
                <div class="flex items-center gap-3 px-5 py-3 rounded-2xl bg-surface-container-low/80 border border-slate-200/70 shadow-xs hover:border-primary/40 transition-all hover:bg-white">
                    <div class="w-8 h-8 rounded-xl bg-slate-900/10 flex items-center justify-center text-slate-900 flex-shrink-0 font-bold text-xs">
                        <span class="font-mono font-black text-xs tracking-tighter">SONY</span>
                    </div>
                    <span class="font-headline font-bold text-sm text-on-surface">Sony Bravia</span>
                    <span class="text-[10px] uppercase font-bold text-slate-500 bg-white px-2 py-0.5 rounded-full border border-slate-200/60">AV Recovery</span>
                </div>

                <!-- Whirlpool -->
                <div class="flex items-center gap-3 px-5 py-3 rounded-2xl bg-surface-container-low/80 border border-slate-200/70 shadow-xs hover:border-primary/40 transition-all hover:bg-white">
                    <div class="w-8 h-8 rounded-xl bg-[#ed7d31]/10 flex items-center justify-center text-[#ed7d31] flex-shrink-0 font-bold text-xs">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/></svg>
                    </div>
                    <span class="font-headline font-bold text-sm text-on-surface">Whirlpool</span>
                    <span class="text-[10px] uppercase font-bold text-slate-500 bg-white px-2 py-0.5 rounded-full border border-slate-200/60">Certified</span>
                </div>

                <!-- Bosch -->
                <div class="flex items-center gap-3 px-5 py-3 rounded-2xl bg-surface-container-low/80 border border-slate-200/70 shadow-xs hover:border-primary/40 transition-all hover:bg-white">
                    <div class="w-8 h-8 rounded-xl bg-[#e20015]/10 flex items-center justify-center text-[#e20015] flex-shrink-0 font-bold text-xs">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><rect x="3" y="6" width="18" height="12" rx="2" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="3"/></svg>
                    </div>
                    <span class="font-headline font-bold text-sm text-on-surface">Bosch</span>
                    <span class="text-[10px] uppercase font-bold text-slate-500 bg-white px-2 py-0.5 rounded-full border border-slate-200/60">Refurbish</span>
                </div>

                <!-- Panasonic -->
                <div class="flex items-center gap-3 px-5 py-3 rounded-2xl bg-surface-container-low/80 border border-slate-200/70 shadow-xs hover:border-primary/40 transition-all hover:bg-white">
                    <div class="w-8 h-8 rounded-xl bg-[#004098]/10 flex items-center justify-center text-[#004098] flex-shrink-0 font-bold text-xs">
                        <span class="font-headline font-black text-[10px]">PAN</span>
                    </div>
                    <span class="font-headline font-bold text-sm text-on-surface">Panasonic</span>
                    <span class="text-[10px] uppercase font-bold text-slate-500 bg-white px-2 py-0.5 rounded-full border border-slate-200/60">Verified</span>
                </div>

                <!-- Blue Star -->
                <div class="flex items-center gap-3 px-5 py-3 rounded-2xl bg-surface-container-low/80 border border-slate-200/70 shadow-xs hover:border-primary/40 transition-all hover:bg-white">
                    <div class="w-8 h-8 rounded-xl bg-[#00529b]/10 flex items-center justify-center text-[#00529b] flex-shrink-0">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    </div>
                    <span class="font-headline font-bold text-sm text-on-surface">Blue Star</span>
                    <span class="text-[10px] uppercase font-bold text-slate-500 bg-white px-2 py-0.5 rounded-full border border-slate-200/60">Freon Recovery</span>
                </div>

                <!-- Godrej -->
                <div class="flex items-center gap-3 px-5 py-3 rounded-2xl bg-surface-container-low/80 border border-slate-200/70 shadow-xs hover:border-primary/40 transition-all hover:bg-white">
                    <div class="w-8 h-8 rounded-xl bg-[#800080]/10 flex items-center justify-center text-[#800080] flex-shrink-0">
                        <span class="font-serif italic font-bold text-xs">G</span>
                    </div>
                    <span class="font-headline font-bold text-sm text-on-surface">Godrej</span>
                    <span class="text-[10px] uppercase font-bold text-slate-500 bg-white px-2 py-0.5 rounded-full border border-slate-200/60">EPR Compliant</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sustainability & Eco-Impact Section -->
<section class="w-full py-16 bg-surface">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-surface-container-low rounded-3xl p-8 lg:p-14 border border-slate-200/60 flex flex-col lg:flex-row items-center justify-between gap-10">
            <div class="w-full lg:w-1/2 flex flex-col gap-5">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-green-surface text-primary w-fit text-xs font-bold uppercase tracking-wider font-headline">
                    <span class="material-symbols-outlined text-[18px]">recycling</span> Sustainable Circular Economy
                </div>
                <h2 class="font-headline text-3xl sm:text-4xl font-extrabold text-on-surface">
                    Where Does Your Old Appliance Go?
                </h2>
                <p class="text-xs sm:text-sm text-slate-text-body leading-relaxed">
                    Unlike informal junkyards that dump hazardous refrigerants into urban drains, sellorax processes all retired appliances with state-of-the-art clean recovery protocols.
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary text-[22px] mt-0.5">check_circle</span>
                        <div>
                            <h4 class="text-xs font-bold font-headline text-on-surface">Zero Landfill Policy</h4>
                            <p class="text-[11px] text-slate-text-subtle">98% extraction rate for rare metals, copper & aluminum.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary text-[22px] mt-0.5">check_circle</span>
                        <div>
                            <h4 class="text-xs font-bold font-headline text-on-surface">Freon Gas Recovery</h4>
                            <p class="text-[11px] text-slate-text-subtle">Controlled suction of ozone-depleting AC refrigerants.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary text-[22px] mt-0.5">check_circle</span>
                        <div>
                            <h4 class="text-xs font-bold font-headline text-on-surface">100% Data Destruction</h4>
                            <p class="text-[11px] text-slate-text-subtle">NIST 800-88 compliant physical degaussing for smart chips.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary text-[22px] mt-0.5">check_circle</span>
                        <div>
                            <h4 class="text-xs font-bold font-headline text-on-surface">Green Certificate</h4>
                            <p class="text-[11px] text-slate-text-subtle">Instant digital EPR compliance certificate emailed to you.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-1/2 flex items-center justify-center">
                <div class="relative w-full max-w-md h-80 rounded-3xl overflow-hidden shadow-xl bg-surface-container border border-slate-200">
                    <img class="w-full h-full object-cover" data-alt="Clean Tech Recycling" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDSeA8iOYD085rA7kZqnSjl8-BdEaaTQolePV9lSWSSlPRbGZBMl-6k7MOsy4jIvjVYRC87IRyoG-ESX7lsbOWwDShlvJ-DNOJkyIKlU4Fd3QbHY0XLrUscyokuZ2d-P0XaSnf4AqKVMqUPtDBFyBxPqmnOedMAPq7D4iZ5mpnS080AVn-l8nhqj2kZt2mj80xTQlpae8SIRo4YRjVrlLLILcSX5Hhhk_iK26vZI4Sj" />
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-transparent to-transparent flex flex-col justify-end p-6 text-white">
                        <span class="font-headline text-lg font-bold">sellorax Clean Circular Tech</span>
                        <span class="text-xs text-secondary-container">India’s trusted electronic asset recovery network</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Google Customer Reviews Section (Apple Design Bento Grid) -->
<section class="w-full py-16 bg-gradient-to-b from-surface via-surface-container-low/40 to-surface overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header & Aggregate Rating Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <div class="space-y-3">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-slate-200/80 shadow-xs">
                    <!-- Google SVG Logo -->
                    <svg class="w-4 h-4" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                    </svg>
                    <span class="text-xs font-bold font-headline text-on-surface">Google Verified Customer Reviews</span>
                    <span class="flex text-amber-400 text-xs">★★★★★</span>
                </div>
                <h2 class="font-headline text-3xl sm:text-4xl font-extrabold text-on-surface tracking-tight">
                    What Chennai Is Saying About sellorax
                </h2>
                <p class="text-xs sm:text-sm text-slate-text-body max-w-xl leading-relaxed">
                    Over 2,840+ verified local ratings across Adyar, Anna Nagar, T. Nagar, Velachery, OMR, and Tambaram.
                </p>
            </div>

            <!-- Aggregate Google Score Card -->
            <div class="flex items-center gap-4 p-4 rounded-3xl bg-surface-container-lowest border border-slate-200/80 shadow-sm flex-shrink-0">
                <div class="text-center pr-4 border-r border-slate-100">
                    <div class="font-headline text-3xl font-black text-on-surface">4.9</div>
                    <div class="flex text-amber-400 text-sm justify-center">★★★★★</div>
                    <div class="text-[10px] text-slate-text-subtle font-medium mt-0.5">2,840+ reviews</div>
                </div>
                <div class="space-y-1 text-xs">
                    <div class="flex items-center gap-1.5 font-bold text-primary font-headline">
                        <span class="material-symbols-outlined text-[18px]">verified</span>
                        <span>100% Verified Payouts</span>
                    </div>
                    <p class="text-[11px] text-slate-text-subtle">Doorstep weight & spot UPI settlement</p>
                </div>
            </div>
        </div>

        <!-- 6 Apple Glass Review Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <!-- Review 1 -->
            <div class="bg-surface-container-lowest/80 backdrop-blur-md rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col justify-between gap-5 group">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-1 text-amber-400 text-sm">
                            ★★★★★
                        </div>
                        <span class="text-[11px] text-slate-400 font-medium">Yesterday</span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-text-body leading-relaxed font-normal">
                        "Sold my 7-year-old Voltas 1.5 Ton Split AC. The sellorax technician reached Anna Nagar in 40 minutes with a calibrated digital hanging scale. Tested the coil, zero bargaining, and ₹8,400 was instantly credited to my UPI right at the doorstep!"
                    </p>
                </div>
                <div class="flex items-center gap-3 pt-3 border-t border-slate-100/80">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-emerald-500 to-teal-400 text-white font-headline font-bold text-sm flex items-center justify-center shadow-xs">
                        KS
                    </div>
                    <div>
                        <div class="font-headline font-bold text-xs sm:text-sm text-on-surface flex items-center gap-1.5">
                            <span>Karthik Subramanian</span>
                            <span class="material-symbols-outlined text-primary text-[15px] fill-1">check_circle</span>
                        </div>
                        <span class="text-[11px] text-slate-text-subtle">Anna Nagar East, Chennai • Sold Split AC</span>
                    </div>
                </div>
            </div>

            <!-- Review 2 -->
            <div class="bg-surface-container-lowest/80 backdrop-blur-md rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col justify-between gap-5 group">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-1 text-amber-400 text-sm">
                            ★★★★★
                        </div>
                        <span class="text-[11px] text-slate-400 font-medium">3 days ago</span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-text-body leading-relaxed font-normal">
                        "Bought a Grade-A refurbished LG 260L double-door refrigerator for our rental flat. Pristine cooling, clean shelves, 6 months warranty, and doorstep delivery within 24 hours. Saved ₹14,000 compared to brand new retail."
                    </p>
                </div>
                <div class="flex items-center gap-3 pt-3 border-t border-slate-100/80">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-blue-500 to-indigo-400 text-white font-headline font-bold text-sm flex items-center justify-center shadow-xs">
                        PV
                    </div>
                    <div>
                        <div class="font-headline font-bold text-xs sm:text-sm text-on-surface flex items-center gap-1.5">
                            <span>Priya Venkatesh</span>
                            <span class="material-symbols-outlined text-primary text-[15px] fill-1">check_circle</span>
                        </div>
                        <span class="text-[11px] text-slate-text-subtle">Velachery, Chennai • Bought Refurbished</span>
                    </div>
                </div>
            </div>

            <!-- Review 3 -->
            <div class="bg-surface-container-lowest/80 backdrop-blur-md rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col justify-between gap-5 group">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-1 text-amber-400 text-sm">
                            ★★★★★
                        </div>
                        <span class="text-[11px] text-slate-400 font-medium">5 days ago</span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-text-body leading-relaxed font-normal">
                        "Responsible recycling was our top criterion. Unlike local kabadiwallas who shatter tubes and vent toxic freon into city gutters, sellorax provided a digitized CPCB Green EPR certificate. Polite technicians and zero fuss."
                    </p>
                </div>
                <div class="flex items-center gap-3 pt-3 border-t border-slate-100/80">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-amber-500 to-orange-400 text-white font-headline font-bold text-sm flex items-center justify-center shadow-xs">
                        AS
                    </div>
                    <div>
                        <div class="font-headline font-bold text-xs sm:text-sm text-on-surface flex items-center gap-1.5">
                            <span>Dr. Arunachalam S.</span>
                            <span class="material-symbols-outlined text-primary text-[15px] fill-1">check_circle</span>
                        </div>
                        <span class="text-[11px] text-slate-text-subtle">Adyar, Chennai • Sold HVAC Scrap</span>
                    </div>
                </div>
            </div>

            <!-- Review 4 -->
            <div class="bg-surface-container-lowest/80 backdrop-blur-md rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col justify-between gap-5 group">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-1 text-amber-400 text-sm">
                            ★★★★★
                        </div>
                        <span class="text-[11px] text-slate-400 font-medium">1 week ago</span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-text-body leading-relaxed font-normal">
                        "Had a cracked 55-inch Sony LED screen and a dead top-load washing machine. Booked online, got an upfront valuation quotation, and the team uninstalled everything with proper tools. Highly recommended in T. Nagar!"
                    </p>
                </div>
                <div class="flex items-center gap-3 pt-3 border-t border-slate-100/80">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-purple-500 to-pink-400 text-white font-headline font-bold text-sm flex items-center justify-center shadow-xs">
                        DR
                    </div>
                    <div>
                        <div class="font-headline font-bold text-xs sm:text-sm text-on-surface flex items-center gap-1.5">
                            <span>Divya & Raghavan</span>
                            <span class="material-symbols-outlined text-primary text-[15px] fill-1">check_circle</span>
                        </div>
                        <span class="text-[11px] text-slate-text-subtle">T. Nagar, Chennai • Sold TV & Washing Machine</span>
                    </div>
                </div>
            </div>

            <!-- Review 5 -->
            <div class="bg-surface-container-lowest/80 backdrop-blur-md rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col justify-between gap-5 group">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-1 text-amber-400 text-sm">
                            ★★★★★
                        </div>
                        <span class="text-[11px] text-slate-400 font-medium">2 weeks ago</span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-text-body leading-relaxed font-normal">
                        "Booked an AC diagnostic visit. The serviceman arrived in 35 minutes along OMR, replaced the blower capacitor with a genuine part, and adjusted the ₹199 diagnostic fee into the final bill. Total transparency!"
                    </p>
                </div>
                <div class="flex items-center gap-3 pt-3 border-t border-slate-100/80">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-cyan-500 to-blue-500 text-white font-headline font-bold text-sm flex items-center justify-center shadow-xs">
                        MF
                    </div>
                    <div>
                        <div class="font-headline font-bold text-xs sm:text-sm text-on-surface flex items-center gap-1.5">
                            <span>Mohamed Faizal</span>
                            <span class="material-symbols-outlined text-primary text-[15px] fill-1">check_circle</span>
                        </div>
                        <span class="text-[11px] text-slate-text-subtle">OMR Thoraipakkam, Chennai • Service Request</span>
                    </div>
                </div>
            </div>

            <!-- Review 6 -->
            <div class="bg-surface-container-lowest/80 backdrop-blur-md rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col justify-between gap-5 group">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-1 text-amber-400 text-sm">
                            ★★★★★
                        </div>
                        <span class="text-[11px] text-slate-400 font-medium">2 weeks ago</span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-text-body leading-relaxed font-normal">
                        "Super clean user experience. No shady calls or endless haggling. You enter appliance parameters, see exact weight pricing, and their staff in uniform safely clears the appliance. What they quote is what they pay!"
                    </p>
                </div>
                <div class="flex items-center gap-3 pt-3 border-t border-slate-100/80">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-rose-500 to-red-400 text-white font-headline font-bold text-sm flex items-center justify-center shadow-xs">
                        AS
                    </div>
                    <div>
                        <div class="font-headline font-bold text-xs sm:text-sm text-on-surface flex items-center gap-1.5">
                            <span>Ananya Sundaram</span>
                            <span class="material-symbols-outlined text-primary text-[15px] fill-1">check_circle</span>
                        </div>
                        <span class="text-[11px] text-slate-text-subtle">Besant Nagar, Chennai • Sold Microwave & AC</span>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- Interactive Quick Valuation Drawer Modal (for Home Page) -->
<div id="homeValuationModal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm hidden items-center justify-center p-4 transition-all">
    <div class="bg-surface-container-lowest rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden border border-slate-100">
        <div class="p-6 bg-brand-green-surface flex items-center justify-between border-b border-brand-green-surface">
            <div>
                <span class="text-[11px] font-bold text-primary uppercase font-headline">Instant Doorstep Valuation</span>
                <h3 id="homeModalTitle" class="font-headline font-extrabold text-lg text-on-surface">Window Air Conditioner</h3>
            </div>
            <button onclick="closeHomeModal()" class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-slate-600 hover:bg-slate-100">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>
        <div class="p-6 space-y-4">
            <div>
                <label class="block text-xs font-semibold text-on-surface mb-1.5">Select Appliance Condition</label>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" class="p-3 rounded-xl bg-brand-green-surface text-primary font-headline text-xs font-bold text-center border border-primary/20">
                        Working Condition
                    </button>
                    <button type="button" class="p-3 rounded-xl bg-surface-container-low text-on-surface font-headline text-xs font-bold text-center hover:bg-surface-container">
                        Scrap / Non-Working
                    </button>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-on-surface mb-1.5">Pickup Pincode (Chennai)</label>
                <input type="text" value="600028" class="w-full bg-surface-container-low rounded-xl px-4 py-2.5 text-xs font-semibold text-on-surface border border-slate-200 focus:outline-none" />
            </div>
            <div class="bg-surface-container-low rounded-2xl p-4 flex items-center justify-between border border-slate-200/60">
                <div>
                    <p class="text-xs text-slate-text-subtle font-medium">Estimated Doorstep Offer</p>
                    <p id="homeModalPrice" class="font-headline text-2xl font-extrabold text-primary">₹6,500</p>
                </div>
                <span class="material-symbols-outlined text-primary text-[32px]">price_check</span>
            </div>
            <button onclick="guardAction(() => alert('Doorstep pickup scheduled in Chennai! Our technician will call you 30 mins prior to arrival.'))" class="w-full bg-primary hover:bg-brand-green-deep text-white py-3.5 rounded-2xl font-headline font-bold text-sm transition-all shadow-md active:scale-95">
                Book Instant Doorstep Inspection
            </button>
            <p class="text-[11px] text-slate-text-subtle text-center">Zero cancellation charges • No deduction at pickup</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openHomeValuationModal(title, price) {
        document.getElementById('homeModalTitle').textContent = title;
        document.getElementById('homeModalPrice').textContent = '₹' + price;
        document.getElementById('homeValuationModal').classList.remove('hidden');
        document.getElementById('homeValuationModal').classList.add('flex');
    }

    function closeHomeModal() {
        document.getElementById('homeValuationModal').classList.add('hidden');
        document.getElementById('homeValuationModal').classList.remove('flex');
    }

    function searchAppliance() {
        const query = document.getElementById('homeApplianceSearch').value.trim();
        if (query) {
            window.location.href = "{{ route('sell-scrap') }}?search=" + encodeURIComponent(query);
        } else {
            window.location.href = "{{ route('sell-scrap') }}";
        }
    }

    async function homeBuyAction(productId, title, isBuyNow, productType = 'second_hand') {
        if (typeof requireAuth === 'function' && !requireAuth()) {
            return;
        }
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const payload = {
            product_type: productType,
            quantity: 1
        };
        if (productType === 'clearance') {
            payload.clearance_product_id = productId;
        } else {
            payload.second_hand_product_id = productId;
        }
        try {
            const res = await fetch('{{ route("cart.add") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (data && data.success) {
                if (typeof refreshGlobalCartBadge === 'function') {
                    refreshGlobalCartBadge(data.cart_count);
                }
                if (isBuyNow) {
                    window.location.href = '{{ route("cart") }}';
                } else if (typeof showSelloraxToast === 'function') {
                    showSelloraxToast(title + ' added to cart!', 'success');
                }
            } else if (typeof showSelloraxToast === 'function') {
                showSelloraxToast(data?.message || 'Could not add item to cart.', 'error');
            }
        } catch (err) {
            if (typeof showSelloraxToast === 'function') {
                showSelloraxToast('Network error adding to cart.', 'error');
            }
        }
    }

    // Subtle Apple-inspired 3D pointer-tilt for fine-pointer devices (respects reduced motion)
    (function init3DTilt() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        if (!window.matchMedia('(pointer: fine)').matches) return;

        document.querySelectorAll('.tilt-3d').forEach(card => {
            card.addEventListener('pointermove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const px = (x / rect.width) * 100;
                const py = (y / rect.height) * 100;
                const rotateY = ((x / rect.width) - 0.5) * 7;
                const rotateX = ((y / rect.height) - 0.5) * -7;
                card.style.setProperty('--mx', px + '%');
                card.style.setProperty('--my', py + '%');
                card.style.transform = `rotateX(${rotateX.toFixed(2)}deg) rotateY(${rotateY.toFixed(2)}deg) translateY(-4px)`;
            });

            card.addEventListener('pointerleave', () => {
                card.style.transform = '';
            });
        });
    })();
</script>
@endpush
