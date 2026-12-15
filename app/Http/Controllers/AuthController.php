<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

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
     * Login Step 1: Validate Email Exists & Send 4-Digit Login OTP
     */
    public function loginSendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:191',
        ]);

        $email = strtolower(trim($request->input('email')));
        $user = User::where('email', $email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'not_registered' => true,
                'message' => 'No account found with this email. Please register first.',
            ], 404);
        }

        $otpCode = sprintf('%04d', random_int(0, 9999));

        session([
            'pending_login' => [
                'user_id' => $user->id,
                'email' => $email,
                'otp_code' => $otpCode,
                'otp_expires_at' => now()->addMinutes(15)->timestamp,
            ],
        ]);
        $request->session()->save();

        try {
            Mail::raw("Hello {$user->name},\n\nYour Sellorax login verification code is: {$otpCode}\n\nThis code will expire in 15 minutes. If you did not request this code, please disregard this email.\n\nWarm regards,\nSellorax Chennai Operations\nadmin.sellorax@gmail.com", function ($message) use ($email, $user, $otpCode) {
                $message->from('admin.sellorax@gmail.com', 'Sellorax Operations')
                        ->to($email, $user->name)
                        ->subject("Your Sellorax Login Code: {$otpCode}");
            });

            return response()->json([
                'success' => true,
                'message' => "Login OTP sent to {$email}.",
                'email' => $email,
            ]);
        } catch (\Exception $e) {
            Log::warning("Sellorax Login OTP Mailer dispatch note for {$email}: " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to send login OTP email. Please try again later.',
            ], 500);
        }
    }

    /**
     * Login Step 2: Verify Email OTP & Establish Session
     */
    public function loginVerifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string',
        ]);

        $email = strtolower(trim($request->input('email')));
        $otp = trim($request->input('otp'));
        $pending = session('pending_login');

        if (!$pending || ($pending['email'] ?? '') !== $email) {
            return response()->json([
                'success' => false,
                'message' => 'Login session expired. Please request a new OTP.',
            ], 404);
        }

        if (trim((string) ($pending['otp_code'] ?? '')) !== $otp) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid verification code. Please check your email and try again.',
            ], 422);
        }

        if (!empty($pending['otp_expires_at']) && now()->timestamp > (int) $pending['otp_expires_at']) {
            return response()->json([
                'success' => false,
                'message' => 'This verification code has expired. Please request a new code.',
            ], 422);
        }

        $user = User::find($pending['user_id'] ?? 0);
        if (!$user || strtolower($user->email) !== $email) {
            session()->forget('pending_login');
            return response()->json([
                'success' => false,
                'message' => 'Account not found. Please register first.',
            ], 404);
        }

        session()->forget('pending_login');

        $user->last_active_at = now();
        if (empty($user->email_verified_at)) {
            $user->email_verified_at = now();
        }
        $user->save();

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
     * Registration Step 1: Validate Name, Phone, Email & Send Email OTP (Passwordless)
     */
    public function sendOtp(Request $request)
    {
        $cleanPhone = preg_replace('/\D+/', '', (string) $request->input('phone', ''));
        if (strlen($cleanPhone) === 12 && str_starts_with($cleanPhone, '91')) {
            $cleanPhone = substr($cleanPhone, 2);
        }
        $request->merge(['phone' => $cleanPhone]);

        $request->validate([
            'name' => 'required|string|min:2|max:120',
            'phone' => ['required', 'regex:/^[6-9]\d{9}$/'],
            'email' => 'required|email|max:191',
        ], [
            'phone.regex' => 'Please enter a valid 10-digit Indian mobile number.',
        ]);

        $name = trim($request->input('name'));
        $email = strtolower(trim($request->input('email')));
        $phone = $cleanPhone;

        if (User::where('email', $email)->exists()) {
            return response()->json([
                'success' => false,
                'already_registered' => true,
                'message' => 'Already registered! Please login with OTP to continue.',
            ], 409);
        }

        $otpCode = sprintf('%04d', random_int(0, 9999));

        session([
            'pending_registration' => [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'otp_code' => $otpCode,
                'otp_expires_at' => now()->addMinutes(15)->timestamp,
            ],
        ]);
        $request->session()->save();

        try {
            Mail::raw("Welcome {$name},\n\nYour Sellorax registration verification code is: {$otpCode}\n\nThis code will expire in 15 minutes. If you did not request this code, please disregard this email.\n\nWarm regards,\nSellorax Chennai Operations\nadmin.sellorax@gmail.com", function ($message) use ($email, $name, $otpCode) {
                $message->from('admin.sellorax@gmail.com', 'Sellorax Operations')
                        ->to($email, $name)
                        ->subject("Your Sellorax Registration Code: {$otpCode}");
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
     * Registration Step 2: Verify Email OTP, Create User Account, and Establish Session
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string',
        ]);

        $email = strtolower(trim($request->input('email')));
        $otp = trim($request->input('otp'));
        $pending = session('pending_registration');

        if (!$pending || ($pending['email'] ?? '') !== $email) {
            return response()->json([
                'success' => false,
                'message' => 'Registration session expired. Please fill your details again.',
            ], 404);
        }

        if (trim((string) ($pending['otp_code'] ?? '')) !== $otp) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid verification code. Please check your email and try again.',
            ], 422);
        }

        if (!empty($pending['otp_expires_at']) && now()->timestamp > (int) $pending['otp_expires_at']) {
            return response()->json([
                'success' => false,
                'message' => 'This verification code has expired. Please request a new code.',
            ], 422);
        }

        if (User::where('email', $email)->exists()) {
            session()->forget('pending_registration');
            return response()->json([
                'success' => false,
                'already_registered' => true,
                'message' => 'Already registered! Please login to continue.',
            ], 409);
        }

        $user = User::create([
            'name' => $pending['name'],
            'email' => $pending['email'],
            'phone' => $pending['phone'],
            'password' => Hash::make(Str::random(32)),
            'email_verified_at' => now(),
            'locality' => 'Chennai',
            'city' => 'Chennai',
            'pincode' => '600001',
            'role' => 'user',
            'last_active_at' => now(),
        ]);

        session()->forget('pending_registration');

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
            'message' => "Account created! Welcome to Sellorax, {$user->name}!",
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
