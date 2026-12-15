@extends('layouts.app')

@section('title', 'Login & Register - Sellorax')

@section('content')
<div class="min-h-[75vh] bg-slate-100/80 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full bg-white p-8 rounded-3xl border border-slate-200/90 shadow-xl shadow-slate-900/[0.05] text-center space-y-5">
        <img src="{{ asset('sellorax_logo.png') }}" onerror="this.onerror=null;this.src='{{ asset('sellorax_logo.jpg') }}';" alt="Sellorax Official Logo" class="h-12 w-auto max-w-[200px] object-contain mx-auto" />
        <div class="space-y-1.5">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-green-surface text-primary text-[11px] font-bold font-headline">
                <span class="material-symbols-outlined text-[14px]">mark_email_read</span>
                Passwordless Email OTP
            </span>
            <h1 class="font-headline text-2xl font-extrabold text-slate-900">Sign In or Create Account</h1>
            <p class="text-xs text-slate-600">Access your orders, scrap valuations, and Chennai service bookings with a quick 4-digit email OTP.</p>
        </div>

        <div class="grid grid-cols-2 gap-3 pt-2">
            <button type="button" onclick="openLoginModal('login')" class="py-3.5 px-4 rounded-2xl bg-primary hover:bg-brand-green-deep text-white font-headline font-bold text-sm transition-all shadow-md active:scale-[0.98]">
                Login
            </button>
            <button type="button" onclick="openLoginModal('register')" class="py-3.5 px-4 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-900 font-headline font-bold text-sm transition-all active:scale-[0.98]">
                Register
            </button>
        </div>

        <div class="text-center text-[11px] text-slate-500 pt-3 border-t border-slate-100">
            By continuing, you agree to sellorax's <a href="{{ route('terms') }}" class="text-primary font-bold hover:underline">Terms of Service</a> & <a href="{{ route('privacy') }}" class="text-primary font-bold hover:underline">Privacy Policy</a>.
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (typeof openLoginModal === 'function') {
            openLoginModal('login');
        }
    });
</script>
@endpush
