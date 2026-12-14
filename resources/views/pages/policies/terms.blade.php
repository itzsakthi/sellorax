@extends('layouts.app')

@section('title', 'Terms of Service - sellorax')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div class="border-b border-slate-100 pb-4">
        <span class="text-xs font-bold font-headline uppercase tracking-wider text-primary">Legal Terms</span>
        <h1 class="font-headline text-3xl font-extrabold text-on-surface mt-1">Terms of Service</h1>
        <p class="text-xs text-slate-text-subtle">Last Updated: January 2025 • Governing Territory: Chennai, Tamil Nadu, India</p>
    </div>

    <div class="prose prose-sm max-w-none space-y-6 text-xs sm:text-sm text-slate-text-body leading-relaxed">
        <section class="space-y-2">
            <h2 class="font-headline font-bold text-base text-on-surface">1. Introduction & Acceptance</h2>
            <p>
                Welcome to sellorax. By accessing our website, booking doorstep scrap valuations, or purchasing certified refurbished appliances, you agree to comply with and be bound by the following terms.
            </p>
        </section>

        <section class="space-y-2">
            <h2 class="font-headline font-bold text-base text-on-surface">2. Chennai Service Territory & Operational Scope</h2>
            <p>
                As of current operational phase, all physical doorstep valuations, uninstallation logistics, spot cash/UPI payouts, and refurbished appliance deliveries are strictly restricted to verified postal codes within the Chennai Metropolitan Area (pincodes 600001 through 600130). Users accessing the platform from outside Chennai may freely browse catalog rates but are not eligible for doorstep transactions until official city expansion.
            </p>
        </section>

        <section class="space-y-2">
            <h2 class="font-headline font-bold text-base text-on-surface">3. Scrap Valuation, Accuracy & Doorstep Handover</h2>
            <p>
                Online quotes generated via our automated calculator are based on the parameters (tonnage, brand, operational status, coil type) entered by the user. Our verified field technician will verify these attributes on-site using calibrated hanging scales. If the device conforms to the entered specifications, sellorax guarantees 100% price honor with zero doorstep renegotiations.
            </p>
        </section>

        <section class="space-y-2">
            <h2 class="font-headline font-bold text-base text-on-surface">4. Title & Transfer of Ownership</h2>
            <p>
                Upon mutual acceptance of the valuation and disbursement of the payment via UPI or IMPS, ownership of the appliance immediately passes to sellorax for circular e-waste recycling or authorized refurbishment under Central Pollution Control Board (CPCB) rules.
            </p>
        </section>
    </div>
</div>
@endsection
