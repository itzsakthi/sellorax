@extends('layouts.app')

@section('title', 'Privacy Policy - sellorax')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div class="border-b border-slate-100 pb-4">
        <span class="text-xs font-bold font-headline uppercase tracking-wider text-primary">Data Protection</span>
        <h1 class="font-headline text-3xl font-extrabold text-on-surface mt-1">Privacy Policy</h1>
        <p class="text-xs text-slate-text-subtle">Last Updated: January 2025 • Compliant with Digital Personal Data Protection (DPDP) Act</p>
    </div>

    <div class="space-y-6 text-xs sm:text-sm text-slate-text-body leading-relaxed">
        <section class="space-y-2">
            <h2 class="font-headline font-bold text-base text-on-surface">1. Information We Collect</h2>
            <p>
                We collect your mobile phone number for OTP authentication, name, delivery/pickup address, and geolocation/pincode to confirm service availability within Chennai. We do not sell or monetize personal customer details.
            </p>
        </section>

        <section class="space-y-2">
            <h2 class="font-headline font-bold text-base text-on-surface">2. 100% Data Destruction on Traded Devices</h2>
            <p>
                For laptops, smart TVs, and micro-controller appliances, all stored credentials, cache, and hard drive storage media undergo DoD / NIST 800-88 compliant physical degaussing and certified shredding at our recycling facility, ensuring complete elimination of personal customer data.
            </p>
        </section>

        <section class="space-y-2">
            <h2 class="font-headline font-bold text-base text-on-surface">3. Location Information & Cookies</h2>
            <p>
                Browser geolocation coordinates and entered postal codes are solely utilized to identify whether the user is located within our Chennai operational zone or in browsing mode.
            </p>
        </section>
    </div>
</div>
@endsection
