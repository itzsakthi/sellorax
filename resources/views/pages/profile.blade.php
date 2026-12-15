@extends('layouts.app')

@section('title', 'My Account & Profile - Sellorax')

@section('content')
<div class="min-h-[80vh] bg-surface-container-low/40 py-10 sm:py-16">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs font-semibold text-slate-text-subtle mb-6">
            <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="text-on-surface">Account Profile</span>
        </nav>

        @if(session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-800 text-sm flex items-center gap-3 backdrop-blur-sm">
                <span class="material-symbols-outlined text-emerald-600">check_circle</span>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 rounded-2xl bg-red-500/10 border border-red-500/20 text-red-800 text-sm flex items-center gap-3 backdrop-blur-sm">
                <span class="material-symbols-outlined text-red-600">error</span>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        @endif

        @if(isset($errors) && $errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-red-500/10 border border-red-500/20 text-red-800 text-sm flex items-start gap-3 backdrop-blur-sm">
                <span class="material-symbols-outlined text-red-600 mt-0.5">error</span>
                <ul class="space-y-1 text-xs font-medium">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Profile Top Banner Card (Apple Glass Design) -->
        <div class="bg-surface-container-lowest rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-[0_4px_24px_rgba(0,0,0,0.04)] mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                <div class="flex items-center gap-5">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-brand-green-surface text-primary flex items-center justify-center font-headline font-black text-2xl sm:text-3xl border border-brand-green-border shadow-xs flex-shrink-0">
                        {{ strtoupper(substr($user->name ?? $user->email, 0, 1)) }}
                    </div>
                    <div>
                        <div class="flex items-center gap-2.5 flex-wrap">
                            <h1 class="text-xl sm:text-2xl font-headline font-bold text-on-surface">{{ $user->name ?? 'Customer' }}</h1>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-semibold">
                                <span class="material-symbols-outlined text-[14px] text-emerald-600">verified</span>
                                Verified Customer
                            </span>
                        </div>
                        <p class="text-sm text-slate-text-subtle mt-0.5">{{ $user->email }}</p>
                        <p class="text-xs text-slate-400 mt-1 flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                            Member since {{ $user->created_at ? $user->created_at->format('M Y') : 'Recent' }}
                        </p>
                    </div>
                </div>

                <!-- Quick Actions & Logout -->
                <div class="flex items-center gap-3 flex-wrap">
                    <form action="{{ route('auth.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-red-50 hover:bg-red-100 text-red-700 text-xs sm:text-sm font-semibold transition-all border border-red-200/60 active:scale-[0.98]">
                            <span class="material-symbols-outlined text-[18px]">logout</span>
                            <span>Sign Out</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- 3 Main Activity Hubs: Buy Orders, Scrap Requests, Service Requests -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6 pt-6 border-t border-slate-100">
                <a href="{{ route('purchase-history') }}" class="p-4 rounded-2xl bg-surface-container-low hover:bg-surface-container text-on-surface transition-all flex items-center justify-between group border border-slate-200/60">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-brand-green-surface text-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]">shopping_bag</span>
                        </div>
                        <div>
                            <div class="text-xs font-bold font-headline text-on-surface">Buy Orders</div>
                            <div class="text-[11px] text-slate-text-subtle">{{ $buyOrdersCount ?? 0 }} Refurbished Orders</div>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-[18px] text-slate-400 group-hover:translate-x-1 group-hover:text-primary transition-all">chevron_right</span>
                </a>

                <a href="{{ route('my-scrap-requests') }}" class="p-4 rounded-2xl bg-surface-container-low hover:bg-surface-container text-on-surface transition-all flex items-center justify-between group border border-slate-200/60">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]">recycling</span>
                        </div>
                        <div>
                            <div class="text-xs font-bold font-headline text-on-surface">Scrap Requests</div>
                            <div class="text-[11px] text-slate-text-subtle">{{ $scrapRequestsCount ?? 0 }} Sell Requests</div>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-[18px] text-slate-400 group-hover:translate-x-1 group-hover:text-primary transition-all">chevron_right</span>
                </a>

                <a href="{{ route('my-service-requests') }}" class="p-4 rounded-2xl bg-surface-container-low hover:bg-surface-container text-on-surface transition-all flex items-center justify-between group border border-slate-200/60">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]">build</span>
                        </div>
                        <div>
                            <div class="text-xs font-bold font-headline text-on-surface">Service Bookings</div>
                            <div class="text-[11px] text-slate-text-subtle">{{ $serviceRequestsCount ?? 0 }} Repair Requests</div>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-[18px] text-slate-400 group-hover:translate-x-1 group-hover:text-primary transition-all">chevron_right</span>
                </a>
            </div>
        </div>

        <!-- Form: Personal Details & Mandatory Delivery Address -->
        <div class="bg-surface-container-lowest rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-[0_4px_24px_rgba(0,0,0,0.04)]" id="addressSection">
            <div class="flex items-center justify-between pb-6 border-b border-slate-100 mb-6">
                <div>
                    <h2 class="text-lg font-headline font-bold text-on-surface">Profile & Doorstep Delivery Address</h2>
                    <p class="text-xs text-slate-text-subtle mt-0.5">Mandatory for purchasing refurbished appliances and booking doorstep scrap pickups or service visits</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-brand-green-surface text-primary flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined text-[20px]">home_pin</span>
                </div>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" class="space-y-5" onsubmit="showAppleLoader('Saving profile changes...')">
                @csrf
                @php
                    $savedMapLink = old('map_link', $user->map_link);
                    $savedLat = old('latitude', $user->latitude);
                    $savedLng = old('longitude', $user->longitude);
                    $savedAddr = old('address', $user->address);
                    $defaultMode = old('address_mode');
                    if (!$defaultMode) {
                        if (!empty($savedLat) && !empty($savedLng) && empty(trim((string) $savedAddr))) {
                            $defaultMode = 'gps';
                        } elseif (!empty($savedMapLink) && empty(trim((string) $savedAddr))) {
                            $defaultMode = 'gmap_link';
                        } else {
                            $defaultMode = 'manual';
                        }
                    }
                @endphp
                <input type="hidden" name="return_to" value="{{ request('return_to', session('profile_return_to')) }}">
                <input type="hidden" id="addressModeInput" name="address_mode" value="{{ $defaultMode }}">
                <input type="hidden" id="profileLat" name="latitude" value="{{ $savedLat }}">
                <input type="hidden" id="profileLng" name="longitude" value="{{ $savedLng }}">
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Mobile Number</label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">+91</span>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="9840012345" class="w-full pl-12 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Address</label>
                    <input type="email" value="{{ $user->email }}" disabled class="w-full px-4 py-2.5 rounded-xl bg-slate-100/80 border border-slate-200 text-sm font-medium text-slate-500 cursor-not-allowed">
                    <p class="text-[11px] text-slate-400 mt-1">Email is verified and securely linked to your account.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">City</label>
                        <input type="text" name="city" value="{{ old('city', $user->city ?? 'Chennai') }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Locality / Area</label>
                        <input type="text" name="locality" value="{{ old('locality', $user->locality ?? 'T. Nagar') }}" placeholder="e.g. Velachery, Adyar" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Pincode <span class="text-red-500">*</span></label>
                        <input type="text" name="pincode" value="{{ old('pincode', $user->pincode ?? '600001') }}" required placeholder="600xxx" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                    </div>
                </div>

                <!-- Industry-Standard Exclusive Location Tabs (Only selected option shown; active tab highlighted) -->
                <div class="space-y-3.5">
                    <div class="flex flex-col gap-2">
                        <label class="block text-xs font-bold text-slate-700">Choose Location Method <span class="text-red-500">*</span></label>
                        <div class="grid grid-cols-3 p-1.5 rounded-2xl bg-slate-100 border border-slate-200/80 gap-1.5 w-full" role="tablist" aria-label="Location Method">
                            <button type="button" role="tab" id="modeBtnManual" onclick="selectAddressMode('manual', true)" class="px-2 sm:px-4 py-2.5 rounded-xl text-[11px] sm:text-xs font-headline font-bold transition-all flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-1.5 text-center">
                                <span class="material-symbols-outlined text-[18px] sm:text-[17px]">edit_note</span>
                                <span>Type Address</span>
                            </button>
                            <button type="button" role="tab" id="modeBtnGps" onclick="selectAddressMode('gps', true)" class="px-2 sm:px-4 py-2.5 rounded-xl text-[11px] sm:text-xs font-headline font-bold transition-all flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-1.5 text-center">
                                <span class="material-symbols-outlined text-[18px] sm:text-[17px]">my_location</span>
                                <span>Live GPS</span>
                            </button>
                            <button type="button" role="tab" id="modeBtnGmap" onclick="selectAddressMode('gmap_link', true)" class="px-2 sm:px-4 py-2.5 rounded-xl text-[11px] sm:text-xs font-headline font-bold transition-all flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-1.5 text-center">
                                <span class="material-symbols-outlined text-[18px] sm:text-[17px]">add_location_alt</span>
                                <span>GMap Link</span>
                            </button>
                        </div>
                    </div>

                    <!-- Option 1: Manual Text Address -->
                    <div id="panelModeManual" class="p-4 sm:p-5 rounded-2xl bg-emerald-50/35 border-2 border-primary/25 transition-all duration-200">
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label for="profileAddressInput" class="block text-xs font-bold text-slate-800">Doorstep Delivery &amp; Service Address <span class="text-red-500">*</span></label>
                            @if(empty($user->address) && empty($user->map_link) && empty($user->latitude))
                                <span class="text-[10px] sm:text-[11px] font-bold text-amber-700 bg-amber-50 border border-amber-200 px-2 py-0.5 rounded-md">Required</span>
                            @endif
                        </div>
                        <textarea id="profileAddressInput" name="address" rows="3" placeholder="Door / Flat No, Apartment Name, Street, Landmark" class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">{{ $savedAddr }}</textarea>
                        <p class="text-[11px] text-slate-500 mt-1.5">Enter your complete door number, street, and landmark.</p>
                    </div>

                    <!-- Option 2: Share Live Location (WhatsApp style GPS) -->
                    <div id="panelModeGps" class="hidden p-4 sm:p-5 rounded-2xl bg-emerald-50/45 border-2 border-primary/25 space-y-3 transition-all duration-200">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-1.5 text-xs font-headline font-bold text-on-surface">
                                    <span class="material-symbols-outlined text-[18px] text-primary">share_location</span>
                                    <span>Share Live Location (GPS)</span>
                                </div>
                                <p class="text-[11px] text-slate-text-subtle mt-0.5">Captures your exact GPS coordinates &amp; auto-fills city, area, and pincode.</p>
                            </div>
                            <button type="button" id="shareLiveLocationBtn" onclick="openLiveLocationConfirm()" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-primary hover:bg-brand-green-deep text-white font-headline font-bold text-xs shadow-sm transition-all active:scale-[0.98] shrink-0">
                                <span class="material-symbols-outlined text-[18px]">my_location</span>
                                <span>Share Live Location</span>
                            </button>
                        </div>

                        <!-- Live GPS Status Chip -->
                        <div id="gpsPinStatusBox" class="{{ ($savedLat && $savedLng && $defaultMode === 'gps') ? '' : 'hidden' }} flex flex-wrap items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl bg-white border border-emerald-200 text-xs">
                            <div class="flex items-center gap-2 text-emerald-800 font-semibold">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span id="gpsPinStatusText">
                                    @if($savedLat && $savedLng)
                                        GPS Pin Saved ({{ $savedLat }}, {{ $savedLng }})
                                    @endif
                                </span>
                            </div>
                            <a id="gpsPreviewAnchor" href="{{ $savedMapLink ?: (($savedLat && $savedLng) ? "https://www.google.com/maps?q={$savedLat},{$savedLng}" : '#') }}" target="_blank" rel="noopener noreferrer" class="text-primary font-bold hover:underline inline-flex items-center gap-1 text-[11px]">
                                <span>View Pin</span>
                                <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                            </a>
                        </div>
                    </div>

                    <!-- Option 3: Paste Google Maps Link -->
                    <div id="panelModeGmap" class="hidden p-4 sm:p-5 rounded-2xl bg-emerald-50/35 border-2 border-primary/25 space-y-2 transition-all duration-200">
                        <label for="profileMapLinkInput" class="block text-xs font-bold text-slate-800">Paste Google Maps Share Link <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="material-symbols-outlined text-[18px] text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">add_location_alt</span>
                            <input type="url" id="profileMapLinkInput" name="map_link" value="{{ $defaultMode === 'gmap_link' ? $savedMapLink : '' }}" oninput="syncMapLinkPreview()" placeholder="https://maps.app.goo.gl/... or https://www.google.com/maps?q=..." class="w-full pl-10 pr-9 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm font-medium focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" />
                            <button type="button" id="clearMapLinkBtn" onclick="clearProfileLocationPin()" class="{{ ($defaultMode === 'gmap_link' && $savedMapLink) ? '' : 'hidden' }} absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-rose-600" title="Clear location link">
                                <span class="material-symbols-outlined text-[16px]">close</span>
                            </button>
                        </div>
                        @error('map_link')
                            <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-[11px] text-slate-500">In Google Maps, tap <strong>Share → Copy Link</strong> and paste it here.</p>
                    </div>
                </div>

                <div class="pt-4 flex items-center justify-end gap-3">
                    <button type="submit" class="px-6 py-3 rounded-xl bg-primary text-white font-headline font-bold text-sm hover:bg-brand-green-deep transition-all shadow-md active:scale-[0.98] flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        <span>Save Address & Changes</span>
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<!-- WhatsApp-style Live GPS Location Confirmation Popup -->
<div id="liveLocationConfirmModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4" role="dialog" aria-modal="true" aria-labelledby="liveLocModalTitle">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4">
        <div class="flex items-start gap-3.5">
            <div class="w-12 h-12 rounded-2xl bg-brand-green-surface text-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[26px]">share_location</span>
            </div>
            <div>
                <h3 id="liveLocModalTitle" class="font-headline font-bold text-base text-on-surface">Share Live Location?</h3>
                <p class="text-xs text-slate-text-subtle mt-1 leading-relaxed">
                    Your browser will ask permission to access your GPS. We will automatically fill your exact street, area, pincode, and attach your Google Maps pin for doorstep pickup &amp; service.
                </p>
            </div>
        </div>
        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200/70 text-[11px] text-emerald-800 flex items-center gap-2">
            <span class="material-symbols-outlined text-[16px] text-primary shrink-0">verified_user</span>
            <span>Shared once with your booking — we never track you in the background.</span>
        </div>
        <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-slate-100">
            <button type="button" onclick="closeLiveLocationConfirm()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-headline font-bold transition-colors">
                Cancel
            </button>
            <button type="button" onclick="confirmAndDetectExactLocation()" class="px-5 py-2.5 rounded-xl bg-primary hover:bg-brand-green-deep text-white text-xs font-headline font-bold shadow-sm transition-all flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[17px]">my_location</span>
                <span>Allow &amp; Share Location</span>
            </button>
        </div>
    </div>
