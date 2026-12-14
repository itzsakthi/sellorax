@extends('layouts.app')

@section('title', 'Contact Us - sellorax Chennai Support Desk')

@php
    $rawPhone = env('SUPPORT_PHONE', '9876543210');
    $digitsOnly = preg_replace('/[^0-9]/', '', (string)$rawPhone);
    if (strlen($digitsOnly) === 10) {
        $waPhone = '91' . $digitsOnly;
        $displayPhone = '+91 ' . substr($digitsOnly, 0, 5) . ' ' . substr($digitsOnly, 5);
    } elseif (strlen($digitsOnly) === 12 && str_starts_with($digitsOnly, '91')) {
        $waPhone = $digitsOnly;
        $displayPhone = '+91 ' . substr($digitsOnly, 2, 5) . ' ' . substr($digitsOnly, 7);
    } else {
        $waPhone = $digitsOnly ?: '919876543210';
        $displayPhone = $rawPhone;
    }
@endphp

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center max-w-2xl mx-auto space-y-3 mb-12">
        <span class="text-xs font-bold font-headline uppercase tracking-wider text-primary">Customer Care & Operations</span>
        <h1 class="font-headline text-3xl sm:text-4xl font-extrabold text-on-surface">We are Here to Help in Chennai</h1>
        <p class="text-xs sm:text-sm text-slate-text-body">
            Have questions regarding your doorstep scrap valuation, refurbished electronics order, or corporate e-waste recycling? Reach our certified desk.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Contact Information Cards (5 cols) -->
        <div class="lg:col-span-5 space-y-4">
            <div class="bg-surface-container-lowest p-6 rounded-3xl border border-slate-100 shadow-sm space-y-4">
                <h3 class="font-headline font-bold text-base text-on-surface">Direct Helplines</h3>
                
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-2xl bg-brand-green-surface text-primary flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-[20px]">call</span>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-on-surface">Direct Phone Support</div>
                        <a href="tel:{{ $waPhone }}" class="text-sm font-headline font-bold text-primary hover:underline">{{ $displayPhone }}</a>
                        <div class="text-[11px] text-slate-text-subtle">{{ env('SUPPORT_HOURS', 'Mon - Sun: 10:00 AM - 7:00 PM (All 7 Days Open)') }}</div>
                    </div>
                </div>

                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-2xl bg-brand-green-surface text-primary flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-[20px]">chat</span>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-on-surface">WhatsApp Support Desk</div>
                        <a href="https://wa.me/{{ $waPhone }}?text=Hello%20Sellorax%20Support" target="_blank" rel="noopener noreferrer" class="text-sm font-headline font-bold text-primary hover:underline">{{ $displayPhone }}</a>
                        <div class="text-[11px] text-slate-text-subtle">Instant photo valuation & doorstep booking</div>
                    </div>
                </div>

                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-2xl bg-brand-green-surface text-primary flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-[20px]">mail</span>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-on-surface">Official Email</div>
                        <a href="mailto:{{ env('SUPPORT_EMAIL', 'admin.sellorax@gmail.com') }}" class="text-sm font-headline font-bold text-primary hover:underline">{{ env('SUPPORT_EMAIL', 'admin.sellorax@gmail.com') }}</a>
                        <div class="text-[11px] text-slate-text-subtle">Typically answered within 2 business hours</div>
                    </div>
                </div>
            </div>

            <!-- Chennai Regional Hub Card -->
            <div class="bg-surface-container-low p-6 rounded-3xl border border-slate-200/60 space-y-3">
                <div class="flex items-center gap-2 text-primary font-bold text-xs uppercase tracking-wider font-headline">
                    <span class="material-symbols-outlined text-[18px]">location_on</span>
                    <span>Chennai Logistics & Refurbishment Center</span>
                </div>
                <p class="text-xs text-slate-text-body leading-relaxed">
                    {{ env('SUPPORT_ADDRESS', 'No. 42, Mount Road, Anna Salai, Little Mount, Guindy, Chennai, Tamil Nadu 600032') }}
                </p>
                <div class="text-[11px] text-slate-text-subtle">
                    Open {{ env('SUPPORT_HOURS', 'Mon - Sun: 10:00 AM - 7:00 PM (All 7 Days Open)') }} for inspections & support.
                </div>
            </div>
        </div>

        <!-- Contact Form (7 cols) -->
        <div class="lg:col-span-7 bg-surface-container-lowest p-6 sm:p-8 rounded-3xl border border-slate-100 shadow-sm space-y-5">
            <h3 class="font-headline font-bold text-lg text-on-surface">Send Us a Message</h3>
            <form onsubmit="event.preventDefault(); alert('Thank you! Your message has been sent to our Chennai support desk.');" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-on-surface mb-1">Your Full Name</label>
                        <input type="text" required placeholder="e.g. Ramesh Kumar" class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border border-slate-200 text-xs text-on-surface focus:outline-none focus:bg-white" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-on-surface mb-1">Phone Number</label>
                        <input type="tel" required placeholder="10-digit mobile number" class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border border-slate-200 text-xs text-on-surface focus:outline-none focus:bg-white" />
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-on-surface mb-1">Inquiry Purpose</label>
                    <select class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border border-slate-200 text-xs text-on-surface focus:outline-none focus:bg-white">
                        <option>Sell Scrap Appliance Question</option>
                        <option>Refurbished Order Tracking</option>
                        <option>Warranty or Service Request Inquiry</option>
                        <option>Corporate Bulk E-waste Inquiry</option>
                        <option>Feedback / Partnership</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-on-surface mb-1">Your Message / Query Details</label>
                    <textarea rows="4" required placeholder="How can our Chennai team assist you today?" class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border border-slate-200 text-xs text-on-surface focus:outline-none focus:bg-white"></textarea>
                </div>

                <button type="submit" class="w-full py-3.5 rounded-2xl bg-primary text-white font-headline font-bold text-xs hover:bg-brand-green-deep transition-all shadow-md active:scale-95">
                    Submit Message to Customer Desk
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
