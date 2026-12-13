@php
  $initials = 'F';
  if ($user) {
    $parts = preg_split('/\s+/', trim($user->name));
    $parts = array_values(array_filter($parts));
    if (count($parts) === 1) {
      $initials = strtoupper(substr($parts[0], 0, 2));
    } elseif (count($parts) > 1) {
      $initials = strtoupper(substr($parts[0], 0, 1) . substr($parts[count($parts) - 1], 0, 1));
    }
  }
@endphp

<header id="main-header" class="w-full bg-white border-b border-transparent relative z-30">
  <div class="max-w-[1240px] mx-auto px-6 sm:px-8 lg:px-12 h-20 flex items-center justify-between">
    <!-- Left: Logo & Brand -->
    <div class="flex items-center gap-2.5">
      <a href="{{ route('home') }}" class="flex items-center gap-2.5 group focus:outline-hidden">
        @include('partials.logo', ['class' => 'w-8 h-8 transition-transform group-hover:scale-105'])
        <span class="text-[22px] font-bold tracking-tight text-[#142617]">Finva</span>
      </a>
    </div>

    <!-- Center: Navigation Menu -->
    <nav class="hidden md:flex items-center space-x-8 lg:space-x-10 text-[15px]">
      <a href="#home" class="font-medium text-[#142617] hover:text-[#5B7E5F] transition-colors whitespace-nowrap shrink-0">Home</a>
      <a href="#how-it-works" class="text-[#64748B] hover:text-[#142617] transition-colors whitespace-nowrap shrink-0">How it Works</a>
      <a href="#benefits" class="text-[#64748B] hover:text-[#142617] transition-colors whitespace-nowrap shrink-0">Benefits</a>
      <a href="#pricing" class="text-[#64748B] hover:text-[#142617] transition-colors whitespace-nowrap shrink-0">Pricing</a>
    </nav>

    <!-- Right: Auth / User Profile -->
    <div class="hidden sm:flex items-center gap-3.5">
      @if($user)
        <div class="relative" id="navbar-profile-dropdown">
          <button
            type="button"
            id="navbar-profile-btn"
            class="flex items-center gap-2.5 pl-1.5 pr-3.5 py-1.5 rounded-full bg-[#F8FAF8] hover:bg-[#EDF4EE] border border-gray-200/80 transition-all duration-150 cursor-pointer"
          >
            @if($user->avatar)
              <img src="{{ $user->avatar }}" alt="{{ $user->name }}" referrerpolicy="no-referrer" class="w-7 h-7 rounded-full object-cover border border-[#6B8E6F]/30" />
            @else
              <div class="w-7 h-7 rounded-full bg-[#6B8E6F] text-white text-xs font-bold flex items-center justify-center">{{ $initials }}</div>
            @endif
            <span class="text-sm font-semibold text-[#142316] max-w-[140px] truncate">{{ $user->name }}</span>
            <i data-lucide="chevron-down" id="navbar-chevron-icon" class="w-4 h-4 text-gray-500 transition-transform duration-150"></i>
          </button>

          <div id="navbar-profile-menu" class="hidden absolute right-0 mt-2.5 w-64 bg-white rounded-2xl border border-gray-100 shadow-[0_12px_35px_rgba(20,35,22,0.1)] p-2 z-50">
            <div class="px-3 py-2.5 border-b border-gray-100 flex items-center gap-3">
              @if($user->avatar)
                <img src="{{ $user->avatar }}" alt="{{ $user->name }}" referrerpolicy="no-referrer" class="w-9 h-9 rounded-full object-cover border border-gray-200 shrink-0" />
              @else
                <div class="w-9 h-9 rounded-full bg-[#EBF5ED] text-[#4D6E51] text-xs font-bold flex items-center justify-center shrink-0">{{ $initials }}</div>
              @endif
              <div class="min-w-0">
                <div class="text-sm font-bold text-[#142316] truncate">{{ $user->name }}</div>
                <div class="text-xs text-gray-500 truncate">{{ $user->email }}</div>
                <span class="inline-block mt-1 px-2 py-0.5 rounded-full bg-[#EDF4EE] text-[#4D6E51] text-[10px] font-semibold">
                  {{ $user->provider === 'google' ? 'Google Account' : 'Email Account' }}
                </span>
              </div>
            </div>

            <div class="pt-1.5 space-y-1">
              <a href="{{ route('workspace') }}" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-[#142316] hover:bg-[#EDF4EE] transition-colors">
                <i data-lucide="layout-dashboard" class="w-4 h-4 text-[#5A7E5E]"></i>
                <span>Open Workspace</span>
              </a>

              @if(!empty($savedSheetUrl))
                <a href="{{ $savedSheetUrl }}" target="_blank" rel="noopener noreferrer" class="w-full flex items-center justify-between gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-[#5A7E5E] hover:bg-[#EDF4EE] transition-colors">
                  <span class="flex items-center gap-2.5">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
                    <span>Open My Spreadsheet</span>
                  </span>
                  <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                </a>
              @endif

              <form method="POST" action="{{ route('auth.logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer">
                  <i data-lucide="log-out" class="w-4 h-4"></i>
                  <span>Sign Out</span>
                </button>
              </form>
            </div>
          </div>
        </div>
      @else
        <a href="{{ route('auth', ['mode' => 'signin']) }}" class="text-sm font-medium text-gray-600 hover:text-[#142617] transition-colors px-2 py-1.5">Sign In</a>
        <a href="{{ route('auth', ['mode' => 'signup']) }}" class="px-5 py-2 rounded-full bg-[#6B8E6F] hover:bg-[#5C7E60] active:scale-[0.98] text-white text-sm font-medium transition-all duration-150 shadow-xs">Sign Up</a>
      @endif
    </div>

    <!-- Mobile Hamburger Toggle -->
    <div class="flex md:hidden items-center gap-2">
      <button id="mobile-menu-toggle" type="button" class="p-2 text-gray-600 hover:text-gray-900 rounded-lg focus:outline-hidden cursor-pointer" aria-label="Toggle Navigation">
        <i data-lucide="menu" id="mobile-icon-open" class="w-6 h-6"></i>
        <i data-lucide="x" id="mobile-icon-close" class="w-6 h-6 hidden"></i>
      </button>
    </div>
  </div>

  <!-- Mobile Menu Dropdown -->
  <div id="mobile-menu-dropdown" class="hidden md:hidden border-t border-gray-100 bg-white px-6 py-5 shadow-lg space-y-4">
    <div class="flex flex-col space-y-3">
      <a href="#home" class="mobile-nav-link text-base font-medium text-[#142617]">Home</a>
      <a href="#how-it-works" class="mobile-nav-link text-base text-gray-600 hover:text-gray-900">How it Works</a>
      <a href="#benefits" class="mobile-nav-link text-base text-gray-600 hover:text-gray-900">Benefits</a>
      <a href="#pricing" class="mobile-nav-link text-base text-gray-600 hover:text-gray-900">Pricing</a>
    </div>

    <div class="pt-3 border-t border-gray-100 flex flex-col gap-3">
      @if($user)
        <div class="p-3 rounded-2xl bg-[#F8FAF8] border border-gray-100 space-y-3">
          <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
              @if($user->avatar)
                <img src="{{ $user->avatar }}" alt="{{ $user->name }}" referrerpolicy="no-referrer" class="w-9 h-9 rounded-full object-cover border border-gray-200 shrink-0" />
              @else
                <div class="w-9 h-9 rounded-full bg-[#6B8E6F] text-white text-xs font-bold flex items-center justify-center shrink-0">{{ $initials }}</div>
              @endif
              <div class="min-w-0">
                <div class="text-sm font-bold text-[#142316] truncate flex items-center gap-1">
                  <i data-lucide="user" class="w-3 h-3 text-[#6B8E6F] shrink-0"></i>
                  <span class="truncate">{{ $user->name }}</span>
                </div>
                <div class="text-xs text-gray-500 truncate">{{ $user->email }}</div>
              </div>
            </div>

            <form method="POST" action="{{ route('auth.logout') }}">
              @csrf
              <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 text-rose-600 text-xs font-semibold shrink-0 cursor-pointer">Sign Out</button>
            </form>
          </div>

          <a href="{{ route('workspace') }}" class="w-full py-2.5 rounded-full bg-[#6B8E6F] hover:bg-[#5C7E60] text-white text-xs font-semibold text-center flex items-center justify-center gap-1.5">
            <i data-lucide="layout-dashboard" class="w-3.5 h-3.5"></i>
            <span>Open Workspace</span>
          </a>

          @if(!empty($savedSheetUrl))
            <a href="{{ $savedSheetUrl }}" target="_blank" rel="noopener noreferrer" class="w-full py-2.5 rounded-full border border-[#6B8E6F]/40 bg-white text-[#5A7E5E] text-xs font-semibold text-center flex items-center justify-center gap-1.5">
              <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5"></i>
              <span>Open My Spreadsheet</span>
              <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
            </a>
          @endif
        </div>
      @else
        <div class="flex flex-col gap-2 pt-1">
          <a href="{{ route('auth', ['mode' => 'signin']) }}" class="w-full py-2.5 rounded-full border border-gray-200 text-gray-700 hover:bg-gray-50 text-sm font-medium transition-colors text-center">Sign In</a>
          <a href="{{ route('auth', ['mode' => 'signup']) }}" class="w-full py-2.5 rounded-full bg-[#6B8E6F] hover:bg-[#5C7E60] text-white text-sm font-medium transition-colors text-center">Sign Up</a>
        </div>
      @endif
    </div>
  </div>
</header>