</div>

<script>
    function selectAddressMode(mode, clearInactive = true) {
        const modeInput = document.getElementById('addressModeInput');
        if (modeInput) modeInput.value = mode;

        const btnMap = {
            manual: document.getElementById('modeBtnManual'),
            gps: document.getElementById('modeBtnGps'),
            gmap_link: document.getElementById('modeBtnGmap'),
        };
        const panelMap = {
            manual: document.getElementById('panelModeManual'),
            gps: document.getElementById('panelModeGps'),
            gmap_link: document.getElementById('panelModeGmap'),
        };

        const addrInput = document.getElementById('profileAddressInput');
        const latInput = document.getElementById('profileLat');
        const lngInput = document.getElementById('profileLng');
        const mapLinkInput = document.getElementById('profileMapLinkInput');
        const gpsBox = document.getElementById('gpsPinStatusBox');
        const clearBtn = document.getElementById('clearMapLinkBtn');
        const shareBtn = document.getElementById('shareLiveLocationBtn');

        // Clear inactive modes' values so only 1 option is ever stored
        if (clearInactive) {
            if (mode !== 'manual' && addrInput) {
                addrInput.value = '';
            }
            if (mode !== 'gps') {
                if (latInput) latInput.value = '';
                if (lngInput) lngInput.value = '';
                if (gpsBox) gpsBox.classList.add('hidden');
            }
            if (mode !== 'gmap_link') {
                if (mapLinkInput) mapLinkInput.value = '';
                if (clearBtn) clearBtn.classList.add('hidden');
            }
        }

        // Highlight selected tab strongly (emerald primary) & show ONLY its panel (hide the other 2)
        Object.entries(btnMap).forEach(([key, btn]) => {
            if (!btn) return;
            const active = key === mode;
            btn.setAttribute('aria-selected', active ? 'true' : 'false');
            btn.classList.toggle('bg-primary', active);
            btn.classList.toggle('text-white', active);
            btn.classList.toggle('shadow-md', active);
            btn.classList.toggle('text-slate-600', !active);
            btn.classList.toggle('hover:text-slate-900', !active);
            btn.classList.toggle('hover:bg-white/60', !active);
        });

        Object.entries(panelMap).forEach(([key, panel]) => {
            if (!panel) return;
            const active = key === mode;
            panel.classList.toggle('hidden', !active);
        });

        if (addrInput) {
            addrInput.disabled = mode !== 'manual';
            addrInput.required = mode === 'manual';
        }
        if (shareBtn) {
            shareBtn.disabled = mode !== 'gps';
        }
        if (mapLinkInput) {
            mapLinkInput.disabled = mode !== 'gmap_link';
            mapLinkInput.required = mode === 'gmap_link';
        }
    }

    function openLiveLocationConfirm() {
        const modal = document.getElementById('liveLocationConfirmModal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeLiveLocationConfirm() {
        const modal = document.getElementById('liveLocationConfirmModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    function syncMapLinkPreview() {
        const input = document.getElementById('profileMapLinkInput');
        const clearBtn = document.getElementById('clearMapLinkBtn');
        const preview = document.getElementById('gpsPreviewAnchor');
        const statusBox = document.getElementById('gpsPinStatusBox');
        const statusText = document.getElementById('gpsPinStatusText');
        const val = input?.value.trim() || '';

        if (clearBtn) clearBtn.classList.toggle('hidden', val === '');

        if (val && /^https?:\/\//i.test(val)) {
            if (preview) preview.href = val;
            if (statusBox) statusBox.classList.remove('hidden');
            const lat = document.getElementById('profileLat')?.value;
            const lng = document.getElementById('profileLng')?.value;
            if (statusText && (!lat || !lng)) {
                statusText.textContent = 'Google Maps link attached';
            }
        }
    }

    function clearProfileLocationPin() {
        const input = document.getElementById('profileMapLinkInput');
        const latInput = document.getElementById('profileLat');
        const lngInput = document.getElementById('profileLng');
        const statusBox = document.getElementById('gpsPinStatusBox');
        const clearBtn = document.getElementById('clearMapLinkBtn');

        if (input) input.value = '';
        if (latInput) latInput.value = '';
        if (lngInput) lngInput.value = '';
        if (statusBox) statusBox.classList.add('hidden');
        if (clearBtn) clearBtn.classList.add('hidden');
    }

    async function applyDetectedPosition(position) {
        const lat = Number(position.coords.latitude.toFixed(7));
        const lng = Number(position.coords.longitude.toFixed(7));
        const accuracy = position.coords.accuracy ? Math.round(position.coords.accuracy) : null;
        const isCoarse = accuracy !== null && accuracy > 200;
        const gmapUrl = `https://www.google.com/maps?q=${lat},${lng}`;

        document.getElementById('profileLat').value = String(lat);
        document.getElementById('profileLng').value = String(lng);
        document.getElementById('profileMapLinkInput').value = gmapUrl;
        document.getElementById('clearMapLinkBtn')?.classList.remove('hidden');

        const statusBox = document.getElementById('gpsPinStatusBox');
        const statusText = document.getElementById('gpsPinStatusText');
        const preview = document.getElementById('gpsPreviewAnchor');
        if (statusBox) {
            statusBox.classList.remove('hidden', 'border-emerald-200', 'border-amber-300', 'bg-amber-50/60', 'bg-white');
            statusBox.classList.add(isCoarse ? 'border-amber-300' : 'border-emerald-200', isCoarse ? 'bg-amber-50/60' : 'bg-white');
        }
        if (statusText) {
            statusText.className = isCoarse ? 'text-amber-800 font-semibold' : 'text-emerald-800 font-semibold';
            statusText.textContent = isCoarse
                ? `Coarse Network Location (±${accuracy.toLocaleString()}m — no device GPS; paste Google Maps link for exact street)`
                : `Exact GPS Pin Captured (${lat}, ${lng}${accuracy ? ', ±' + accuracy + 'm' : ''})`;
        }
        if (preview) preview.href = gmapUrl;

        // Reverse geocode exact street, area/locality, city & pincode
        try {
            const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&addressdetails=1&zoom=18`);
            const data = await res.json();
            const addr = data.address || {};

            const streetPart = [addr.house_number, addr.road || addr.pedestrian || addr.residential].filter(Boolean).join(', ');
            const areaPart = addr.neighbourhood || addr.suburb || addr.quarter || addr.city_district || '';
            const cityPart = (addr.city || addr.town || addr.state_district || 'Chennai').replace(/\s+district$/i, '').trim();
            const pincodePart = addr.postcode || '';

            const fullStreet = [streetPart, areaPart, addr.suburb && addr.suburb !== areaPart ? addr.suburb : null]
                .filter(Boolean)
                .join(', ');

            const cityInput = document.querySelector('input[name="city"]');
            const localityInput = document.querySelector('input[name="locality"]');
            const pincodeInput = document.querySelector('input[name="pincode"]');
            const addrTextarea = document.getElementById('profileAddressInput');

            if (!isCoarse) {
                if (cityInput && cityPart) cityInput.value = cityPart;
                if (localityInput && areaPart) localityInput.value = areaPart;
                if (pincodeInput && pincodePart) pincodeInput.value = pincodePart;
                showSelloraxToast(`Exact GPS pin captured (±${accuracy ?? '?'}m)! Click "Save Address & Changes".`, 'success');
            } else {
                showSelloraxToast(`Device returned a coarse network estimate (±${accuracy}m). On desktop/Wi-Fi, switch to "GMap Link" or "Type Address" for exact accuracy.`, 'error');
            }
        } catch (err) {
            showSelloraxToast('GPS pin captured! Click "Save Address & Changes" to save.', 'success');
        }
    }

    async function confirmAndDetectExactLocation() {
        closeLiveLocationConfirm();

        if (!navigator.geolocation) {
            showSelloraxToast('GPS location is not supported by your browser.', 'error');
            return;
        }

        const btn = document.getElementById('shareLiveLocationBtn');
        const originalHtml = btn ? btn.innerHTML : '';
        if (btn) {
            btn.disabled = true;
            btn.classList.add('opacity-75', 'cursor-not-allowed');
            btn.innerHTML = '<span class="material-symbols-outlined text-[18px] animate-spin">refresh</span><span>Locking Exact GPS...</span>';
        }

        const restoreBtn = () => {
            if (btn) {
                btn.disabled = false;
                btn.classList.remove('opacity-75', 'cursor-not-allowed');
                btn.innerHTML = originalHtml;
            }
        };

        let bestPosition = null;
        let finished = false;
        let watchId = null;

        const finishWithBest = async () => {
            if (finished) return;
            finished = true;
            if (watchId !== null) {
                navigator.geolocation.clearWatch(watchId);
            }
            if (bestPosition) {
                await applyDetectedPosition(bestPosition);
            } else {
                showSelloraxToast('Could not lock GPS location. Please type your address or paste a Google Maps link.', 'error');
            }
            restoreBtn();
        };

        // Watch for up to 6.5s to get the highest-accuracy GPS fix instead of accepting the first coarse IP/tower guess
        const timer = setTimeout(finishWithBest, 6500);

        watchId = navigator.geolocation.watchPosition(
            (position) => {
                if (!bestPosition || (position.coords.accuracy || 99999) < (bestPosition.coords.accuracy || 99999)) {
                    bestPosition = position;
                }
                if (position.coords.accuracy && position.coords.accuracy <= 35) {
                    clearTimeout(timer);
                    finishWithBest();
                }
            },
            (error) => {
                if (!bestPosition) {
                    clearTimeout(timer);
                    finished = true;
                    if (watchId !== null) navigator.geolocation.clearWatch(watchId);
                    restoreBtn();
                    showSelloraxToast('Location permission denied or unavailable. Please type your address or paste a Google Maps link.', 'error');
                }
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
        );
    }

    document.addEventListener('DOMContentLoaded', function() {
        const initialMode = document.getElementById('addressModeInput')?.value || 'manual';
        selectAddressMode(initialMode, false);

        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('return_to') || window.location.hash === '#addressSection') {
            const addrEl = document.getElementById('addressSection');
            if (addrEl) {
                addrEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    });
</script>
@endsection
