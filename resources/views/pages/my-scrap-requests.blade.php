@extends('layouts.app')

@section('title', 'My Scrap Sell Requests - Sellorax')

@section('content')
<div class="min-h-[80vh] bg-surface-container-low/40 py-10 sm:py-16">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb & Top Bar -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div>
                <nav class="flex items-center gap-2 text-xs font-semibold text-slate-text-subtle mb-2">
                    <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    <a href="{{ route('profile') }}" class="hover:text-primary transition-colors">Profile</a>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    <span class="text-on-surface">Scrap Requests</span>
                </nav>
                <h1 class="text-2xl sm:text-3xl font-headline font-bold text-on-surface">Your Appliance Scrap Requests</h1>
                <p class="text-xs sm:text-sm text-slate-text-subtle mt-1">Track your scrap trade-in quotes, doorstep inspection, and payout status</p>
            </div>

            <!-- Activity Tabs -->
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('purchase-history') }}" class="px-3.5 py-2 rounded-xl bg-surface-container-lowest text-slate-600 hover:text-on-surface text-xs font-semibold border border-slate-200/80 transition-all">
                    Buy Orders
                </a>
                <a href="{{ route('my-scrap-requests') }}" class="px-3.5 py-2 rounded-xl bg-primary text-white text-xs font-bold shadow-xs transition-all">
                    Scrap Requests
                </a>
                <a href="{{ route('my-service-requests') }}" class="px-3.5 py-2 rounded-xl bg-surface-container-lowest text-slate-600 hover:text-on-surface text-xs font-semibold border border-slate-200/80 transition-all">
                    Service Requests
                </a>
            </div>
        </div>

        @if($scrapRequests->isEmpty())
            <!-- Clean Empty State (Apple Style) -->
            <div class="bg-surface-container-lowest rounded-3xl p-12 sm:p-16 text-center border border-slate-200/80 shadow-[0_4px_24px_rgba(0,0,0,0.04)]">
                <div class="w-20 h-20 mx-auto rounded-3xl bg-slate-50 flex items-center justify-center text-slate-400 mb-5 border border-slate-100 shadow-inner">
                    <span class="material-symbols-outlined text-[40px]">recycling</span>
                </div>
                <h3 class="text-lg font-headline font-bold text-on-surface">No scrap requests yet</h3>
                <p class="text-xs sm:text-sm text-slate-text-subtle max-w-md mx-auto mt-1.5 mb-6">
                    You haven't scheduled any scrap appliance pickups yet. Sell your old AC, Fridge, TV or Washing Machine with instant doorstep payout in Chennai!
                </p>
                <a href="{{ route('sell-scrap') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-primary text-white text-sm font-headline font-bold hover:bg-brand-green-deep transition-all shadow-md active:scale-[0.98]">
                    <span class="material-symbols-outlined text-[18px]">add_circle</span>
                    <span>Sell Scrap Appliance Now</span>
                </a>
            </div>
        @else
            <!-- Scrap Requests List -->
            <div class="space-y-6">
                @foreach($scrapRequests as $req)
                    <div class="bg-surface-container-lowest rounded-3xl border border-slate-200/80 shadow-[0_4px_24px_rgba(0,0,0,0.04)] overflow-hidden transition-all hover:shadow-[0_8px_30px_rgba(0,0,0,0.06)]">
                        
                        <!-- Header -->
                        <div class="p-5 sm:p-6 bg-slate-50/60 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-brand-green-surface text-primary flex items-center justify-center font-bold">
                                    <span class="material-symbols-outlined text-[20px]">recycling</span>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Booking ID</span>
                                        <span class="font-headline font-bold text-sm text-on-surface">{{ $req->request_number }}</span>
                                    </div>
                                    <div class="text-xs text-slate-500 mt-0.5">
                                        Submitted on {{ $req->created_at->format('d M Y, h:i A') }}
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <!-- Dynamic Status Badge reflecting Admin Updates -->
                                @php
                                    $st = strtolower($req->status ?? 'pending');
                                @endphp
                                @if(str_contains($st, 'completed') || str_contains($st, 'paid'))
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold border border-emerald-200">
                                        <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                        Completed & Paid
                                    </span>
                                @elseif(str_contains($st, 'sched') || str_contains($st, 'inspect') || str_contains($st, 'assign'))
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-100 text-blue-800 text-xs font-bold border border-blue-200">
                                        <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                                        {{ $req->status }}
                                    </span>
                                @elseif(str_contains($st, 'cancel') || str_contains($st, 'reject'))
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-100 text-red-800 text-xs font-bold border border-red-200">
                                        <span class="w-2 h-2 rounded-full bg-red-600"></span>
                                        Cancelled
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold border border-amber-200">
                                        <span class="w-2 h-2 rounded-full bg-amber-600 animate-pulse"></span>
                                        Pending Admin Review
                                    </span>
                                @endif

                                <div class="text-right">
                                    <div class="text-[10px] uppercase font-bold text-slate-400">Locked Quote</div>
                                    <div class="text-sm font-headline font-black text-brand-green-deep">₹{{ number_format($req->quote_amount, 2) }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Body -->
                        <div class="p-5 sm:p-6">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="space-y-1">
                                    <h4 class="font-headline font-bold text-base text-on-surface">{{ $req->product_name }}</h4>
                                    <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
                                        <span class="px-2 py-0.5 rounded-md bg-slate-100 font-semibold text-slate-700">Size: {{ $req->size }}</span>
                                        <span>•</span>
                                        <span class="px-2 py-0.5 rounded-md bg-slate-100 font-semibold text-slate-700">Brand: {{ $req->brand }}</span>
                                        <span>•</span>
                                        <span>Preferred Slot: <strong>{{ $req->pickup_slot ?? 'Morning' }}</strong></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="px-5 sm:px-6 py-4 bg-slate-50/40 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px] text-slate-400">home_pin</span>
                                <span>Pickup at: <strong>{{ $req->locality }}, {{ $req->pincode }}</strong> ({{ $req->address ?? 'Chennai Service Area' }})</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px] text-emerald-600">payments</span>
                                <span>Spot UPI / Cash on Handover</span>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>
        @endif

    </div>
</div>
@endsection
