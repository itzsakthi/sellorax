@extends('layouts.app')

@section('title', ($type === 'clearance' ? 'Buy Clearance Stock' : 'Buy Refurbished Appliances') . ' in Chennai - Sellorax')

@section('content')
<!-- Header Banner & Subcategory Bar -->
<section class="w-full bg-surface-container-low py-8 border-b border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-6">
            <div class="max-w-2xl space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full {{ $type === 'clearance' ? 'bg-amber-100 text-amber-900 border border-amber-200' : 'bg-brand-green-surface text-brand-green-deep border border-primary/20' }} text-xs font-bold font-headline uppercase tracking-wider">
                    <span class="material-symbols-outlined text-[15px] fill-1">{{ $type === 'clearance' ? 'local_offer' : 'eco' }}</span>
                    <span>{{ $type === 'clearance' ? 'Brand New Clearance & Liquidation' : 'Verified Refurbished Storefront' }}</span>
                </div>
                <h1 class="font-headline text-3xl sm:text-4xl font-extrabold text-on-surface">
                    {{ $type === 'clearance' ? 'Buy Clearance Stock Appliances' : 'Buy Certified Refurbished Appliances' }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-text-body">
                    {{ $type === 'clearance' 
                        ? 'Exclusive clearance deals on brand-new surplus electronics with manufacturer warranties and instant doorstep delivery across Chennai.' 
                        : 'Thoroughly inspected 24-point quality checked electronics with standard warranty, genuine parts, and free doorstep delivery in Chennai.' }}
                </p>
            </div>
            
            <!-- Quick Metrics -->
            <div class="flex items-center gap-3 bg-surface-container-lowest p-2.5 rounded-2xl shadow-xs border border-slate-200/60 flex-shrink-0">
                <div class="px-3 py-1 flex items-center gap-2.5">
                    <span class="material-symbols-outlined {{ $type === 'clearance' ? 'text-amber-600' : 'text-primary' }} text-[22px]">inventory_2</span>
                    <div>
                        <div class="font-headline font-extrabold text-base text-on-surface leading-tight">{{ $products->total() }}</div>
                        <div class="text-[11px] text-slate-text-subtle font-medium">{{ $type === 'clearance' ? 'Clearance Deals' : 'Available Units' }}</div>
                    </div>
                </div>
                <div class="w-px h-8 bg-slate-200"></div>
                <div class="px-3 py-1 flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-emerald-600 text-[22px]">verified</span>
                    <div>
                        <div class="font-headline font-extrabold text-base text-on-surface leading-tight">100%</div>
                        <div class="text-[11px] text-slate-text-subtle font-medium">Genuine OEM</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2 SUBCATEGORIES SWITCHER TABS (Apple Segmented Style) -->
        <div class="flex items-center gap-3 p-1.5 bg-slate-200/60 rounded-2xl max-w-md mb-6 shadow-inner">
            <a href="{{ route('buy-product', ['type' => 'second_hand']) }}" class="flex-1 flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl text-xs sm:text-sm font-headline font-bold transition-all {{ $type !== 'clearance' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                <span class="material-symbols-outlined text-[18px] text-emerald-600">recycling</span>
                <span>2nd Hand Products</span>
                <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $type !== 'clearance' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-300 text-slate-700' }}">{{ $secondHandCount }}</span>
            </a>
            <a href="{{ route('buy-product', ['type' => 'clearance']) }}" class="flex-1 flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl text-xs sm:text-sm font-headline font-bold transition-all {{ $type === 'clearance' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                <span class="material-symbols-outlined text-[18px] text-amber-600">local_offer</span>
                <span>Buy Clearance Stock</span>
                <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $type === 'clearance' ? 'bg-amber-100 text-amber-800' : 'bg-slate-300 text-slate-700' }}">{{ $clearanceCount }}</span>
            </a>
        </div>

        <!-- Dynamic Category Filter Pills -->
        <div class="flex items-center gap-2 overflow-x-auto pb-2 -mb-2 no-scrollbar" id="categoryPillContainer">
            <a href="{{ route('buy-product', ['type' => $type]) }}" class="category-pill flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-headline font-bold whitespace-nowrap transition-all {{ $selectedCategory === 'all' ? 'bg-primary text-white shadow-xs' : 'bg-surface-container-lowest hover:bg-white text-slate-700 border border-slate-200/60' }}">
                <span class="material-symbols-outlined text-[18px]">apps</span>
                <span>All Appliances ({{ $products->total() }})</span>
            </a>
            @foreach($availableCategories as $cat)
                <a href="{{ route('buy-product', ['type' => $type, 'category' => $cat]) }}" class="category-pill flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-headline font-semibold whitespace-nowrap transition-all border border-slate-200/60 {{ $selectedCategory === $cat ? 'bg-primary text-white shadow-xs' : 'bg-surface-container-lowest hover:bg-white text-slate-700' }}">
                    <span class="material-symbols-outlined text-[18px] text-primary">devices</span>
                    <span>{{ $cat }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Main Catalog Container -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Filter Sidebar (Col 1-3) -->
        <aside class="lg:col-span-3 space-y-6">
            <div class="bg-surface-container-lowest p-6 rounded-3xl border border-slate-100 shadow-xs space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <span class="font-headline font-bold text-sm text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-primary">tune</span>
                        Filters
                    </span>
                    <a href="{{ route('buy-product', ['type' => $type]) }}" class="text-xs font-semibold text-primary hover:underline">Reset All</a>
                </div>

                <!-- Price Slider Filter -->
                <div class="space-y-2">
                    <div class="flex justify-between text-xs font-bold text-on-surface">
                        <span>Max Price</span>
                        <span id="priceDisplay" class="text-primary font-headline">₹50,000</span>
                    </div>
                    <input type="range" id="priceRange" min="2000" max="60000" step="500" value="50000" class="w-full accent-primary h-1.5 bg-slate-200 rounded-lg cursor-pointer" />
                    <div class="flex justify-between text-[11px] text-slate-text-subtle font-medium">
                        <span>₹2,000</span>
                        <span>₹30,000</span>
                        <span>₹60,000</span>
                    </div>
                </div>

                <!-- Dynamic Brands Filter -->
                <div class="space-y-2.5 pt-2 border-t border-slate-100">
                    <span class="text-xs font-bold text-on-surface block">Brand</span>
                    <div class="space-y-2 text-xs text-slate-text-body" id="brandsContainer">
                        @foreach($availableBrands as $brand)
                            <label class="flex items-center gap-2.5 cursor-pointer hover:text-on-surface">
                                <input type="checkbox" checked class="brand-filter w-4 h-4 rounded text-primary accent-primary" value="{{ $brand }}" onchange="applyFilters()" />
                                <span>{{ $brand }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Assurance Card -->
            <div class="bg-gradient-to-br from-brand-green-surface to-surface-container-low p-6 rounded-3xl border border-primary/10 space-y-3">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-[22px]">health_and_safety</span>
                    <h3 class="font-headline font-bold text-sm text-on-surface">{{ $type === 'clearance' ? 'Clearance Guarantee' : 'The 24-Point Audit' }}</h3>
                </div>
                <p class="text-xs text-slate-text-body leading-relaxed">
                    {{ $type === 'clearance'
                        ? 'Brand new sealed & open-box overstock verified with factory serial numbers, original parts, and direct warranty.'
                        : 'Every device passes voltage stress tests, compressor checks, PCB diagnostics, and ultrasonic sanitization before listing.' }}
                </p>
                <div class="space-y-1.5 text-xs text-primary font-semibold">
                    <div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[15px]">check_circle</span> 100% Genuine OEM Equipment</div>
                    <div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[15px]">check_circle</span> Fast 24-Hour Chennai Delivery</div>
                    <div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[15px]">check_circle</span> Doorstep Payment on Handover</div>
                </div>
            </div>
        </aside>

        <!-- Catalog Grid (Col 4-12) -->
        <main class="lg:col-span-9 flex flex-col gap-6">
            
            <!-- Controls Topbar -->
            <div class="bg-surface-container-lowest p-4 rounded-2xl border border-slate-100 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-3">
                <div class="text-xs text-slate-text-subtle font-medium">
                    Showing <strong id="productCount" class="text-on-surface font-bold">{{ $products->count() }} appliances</strong> of {{ $products->total() }} matching criteria
                </div>
                <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
                    <span class="text-xs text-slate-text-subtle">Sort by:</span>
                    <select onchange="handleSortChange(this.value)" class="bg-surface-container-low border border-slate-200/80 rounded-xl px-3 py-1.5 text-xs font-semibold text-on-surface focus:outline-none focus:ring-1 focus:ring-primary">
                        <option value="featured" {{ request('sort') == 'featured' ? 'selected' : '' }}>Featured & Recommended</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newly Added</option>
                    </select>
                </div>
            </div>

            <!-- Dynamic Product Cards Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" id="productGrid">
                @forelse($products as $prod)
                    @php
                        $id = $prod->id;
                        $title = $prod->title ?? 'Certified Appliance';
                        $category = $prod->category ?? 'Electronics';
                        $size = $prod->size ?? 'Standard Unit';
                        $brand = $prod->brand ?? 'OEM';
                        $price = (float) $prod->price;
                        $origPrice = (float) ($prod->original_price ?? 0);
                        $image = $prod->image ?: 'https://placehold.co/400x300?text=Appliance';
                        $grade = $prod->condition_grade ?? ($type === 'clearance' ? 'Brand New Clearance' : 'Grade A (Certified)');
                        $warranty = $prod->warranty ?? ($type === 'clearance' ? '1 Year Brand Warranty' : '6 Months Standard');
                        $stock = $prod->stock ?? 1;
                    @endphp
                    <div class="product-card bg-surface-container-lowest rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden relative group"
                         data-category="{{ strtolower($category) }}"
                         data-price="{{ $price }}"
                         data-brand="{{ $brand }}">
                        
                        <!-- Condition Badge -->
                        <div class="absolute top-3 left-3 z-10">
                            <span class="px-2.5 py-1 rounded-full bg-white/95 backdrop-blur-md {{ $type === 'clearance' ? 'text-amber-800 border-amber-200' : 'text-primary border-slate-200/60' }} text-[10px] font-bold shadow-xs border flex items-center gap-1">
                                <span class="material-symbols-outlined text-[13px] {{ $type === 'clearance' ? 'text-amber-600' : 'text-emerald-600' }}">
                                    {{ $type === 'clearance' ? 'local_offer' : 'verified' }}
                                </span>
                                {{ $grade }}
                            </span>
                        </div>

                        @if($type === 'clearance' && $stock > 0)
                        <div class="absolute top-3 right-3 z-10">
                            <span class="px-2 py-0.5 rounded-full bg-emerald-600 text-white text-[10px] font-bold shadow-xs">
                                {{ $stock }} in stock
                            </span>
                        </div>
                        @endif

                        <!-- Uniform Image Box -->
                        <a href="{{ route('buy-product.show', ['type' => $type, 'id' => $id]) }}" class="relative bg-slate-50 h-56 flex items-center justify-center p-4 overflow-hidden border-b border-slate-100 block">
                            <img src="{{ $image }}" 
                                 alt="{{ $title }}" 
                                 class="w-full h-full object-contain transition-transform duration-300 group-hover:scale-105" 
                                 onerror="this.src='https://placehold.co/400x300?text=Appliance';" />
                        </a>

                        <!-- Card Body -->
                        <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between gap-2.5">
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-[11px] {{ $type === 'clearance' ? 'text-amber-700' : 'text-primary' }} uppercase font-bold tracking-wider font-headline">{{ $category }}</span>
                                    <span class="text-slate-text-subtle">•</span>
                                    <span class="text-[11px] text-slate-text-subtle font-medium">{{ $size }}</span>
                                </div>
                                <a href="{{ route('buy-product.show', ['type' => $type, 'id' => $id]) }}" class="block">
                                    <h3 class="font-headline font-semibold text-xs leading-snug text-on-surface line-clamp-2 group-hover:text-primary transition-colors">
                                        {{ $title }}
                                    </h3>
                                </a>
                                @php
                                    $discountPercent = ($origPrice && $origPrice > $price) ? (int) round((($origPrice - $price) / $origPrice) * 100) : 0;
                                @endphp
                                <div class="flex items-center justify-between gap-2 mt-1.5">
                                    <p class="text-[11px] text-slate-400 truncate">Brand: <strong class="text-slate-600 font-semibold">{{ $brand }}</strong></p>
                                    @if($discountPercent > 0)
                                        <span class="text-[10px] text-emerald-700 font-semibold bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full whitespace-nowrap shrink-0">{{ $discountPercent }}% OFF</span>
                                    @endif
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between py-2 text-xs text-slate-text-subtle border-t border-slate-100">
                                    <span class="flex items-center gap-1 text-brand-green-deep font-semibold text-[11px]">
                                        <span class="material-symbols-outlined text-[15px]">verified_user</span>
                                        {{ $warranty }}
                                    </span>
                                    <span class="text-[11px] text-slate-text-subtle">Certified Unit</span>
                                </div>

                                <!-- Price Row -->
                                <div class="flex flex-wrap items-baseline gap-x-2 gap-y-1 pt-1 mb-3">
                                    <span class="text-base font-headline font-semibold text-on-surface whitespace-nowrap">₹{{ number_format($price) }}</span>
                                    @if($origPrice && $origPrice > $price)
                                        <span class="text-xs text-slate-400 line-through whitespace-nowrap">₹{{ number_format($origPrice) }}</span>
                                        <span class="text-[10px] text-amber-700 font-bold bg-amber-50 border border-amber-200 px-2 py-0.5 rounded-full whitespace-nowrap shrink-0">Save ₹{{ number_format($origPrice - $price) }}</span>
                                    @else
                                        <span class="text-[11px] text-emerald-700 font-bold bg-emerald-50 px-2 py-0.5 rounded-full whitespace-nowrap shrink-0">All-inclusive Price</span>
                                    @endif
                                </div>

                                <!-- Action Buttons -->
                                <div class="grid grid-cols-2 gap-2">
                                    <button type="button" onclick="handleBuyAction({{ $id }}, '{{ addslashes($title) }}', false, '{{ $type }}')" class="flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface text-xs font-bold font-headline transition-all active:scale-[0.98]">
                                        <span class="material-symbols-outlined text-[16px]">add_shopping_cart</span>
                                        <span>Add Cart</span>
                                    </button>
                                    <a href="{{ route('buy-product.show', ['type' => $type, 'id' => $id]) }}" class="flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-primary hover:bg-brand-green-deep text-white text-xs font-bold font-headline transition-all shadow-xs active:scale-[0.98]">
                                        <span>Buy Now</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-16 text-center space-y-3 bg-surface-container-lowest rounded-3xl border border-slate-100 p-8">
                        <div class="w-16 h-16 rounded-2xl bg-brand-green-surface text-primary flex items-center justify-center mx-auto">
                            <span class="material-symbols-outlined text-[32px]">{{ $type === 'clearance' ? 'local_offer' : 'storefront' }}</span>
                        </div>
                        <h3 class="font-headline font-bold text-base text-on-surface">
                            {{ $type === 'clearance' ? 'No Clearance Stock Listed Yet' : 'No Refurbished Appliances Listed Yet' }}
                        </h3>
                        <p class="text-xs text-slate-text-subtle max-w-sm mx-auto">
                            Products added from the Admin Console will immediately appear in this live catalog.
                        </p>
                    </div>
                @endforelse
            </div>

            <!-- Dynamic Laravel Pagination -->
            @if($products->hasPages())
                <div class="mt-4 p-4 bg-surface-container-lowest rounded-2xl border border-slate-100 shadow-xs flex items-center justify-center">
                    {{ $products->links() }}
                </div>
            @endif

        </main>
    </div>
</div>

<!-- Interactive Toast Notification -->
<div id="cartToast" class="fixed bottom-6 right-6 bg-surface-container-lowest text-on-surface px-4 py-3 rounded-2xl shadow-2xl border border-slate-100 flex items-center gap-3 transform translate-y-24 opacity-0 transition-all duration-300 z-50 pointer-events-none">
    <div class="w-9 h-9 rounded-xl bg-brand-green-surface flex items-center justify-center text-primary">
        <span class="material-symbols-outlined text-[20px]">check_circle</span>
    </div>
    <div>
        <div class="font-headline font-bold text-xs text-on-surface">Added to Cart!</div>
        <div id="toastItemName" class="text-xs text-slate-text-subtle">Appliance</div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Intelligent Product Image Upscaling / Center Padding Detection
    function autoEnlargeProductImage(img) {
        if (!img || !img.naturalWidth || !img.naturalHeight) return;
        const ratio = img.naturalWidth / img.naturalHeight;
        // If image has small dimensions or tall aspect ratio with white border, upscale it smoothly
        if (img.naturalWidth <= 380 || img.naturalHeight <= 380 || (ratio >= 0.55 && ratio <= 1.35)) {
            img.classList.add('scale-125', 'sm:scale-[1.35]');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.product-catalog-img').forEach(img => {
            if (img.complete) {
                autoEnlargeProductImage(img);
            }
        });
    });

    function showCartToast(title) {
        const toast = document.getElementById('cartToast');
        const toastName = document.getElementById('toastItemName');
        if (toastName) toastName.textContent = title;
        if (!toast) return;
        toast.classList.remove('translate-y-24', 'opacity-0');
        toast.classList.add('translate-y-0', 'opacity-100');
        setTimeout(() => {
            toast.classList.add('translate-y-24', 'opacity-0');
            toast.classList.remove('translate-y-0', 'opacity-100');
        }, 3000);
    }

    // Strict Chennai Check & Login Gate for Buy and Sell
    function handleBuyAction(productId, productTitle, isBuyNow, productType = '{{ $type }}') {
        const isAuthed = isUserLoggedIn() || {{ auth()->check() || session('user_id') ? 'true' : 'false' }};
        if (!isAuthed) {
            showLoginToast('Login first to buy or sell');
            return;
        }

        // Strict Chennai Verification
        const district = localStorage.getItem('Sellorax_district') || '';
        const pincode = localStorage.getItem('Sellorax_pincode') || '';
        const isChennai = district.toLowerCase().includes('chennai') || pincode.startsWith('600');
        if (!isChennai) {
            showSelloraxToast('Doorstep delivery and purchases are exclusive to Chennai (600xxx). You are welcome to browse all appliances!', 'error');
            return;
        }

        addDynamicCart(productId, productTitle, isBuyNow, productType);
    }

    async function addDynamicCart(productId, title, isBuyNow, productType) {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        try {
            const res = await fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token || ''
                },
                body: JSON.stringify({ 
                    product_id: productId, 
                    product_type: productType,
                    quantity: 1 
                })
            });
            const data = await res.json();
            if (data.cart_count) {
                const badge = document.getElementById('cartCountBadge');
                if (badge) badge.textContent = data.cart_count;
            }
            if (isBuyNow) {
                window.location.href = "{{ route('cart') }}";
            } else {
                showCartToast(title);
            }
        } catch(err) {
            if (isBuyNow) {
                window.location.href = "{{ route('cart') }}";
            } else {
                showCartToast(title);
            }
        }
    }

    function handleSortChange(sortVal) {
        const url = new URL(window.location.href);
        url.searchParams.set('sort', sortVal);
        window.location.href = url.toString();
    }

    const priceRange = document.getElementById('priceRange');
    const priceDisplay = document.getElementById('priceDisplay');
    const cards = document.querySelectorAll('.product-card');

    priceRange?.addEventListener('input', function(e) {
        const val = parseInt(e.target.value, 10);
        if (priceDisplay) priceDisplay.textContent = '₹' + val.toLocaleString('en-IN');
        applyFilters();
    });

    function applyFilters() {
        const maxPrice = priceRange ? parseInt(priceRange.value, 10) : 999999;
        const checkedBrands = Array.from(document.querySelectorAll('.brand-filter:checked')).map(el => el.value);

        let visibleCount = 0;
        cards.forEach(card => {
            const cardPrice = parseFloat(card.getAttribute('data-price') || '0');
            const cardBrand = card.getAttribute('data-brand') || 'Others';

            const matchPrice = cardPrice <= maxPrice;
            const matchBrand = checkedBrands.length === 0 || checkedBrands.includes(cardBrand);

            if (matchPrice && matchBrand) {
                card.style.display = 'flex';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        const countEl = document.getElementById('productCount');
        if (countEl) countEl.textContent = `${visibleCount} appliances`;
    }
</script>
@endpush