<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ScrapRequest;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Support\LocationHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Resolve authenticated user from Auth or Session
     */
    private function resolveUser()
    {
        $user = Auth::user();
        if (!$user) {
            $userId = session('user_id');
            if ($userId) {
                $user = User::find($userId);
                if ($user) {
                    Auth::login($user, true);
                }
            }
        }
        return $user;
    }

    /**
     * Show User Profile Page
     */
    public function profile()
    {
        $user = $this->resolveUser();

        if (!$user) {
            return redirect()->route('home')->with('error', 'Please log in to view your profile.');
        }

        // Summary counts for user's dashboard
        $buyOrdersCount = Order::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)->orWhere('email', $user->email);
        })->count();

        $scrapRequestsCount = ScrapRequest::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
                ->orWhere('mobile', $user->phone)
                ->orWhere('email', $user->email);
        })->count();

        $serviceRequestsCount = ServiceRequest::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
                ->orWhere('mobile', $user->phone)
                ->orWhere('email', $user->email);
        })->count();

        return view('pages.profile', compact('user', 'buyOrdersCount', 'scrapRequestsCount', 'serviceRequestsCount'));
    }

    /**
     * Update User Profile (Name, Phone, City, Locality, Address, Pincode)
     */
    public function updateProfile(Request $request)
    {
        $user = $this->resolveUser();

        if (!$user) {
            return redirect()->route('home')->with('error', 'Session expired. Please log in again.');
        }

        $mode = $request->input('address_mode', 'manual');

        $rules = [
            'name' => 'required|string|max:191',
            'phone' => 'nullable|string|max:30',
            'city' => 'nullable|string|max:100',
            'locality' => 'nullable|string|max:191',
            'pincode' => 'required|string|max:20',
            'address_mode' => 'nullable|in:manual,gps,gmap_link',
            'address' => $mode === 'manual' ? 'required|string|min:5' : 'nullable|string|max:1000',
            'latitude' => $mode === 'gps' ? 'required|numeric|between:-90,90' : 'nullable|numeric|between:-90,90',
            'longitude' => $mode === 'gps' ? 'required|numeric|between:-180,180' : 'nullable|numeric|between:-180,180',
            'map_link' => $mode === 'gmap_link' ? 'required|url|max:1000' : 'nullable|url|max:1000',
        ];

        $request->validate($rules, [
            'latitude.required' => 'Please tap "Share Live Location (GPS)" to capture your GPS pin before saving.',
            'longitude.required' => 'Please tap "Share Live Location (GPS)" to capture your GPS pin before saving.',
            'map_link.required' => 'Please paste your Google Maps link before saving.',
        ]);

        $user->name = trim($request->name);
        if ($request->filled('phone')) {
            $user->phone = trim($request->phone);
        }
        $user->city = $request->input('city', 'Chennai');
        $user->locality = $request->input('locality', 'Chennai');
        $user->pincode = trim($request->input('pincode', '600001'));

        if ($mode === 'manual') {
            $user->address = trim((string) $request->input('address'));
            $user->latitude = null;
            $user->longitude = null;
            $user->map_link = null;
        } elseif ($mode === 'gps') {
            $loc = LocationHelper::resolveLocationData(
                $request->input('latitude'),
                $request->input('longitude'),
                null
            );
            $user->address = null;
            $user->latitude = $loc['latitude'];
            $user->longitude = $loc['longitude'];
            $user->map_link = $loc['map_link'];
        } else {
            $loc = LocationHelper::resolveLocationData(
                null,
                null,
                $request->input('map_link')
            );
            $user->address = null;
            $user->latitude = $loc['latitude'];
            $user->longitude = $loc['longitude'];
            $user->map_link = $loc['map_link'];
        }

        $user->last_active_at = now();
        $user->save();

        session([
            'user_name' => $user->name,
            'user_phone' => $user->phone,
            'user_address' => $user->address,
        ]);

        $returnTo = $request->input('return_to', session('profile_return_to'));

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Profile and address updated successfully!',
                'redirect' => $returnTo ?: route('profile'),
                'user' => $user,
            ]);
        }

        if ($returnTo) {
            session()->forget('profile_return_to');
            return redirect($returnTo)->with('success', 'Your address was saved! Continuing with your request.');
        }

        return redirect()->route('profile')->with('success', 'Your profile and delivery address have been updated successfully!');
    }

    /**
     * API Check if current user has address filled in
     */
    public function checkAddress()
    {
        $user = $this->resolveUser();
        if (!$user) {
            return response()->json([
                'authenticated' => false,
                'has_address' => false,
                'message' => 'Please sign in first.',
            ]);
        }

        $hasAddress = LocationHelper::userHasLocation($user);

        return response()->json([
            'authenticated' => true,
            'has_address' => $hasAddress,
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'city' => $user->city ?? 'Chennai',
                'locality' => $user->locality ?? 'Chennai',
                'address' => $user->address,
                'pincode' => $user->pincode ?? '600001',
                'latitude' => $user->latitude,
                'longitude' => $user->longitude,
                'map_link' => $user->map_link,
            ]
        ]);
    }

    /**
     * Page 1: My Purchases / Orders (Buy Products)
     */
    public function purchaseHistory()
    {
        $user = $this->resolveUser();
        if (!$user) {
            return redirect()->route('home')->with('error', 'Please log in to view your orders.');
        }

        $orders = Order::with('items')
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhere('email', $user->email);
            })
            ->latest()
            ->get();

        return view('pages.purchase-history', compact('orders', 'user'));
    }

    /**
     * Page 2: My Scrap Selling Requests
     */
    public function myScrapRequests()
    {
        $user = $this->resolveUser();
        if (!$user) {
            return redirect()->route('home')->with('error', 'Please log in to view your scrap requests.');
        }

        $scrapRequests = ScrapRequest::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
                ->orWhere('email', $user->email)
                ->orWhere('mobile', $user->phone);
        })
        ->latest()
        ->get();

        return view('pages.my-scrap-requests', compact('scrapRequests', 'user'));
    }

    /**
     * Page 3: My Service & Repair Requests
     */
    public function myServiceRequests()
    {
        $user = $this->resolveUser();
        if (!$user) {
            return redirect()->route('home')->with('error', 'Please log in to view your service requests.');
        }

        $serviceRequests = ServiceRequest::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
                ->orWhere('email', $user->email)
                ->orWhere('mobile', $user->phone);
        })
        ->latest()
        ->get();

        return view('pages.my-service-requests', compact('serviceRequests', 'user'));
    }
}
