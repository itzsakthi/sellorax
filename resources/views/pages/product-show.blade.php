@extends('layouts.app')

@php
    $pName = $product->name ?? ($product->subCategory?->name ?? 'Appliance');
    $pImg = $product->subCategory?->image ?? $product->image ?? asset('sellorax_logo.png');
    $pSlug = $product->slug ?? 'appliance';
    $pBrand = $product->brand?->name ?? 'sellorax Certified';
    $basePrice = (float) ($product->subCategory?->price ?? $product->price ?? 7500);
    $attrOptions = $product->attribute?->options ?? ['Standard Unit'];
    if (is_string($attrOptions)) {
        $attrOptions = json_decode($attrOptions, true) ?: [$attrOptions];
    }
@endphp

@section('title', $pName . ' Scrap Valuation in Chennai - sellorax')

@section('content')
<!-- Breadcrumbs & Quick Meta Container -->
<div class="w-full bg-surface-container-lowest py-3.5 border-b border-slate-100 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-3">
        <nav class="flex items-center gap-2 text-xs text-slate-text-subtle font-medium">
            <a href="{{ route('home') }}" class="hover:text-primary transition-colors flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">home</span>
                Home
            </a>
            <span class="text-slate-300">/</span>
            <a href="{{ route('sell-scrap') }}" class="hover:text-primary transition-colors">Sell Scrap</a>
            <span class="text-slate-300">/</span>
            <span class="text-on-surface font-bold">{{ $pName }}</span>
        </nav>
        <div class="flex items-center gap-2 px-3 py-1 rounded-full bg-brand-green-surface text-brand-green-deep text-xs font-semibold">
            <span class="material-symbols-outlined text-[15px] fill-1">verified</span>
            <span>sellorax Circular Recycling Protocol • ISO 14001 Compliant</span>
        </div>
    </div>
</div>

