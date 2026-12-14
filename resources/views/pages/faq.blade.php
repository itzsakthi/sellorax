@extends('layouts.app')

@section('title', 'Frequently Asked Questions (FAQ) - sellorax')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
    <div class="text-center space-y-2">
        <span class="text-xs font-bold font-headline uppercase tracking-wider text-primary">Got Questions?</span>
        <h1 class="font-headline text-3xl sm:text-4xl font-extrabold text-on-surface">Frequently Asked Questions</h1>
        <p class="text-xs sm:text-sm text-slate-text-body">Clear answers about doorstep valuations, payouts, and refurbished warranties in Chennai.</p>
    </div>

    <!-- Category Tabs -->
    <div class="flex items-center justify-center gap-2 flex-wrap pb-4">
        <a href="#valuation" class="px-3.5 py-1.5 rounded-full bg-brand-green-surface text-primary text-xs font-bold font-headline">Valuation & Pricing</a>
        <a href="#pickup" class="px-3.5 py-1.5 rounded-full bg-surface-container-low hover:bg-surface-container text-slate-700 text-xs font-semibold font-headline">Doorstep Pickup</a>
        <a href="#payout" class="px-3.5 py-1.5 rounded-full bg-surface-container-low hover:bg-surface-container text-slate-700 text-xs font-semibold font-headline">Payment & UPI</a>
        <a href="#refurbished" class="px-3.5 py-1.5 rounded-full bg-surface-container-low hover:bg-surface-container text-slate-700 text-xs font-semibold font-headline">Refurbished Guarantee</a>
        <a href="#corporate" class="px-3.5 py-1.5 rounded-full bg-surface-container-low hover:bg-surface-container text-slate-700 text-xs font-semibold font-headline">Corporate & Bulk</a>
    </div>

    <!-- FAQs Accordion Groups -->
    <div class="space-y-6">
        <!-- Section 1 -->
        <div id="valuation" class="space-y-3">
            <h2 class="font-headline font-bold text-lg text-on-surface flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[22px]">price_check</span>
                <span>Appliance Valuation & Pricing</span>
            </h2>
            
            <details class="group bg-surface-container-lowest p-5 rounded-2xl border border-slate-100 shadow-xs cursor-pointer" open>
                <summary class="font-headline font-bold text-sm text-on-surface flex items-center justify-between list-none">
                    <span>How does sellorax calculate the exact scrap value for appliances?</span>
                    <span class="material-symbols-outlined text-primary group-open:rotate-180 transition-transform">expand_more</span>
                </summary>
                <p class="text-xs text-slate-text-body mt-3 leading-relaxed">
                    Our pricing algorithm evaluates the current Indian metal exchange index (LME/MCX for pure copper coils, aluminium, and motor iron) plus operational reuse value. If the compressor or display panel works, you get a higher functional bonus.
                </p>
            </details>

            <details class="group bg-surface-container-lowest p-5 rounded-2xl border border-slate-100 shadow-xs cursor-pointer">
                <summary class="font-headline font-bold text-sm text-on-surface flex items-center justify-between list-none">
                    <span>What if my television screen is physically cracked or not turning on?</span>
                    <span class="material-symbols-outlined text-primary group-open:rotate-180 transition-transform">expand_more</span>
                </summary>
                <p class="text-xs text-slate-text-body mt-3 leading-relaxed">
                    We accept non-working, dead, and cracked screen TVs! While the functional panel bonus will be deducted, we still pay full fair market scrap value for the internal copper wiring, power supply boards, and chassis plastics.
                </p>
            </details>
        </div>

        <!-- Section 2 -->
        <div id="pickup" class="space-y-3 pt-4">
            <h2 class="font-headline font-bold text-lg text-on-surface flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[22px]">local_shipping</span>
                <span>Doorstep Pickup Process in Chennai</span>
            </h2>
            
            <details class="group bg-surface-container-lowest p-5 rounded-2xl border border-slate-100 shadow-xs cursor-pointer">
                <summary class="font-headline font-bold text-sm text-on-surface flex items-center justify-between list-none">
                    <span>Who uninstalls the heavy Split AC or wall-mounted TV?</span>
                    <span class="material-symbols-outlined text-primary group-open:rotate-180 transition-transform">expand_more</span>
                </summary>
                <p class="text-xs text-slate-text-body mt-3 leading-relaxed">
                    Our Chennai logistics technicians come fully equipped with ladders, vacuum pumps for freon recovery, and tools to safely unmount and uncouple the indoor & outdoor units without damaging your walls. Uninstallation is 100% complimentary!
                </p>
            </details>

            <details class="group bg-surface-container-lowest p-5 rounded-2xl border border-slate-100 shadow-xs cursor-pointer">
                <summary class="font-headline font-bold text-sm text-on-surface flex items-center justify-between list-none">
                    <span>Are there any doorstep pickup or transit charges?</span>
                    <span class="material-symbols-outlined text-primary group-open:rotate-180 transition-transform">expand_more</span>
                </summary>
                <p class="text-xs text-slate-text-body mt-3 leading-relaxed">
                    Absolutely zero! Doorstep inspection, weighing on certified digital hanging scales, and vehicle transportation are completely free across all Chennai pincodes.
                </p>
            </details>
        </div>

        <!-- Section 3 -->
        <div id="payout" class="space-y-3 pt-4">
            <h2 class="font-headline font-bold text-lg text-on-surface flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[22px]">payments</span>
                <span>Payment & Instant Bank Transfers</span>
            </h2>
            
            <details class="group bg-surface-container-lowest p-5 rounded-2xl border border-slate-100 shadow-xs cursor-pointer">
                <summary class="font-headline font-bold text-sm text-on-surface flex items-center justify-between list-none">
                    <span>When do I receive my payment?</span>
                    <span class="material-symbols-outlined text-primary group-open:rotate-180 transition-transform">expand_more</span>
                </summary>
                <p class="text-xs text-slate-text-body mt-3 leading-relaxed">
                    Payment is made right at your doorstep before the appliance is loaded into our vehicle. You will receive an instant UPI notification (GPay, PhonePe, Paytm) or direct IMPS confirmation code.
                </p>
            </details>
        </div>

        <!-- Section 4 -->
        <div id="refurbished" class="space-y-3 pt-4">
            <h2 class="font-headline font-bold text-lg text-on-surface flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[22px]">verified_user</span>
                <span>Refurbished Product Warranty & Replacement</span>
            </h2>
            
            <details class="group bg-surface-container-lowest p-5 rounded-2xl border border-slate-100 shadow-xs cursor-pointer">
                <summary class="font-headline font-bold text-sm text-on-surface flex items-center justify-between list-none">
                    <span>What is covered under the 6 months standard warranty?</span>
                    <span class="material-symbols-outlined text-primary group-open:rotate-180 transition-transform">expand_more</span>
                </summary>
                <p class="text-xs text-slate-text-body mt-3 leading-relaxed">
                    All major operational parts including AC compressors, PCB motherboards, refrigerator cooling systems, and TV display drivers are 100% covered. In case of any snag, our technician visits your home within 24 hours in Chennai for free repair or unit replacement.
                </p>
            </details>
        </div>
    </div>
</div>
@endsection
