@extends('layouts.app')

@section('title', 'Workspace - Finva')

@section('content')
@php
  $directBotUrl = 'https://t.me/' . $botHandle;
@endphp

<div class="min-h-screen bg-[#FAFBF9] text-[#142316] flex flex-col selection:bg-[#EBF5ED]">
  <!-- Minimal Workspace Header -->
  <header class="w-full bg-white border-b border-gray-100 sticky top-0 z-30">
    <div class="max-w-[960px] mx-auto px-6 sm:px-8 h-20 flex items-center justify-between gap-4">
      <div class="flex items-center gap-3 min-w-0">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0">
          @include('partials.logo', ['class' => 'w-8 h-8 transition-transform group-hover:scale-105'])
          <span class="text-[20px] font-bold tracking-tight text-[#142617]">Finva</span>
        </a>
        <span class="text-gray-300 hidden sm:inline">/</span>
        <span class="text-sm font-medium text-gray-500 hidden sm:inline">Workspace</span>
      </div>

      <div class="flex items-center gap-3 shrink-0">
        <a
          href="{{ route('home') }}"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full border border-gray-200/90 bg-white hover:bg-gray-50 text-xs sm:text-sm font-medium text-[#142316] transition-colors whitespace-nowrap"
        >
          <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
          <span>Landing Page</span>
        </a>

        <form method="POST" action="{{ route('auth.logout') }}">
          @csrf
          <button
            type="submit"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs sm:text-sm font-medium text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer whitespace-nowrap"
          >
            <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
            <span class="hidden sm:inline">Sign Out</span>
          </button>
        </form>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <main class="flex-1 max-w-[960px] w-full mx-auto px-6 sm:px-8 py-8 sm:py-12 space-y-6">
    <div>
      <h1 class="text-2xl sm:text-3xl font-extrabold text-[#142316] tracking-tight">Finva Workspace</h1>
      <p class="text-sm text-[#6B7280] mt-1">
        Save your Telegram User ID and Google Spreadsheet link, then open our Telegram bot directly.
      </p>
    </div>

    <!-- Status / Error Banner -->
    @if(session('workspace_success'))
      <div class="rounded-2xl bg-[#EDF4EE] border border-[#6B8E6F]/30 px-4 py-3 flex items-center gap-2.5 text-sm text-[#142316]">
        <i data-lucide="check-circle-2" class="w-4 h-4 text-[#5A7E5E] shrink-0"></i>
        <span>{{ session('workspace_success') }}</span>
      </div>
    @endif

    @if(session('workspace_error') || $errors->any())
      <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 flex items-center gap-2.5 text-sm text-rose-700">
        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
        <span>{{ session('workspace_error') ?? $errors->first() }}</span>
      </div>
    @endif

    <!-- 0. Plan Status -->
    @php
      $planActive = $workspace->isActive();
      $planEndsAt = $workspace->accessEndsAt();
    @endphp
    <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-[0_4px_25px_rgba(0,0,0,0.03)] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="flex items-center gap-3.5 min-w-0">
        <div class="w-11 h-11 rounded-full {{ $planActive ? 'bg-[#EBF5ED] text-[#5A7E5E]' : 'bg-rose-50 text-rose-600' }} flex items-center justify-center shrink-0">
          <i data-lucide="{{ $planActive ? 'badge-check' : 'clock-alert' }}" class="w-5 h-5"></i>
        </div>
        <div class="min-w-0">
          <div class="flex items-center gap-2">
            <span class="text-base font-bold text-[#142316]">{{ $workspace->plan_name }} Plan</span>
            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full {{ $planActive ? 'bg-[#EBF5ED] text-[#5A7E5E]' : 'bg-rose-50 text-rose-600' }}">
              {{ $planActive ? 'Active' : 'Expired' }}
            </span>
          </div>
          <div class="text-xs sm:text-sm text-[#6B7280]">
            @if($planEndsAt)
              {{ $planActive ? 'Active until' : 'Ended on' }}
              <span class="font-semibold text-[#142316]">{{ $planEndsAt->format('d M Y') }}</span>
              @if($planActive)
                ({{ (int) now()->diffInDays($planEndsAt) }} days left)
              @else
                · the Telegram bot is paused until you renew.
              @endif
            @else
              No active period yet · choose a plan to unlock the Telegram bot.
            @endif
          </div>
        </div>
      </div>

      <a
        href="{{ route('checkout', $workspace->isTrial() ? [] : ['plan' => $workspace->plan_id, 'billing' => $workspace->billing]) }}"
        class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full {{ $planActive ? 'border border-gray-200 bg-white hover:bg-gray-50 text-[#142316]' : 'bg-[#142316] hover:bg-[#233926] text-white' }} text-xs sm:text-sm font-semibold transition-colors whitespace-nowrap shrink-0"
      >
        <i data-lucide="credit-card" class="w-4 h-4"></i>
        <span>{{ $workspace->isTrial() ? 'Upgrade Plan' : 'Renew / Change Plan' }}</span>
      </a>
    </div>

    <!-- 1. Direct Link to Telegram Bot -->
    <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-[0_4px_25px_rgba(0,0,0,0.03)] space-y-4">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3.5 min-w-0">
          <div class="w-11 h-11 rounded-full bg-[#6B8E6F] text-white flex items-center justify-center shrink-0">
            <i data-lucide="bot" class="w-5 h-5"></i>
          </div>
          <div class="min-w-0">
            <div class="text-base font-bold text-[#142316]">Finva Telegram Bot ({{ '@' . $botHandle }})</div>
            <div class="text-xs sm:text-sm text-[#6B7280]">
              Sign in inside the bot using
              <span class="font-semibold text-[#142316]">{{ $user->email }}</span> and your Finva password.
            </div>
          </div>
        </div>

        <a
          href="{{ $directBotUrl }}"
          target="_blank"
          rel="noopener noreferrer"
          class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-[#6B8E6F] hover:bg-[#5C7E60] text-white text-xs sm:text-sm font-semibold shadow-xs transition-colors whitespace-nowrap shrink-0"
        >
          <i data-lucide="send" class="w-4 h-4"></i>
          <span>Open Telegram Bot</span>
          <i data-lucide="external-link" class="w-4 h-4"></i>
        </a>
      </div>

      @if(!$user->password)
        <form method="POST" action="{{ route('auth.bot_password') }}" class="pt-4 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center gap-3">
          @csrf
          <div class="flex items-center gap-2 text-xs font-medium text-[#142316] shrink-0">
            <i data-lucide="key-round" class="w-4 h-4 text-[#5A7E5E]"></i>
            <span>Set a password for Telegram bot login:</span>
          </div>
          <div class="flex flex-1 gap-2">
            <input
              type="password"
              name="password"
              required
              placeholder="Min 8 chars, 1 uppercase & 1 number"
              class="flex-1 px-3.5 py-2 rounded-xl border border-gray-200 bg-[#FAFBF9] focus:bg-white text-xs text-[#142316] focus:outline-hidden focus:ring-2 focus:ring-[#6B8E6F]/30 focus:border-[#6B8E6F]"
            />
            <button type="submit" class="px-4 py-2 rounded-full bg-[#142316] hover:bg-[#233926] text-white text-xs font-semibold cursor-pointer whitespace-nowrap">
              Save Password
            </button>
          </div>
        </form>
      @endif
    </div>

    <!-- 2. Two Core Inputs: Telegram User ID & Google Spreadsheet Link -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
      <!-- Left: Telegram User ID -->
      <div class="bg-white rounded-3xl p-6 sm:p-7 border border-gray-100 shadow-[0_4px_25px_rgba(0,0,0,0.03)] flex flex-col justify-between space-y-5">
        <div class="space-y-4">
          <div class="flex items-center justify-between gap-2">
            <h2 class="text-base font-bold text-[#142316]">Telegram User ID</h2>
            <span class="text-xs font-semibold {{ $workspace->telegram_connected ? 'text-[#5A7E5E]' : 'text-amber-600' }}">
              {{ $workspace->telegram_connected ? 'Saved' : 'Required' }}
            </span>
          </div>

          <form id="telegram-id-form" method="POST" action="{{ route('workspace.telegram') }}" class="space-y-3">
            @csrf
            <input
              id="telegram-user-id-input"
              type="text"
              name="telegramUserId"
              inputmode="numeric"
              required
              value="{{ old('telegramUserId', $workspace->telegram_user_id) }}"
              placeholder="e.g. 123456789"
              class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-sm text-[#142316] bg-[#FAFBF9] focus:bg-white focus:outline-hidden focus:ring-2 focus:ring-[#6B8E6F]/30 focus:border-[#6B8E6F] tabular-nums"
            />
            <p class="text-xs text-gray-500">
              Check your numeric ID via
              <a href="https://t.me/userinfobot" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#5A7E5E] underline underline-offset-2">@userinfobot</a>
              in Telegram.
            </p>
          </form>
        </div>

        <div class="flex items-center gap-2.5 pt-2">
          <button
            type="submit"
            form="telegram-id-form"
            class="flex-1 py-3 px-5 rounded-full bg-[#142316] hover:bg-[#233926] text-white text-xs sm:text-sm font-semibold transition-colors cursor-pointer whitespace-nowrap"
          >
            {{ $workspace->telegram_connected ? 'Update Telegram ID' : 'Save Telegram ID' }}
          </button>

          @if($workspace->telegram_connected)
            <form method="POST" action="{{ route('workspace.telegram.disconnect') }}">
              @csrf
              <button
                type="submit"
                class="inline-flex items-center gap-1.5 px-4 py-3 rounded-full border border-rose-200 bg-white hover:bg-rose-50 text-rose-600 text-xs font-semibold transition-colors cursor-pointer whitespace-nowrap"
              >
                <i data-lucide="unplug" class="w-3.5 h-3.5"></i>
                <span>Clear</span>
              </button>
            </form>
          @endif
        </div>
      </div>

      <!-- Right: Google Spreadsheet Link -->
      <div class="bg-white rounded-3xl p-6 sm:p-7 border border-gray-100 shadow-[0_4px_25px_rgba(0,0,0,0.03)] flex flex-col justify-between space-y-5">
        <div class="space-y-4">
          <div class="flex items-center justify-between gap-2">
            <h2 class="text-base font-bold text-[#142316]">Google Spreadsheet Link</h2>
            <span class="text-xs font-semibold {{ $workspace->google_sheet_url ? 'text-[#5A7E5E]' : 'text-amber-600' }}">
              {{ $workspace->google_sheet_url ? 'Saved' : 'Required' }}
            </span>
          </div>

          <form id="sheet-url-form" method="POST" action="{{ route('workspace.sheets') }}" class="space-y-3">
            @csrf
            <input
              id="sheet-url-input"
              type="url"
              name="googleSheetUrl"
              required
              value="{{ old('googleSheetUrl', $workspace->google_sheet_url) }}"
              placeholder="https://docs.google.com/spreadsheets/d/..."
              class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-sm text-[#142316] bg-[#FAFBF9] focus:bg-white focus:outline-hidden focus:ring-2 focus:ring-[#6B8E6F]/30 focus:border-[#6B8E6F]"
            />
            <p class="text-xs text-gray-500">
              Paste your Google Spreadsheet link here so it stays saved for quick access.
            </p>
          </form>
        </div>

        <button
          type="submit"
          form="sheet-url-form"
          class="w-full py-3 px-5 rounded-full bg-[#142316] hover:bg-[#233926] text-white text-xs sm:text-sm font-semibold transition-colors cursor-pointer"
        >
          {{ $workspace->google_sheet_url ? 'Update Spreadsheet Link' : 'Save Spreadsheet Link' }}
        </button>
      </div>
    </div>

    <!-- 3. Saved Spreadsheet Link Preview -->
    <div class="bg-[#F8FAF8] rounded-3xl p-6 border border-[#6B8E6F]/25 shadow-[0_4px_25px_rgba(0,0,0,0.02)]">
      <div class="flex items-center justify-between gap-2 mb-3">
        <div class="flex items-center gap-2 text-sm font-bold text-[#142316]">
          <i data-lucide="link-2" class="w-4 h-4 text-[#5A7E5E]"></i>
          <span>Saved Spreadsheet Preview</span>
        </div>
        @if($workspace->google_sheet_url)
          <span class="text-xs font-semibold text-[#5A7E5E]">Ready to Open</span>
        @endif
      </div>

      @if($workspace->google_sheet_url)
        <div class="bg-white rounded-2xl border border-gray-200/80 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div class="flex items-center gap-3 min-w-0">
            <div class="w-10 h-10 rounded-xl bg-[#ECF5EE] text-[#5A7E5E] flex items-center justify-center shrink-0">
              <i data-lucide="file-spreadsheet" class="w-5 h-5"></i>
            </div>
            <a href="{{ $workspace->google_sheet_url }}" target="_blank" rel="noopener noreferrer" class="text-xs sm:text-sm font-medium text-[#5A7E5E] hover:underline truncate block">
              {{ $workspace->google_sheet_url }}
            </a>
          </div>

          <div class="flex items-center gap-2 shrink-0">
            <button
              type="button"
              id="copy-sheet-url-btn"
              data-url="{{ $workspace->google_sheet_url }}"
              class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full border border-gray-200 bg-white hover:bg-gray-50 text-xs font-semibold text-[#142316] cursor-pointer whitespace-nowrap"
            >
              <i data-lucide="copy" class="w-3.5 h-3.5"></i>
              <span id="copy-sheet-url-text">Copy Link</span>
            </button>

            <a
              href="{{ $workspace->google_sheet_url }}"
              target="_blank"
              rel="noopener noreferrer"
              class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-[#6B8E6F] hover:bg-[#5C7E60] text-white text-xs font-semibold transition-colors whitespace-nowrap"
            >
              <span>Open Spreadsheet</span>
              <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
            </a>
          </div>
        </div>
      @else
        <p class="text-xs sm:text-sm text-gray-500">
          No Google Spreadsheet link saved yet. Save your link above so you can open it in one click anytime without re-typing it.
        </p>
      @endif
    </div>
  </main>
</div>
@endsection

@push('scripts')
<script>
  (function () {
    const copyBtn = document.getElementById('copy-sheet-url-btn');
    const copyText = document.getElementById('copy-sheet-url-text');
    if (copyBtn && copyText) {
      copyBtn.addEventListener('click', async function () {
        try {
          await navigator.clipboard.writeText(copyBtn.getAttribute('data-url'));
          copyText.textContent = 'Copied';
          setTimeout(function () { copyText.textContent = 'Copy Link'; }, 2000);
        } catch (err) {}
      });
    }
  })();
</script>
@endpush