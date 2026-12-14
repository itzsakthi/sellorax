@extends('layouts.app')

@section('title', 'About Us - sellorax | Clean Circular Electronics')

@section('content')
<!-- Hero Section -->
<section class="w-full bg-gradient-to-b from-surface-container-low/70 via-surface to-surface py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-green-surface text-primary text-xs font-bold font-headline uppercase tracking-wider">
            <span class="material-symbols-outlined text-[16px]">eco</span>
            <span>Sustainable Circular Electronics</span>
        </div>
        <h1 class="font-headline text-4xl sm:text-5xl font-extrabold text-on-surface tracking-tight max-w-3xl mx-auto">
            Transforming How India Trades and Recycles Electronics
        </h1>
        <p class="text-sm sm:text-base text-slate-text-body max-w-2xl mx-auto leading-relaxed">
            sellorax is Chennai's premier electronic asset recovery and trade-in organization. We connect fair doorstep valuations with zero-landfill circular recycling.
        </p>
    </div>
</section>

<!-- Impact Metrics Bento -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <div class="bg-surface-container-lowest p-6 rounded-3xl border border-slate-100 shadow-sm text-center">
            <div class="font-headline text-3xl sm:text-4xl font-extrabold text-primary">4,00,000+</div>
            <div class="text-xs text-slate-text-subtle font-medium mt-1">Appliances Processed</div>
        </div>
        <div class="bg-surface-container-lowest p-6 rounded-3xl border border-slate-100 shadow-sm text-center">
            <div class="font-headline text-3xl sm:text-4xl font-extrabold text-primary">₹35 Cr+</div>
            <div class="text-xs text-slate-text-subtle font-medium mt-1">Direct Customer Payouts</div>
        </div>
        <div class="bg-surface-container-lowest p-6 rounded-3xl border border-slate-100 shadow-sm text-center">
            <div class="font-headline text-3xl sm:text-4xl font-extrabold text-primary">98.2%</div>
            <div class="text-xs text-slate-text-subtle font-medium mt-1">Material Recovery Rate</div>
        </div>
        <div class="bg-surface-container-lowest p-6 rounded-3xl border border-slate-100 shadow-sm text-center">
            <div class="font-headline text-3xl sm:text-4xl font-extrabold text-primary">12,500 MT</div>
            <div class="text-xs text-slate-text-subtle font-medium mt-1">E-Waste Diverted From Landfill</div>
        </div>
    </div>
</section>

<!-- Story & Facility Partnership -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="space-y-5">
            <span class="text-xs font-headline font-bold text-primary uppercase tracking-wider">Our Purpose</span>
            <h2 class="font-headline text-3xl font-extrabold text-on-surface">Built to Eliminate Informal Junkyard Hazards</h2>
            <p class="text-xs sm:text-sm text-slate-text-body leading-relaxed">
                Informal scrap collectors often dismantle air conditioners and refrigerators using open-air hammers and acid baths, releasing poisonous freon gases into city air and dumping toxic leaded sludge into municipal waters.
            </p>
            <p class="text-xs sm:text-sm text-slate-text-body leading-relaxed">
                At sellorax, every single item we collect in Chennai is transported directly to our state-of-the-art ISO 14001, R2:2013 certified facility. Rare earth elements, copper, and precious metals are recovered via clean metallurgy with zero toxic residue.
            </p>
            <div class="flex items-center gap-4 pt-2">
                <a href="{{ route('sell-scrap') }}" class="px-6 py-3.5 rounded-2xl bg-primary text-white font-headline font-bold text-xs hover:bg-brand-green-deep transition-all shadow-md">
                    Sell Scrap Appliance
                </a>
                <a href="{{ route('buy-product') }}" class="px-6 py-3.5 rounded-2xl bg-surface-container text-on-surface font-headline font-bold text-xs hover:bg-surface-container-high transition-colors">
                    Explore Refurbished Store
                </a>
            </div>
        </div>

        <div class="relative rounded-3xl overflow-hidden shadow-xl border border-slate-200 aspect-[4/3]">
            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDSeA8iOYD085rA7kZqnSjl8-BdEaaTQolePV9lSWSSlPRbGZBMl-6k7MOsy4jIvjVYRC87IRyoG-ESX7lsbOWwDShlvJ-DNOJkyIKlU4Fd3QbHY0XLrUscyokuZ2d-P0XaSnf4AqKVMqUPtDBFyBxPqmnOedMAPq7D4iZ5mpnS080AVn-l8nhqj2kZt2mj80xTQlpae8SIRo4YRjVrlLLILcSX5Hhhk_iK26vZI4Sj" alt="Clean Tech Facility" class="w-full h-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-transparent to-transparent flex flex-col justify-end p-6 text-white">
                <span class="font-headline font-bold text-lg">Clean Metallurgical Tech Hub</span>
                <span class="text-xs text-secondary-container">CPCB & MoEFCC Licensed Circular Operator</span>
            </div>
        </div>
    </div>
</section>
@endsection
