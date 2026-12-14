@extends('layouts.app')

@php
    $isClearance = ($type === 'clearance');
    $title = $product->title ?? 'Certified Appliance';
    $category = $product->category ?? 'Electronics';
    $brand = $product->brand ?? 'OEM';
    $size = $product->size ?? 'Standard Unit';
    $price = (float) $product->price;
    $origPrice = (float) ($product->original_price ?? 0);
    $discountPct = ($origPrice > $price && $origPrice > 0) ? (int) round((($origPrice - $price) / $origPrice) * 100) : 0;
    $stock = (int) ($product->stock ?? 1);
    $grade = $product->condition_grade ?? ($isClearance ? 'Brand New Clearance' : 'Grade A (Certified)');
    $warranty = $product->warranty ?? ($isClearance ? '1 Year Brand Warranty' : '6 Months Standard');
@endphp

@section('title', $title . ' - Sellorax Chennai')

@section('content')
<div class="w-full bg-slate-100/80 border-b border-slate-200/80 py-6 sm:py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Breadcrumb -->
        <nav class="flex flex-wrap items-center gap-1.5 text-xs font-medium text-slate-500" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a>
            <span class="material-symbols-outlined text-[15px] text-slate-400">chevron_right</span>
            <a href="{{ route('buy-product', ['type' => $type]) }}" class="hover:text-primary transition-colors">
                {{ $isClearance ? 'Clearance Stock' : 'Refurbished Electronics' }}
            </a>
            <span class="material-symbols-outlined text-[15px] text-slate-400">chevron_right</span>
            <span class="text-slate-600">{{ $category }}</span>
            <span class="material-symbols-outlined text-[15px] text-slate-400">chevron_right</span>
            <span class="text-slate-900 font-semibold truncate max-w-[220px] sm:max-w-md">{{ $title }}</span>
        </nav>

        <!-- Main Product Showcase Card -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-lg shadow-slate-900/[0.04] p-5 sm:p-8 lg:p-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

                <!-- LEFT: Amazon/Flipkart-Style Multi-Image Gallery -->
                <div class="lg:col-span-6 space-y-4">
                    <!-- Main Image Stage (Click to open Lightbox Preview) -->
                    <div onclick="openProductLightbox(currentImageIndex)"
                         class="relative bg-gradient-to-b from-slate-50 to-white rounded-3xl border border-slate-200/80 h-[320px] sm:h-[430px] flex items-center justify-center p-6 overflow-hidden cursor-zoom-in group">
                        <img id="mainProductImage"
                             src="{{ $images[0] }}"
                             alt="{{ $title }}"
                             class="max-h-full max-w-full w-auto object-contain transition-transform duration-300 group-hover:scale-105"
                             onerror="this.src='https://placehold.co/600x500?text=Sellorax+Appliance';" />

                        <!-- Top-Left Badge -->
                        <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-white/95 backdrop-blur-md {{ $isClearance ? 'text-amber-800 border-amber-200' : 'text-primary border-slate-200' }} text-[11px] font-bold shadow-xs border flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px] {{ $isClearance ? 'text-amber-600' : 'text-emerald-600' }}">
                                {{ $isClearance ? 'local_offer' : 'verified' }}
                            </span>
                            {{ $grade }}
                        </span>

                        <!-- Click-to-zoom Hint -->
                        <span class="absolute bottom-4 right-4 px-3 py-1.5 rounded-full bg-slate-900/75 text-white text-[11px] font-semibold backdrop-blur-md flex items-center gap-1.5 opacity-90 group-hover:opacity-100 transition-opacity">
                            <span class="material-symbols-outlined text-[15px]">zoom_in</span>
                            <span>Click to Preview ({{ count($images) }})</span>
                        </span>
                    </div>

                    <!-- Thumbnails Row (Up to 5 images below main image) -->
                    <div class="grid grid-cols-5 gap-2.5 sm:gap-3">
                        @foreach($images as $idx => $imgUrl)
                        <button type="button"
                                onclick="setMainImage({{ $idx }})"
                                data-thumb-idx="{{ $idx }}"
                                class="product-thumb aspect-square rounded-2xl bg-slate-50 border border-slate-200 p-1.5 flex items-center justify-center overflow-hidden transition-all hover:border-primary focus:outline-none {{ $idx === 0 ? 'ring-2 ring-primary border-primary bg-white' : '' }}">
                            <img src="{{ $imgUrl }}"
                                 alt="{{ $title }} view {{ $idx + 1 }}"
                                 class="w-full h-full object-contain rounded-xl"
                                 onerror="this.src='https://placehold.co/200x200?text=Image';" />
                        </button>
                        @endforeach
                    </div>
                </div>

                <!-- RIGHT: Product Details, Pricing & Buy Actions -->
                <div class="lg:col-span-6 space-y-6">
                    <!-- Category, Brand & Stock -->
                    <div class="space-y-2.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-1 rounded-full {{ $isClearance ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-emerald-50 text-primary border-emerald-200' }} border text-[11px] font-bold uppercase tracking-wider font-headline">
                                {{ $category }}
                            </span>
                            <span class="px-2.5 py-1 rounded-full {{ $stock > 0 ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white' }} text-[11px] font-bold">
                                {{ $stock > 0 ? $stock . ' in stock' : 'Out of Stock' }}
                            </span>
                            <span class="text-xs font-semibold text-slate-500">Brand: <strong class="text-slate-800">{{ $brand }}</strong></span>
                        </div>

                        <h1 class="font-headline text-lg sm:text-xl font-semibold text-slate-900 leading-snug tracking-tight">
                            {{ $title }}
                        </h1>

                        <div class="flex flex-wrap items-center gap-3 text-xs text-slate-600">
                            <span class="inline-flex items-center gap-1 text-emerald-700 font-semibold">
                                <span class="material-symbols-outlined text-[16px]">verified_user</span>
                                {{ $warranty }}
                            </span>
                            <span class="text-slate-300">|</span>
                            <span>Size / Capacity: <strong class="text-slate-800">{{ $size }}</strong></span>
                        </div>
                    </div>

                    <!-- Price Block -->
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                        <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1.5">
                            <span class="text-xl sm:text-2xl font-headline font-semibold text-slate-900 whitespace-nowrap">₹{{ number_format($price) }}</span>
                            @if($origPrice > $price)
                                <span class="text-base text-slate-400 line-through whitespace-nowrap">₹{{ number_format($origPrice) }}</span>
                                <span class="text-xs text-emerald-700 font-bold bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-full whitespace-nowrap shrink-0">{{ $discountPct }}% OFF</span>
                                <span class="text-xs text-amber-700 font-bold bg-amber-50 border border-amber-200 px-2.5 py-1 rounded-full whitespace-nowrap shrink-0">Save ₹{{ number_format($origPrice - $price) }}</span>
                            @else
                                <span class="text-xs text-emerald-700 font-bold bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-full whitespace-nowrap shrink-0">All-inclusive Price</span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-500">Inclusive of all taxes • <strong class="text-primary">Free Doorstep Delivery</strong> across Chennai within 24–48 hours.</p>
                    </div>

                    <!-- Quantity + Add to Cart + Buy Now -->
                    <div class="space-y-3">
                        <div class="flex items-center gap-4">
                            <span class="text-xs font-bold text-slate-700 font-headline uppercase tracking-wider">Quantity</span>
                            <div class="inline-flex items-center rounded-xl border border-slate-200 bg-white overflow-hidden">
                                <button type="button" onclick="adjustDetailQty(-1)" class="w-9 h-9 flex items-center justify-center text-slate-700 hover:bg-slate-100 font-bold transition-colors">−</button>
                                <input id="detailQty" type="number" value="1" min="1" max="{{ max(1, $stock) }}" readonly class="w-11 text-center text-sm font-bold text-slate-900 focus:outline-none bg-transparent" />
                                <button type="button" onclick="adjustDetailQty(1)" class="w-9 h-9 flex items-center justify-center text-slate-700 hover:bg-slate-100 font-bold transition-colors">+</button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                            <button type="button"
                                    onclick="detailBuyAction(false)"
                                    {{ $stock <= 0 ? 'disabled' : '' }}
                                    class="py-3.5 px-5 rounded-2xl bg-slate-100 hover:bg-slate-200 disabled:opacity-50 text-slate-900 font-headline font-bold text-sm flex items-center justify-center gap-2 transition-all active:scale-[0.98]">
                                <span class="material-symbols-outlined text-[20px]">add_shopping_cart</span>
                                <span>Add to Cart</span>
                            </button>
                            <button type="button"
                                    onclick="detailBuyAction(true)"
                                    {{ $stock <= 0 ? 'disabled' : '' }}
                                    class="py-3.5 px-5 rounded-2xl bg-primary hover:bg-brand-green-deep disabled:opacity-50 text-white font-headline font-bold text-sm flex items-center justify-center gap-2 transition-all shadow-md hover:shadow-lg active:scale-[0.98]">
                                <span class="material-symbols-outlined text-[20px]">bolt</span>
                                <span>Buy Now</span>
                            </button>
                        </div>
                    </div>

                    <!-- Specifications Grid -->
                    <div class="rounded-2xl border border-slate-200/80 overflow-hidden">
                        <div class="bg-slate-50 px-4 py-2.5 border-b border-slate-200/80 text-xs font-headline font-bold text-slate-800 uppercase tracking-wider">
                            Product Specifications
                        </div>
                        <div class="divide-y divide-slate-100 text-xs">
                            <div class="grid grid-cols-3 px-4 py-2.5">
                                <span class="text-slate-500 font-medium">Brand</span>
                                <span class="col-span-2 text-slate-900 font-semibold">{{ $brand }}</span>
                            </div>
                            <div class="grid grid-cols-3 px-4 py-2.5">
                                <span class="text-slate-500 font-medium">Category</span>
                                <span class="col-span-2 text-slate-900 font-semibold">{{ $category }}</span>
                            </div>
                            <div class="grid grid-cols-3 px-4 py-2.5">
                                <span class="text-slate-500 font-medium">Size / Capacity</span>
                                <span class="col-span-2 text-slate-900 font-semibold">{{ $size }}</span>
                            </div>
                            <div class="grid grid-cols-3 px-4 py-2.5">
                                <span class="text-slate-500 font-medium">Condition</span>
                                <span class="col-span-2 text-slate-900 font-semibold">{{ $grade }}</span>
                            </div>
                            <div class="grid grid-cols-3 px-4 py-2.5">
                                <span class="text-slate-500 font-medium">Warranty</span>
                                <span class="col-span-2 text-emerald-700 font-semibold">{{ $warranty }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Assurance Perks -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 pt-1">
                        <div class="flex items-center gap-2.5 p-3 rounded-2xl bg-emerald-50/70 border border-emerald-200/60">
                            <span class="material-symbols-outlined text-primary text-[20px]">verified</span>
                            <div class="text-[11px] leading-tight">
                                <p class="font-bold text-slate-900">{{ $isClearance ? 'Genuine OEM' : '24-Point Audit' }}</p>
                                <p class="text-slate-600">Quality Verified</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5 p-3 rounded-2xl bg-slate-50 border border-slate-200/80">
                            <span class="material-symbols-outlined text-primary text-[20px]">local_shipping</span>
                            <div class="text-[11px] leading-tight">
                                <p class="font-bold text-slate-900">Free Delivery</p>
                                <p class="text-slate-600">Chennai Hub</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5 p-3 rounded-2xl bg-slate-50 border border-slate-200/80">
                            <span class="material-symbols-outlined text-primary text-[20px]">payments</span>
                            <div class="text-[11px] leading-tight">
                                <p class="font-bold text-slate-900">Pay on Delivery</p>
                                <p class="text-slate-600">UPI / Cash</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Related Products -->
        @if(count($relatedProducts) > 0)
        <div class="pt-4 space-y-5">
            <div class="flex items-center justify-between">
                <h2 class="font-headline text-xl sm:text-2xl font-extrabold text-slate-900">
                    More {{ $isClearance ? 'Clearance Stock Deals' : 'Certified Refurbished Appliances' }}
                </h2>
                <a href="{{ route('buy-product', ['type' => $type]) }}" class="text-xs font-headline font-bold text-primary hover:underline flex items-center gap-1">
                    <span>View All</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($relatedProducts as $rel)
                @php
                    $relPrice = (float) $rel->price;
                    $relOrig = (float) ($rel->original_price ?? 0);
                    $relImg = $rel->image ?: 'https://placehold.co/400x300?text=Appliance';
                @endphp
                <a href="{{ route('buy-product.show', ['type' => $type, 'id' => $rel->id]) }}" class="bg-white rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-xl transition-all overflow-hidden flex flex-col group">
                    <div class="h-44 bg-slate-50 flex items-center justify-center p-4 border-b border-slate-100">
                        <img src="{{ $relImg }}" alt="{{ $rel->title }}" class="max-h-36 w-auto object-contain group-hover:scale-105 transition-transform duration-300" />
                    </div>
                    <div class="p-4 space-y-1.5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[10px] font-bold uppercase text-primary">{{ $rel->category }}</span>
                            <h3 class="font-headline font-bold text-xs text-slate-900 line-clamp-2 mt-0.5 group-hover:text-primary">{{ $rel->title }}</h3>
                        </div>
                        <div class="flex flex-wrap items-baseline gap-2 pt-2">
                            <span class="text-lg font-headline font-extrabold text-slate-900 whitespace-nowrap">₹{{ number_format($relPrice) }}</span>
                            @if($relOrig > $relPrice)
                                <span class="text-xs text-slate-400 line-through whitespace-nowrap">₹{{ number_format($relOrig) }}</span>
                            @endif
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</div>

<!-- FULL-SCREEN IMAGE PREVIEW LIGHTBOX MODAL -->
<div id="productLightbox"
     class="fixed inset-0 z-[80] hidden items-center justify-center bg-slate-950/90 backdrop-blur-md p-4 select-none"
     role="dialog"
     aria-modal="true"
     aria-label="Product Image Preview">
    <!-- Close (X) Button -->
    <button type="button"
            onclick="closeProductLightbox()"
            aria-label="Close image preview"
            class="absolute top-4 right-4 sm:top-6 sm:right-6 z-20 w-11 h-11 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center transition-colors backdrop-blur-md">
        <span class="material-symbols-outlined text-[24px]">close</span>
    </button>

    <!-- Image Counter -->
    <div id="lightboxCounter" class="absolute top-5 left-5 sm:top-7 sm:left-7 z-20 px-3 py-1 rounded-full bg-white/15 text-white text-xs font-headline font-bold backdrop-blur-md">
        1 / {{ count($images) }}
    </div>

    <!-- Left Arrow -->
    @if(count($images) > 1)
    <button type="button"
            onclick="stepProductLightbox(-1)"
            aria-label="Previous image"
            class="absolute left-3 sm:left-6 z-20 w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-white/15 hover:bg-white/30 text-white flex items-center justify-center transition-colors backdrop-blur-md">
        <span class="material-symbols-outlined text-[28px]">chevron_left</span>
    </button>
    @endif

    <!-- Main Lightbox Image (Uniform Fixed-Size Stage) -->
    <div class="w-[86vw] max-w-3xl h-[62vh] sm:h-[74vh] bg-white rounded-3xl p-4 sm:p-6 flex items-center justify-center shadow-2xl">
        <img id="lightboxImage"
             src="{{ $images[0] }}"
             alt="{{ $title }}"
             class="w-full h-full object-contain" />
    </div>

    <!-- Right Arrow -->
    @if(count($images) > 1)
    <button type="button"
            onclick="stepProductLightbox(1)"
            aria-label="Next image"
            class="absolute right-3 sm:right-6 z-20 w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-white/15 hover:bg-white/30 text-white flex items-center justify-center transition-colors backdrop-blur-md">
        <span class="material-symbols-outlined text-[28px]">chevron_right</span>
    </button>
    @endif

    <!-- Bottom Thumbnail Strip inside Lightbox -->
    @if(count($images) > 1)
    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2 bg-black/40 px-3 py-2 rounded-2xl backdrop-blur-md max-w-[90vw] overflow-x-auto">
        @foreach($images as $idx => $imgUrl)
        <button type="button"
                onclick="setLightboxImage({{ $idx }})"
                data-lb-thumb="{{ $idx }}"
                class="lb-thumb w-11 h-11 rounded-xl overflow-hidden border-2 transition-all shrink-0 {{ $idx === 0 ? 'border-emerald-400 scale-105' : 'border-white/25 opacity-70 hover:opacity-100' }}">
            <img src="{{ $imgUrl }}" alt="Preview {{ $idx + 1 }}" class="w-full h-full object-cover bg-white" />
        </button>
        @endforeach
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    const PRODUCT_IMAGES = @json(array_values($images));
    const MAX_STOCK = {{ max(1, $stock) }};
    let currentImageIndex = 0;

    function setMainImage(idx) {
        if (!PRODUCT_IMAGES.length) return;
        currentImageIndex = (idx + PRODUCT_IMAGES.length) % PRODUCT_IMAGES.length;
        const mainImg = document.getElementById('mainProductImage');
        if (mainImg) mainImg.src = PRODUCT_IMAGES[currentImageIndex];

        document.querySelectorAll('.product-thumb').forEach((btn, i) => {
            if (i === currentImageIndex) {
                btn.classList.add('ring-2', 'ring-primary', 'border-primary', 'bg-white');
            } else {
                btn.classList.remove('ring-2', 'ring-primary', 'border-primary', 'bg-white');
            }
        });
    }

    function selectAndPreviewImage(idx) {
        setMainImage(idx);
        openProductLightbox(idx);
    }

    function setLightboxImage(idx) {
        setMainImage(idx);
        const lbImg = document.getElementById('lightboxImage');
        const counter = document.getElementById('lightboxCounter');
        if (lbImg) lbImg.src = PRODUCT_IMAGES[currentImageIndex];
        if (counter) counter.textContent = `${currentImageIndex + 1} / ${PRODUCT_IMAGES.length}`;

        document.querySelectorAll('.lb-thumb').forEach((btn, i) => {
            if (i === currentImageIndex) {
                btn.classList.add('border-emerald-400', 'scale-105');
                btn.classList.remove('border-white/25', 'opacity-70');
            } else {
                btn.classList.remove('border-emerald-400', 'scale-105');
                btn.classList.add('border-white/25', 'opacity-70');
            }
        });
    }

    function openProductLightbox(idx) {
        setLightboxImage(typeof idx === 'number' ? idx : currentImageIndex);
        const modal = document.getElementById('productLightbox');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeProductLightbox() {
        const modal = document.getElementById('productLightbox');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function stepProductLightbox(delta) {
        setLightboxImage(currentImageIndex + delta);
    }

    document.getElementById('productLightbox')?.addEventListener('click', function (e) {
        if (e.target === this) closeProductLightbox();
    });

    document.addEventListener('keydown', function (e) {
        const modal = document.getElementById('productLightbox');
        if (!modal || modal.classList.contains('hidden')) return;
        if (e.key === 'Escape') closeProductLightbox();
        if (e.key === 'ArrowLeft') stepProductLightbox(-1);
        if (e.key === 'ArrowRight') stepProductLightbox(1);
    });

    function adjustDetailQty(delta) {
        const input = document.getElementById('detailQty');
        if (!input) return;
        const next = Math.min(MAX_STOCK, Math.max(1, (parseInt(input.value, 10) || 1) + delta));
        input.value = next;
    }

    async function detailBuyAction(isBuyNow) {
        if (typeof requireAuth === 'function' && !requireAuth()) {
            return;
        }
        const qty = parseInt(document.getElementById('detailQty')?.value || '1', 10) || 1;
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        const payload = {
            product_type: '{{ $type }}',
            quantity: qty,
            @if($isClearance)
            clearance_product_id: {{ $product->id }}
            @else
            second_hand_product_id: {{ $product->id }}
            @endif
        };

        try {
            const res = await fetch('{{ route("cart.add") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (data && data.success) {
                if (typeof refreshGlobalCartBadge === 'function') {
                    refreshGlobalCartBadge(data.cart_count);
                }
                if (isBuyNow) {
                    window.location.href = '{{ route("cart") }}';
                } else if (typeof showSelloraxToast === 'function') {
                    showSelloraxToast(@json($title) + ' added to cart!', 'success');
                }
            } else if (typeof showSelloraxToast === 'function') {
                showSelloraxToast(data?.message || 'Could not add item to cart.', 'error');
            }
        } catch (err) {
            if (typeof showSelloraxToast === 'function') {
                showSelloraxToast('Network error adding to cart.', 'error');
            }
        }
    }
</script>
@endpush
