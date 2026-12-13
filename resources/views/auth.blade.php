@extends('layouts.app')

@section('title', 'Sign In / Sign Up - Finva')

@section('content')
@php
  $mode = old('_auth_mode', session('auth_success') ? 'signin' : ($initialMode ?? 'signup'));
  if (!in_array($mode, ['signin', 'signup'], true)) {
    $mode = 'signup';
  }
@endphp

<div class="min-h-screen bg-[#FDFEFC] text-[#142316] flex flex-col justify-between py-8 px-4 sm:px-6 lg:px-8 selection:bg-[#EBF5ED] selection:text-[#142316]">
  <!-- Top Header Navigation -->
  <div class="max-w-310 w-full mx-auto flex items-center justify-between">
    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-[#142316] transition-colors group px-3 py-1.5 rounded-full hover:bg-gray-100/70">
      <i data-lucide="arrow-left" class="w-4 h-4 transition-transform group-hover:-translate-x-1"></i>
      <span>Back to Home</span>
    </a>

    <a href="{{ route('home') }}" class="flex items-center gap-2.5 focus:outline-hidden">
      @include('partials.logo', ['class' => 'w-8 h-8'])
      <span class="text-[22px] font-bold tracking-tight text-[#142316]">Finva</span>
    </a>

    <div class="w-24 hidden sm:block"></div>
  </div>

  <!-- Main Centered Auth Container -->
  <div class="w-full max-w-120 mx-auto my-8">
    <div class="bg-white rounded-3xl border border-gray-100 shadow-[0_10px_40px_rgba(20,35,22,0.06)] p-6 sm:p-9 transition-all">
      <!-- Logo badge -->
      <div class="flex flex-col items-center text-center mb-6">
        <div class="w-12 h-12 rounded-2xl bg-[#EBF5ED] flex items-center justify-center mb-3 text-[#5A7E5E] shadow-2xs">
          @include('partials.logo', ['class' => 'w-7 h-7'])
        </div>
        <h1 id="auth-heading-title" class="text-2xl sm:text-[26px] font-extrabold text-[#142316] tracking-tight">
          {{ $mode === 'signin' ? 'Welcome back to Finva' : 'Start tracking with Finva' }}
        </h1>
        <p id="auth-heading-subtitle" class="text-sm text-gray-500 mt-1.5 max-w-xs">
          {{ $mode === 'signin' ? 'Sign in to access your AI financial dashboard and automated syncs.' : '100% automated setup for your business expenses and sheets.' }}
        </p>
      </div>

      <!-- Tab Switcher: Sign In vs Sign Up -->
      <div class="bg-[#F3F5F2] p-1.5 rounded-2xl flex items-center mb-7">
        <button
          type="button"
          id="auth-tab-signin"
          class="flex-1 py-2 text-sm font-semibold rounded-xl transition-all duration-200 cursor-pointer {{ $mode === 'signin' ? 'bg-white text-[#142316] shadow-xs' : 'text-gray-500 hover:text-gray-900' }}"
        >
          Sign In
        </button>
        <button
          type="button"
          id="auth-tab-signup"
          class="flex-1 py-2 text-sm font-semibold rounded-xl transition-all duration-200 cursor-pointer {{ $mode === 'signup' ? 'bg-white text-[#142316] shadow-xs' : 'text-gray-500 hover:text-gray-900' }}"
        >
          Sign Up
        </button>
      </div>

      <!-- Feedback Messages -->
      @if(session('auth_error') || $errors->any())
        <div class="mb-5 p-3.5 rounded-2xl bg-rose-50 border border-rose-200/80 text-rose-700 text-xs sm:text-sm flex items-start gap-2.5">
          <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0 mt-0.5"></i>
          <span>{{ session('auth_error') ?? $errors->first() }}</span>
        </div>
      @endif

      @if(session('auth_success'))
        <div class="mb-5 p-3.5 rounded-2xl bg-[#EDF7EF] border border-[#C5E3CA] text-[#285731] text-xs sm:text-sm flex items-start gap-2.5">
          <i data-lucide="check-circle-2" class="w-4 h-4 text-[#5B8563] shrink-0 mt-0.5"></i>
          <span>{{ session('auth_success') }}</span>
        </div>
      @endif

      <!-- Google OAuth Button (Laravel Socialite) -->
      <div class="mb-6">
        <a
          href="{{ route('auth.google') }}"
          id="google-oauth-btn"
          class="w-full flex items-center justify-center gap-3 py-2.5 px-4 rounded-xl border border-gray-200 hover:border-gray-300 hover:bg-gray-50/80 text-gray-800 text-sm font-medium transition-all shadow-2xs"
        >
          <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
            <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.66-5.17 3.66-9.17z" />
            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.35 24 12 24z" />
            <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 9.99 0 12s.45 3.82 1.25 5.42l4.03-3.15z" />
            <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.35 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98z" />
          </svg>
          <span>Continue with Google</span>
        </a>
      </div>

      <!-- Divider -->
      <div class="relative flex items-center justify-center my-6">
        <div class="border-t border-gray-200 w-full"></div>
        <span class="bg-white px-3 text-xs uppercase tracking-wider text-gray-400 font-medium">or continue with email</span>
      </div>

      <!-- FORM: Sign In -->
      <form id="form-signin" method="POST" action="{{ route('auth.login') }}" class="space-y-4 {{ $mode === 'signin' ? '' : 'hidden' }}">
        @csrf
        <input type="hidden" name="_auth_mode" value="signin" />

        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1.5" for="signin-email">Work Email</label>
          <div class="relative flex items-center">
            <i data-lucide="mail" class="w-4 h-4 text-gray-400 absolute left-3.5 z-20 pointer-events-none"></i>
            <input
              id="signin-email"
              name="email"
              type="email"
              autocomplete="email"
              value="{{ old('email') }}"
              placeholder="name@company.com"
              required
              class="relative z-10 w-full pl-10 pr-3.5 py-2.5 bg-[#F9FAF9] text-gray-900 placeholder-gray-400 text-sm rounded-xl border border-gray-200 focus:border-[#6B8E6F] focus:bg-white focus:outline-hidden transition-all"
            />
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1.5" for="signin-password">Password</label>
          <div class="relative flex items-center">
            <i data-lucide="lock" class="w-4 h-4 text-gray-400 absolute left-3.5 z-20 pointer-events-none"></i>
            <input
              id="signin-password"
              name="password"
              type="password"
              autocomplete="current-password"
              placeholder="••••••••"
              required
              class="relative z-10 w-full pl-10 pr-10 py-2.5 bg-[#F9FAF9] text-gray-900 placeholder-gray-400 text-sm rounded-xl border border-gray-200 focus:border-[#6B8E6F] focus:bg-white focus:outline-hidden transition-all"
            />
            <button type="button" data-toggle-pw="signin-password" class="absolute right-3 z-20 text-gray-400 hover:text-gray-600 focus:outline-hidden cursor-pointer" aria-label="Toggle password">
              <i data-lucide="eye" class="w-4 h-4"></i>
            </button>
          </div>
        </div>

        <div class="flex items-center pt-1">
          <label class="flex items-center gap-2.5 cursor-pointer select-none">
            <input type="checkbox" name="remember" value="1" checked class="w-4 h-4 rounded text-[#6B8E6F] border-gray-300 focus:ring-[#6B8E6F] accent-[#6B8E6F] cursor-pointer" />
            <span class="text-xs text-gray-600">Remember me on this device</span>
          </label>
        </div>

        <button type="submit" class="w-full mt-2 py-3 rounded-xl bg-[#6B8E6F] hover:bg-[#5C7E60] active:scale-[0.99] text-white text-sm font-semibold transition-all duration-150 shadow-xs cursor-pointer flex items-center justify-center gap-2">
          <span>Sign In</span>
        </button>
      </form>

      <!-- FORM: Sign Up -->
      <form id="form-signup" method="POST" action="{{ route('auth.register') }}" class="space-y-4 {{ $mode === 'signup' ? '' : 'hidden' }}">
        @csrf
        <input type="hidden" name="_auth_mode" value="signup" />

        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1.5" for="signup-name">Full Name</label>
          <div class="relative flex items-center">
            <i data-lucide="user" class="w-4 h-4 text-gray-400 absolute left-3.5 z-20 pointer-events-none"></i>
            <input
              id="signup-name"
              name="name"
              type="text"
              autocomplete="name"
              value="{{ old('name') }}"
              placeholder="Nama Lengkap Anda"
              required
              class="relative z-10 w-full pl-10 pr-3.5 py-2.5 bg-[#F9FAF9] text-gray-900 placeholder-gray-400 text-sm rounded-xl border border-gray-200 focus:border-[#6B8E6F] focus:bg-white focus:outline-hidden transition-all"
            />
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1.5" for="signup-email">Business Email</label>
          <div class="relative flex items-center">
            <i data-lucide="mail" class="w-4 h-4 text-gray-400 absolute left-3.5 z-20 pointer-events-none"></i>
            <input
              id="signup-email"
              name="email"
              type="email"
              autocomplete="email"
              value="{{ old('email') }}"
              placeholder="nama@perusahaan.com"
              required
              class="relative z-10 w-full pl-10 pr-3.5 py-2.5 bg-[#F9FAF9] text-gray-900 placeholder-gray-400 text-sm rounded-xl border border-gray-200 focus:border-[#6B8E6F] focus:bg-white focus:outline-hidden transition-all"
            />
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1.5" for="signup-password">Password</label>
          <div class="relative flex items-center">
            <i data-lucide="lock" class="w-4 h-4 text-gray-400 absolute left-3.5 z-20 pointer-events-none"></i>
            <input
              id="signup-password"
              name="password"
              type="password"
              autocomplete="new-password"
              placeholder="Create strong password"
              required
              class="relative z-10 w-full pl-10 pr-10 py-2.5 bg-[#F9FAF9] text-gray-900 placeholder-gray-400 text-sm rounded-xl border border-gray-200 focus:border-[#6B8E6F] focus:bg-white focus:outline-hidden transition-all"
            />
            <button type="button" data-toggle-pw="signup-password" class="absolute right-3 z-20 text-gray-400 hover:text-gray-600 focus:outline-hidden cursor-pointer" aria-label="Toggle password">
              <i data-lucide="eye" class="w-4 h-4"></i>
            </button>
          </div>

          <div id="pw-strength-wrap" class="hidden mt-2 space-y-1">
            <div class="flex items-center justify-between text-[11px]">
              <span class="text-gray-500">Password strength:</span>
              <span id="pw-strength-label" class="font-semibold text-gray-400">Empty</span>
            </div>
            <div class="h-1.5 w-full bg-gray-100 rounded-full overflow-hidden">
              <div id="pw-strength-bar" class="h-full bg-gray-200 w-0 transition-all duration-300 rounded-full"></div>
            </div>
          </div>

          <div class="mt-2.5 p-2.5 rounded-xl bg-[#F8FAF8] border border-gray-100 space-y-1.5 text-[11px] sm:text-xs">
            <div class="font-medium text-gray-500 mb-1 flex items-center gap-1.5">
              <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#6B8E6F]"></i>
              <span>Password requirements:</span>
            </div>
            <div class="flex items-center gap-2">
              <span id="req-len-dot" class="w-3.5 h-3.5 rounded-full flex items-center justify-center shrink-0 bg-gray-200 text-gray-400">•</span>
              <span id="req-len-text" class="text-gray-500">At least 8 characters</span>
            </div>
            <div class="flex items-center gap-2">
              <span id="req-upper-dot" class="w-3.5 h-3.5 rounded-full flex items-center justify-center shrink-0 bg-gray-200 text-gray-400">•</span>
              <span id="req-upper-text" class="text-gray-500">At least one uppercase letter (A-Z)</span>
            </div>
            <div class="flex items-center gap-2">
              <span id="req-num-dot" class="w-3.5 h-3.5 rounded-full flex items-center justify-center shrink-0 bg-gray-200 text-gray-400">•</span>
              <span id="req-num-text" class="text-gray-500">At least one number (0-9)</span>
            </div>
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1.5" for="signup-confirm-password">Confirm Password</label>
          <div class="relative flex items-center">
            <i data-lucide="lock" class="w-4 h-4 text-gray-400 absolute left-3.5 z-20 pointer-events-none"></i>
            <input
              id="signup-confirm-password"
              name="password_confirmation"
              type="password"
              autocomplete="new-password"
              placeholder="Re-type your password"
              required
              class="relative z-10 w-full pl-10 pr-10 py-2.5 bg-[#F9FAF9] text-gray-900 placeholder-gray-400 text-sm rounded-xl border border-gray-200 focus:border-[#6B8E6F] focus:bg-white focus:outline-hidden transition-all"
            />
            <button type="button" data-toggle-pw="signup-confirm-password" class="absolute right-3 z-20 text-gray-400 hover:text-gray-600 focus:outline-hidden cursor-pointer" aria-label="Toggle password">
              <i data-lucide="eye" class="w-4 h-4"></i>
            </button>
          </div>
          <div id="pw-match-msg" class="hidden mt-1 text-[11px]"></div>
        </div>

        <button type="submit" class="w-full mt-3 py-3 rounded-xl bg-[#6B8E6F] hover:bg-[#5C7E60] active:scale-[0.99] text-white text-sm font-semibold transition-all duration-150 shadow-xs cursor-pointer flex items-center justify-center gap-2">
          <span>Create Account</span>
        </button>
      </form>

      <div class="mt-6 pt-5 border-t border-gray-100 text-center">
        <p class="text-[12px] text-gray-400 leading-relaxed">
          By continuing, you agree to Finva's
          <a href="#" class="underline hover:text-gray-700 transition-colors">Terms of Service</a>
          and
          <a href="#" class="underline hover:text-gray-700 transition-colors">Privacy Policy</a>.
        </p>
      </div>
    </div>

    <div class="text-center mt-5">
      <p id="auth-footer-signin" class="text-xs sm:text-sm text-gray-500 {{ $mode === 'signin' ? '' : 'hidden' }}">
        Don't have an account yet?
        <button type="button" id="switch-to-signup" class="font-semibold text-[#6B8E6F] hover:text-[#527756] hover:underline cursor-pointer">Sign up for Finva</button>
      </p>
      <p id="auth-footer-signup" class="text-xs sm:text-sm text-gray-500 {{ $mode === 'signup' ? '' : 'hidden' }}">
        Already have an account?
        <button type="button" id="switch-to-signin" class="font-semibold text-[#6B8E6F] hover:text-[#527756] hover:underline cursor-pointer">Sign in here</button>
      </p>
    </div>
  </div>

  <footer class="w-full max-w-310 mx-auto text-center py-4">
    <p class="text-xs text-gray-400">© {{ date('Y') }} Finva Inc. Automated financial tracking &amp; Google Sheets sync.</p>
  </footer>
</div>
@endsection

@push('scripts')
<script>
  (function () {
    const tabSignIn = document.getElementById('auth-tab-signin');
    const tabSignUp = document.getElementById('auth-tab-signup');
    const formSignIn = document.getElementById('form-signin');
    const formSignUp = document.getElementById('form-signup');
    const headingTitle = document.getElementById('auth-heading-title');
    const headingSub = document.getElementById('auth-heading-subtitle');
    const footerSignIn = document.getElementById('auth-footer-signin');
    const footerSignUp = document.getElementById('auth-footer-signup');

    function switchMode(mode) {
      const isIn = mode === 'signin';
      formSignIn.classList.toggle('hidden', !isIn);
      formSignUp.classList.toggle('hidden', isIn);
      footerSignIn.classList.toggle('hidden', !isIn);
      footerSignUp.classList.toggle('hidden', isIn);

      tabSignIn.className = 'flex-1 py-2 text-sm font-semibold rounded-xl transition-all duration-200 cursor-pointer ' + (isIn ? 'bg-white text-[#142316] shadow-xs' : 'text-gray-500 hover:text-gray-900');
      tabSignUp.className = 'flex-1 py-2 text-sm font-semibold rounded-xl transition-all duration-200 cursor-pointer ' + (!isIn ? 'bg-white text-[#142316] shadow-xs' : 'text-gray-500 hover:text-gray-900');

      headingTitle.textContent = isIn ? 'Welcome back to Finva' : 'Start tracking with Finva';
      headingSub.textContent = isIn
        ? 'Sign in to access your AI financial dashboard and automated syncs.'
        : '100% automated setup for your business expenses and sheets.';
    }

    tabSignIn.addEventListener('click', () => switchMode('signin'));
    tabSignUp.addEventListener('click', () => switchMode('signup'));
    document.getElementById('switch-to-signup').addEventListener('click', () => switchMode('signup'));
    document.getElementById('switch-to-signin').addEventListener('click', () => switchMode('signin'));

    document.querySelectorAll('[data-toggle-pw]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const input = document.getElementById(btn.getAttribute('data-toggle-pw'));
        if (!input) return;
        input.type = input.type === 'password' ? 'text' : 'password';
      });
    });

    const pwInput = document.getElementById('signup-password');
    const confirmInput = document.getElementById('signup-confirm-password');
    const strengthWrap = document.getElementById('pw-strength-wrap');
    const strengthLabel = document.getElementById('pw-strength-label');
    const strengthBar = document.getElementById('pw-strength-bar');
    const matchMsg = document.getElementById('pw-match-msg');

    function setReq(dotId, textId, ok) {
      const dot = document.getElementById(dotId);
      const txt = document.getElementById(textId);
      dot.className = 'w-3.5 h-3.5 rounded-full flex items-center justify-center shrink-0 ' + (ok ? 'bg-[#E3F2E5] text-[#427A4B]' : 'bg-gray-200 text-gray-400');
      dot.textContent = ok ? '✓' : '•';
      txt.className = ok ? 'text-gray-800 font-medium' : 'text-gray-500';
    }

    function updatePasswordUI() {
      const val = pwInput.value;
      const hasMin = val.length >= 8;
      const hasUpper = /[A-Z]/.test(val);
      const hasNum = /[0-9]/.test(val);
      const hasSpec = /[^A-Za-z0-9]/.test(val);

      setReq('req-len-dot', 'req-len-text', hasMin);
      setReq('req-upper-dot', 'req-upper-text', hasUpper);
      setReq('req-num-dot', 'req-num-text', hasNum);

      if (!val) {
        strengthWrap.classList.add('hidden');
      } else {
        strengthWrap.classList.remove('hidden');
        const count = (hasMin ? 1 : 0) + (hasUpper ? 1 : 0) + (hasNum ? 1 : 0) + (hasSpec ? 1 : 0);
        let cfg = { label: 'Strong', color: 'bg-[#4D6E51]', text: 'text-[#4D6E51]', width: 'w-full' };
        if (count <= 1) cfg = { label: 'Weak', color: 'bg-rose-500', text: 'text-rose-600', width: 'w-1/4' };
        else if (count === 2) cfg = { label: 'Fair', color: 'bg-amber-500', text: 'text-amber-600', width: 'w-2/4' };
        else if (count === 3) cfg = { label: 'Good', color: 'bg-[#6B8E6F]', text: 'text-[#5A7E5E]', width: 'w-3/4' };

        strengthLabel.textContent = cfg.label;
        strengthLabel.className = 'font-semibold ' + cfg.text;
        strengthBar.className = 'h-full ' + cfg.color + ' ' + cfg.width + ' transition-all duration-300 rounded-full';
      }

      if (confirmInput.value) {
        matchMsg.classList.remove('hidden');
        if (val === confirmInput.value) {
          matchMsg.innerHTML = '<span class="text-emerald-600">✓ Passwords match</span>';
        } else {
          matchMsg.innerHTML = '<span class="text-rose-500">✕ Passwords do not match</span>';
        }
      } else {
        matchMsg.classList.add('hidden');
      }
    }

    if (pwInput && confirmInput) {
      pwInput.addEventListener('input', updatePasswordUI);
      confirmInput.addEventListener('input', updatePasswordUI);
    }
  })();
</script>
@endpush