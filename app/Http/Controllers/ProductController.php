<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ClearanceProduct;
use App\Models\Product;
use App\Models\ScrapRequest;
use App\Models\SecondHandProduct;
use App\Support\LocationHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    private const PER_PAGE_OPTIONS = [5, 10, 25, 50];

    private function resolvePerPage(Request $request, int $default = 10): int
    {
        $perPage = (int) $request->query('per_page', $default);
        return in_array($perPage, self::PER_PAGE_OPTIONS, true) ? $perPage : $default;
    }

    /**
     * Buy Product Page - 2nd Hand & Clearance Products from shared DB
     */
    public function buyProduct(Request $request)
    {
        $perPage = $this->resolvePerPage($request, 10);
        $perPageOptions = self::PER_PAGE_OPTIONS;
        $search = trim((string) $request->query('search', ''));
        $sort = $request->query('sort', 'featured');

        try {
            $type = $request->query('type', $request->query('sub_category', 'second_hand'));
            $isClearance = ($type === 'clearance');

            $modelClass = $isClearance ? ClearanceProduct::class : SecondHandProduct::class;
            $query = $modelClass::where('status', 'active');

            // Search filter (works across all pages)
            if ($search !== '') {
                $like = "%{$search}%";
                $query->where(function ($q) use ($like) {
                    $q->where('title', 'like', $like)
                      ->orWhere('brand', 'like', $like)
                      ->orWhere('category', 'like', $like)
                      ->orWhere('size', 'like', $like);
                });
            }

            // Category filter
            $selectedCategory = $request->query('category', 'all');
            if ($selectedCategory !== 'all' && $selectedCategory !== '') {
                $query->where('category', $selectedCategory);
            }

            // Brand filter
            $selectedBrands = [];
            if ($request->filled('brands')) {
                $rawBrands = $request->query('brands');
                $selectedBrands = array_values(array_filter(array_map('trim', is_array($rawBrands) ? $rawBrands : explode(',', (string) $rawBrands))));
                if (!empty($selectedBrands)) {
                    $query->whereIn('brand', $selectedBrands);
                }
            }

            // Dynamic max price ceiling for slider
            $dbMaxPrice = (float) ($modelClass::where('status', 'active')->max('price') ?? 0);
            $catalogMaxPrice = max(60000, (int) (ceil($dbMaxPrice / 5000) * 5000));

            // Max price filter
            $selectedMaxPrice = $request->filled('max_price') ? (float) $request->query('max_price') : $catalogMaxPrice;
            if ($request->filled('max_price') && $selectedMaxPrice < $catalogMaxPrice) {
                $query->where('price', '<=', $selectedMaxPrice);
            }

            // Sorting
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

            $products = $query->paginate($perPage)->withQueryString();

            // Counts for subcategories
            $secondHandCount = SecondHandProduct::where('status', 'active')->count();
            $clearanceCount = ClearanceProduct::where('status', 'active')->count();

            // Unique brands for filter sidebar
            $availableBrands = $modelClass::where('status', 'active')
                ->whereNotNull('brand')
                ->where('brand', '!=', '')
                ->where('brand', '!=', 'Others')
                ->distinct()
                ->orderBy('brand')
                ->pluck('brand')
                ->values();

            // Unique categories for tab filter
            $availableCategories = $modelClass::where('status', 'active')
                ->whereNotNull('category')
                ->where('category', '!=', '')
                ->distinct()
                ->orderBy('category')
                ->pluck('category')
                ->values();

        } catch (\Exception $e) {
            $products = new \Illuminate\Pagination\LengthAwarePaginator([], 0, $perPage);
            $selectedCategory = 'all';
            $selectedBrands = [];
            $availableBrands = collect();
            $availableCategories = collect();
            $type = 'second_hand';
            $secondHandCount = 0;
            $clearanceCount = 0;
            $catalogMaxPrice = 60000;
            $selectedMaxPrice = 60000;
        }

        return view('pages.buy-product', compact(
            'products',
            'selectedCategory',
            'selectedBrands',
            'availableBrands',
            'availableCategories',
            'type',
            'secondHandCount',
            'clearanceCount',
            'perPage',
            'perPageOptions',
            'search',
            'sort',
            'catalogMaxPrice',
            'selectedMaxPrice'
        ));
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
        $perPage = $this->resolvePerPage($request, 10);
        $perPageOptions = self::PER_PAGE_OPTIONS;
        $search = trim((string) $request->query('search', ''));
        $selectedCategory = $request->query('category', 'all');

        try {
            $categories = Category::orderBy('name')->get();

            $productsQuery = Product::with(['category', 'subCategory', 'attribute', 'brand'])
                ->where('status', 'active');

            if ($selectedCategory !== 'all' && $selectedCategory !== '') {
                $productsQuery->whereHas('category', function ($q) use ($selectedCategory) {
                    $q->where('slug', $selectedCategory)->orWhere('name', $selectedCategory);
                });
            }

            if ($search !== '') {
                $like = "%{$search}%";
                $productsQuery->where(function ($q) use ($like) {
                    $q->where('name', 'like', $like)
                      ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', $like))
                      ->orWhereHas('subCategory', fn ($sq) => $sq->where('name', 'like', $like))
                      ->orWhereHas('brand', fn ($bq) => $bq->where('name', 'like', $like));
                });
            }

            $scrapProducts = $productsQuery->latest()->paginate($perPage)->withQueryString();
        } catch (\Exception $e) {
            $categories = collect();
            $scrapProducts = new \Illuminate\Pagination\LengthAwarePaginator([], 0, $perPage);
            $selectedCategory = 'all';
        }

        return view('pages.sell-scrap', compact(
            'scrapProducts',
            'categories',
            'selectedCategory',
            'perPage',
            'perPageOptions',
            'search'
        ));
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

        // Strict address/location check
        if (!LocationHelper::userHasLocation($user)) {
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

        // Strict Chennai validation (600xxx pincode required)
        $isChennaiPincode = (bool) preg_match('/^600\d{3}$/', $pincode);
        if (!$isChennaiPincode) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Doorstep scrap pickup is strictly exclusive to Chennai pincodes (600xxx).',
                ], 422);
            }
            return redirect()->route('sell-scrap')->with('error', 'Doorstep scrap pickup is strictly exclusive to Chennai pincodes (600xxx).');
        }

        $userName = $user->name;
        $mobile = $request->input('mobile', $user->phone ?: '+91 98400 12345');

        $sameAsProfile = trim($address) === trim((string) ($user->address ?? ''));
        $loc = ($request->filled('override_map_link') || $request->filled('override_latitude'))
            ? LocationHelper::resolveLocationData($request->input('override_latitude'), $request->input('override_longitude'), $request->input('override_map_link'))
            : ($sameAsProfile ? ['latitude' => $user->latitude, 'longitude' => $user->longitude, 'map_link' => $user->map_link] : ['latitude' => null, 'longitude' => null, 'map_link' => null]);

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
            'latitude' => $loc['latitude'],
            'longitude' => $loc['longitude'],
            'map_link' => $loc['map_link'],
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
