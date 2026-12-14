<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ClearanceProduct;
use App\Models\Product;
use App\Models\ScrapRequest;
use App\Models\SecondHandProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Buy Product Page - 2nd Hand Products from shared DB
     */
    public function buyProduct(Request $request)
    {
        try {
            $type = $request->query('type', $request->query('sub_category', 'second_hand'));
            $isClearance = ($type === 'clearance');

            $modelClass = $isClearance ? ClearanceProduct::class : SecondHandProduct::class;
            $query = $modelClass::where('status', 'active');

            // Category filter
            $selectedCategory = $request->query('category', 'all');
            if ($selectedCategory !== 'all') {
                $query->where('category', $selectedCategory);
            }

            // Brand filter
            if ($request->filled('brands')) {
                $brands = is_array($request->brands) ? $request->brands : explode(',', $request->brands);
                $query->whereIn('brand', $brands);
            }

            // Max price filter
            if ($request->filled('max_price')) {
                $query->where('price', '<=', (float) $request->max_price);
            }

            // Sorting
            $sort = $request->query('sort', 'featured');
            switch ($sort) {
                case 'price_low':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('price', 'desc');
                    break;
                case 'newest':
                    $query->latest();
                    break;
                default:
                    $query->latest();
                    break;
            }

            $products = $query->paginate(12)->withQueryString();

            // Counts for subcategories
            $secondHandCount = SecondHandProduct::where('status', 'active')->count();
            $clearanceCount = ClearanceProduct::where('status', 'active')->count();

            // Unique brands for filter sidebar
            $availableBrands = $modelClass::where('status', 'active')
                ->whereNotNull('brand')
                ->where('brand', '!=', '')
                ->where('brand', '!=', 'Others')
                ->distinct()
                ->pluck('brand')
                ->values();

            // Unique categories for tab filter
            $availableCategories = $modelClass::where('status', 'active')
                ->whereNotNull('category')
                ->where('category', '!=', '')
                ->distinct()
                ->pluck('category')
                ->values();

        } catch (\Exception $e) {
            $products = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 12);
            $selectedCategory = 'all';
            $availableBrands = collect();
            $availableCategories = collect();
            $type = 'second_hand';
            $secondHandCount = 0;
            $clearanceCount = 0;
        }

        return view('pages.buy-product', compact('products', 'selectedCategory', 'availableBrands', 'availableCategories', 'type', 'secondHandCount', 'clearanceCount'));
    }

    /**
     * Dedicated Amazon/Flipkart-style Product Detail Page for Clearance & 2nd Hand Products
     */
    public function showBuyProduct(string $type, int $id)
    {
        $isClearance = ($type === 'clearance');
        $modelClass = $isClearance ? ClearanceProduct::class : SecondHandProduct::class;

        $product = $modelClass::findOrFail($id);
        $images = $product->gallery_images;
        if (empty($images)) {
            $images = ['https://placehold.co/600x500?text=Sellorax+Appliance'];
        }

        $relatedProducts = $modelClass::where('status', 'active')
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('pages.buy-product-show', compact('product', 'type', 'images', 'relatedProducts'));
    }

    /**
     * Sell Scrap Page - Dynamic scrap appliances added from Admin (SELL PRODUCTS)
     */
    public function sellScrap(Request $request)
    {
        try {
            $categories = Category::with(['subCategories', 'products.subCategory', 'products.brand', 'products.attribute'])->get();

            $productsQuery = Product::with(['category', 'subCategory', 'attribute', 'brand'])
                ->where('status', 'active');

            $selectedCategory = $request->query('category', 'all');
            if ($selectedCategory !== 'all') {
                $productsQuery->whereHas('category', function ($q) use ($selectedCategory) {
                    $q->where('slug', $selectedCategory)->orWhere('name', $selectedCategory);
                });
            }

            $scrapProducts = $productsQuery->latest()->get();
        } catch (\Exception $e) {
            $categories = collect();
            $scrapProducts = collect();
            $selectedCategory = 'all';
        }

        return view('pages.sell-scrap', compact('scrapProducts', 'categories', 'selectedCategory'));
    }

    /**
     * Show Scrap Product Page - Diagnostic drop-down & dynamic fixed price calculator
     */
    public function showScrapProduct(string $slug)
    {
        try {
            $product = Product::with(['category', 'subCategory', 'attribute', 'brand'])
                ->where('slug', $slug)
                ->orWhere('id', $slug)
                ->firstOrFail();

            $relatedProducts = Product::with(['category', 'subCategory', 'attribute', 'brand'])
                ->where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->take(6)
                ->get();
        } catch (\Exception $e) {
            return redirect()->route('sell-scrap')->with('error', 'Appliance not found.');
        }

        return view('pages.product-show', compact('product', 'relatedProducts'));
    }

    /**
     * Store Scrap Request from User (Address Mandatory)
     */
    public function submitScrapRequest(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string',
            'size' => 'required|string',
            'brand' => 'required|string',
            'quote_amount' => 'required|numeric',
        ]);

        $user = auth()->user() ?? (session('user_id') ? \App\Models\User::find(session('user_id')) : null);

        if (!$user) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'auth_required' => true,
                    'message' => 'Please sign in first to schedule scrap pickup.',
                ], 401);
            }
            return redirect()->route('sell-scrap')->with('error', 'Please sign in first to schedule scrap pickup.');
        }

        // Strict address check
        if (empty(trim($user->address ?? ''))) {
            $profileUrl = route('profile', ['return_to' => route('sell-scrap')]) . '#addressSection';
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'address_required' => true,
                    'message' => 'Doorstep pickup address is required. Please add your address in your Profile.',
                    'profile_url' => $profileUrl,
                    'redirect' => $profileUrl,
                ], 422);
            }
            return redirect()->to($profileUrl)->with('error', 'Please enter your doorstep address in your profile to schedule scrap pickup.');
        }

        // Allow temporary address override without updating permanent profile
        $address = trim($request->input('override_address', $user->address));
        $pincode = trim($request->input('override_pincode', $user->pincode ?: '600001'));
        $locality = trim($request->input('override_locality', $user->locality ?: 'Chennai Service Zone'));

        // Strict Chennai validation
        $isChennaiPincode = str_starts_with($pincode, '600');
        $isChennaiCity = str_contains(strtolower($address . ' ' . $locality . ' ' . ($user->city ?? '')), 'chennai');
        if (!$isChennaiPincode && !$isChennaiCity) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Doorstep scrap pickup is currently exclusive to Chennai (600xxx).',
                ], 422);
            }
            return redirect()->route('sell-scrap')->with('error', 'Doorstep scrap pickup is currently exclusive to Chennai (600xxx).');
        }

        $userName = $user->name;
        $mobile = $request->input('mobile', $user->phone ?: '+91 98400 12345');

        $reqNumber = 'SCR-' . strtoupper(Str::random(6));

        $scrapRequest = ScrapRequest::create([
            'request_number' => $reqNumber,
            'user_id' => $user->id,
            'email' => $user->email,
            'user_name' => $userName,
            'mobile' => $mobile,
            'product_name' => $request->product_name,
            'size' => $request->size,
            'brand' => $request->brand,
            'quote_amount' => $request->quote_amount,
            'locality' => $locality,
            'address' => $address,
            'pincode' => $pincode,
            'pickup_slot' => $request->input('pickup_slot', 'Tomorrow • Morning Slot'),
            'status' => 'Pending',
        ]);

        $user->last_active_at = now();
        $user->save();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Scrap pickup scheduled! Booking reference: {$reqNumber}",
                'request' => $scrapRequest,
                'redirect' => route('my-scrap-requests'),
            ]);
        }

        return redirect()->route('my-scrap-requests')->with('success', "Scrap pickup scheduled! Reference ID: {$reqNumber}");
    }
}
