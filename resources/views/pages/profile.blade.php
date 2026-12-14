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
                <input type="hidden" name="return_to" value="{{ request('return_to', session('profile_return_to')) }}">
                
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

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold text-slate-700">Doorstep Delivery & Service Address <span class="text-red-500">*</span></label>
                        @if(empty($user->address))
                            <span class="text-[11px] font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded">Address Required for Orders</span>
                        @endif
                    </div>
                    <textarea name="address" rows="3" required placeholder="Door / Flat No, Apartment Name, Street, Landmark" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border {{ empty($user->address) ? 'border-amber-400 bg-amber-50/20' : 'border-slate-200' }} text-sm font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">{{ old('address', $user->address) }}</textarea>
                    <p class="text-[11px] text-slate-400 mt-1">Our technician and delivery team in Chennai uses this exact address for doorstep operations.</p>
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('return_to') || window.location.hash === '#addressSection') {
            const addrEl = document.getElementById('addressSection');
            if (addrEl) {
                addrEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                const addrInput = addrEl.querySelector('textarea[name="address"]');
                if (addrInput) addrInput.focus();
            }
        }
    });
</script>
@endsection