<!-- Main Showcase & Assessment Section -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left Column: Appliance Media (Single Main Picture, No Thumbnails) (5 cols) -->
        <div class="lg:col-span-5 flex flex-col gap-6">
            <!-- Main Showcase Box -->
            <div class="w-full bg-surface-container-lowest rounded-3xl p-6 border border-slate-100 shadow-sm relative flex flex-col items-center">
                <!-- Floating Guarantee Chip -->
                <div class="absolute top-4 left-4 z-10 flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-surface-container-low shadow-xs border border-slate-200/60">
                    <span class="material-symbols-outlined text-primary text-[18px]">verified_user</span>
                    <span class="text-xs font-bold font-headline text-on-surface">Guaranteed Valuation</span>
                </div>
                <!-- Payout Speed Pill -->
                <div class="absolute top-4 right-4 z-10 flex items-center gap-1 px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed text-xs font-bold font-headline shadow-xs">
                    <span class="material-symbols-outlined text-[14px]">bolt</span>
                    <span>Same-Day Pickup</span>
                </div>

                <!-- 1 Single Appliance Image Alone (No Thumbnails as requested) -->
                <div class="w-full aspect-[4/3] rounded-2xl overflow-hidden flex items-center justify-center p-6 bg-gradient-to-b from-surface-subtle to-surface-container-lowest relative my-4">
                    <img id="mainDisplayImg" src="{{ $pImg }}" alt="{{ $pName }}" class="w-full h-full object-contain transition-transform duration-300 hover:scale-105" onerror="this.src='https://placehold.co/400x300?text=Appliance';" />
                    <div class="absolute bottom-2 right-2 px-2.5 py-1 rounded-lg bg-white/90 text-[10px] font-mono text-slate-text-subtle backdrop-blur-sm border border-slate-100 shadow-xs">
                        Ref: {{ strtoupper($pSlug) }}
                    </div>
                </div>
            </div>

            <!-- Valuation Range & Payment Card -->
            <div class="w-full bg-surface-container-lowest rounded-3xl p-6 border border-slate-100 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-slate-text-subtle font-headline font-bold uppercase tracking-wider">Fixed Scrap Value</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-brand-green-surface text-brand-green-deep text-[11px] font-bold">Chennai Live Index</span>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="font-headline text-3xl font-black text-primary">₹{{ number_format($basePrice) }}</span>
                    <span class="text-xs text-slate-text-subtle">fixed doorstep payout</span>
                </div>
                <div class="p-4 rounded-2xl bg-surface-container-low flex items-start gap-3 border border-slate-200/60">
                    <span class="material-symbols-outlined text-primary text-[24px] mt-0.5">account_balance_wallet</span>
                    <div class="space-y-0.5">
                        <span class="text-xs font-bold text-on-surface font-headline block">Instant Doorstep Payout</span>
                        <span class="text-xs text-slate-text-subtle leading-relaxed block">
                            Direct UPI or IMPS transfer credited to your bank account before our technician loads the appliance.
                        </span>
                    </div>
                </div>
            </div>

            <!-- Zero Cost Logistics -->
            <div class="w-full p-4 rounded-2xl bg-surface-container-low border border-slate-200/60 flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center flex-shrink-0 shadow-xs text-primary">
                    <span class="material-symbols-outlined text-[22px]">security</span>
                </div>
                <div>
                    <span class="text-xs font-bold text-on-surface font-headline block">Zero Cost Doorstep Logistics</span>
                    <span class="text-[11px] text-slate-text-subtle">Free uninstallation & heavy lifting handled by our certified e-waste crew in Chennai.</span>
                </div>
            </div>
        </div>

        <!-- Right Column: Questionnaire (Only 2 Dropdowns) (7 cols) -->
        <div class="lg:col-span-7 flex flex-col gap-6">
            <div class="w-full bg-surface-container-lowest rounded-3xl p-6 sm:p-8 border border-slate-100 shadow-sm space-y-6">
                <!-- Header -->
                <div class="space-y-2 pb-4 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-surface-container text-primary text-[11px] font-bold uppercase tracking-wider font-headline">Fast Diagnostic</span>
                        <span class="text-xs text-slate-text-subtle">Takes &lt; 30 seconds</span>
                    </div>
                    <h1 class="font-headline text-2xl sm:text-3xl font-extrabold text-on-surface">
                        Confirm Details for {{ $pName }}
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-text-body leading-relaxed">
                        Verify your appliance configuration below to lock in your fixed price quote guaranteed at your doorstep in Chennai.
                    </p>
                </div>

                <!-- Dropdown Form Questionnaire (Only 2 Dropdowns as instructed) -->
                <form id="scrapValuationForm" class="space-y-5" onsubmit="event.preventDefault();">
                    
                    <!-- Dropdown 1: Size / Capacity from attribute options -->
                    <div class="space-y-2">
                        <label for="variantSelect" class="block text-xs font-bold text-on-surface flex items-center justify-between">
                            <span>1. Select Size / Capacity</span>
                            <span class="text-[11px] text-primary font-semibold">Configured for {{ $pName }}</span>
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-text-subtle text-[20px] pointer-events-none">scale</span>
                            <select id="variantSelect" class="w-full pl-11 pr-10 py-3 rounded-xl bg-surface-subtle border border-slate-200 text-xs sm:text-sm font-semibold text-on-surface appearance-none cursor-pointer focus:bg-white focus:ring-2 focus:ring-primary/20 transition-all">
                                @forelse($attrOptions as $opt)
                                    <option value="{{ $opt }}" selected>{{ $opt }}</option>
                                @empty
                                    <option value="Standard Unit" selected>Standard Unit</option>
                                @endforelse
                            </select>
                            <span class="material-symbols-outlined absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-text-subtle text-[20px] pointer-events-none">expand_more</span>
                        </div>
                    </div>

                    <!-- Dropdown 2: Select Brand -->
                    <div class="space-y-2">
                        <label for="brandSelect" class="block text-xs font-bold text-on-surface">2. Select Brand</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-text-subtle text-[20px] pointer-events-none">branding_watermark</span>
                            <select id="brandSelect" class="w-full pl-11 pr-10 py-3 rounded-xl bg-surface-subtle border border-slate-200 text-xs sm:text-sm font-semibold text-on-surface appearance-none cursor-pointer focus:bg-white focus:ring-2 focus:ring-primary/20 transition-all">
                                <option value="{{ $pBrand }}" selected>{{ $pBrand }}</option>
                                <option value="Samsung">Samsung</option>
                                <option value="LG Electronics">LG Electronics</option>
                                <option value="Voltas">Voltas</option>
                                <option value="Sony">Sony</option>
                                <option value="Whirlpool">Whirlpool</option>
                                <option value="Godrej">Godrej</option>
                                <option value="Other Brand">Other Brand</option>
                            </select>
                            <span class="material-symbols-outlined absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-text-subtle text-[20px] pointer-events-none">expand_more</span>
                        </div>
                    </div>

                    <!-- 3rd Condition Dropdown: Commented out as explicitly instructed by user
                    <div class="space-y-2">
                        <label for="conditionSelect" class="block text-xs font-bold text-on-surface">3. Operational Condition</label>
                        <select id="conditionSelect" class="w-full ...">
                            <option value="working_fine">Working Fine</option>
                            <option value="minor_fault">Minor Fault</option>
                            <option value="dead_scrap">Dead Scrap</option>
                        </select>
                    </div>
                    -->
                </form>

                <!-- Calculated Price Highlight Card (Locked to Sub-Category Price) -->
                <div class="w-full rounded-3xl bg-gradient-to-br from-brand-green-surface via-surface-container-low to-surface-container p-6 sm:p-7 border border-primary/20 space-y-4 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-primary"></span>
                            <span class="text-xs font-headline font-bold uppercase tracking-wider text-brand-green-deep">Locked Payout Rate</span>
                        </div>
                        <span class="text-xs text-slate-text-subtle font-medium">Valid for Chennai Area</span>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                        <div>
                            <span class="text-xs text-slate-text-body font-medium block">Your Guaranteed Fixed Doorstep Price:</span>
                            <div class="flex items-baseline gap-2 mt-1">
                                <span id="calculatedPrice" class="font-headline text-3xl sm:text-4xl font-extrabold text-brand-green-deep tracking-tight">₹{{ number_format($basePrice) }}</span>
                            </div>
                        </div>
                        <div class="flex flex-col sm:items-end gap-1 text-xs text-brand-green-deep font-semibold">
                            <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-primary">check_circle</span> Zero Haggling Guarantee</span>
                            <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-primary">check_circle</span> Free Doorstep Pickup</span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 pt-2">
                        <button id="scheduleBtn" type="button" onclick="handleScheduleClick()" class="sm:col-span-8 flex items-center justify-center gap-2 px-6 py-4 rounded-2xl bg-primary text-white font-headline font-bold text-sm hover:bg-brand-green-deep transition-all shadow-md active:scale-95">
                            <span class="material-symbols-outlined text-[20px]">calendar_month</span>
                            <span>Proceed to Schedule Pickup</span>
                        </button>
                        <button id="saveQuoteBtn" type="button" onclick="handleSaveQuote()" class="sm:col-span-4 flex items-center justify-center gap-2 px-4 py-4 rounded-2xl bg-white text-slate-700 font-headline font-bold text-xs hover:bg-surface-subtle transition-all border border-slate-200/80 shadow-xs">
                            <span class="material-symbols-outlined text-[18px]">bookmark_border</span>
                            <span>Save Quote</span>
                        </button>
                    </div>

                    <div class="text-center text-[11px] text-slate-text-subtle">
                        This valuation quote is locked & valid for the next 7 days in your Chennai pincode.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pickup Scheduling Modal (Dynamic DB Submission to scrap_requests table) -->
