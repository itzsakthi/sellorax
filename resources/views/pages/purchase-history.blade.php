@extends('layouts.app')

@section('title', 'My Orders & Purchases - Sellorax')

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
                    <span class="text-on-surface">Purchase History</span>
                </nav>
                <h1 class="text-2xl sm:text-3xl font-headline font-bold text-on-surface">Your Orders & Purchases</h1>
                <p class="text-xs sm:text-sm text-slate-text-subtle mt-1">Review your confirmed refurbished appliance orders in Chennai</p>
            </div>

            <!-- Activity Tabs -->
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('purchase-history') }}" class="px-3.5 py-2 rounded-xl bg-primary text-white text-xs font-bold shadow-xs transition-all">
                    Buy Orders
                </a>
                <a href="{{ route('my-scrap-requests') }}" class="px-3.5 py-2 rounded-xl bg-surface-container-lowest text-slate-600 hover:text-on-surface text-xs font-semibold border border-slate-200/80 transition-all">
                    Scrap Requests
                </a>
                <a href="{{ route('my-service-requests') }}" class="px-3.5 py-2 rounded-xl bg-surface-container-lowest text-slate-600 hover:text-on-surface text-xs font-semibold border border-slate-200/80 transition-all">
                    Service Requests
                </a>
            </div>
        </div>

        @if($orders->isEmpty())
            <!-- Clean Empty State (Apple Style) -->
            <div class="bg-surface-container-lowest rounded-3xl p-12 sm:p-16 text-center border border-slate-200/80 shadow-[0_4px_24px_rgba(0,0,0,0.04)]">
                <div class="w-20 h-20 mx-auto rounded-3xl bg-slate-50 flex items-center justify-center text-slate-400 mb-5 border border-slate-100 shadow-inner">
                    <span class="material-symbols-outlined text-[40px]">shopping_bag</span>
                </div>
                <h3 class="text-lg font-headline font-bold text-on-surface">No purchases yet</h3>
                <p class="text-xs sm:text-sm text-slate-text-subtle max-w-md mx-auto mt-1.5 mb-6">
                    You haven't placed any refurbished product orders yet. Explore our verified appliances with standard warranty and free Chennai delivery!
                </p>
                <a href="{{ route('buy-product') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-primary text-white text-sm font-headline font-bold hover:bg-brand-green-deep transition-all shadow-md active:scale-[0.98]">
                    <span class="material-symbols-outlined text-[18px]">storefront</span>
                    <span>Explore Buy Products</span>
                </a>
            </div>
        @else
            <!-- Orders List -->
            <div class="space-y-6">
                @foreach($orders as $order)
                    <div class="bg-surface-container-lowest rounded-3xl border border-slate-200/80 shadow-[0_4px_24px_rgba(0,0,0,0.04)] overflow-hidden transition-all hover:shadow-[0_8px_30px_rgba(0,0,0,0.06)]">
                        
                        <!-- Order Header -->
                        <div class="p-5 sm:p-6 bg-slate-50/60 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center font-bold">
                                    <span class="material-symbols-outlined text-[20px]">receipt_long</span>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Order ID</span>
                                        <span class="font-headline font-bold text-sm text-on-surface">{{ $order->order_number }}</span>
                                    </div>
                                    <div class="text-xs text-slate-500 mt-0.5">
                                        Placed on {{ $order->created_at->format('d M Y, h:i A') }}
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <!-- Status Badge -->
                                @php
                                    $st = strtolower($order->order_status ?? 'pending');
                                @endphp
                                @if($st === 'completed')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold border border-emerald-200">
                                        <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                        Completed
                                    </span>
                                @elseif($st === 'rejected')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-100 text-red-800 text-xs font-bold border border-red-200">
                                        <span class="w-2 h-2 rounded-full bg-red-600"></span>
                                        Cancelled
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold border border-amber-200">
                                        <span class="w-2 h-2 rounded-full bg-amber-600 animate-pulse"></span>
                                        Pending Confirmation
                                    </span>
                                @endif

                                <div class="text-right">
                                    <div class="text-[10px] uppercase font-bold text-slate-400">Total</div>
                                    <div class="text-sm font-headline font-black text-on-surface">₹{{ number_format($order->total_amount, 2) }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Order Items List -->
                        <div class="p-5 sm:p-6 divide-y divide-slate-100">
                            @foreach($order->items as $item)
                                <div class="py-4 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-4">
                                        @if($item->image)
                                            <img src="{{ $item->image }}" alt="{{ $item->product_name }}" class="w-14 h-14 rounded-2xl object-cover bg-slate-100 border border-slate-200 flex-shrink-0" onerror="this.src='https://placehold.co/100x100?text=Appliance';">
                                        @else
                                            <div class="w-14 h-14 rounded-2xl bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 flex-shrink-0">
                                                <span class="material-symbols-outlined text-[24px]">devices</span>
                                            </div>
                                        @endif
                                        <div>
                                            <h4 class="font-headline font-bold text-sm text-on-surface">{{ $item->product_name }}</h4>
                                            <p class="text-xs text-slate-text-subtle mt-0.5">
                                                <span>{{ $item->size_name }}</span>
                                                <span class="mx-1">•</span>
                                                <span>Qty: {{ $item->quantity }}</span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="text-right flex-shrink-0">
                                        <span class="font-headline font-bold text-sm text-on-surface">₹{{ number_format($item->price * $item->quantity, 2) }}</span>
                                        <div class="text-[11px] text-slate-400">₹{{ number_format($item->price, 2) }} each</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Order Footer Delivery Info -->
                        <div class="px-5 sm:px-6 py-4 bg-slate-50/40 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px] text-slate-400">local_shipping</span>
                                <span>Delivery to: <strong>{{ $order->locality }}, {{ $order->pincode }}</strong> ({{ $order->shipping_address }})</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px] text-emerald-600">call</span>
                                <span>Contact: {{ $order->phone }}</span>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>
        @endif

    </div>
</div>
@endsection
