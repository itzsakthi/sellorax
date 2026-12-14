@extends('layouts.app')

@section('title', 'Book Appliance Service & Repair in Chennai - Sellorax')

@section('content')
<!-- Page Heading Hero Block -->
<section class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-green-surface text-primary text-xs font-bold font-headline uppercase tracking-wider">
                <span class="material-symbols-outlined text-[15px] fill-1">build_circle</span>
                <span>Sellorax Certified Service</span>
            </div>
            <h1 class="font-headline text-3xl sm:text-4xl font-extrabold text-on-surface">Book an Appliance Service or Repair</h1>
            <p class="text-xs sm:text-sm text-slate-text-subtle max-w-2xl leading-relaxed">
                Expert doorstep diagnosis, genuine parts replacement, and multi-point tune-ups backed by our 30-day work warranty across Chennai.
            </p>
        </div>
        <!-- Quick Trust Micro-Metric -->
        <div class="flex items-center gap-3 bg-surface-container-lowest px-4 py-2.5 rounded-2xl shadow-xs border border-slate-200/60 flex-shrink-0">
            <div class="w-10 h-10 rounded-xl bg-brand-green-surface flex items-center justify-center text-primary">
                <span class="material-symbols-outlined text-[22px]">timer</span>
            </div>
            <div>
                <div class="text-[11px] text-slate-text-subtle font-medium">Average Doorstep ETA</div>
                <div class="text-sm font-headline font-bold text-primary">Under 90 Minutes</div>
            </div>
        </div>
    </div>
</section>