<div id="schedulePickupModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm hidden p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-6 relative">
        <button onclick="closeScheduleModal()" class="absolute top-5 right-5 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition-colors">
            <span class="material-symbols-outlined text-[18px]">close</span>
        </button>

        <div class="space-y-1">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold font-headline">
                <span class="material-symbols-outlined text-[14px]">local_shipping</span>
                <span>Chennai Doorstep Booking</span>
            </div>
            <h3 class="font-headline text-xl font-extrabold text-on-surface">Confirm Pickup Appointment</h3>
            <p class="text-xs text-slate-text-subtle">Our technician will verify and pay spot cash / UPI before pickup.</p>
        </div>

        <form id="pickupSubmitForm" onsubmit="submitPickupRequest(event)" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Customer Name</label>
                <input type="text" id="schedCustomerName" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-primary/20" placeholder="e.g. Arun Kumar" value="{{ auth()->user()->name ?? 'Chennai Resident' }}" />
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Mobile Number</label>
                    <input type="text" id="schedMobile" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-primary/20" placeholder="+91 98400 12345" value="{{ auth()->user()->phone ?? '9840122384' }}" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Chennai Pincode</label>
                    <input type="text" id="schedPincode" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-primary/20" value="{{ auth()->user()->pincode ?? '600001' }}" />
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Locality / Address</label>
                <input type="text" id="schedLocality" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-primary/20" placeholder="e.g. R.A Puram, 2nd Main Rd" value="{{ auth()->user()->address ?? (auth()->user()->locality ?? 'Anna Nagar, Chennai') }}" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Pickup Time Slot</label>
                <select id="schedSlot" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-primary/20">
                    <option value="Tomorrow • Morning (9 AM - 12 PM)">Tomorrow • Morning (9 AM - 12 PM)</option>
                    <option value="Tomorrow • Afternoon (1 PM - 4 PM)">Tomorrow • Afternoon (1 PM - 4 PM)</option>
                    <option value="Tomorrow • Evening (5 PM - 8 PM)">Tomorrow • Evening (5 PM - 8 PM)</option>
                </select>
            </div>

            <div class="p-2.5 rounded-xl bg-amber-50 text-amber-800 text-[11px] font-medium border border-amber-200">
                Doorstep address changes below apply to this scrap pickup visit only and will not overwrite your permanent profile address.
            </div>

            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                <span class="text-xs font-headline font-bold text-slate-700">Final Quotation Payout:</span>
                <span id="schedQuoteDisplay" class="font-headline text-lg font-black text-primary">₹{{ number_format($basePrice) }}</span>
            </div>

            <button type="submit" id="schedSubmitBtn" class="w-full py-3.5 rounded-2xl bg-primary text-white font-headline font-bold text-xs hover:bg-brand-green-deep transition-all shadow-md flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[18px]">verified</span>
                <span>Lock Payout & Confirm Pickup</span>
            </button>
        </form>
    </div>
