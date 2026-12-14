@extends('layouts.app')

@section('title', 'Login with Mobile OTP - sellorax')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full bg-surface-container-lowest p-8 rounded-3xl border border-slate-100 shadow-xl space-y-6">
        <div class="text-center space-y-3">
            <div class="flex items-center justify-center">
                <img src="{{ asset('sellorax_logo.png') }}" onerror="this.onerror=null;this.src='{{ asset('sellorax_logo.jpg') }}';" alt="Sellorax Official Logo" class="h-12 w-auto max-w-[200px] object-contain mx-auto drop-shadow-xs" />
            </div>
            <h1 class="font-headline text-2xl font-extrabold text-on-surface">Login to Sellorax</h1>
            <p class="text-xs text-slate-text-body">Fast & secure OTP login for managing appliance valuations and orders.</p>
        </div>

        <div id="pageLoginStep1" class="space-y-4">
            <div>
                <label for="pagePhone" class="block text-xs font-bold text-on-surface mb-1.5">Mobile Number</label>
                <div class="flex rounded-2xl bg-surface-container-low border border-slate-200 overflow-hidden focus-within:ring-2 focus-within:ring-primary/20">
                    <span class="px-3.5 py-3 text-xs font-bold text-slate-600 bg-slate-100 border-r border-slate-200 flex items-center">+91</span>
                    <input id="pagePhone" type="tel" maxlength="10" placeholder="98400 12345" class="w-full px-4 py-3 bg-transparent text-sm font-semibold text-on-surface focus:outline-none" />
                </div>
            </div>
            <button onclick="handlePageSendOTP()" class="w-full py-3.5 rounded-2xl bg-primary text-white font-headline font-bold text-sm hover:bg-brand-green-deep transition-all shadow-md active:scale-95">
                Send Verification OTP
            </button>
        </div>

        <div id="pageLoginStep2" class="space-y-4 hidden">
            <p class="text-xs text-slate-text-body text-center">Enter the 4-digit verification code sent to <strong id="pageSentDisplay">+91 98400 12345</strong>.</p>
            <div class="flex justify-center gap-2.5">
                <input type="text" maxlength="1" class="w-12 h-12 text-center font-bold text-lg rounded-xl bg-surface-container-low border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary" value="5" />
                <input type="text" maxlength="1" class="w-12 h-12 text-center font-bold text-lg rounded-xl bg-surface-container-low border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary" value="9" />
                <input type="text" maxlength="1" class="w-12 h-12 text-center font-bold text-lg rounded-xl bg-surface-container-low border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary" value="1" />
                <input type="text" maxlength="1" class="w-12 h-12 text-center font-bold text-lg rounded-xl bg-surface-container-low border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary" value="2" />
            </div>
            <button onclick="handlePageVerifyOTP()" class="w-full py-3.5 rounded-2xl bg-primary text-white font-headline font-bold text-sm hover:bg-brand-green-deep transition-all shadow-md active:scale-95">
                Verify & Continue
            </button>
        </div>

        <div class="text-center text-[11px] text-slate-text-subtle pt-2 border-t border-slate-100">
            By continuing, you agree to sellorax's <a href="{{ route('terms') }}" class="text-primary font-bold hover:underline">Terms of Service</a> & <a href="{{ route('privacy') }}" class="text-primary font-bold hover:underline">Privacy Policy</a>.
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function handlePageSendOTP() {
        const phone = document.getElementById('pagePhone').value.trim();
        if (phone.length < 10) {
            alert('Please enter a valid 10-digit mobile number.');
            return;
        }
        document.getElementById('pageSentDisplay').textContent = '+91 ' + phone;
        document.getElementById('pageLoginStep1').classList.add('hidden');
        document.getElementById('pageLoginStep2').classList.remove('hidden');
    }

    function handlePageVerifyOTP() {
        alert('Signed in successfully! Redirecting to home page...');
        window.location.href = "{{ route('home') }}";
    }
</script>
@endpush