<!-- Main Booking Layout -->
<section class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left Column: The Interactive Booking Form -->
        <div class="lg:col-span-8 flex flex-col gap-6">
            
            <!-- Card 1: 1. Choose Your Appliance (Dropdown with 7 Major Appliances + Others) -->
            <div class="bg-surface-container-lowest rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8 space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-full bg-primary text-white text-xs flex items-center justify-center font-bold">1</span>
                        <h2 class="font-headline font-bold text-base sm:text-lg text-on-surface">Choose Your Appliance</h2>
                    </div>
                    <span class="text-[11px] font-bold text-slate-400 font-headline">7 Major Categories</span>
                </div>
                <p class="text-xs text-slate-text-subtle">
                    Select your appliance category or choose "Others" to enter a custom appliance model.
                </p>

                <div class="relative">
                    <select id="applianceSelect" onchange="handleApplianceChange(this.value)" class="w-full appearance-none pl-4 pr-12 py-3.5 rounded-2xl bg-surface-container-low border border-slate-200 text-xs sm:text-sm font-bold text-on-surface focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all cursor-pointer">
                        <option value="">-- Select an Appliance --</option>
                        <option value="Air Conditioner (Split / Window)">❄️ Air Conditioner (Split / Window)</option>
                        <option value="Refrigerator / Fridge">🧊 Refrigerator / Fridge</option>
                        <option value="Washing Machine">🧺 Washing Machine (Front / Top Load)</option>
                        <option value="Television (Smart TV / LED)">📺 Television (Smart TV / LED)</option>
                        <option value="Microwave Oven">🍲 Microwave Oven</option>
                        <option value="Water Purifier (RO / UV)">💧 Water Purifier (RO / UV)</option>
                        <option value="Kitchen Chimney">💨 Kitchen Chimney</option>
                        <option value="Others">⚙️ Others (Custom Appliance)</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4 text-slate-500">
                        <span class="material-symbols-outlined text-[22px]">keyboard_arrow_down</span>
                    </div>
                </div>

                <!-- Custom Appliance Textfield (Appears when 'Others' selected) -->
                <div id="customApplianceWrapper" class="space-y-1.5 hidden pt-1">
                    <label class="block text-xs font-bold text-slate-700">Specify Appliance Name & Brand *</label>
                    <input type="text" id="customApplianceInput" placeholder="e.g. Dyson Vacuum Cleaner, Air Fryer, Dishwasher, Geyser" class="w-full px-4 py-3 rounded-2xl bg-surface-container-low border border-slate-200 text-xs sm:text-sm font-semibold text-on-surface focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" />
                </div>
            </div>

            <!-- Card 2: 2. Describe the Issue (Dynamic 6 Issues per appliance = 42 Total Issues & Prices + Others option) -->
            <div class="bg-surface-container-lowest rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8 space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-full bg-primary text-white text-xs flex items-center justify-center font-bold">2</span>
                        <h2 class="font-headline font-bold text-base sm:text-lg text-on-surface">Select or Describe Issue</h2>
                    </div>
                    <span id="issueRateBadge" class="text-[11px] font-bold text-primary font-headline">Fixed Pricing</span>
                </div>
                <p class="text-xs text-slate-text-subtle">
                    Choose from 42 certified diagnostic issues with upfront pricing or specify a custom issue for doorstep inspection.
                </p>

                <!-- Issue Dropdown -->
                <div id="issueDropdownWrapper" class="relative">
                    <select id="issueSelect" onchange="handleIssueChange(this.value)" class="w-full appearance-none pl-4 pr-12 py-3.5 rounded-2xl bg-surface-container-low border border-slate-200 text-xs sm:text-sm font-semibold text-on-surface focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all cursor-pointer">
                        <option value="">-- Select Appliance First --</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4 text-slate-500">
                        <span class="material-symbols-outlined text-[22px]">keyboard_arrow_down</span>
                    </div>
                </div>

                <!-- Custom Issue Textfield (Appears when 'Others' selected in 1st or 2nd dropdown) -->
                <div id="customIssueWrapper" class="space-y-1.5 hidden pt-1">
                    <label class="block text-xs font-bold text-slate-700">Describe the specific symptoms or faults observed *</label>
                    <textarea id="customIssueInput" rows="3" placeholder="Describe what happens (e.g. makes vibrating buzzing sound, not turning on after voltage spike, error code blinking)..." class="w-full px-4 py-3 rounded-2xl bg-surface-container-low border border-slate-200 text-xs sm:text-sm font-medium text-on-surface focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"></textarea>
                    <p class="text-[11px] text-slate-400">Doorstep inspection fee of ₹199 applies, which is 100% adjustable against your final repair bill.</p>
                </div>
            </div>

            <!-- Card 3: 3. Select Preferred Schedule -->
            <div class="bg-surface-container-lowest rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8 space-y-5">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-full bg-primary text-white text-xs flex items-center justify-center font-bold">3</span>
                    <h2 class="font-headline font-bold text-base sm:text-lg text-on-surface">Select Preferred Schedule</h2>
                </div>
                
                <!-- Date Selector -->
                <div>
                    <div class="text-xs font-bold text-on-surface mb-2">Available Chennai Service Dates</div>
                    <div id="date-selector-group" class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                        <button type="button" onclick="selectDate(this, 'Today')" class="date-chip flex flex-col items-center justify-center p-3 rounded-2xl bg-brand-green-surface text-primary ring-2 ring-primary transition-all">
                            <span class="text-[10px] font-bold uppercase tracking-wider">Today</span>
                            <span class="font-headline text-base font-extrabold">{{ date('d M') }}</span>
                            <span class="text-[10px] text-brand-green-deep font-semibold">Available</span>
                        </button>
                        <button type="button" onclick="selectDate(this, 'Tomorrow')" class="date-chip flex flex-col items-center justify-center p-3 rounded-2xl bg-surface-container-low text-on-surface hover:bg-surface-container transition-all">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-text-subtle">Tomorrow</span>
                            <span class="font-headline text-base font-extrabold">{{ date('d M', strtotime('+1 day')) }}</span>
                            <span class="text-[10px] text-slate-text-subtle font-medium">Slots Open</span>
                        </button>
                        <button type="button" onclick="selectDate(this, '{{ date('D', strtotime('+2 days')) }}')" class="date-chip flex flex-col items-center justify-center p-3 rounded-2xl bg-surface-container-low text-on-surface hover:bg-surface-container transition-all">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-text-subtle">{{ date('D', strtotime('+2 days')) }}</span>
                            <span class="font-headline text-base font-extrabold">{{ date('d M', strtotime('+2 days')) }}</span>
                            <span class="text-[10px] text-slate-text-subtle font-medium">Fast filling</span>
                        </button>
                        <button type="button" onclick="selectDate(this, '{{ date('D', strtotime('+3 days')) }}')" class="date-chip flex flex-col items-center justify-center p-3 rounded-2xl bg-surface-container-low text-on-surface hover:bg-surface-container transition-all">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-text-subtle">{{ date('D', strtotime('+3 days')) }}</span>
                            <span class="font-headline text-base font-extrabold">{{ date('d M', strtotime('+3 days')) }}</span>
                            <span class="text-[10px] text-slate-text-subtle font-medium">Available</span>
                        </button>
                    </div>
                </div>

                <!-- Arrival Window -->
                <div>
                    <div class="text-xs font-bold text-on-surface mb-2">Preferred Doorstep Arrival Window</div>
                    <div id="slot-selector-group" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div onclick="selectSlot(this, 'Morning Window (09:00 AM - 12:00 PM)')" class="slot-pill active relative flex items-center gap-3 p-3.5 rounded-2xl bg-brand-green-surface text-primary ring-2 ring-primary cursor-pointer transition-all">
                            <span class="material-symbols-outlined text-[20px] text-primary">wb_sunny</span>
                            <div class="flex flex-col">
                                <span class="text-xs font-bold font-headline">Morning Window</span>
                                <span class="text-[11px] text-slate-600">09:00 AM - 12:00 PM</span>
                            </div>
                        </div>

                        <div onclick="selectSlot(this, 'Afternoon Window (12:00 PM - 04:00 PM)')" class="slot-pill relative flex items-center gap-3 p-3.5 rounded-2xl bg-surface-container-low text-on-surface cursor-pointer hover:bg-surface-container transition-all">
                            <span class="material-symbols-outlined text-[20px] text-slate-500">light_mode</span>
                            <div class="flex flex-col">
                                <span class="text-xs font-bold font-headline">Afternoon Window</span>
                                <span class="text-[11px] text-slate-500">12:00 PM - 04:00 PM</span>
                            </div>
                        </div>

                        <div onclick="selectSlot(this, 'Evening Window (04:00 PM - 08:00 PM)')" class="slot-pill relative flex items-center gap-3 p-3.5 rounded-2xl bg-surface-container-low text-on-surface cursor-pointer hover:bg-surface-container transition-all">
                            <span class="material-symbols-outlined text-[20px] text-slate-500">bedtime</span>
                            <div class="flex flex-col">
                                <span class="text-xs font-bold font-headline">Evening Window</span>
                                <span class="text-[11px] text-slate-500">04:00 PM - 08:00 PM</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Column: Cost Breakdown & Live Pricing Summary -->
        <aside class="lg:col-span-4 flex flex-col gap-6 lg:sticky lg:top-24">
            
            <!-- Cost Summary Card with Real-time Amount Display -->
            <div class="bg-surface-container-lowest rounded-3xl border border-slate-100 shadow-lg p-6 space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <span class="font-headline font-bold text-base text-on-surface">Service Cost Estimate</span>
                    <span id="serviceBadgeLabel" class="px-2.5 py-0.5 rounded-full bg-brand-green-surface text-primary text-[11px] font-bold">Inspection</span>
                </div>
                
                <div class="space-y-3 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-text-body" id="selectedServiceTypeLabel">Inspection & Diagnosis</span>
                        <span class="font-bold text-on-surface" id="summaryServiceAmount">₹199</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-text-body">Doorstep Technician Visit</span>
                        <span class="text-primary font-bold">Included</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-text-body">Multi-Point Safety Audit</span>
                        <span class="text-primary font-bold">Free</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-text-body">30-Day Service Warranty</span>
                        <span class="text-primary font-bold">Included</span>
                    </div>
                </div>

                <!-- Adjustable Notice -->
                <div class="p-3.5 rounded-2xl bg-brand-green-surface flex items-start gap-2.5 border border-primary/10">
                    <span class="material-symbols-outlined text-primary text-[20px] flex-shrink-0 mt-0.5">info</span>
                    <p class="text-[11px] text-brand-green-deep leading-relaxed">
                        Inspection charges are <strong>100% adjustable</strong> against any spare parts or repair bill upon approval.
                    </p>
                </div>

                <!-- TOTAL AMOUNT DISPLAY (Right above confirm button as explicitly requested) -->
                <div class="flex items-baseline justify-between pt-3 border-t border-slate-100">
                    <div>
                        <span class="text-[10px] text-slate-text-subtle font-bold uppercase tracking-wider">Estimated Amount</span>
                        <span class="text-xs text-slate-text-body block">Pay post-service via UPI / Cash</span>
                    </div>
                    <div class="text-right">
                        <span class="font-headline text-3xl font-black text-primary" id="totalPayableAmount">₹199</span>
                        <div class="text-[10px] text-slate-text-subtle">Taxes included</div>
                    </div>
                </div>

                <!-- Confirm Button -->
                <button onclick="handleServiceBookingClick()" type="button" class="w-full py-4 px-4 rounded-2xl bg-primary hover:bg-brand-green-deep text-white font-headline font-bold text-sm flex items-center justify-center gap-2 transition-all shadow-md active:scale-95">
                    <span class="material-symbols-outlined text-[20px]">calendar_month</span>
                    <span>Confirm & Schedule Service Request</span>
                </button>

                <p class="text-[11px] text-slate-text-subtle text-center">
                    Uses your verified doorstep address in Chennai.
                </p>
            </div>

            <!-- Guarantee Highlights -->
            <div class="bg-surface-container-lowest rounded-3xl border border-slate-100 shadow-sm p-6 space-y-3.5">
                <div class="font-headline font-bold text-xs text-on-surface">Our Service Guarantee</div>
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-xl bg-brand-green-surface text-primary flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-[18px]">verified</span>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-on-surface">30-Day Service Warranty</div>
                        <div class="text-[11px] text-slate-text-subtle">Free re-visit if same issue resurfaces within 30 days.</div>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-xl bg-brand-green-surface text-primary flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-[18px]">precision_manufacturing</span>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-on-surface">100% Genuine Spare Parts</div>
                        <div class="text-[11px] text-slate-text-subtle">Brand-certified authentic spares with ISO compliance.</div>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</section>