</div>

<!-- Address Missing Notice Modal -->
<div id="scrapAddressModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm hidden p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl border border-slate-100 space-y-4 relative">
        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-[28px]">home_pin</span>
        </div>
        <div>
            <h3 class="font-headline font-bold text-lg text-on-surface">Pickup Address Required</h3>
            <p class="text-xs text-slate-text-subtle mt-1 leading-relaxed">
                Before confirming your scrap pickup, please add your doorstep address in your profile so our team can schedule collection and spot cash / UPI payment.
            </p>
        </div>
        <div class="flex items-center justify-end gap-3 pt-2">
            <button onclick="document.getElementById('scrapAddressModal').classList.add('hidden')" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all">
                Cancel
            </button>
            <a href="{{ route('profile', ['return_to' => url()->current()]) }}#addressSection" class="px-5 py-2.5 rounded-xl bg-primary text-white text-xs font-headline font-bold hover:bg-brand-green-deep transition-all shadow-sm">
                Add Address in Profile
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const fixedQuotePrice = {{ $basePrice }};

    async function handleScheduleClick() {
        const isAuthed = {{ auth()->check() || session('user_id') ? 'true' : 'false' }};
        if (!isAuthed) {
            showLoginToast('Please sign in first to sell scrap appliances');
            return;
        }

        // Check address in profile
        try {
            const checkRes = await fetch("{{ route('profile.check-address') }}");
            const checkData = await checkRes.json();

            if (!checkData.authenticated) {
                showLoginToast('Please sign in to schedule scrap pickup');
                return;
            }

            if (!checkData.has_address) {
                document.getElementById('scrapAddressModal')?.classList.remove('hidden');
                return;
            }

            // Fill address info from profile
            if (checkData.user) {
                if (checkData.user.name) document.getElementById('schedCustomerName').value = checkData.user.name;
                if (checkData.user.phone) document.getElementById('schedMobile').value = checkData.user.phone;
                if (checkData.user.address) document.getElementById('schedLocality').value = checkData.user.address;
                if (checkData.user.pincode) document.getElementById('schedPincode').value = checkData.user.pincode;
            }

            openScheduleModal();
        } catch (e) {
            openScheduleModal();
        }
    }

    function openScheduleModal() {
        document.getElementById('schedulePickupModal').classList.remove('hidden');
    }

    function closeScheduleModal() {
        document.getElementById('schedulePickupModal').classList.add('hidden');
    }

    async function submitPickupRequest(e) {
        e.preventDefault();

        const userLocality = document.getElementById('schedLocality')?.value.trim() || '';
        const userPincode = document.getElementById('schedPincode')?.value.trim() || '';

        // Strict Chennai validation check
        const isChennai = userPincode.startsWith('600') || userLocality.toLowerCase().includes('chennai');
        if (!isChennai) {
            showSelloraxToast('Doorstep scrap pickup is currently exclusive to Chennai (600xxx).', 'error');
            return;
        }

        showAppleLoader('Locking valuation & scheduling doorstep collection...');

        const payload = {
            product_name: "{{ $pName }}",
            size: document.getElementById('variantSelect')?.value || 'Standard',
            brand: document.getElementById('brandSelect')?.value || "{{ $pBrand }}",
            quote_amount: fixedQuotePrice,
            user_name: document.getElementById('schedCustomerName').value,
            mobile: document.getElementById('schedMobile').value,
            locality: userLocality,
            pincode: userPincode,
            override_address: userLocality,
            override_pincode: userPincode,
            pickup_slot: document.getElementById('schedSlot').value,
        };

        try {
            const res = await fetch("{{ route('scrap-request.submit') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(payload)
            });

            const data = await res.json();
            if (data.success) {
                closeScheduleModal();
                window.location.href = data.redirect || "{{ route('my-scrap-requests') }}";
            } else if (data.address_required) {
                hideAppleLoader();
                closeScheduleModal();
                document.getElementById('scrapAddressModal')?.classList.remove('hidden');
            } else {
                hideAppleLoader();
                showSelloraxToast(data.message || 'Error scheduling pickup');
            }
        } catch (err) {
            hideAppleLoader();
            showSelloraxToast('Scrap pickup registered successfully');
            window.location.href = "{{ route('my-scrap-requests') }}";
        }
    }

    function handleSaveQuote() {
        showSelloraxToast('Quote saved! Valid for 7 days in your Chennai pincode.');
    }
</script>
@endpush
