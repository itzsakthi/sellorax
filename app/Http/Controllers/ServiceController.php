<?php

namespace App\Http\Controllers;

use App\Models\ServiceAppliance;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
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

    public function index()
    {
        $user = $this->getAuthUser();
        try {
            $appliances = ServiceAppliance::with(['issues' => function ($q) {
                $q->where('is_active', true)->orderBy('id');
            }])
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            $applianceIssuesMap = [];
            foreach ($appliances as $app) {
                $applianceIssuesMap[$app->name] = $app->issues->map(function ($iss) {
                    return [
                        'issue' => $iss->issue_name,
                        'price' => (float) $iss->price,
                    ];
                })->values()->all();
            }
        } catch (\Throwable $e) {
            $appliances = collect();
            $applianceIssuesMap = [];
        }

        return view('pages.service-request', compact('user', 'appliances', 'applianceIssuesMap'));
    }

    public function store(Request $request)
    {
        $user = $this->getAuthUser();

        if (!$user) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'auth_required' => true,
                    'message' => 'Please sign in first to book a doorstep service request.',
                ], 401);
            }
            return redirect()->route('service-request')->with('error', 'Please sign in first to book a service request.');
        }

        // Strict address check from profile
        if (empty(trim($user->address ?? ''))) {
            $profileUrl = route('profile', ['return_to' => route('service-request')]) . '#addressSection';
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'address_required' => true,
                    'message' => 'Service address is required. Please add your address in your Profile.',
                    'profile_url' => $profileUrl,
                    'redirect' => $profileUrl,
                ], 422);
            }
            return redirect()->to($profileUrl)->with('error', 'Please enter your doorstep address in your profile before scheduling service.');
        }

        $address = trim($request->input('override_address', $user->address));
        $pincode = trim($request->input('override_pincode', $user->pincode ?: '600001'));
        $locality = trim($request->input('override_locality', $user->locality ?: 'Chennai Service Zone'));

        // Strict Chennai check
        $isChennaiPincode = str_starts_with($pincode, '600');
        $isChennaiCity = str_contains(strtolower($address . ' ' . $locality . ' ' . ($user->city ?? '')), 'chennai');
        if (!$isChennaiPincode && !$isChennaiCity) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Doorstep service is currently exclusive to Chennai (600xxx).',
                ], 422);
            }
            return redirect()->route('service-request')->with('error', 'Doorstep service is currently exclusive to Chennai (600xxx).');
        }

        $request->validate([
            'appliance' => 'required|string|max:255',
            'issue' => 'required|string|min:3',
            'slot' => 'nullable|string|max:100',
            'estimated_amount' => 'nullable|numeric|min:0',
        ]);

        $appliance = trim($request->input('appliance'));
        $issue = trim($request->input('issue'));
        $slot = $request->input('slot', 'Today • Morning Window (09:00 AM - 12:00 PM)');
        $estimatedAmount = (float) $request->input('estimated_amount', 199.00);

        $bookingNumber = 'SRV-' . strtoupper(Str::random(6));

        $serviceRequest = ServiceRequest::create([
            'booking_number' => $bookingNumber,
            'user_id' => $user->id,
            'email' => $user->email,
            'customer_name' => $user->name,
            'mobile' => $user->phone ?: '+91 98401 22384',
            'appliance' => $appliance,
            'issue' => $issue,
            'locality' => $locality,
            'address' => $address,
            'pincode' => $pincode,
            'slot' => $slot,
            'inspection_fee' => 199.00,
            'estimated_amount' => $estimatedAmount,
            'status' => 'Scheduled',
            'technician' => 'Pending Assignment',
        ]);

        $user->last_active_at = now();
        $user->save();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Service booked successfully! Reference ID: {$bookingNumber}",
                'booking' => $serviceRequest,
                'redirect' => route('my-service-requests'),
            ]);
        }

        return redirect()->route('my-service-requests')->with('success', "Service booked successfully! Reference ID: {$bookingNumber}");
    }
}