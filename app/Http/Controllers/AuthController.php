<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function login()
    {
        if (Auth::check()) {
            return redirect()->route('profile');
        }
        return view('pages.login');
    }

    /**
     * Send Real 4-Digit Email OTP (0000 - 9999) & Save Name/Phone
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:191',
            'email' => 'required|email|max:191',
            'phone' => 'nullable|string|max:30',
        ]);

        $name = trim($request->input('name'));
        $email = strtolower(trim($request->input('email')));
        $phone = trim($request->input('phone', ''));

        // Generate genuine 4-digit code between 0000 and 9999
        $otpCode = sprintf('%04d', random_int(0, 9999));

        $user = User::where('email', $email)->first();

        if ($user) {
            $user->name = $name;
            if (!empty($phone)) {
                $user->phone = $phone;
            }
        } else {
            $user = new User([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'locality' => 'Chennai',
                'city' => 'Chennai',
                'pincode' => '600001',
                'role' => 'user',
            ]);
        }

        $user->otp_code = $otpCode;
        $user->otp_expires_at = now()->addMinutes(15);
        $user->last_active_at = now();
        $user->save();

        // Send email with OTP code and handle failure natively
        try {
            Mail::raw("Welcome {$name},\n\nYour Sellorax verification code is: {$otpCode}\n\nThis code will expire in 15 minutes. If you did not request this code, please disregard this email.\n\nWarm regards,\nSellorax Chennai Operations\nadmin.sellorax@gmail.com", function ($message) use ($email, $name, $otpCode) {
                $message->from('admin.sellorax@gmail.com', 'Sellorax Operations')
                        ->to($email, $name)
                        ->subject("Your Sellorax Verification Code: {$otpCode}");
            });

            return response()->json([
                'success' => true,
                'message' => "Verification code sent to {$email}.",
                'email' => $email,
                'name' => $name,
                
            ]);

        } catch (\Exception $e) {
            Log::warning("Sellorax Mailer dispatch note for {$email}: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to send OTP email. Please try again later.',
            ], 500);
        }
    }

    /**
     * Verify Real 4-Digit OTP and Establish Authenticated Session
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string',
        ]);

        $email = strtolower(trim($request->input('email')));
        $otp = trim($request->input('otp'));

        $user = User::where('email', $email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User account not found. Please request a new code.',
            ], 404);
        }

        // Check if OTP matches exactly
        if (trim($user->otp_code) !== $otp) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid verification code. Please check your email and try again.',
            ], 422);
        }

        // Check if OTP has expired
        if ($user->otp_expires_at && now()->isAfter($user->otp_expires_at)) {
            return response()->json([
                'success' => false,
                'message' => 'This verification code has expired. Please request a new code.',
            ], 422);
        }

        // Clear code on successful verification
        $user->otp_code = null;
        $user->otp_expires_at = null;
        $user->email_verified_at = now();
        $user->last_active_at = now();
        $user->save();

        // Log the user into Laravel session with persistent cookie (remember = true)
        Auth::login($user, true);

        session([
            'user_id' => $user->id,
            'user_email' => $user->email,
            'user_name' => $user->name,
            'user_phone' => $user->phone,
            'user_address' => $user->address,
        ]);
        $request->session()->save();

        return response()->json([
            'success' => true,
            'message' => "Welcome back, {$user->name}!",
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'has_address' => !empty(trim($user->address ?? '')),
            ],
            'redirect' => route('profile'),
        ]);
    }

    /**
     * Logout User Cleanly
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Logged out successfully.']);
        }

        return redirect()->route('home')->with('info', 'You have been signed out successfully.');
    }
}
