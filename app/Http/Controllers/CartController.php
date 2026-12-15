<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\ClearanceProduct;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SecondHandProduct;
use App\Models\User;
use App\Support\LocationHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CartController extends Controller
{
    private function getSessionId(Request $request): string
    {
        if (!$request->session()->has('cart_session_id')) {
            $request->session()->put('cart_session_id', 'sess_' . Str::random(24));
        }
        return $request->session()->get('cart_session_id');
    }

    private function getAuthUser()
    {
        $user = Auth::user();
        if (!$user && session('user_id')) {
            $user = User::find(session('user_id'));
            if ($user) {
                Auth::login($user, true);
            }
        }
        return $user;
    }

    public function index(Request $request)
    {
        $sessionId = $this->getSessionId($request);
        $user = $this->getAuthUser();
        $userId = $user ? $user->id : null;

        try {
            $cartItems = CartItem::where(function ($q) use ($sessionId, $userId) {
                $q->where('session_id', $sessionId);
                if ($userId) {
                    $q->orWhere('user_id', $userId);
                }
            })->with(['secondHandProduct', 'clearanceProduct'])->get();
        } catch (\Exception $e) {
            $cartItems = collect();
        }

        $subtotal = 0;
        foreach ($cartItems as $item) {
            $prod = $item->product;
            $itemPrice = $prod ? (float) $prod->price : 0;
            $subtotal += ($itemPrice * $item->quantity);
        }

        $deliveryFee = 0; // Free in Chennai
        $totalAmount = $subtotal + $deliveryFee;

        return view('pages.cart', compact('cartItems', 'subtotal', 'deliveryFee', 'totalAmount', 'user'));
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'second_hand_product_id' => 'nullable|integer',
            'clearance_product_id' => 'nullable|integer',
            'product_id' => 'nullable|integer',
            'product_type' => 'nullable|string',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $productType = $request->input('product_type', 'second_hand');
        if ($request->filled('clearance_product_id') || $productType === 'clearance') {
            $productType = 'clearance';
            $productId = $request->clearance_product_id ?? $request->product_id;
            $product = ClearanceProduct::find($productId);
        } else {
            $productType = 'second_hand';
            $productId = $request->second_hand_product_id ?? $request->product_id;
            $product = SecondHandProduct::find($productId);
        }

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found in inventory.'], 404);
        }

        $sessionId = $this->getSessionId($request);
        $user = $this->getAuthUser();
        $userId = $user ? $user->id : null;
        $qty = (int) $request->input('quantity', 1);

        $cartQuery = CartItem::where(function ($q) use ($sessionId, $userId) {
            $q->where('session_id', $sessionId);
            if ($userId) {
                $q->orWhere('user_id', $userId);
            }
        });

        if ($productType === 'clearance') {
            $cartItem = $cartQuery->where('clearance_product_id', $product->id)->first();
        } else {
            $cartItem = $cartQuery->where('second_hand_product_id', $product->id)->first();
        }

        if ($cartItem) {
            $cartItem->quantity += $qty;
            if ($userId && !$cartItem->user_id) {
                $cartItem->user_id = $userId;
            }
            $cartItem->save();
        } else {
            CartItem::create([
                'session_id' => $sessionId,
                'user_id' => $userId,
                'product_type' => $productType,
                'second_hand_product_id' => ($productType === 'clearance') ? null : $product->id,
                'clearance_product_id' => ($productType === 'clearance') ? $product->id : null,
                'quantity' => $qty,
            ]);
        }

        $totalCartCount = CartItem::where(function ($q) use ($sessionId, $userId) {
            $q->where('session_id', $sessionId);
            if ($userId) {
                $q->orWhere('user_id', $userId);
            }
        })->sum('quantity');

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "'{$product->title}' added to cart!",
                'cart_count' => $totalCartCount,
            ]);
        }

        return redirect()->route('cart')->with('success', "'{$product->title}' added to cart!");
    }

    /**
     * AJAX & Form Update Quantity with Zero-Lag Recalculation
     */
    public function updateQuantity(Request $request, $id)
    {
        $cartItem = CartItem::with(['secondHandProduct', 'clearanceProduct'])->findOrFail($id);
        $qty = (int) $request->input('quantity', 1);

        if ($qty <= 0) {
            $cartItem->delete();
            $deleted = true;
        } else {
            $cartItem->quantity = $qty;
            $cartItem->save();
            $deleted = false;
        }

        $sessionId = $this->getSessionId($request);
        $user = $this->getAuthUser();
        $userId = $user ? $user->id : null;

        // Recalculate totals
        $allCartItems = CartItem::where(function ($q) use ($sessionId, $userId) {
            $q->where('session_id', $sessionId);
            if ($userId) {
                $q->orWhere('user_id', $userId);
            }
        })->with(['secondHandProduct', 'clearanceProduct'])->get();

        $subtotal = 0;
        $totalCount = 0;
        foreach ($allCartItems as $item) {
            $price = $item->product ? (float) $item->product->price : 0;
            $subtotal += ($price * $item->quantity);
            $totalCount += $item->quantity;
        }

        if ($request->wantsJson() || $request->ajax()) {
            $itemPrice = $cartItem->product ? (float) $cartItem->product->price : 0;
            return response()->json([
                'success' => true,
                'deleted' => $deleted,
                'item_id' => $id,
                'quantity' => $qty,
                'item_price' => $itemPrice,
                'item_total' => $itemPrice * $qty,
                'item_total_formatted' => '₹' . number_format($itemPrice * $qty, 2),
                'subtotal' => $subtotal,
                'subtotal_formatted' => '₹' . number_format($subtotal, 2),
                'total_amount' => $subtotal,
                'total_amount_formatted' => '₹' . number_format($subtotal, 2),
                'cart_count' => $totalCount,
                'items_count' => $allCartItems->count(),
            ]);
        }

        return redirect()->route('cart')->with('success', 'Cart updated successfully.');
    }

    /**
     * AJAX & Form Item Removal
     */
    public function removeItem(Request $request, $id)
    {
        $cartItem = CartItem::find($id);
        if ($cartItem) {
            $cartItem->delete();
        }

        $sessionId = $this->getSessionId($request);
        $user = $this->getAuthUser();
        $userId = $user ? $user->id : null;

        $allCartItems = CartItem::where(function ($q) use ($sessionId, $userId) {
            $q->where('session_id', $sessionId);
            if ($userId) {
                $q->orWhere('user_id', $userId);
            }
        })->with(['secondHandProduct', 'clearanceProduct'])->get();

        $subtotal = 0;
        $totalCount = 0;
        foreach ($allCartItems as $item) {
            $price = $item->product ? (float) $item->product->price : 0;
            $subtotal += ($price * $item->quantity);
            $totalCount += $item->quantity;
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'item_id' => $id,
                'subtotal' => $subtotal,
                'subtotal_formatted' => '₹' . number_format($subtotal, 2),
                'total_amount' => $subtotal,
                'total_amount_formatted' => '₹' . number_format($subtotal, 2),
                'cart_count' => $totalCount,
                'items_count' => $allCartItems->count(),
            ]);
        }

        return redirect()->route('cart')->with('success', 'Item removed from cart.');
    }

    /**
     * Checkout - Strictly requires authenticated user, profile address & Chennai validation
     */
    public function checkout(Request $request)
    {
        $user = $this->getAuthUser();

        if (!$user) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'auth_required' => true,
                    'message' => 'Please sign in to proceed with checkout.',
                ], 401);
            }
            return redirect()->route('cart')->with('error', 'Please sign in to complete your checkout.');
        }

        // Strict address/location check: user must have a text address or GPS/map pin in profile
        if (!LocationHelper::userHasLocation($user)) {
            $profileUrl = route('profile', ['return_to' => route('cart')]) . '#addressSection';
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'address_required' => true,
                    'message' => 'Please complete your doorstep delivery address in your profile before checking out.',
                    'profile_url' => $profileUrl,
                    'redirect' => $profileUrl,
                ], 422);
            }
            return redirect()->to($profileUrl)->with('error', 'Delivery address is required for doorstep delivery. Please enter your address below.');
        }

        // Allow temporary address override for this specific order without overwriting user's permanent profile
        $shippingAddress = trim((string) $request->input('override_address', $user->address ?? ''));
        if ($shippingAddress === '' && LocationHelper::userHasLocation($user)) {
            $shippingAddress = 'Exact Location Pin (See Map Link)';
        }
        $pincode = trim($request->input('override_pincode', $user->pincode ?: '600001'));
        $locality = trim($request->input('override_locality', $user->locality ?: 'Chennai Service Zone'));

        // Strict Chennai validation: 6-digit 600xxx pincode required
        $isChennaiPincode = (bool) preg_match('/^600\d{3}$/', $pincode);
        if (!$isChennaiPincode) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Doorstep delivery is strictly exclusive to Chennai pincodes (600xxx).',
                ], 422);
            }
            return redirect()->route('cart')->with('error', 'Doorstep delivery is strictly exclusive to Chennai pincodes (600xxx).');
        }

        $sessionId = $this->getSessionId($request);
        $userId = $user->id;

        $cartItems = CartItem::where(function ($q) use ($sessionId, $userId) {
            $q->where('session_id', $sessionId);
            if ($userId) {
                $q->orWhere('user_id', $userId);
            }
        })->with(['secondHandProduct', 'clearanceProduct'])->get();

        if ($cartItems->isEmpty()) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Your shopping cart is empty.'], 400);
            }
            return redirect()->route('cart')->with('error', 'Your shopping cart is empty.');
        }

        $subtotal = 0;
        foreach ($cartItems as $item) {
            $prod = $item->product;
            $itemPrice = $prod ? (float) $prod->price : 0;
            $subtotal += ($itemPrice * $item->quantity);
        }

        $sameAsProfile = trim($shippingAddress) === trim((string) ($user->address ?? ''));
        $loc = ($request->filled('override_map_link') || $request->filled('override_latitude'))
            ? LocationHelper::resolveLocationData($request->input('override_latitude'), $request->input('override_longitude'), $request->input('override_map_link'))
            : ($sameAsProfile ? ['latitude' => $user->latitude, 'longitude' => $user->longitude, 'map_link' => $user->map_link] : ['latitude' => null, 'longitude' => null, 'map_link' => null]);

        $orderNumber = 'ORD-' . strtoupper(Str::random(6));

        $order = Order::create([
            'order_number' => $orderNumber,
            'user_id' => $user->id,
            'user_name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone ?: '+91 98400 12345',
            'shipping_address' => $shippingAddress,
            'locality' => $locality,
            'pincode' => $pincode,
            'latitude' => $loc['latitude'],
            'longitude' => $loc['longitude'],
            'map_link' => $loc['map_link'],
            'subtotal' => $subtotal,
            'delivery_fee' => 0.00,
            'total_amount' => $subtotal,
            'payment_method' => 'Cash / UPI on Doorstep',
            'payment_status' => 'pending',
            'order_status' => 'pending',
        ]);

        foreach ($cartItems as $cItem) {
            $prod = $cItem->product;
            $price = $prod ? (float) $prod->price : 0;
            $pType = $cItem->product_type ?: (($cItem->clearance_product_id) ? 'clearance' : 'second_hand');

            OrderItem::create([
                'order_id' => $order->id,
                'product_type' => $pType,
                'second_hand_product_id' => ($pType === 'clearance') ? null : ($prod ? $prod->id : null),
                'clearance_product_id' => ($pType === 'clearance') ? ($prod ? $prod->id : null) : null,
                'product_name' => $prod ? $prod->title : 'Appliance',
                'size_name' => $prod ? $prod->size : 'Standard Unit',
                'price' => $price,
                'quantity' => $cItem->quantity,
                'image' => $prod ? $prod->image : null,
            ]);

            // If clearance product, decrease stock
            if ($pType === 'clearance' && $prod && isset($prod->stock) && $prod->stock > 0) {
                $prod->decrement('stock', $cItem->quantity);
            }
        }

        // Clear user and session cart
        CartItem::where('session_id', $sessionId)->delete();
        CartItem::where('user_id', $user->id)->delete();
        $user->last_active_at = now();
        $user->save();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Order {$orderNumber} placed! Request sent to the admin. You'll be connected soon!",
                'redirect' => route('purchase-history'),
            ]);
        }

        return redirect()->route('purchase-history')->with('success', "Order {$orderNumber} placed! Request sent to the admin. You'll be connected soon!");
    }
}