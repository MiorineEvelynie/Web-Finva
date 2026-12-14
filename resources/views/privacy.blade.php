@extends('layouts.app')

@section('title', 'Privacy Policy - Finva')

@section('content')
@php
  $contactEmail = 'raymondwidjaja06@gmail.com';
  $sections = [
    ['Information we collect', [
      '<strong>Account details:</strong> your name, email address and password (stored encrypted). If you sign in with Google, we receive your Google name, email address and profile picture. We do not receive your Google password.',
      '<strong>Workspace settings:</strong> your Telegram User ID, the link to the Google Spreadsheet you connect, and your plan and billing period.',
      '<strong>Transactions you send to the bot:</strong> text messages, receipt photos and voice notes that you send to the Finva Telegram bot.',
    ]],
    ['How we use your information', [
      'To create and secure your account and let you sign in.',
      'To check that your Telegram account is linked to an active Finva plan before the bot processes your messages.',
      'To read the amount, date, category and description from the transactions you send, and write them as rows in <strong>your own</strong> Google Spreadsheet.',
      'To show your plan status and payment receipts in your workspace.',
    ]],
    ['Third-party services', [
      '<strong>Google Gemini (AI):</strong> the text, photos and voice notes you send to the bot are sent to Google Gemini to extract the transaction details.',
      '<strong>Google Sheets:</strong> your transactions are stored in the spreadsheet you connect. You own that spreadsheet and control who can access it.',
      '<strong>Google Sign-In:</strong> used only if you choose "Continue with Google".',
      '<strong>Telegram:</strong> used to receive your messages and send replies.',
    ]],
    ['Where your data is stored', [
      'Account and workspace data is stored in the Finva database on our server.',
      'Transaction records are stored in your own Google Spreadsheet, not in the Finva database.',
      'We do not sell your data or share it with advertisers.',
    ]],
    ['Your choices', [
      'You can disconnect your Telegram account or change your spreadsheet link at any time from your workspace.',
      'You can remove the bot\'s access to your spreadsheet at any time by un-sharing the spreadsheet in Google Sheets.',
      'To delete your account and its data, contact us at the email below.',
    ]],
    ['Payments', [
      'The checkout on this site is currently a demo. No real payment is processed and we do not collect card or bank details.',
    ]],
  ];
@endphp

<div class="min-h-screen bg-[#FAFBF9] text-[#142316] flex flex-col selection:bg-[#EBF5ED]">
  <header class="w-full bg-white border-b border-gray-100">
    <div class="max-w-[860px] mx-auto px-6 sm:px-8 h-20 flex items-center justify-between gap-4">
      <div class="flex items-center gap-3 min-w-0">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0">
          @include('partials.logo', ['class' => 'w-8 h-8 transition-transform group-hover:scale-105'])
          <span class="text-[20px] font-bold tracking-tight text-[#142617]">Finva</span>
        </a>
        <span class="text-gray-300 hidden sm:inline">/</span>
        <span class="text-sm font-medium text-gray-500 hidden sm:inline">Privacy Policy</span>
      </div>
      <a
        href="{{ route('home') }}"
        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full border border-gray-200/90 bg-white hover:bg-gray-50 text-xs sm:text-sm font-medium text-[#142316] transition-colors whitespace-nowrap"
      >
        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
        <span>Home</span>
      </a>
    </div>
  </header>

  <main class="flex-1 max-w-[860px] w-full mx-auto px-6 sm:px-8 py-10 sm:py-14 space-y-6">
    <div>
      <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Privacy Policy</h1>
      <p class="text-sm text-[#6B7280] mt-1">Last updated: 14 December 2026</p>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-[0_4px_25px_rgba(0,0,0,0.03)] space-y-7 text-sm leading-relaxed text-[#374151]">
      <p>
        This policy explains what information Finva collects when you use our website and Telegram bot,
        how we use it, and the choices you have.
      </p>

      @foreach($sections as [$heading, $items])
        <section class="space-y-2.5">
          <h2 class="text-base font-bold text-[#142316]">{{ $heading }}</h2>
          <ul class="space-y-2">
            @foreach($items as $item)
              <li class="flex items-start gap-2">
                <i data-lucide="check" class="w-4 h-4 text-[#5A7E5E] shrink-0 mt-0.5"></i>
                <span>{!! $item !!}</span>
              </li>
            @endforeach
          </ul>
        </section>
      @endforeach

      <section class="space-y-2 pt-5 border-t border-gray-100">
        <h2 class="text-base font-bold text-[#142316]">Contact</h2>
        <p>
          Questions about this policy or requests to delete your data:
          <a href="mailto:{{ $contactEmail }}" class="font-semibold text-[#5A7E5E] underline underline-offset-2">{{ $contactEmail }}</a>
        </p>
      </section>
    </div>
  </main>
</div>
@endsection