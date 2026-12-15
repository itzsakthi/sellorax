@extends('layouts.app')

@section('title', 'Your Shopping Cart - Sellorax')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex items-center gap-3 pb-6 border-b border-slate-100">
        <h1 class="font-headline text-2xl sm:text-3xl font-extrabold text-on-surface">Your Shopping Cart</h1>
        <span id="cartHeaderBadge" class="px-2.5 py-0.5 rounded-full bg-brand-green-surface text-primary text-xs font-bold font-headline">
            {{ count($cartItems) }} Items
        </span>
    </div>

    <!-- 24 HOURS EXPRESS DELIVERY GUARANTEE IN GREEN TEXT -->
    <div class="mt-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200/80 flex items-center justify-center gap-2.5 shadow-xs">
        <span class="material-symbols-outlined text-emerald-700 text-[22px]">bolt</span>
        <span class="font-headline font-black text-sm sm:text-base text-emerald-800 tracking-tight">We will deliver in 24hrs time</span>
    </div>

    @if(session('success'))
    <div class="mt-4 p-4 rounded-2xl bg-brand-green-surface border border-primary/20 text-brand-green-deep font-headline font-bold text-xs flex items-center justify-between">
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-primary text-[20px]">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
        <button onclick="this.parentElement.remove()" class="text-slate-400 hover:text-slate-700">
            <span class="material-symbols-outlined text-[16px]">close</span>
        </button>
    </div>
    @endif

    @if(session('error'))
    <div class="mt-4 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 font-headline font-bold text-xs flex items-center justify-between">
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-rose-600 text-[20px]">error</span>
            <span>{{ session('error') }}</span>
        </div>
        <button onclick="this.parentElement.remove()" class="text-slate-400 hover:text-slate-700">
            <span class="material-symbols-outlined text-[16px]">close</span>
        </button>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mt-8">
        
        <!-- Cart Items List (8 cols) -->
        <div class="lg:col-span-8 space-y-4" id="cartItemsContainer">
            @forelse($cartItems as $item)
            @php
                $product = $item->product ?? $item->secondHandProduct ?? $item->clearanceProduct ?? null;
                $title = $product ? ($product->title ?? $product->name) : 'Certified Appliance';
                $brand = $product ? $product->brand : 'Certified';
                $size = $product ? $product->size : 'Standard Unit';
                $isClearance = ($item->product_type === 'clearance' || $item->clearance_product_id);
                $grade = $product ? ($product->condition_grade ?? ($isClearance ? 'Brand New Clearance' : 'Grade A (Certified)')) : 'Grade A';
                $price = $product ? (float) $product->price : 0;
                $image = $product ? $product->image : 'https://placehold.co/200x200?text=Appliance';
                $qty = $item->quantity ?? 1;
                $itemId = $item->id;
            @endphp
            <div id="cartItemRow_{{ $itemId }}" class="bg-surface-container-lowest rounded-3xl border border-slate-100 p-5 sm:p-6 shadow-sm flex flex-col sm:flex-row items-center gap-5 transition-all">
                <div class="w-28 h-28 rounded-2xl bg-surface-container-low p-2 flex items-center justify-center flex-shrink-0">
                    <img src="{{ $image }}" alt="{{ $title }}" class="w-full h-full object-contain" onerror="this.src='https://placehold.co/200x200?text=Appliance';" />
                </div>
                <div class="flex-1 min-w-0 space-y-2 text-center sm:text-left">
                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                        <span class="text-[10px] font-bold uppercase tracking-wider {{ $isClearance ? 'text-amber-800 bg-amber-100 px-2 py-0.5 rounded' : 'text-primary' }} font-headline">
                            {{ $isClearance ? 'Clearance Stock' : $brand }}
                        </span>
                        <span class="text-xs text-slate-300">•</span>
                        <span class="text-xs text-slate-text-subtle">{{ $grade }}</span>
                        @if($size)
                        <span class="text-xs text-slate-300">•</span>
                        <span class="text-xs font-bold text-slate-700 bg-slate-100 px-2 py-0.5 rounded">{{ $size }}</span>
                        @endif
                    </div>
                    <h3 class="font-headline font-bold text-sm sm:text-base text-on-surface">{{ $title }}</h3>
                    <div class="flex items-baseline justify-center sm:justify-start gap-2">
                        <span class="font-headline text-lg font-extrabold text-on-surface" id="itemTotal_{{ $itemId }}">₹{{ number_format($price * $qty, 2) }}</span>
                        <span class="text-xs text-slate-400 font-medium">(₹{{ number_format($price) }} each)</span>
                    </div>
                    
                    <div class="flex items-center justify-center sm:justify-start gap-4 pt-1">
                        <!-- AJAX Zero-Reload Quantity Controller -->
                        <div class="flex items-center rounded-xl bg-surface-container border border-slate-200/80 overflow-hidden">
                            <button type="button" onclick="ajaxChangeQty({{ $itemId }}, -1)" class="px-3 py-1 text-slate-600 hover:bg-slate-200 transition-colors font-bold text-sm active:scale-90">-</button>
                            <span id="itemQty_{{ $itemId }}" class="px-3 py-1 text-xs font-bold text-on-surface min-w-[28px] text-center">{{ $qty }}</span>
                            <button type="button" onclick="ajaxChangeQty({{ $itemId }}, 1)" class="px-3 py-1 text-slate-600 hover:bg-slate-200 transition-colors font-bold text-sm active:scale-90">+</button>
                        </div>
                        <button type="button" onclick="ajaxRemoveItem({{ $itemId }})" class="text-xs text-rose-600 font-semibold hover:underline flex items-center gap-1">
                            <span class="material-symbols-outlined text-[15px]">delete</span>
                            <span>Remove</span>
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <div class="bg-surface-container-lowest rounded-3xl border border-slate-100 p-12 text-center space-y-4 shadow-sm">
                <div class="w-16 h-16 rounded-2xl bg-brand-green-surface text-primary flex items-center justify-center mx-auto">
                    <span class="material-symbols-outlined text-[32px]">shopping_cart</span>
                </div>
                <div class="space-y-1">
                    <h3 class="font-headline font-bold text-base text-on-surface">Your cart is currently empty</h3>
                    <p class="text-xs text-slate-text-subtle max-w-sm mx-auto">Explore our certified refurbished and brand-new clearance stock electronics ready for doorstep delivery.</p>
                </div>
                <div class="flex items-center justify-center gap-3 pt-2">
                    <a href="{{ route('buy-product', ['type' => 'second_hand']) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary hover:bg-brand-green-deep text-white text-xs font-headline font-bold transition-all shadow-xs">
                        <span class="material-symbols-outlined text-[18px]">recycling</span>
                        <span>Browse 2nd Hand</span>
                    </a>
                    <a href="{{ route('buy-product', ['type' => 'clearance']) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-headline font-bold transition-all shadow-xs">
                        <span class="material-symbols-outlined text-[18px]">local_offer</span>
                        <span>Browse Clearance</span>
                    </a>
                </div>
            </div>
            @endforelse

            <div id="dynamicEmptyCartCard" class="bg-surface-container-lowest rounded-3xl border border-slate-100 p-12 text-center space-y-4 shadow-sm hidden">
                <div class="w-16 h-16 rounded-2xl bg-brand-green-surface text-primary flex items-center justify-center mx-auto">
                    <span class="material-symbols-outlined text-[32px]">shopping_cart</span>
                </div>
                <div class="space-y-1">
                    <h3 class="font-headline font-bold text-base text-on-surface">Your cart is empty</h3>
                    <p class="text-xs text-slate-text-subtle max-w-sm mx-auto">Add certified refurbished or clearance appliances to proceed.</p>
                </div>
                <a href="{{ route('buy-product') }}" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-primary hover:bg-brand-green-deep text-white text-xs font-headline font-bold transition-all shadow-xs">
                    <span>Explore Products</span>
                </a>
            </div>
        </div>

        <!-- Order Summary (4 cols) -->
        <aside class="lg:col-span-4 space-y-4">
            <div class="bg-surface-container-lowest rounded-3xl border border-slate-100 shadow-sm p-6 space-y-5">
                <h3 class="font-headline font-bold text-base text-on-surface pb-3 border-b border-slate-100">Order Summary</h3>
                <div class="space-y-3 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-text-body">Items Subtotal</span>
                        <span class="font-bold text-on-surface" id="summarySubtotal">₹{{ number_format($subtotal ?? 0, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-text-body">Chennai Express Delivery (24 hrs)</span>
                        <span class="text-primary font-bold">FREE</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-text-body">Diagnostic Health Certification</span>
                        <span class="text-primary font-bold">Free</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-text-body">Standard Warranty</span>
                        <span class="font-bold text-primary">Included</span>
                    </div>
                </div>

                <div class="flex items-baseline justify-between pt-3 border-t border-slate-100">
                    <span class="text-xs font-bold font-headline uppercase text-on-surface">Total Amount</span>
                    <span class="font-headline text-2xl font-extrabold text-primary" id="summaryTotal">₹{{ number_format($totalAmount ?? 0, 2) }}</span>
                </div>

                <div id="checkoutActionArea">
                    @if(!empty($cartItems) && count($cartItems) > 0)
                        <button type="button" onclick="handleCheckoutClick()" class="w-full py-4 rounded-2xl bg-primary hover:bg-brand-green-deep text-white font-headline font-bold text-sm transition-all shadow-md active:scale-[0.98] flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">verified_user</span>
                            <span>Proceed to Doorstep Checkout</span>
                        </button>
                    @else
                        <button disabled class="w-full py-4 rounded-2xl bg-slate-200 text-slate-400 font-headline font-bold text-sm cursor-not-allowed">
                            Cart is Empty
                        </button>
                    @endif
                </div>

                <div class="text-[11px] text-slate-400 text-center flex items-center justify-center gap-1">
                    <span class="material-symbols-outlined text-[15px] text-emerald-600">lock</span>
                    <span>Doorstep UPI / Cash Payment on Inspection</span>
                </div>
            </div>
        </aside>
    </div>
</div>

<!-- Address Missing Notice Modal (Redirects to Profile Address Section) -->
<div id="addressRequiredModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm hidden p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl border border-slate-100 space-y-4 relative">
        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-[28px]">home_pin</span>
        </div>
        <div>
            <h3 class="font-headline font-bold text-lg text-on-surface">Doorstep Delivery Address Required</h3>
            <p class="text-xs text-slate-text-subtle mt-1 leading-relaxed">
                Before completing your order, please provide your delivery address in your profile so our team can coordinate doorstep dispatch in Chennai.
            </p>
        </div>
        <div class="flex items-center justify-end gap-3 pt-2">
            <button onclick="closeAddressModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all">
                Cancel
            </button>
            <a href="{{ route('profile', ['return_to' => route('cart')]) }}#addressSection" class="px-5 py-2.5 rounded-xl bg-primary text-white text-xs font-headline font-bold hover:bg-brand-green-deep transition-all shadow-sm">
                Add Address in Profile
            </a>
        </div>
    </div>
</div>

<!-- CONFIRM DELIVERY ADDRESS MODAL (Displays address with option to edit without changing permanent profile) -->
<div id="confirmOrderAddressModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm hidden p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-slate-100 space-y-4 relative">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div class="flex items-center gap-2.5">
                <span class="material-symbols-outlined text-primary text-[24px]">local_shipping</span>
                <h3 class="font-headline font-bold text-lg text-on-surface">Confirm Doorstep Delivery Address</h3>
            </div>
            <button onclick="closeConfirmAddressModal()" class="p-1 text-slate-400 hover:text-slate-600">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <!-- Read-only address preview card -->
        <div id="defaultAddressCard" class="p-4 rounded-2xl bg-surface-container-low border border-slate-200/80 space-y-1.5">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 font-headline">Delivery Destination</span>
                <button type="button" onclick="toggleEditOrderAddress()" class="text-xs text-primary font-bold hover:underline flex items-center gap-1">
                    <span class="material-symbols-outlined text-[15px]">edit</span>
                    <span>Change for this order</span>
                </button>
            </div>
            <div class="font-headline font-bold text-sm text-on-surface" id="modalUserNameDisplay">-</div>
            <p class="text-xs text-slate-600 leading-relaxed" id="modalAddressDisplay">-</p>
            <div class="text-xs font-mono text-slate-500" id="modalPhonePincodeDisplay">-</div>
        </div>

        <!-- Editable fields for this order only (toggled) -->
        <div id="orderAddressEditSection" class="space-y-3 hidden p-4 rounded-2xl bg-amber-50/50 border border-amber-200">
            <div class="text-[11px] font-bold text-amber-800 flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">info</span>
                <span>Modifications apply to this order only (won't alter your profile address).</span>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Delivery Address *</label>
                <textarea id="orderOverrideAddress" rows="2" class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Locality / Area</label>
                    <input type="text" id="orderOverrideLocality" class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Chennai Pincode (600xxx) *</label>
                    <input type="text" id="orderOverridePincode" class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary" />
                </div>
            </div>
        </div>

        <div class="p-3 rounded-2xl bg-brand-green-surface border border-primary/10 flex items-center gap-2 text-xs text-brand-green-deep">
            <span class="material-symbols-outlined text-[18px] text-primary">bolt</span>
            <span>Guaranteed doorstep delivery in 24 hours across Chennai. Pay by Cash / UPI on handover.</span>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
            <button onclick="closeConfirmAddressModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all">
                Cancel
            </button>
            <button type="button" onclick="submitFinalCheckoutOrder()" class="px-6 py-2.5 rounded-xl bg-primary text-white text-xs font-headline font-bold hover:bg-brand-green-deep transition-all shadow-md active:scale-95 flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[18px]">task_alt</span>
                <span>Confirm & Place Order</span>
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let cachedUserData = null;

    // AJAX Quantity Modifier
    async function ajaxChangeQty(itemId, delta) {
        const qtySpan = document.getElementById(`itemQty_${itemId}`);
        if (!qtySpan) return;
        const currentQty = parseInt(qtySpan.textContent, 10);
        const targetQty = currentQty + delta;

        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        try {
            const res = await fetch(`/cart/update/${itemId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token || ''
                },
                body: JSON.stringify({ quantity: targetQty })
            });

            const data = await res.json();
            if (data.success) {
                if (data.deleted) {
                    const row = document.getElementById(`cartItemRow_${itemId}`);
                    if (row) row.remove();
                } else {
                    qtySpan.textContent = data.quantity;
                    const itemTotalEl = document.getElementById(`itemTotal_${itemId}`);
                    if (itemTotalEl) itemTotalEl.textContent = data.item_total_formatted;
                }

                // Update summary & badge
                document.getElementById('summarySubtotal').textContent = data.subtotal_formatted;
                document.getElementById('summaryTotal').textContent = data.total_amount_formatted;
                
                const badge = document.getElementById('cartCountBadge');
                if (badge) badge.textContent = data.cart_count;

                const headerBadge = document.getElementById('cartHeaderBadge');
                if (headerBadge) headerBadge.textContent = `${data.items_count} Items`;

                if (data.items_count === 0) {
                    showEmptyCartUI();
                }
            }
        } catch (err) {
            console.error('Failed to update cart quantity:', err);
        }
    }

    // AJAX Remove Item
    async function ajaxRemoveItem(itemId) {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        try {
            const res = await fetch(`/cart/remove/${itemId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token || ''
                }
            });

            const data = await res.json();
            if (data.success) {
                const row = document.getElementById(`cartItemRow_${itemId}`);
                if (row) row.remove();

                document.getElementById('summarySubtotal').textContent = data.subtotal_formatted;
                document.getElementById('summaryTotal').textContent = data.total_amount_formatted;
                
                const badge = document.getElementById('cartCountBadge');
                if (badge) badge.textContent = data.cart_count;

                const headerBadge = document.getElementById('cartHeaderBadge');
                if (headerBadge) headerBadge.textContent = `${data.items_count} Items`;

                showSelloraxToast('Item removed from cart');

                if (data.items_count === 0) {
                    showEmptyCartUI();
                }
            }
        } catch (err) {
            console.error('Failed to remove item:', err);
        }
    }

    function showEmptyCartUI() {
        const emptyCard = document.getElementById('dynamicEmptyCartCard');
        if (emptyCard) emptyCard.classList.remove('hidden');

        const actionArea = document.getElementById('checkoutActionArea');
        if (actionArea) {
            actionArea.innerHTML = `
                <button disabled class="w-full py-4 rounded-2xl bg-slate-200 text-slate-400 font-headline font-bold text-sm cursor-not-allowed">
                    Cart is Empty
                </button>
            `;
        }
    }

    function closeAddressModal() {
        document.getElementById('addressRequiredModal')?.classList.add('hidden');
    }

    function closeConfirmAddressModal() {
        document.getElementById('confirmOrderAddressModal')?.classList.add('hidden');
    }

    function toggleEditOrderAddress() {
        const sec = document.getElementById('orderAddressEditSection');
        if (sec) sec.classList.toggle('hidden');
    }

    // Doorstep Checkout with Authentication & Profile Address Check
    async function handleCheckoutClick() {
        const isAuthed = {{ auth()->check() || session('user_id') ? 'true' : 'false' }};
        if (!isAuthed) {
            showLoginToast('Please sign in first to checkout');
            return;
        }

        // Verify address via API
        try {
            const res = await fetch("{{ route('profile.check-address') }}");
            const data = await res.json();
            
            if (!data.authenticated) {
                showLoginToast('Please sign in to complete checkout');
                return;
            }

            if (!data.has_address) {
                document.getElementById('addressRequiredModal')?.classList.remove('hidden');
                return;
            }

            cachedUserData = data.user;

            // Populate the confirmation modal
            document.getElementById('modalUserNameDisplay').textContent = data.user.name;
            const cartDisplayAddr = data.user.address ? (data.user.address + ', ' + (data.user.locality || 'Chennai')) : ('Exact Location Pin • ' + (data.user.locality || 'Chennai'));
            document.getElementById('modalAddressDisplay').textContent = cartDisplayAddr;
            document.getElementById('modalPhonePincodeDisplay').textContent = (data.user.phone ? 'Phone: ' + data.user.phone + ' • ' : '') + 'Pincode: ' + (data.user.pincode || '600001');

            document.getElementById('orderOverrideAddress').value = data.user.address || 'Exact Location Pin (See Map Link)';
            document.getElementById('orderOverrideLocality').value = data.user.locality || 'Chennai';
            document.getElementById('orderOverridePincode').value = data.user.pincode || '600001';

            // Open the Address Confirmation Modal
            document.getElementById('confirmOrderAddressModal')?.classList.remove('hidden');

        } catch (err) {
            console.error('Error fetching address check:', err);
            showSelloraxToast('Could not verify profile address. Please try again.', 'error');
        }
    }

    // Submit final order with potential temporary address override
    async function submitFinalCheckoutOrder() {
        const overrideAddr = document.getElementById('orderOverrideAddress')?.value.trim();
        const overrideLocality = document.getElementById('orderOverrideLocality')?.value.trim();
        const overridePincode = document.getElementById('orderOverridePincode')?.value.trim();

        // Strict Chennai validation check (600xxx pincode required)
        if (!/^600\d{3}$/.test(overridePincode || '')) {
            showSelloraxToast('Doorstep delivery is strictly exclusive to Chennai pincodes (600xxx).', 'error');
            return;
        }

        closeConfirmAddressModal();
        showAppleLoader('Confirming doorstep order...');

        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        try {
            const checkoutRes = await fetch("{{ route('cart.checkout') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token || ''
                },
                body: JSON.stringify({
                    override_address: overrideAddr,
                    override_locality: overrideLocality,
                    override_pincode: overridePincode
                })
            });

            const checkoutData = await checkoutRes.json();
            if (checkoutData.success) {
                window.location.href = checkoutData.redirect || "{{ route('purchase-history') }}";
            } else if (checkoutData.address_required) {
                hideAppleLoader();
                document.getElementById('addressRequiredModal')?.classList.remove('hidden');
            } else {
                hideAppleLoader();
                showSelloraxToast(checkoutData.message || 'Error completing checkout', 'error');
            }
        } catch (err) {
            hideAppleLoader();
            showSelloraxToast('Network error during checkout. Please try again.', 'error');
        }
    }
</script>
@endpush