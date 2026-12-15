<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#006a34">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sellorax - Sell Scrap & Buy Certified Refurbished Electronics')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('sellorax_logo.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('sellorax_logo.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">

    <!-- Tailwind CSS with Extended sellorax Palette -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#006a34",
                        "primary-container": "#268549",
                        "primary-fixed": "#9af7af",
                        "on-primary": "#ffffff",
                        "on-primary-container": "#f6fff3",
                        "brand-green-deep": "#1F6B3B",
                        "brand-green-surface": "#E8F9EB",
                        "secondary": "#506600",
                        "secondary-container": "#cbf15f",
                        "secondary-fixed": "#cbf15f",
                        "on-secondary-fixed": "#161f00",
                        "on-secondary-container": "#556d00",
                        "brand-lime-muted": "#8BA829",
                        "tertiary": "#825100",
                        "tertiary-container": "#a36700",
                        "tertiary-fixed": "#ffddb8",
                        "on-tertiary": "#ffffff",
                        "on-tertiary-fixed": "#2a1700",
                        "surface": "#faf8ff",
                        "surface-subtle": "#F8FAFC",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#f2f3ff",
                        "surface-container": "#eaedff",
                        "surface-container-high": "#e2e7ff",
                        "surface-variant": "#dae2fd",
                        "on-surface": "#131b2e",
                        "on-surface-variant": "#3f4940",
                        "slate-text-body": "#334155",
                        "slate-text-subtle": "#64748B",
                        "border-neutral": "#E2E8F0"
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        headline: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
                    }
                }
            }
        };
    </script>

    <style>
        html {
            overflow-x: hidden !important;
            width: 100% !important;
            max-width: 100vw !important;
            -webkit-text-size-adjust: 100%;
        }
        body {
            overflow-x: hidden !important;
            width: 100% !important;
            max-width: 100vw !important;
            position: relative;
            margin: 0;
            padding: 0;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
            user-select: none;
        }
        .material-symbols-outlined.fill-1 {
            font-variation-settings: 'FILL' 1;
        }
        select.appearance-none {
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
            background-image: none !important;
        }
        /* Custom sleek scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Seamless Continuous Running Marquee */
        @keyframes marqueeScroll {
            0% {
                transform: translateX(0%);
            }
            100% {
                transform: translateX(-50%);
            }
        }
        .marquee-track {
            display: flex;
            width: max-content;
            animation: marqueeScroll 28s linear infinite;
        }
        .marquee-track:hover {
            animation-play-state: paused;
        }

        /* Lighthouse Light Beam Effect */
        @keyframes lighthouseBeam {
            0% {
                transform: translateX(-150%) skewX(-25deg);
                opacity: 0;
            }
            20% {
                opacity: 0.6;
            }
            60% {
                opacity: 0.8;
            }
            100% {
                transform: translateX(350%) skewX(-25deg);
                opacity: 0;
            }
        }
        .lighthouse-beam {
            position: absolute;
            top: 0;
            bottom: 0;
            width: 30%;
            background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.45) 50%, transparent 100%);
            pointer-events: none;
            animation: lighthouseBeam 4s cubic-bezier(0.4, 0, 0.2, 1) infinite;
        }

        /* Subtle Attention Blink + Shake for Floating WhatsApp Icon */
        @keyframes whatsappBlinkShake {
            0%, 76%, 100% {
                transform: translate3d(0, 0, 0) rotate(0deg) scale(1);
                box-shadow: 0 10px 25px rgba(37, 211, 102, 0.38);
            }
            80% {
                transform: translate3d(0, -2px, 0) rotate(-8deg) scale(1.06);
                box-shadow: 0 0 0 6px rgba(37, 211, 102, 0.28), 0 12px 28px rgba(37, 211, 102, 0.55);
            }
            84% {
                transform: translate3d(0, -2px, 0) rotate(8deg) scale(1.06);
            }
            88% {
                transform: translate3d(0, -1px, 0) rotate(-6deg) scale(1.04);
            }
            92% {
                transform: translate3d(0, 0, 0) rotate(5deg) scale(1.02);
            }
            96% {
                transform: translate3d(0, 0, 0) rotate(-2deg) scale(1);
            }
        }
        .whatsapp-attract {
            animation: whatsappBlinkShake 3.4s ease-in-out infinite;
        }
        @media (prefers-reduced-motion: reduce) {
            .whatsapp-attract {
                animation: none !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-surface font-sans text-on-surface antialiased flex flex-col min-h-screen selection:bg-brand-green-surface selection:text-primary overflow-x-hidden">

    <!-- Global Outside Chennai Alert Banner (Hidden when verified Chennai) -->
    <div id="outsideChennaiBanner" class="hidden bg-amber-500/10 border-b border-amber-200 text-amber-900 px-4 py-2 text-xs md:text-sm font-medium z-40 transition-all">
        <div class="max-w-7xl mx-auto flex items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px] text-amber-700">info</span>
                <span>Browsing Mode: Doorstep pickup and buying/selling are currently exclusive to <strong>Chennai (600xxx)</strong>. You are welcome to browse all products and rates!</span>
            </div>
            <button onclick="openLocationModal()" class="underline font-semibold hover:text-amber-950 flex-shrink-0">Change Pincode</button>
        </div>
    </div>

    <!-- Header -->
    <header id="siteMainHeader" class="sticky top-0 z-40 bg-white/85 backdrop-blur-xl border-b border-emerald-200/60 shadow-[0_4px_20px_rgba(0,106,52,0.06)] transition-all duration-300 w-full overflow-x-clip">
        <div class="max-w-7xl mx-auto h-16 sm:h-20 px-2 sm:px-6 lg:px-8 flex items-center justify-between gap-1 sm:gap-4 w-full">
            
            <!-- Left: Mobile Menu Toggle + Logo + City Selector -->
            <div class="flex items-center gap-1 sm:gap-2.5 min-w-0">
                <!-- Mobile Hamburger Button -->
                <button id="mobileMenuBtn" aria-label="Open navigation menu" class="xl:hidden p-1.5 rounded-xl text-on-surface-variant hover:bg-surface-container transition-colors focus:outline-none flex-shrink-0">
                    <span class="material-symbols-outlined text-[24px]">menu</span>
                </button>

                <!-- Brand Logo (Sellorax) - clean, compact, official logo alone -->
                <a href="{{ route('home') }}" class="flex items-center flex-shrink-0" aria-label="Sellorax Home">
                    <img src="{{ asset('sellorax_logo.png') }}" onerror="this.onerror=null;this.src='{{ asset('sellorax_logo.jpg') }}';" alt="Sellorax Logo" class="h-7 sm:h-9 w-auto max-h-9 object-contain transition-transform hover:scale-[1.02]" />
                </a>

                <!-- City / Pincode Selector Pill (Apple style, compact on mobile) -->
                <button onclick="openLocationModal()" class="flex items-center gap-0.5 sm:gap-1.5 px-2 sm:px-3 py-1 rounded-full bg-surface-container-low hover:bg-surface-container text-on-surface transition-all text-[11px] sm:text-xs font-semibold border border-slate-200/60 shadow-xs whitespace-nowrap min-w-0 flex-shrink">
                    <span class="material-symbols-outlined text-[14px] sm:text-[16px] text-primary flex-shrink-0">location_on</span>
                    <span id="headerCityLabel" class="truncate max-w-[48px] xs:max-w-[70px] sm:max-w-[120px] font-semibold">Select City</span>
                    <span class="material-symbols-outlined text-[13px] text-slate-text-subtle flex-shrink-0">keyboard_arrow_down</span>
                </button>
            </div>

            <!-- Center: 6 Main Navigation Links (Strictly Single Line, Sell Scrap 2nd, Buy Product 3rd) -->
            <nav class="hidden xl:flex items-center gap-1 2xl:gap-2 font-headline text-sm 2xl:text-base font-bold text-on-surface-variant flex-shrink-0">
                <a href="{{ route('home') }}" class="whitespace-nowrap px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('home') ? 'bg-brand-green-surface text-primary font-bold shadow-xs' : 'hover:text-primary hover:bg-emerald-50' }}">Home</a>
                <a href="{{ route('sell-scrap') }}" class="whitespace-nowrap px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('sell-scrap') || request()->routeIs('product-show*') ? 'bg-brand-green-surface text-primary font-bold shadow-xs' : 'hover:text-primary hover:bg-emerald-50' }}">Sell Scrap</a>
                
                <!-- Buy Product with 2 Subcategories Dropdown -->
                <div class="relative group inline-block">
                    <a href="{{ route('buy-product') }}" class="whitespace-nowrap px-3 py-2 rounded-xl transition-colors flex items-center gap-1 {{ request()->routeIs('buy-product*') ? 'bg-brand-green-surface text-primary font-bold shadow-xs' : 'hover:text-primary hover:bg-emerald-50' }}">
                        <span>Buy Product</span>
                        <span class="material-symbols-outlined text-[16px] text-slate-400 group-hover:text-primary group-hover:rotate-180 transition-transform">keyboard_arrow_down</span>
                    </a>
                    <!-- Apple-style Subcategory Dropdown Panel -->
                    <div class="absolute top-full left-0 mt-1 w-60 p-2 bg-white/95 backdrop-blur-xl rounded-2xl shadow-xl border border-slate-200/80 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                        <a href="{{ route('buy-product', ['type' => 'second_hand']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold text-slate-700 hover:bg-brand-green-surface hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-[20px] text-emerald-600">recycling</span>
                            <div>
                                <div class="font-bold text-slate-900">2nd Hand / Refurbished</div>
                                <div class="text-[10px] text-slate-400 font-normal">Certified refurbished</div>
                            </div>
                        </a>
                        <a href="{{ route('buy-product', ['type' => 'clearance']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold text-slate-700 hover:bg-amber-50 hover:text-amber-800 transition-colors mt-1">
                            <span class="material-symbols-outlined text-[20px] text-amber-600">local_offer</span>
                            <div>
                                <div class="font-bold text-slate-900 flex items-center gap-1.5">
                                    <span>Clearance Stock</span>
                                    <span class="px-1.5 py-0.2 bg-amber-100 text-amber-800 text-[9px] rounded font-bold uppercase">Deals</span>
                                </div>
                                <div class="text-[10px] text-slate-400 font-normal">Surplus inventory discounts</div>
                            </div>
                        </a>
                    </div>
                </div>

                <a href="{{ route('service-request') }}" class="whitespace-nowrap px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('service-request') ? 'bg-brand-green-surface text-primary font-bold shadow-xs' : 'hover:text-primary hover:bg-emerald-50' }}">Service Request</a>
                <a href="{{ route('about-us') }}" class="whitespace-nowrap px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('about-us') ? 'bg-brand-green-surface text-primary font-bold shadow-xs' : 'hover:text-primary hover:bg-emerald-50' }}">About us</a>
                <a href="{{ route('contact-us') }}" class="whitespace-nowrap px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('contact-us') ? 'bg-brand-green-surface text-primary font-bold shadow-xs' : 'hover:text-primary hover:bg-emerald-50' }}">Contact us</a>
            </nav>

            <!-- Right: Login / Profile + Cart (Guaranteed in-bounds on all devices) -->
            <div class="flex items-center gap-1.5 sm:gap-3 flex-shrink-0 whitespace-nowrap">
                @php
                    $navCartCount = 0;
                    try {
                        $sId = session('cart_session_id');
                        $uId = auth()->id() ?? session('user_id');
                        if ($sId || $uId) {
                            $navCartCount = \App\Models\CartItem::where(function($q) use ($sId, $uId) {
                                if ($sId) $q->where('session_id', $sId);
                                if ($uId) $q->orWhere('user_id', $uId);
                            })->sum('quantity');
                        }
                    } catch (\Exception $e) {
                        $navCartCount = 0;
                    }
                @endphp

                <!-- Login Button / Profile Trigger with Quick Logout -->
                <div id="authHeaderContainer" class="flex items-center gap-1 sm:gap-2">
                    @if(auth()->check() || session('user_id'))
                        <a href="{{ route('profile') }}" id="headerAuthProfileLink" class="flex items-center gap-1 px-2.5 sm:px-4 py-1.5 sm:py-2 rounded-xl bg-primary text-on-primary text-xs sm:text-sm font-headline font-semibold hover:bg-brand-green-deep transition-all shadow-sm active:scale-95 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[16px] sm:text-[18px]">account_circle</span>
                            <span id="headerUserLabel" class="truncate max-w-[55px] xs:max-w-[70px] sm:max-w-[120px]">{{ auth()->user()->name ?? session('user_name', 'Profile') }}</span>
                        </a>
                        <form action="{{ route('auth.logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" title="Sign Out" class="p-1.5 sm:p-2 rounded-xl bg-surface-container-low hover:bg-red-50 text-slate-500 hover:text-red-600 transition-all border border-slate-200/60 active:scale-95" aria-label="Sign Out">
                                <span class="material-symbols-outlined text-[16px] sm:text-[18px]">logout</span>
                            </button>
                        </form>
                    @else
                        <button onclick="handleAuthAction()" id="headerAuthBtn" class="flex items-center gap-1 px-2.5 sm:px-4 py-1.5 sm:py-2 rounded-xl bg-primary text-on-primary text-xs sm:text-sm font-headline font-semibold hover:bg-brand-green-deep transition-all shadow-sm active:scale-95 whitespace-nowrap">
                            <span class="material-symbols-outlined text-[16px] sm:text-[18px]">verified_user</span>
                            <span id="headerUserLabel">Login</span>
                        </button>
                    @endif
                </div>

                <!-- Cart Button -->
                <a href="{{ route('cart') }}" class="relative p-1.5 sm:p-2.5 rounded-xl text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors flex items-center justify-center border border-slate-200/60 flex-shrink-0" aria-label="View shopping cart">
                    <span class="material-symbols-outlined text-[20px] sm:text-[24px]">shopping_cart</span>
                    <span id="cartCountBadge" class="absolute -top-1 -right-1 bg-brand-green-deep text-on-primary text-[9px] sm:text-[10px] font-bold rounded-full w-4 h-4 sm:w-5 sm:h-5 flex items-center justify-center ring-2 ring-white shadow-xs">{{ $navCartCount }}</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation Drawer (Sidebar from Left) -->
    <div id="mobileSidebarDrawer" class="fixed inset-0 z-50 pointer-events-none transition-opacity duration-300 opacity-0">
        <!-- Backdrop -->
        <div id="mobileDrawerBackdrop" class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity"></div>
        
        <!-- Sliding Panel -->
        <aside id="mobileDrawerPanel" class="absolute top-0 bottom-0 left-0 w-80 max-w-[85vw] bg-surface-container-lowest shadow-2xl flex flex-col justify-between transform -translate-x-full transition-transform duration-300 ease-out z-10 overflow-y-auto">
            <div>
                <!-- Drawer Header -->
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <img src="{{ asset('sellorax_logo.png') }}" onerror="this.onerror=null;this.src='{{ asset('sellorax_logo.jpg') }}';" alt="Sellorax Logo" class="h-8 w-auto max-h-8 object-contain" />
                        <span class="font-headline font-black text-xl text-on-surface tracking-tight">Sellorax</span>
                    </a>
                    <button id="closeMobileDrawerBtn" class="p-2 rounded-xl text-slate-500 hover:bg-slate-100">
                        <span class="material-symbols-outlined text-[24px]">close</span>
                    </button>
                </div>

                <!-- Current Location Info Card -->
                <div class="p-4 mx-4 mt-4 rounded-xl bg-surface-container-low border border-slate-200/60">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-text-subtle font-medium uppercase tracking-wider">Service Location</span>
                        <button onclick="openLocationModal()" class="text-xs text-primary font-bold hover:underline">Change</button>
                    </div>
                    <div class="flex items-center gap-2 mt-1.5">
                        <span class="material-symbols-outlined text-primary text-[20px]">location_on</span>
                        <span class="font-headline font-bold text-sm text-on-surface truncate" id="mobileDrawerCityLabel">Select City</span>
                    </div>
                </div>

                <!-- Nav Menu Links (Sell Scrap 2nd, Buy Product 3rd) -->
                <nav class="p-4 space-y-1 font-headline font-semibold text-sm">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('home') ? 'bg-brand-green-surface text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
                        <span class="material-symbols-outlined text-[20px]">home</span>
                        <span>Home</span>
                    </a>
                    <a href="{{ route('sell-scrap') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('sell-scrap') ? 'bg-brand-green-surface text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
                        <span class="material-symbols-outlined text-[20px]">recycling</span>
                        <span>Sell Scrap Appliance</span>
                    </a>
                    <!-- Buy Product with Subcategories Accordion in Mobile Drawer -->
                    <div class="space-y-1">
                        <div class="flex items-center justify-between px-4 py-3 rounded-xl {{ request()->routeIs('buy-product*') ? 'bg-brand-green-surface text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
                            <a href="{{ route('buy-product') }}" class="flex items-center gap-3 flex-1">
                                <span class="material-symbols-outlined text-[20px]">shopping_bag</span>
                                <span>Buy Product</span>
                            </a>
                        </div>
                        <div class="pl-11 pr-3 space-y-1 py-1">
                            <a href="{{ route('buy-product', ['type' => 'second_hand']) }}" class="flex items-center gap-2 py-2 px-3 rounded-lg text-xs font-semibold text-slate-700 hover:bg-surface-container-low">
                                <span class="material-symbols-outlined text-[16px] text-emerald-600">recycling</span>
                                <span>2nd Hand Products</span>
                            </a>
                            <a href="{{ route('buy-product', ['type' => 'clearance']) }}" class="flex items-center gap-2 py-2 px-3 rounded-lg text-xs font-semibold text-slate-700 hover:bg-surface-container-low">
                                <span class="material-symbols-outlined text-[16px] text-amber-600">local_offer</span>
                                <span class="flex items-center gap-1.5">
                                    <span>Buy Clearance Stock</span>
                                    <span class="px-1 py-0.2 bg-amber-100 text-amber-800 text-[9px] rounded font-bold uppercase">Deals</span>
                                </span>
                            </a>
                        </div>
                    </div>
                    <a href="{{ route('service-request') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('service-request') ? 'bg-brand-green-surface text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
                        <span class="material-symbols-outlined text-[20px]">build_circle</span>
                        <span>Service Request</span>
                    </a>
                    <a href="{{ route('about-us') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('about-us') ? 'bg-brand-green-surface text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
                        <span class="material-symbols-outlined text-[20px]">corporate_fare</span>
                        <span>About us</span>
                    </a>
                    <a href="{{ route('contact-us') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('contact-us') ? 'bg-brand-green-surface text-primary font-bold' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
                        <span class="material-symbols-outlined text-[20px]">support_agent</span>
                        <span>Contact us</span>
                    </a>
                    <a href="{{ route('cart') }}" class="flex items-center justify-between px-4 py-3 rounded-xl text-on-surface-variant hover:bg-surface-container-low">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-[20px]">shopping_cart</span>
                            <span>My Cart</span>
                        </div>
                        <span class="bg-primary text-white text-xs px-2 py-0.5 rounded-full font-bold">{{ $navCartCount }}</span>
                    </a>
                </nav>
            </div>

            <!-- Drawer Bottom Help -->
            <div class="p-5 border-t border-slate-100 bg-surface-subtle space-y-3">
                @if(auth()->check() || session('user_id'))
                    <a href="{{ route('profile') }}" class="w-full py-2.5 rounded-xl bg-primary text-white font-headline font-semibold text-sm flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">account_circle</span>
                        <span>My Account Profile</span>
                    </a>
                @else
                    <button onclick="handleAuthAction()" class="w-full py-2.5 rounded-xl bg-primary text-white font-headline font-semibold text-sm flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">lock</span>
                        <span>Sign In via Mobile OTP</span>
                    </button>
                @endif
                <div class="text-xs text-slate-text-subtle text-center space-y-1">
                    <p class="font-medium">Direct Hotline: <a href="tel:18001028828" class="text-primary font-bold">1800-102-8828</a></p>
                    <p>© 2026 sellorax. Chennai Operations.</p>
                </div>
            </div>
        </aside>
    </div>

    <!-- Main View Content -->
    <main class="flex-grow w-full">
        @yield('content')
    </main>

    <!-- Global Footer (Modern Eco-Green Responsive UI) -->
    <footer class="w-full relative overflow-hidden bg-gradient-to-br from-[#032617] via-[#053b23] to-[#021c11] text-emerald-50 border-t border-emerald-500/30 mt-14">
        <!-- Subtle Ambient Emerald Glows -->
        <div class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-emerald-400/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -right-24 w-96 h-96 rounded-full bg-secondary-container/10 blur-3xl"></div>

        <!-- 4-Pillar Trust Ribbon -->
        <div class="relative z-10 bg-gradient-to-r from-[#064e2e]/90 via-[#0a6b3f]/85 to-[#064e2e]/90 py-6 border-b border-emerald-400/20 backdrop-blur-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="flex items-center gap-3.5 p-3.5 rounded-2xl bg-white/[0.08] border border-emerald-300/15 hover:bg-white/[0.13] transition-all duration-300">
                    <div class="w-11 h-11 rounded-xl bg-secondary-container text-on-secondary-fixed flex items-center justify-center flex-shrink-0 shadow-sm">
                        <span class="material-symbols-outlined text-[22px]">local_shipping</span>
                    </div>
                    <div>
                        <div class="font-headline font-bold text-xs sm:text-sm text-white">Doorstep Pickup</div>
                        <div class="text-[11px] text-emerald-100/80">Fast evaluation in Chennai</div>
                    </div>
                </div>
                <div class="flex items-center gap-3.5 p-3.5 rounded-2xl bg-white/[0.08] border border-emerald-300/15 hover:bg-white/[0.13] transition-all duration-300">
                    <div class="w-11 h-11 rounded-xl bg-secondary-container text-on-secondary-fixed flex items-center justify-center flex-shrink-0 shadow-sm">
                        <span class="material-symbols-outlined text-[22px]">payments</span>
                    </div>
                    <div>
                        <div class="font-headline font-bold text-xs sm:text-sm text-white">Instant Payout</div>
                        <div class="text-[11px] text-emerald-100/80">On-spot UPI & bank transfer</div>
                    </div>
                </div>
                <div class="flex items-center gap-3.5 p-3.5 rounded-2xl bg-white/[0.08] border border-emerald-300/15 hover:bg-white/[0.13] transition-all duration-300">
                    <div class="w-11 h-11 rounded-xl bg-secondary-container text-on-secondary-fixed flex items-center justify-center flex-shrink-0 shadow-sm">
                        <span class="material-symbols-outlined text-[22px]">verified</span>
                    </div>
                    <div>
                        <div class="font-headline font-bold text-xs sm:text-sm text-white">ISO Certified Recycler</div>
                        <div class="text-[11px] text-emerald-100/80">100% eco-safe recycling</div>
                    </div>
                </div>
                <div class="flex items-center gap-3.5 p-3.5 rounded-2xl bg-white/[0.08] border border-emerald-300/15 hover:bg-white/[0.13] transition-all duration-300">
                    <div class="w-11 h-11 rounded-xl bg-secondary-container text-on-secondary-fixed flex items-center justify-center flex-shrink-0 shadow-sm">
                        <span class="material-symbols-outlined text-[22px]">sentiment_very_satisfied</span>
                    </div>
                    <div>
                        <div class="font-headline font-bold text-xs sm:text-sm text-white">4,00,000+ Orders</div>
                        <div class="text-[11px] text-emerald-100/80">Trusted circular electronics</div>
                    </div>
                </div>
            </div>
        </div>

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

        <!-- Main Footer Links Grid -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-10">
                <!-- Col 1: Logo & Social Icons -->
                <div class="space-y-4">
                    <a href="{{ route('home') }}" class="inline-flex items-center bg-white/95 px-3.5 py-2 rounded-2xl shadow-md hover:shadow-lg transition-shadow">
                        <img src="{{ asset('sellorax_logo.png') }}" onerror="this.onerror=null;this.src='{{ asset('sellorax_logo.jpg') }}';" alt="Sellorax Logo" class="h-8 w-auto max-h-8 object-contain" />
                    </a>
                    <p class="text-xs text-emerald-100/80 leading-relaxed max-w-xs">
                        Certified electronics trade-in, refurbished store & doorstep repair across Chennai. Building a cleaner, greener circular economy.
                    </p>

                    <!-- Social Media Links (Facebook, Instagram, LinkedIn) -->
                    <div class="pt-1">
                        <span class="text-[10px] font-headline font-bold text-secondary-container uppercase tracking-wider block mb-2.5">Connect With Us</span>
                        <div class="flex items-center gap-2.5">
                            <!-- Facebook -->
                            <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Follow Sellorax on Facebook" class="group/fb w-10 h-10 rounded-xl bg-white/10 hover:bg-[#1877F2] text-emerald-100 hover:text-white border border-emerald-300/20 hover:border-[#1877F2] flex items-center justify-center transition-all duration-300 shadow-xs hover:shadow-[0_8px_20px_rgba(24,119,242,0.35)] hover:-translate-y-0.5">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </a>

                            <!-- Instagram -->
                            <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Follow Sellorax on Instagram" class="group/insta w-10 h-10 rounded-xl bg-white/10 hover:bg-gradient-to-tr hover:from-[#F58529] hover:via-[#DD2A7B] hover:to-[#8134AF] text-emerald-100 hover:text-white border border-emerald-300/20 hover:border-transparent flex items-center justify-center transition-all duration-300 shadow-xs hover:shadow-[0_8px_20px_rgba(221,42,123,0.35)] hover:-translate-y-0.5">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                </svg>
                            </a>

                            <!-- LinkedIn -->
                            <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" aria-label="Follow Sellorax on LinkedIn" class="group/li w-10 h-10 rounded-xl bg-white/10 hover:bg-[#0A66C2] text-emerald-100 hover:text-white border border-emerald-300/20 hover:border-[#0A66C2] flex items-center justify-center transition-all duration-300 shadow-xs hover:shadow-[0_8px_20px_rgba(10,102,194,0.35)] hover:-translate-y-0.5">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                    <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Col 2: FAQs -->
                <div class="space-y-3">
                    <div>
                        <h3 class="font-headline font-bold text-sm text-white">FAQs</h3>
                        <div class="w-6 h-0.5 bg-secondary-container rounded-full mt-1"></div>
                    </div>
                    <ul class="space-y-2 text-xs text-emerald-100/80">
                        <li><a href="{{ route('faq') }}#valuation" class="hover:text-secondary-container hover:translate-x-0.5 inline-block transition-all">Valuation FAQs</a></li>
                        <li><a href="{{ route('faq') }}#pickup" class="hover:text-secondary-container hover:translate-x-0.5 inline-block transition-all">Doorstep Pickup in Chennai</a></li>
                        <li><a href="{{ route('faq') }}#pricing" class="hover:text-secondary-container hover:translate-x-0.5 inline-block transition-all">Price Guarantee & Payouts</a></li>
                        <li><a href="{{ route('faq') }}#refurbished" class="hover:text-secondary-container hover:translate-x-0.5 inline-block transition-all">Refurbished Quality Audit</a></li>
                        <li><a href="{{ route('faq') }}#corporate" class="hover:text-secondary-container hover:translate-x-0.5 inline-block transition-all">Bulk & Corporate Pickups</a></li>
                    </ul>
                </div>

                <!-- Col 3: Policies -->
                <div class="space-y-3">
                    <div>
                        <h3 class="font-headline font-bold text-sm text-white">Policies</h3>
                        <div class="w-6 h-0.5 bg-secondary-container rounded-full mt-1"></div>
                    </div>
                    <ul class="space-y-2 text-xs text-emerald-100/80">
                        <li><a href="{{ route('terms') }}" class="hover:text-secondary-container hover:translate-x-0.5 inline-block transition-all">Terms of Service</a></li>
                        <li><a href="{{ route('privacy') }}" class="hover:text-secondary-container hover:translate-x-0.5 inline-block transition-all">Privacy Policy</a></li>
                        <li><a href="{{ route('scrap-policy') }}" class="hover:text-secondary-container hover:translate-x-0.5 inline-block transition-all">Scrap Recycling Policy</a></li>
                        <li><a href="{{ route('refund-policy') }}" class="hover:text-secondary-container hover:translate-x-0.5 inline-block transition-all">Refund & Cancellation</a></li>
                        <li><a href="{{ route('warranty-policy') }}" class="hover:text-secondary-container hover:translate-x-0.5 inline-block transition-all">Warranty Policy</a></li>
                    </ul>
                </div>

                <!-- Col 4: Chennai Hub -->
                <div class="space-y-3">
                    <div>
                        <h3 class="font-headline font-bold text-sm text-white">Chennai Hub</h3>
                        <div class="w-6 h-0.5 bg-secondary-container rounded-full mt-1"></div>
                    </div>
                    <div class="space-y-2.5 text-xs text-emerald-100/85 bg-white/[0.06] border border-emerald-400/15 rounded-2xl p-4 backdrop-blur-sm">
                        <div class="flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-[17px] text-secondary-container flex-shrink-0 mt-0.5">location_on</span>
                            <span class="leading-relaxed">{{ env('SUPPORT_ADDRESS', 'No. 42, Mount Road, Anna Salai, Little Mount, Guindy, Chennai, Tamil Nadu 600032') }}</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[17px] text-secondary-container flex-shrink-0">call</span>
                            <a href="tel:{{ $waPhone }}" class="font-bold text-white hover:text-secondary-container transition-colors">{{ $displayPhone }}</a>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[17px] text-secondary-container flex-shrink-0">mail</span>
                            <a href="mailto:{{ env('SUPPORT_EMAIL', 'admin.sellorax@gmail.com') }}" class="hover:text-secondary-container transition-colors break-all">{{ env('SUPPORT_EMAIL', 'admin.sellorax@gmail.com') }}</a>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[17px] text-secondary-container flex-shrink-0">schedule</span>
                            <span>{{ env('SUPPORT_HOURS', 'Mon - Sun: 10:00 AM - 7:00 PM') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Sub-Footer -->
            <div class="mt-10 pt-6 border-t border-emerald-400/20 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-emerald-100/75 text-center md:text-left">
                <p>© {{ date('Y') }} Sellorax. All rights reserved. • Eco-Friendly Circular Tech</p>
                <div class="flex flex-wrap items-center justify-center gap-3">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-400/10 border border-emerald-400/20 text-emerald-100"><span class="material-symbols-outlined text-[15px] text-secondary-container">check_circle</span> R2:2013 & ISO 14001</span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-400/10 border border-emerald-400/20 text-emerald-100"><span class="material-symbols-outlined text-[15px] text-secondary-container">shield</span> 100% Data Destruction</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Location Modal (Chennai Geolocation & Pincode Selection) -->
    <div id="locationModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden transition-all">
        <div class="bg-surface-container-lowest rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all border border-slate-100">
            <!-- Modal Header -->
            <div class="p-6 bg-brand-green-surface border-b border-brand-green-surface flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-primary text-white flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">location_on</span>
                    </div>
                    <div>
                        <h3 class="font-headline font-bold text-base text-on-surface">Select Your Location</h3>
                        <p class="text-xs text-primary font-semibold">Service currently exclusive to Chennai</p>
                    </div>
                </div>
                <button onclick="closeLocationModal()" class="w-8 h-8 rounded-full bg-white/80 hover:bg-white flex items-center justify-center text-slate-600 transition-colors">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <div class="p-6 space-y-5">
                <p class="text-xs text-slate-text-body leading-relaxed">
                    Our spot cash payouts, and certified refurbished deliveries are active across <strong>Chennai (Tamil Nadu)</strong>. Enter your Chennai pincode or auto-detect your location below.
                </p>

                <!-- Detect Location Button -->
                <button onclick="detectUserLocation()" id="detectLocationBtn" class="w-full py-3 px-4 rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface font-headline font-semibold text-xs md:text-sm flex items-center justify-center gap-2 border border-slate-200/80 transition-all">
                    <span class="material-symbols-outlined text-primary text-[20px]">my_location</span>
                    <span>Detect My Current Location</span>
                </button>

                <div class="flex items-center gap-3">
                    <div class="h-px flex-1 bg-slate-200"></div>
                    <span class="text-xs text-slate-text-subtle font-medium uppercase">Or Enter Pincode</span>
                    <div class="h-px flex-1 bg-slate-200"></div>
                </div>

                <!-- Manual Pincode Input -->
                <div class="space-y-1.5">
                    <label for="pincodeInput" class="block text-xs font-semibold text-on-surface">Enter 6-Digit Pincode</label>
                    <div class="relative">
                        <input id="pincodeInput" type="text" maxlength="6" placeholder="e.g. 600028 or 600001" class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low border border-slate-200 text-sm font-semibold text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary uppercase tracking-wider" />
                        <button onclick="validateAndApplyPincode()" class="absolute right-1.5 top-1.5 bottom-1.5 px-3 rounded-lg bg-primary text-white text-xs font-bold hover:bg-brand-green-deep transition-colors">
                            Check
                        </button>
                    </div>
                    <p id="pincodeFeedback" class="text-xs font-medium hidden"></p>
                </div>

                <!-- Quick Chennai Landmark Pills -->
                <div class="space-y-2">
                    <span class="text-xs text-slate-text-subtle font-medium block">Popular Chennai Areas:</span>
                    <div class="flex flex-wrap gap-1.5">
                        <button onclick="setDirectLocation('T. Nagar, Chennai', '600017')" class="px-2.5 py-1 rounded-lg bg-surface-container-low hover:bg-surface-container text-xs font-medium text-slate-700 transition-colors">T. Nagar (600017)</button>
                        <button onclick="setDirectLocation('Velachery, Chennai', '600042')" class="px-2.5 py-1 rounded-lg bg-surface-container-low hover:bg-surface-container text-xs font-medium text-slate-700 transition-colors">Velachery (600042)</button>
                        <button onclick="setDirectLocation('Adyar, Chennai', '600020')" class="px-2.5 py-1 rounded-lg bg-surface-container-low hover:bg-surface-container text-xs font-medium text-slate-700 transition-colors">Adyar (600020)</button>
                        <button onclick="setDirectLocation('Anna Nagar, Chennai', '600040')" class="px-2.5 py-1 rounded-lg bg-surface-container-low hover:bg-surface-container text-xs font-medium text-slate-700 transition-colors">Anna Nagar (600040)</button>
                        <button onclick="setDirectLocation('Tambaram, Chennai', '600045')" class="px-2.5 py-1 rounded-lg bg-surface-container-low hover:bg-surface-container text-xs font-medium text-slate-700 transition-colors">Tambaram (600045)</button>
                    </div>
                </div>

                
            </div>
        </div>
    </div>

    <!-- Location Restriction Notice Modal -->
    <div id="serviceRestrictedModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden transition-all">
        <div class="bg-surface-container-lowest rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all border border-slate-100">
            <div class="p-6 text-center space-y-4">
                <div class="w-16 h-16 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center mx-auto">
                    <span class="material-symbols-outlined text-[32px]">near_me_disabled</span>
                </div>

                <!-- Detected Location Pill Badge -->
                <div>
                    <span id="modalLocationBadge" class="inline-flex items-center px-4 py-1.5 rounded-full bg-slate-100 text-slate-800 text-xs font-bold shadow-xs">
                        Location Not Set
                    </span>
                </div>

                <div class="space-y-1">
                    <p class="text-[11px] font-bold tracking-widest text-slate-400 uppercase">A Little More Time</p>
                    <h3 class="font-headline font-bold text-lg text-on-surface">We're currently not live at your location.</h3>
                    <p class="text-xs text-slate-text-body leading-relaxed">
                        Currently, our on-spot cash payouts, free technician pickup, and refurbished appliance deliveries are restricted to <strong>Chennai pincodes (600xxx)</strong>.
                    </p>
                </div>
                <div class="p-3.5 rounded-xl bg-surface-container-low text-xs text-slate-700 text-left space-y-1">
                    <div class="font-bold flex items-center gap-1.5 text-on-surface">
                        <span class="material-symbols-outlined text-primary text-[16px]">travel_explore</span>
                        <span>You can freely explore the website:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 text-slate-600 pl-1">
                        <li>Check real-time scrap rates for 10+ appliances</li>
                        <li>Browse certified refurbished products & pricing</li>
                        <li>Explore our clean circular recycling process</li>
                    </ul>
                </div>
                <div class="flex items-center gap-2.5 pt-2">
                    <button onclick="openLocationModal(); document.getElementById('serviceRestrictedModal').classList.add('hidden');" class="flex-1 py-2.5 rounded-xl bg-primary text-white text-xs font-bold font-headline hover:bg-brand-green-deep transition-colors">
                        Switch to Chennai Pincode
                    </button>
                    <button onclick="document.getElementById('serviceRestrictedModal').classList.add('hidden')" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700 transition-colors">
                        Continue Browsing
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Cute Apple-Style Auth Toast (Bottom Right) -->
    <div id="cuteAuthToast" class="fixed bottom-24 right-6 z-50 transform translate-y-10 opacity-0 pointer-events-none transition-all duration-300 ease-out flex items-center gap-3 px-4 py-3 rounded-2xl bg-slate-900/95 text-white backdrop-blur-xl shadow-2xl border border-white/10 max-w-sm">
        <div class="w-8 h-8 rounded-xl bg-amber-400/20 text-amber-400 flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-[19px]">lock</span>
        </div>
        <div class="flex-1 min-w-0 pr-1">
            <div class="text-[10px] text-slate-400 font-medium uppercase tracking-wider">Access Restricted</div>
            <div id="toastMessage" class="text-xs font-semibold leading-tight text-white">Login first to buy or sell</div>
        </div>
        <button onclick="openLoginModal()" class="px-3 py-1.5 rounded-xl bg-primary hover:bg-brand-green-deep text-white text-xs font-headline font-bold transition-transform active:scale-95 shadow-sm flex-shrink-0">
            Login
        </button>
        <button onclick="hideLoginToast()" class="text-slate-400 hover:text-white transition-colors p-1" aria-label="Close alert">
            <span class="material-symbols-outlined text-[16px]">close</span>
        </button>
    </div>

    <!-- Modern Login & Registration Modal -->
    <div id="loginModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden transition-all">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden border border-slate-200/80 max-h-[92vh] flex flex-col">
            <!-- Modal Header -->
            <div class="px-6 py-4 bg-gradient-to-r from-emerald-50 to-slate-50 flex items-center justify-between border-b border-slate-200/80 shrink-0">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('sellorax_logo.png') }}" onerror="this.onerror=null;this.src='{{ asset('sellorax_logo.jpg') }}';" alt="Sellorax Official Logo" class="h-8 w-auto max-w-[110px] object-contain" />
                    <div>
                        <h3 id="authModalHeading" class="font-headline font-bold text-sm text-slate-900">Welcome Back</h3>
                        <p id="authModalSubheading" class="text-[11px] text-emerald-700 font-medium">Sign in securely with Email OTP</p>
                    </div>
                </div>
                <button type="button" onclick="closeLoginModal()" class="w-8 h-8 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-100 hover:text-slate-900 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>

            <!-- Segmented Tab Switcher -->
            <div class="px-6 pt-4 shrink-0">
                <div class="grid grid-cols-2 p-1 rounded-2xl bg-slate-100 border border-slate-200/70">
                    <button type="button" id="tabBtnLogin" onclick="switchAuthTab('login')" class="py-2 rounded-xl text-xs font-headline font-bold transition-all bg-white text-slate-900 shadow-xs">
                        Login
                    </button>
                    <button type="button" id="tabBtnRegister" onclick="switchAuthTab('register')" class="py-2 rounded-xl text-xs font-headline font-bold transition-all text-slate-500 hover:text-slate-900">
                        Register
                    </button>
                </div>
            </div>

            <!-- Modal Body -->
            <div class="p-6 pt-4 overflow-y-auto space-y-4">

                <!-- LOGIN TAB (Email OTP - Passwordless) -->
                <div id="authLoginTab" class="space-y-4">
                    <!-- Login Step 1: Email -->
                    <form id="authLoginStep1" onsubmit="return sendExistingUserLoginOTP(event)" class="space-y-4">
                        <div id="authLoginError" class="hidden p-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 text-xs font-semibold flex items-start gap-2">
                            <span class="material-symbols-outlined text-[16px] shrink-0 mt-0.5">error</span>
                            <div class="space-y-1 flex-1">
                                <p class="error-msg"></p>
                                <button type="button" id="notRegisteredBtn" onclick="switchToRegisterWithEmail()" class="hidden text-primary font-bold underline text-[11px]">Create an account →</button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1.5" for="authLoginEmail">Email Address</label>
                            <div class="flex items-center rounded-xl bg-slate-50 border border-slate-200 overflow-hidden focus-within:ring-2 focus-within:ring-primary/20 focus-within:border-primary focus-within:bg-white transition-all">
                                <span class="px-3.5 py-2.5 text-slate-400 bg-slate-100/80 border-r border-slate-200 flex items-center">
                                    <span class="material-symbols-outlined text-[18px]">mail</span>
                                </span>
                                <input id="authLoginEmail" type="email" required autocomplete="email" placeholder="name@example.com" class="w-full px-3.5 py-2.5 bg-transparent text-sm font-medium text-slate-900 focus:outline-none placeholder:text-slate-400" />
                            </div>
                        </div>

                        <button type="submit" id="loginSendOtpBtn" class="w-full py-3.5 rounded-xl bg-primary hover:bg-brand-green-deep text-white font-headline font-bold text-sm transition-all shadow-md active:scale-[0.98] flex items-center justify-center gap-2">
                            <span>Send Login OTP</span>
                            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                        </button>

                        <p class="text-center text-xs text-slate-500 pt-1">
                            New to Sellorax?
                            <button type="button" onclick="switchAuthTab('register')" class="text-primary font-bold hover:underline ml-1">Create an account</button>
                        </p>
                    </form>

                    <!-- Login Step 2: 4-Digit Email OTP Verification -->
                    <div id="authLoginStep2" class="space-y-4 hidden">
                        <div class="p-3.5 rounded-2xl bg-brand-green-surface border border-primary/20 flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-primary text-[20px] flex-shrink-0 mt-0.5">mark_email_read</span>
                            <div class="text-xs text-brand-green-deep leading-relaxed">
                                We've sent a 4-digit login code to <strong id="loginSentEmailDisplay" class="text-on-surface font-bold"></strong>. Enter it below to sign in.
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-on-surface text-center">Enter 4-Digit Login Code</label>
                            <div class="flex justify-center gap-2.5">
                                <input id="loginOtp1" type="text" maxlength="1" inputmode="numeric" autocomplete="one-time-code" class="otp-box w-12 h-12 text-center font-bold text-xl rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all" value="" />
                                <input id="loginOtp2" type="text" maxlength="1" inputmode="numeric" class="otp-box w-12 h-12 text-center font-bold text-xl rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all" value="" />
                                <input id="loginOtp3" type="text" maxlength="1" inputmode="numeric" class="otp-box w-12 h-12 text-center font-bold text-xl rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all" value="" />
                                <input id="loginOtp4" type="text" maxlength="1" inputmode="numeric" class="otp-box w-12 h-12 text-center font-bold text-xl rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all" value="" />
                            </div>
                            <p id="loginOtpErrorMsg" class="hidden text-center text-[11px] text-rose-600 font-semibold mt-1">Invalid verification code.</p>
                        </div>

                        <button type="button" onclick="verifyExistingUserLoginOTP()" id="loginVerifyOtpBtn" class="w-full py-3.5 rounded-xl bg-primary text-white font-headline font-bold text-sm hover:bg-brand-green-deep transition-all shadow-md active:scale-[0.98] flex items-center justify-center gap-2">
                            <span>Verify & Login</span>
                            <span class="material-symbols-outlined text-[18px]">login</span>
                        </button>
                        <div class="flex items-center justify-between text-xs text-slate-500 pt-1">
                            <button type="button" onclick="resetExistingUserLoginSteps()" class="hover:text-slate-900 hover:underline">Change Email</button>
                            <button type="button" onclick="sendExistingUserLoginOTP()" class="text-primary font-bold hover:underline">Resend Code</button>
                        </div>
                    </div>
                </div>

                <!-- REGISTER TAB (Name + Phone + Email + Email OTP, Passwordless) -->
                <div id="authRegisterTab" class="hidden space-y-4">
                    <!-- Step 1: Registration Details -->
                    <form id="loginStep1" onsubmit="return sendLoginOTP(event)" class="space-y-3.5">
                        <div id="registerErrorBox" class="hidden p-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 text-xs font-semibold flex items-start gap-2">
                            <span class="material-symbols-outlined text-[16px] shrink-0 mt-0.5">error</span>
                            <div class="space-y-1 flex-1">
                                <p class="error-msg"></p>
                                <button type="button" id="alreadyRegisteredLoginBtn" onclick="switchToLoginWithEmail()" class="hidden text-primary font-bold underline text-[11px]">Login to your account →</button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1" for="loginName">Full Name <span class="text-rose-500">*</span></label>
                            <div class="flex items-center rounded-xl bg-slate-50 border border-slate-200 overflow-hidden focus-within:ring-2 focus-within:ring-primary/20 focus-within:border-primary focus-within:bg-white transition-all">
                                <span class="px-3 py-2 text-slate-400 bg-slate-100/80 border-r border-slate-200 flex items-center">
                                    <span class="material-symbols-outlined text-[18px]">person</span>
                                </span>
                                <input id="loginName" type="text" required minlength="2" placeholder="e.g. Arun Kumar" class="w-full px-3 py-2 bg-transparent text-sm font-medium text-slate-900 focus:outline-none placeholder:text-slate-400" />
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1" for="loginPhone">Mobile Number <span class="text-rose-500">*</span></label>
                            <div class="flex items-center rounded-xl bg-slate-50 border border-slate-200 overflow-hidden focus-within:ring-2 focus-within:ring-primary/20 focus-within:border-primary focus-within:bg-white transition-all">
                                <span class="px-3 py-2 text-xs font-bold text-slate-600 bg-slate-100/80 border-r border-slate-200 flex items-center">+91</span>
                                <input id="loginPhone" type="tel" required maxlength="10" inputmode="numeric" placeholder="9840012345" class="w-full px-3 py-2 bg-transparent text-sm font-medium text-slate-900 focus:outline-none placeholder:text-slate-400" />
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1" for="loginEmail">Email Address <span class="text-rose-500">*</span></label>
                            <div class="flex items-center rounded-xl bg-slate-50 border border-slate-200 overflow-hidden focus-within:ring-2 focus-within:ring-primary/20 focus-within:border-primary focus-within:bg-white transition-all">
                                <span class="px-3 py-2 text-slate-400 bg-slate-100/80 border-r border-slate-200 flex items-center">
                                    <span class="material-symbols-outlined text-[18px]">mail</span>
                                </span>
                                <input id="loginEmail" type="email" required autocomplete="email" placeholder="name@example.com" class="w-full px-3 py-2 bg-transparent text-sm font-medium text-slate-900 focus:outline-none placeholder:text-slate-400" />
                            </div>
                        </div>

                        <button type="submit" id="sendOtpSubmitBtn" class="w-full py-3.5 rounded-xl bg-primary text-white font-headline font-bold text-sm hover:bg-brand-green-deep transition-all shadow-md active:scale-[0.98] flex items-center justify-center gap-2">
                            <span>Send Verification OTP</span>
                            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                        </button>

                        <p class="text-center text-xs text-slate-500 pt-1">
                            Already registered?
                            <button type="button" onclick="switchAuthTab('login')" class="text-primary font-bold hover:underline ml-1">Login</button>
                        </p>
                    </form>

                    <!-- Step 2: 4-Digit Email OTP Verification -->
                    <div id="loginStep2" class="space-y-4 hidden">
                        <div class="p-3.5 rounded-2xl bg-brand-green-surface border border-primary/20 flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-primary text-[20px] flex-shrink-0 mt-0.5">mark_email_read</span>
                            <div class="text-xs text-brand-green-deep leading-relaxed">
                                We've sent a 4-digit verification code to <strong id="sentEmailDisplay" class="text-on-surface font-bold"></strong>. Enter it below to create your account.
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-on-surface text-center">Enter 4-Digit Verification Code</label>
                            <div class="flex justify-center gap-2.5">
                                <input id="otp1" type="text" maxlength="1" inputmode="numeric" class="otp-box w-12 h-12 text-center font-bold text-xl rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all" value="" />
                                <input id="otp2" type="text" maxlength="1" inputmode="numeric" class="otp-box w-12 h-12 text-center font-bold text-xl rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all" value="" />
                                <input id="otp3" type="text" maxlength="1" inputmode="numeric" class="otp-box w-12 h-12 text-center font-bold text-xl rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all" value="" />
                                <input id="otp4" type="text" maxlength="1" inputmode="numeric" class="otp-box w-12 h-12 text-center font-bold text-xl rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all" value="" />
                            </div>
                            <p id="otpErrorMsg" class="hidden text-center text-[11px] text-rose-600 font-semibold mt-1">Invalid verification code.</p>
                        </div>

                        <button type="button" onclick="verifyLoginOTP()" id="verifyOtpSubmitBtn" class="w-full py-3.5 rounded-xl bg-primary text-white font-headline font-bold text-sm hover:bg-brand-green-deep transition-all shadow-md active:scale-[0.98] flex items-center justify-center gap-2">
                            <span>Verify & Create Account</span>
                            <span class="material-symbols-outlined text-[18px]">check_circle</span>
                        </button>
                        <div class="flex items-center justify-between text-xs text-slate-500 pt-1">
                            <button type="button" onclick="resetLoginSteps()" class="hover:text-slate-900 hover:underline">Change Details</button>
                            <button type="button" onclick="sendLoginOTP()" class="text-primary font-bold hover:underline">Resend Code</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Apple Global Translucent Loading Overlay (Prevents duplicate submissions) -->
    <div id="appleGlobalLoader" class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-slate-900/60 backdrop-blur-md hidden transition-all">
        <div class="bg-white/95 rounded-3xl p-8 max-w-xs w-full text-center shadow-2xl border border-white/20 flex flex-col items-center space-y-4">
            <div class="w-12 h-12 rounded-full border-4 border-slate-200 border-t-primary animate-spin"></div>
            <div>
                <h4 class="font-headline font-bold text-sm text-on-surface" id="appleLoaderText">Processing request...</h4>
                <p class="text-[11px] text-slate-400 mt-0.5">Please wait a moment</p>
            </div>
        </div>
    </div>

    <!-- Global Bottom-Right Toast (Replaces manual browser alerts) -->
    <div id="selloraxGlobalToast" class="fixed bottom-6 right-6 z-50 transform translate-y-24 opacity-0 pointer-events-none transition-all duration-300 ease-out flex items-center gap-3 px-4 py-3.5 rounded-2xl bg-slate-900/95 text-white backdrop-blur-xl shadow-2xl border border-white/10 max-w-sm">
        <div class="w-8 h-8 rounded-xl bg-primary/20 text-emerald-400 flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-[19px]">notifications_active</span>
        </div>
        <div class="flex-1 min-w-0 pr-1">
            <div id="selloraxToastMessage" class="text-xs font-semibold leading-tight text-white">Notification</div>
        </div>
        <button onclick="hideSelloraxToast()" class="text-slate-400 hover:text-white transition-colors p-1" aria-label="Close alert">
            <span class="material-symbols-outlined text-[16px]">close</span>
        </button>
    </div>

    <!-- Floating Sticky WhatsApp Widget (Icon-Only with Blink & Shake) -->
    <div class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-40 pointer-events-auto">
        <a href="https://wa.me/{{ $waPhone }}?text=Hello%20Sellorax%20Support,%20I%20have%20a%20query%20about%20electronics%20in%20Chennai." target="_blank" rel="noopener noreferrer" aria-label="Chat with Sellorax Support on WhatsApp" class="whatsapp-attract relative group flex items-center justify-center w-13 h-13 sm:w-14 sm:h-14 rounded-full bg-[#25D366] hover:bg-[#20ba59] text-white shadow-xl transition-colors duration-300 active:scale-95">
            <span class="pointer-events-none absolute inset-0 rounded-full bg-[#25D366]/55 animate-ping"></span>
            <svg class="relative z-10 w-7 h-7 fill-current flex-shrink-0" viewBox="0 0 24 24">
                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
            </svg>
        </a>
    </div>

    <!-- Global Scripts -->
    <!-- Global Scripts -->
    <script>
        // ==========================================
        // 1. LOCATION & CHENNAI ZONE VALIDATION
        // ==========================================

        function isChennai(district, pincode) {
            const isPincodeChennai = pincode && String(pincode).trim().startsWith('600') && String(pincode).trim().length === 6;
            const isDistrictChennai = district && district.toLowerCase().includes('chennai');
            return Boolean(isPincodeChennai || isDistrictChennai);
        }

        // Returns: 'NOT_SELECTED', 'ALLOWED', or 'RESTRICTED'
        function checkServiceStatus() {
            const district = localStorage.getItem('Sellorax_district');
            const pincode = localStorage.getItem('Sellorax_pincode');
            
            if (!district && !pincode) return 'NOT_SELECTED';
            return isChennai(district, pincode) ? 'ALLOWED' : 'RESTRICTED';
        }

        function checkServiceAllowed() {
            return checkServiceStatus() === 'ALLOWED';
        }

        function updateLocationUI(district, pincode) {
            const headerLabel = document.getElementById('headerCityLabel');
            const drawerLabel = document.getElementById('mobileDrawerCityLabel');
            const modalBadge = document.getElementById('modalLocationBadge');
            const banner = document.getElementById('outsideChennaiBanner');

            // Default State: User has not selected any city
            if (!district && !pincode) {
                if (headerLabel) headerLabel.textContent = 'Select City';
                if (drawerLabel) drawerLabel.textContent = 'Select City';
                if (modalBadge) modalBadge.textContent = 'Location Not Set';
                if (banner) banner.classList.add('hidden');
                return;
            }

            const inChennai = isChennai(district, pincode);
            const displayDistrict = district || 'Select City';

            // 1. Desktop Navbar Pill
            if (headerLabel) {
                headerLabel.textContent = displayDistrict.toUpperCase();
            }

            // 2. Mobile Sidebar Drawer Label
            if (drawerLabel) {
                drawerLabel.textContent = pincode ? `${displayDistrict} (${pincode})` : displayDistrict;
            }

            // 3. Restriction Modal Pill Badge
            if (modalBadge) {
                modalBadge.textContent = pincode ? `${displayDistrict} · ${pincode}` : displayDistrict;
            }

            // 4. Outside Chennai Warning Banner
            if (banner) {
                if (inChennai) {
                    banner.classList.add('hidden');
                } else {
                    banner.classList.remove('hidden');
                }
            }
        }

        function openLocationModal() {
            document.getElementById('locationModal').classList.remove('hidden');
        }

        function closeLocationModal() {
            document.getElementById('locationModal').classList.add('hidden');
        }

        function setDirectLocation(district, pincode) {
            localStorage.setItem('Sellorax_district', district);
            localStorage.setItem('Sellorax_pincode', pincode || '');

            updateLocationUI(district, pincode);
            closeLocationModal();

            // Open service restriction modal if detected/selected city is outside Chennai
            if (!isChennai(district, pincode)) {
                document.getElementById('serviceRestrictedModal').classList.remove('hidden');
            }
        }

        function validateAndApplyPincode() {
            const input = document.getElementById('pincodeInput').value.trim();
            const feedback = document.getElementById('pincodeFeedback');

            if (!/^\d{6}$/.test(input)) {
                feedback.textContent = 'Please enter a valid 6-digit numeric pincode.';
                feedback.className = 'text-xs font-semibold text-rose-600 block';
                return;
            }

            if (input.startsWith('600')) {
                feedback.textContent = `✓ Chennai service zone verified (${input})! Full doorstep services available.`;
                feedback.className = 'text-xs font-semibold text-primary block';
                setTimeout(() => {
                    setDirectLocation('Chennai', input);
                }, 400);
            } else {
                feedback.textContent = `Note: Pincode ${input} is outside Chennai. You can browse all catalog items, but buying/selling is restricted.`;
                feedback.className = 'text-xs font-semibold text-amber-700 block';
                setTimeout(() => {
                    setDirectLocation('Outside Chennai', input);
                }, 700);
            }
        }

        async function detectUserLocation() {
            const btn = document.getElementById('detectLocationBtn');
            const originalContent = btn.innerHTML;

            btn.disabled = true;
            btn.classList.add('opacity-75', 'cursor-not-allowed');
            btn.innerHTML = `<span class="material-symbols-outlined text-[18px] animate-spin">refresh</span><span>Detecting District...</span>`;

            if (!navigator.geolocation) {
                alert('Geolocation is not supported by your browser. Please enter your pincode.');
                resetButton(btn, originalContent);
                return;
            }

            navigator.geolocation.getCurrentPosition(
                async (position) => {
                    const lat = position.coords.latitude;
                    const lon = position.coords.longitude;

                    try {
                        const response = await fetch(
                            `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}`
                        );
                        const data = await response.json();
                        const addr = data.address || {};

                        // Extract clean district or city name
                        let rawDistrict = addr.state_district || 
                                          addr.county || 
                                          addr.district || 
                                          addr.city || 
                                          addr.town || 
                                          'Unknown Location';

                        const district = rawDistrict.replace(/\s+district$/i, '').trim();
                        const pincode = addr.postcode || '';

                        setDirectLocation(district, pincode);
                    } catch (err) {
                        console.error('Failed to get district:', err);
                        alert('Could not resolve your location details. Please enter your pincode manually.');
                    } finally {
                        resetButton(btn, originalContent);
                    }
                },
                (error) => {
                    console.warn('Geolocation error:', error.message);
                    alert('Location access was denied or timed out. Please enter your pincode manually.');
                    resetButton(btn, originalContent);
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
            );
        }

        function resetButton(btn, content) {
            btn.disabled = false;
            btn.classList.remove('opacity-75', 'cursor-not-allowed');
            btn.innerHTML = content;
        }

        // ==========================================
        // 2. ACTION GUARD (BUY/SELL/SERVICE)
        // ==========================================

        function guardAction(callback) {
            // First check if user is logged in
            if (!requireAuth(null, 'Login first to buy or sell')) {
                return false;
            }

            const status = checkServiceStatus();

            if (status === 'NOT_SELECTED') {
                openLocationModal();
                return false;
            }
            if (status === 'RESTRICTED') {
                document.getElementById('serviceRestrictedModal').classList.remove('hidden');
                return false;
            }
            if (typeof callback === 'function') callback();
            return true;
        }

        // ==========================================
        // 3. MOBILE SIDEBAR DRAWER LOGIC
        // ==========================================

        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const closeMobileDrawerBtn = document.getElementById('closeMobileDrawerBtn');
        const mobileSidebarDrawer = document.getElementById('mobileSidebarDrawer');
        const mobileDrawerBackdrop = document.getElementById('mobileDrawerBackdrop');
        const mobileDrawerPanel = document.getElementById('mobileDrawerPanel');

        function openMobileDrawer() {
            if (!mobileSidebarDrawer || !mobileDrawerPanel) return;
            mobileSidebarDrawer.classList.remove('pointer-events-none', 'opacity-0');
            mobileSidebarDrawer.classList.add('opacity-100');
            mobileDrawerPanel.classList.remove('-translate-x-full');
            mobileDrawerPanel.classList.add('translate-x-0');
        }

        function closeMobileDrawer() {
            if (!mobileSidebarDrawer || !mobileDrawerPanel) return;
            mobileSidebarDrawer.classList.add('opacity-0', 'pointer-events-none');
            mobileSidebarDrawer.classList.remove('opacity-100');
            mobileDrawerPanel.classList.add('-translate-x-full');
            mobileDrawerPanel.classList.remove('translate-x-0');
        }

        mobileMenuBtn?.addEventListener('click', openMobileDrawer);
        closeMobileDrawerBtn?.addEventListener('click', closeMobileDrawer);
        mobileDrawerBackdrop?.addEventListener('click', closeMobileDrawer);

        // ==========================================
        // 4. AUTHENTICATION (EMAIL OTP + NAME + MOBILE) & TOAST
        // ==========================================

        function isUserLoggedIn() {
            return {{ auth()->check() || session('user_id') ? 'true' : 'false' }};
        }

        function showAppleLoader(text = 'Processing request...') {
            const loader = document.getElementById('appleGlobalLoader');
            const textEl = document.getElementById('appleLoaderText');
            if (textEl) textEl.textContent = text;
            if (loader) loader.classList.remove('hidden');
        }

        function hideAppleLoader() {
            const loader = document.getElementById('appleGlobalLoader');
            if (loader) loader.classList.add('hidden');
        }

        function showSelloraxToast(message = 'Notification', type = 'info') {
            const toast = document.getElementById('selloraxGlobalToast');
            const msgEl = document.getElementById('selloraxToastMessage');
            if (!toast) return;
            if (msgEl) msgEl.textContent = message;

            toast.classList.remove('translate-y-24', 'opacity-0', 'pointer-events-none');
            toast.classList.add('translate-y-0', 'opacity-100');

            if (window.selloraxToastTimer) clearTimeout(window.selloraxToastTimer);
            window.selloraxToastTimer = setTimeout(() => {
                hideSelloraxToast();
            }, 4500);
        }

        function hideSelloraxToast() {
            const toast = document.getElementById('selloraxGlobalToast');
            if (!toast) return;
            toast.classList.add('translate-y-24', 'opacity-0', 'pointer-events-none');
            toast.classList.remove('translate-y-0', 'opacity-100');
        }

        function showLoginToast(message = 'Login first to buy or sell') {
            const toast = document.getElementById('cuteAuthToast');
            const toastMsg = document.getElementById('toastMessage');
            if (!toast) return;
            if (toastMsg) toastMsg.textContent = message;

            toast.classList.remove('translate-y-10', 'opacity-0', 'pointer-events-none');
            toast.classList.add('translate-y-0', 'opacity-100');

            if (window.toastTimer) clearTimeout(window.toastTimer);
            window.toastTimer = setTimeout(() => {
                hideLoginToast();
            }, 5000);
        }

        function hideLoginToast() {
            const toast = document.getElementById('cuteAuthToast');
            if (!toast) return;
            toast.classList.add('translate-y-10', 'opacity-0', 'pointer-events-none');
            toast.classList.remove('translate-y-0', 'opacity-100');
        }

        function requireAuth(callback, message = 'Login first to buy or sell') {
            if (!isUserLoggedIn()) {
                showLoginToast(message);
                return false;
            }
            if (typeof callback === 'function') callback();
            return true;
        }

        function openLoginModal(tab = 'login') {
            hideLoginToast();
            switchAuthTab(tab);
            const modal = document.getElementById('loginModal');
            if (modal) modal.classList.remove('hidden');
            setTimeout(() => {
                if (tab === 'register') {
                    document.getElementById('loginName')?.focus();
                } else {
                    document.getElementById('authLoginEmail')?.focus();
                }
            }, 200);
        }

        function closeLoginModal() {
            const modal = document.getElementById('loginModal');
            if (modal) modal.classList.add('hidden');
        }

        function switchAuthTab(tab) {
            const loginTab = document.getElementById('authLoginTab');
            const regTab = document.getElementById('authRegisterTab');
            const btnLogin = document.getElementById('tabBtnLogin');
            const btnReg = document.getElementById('tabBtnRegister');
            const heading = document.getElementById('authModalHeading');
            const subheading = document.getElementById('authModalSubheading');

            document.getElementById('authLoginError')?.classList.add('hidden');
            document.getElementById('registerErrorBox')?.classList.add('hidden');

            if (tab === 'register') {
                loginTab?.classList.add('hidden');
                regTab?.classList.remove('hidden');
                btnReg?.classList.add('bg-white', 'text-slate-900', 'shadow-xs');
                btnReg?.classList.remove('text-slate-500');
                btnLogin?.classList.remove('bg-white', 'text-slate-900', 'shadow-xs');
                btnLogin?.classList.add('text-slate-500');
                if (heading) heading.textContent = 'Create Account';
                if (subheading) subheading.textContent = 'Quick sign-up with Email OTP';
            } else {
                regTab?.classList.add('hidden');
                loginTab?.classList.remove('hidden');
                btnLogin?.classList.add('bg-white', 'text-slate-900', 'shadow-xs');
                btnLogin?.classList.remove('text-slate-500');
                btnReg?.classList.remove('bg-white', 'text-slate-900', 'shadow-xs');
                btnReg?.classList.add('text-slate-500');
                if (heading) heading.textContent = 'Welcome Back';
                if (subheading) subheading.textContent = 'Sign in securely with Email OTP';
            }
        }

        function switchToLoginWithEmail() {
            const regEmail = document.getElementById('loginEmail')?.value.trim() || '';
            switchAuthTab('login');
            resetExistingUserLoginSteps();
            const loginEmailEl = document.getElementById('authLoginEmail');
            if (loginEmailEl && regEmail) loginEmailEl.value = regEmail;
            setTimeout(() => document.getElementById('authLoginEmail')?.focus(), 150);
        }

        function switchToRegisterWithEmail() {
            const loginEmail = document.getElementById('authLoginEmail')?.value.trim() || '';
            switchAuthTab('register');
            resetLoginSteps();
            const regEmailEl = document.getElementById('loginEmail');
            if (regEmailEl && loginEmail) regEmailEl.value = loginEmail;
            setTimeout(() => document.getElementById('loginName')?.focus(), 150);
        }

        function resetExistingUserLoginSteps() {
            document.getElementById('authLoginStep1')?.classList.remove('hidden');
            document.getElementById('authLoginStep2')?.classList.add('hidden');
            document.getElementById('loginOtpErrorMsg')?.classList.add('hidden');
            document.getElementById('authLoginError')?.classList.add('hidden');
            document.getElementById('notRegisteredBtn')?.classList.add('hidden');
        }

        function resetLoginSteps() {
            document.getElementById('loginStep1')?.classList.remove('hidden');
            document.getElementById('loginStep2')?.classList.add('hidden');
            document.getElementById('otpErrorMsg')?.classList.add('hidden');
            document.getElementById('registerErrorBox')?.classList.add('hidden');
        }

        async function sendExistingUserLoginOTP(event) {
            if (event) event.preventDefault();
            const errBox = document.getElementById('authLoginError');
            const notRegBtn = document.getElementById('notRegisteredBtn');
            const showLoginErr = (msg, showRegLink = false) => {
                if (!errBox) return;
                errBox.querySelector('.error-msg').textContent = msg;
                if (notRegBtn) notRegBtn.classList.toggle('hidden', !showRegLink);
                errBox.classList.remove('hidden');
            };
            errBox?.classList.add('hidden');

            const email = document.getElementById('authLoginEmail')?.value.trim() || '';
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                showLoginErr('Please enter a valid email address.');
                return false;
            }

            const sentDisplay = document.getElementById('loginSentEmailDisplay');
            if (sentDisplay) sentDisplay.textContent = email;

            showAppleLoader('Sending 4-digit login OTP...');
            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                const res = await fetch('/api/auth/login-send-otp', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token || ''
                    },
                    body: JSON.stringify({ email })
                });
                const data = await res.json();
                hideAppleLoader();

                if (res.ok && data.success) {
                    document.getElementById('authLoginStep1')?.classList.add('hidden');
                    document.getElementById('authLoginStep2')?.classList.remove('hidden');
                    document.getElementById('loginOtpErrorMsg')?.classList.add('hidden');

                    ['loginOtp1', 'loginOtp2', 'loginOtp3', 'loginOtp4'].forEach(id => {
                        const el = document.getElementById(id);
                        if (el) el.value = '';
                    });
                    setTimeout(() => document.getElementById('loginOtp1')?.focus(), 250);
                    showSelloraxToast(`Login OTP sent to ${email}`);
                } else if (res.status === 404 || data.not_registered) {
                    showLoginErr(data.message || 'No account found with this email. Please register first.', true);
                } else {
                    showLoginErr(data.message || 'Unable to send login OTP. Please try again.');
                }
            } catch (err) {
                hideAppleLoader();
                showLoginErr('Connection error. Please try again.');
            }
            return false;
        }

        async function verifyExistingUserLoginOTP() {
            const enteredOtp = ['loginOtp1', 'loginOtp2', 'loginOtp3', 'loginOtp4']
                .map(id => document.getElementById(id)?.value || '')
                .join('')
                .trim();

            const otpErr = document.getElementById('loginOtpErrorMsg');
            if (enteredOtp.length !== 4) {
                if (otpErr) {
                    otpErr.textContent = 'Please enter all 4 digits of the login code.';
                    otpErr.classList.remove('hidden');
                }
                return;
            }

            const email = document.getElementById('authLoginEmail')?.value.trim() || '';
            showAppleLoader('Verifying login code...');

            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                const res = await fetch('/api/auth/login-verify-otp', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token || ''
                    },
                    body: JSON.stringify({ email, otp: enteredOtp })
                });
                const data = await res.json();
                hideAppleLoader();

                if (res.ok && data.success) {
                    closeLoginModal();
                    hideLoginToast();
                    showSelloraxToast(data.message || 'Welcome back!');
                    setTimeout(() => {
                        if (data.redirect && window.location.pathname === '/login') {
                            window.location.href = data.redirect;
                        } else {
                            window.location.reload();
                        }
                    }, 350);
                } else {
                    if (otpErr) {
                        otpErr.textContent = data.message || 'Invalid verification code.';
                        otpErr.classList.remove('hidden');
                    }
                    showSelloraxToast(data.message || 'Verification failed.', 'error');
                }
            } catch (err) {
                hideAppleLoader();
                if (otpErr) {
                    otpErr.textContent = 'Connection error. Please try again.';
                    otpErr.classList.remove('hidden');
                }
                showSelloraxToast('Network error verifying login code.', 'error');
            }
        }

        async function sendLoginOTP(event) {
            if (event) event.preventDefault();

            const errBox = document.getElementById('registerErrorBox');
            const alreadyBtn = document.getElementById('alreadyRegisteredLoginBtn');
            const showRegErr = (msg, showLoginLink = false) => {
                if (!errBox) return;
                errBox.querySelector('.error-msg').textContent = msg;
                if (alreadyBtn) alreadyBtn.classList.toggle('hidden', !showLoginLink);
                errBox.classList.remove('hidden');
            };
            errBox?.classList.add('hidden');

            const name = document.getElementById('loginName')?.value.trim() || '';
            const phoneRaw = document.getElementById('loginPhone')?.value.trim() || '';
            const phone = phoneRaw.replace(/\D+/g, '');
            const email = document.getElementById('loginEmail')?.value.trim() || '';

            if (name.length < 2) {
                showRegErr('Please enter your full name (at least 2 characters).');
                return false;
            }
            if (!/^[6-9]\d{9}$/.test(phone)) {
                showRegErr('Please enter a valid 10-digit Indian mobile number.');
                return false;
            }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                showRegErr('Please enter a valid email address.');
                return false;
            }

            const sentEmailDisplay = document.getElementById('sentEmailDisplay');
            if (sentEmailDisplay) sentEmailDisplay.textContent = email;

            showAppleLoader('Sending 4-digit OTP...');

            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                const res = await fetch('/api/auth/send-otp', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token || ''
                    },
                    body: JSON.stringify({
                        name,
                        email,
                        phone
                    })
                });
                const data = await res.json();
                hideAppleLoader();

                if (res.ok && data.success) {
                    document.getElementById('loginStep1')?.classList.add('hidden');
                    document.getElementById('loginStep2')?.classList.remove('hidden');
                    document.getElementById('otpErrorMsg')?.classList.add('hidden');

                    ['otp1', 'otp2', 'otp3', 'otp4'].forEach(id => {
                        const el = document.getElementById(id);
                        if (el) el.value = '';
                    });
                    setTimeout(() => document.getElementById('otp1')?.focus(), 250);
                    showSelloraxToast(`Verification code sent to ${email}`);
                } else if (res.status === 409 || data.already_registered) {
                    showRegErr(data.message || 'Already registered! Please login to continue.', true);
                } else {
                    const firstErr = data?.errors ? Object.values(data.errors).flat()[0] : null;
                    showRegErr(firstErr || data.message || 'Unable to send code. Please check your details.');
                }
            } catch (err) {
                hideAppleLoader();
                showRegErr('Network error while sending OTP. Please try again.');
            }
            return false;
        }

        async function verifyLoginOTP() {
            const o1 = document.getElementById('otp1')?.value || '';
            const o2 = document.getElementById('otp2')?.value || '';
            const o3 = document.getElementById('otp3')?.value || '';
            const o4 = document.getElementById('otp4')?.value || '';
            const enteredOtp = `${o1}${o2}${o3}${o4}`.trim();

            const otpErr = document.getElementById('otpErrorMsg');

            if (enteredOtp.length !== 4) {
                if (otpErr) {
                    otpErr.textContent = 'Please enter all 4 digits of the code.';
                    otpErr.classList.remove('hidden');
                }
                return;
            }

            const email = document.getElementById('loginEmail')?.value.trim() || '';

            showAppleLoader('Verifying code...');

            // Call Backend API
            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                const res = await fetch('/api/auth/verify-otp', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token || ''
                    },
                    body: JSON.stringify({ email: email, otp: enteredOtp })
                });
                const data = await res.json();
                hideAppleLoader();

                if (data.success) {
                    closeLoginModal();
                    hideLoginToast();
                    showSelloraxToast(data.message || 'Welcome to Sellorax!');
                    setTimeout(() => {
                        if (data.redirect && window.location.pathname === '/login') {
                            window.location.href = data.redirect;
                        } else {
                            window.location.reload();
                        }
                    }, 400);
                } else {
                    if (otpErr) {
                        otpErr.textContent = data.message || 'Invalid verification code.';
                        otpErr.classList.remove('hidden');
                    }
                    showSelloraxToast(data.message || 'Verification failed.', 'error');
                }
            } catch (err) {
                hideAppleLoader();
                console.error('OTP Verification Error:', err);
                if (otpErr) {
                    otpErr.textContent = 'Connection error. Please try again.';
                    otpErr.classList.remove('hidden');
                }
                showSelloraxToast('Network error verifying code.', 'error');
            }
        }

        function handleAuthAction() {
            if (isUserLoggedIn()) {
                window.location.href = "{{ route('profile') }}";
            } else {
                openLoginModal();
            }
        }

        function logoutUser() {
            window.location.href = "{{ route('auth.logout') }}";
        }

        function updateAuthHeaderUI() {
            // Server-side blade template renders the header accurately based on auth state
        }

        // Setup OTP auto-advance & keyboard paste handling for any 4-digit OTP group
        function setupOtpGroup(ids, onComplete) {
            const otpInputs = ids.map(id => document.getElementById(id)).filter(Boolean);

            otpInputs.forEach((input, idx) => {
                input.addEventListener('input', (e) => {
                    const cleaned = e.target.value.replace(/[^0-9]/g, '');
                    e.target.value = cleaned ? cleaned[0] : '';
                    if (cleaned && idx < otpInputs.length - 1) {
                        otpInputs[idx + 1].focus();
                    }
                    if (otpInputs.length === 4 && otpInputs.every(el => el.value.length === 1)) {
                        onComplete();
                    }
                });

                input.addEventListener('keydown', (e) => {
                    if (e.key === 'Backspace' && !e.target.value && idx > 0) {
                        otpInputs[idx - 1].focus();
                    }
                });

                input.addEventListener('paste', (e) => {
                    e.preventDefault();
                    const text = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '');
                    if (text) {
                        for (let i = 0; i < 4; i++) {
                            if (otpInputs[i]) otpInputs[i].value = text[i] || '';
                        }
                        if (otpInputs[Math.min(text.length, 3)]) {
                            otpInputs[Math.min(text.length, 3)].focus();
                        }
                        if (text.length >= 4) {
                            onComplete();
                        }
                    }
                });
            });
        }

        function setupOtpAutoAdvance() {
            setupOtpGroup(['otp1', 'otp2', 'otp3', 'otp4'], verifyLoginOTP);
            setupOtpGroup(['loginOtp1', 'loginOtp2', 'loginOtp3', 'loginOtp4'], verifyExistingUserLoginOTP);
        }

        // ==========================================
        // 5. INITIALIZATION ON DOM READY
        // ==========================================

        document.addEventListener('DOMContentLoaded', () => {
            setupOtpAutoAdvance();
            updateAuthHeaderUI();

            const savedDistrict = localStorage.getItem('Sellorax_district');
            const savedPincode = localStorage.getItem('Sellorax_pincode');

            if (!savedDistrict && !savedPincode) {
                // First visit: Keep UI as "Select City", prompt location modal
                updateLocationUI(null, null);
                setTimeout(openLocationModal, 500);
            } else {
                // Returning user: Load saved location
                updateLocationUI(savedDistrict, savedPincode);
            }

            const mainHeader = document.getElementById('siteMainHeader');
            if (mainHeader) {
                const syncHeaderScroll = () => {
                    const scrolled = window.scrollY > 24;
                    mainHeader.classList.toggle('bg-emerald-50/90', scrolled);
                    mainHeader.classList.toggle('border-emerald-300/70', scrolled);
                    mainHeader.classList.toggle('shadow-md', scrolled);
                    mainHeader.classList.toggle('bg-white/85', !scrolled);
                    mainHeader.classList.toggle('border-emerald-200/60', !scrolled);
                };
                syncHeaderScroll();
                window.addEventListener('scroll', syncHeaderScroll, { passive: true });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