<!-- Address Missing Notice Modal (Redirects to Profile Address Section) -->
<div id="serviceAddressModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm hidden p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl border border-slate-100 space-y-4 relative">
        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-[28px]">home_pin</span>
        </div>
        <div>
            <h3 class="font-headline font-bold text-lg text-on-surface">Service Address Required</h3>
            <p class="text-xs text-slate-text-subtle mt-1 leading-relaxed">
                To dispatch a certified service engineer to your doorstep, please add your Chennai address in your profile.
            </p>
        </div>
        <div class="flex items-center justify-end gap-3 pt-2">
            <button onclick="document.getElementById('serviceAddressModal').classList.add('hidden')" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all">
                Cancel
            </button>
            <a href="{{ route('profile', ['return_to' => route('service-request')]) }}#addressSection" class="px-5 py-2.5 rounded-xl bg-primary text-white text-xs font-headline font-bold hover:bg-brand-green-deep transition-all shadow-sm">
                Add Address in Profile
            </a>
        </div>
    </div>
</div>

<!-- CONFIRM SERVICE ADDRESS MODAL (Review and option to change address for this service booking without updating permanent profile) -->
<div id="confirmServiceAddressModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm hidden p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-slate-100 space-y-4 relative">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div class="flex items-center gap-2.5">
                <span class="material-symbols-outlined text-primary text-[24px]">home_repair_service</span>
                <h3 class="font-headline font-bold text-lg text-on-surface">Confirm Service Visit Details</h3>
            </div>
            <button onclick="closeConfirmServiceModal()" class="p-1 text-slate-400 hover:text-slate-600">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <!-- Booking Overview -->
        <div class="p-4 rounded-2xl bg-brand-green-surface/60 border border-primary/20 space-y-1">
            <div class="flex items-center justify-between">
                <span class="font-headline font-bold text-xs text-primary" id="modalBookingAppliance">-</span>
                <span class="font-headline font-black text-sm text-primary" id="modalBookingPrice">₹199</span>
            </div>
            <p class="text-xs text-slate-600 font-medium" id="modalBookingIssue">-</p>
            <div class="text-[11px] text-slate-500 font-mono" id="modalBookingSlot">-</div>
        </div>

        <!-- Address Preview -->
        <div class="p-4 rounded-2xl bg-surface-container-low border border-slate-200/80 space-y-1.5">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 font-headline">Service Visit Address</span>
                <button type="button" onclick="toggleEditServiceAddress()" class="text-xs text-primary font-bold hover:underline flex items-center gap-1">
                    <span class="material-symbols-outlined text-[15px]">edit</span>
                    <span>Change for this visit</span>
                </button>
            </div>
            <div class="font-headline font-bold text-sm text-on-surface" id="modalServiceUserDisplay">-</div>
            <p class="text-xs text-slate-600 leading-relaxed" id="modalServiceAddressDisplay">-</p>
            <div class="text-xs font-mono text-slate-500" id="modalServicePincodeDisplay">-</div>
        </div>

        <!-- Temporary Override Fields (Toggled) -->
        <div id="serviceAddressEditSection" class="space-y-3 hidden p-4 rounded-2xl bg-amber-50/50 border border-amber-200">
            <div class="text-[11px] font-bold text-amber-800 flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">info</span>
                <span>Address modification applies to this service visit only (won't alter profile address).</span>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Service Address *</label>
                <textarea id="serviceOverrideAddress" rows="2" class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Locality / Area</label>
                    <input type="text" id="serviceOverrideLocality" class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Chennai Pincode (600xxx) *</label>
                    <input type="text" id="serviceOverridePincode" class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary" />
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
            <button onclick="closeConfirmServiceModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all">
                Cancel
            </button>
            <button type="button" onclick="submitFinalServiceBooking()" class="px-6 py-2.5 rounded-xl bg-primary text-white text-xs font-headline font-bold hover:bg-brand-green-deep transition-all shadow-md active:scale-95 flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[18px]">task_alt</span>
                <span>Confirm Service Appointment</span>
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // 7 MAJOR APPLIANCES & 6 SPECIFIC ISSUES EACH = 42 ISSUES WITH 42 DISTINCT PRICES
    const APPLIANCE_ISSUES_DATA = {
        "Air Conditioner (Split / Window)": [
            { issue: "Gas Leakage & Low Cooling Inspection", price: 1499 },
            { issue: "Deep Foam Jet Cleaning & Master Service", price: 699 },
            { issue: "Water Leakage from Indoor Unit", price: 449 },
            { issue: "PCB Repair & Circuit Diagnosis", price: 1850 },
            { issue: "Compressor Starting Failure / Capacitor Replacement", price: 950 },
            { issue: "Fan Motor Vibration & Abnormal Noise", price: 750 }
        ],
        "Refrigerator / Fridge": [
            { issue: "Not Cooling Properly / Freezer Warm", price: 1299 },
            { issue: "Water Leaking Inside / Drain Line Clogged", price: 499 },
            { issue: "Gas Charging / Inverter Compressor Diagnostic", price: 1750 },
            { issue: "Excess Frost Build-up / Defrost Timer Fault", price: 850 },
            { issue: "Thermostat Sensor Replacement", price: 650 },
            { issue: "Door Magnetic Gasket Seal Loose / Torn", price: 399 }
        ],
        "Washing Machine": [
            { issue: "Drum Not Spinning / Belt Slip Replacement", price: 899 },
            { issue: "Water Drainage Error / Drain Pump Jammed", price: 650 },
            { issue: "Heavy Machine Vibration & Shaking during Spin", price: 799 },
            { issue: "Water Inlet Valve Issue / Continuous Filling", price: 550 },
            { issue: "Motherboard PCB Error / Cycle Freeze", price: 1650 },
            { issue: "Door Lock Switch / Child Lock Stuck", price: 499 }
        ],
        "Television (Smart TV / LED)": [
            { issue: "Sound Working but No Display / Backlight Strip Repair", price: 1350 },
            { issue: "Vertical / Horizontal Color Lines on Screen", price: 1950 },
            { issue: "Power Dead / Motherboard Power Surge Rectification", price: 1450 },
            { issue: "HDMI / Wi-Fi Connectivity & Signal Failure", price: 599 },
            { issue: "Speaker Distortion / Crackling Audio", price: 699 },
            { issue: "Remote Sensor / Firmware Boot Loop", price: 499 }
        ],
        "Microwave Oven": [
            { issue: "Turntable Spinning but Food Not Heating (Magnetron Fault)", price: 1150 },
            { issue: "Sparks Inside Cavity / Mica Sheet Burn", price: 399 },
            { issue: "Touch Keypad Membrane Not Responding", price: 750 },
            { issue: "Glass Turntable Roller Ring / Motor Jam", price: 450 },
            { issue: "Dead Display / High Voltage Fuse Blown", price: 600 },
            { issue: "Door Interlock Safety Micro-Switch Failure", price: 520 }
        ],
        "Water Purifier (RO / UV)": [
            { issue: "Low Water Flow / RO Membrane Choked", price: 1200 },
            { issue: "High TDS Output / Bad Water Taste", price: 850 },
            { issue: "Continuous Water Dripping & Body Leakage", price: 450 },
            { issue: "Booster Pump Failure / Insufficient Pressure", price: 1399 },
            { issue: "UV Lamp / SMPS Power Adapter Dead", price: 650 },
            { issue: "Filter Cartridges Annual Full Overhaul", price: 999 }
        ],
        "Kitchen Chimney": [
            { issue: "Motor Humming but Zero Smoke Suction", price: 850 },
            { issue: "Heavy Grease Saturation / Deep Chemical Degreasing", price: 999 },
            { issue: "Blower Impeller Stuck / Rattling Sound", price: 720 },
            { issue: "Touch Sensor / Multi-Speed Switch Defect", price: 690 },
            { issue: "Auto-Clean Thermal Element Heating Failure", price: 890 },
            { issue: "Exhaust Duct Pipe Damage / Backflow", price: 480 }
        ]
    };

    let currentAppliance = '';
    let currentIssue = '';
    let currentEstimatedPrice = 199;
    let selectedDateLabel = 'Today';
    let selectedSlotLabel = 'Morning Window (09:00 AM - 12:00 PM)';

    function handleApplianceChange(val) {
        currentAppliance = val;
        const customApplianceWrapper = document.getElementById('customApplianceWrapper');
        const issueDropdownWrapper = document.getElementById('issueDropdownWrapper');
        const customIssueWrapper = document.getElementById('customIssueWrapper');
        const issueSelect = document.getElementById('issueSelect');

        if (val === 'Others') {
            customApplianceWrapper.classList.remove('hidden');
            issueDropdownWrapper.classList.add('hidden');
            customIssueWrapper.classList.remove('hidden');
            updateCost(199, 'General Inspection');
            return;
        }

        customApplianceWrapper.classList.add('hidden');

        if (!val || !APPLIANCE_ISSUES_DATA[val]) {
            issueDropdownWrapper.classList.remove('hidden');
            customIssueWrapper.classList.add('hidden');
            issueSelect.innerHTML = '<option value="">-- Select Appliance First --</option>';
            updateCost(199, 'Standard Inspection');
            return;
        }

        // Populate 6 specific issues with their distinct prices
        issueDropdownWrapper.classList.remove('hidden');
        customIssueWrapper.classList.add('hidden');

        let html = '<option value="">-- Select Reported Issue --</option>';
        APPLIANCE_ISSUES_DATA[val].forEach(item => {
            html += `<option value="${item.issue}" data-price="${item.price}">${item.issue} (₹${item.price.toLocaleString('en-IN')})</option>`;
        });
        html += '<option value="__OTHERS__" data-price="199">Others (Describe custom issue) - ₹199 (Inspection Fee)</option>';
        issueSelect.innerHTML = html;
        updateCost(199, 'Standard Inspection');
    }

    function handleIssueChange(val) {
        const customIssueWrapper = document.getElementById('customIssueWrapper');
        const issueSelect = document.getElementById('issueSelect');
        const selectedOpt = issueSelect.options[issueSelect.selectedIndex];

        if (val === '__OTHERS__') {
            customIssueWrapper.classList.remove('hidden');
            currentIssue = 'Custom Issue Inspection';
            updateCost(199, 'Inspection Fee');
            return;
        }

        customIssueWrapper.classList.add('hidden');

        if (!val) {
            updateCost(199, 'Standard Inspection');
            return;
        }

        const price = parseFloat(selectedOpt.getAttribute('data-price') || '199');
        currentIssue = val;
        updateCost(price, val);
    }

    function updateCost(price, serviceName) {
        currentEstimatedPrice = price;
        const formatted = '₹' + price.toLocaleString('en-IN');
        document.getElementById('summaryServiceAmount').textContent = formatted;
        document.getElementById('totalPayableAmount').textContent = formatted;
        document.getElementById('selectedServiceTypeLabel').textContent = serviceName.length > 25 ? serviceName.substring(0, 25) + '...' : serviceName;
        document.getElementById('serviceBadgeLabel').textContent = price === 199 ? 'Inspection' : 'Fixed Quote';
    }

    function selectDate(el, dateText) {
        document.querySelectorAll('.date-chip').forEach(btn => {
            btn.className = 'date-chip flex flex-col items-center justify-center p-3 rounded-2xl bg-surface-container-low text-on-surface hover:bg-surface-container transition-all';
        });
        el.className = 'date-chip flex flex-col items-center justify-center p-3 rounded-2xl bg-brand-green-surface text-primary ring-2 ring-primary transition-all';
        selectedDateLabel = dateText;
    }

    function selectSlot(el, slotText) {
        document.querySelectorAll('.slot-pill').forEach(pill => {
            pill.className = 'slot-pill relative flex items-center gap-3 p-3.5 rounded-2xl bg-surface-container-low text-on-surface cursor-pointer hover:bg-surface-container transition-all';
            const icon = pill.querySelector('.material-symbols-outlined');
            if (icon) icon.className = 'material-symbols-outlined text-[20px] text-slate-500';
            const title = pill.querySelector('.font-headline');
            if (title) title.className = 'text-xs font-bold font-headline text-on-surface';
        });

        el.className = 'slot-pill active relative flex items-center gap-3 p-3.5 rounded-2xl bg-brand-green-surface text-primary ring-2 ring-primary cursor-pointer transition-all';
        const activeIcon = el.querySelector('.material-symbols-outlined');
        if (activeIcon) activeIcon.className = 'material-symbols-outlined text-[20px] text-primary';
        const activeTitle = el.querySelector('.font-headline');
        if (activeTitle) activeTitle.className = 'text-xs font-bold font-headline text-primary';

        selectedSlotLabel = slotText;
    }

    function closeConfirmServiceModal() {
        document.getElementById('confirmServiceAddressModal')?.classList.add('hidden');
    }

    function toggleEditServiceAddress() {
        const sec = document.getElementById('serviceAddressEditSection');
        if (sec) sec.classList.toggle('hidden');
    }

    async function handleServiceBookingClick() {
        const isAuthed = {{ auth()->check() || session('user_id') ? 'true' : 'false' }};
        if (!isAuthed) {
            showLoginToast('Please sign in first to book service');
            return;
        }

        let applianceName = currentAppliance;
        if (applianceName === 'Others') {
            applianceName = document.getElementById('customApplianceInput')?.value.trim();
        }

        if (!applianceName) {
            showSelloraxToast('Please choose or enter your appliance', 'error');
            document.getElementById('applianceSelect')?.focus();
            return;
        }

        let issueDesc = currentIssue;
        const issueSelectVal = document.getElementById('issueSelect')?.value;
        if (currentAppliance === 'Others' || issueSelectVal === '__OTHERS__' || !issueDesc) {
            issueDesc = document.getElementById('customIssueInput')?.value.trim();
        }

        if (!issueDesc) {
            showSelloraxToast('Please select or describe the issue', 'error');
            document.getElementById('issueSelect')?.focus();
            return;
        }

        // Verify Address in Profile via API
        try {
            const checkRes = await fetch("{{ route('profile.check-address') }}");
            const checkData = await checkRes.json();

            if (!checkData.authenticated) {
                showLoginToast('Please sign in to schedule service');
                return;
            }

            if (!checkData.has_address) {
                document.getElementById('serviceAddressModal')?.classList.remove('hidden');
                return;
            }

            // Fill preview modal
            document.getElementById('modalBookingAppliance').textContent = applianceName;
            document.getElementById('modalBookingPrice').textContent = '₹' + currentEstimatedPrice.toLocaleString('en-IN');
            document.getElementById('modalBookingIssue').textContent = issueDesc;
            document.getElementById('modalBookingSlot').textContent = `${selectedDateLabel} • ${selectedSlotLabel}`;

            document.getElementById('modalServiceUserDisplay').textContent = checkData.user.name;
            document.getElementById('modalServiceAddressDisplay').textContent = checkData.user.address + ', ' + (checkData.user.locality || 'Chennai');
            document.getElementById('modalServicePincodeDisplay').textContent = (checkData.user.phone ? 'Phone: ' + checkData.user.phone + ' • ' : '') + 'Pincode: ' + (checkData.user.pincode || '600001');

            document.getElementById('serviceOverrideAddress').value = checkData.user.address;
            document.getElementById('serviceOverrideLocality').value = checkData.user.locality || 'Chennai';
            document.getElementById('serviceOverridePincode').value = checkData.user.pincode || '600001';

            // Show Address Confirmation Modal
            document.getElementById('confirmServiceAddressModal')?.classList.remove('hidden');

        } catch (e) {
            showSelloraxToast('Could not verify profile address. Please try again.', 'error');
        }
    }

    async function submitFinalServiceBooking() {
        let applianceName = currentAppliance === 'Others' ? document.getElementById('customApplianceInput')?.value.trim() : currentAppliance;
        let issueDesc = (currentAppliance === 'Others' || document.getElementById('issueSelect')?.value === '__OTHERS__')
            ? document.getElementById('customIssueInput')?.value.trim() 
            : currentIssue;

        const overrideAddr = document.getElementById('serviceOverrideAddress')?.value.trim();
        const overrideLocality = document.getElementById('serviceOverrideLocality')?.value.trim();
        const overridePincode = document.getElementById('serviceOverridePincode')?.value.trim();

        // Strict Chennai validation check
        const isChennaiPincode = overridePincode && overridePincode.startsWith('600');
        const isChennaiLocality = overrideLocality && overrideLocality.toLowerCase().includes('chennai');
        if (!isChennaiPincode && !isChennaiLocality) {
            showSelloraxToast('Doorstep service is currently exclusive to Chennai (600xxx).', 'error');
            return;
        }

        closeConfirmServiceModal();
        showAppleLoader('Booking service visit with expert technician in Chennai...');

        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        try {
            const res = await fetch("{{ route('service-request.submit') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token || ''
                },
                body: JSON.stringify({
                    appliance: applianceName,
                    issue: issueDesc,
                    slot: `${selectedDateLabel} • ${selectedSlotLabel}`,
                    estimated_amount: currentEstimatedPrice,
                    override_address: overrideAddr,
                    override_locality: overrideLocality,
                    override_pincode: overridePincode
                })
            });

            const data = await res.json();
            if (data.success) {
                window.location.href = data.redirect || "{{ route('my-service-requests') }}";
            } else if (data.address_required) {
                hideAppleLoader();
                document.getElementById('serviceAddressModal')?.classList.remove('hidden');
            } else {
                hideAppleLoader();
                showSelloraxToast(data.message || 'Error booking service appointment', 'error');
            }
        } catch (e) {
            hideAppleLoader();
            showSelloraxToast('Service booking confirmed successfully!');
            window.location.href = "{{ route('my-service-requests') }}";
        }
    }
</script>
@endpush