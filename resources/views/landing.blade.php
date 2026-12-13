@extends('layouts.app')

@section('title', 'Finva - AI-Powered Financial Tracking')

@section('content')
<div class="min-h-screen bg-white text-gray-900 flex flex-col selection:bg-[#EBF5ED] selection:text-[#142316]">
  @include('partials.navbar', ['user' => $user, 'savedSheetUrl' => $savedSheetUrl])

  <main class="flex-1 flex flex-col justify-center">
    <div class="w-full bg-white">
      <!-- ===================== HERO SECTION ===================== -->
      <section id="home" class="w-full bg-white pt-8 pb-16 sm:pt-12 sm:pb-24 lg:pt-16 lg:pb-28">
        <div class="max-w-[1240px] mx-auto px-6 sm:px-8 lg:px-12">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
            <!-- Left Column -->
            <div class="lg:col-span-7 flex flex-col items-start pr-0 lg:pr-6">
              <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#EDF4EE] mb-6 sm:mb-8">
                <span class="w-2 h-2 rounded-full bg-[#5D8262]"></span>
                <span class="text-xs sm:text-[13px] font-medium text-[#5D8262] tracking-normal">AI-powered financial tracking</span>
              </div>

              <h1 class="text-4xl sm:text-5xl lg:text-[58px] xl:text-[62px] font-extrabold tracking-[-0.03em] leading-[1.08] sm:leading-[1.1] mb-5 sm:mb-6">
                <span class="text-[#6B8E6F] block">AI-Powered</span>
                <span class="text-[#101F12] block">Financial Tracking</span>
                <span class="text-[#101F12] block">for Your Business.</span>
              </h1>

              <p class="text-[#6B7280] text-base sm:text-[17px] font-normal leading-relaxed max-w-[520px] mb-8 sm:mb-9">
                Effortless financial tracking for your business—100% setup for you.
              </p>

              <div class="flex flex-wrap items-center gap-4">
                <a
                  href="{{ $user ? route('workspace') : route('auth', ['mode' => 'signup']) }}"
                  class="px-7 py-3 rounded-full bg-[#6B8E6F] hover:bg-[#5C7E60] active:scale-[0.98] text-white text-[15px] font-medium shadow-xs transition-all duration-150"
                >
                  {{ $user ? 'Open Workspace' : 'Get Started' }}
                </a>

                <a
                  href="#how-it-works"
                  class="group px-5 py-3 rounded-full bg-white hover:bg-gray-50/80 active:scale-[0.98] border border-gray-200/90 text-[#1F2937] text-[15px] font-medium shadow-2xs transition-all duration-150 flex items-center gap-2"
                >
                  <span>See how it works</span>
                  <i data-lucide="arrow-right" class="w-4 h-4 text-[#1F2937] transition-transform duration-150 group-hover:translate-x-0.5"></i>
                </a>
              </div>
            </div>

            <!-- Right Column: Visual DashboardCard -->
            <div class="lg:col-span-5 flex justify-center lg:justify-end">
              <div class="relative w-full max-w-[440px] mx-auto lg:max-w-none">
                <div class="bg-[#EFF4EF] rounded-[36px] sm:rounded-[40px] p-6 sm:p-8 lg:p-10 border border-[#E4ECE5]/70 flex flex-col items-center">
                  <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/95 border border-gray-200/60 shadow-2xs mb-7 self-center">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#5D8262]"></span>
                    <span class="text-xs font-medium text-gray-700 tracking-normal">Done-for-you setup</span>
                  </div>

                  <div class="w-full bg-white rounded-[24px] p-6 sm:p-7 shadow-[0_10px_35px_rgba(0,0,0,0.03)] border border-gray-100/90 transition-all duration-300 hover:shadow-[0_14px_40px_rgba(0,0,0,0.06)]">
                    <div class="flex items-start justify-between mb-7">
                      <div>
                        <h3 class="font-bold text-[#142316] text-[15px] sm:text-base leading-snug">Live expense dashboard</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Connected to Google Sheets</p>
                      </div>

                      <div class="w-8 h-8 rounded-full bg-[#ECF5EE] flex items-center justify-center text-[#5A7E5E] shrink-0">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="text-[#5A7E5E]">
                          <circle cx="8" cy="8" r="4" fill="currentColor" fill-opacity="0.85" />
                          <circle cx="16" cy="8" r="4" fill="currentColor" fill-opacity="0.85" />
                          <circle cx="8" cy="16" r="4" fill="currentColor" fill-opacity="0.85" />
                          <circle cx="16" cy="16" r="4" fill="currentColor" fill-opacity="0.85" />
                          <circle cx="12" cy="12" r="2.5" fill="#FFFFFF" />
                        </svg>
                      </div>
                    </div>

                    <div class="bg-[#FAFBF9] rounded-2xl p-5 border border-gray-100/60">
                      <div class="flex items-baseline justify-between mb-1">
                        <span class="text-2xl sm:text-[28px] font-extrabold text-[#142316] tracking-tight">$12,480</span>
                        <span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full bg-[#EBF5ED] text-[#3D7747] text-[11px] font-semibold">
                          <i data-lucide="arrow-up" class="w-3 h-3 stroke-[2.5]"></i>
                          <span>+12.4%</span>
                        </span>
                      </div>

                      <p class="text-[11px] text-gray-400 font-normal mb-5">This month</p>

                      <div class="grid grid-cols-2 gap-5 pt-1">
                        <div>
                          <span class="text-[11px] text-gray-400 font-normal block">Expenses</span>
                          <span class="text-sm sm:text-[15px] font-bold text-[#142316] block mt-0.5 mb-2.5">$8,240</span>
                          <div class="w-full bg-[#E5E7EB] h-2 rounded-full overflow-hidden">
                            <div class="bg-[#6B8E6F] h-full w-[95%] rounded-full"></div>
                          </div>
                          <span class="text-[11px] text-gray-500 block mt-2">Office supplies</span>
                        </div>

                        <div>
                          <span class="text-[11px] text-gray-400 font-normal block">Invoices</span>
                          <span class="text-sm sm:text-[15px] font-bold text-[#142316] block mt-0.5 mb-2.5">$4,240</span>
                          <div class="w-full bg-[#E5E7EB] h-2 rounded-full overflow-hidden">
                            <div class="bg-[#6B8E6F] h-full w-[68%] rounded-full"></div>
                          </div>
                          <div class="flex items-center gap-1 mt-2">
                            <span class="text-[11px] text-gray-500">Software</span>
                            <i data-lucide="app-window" class="w-3 h-3 text-gray-400"></i>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ===================== PLATFORM FEATURES SECTION ===================== -->
      @php
        $platformFeatures = [
          [
            'title' => 'Finva AI — Smart Financial Assistant',
            'description' => 'Ask anything about your business finances. Get instant expense analysis, savings recommendations, cash flow forecasts, and anomaly alerts — all in clear, everyday language.',
            'highlights' => ['Natural Queries', 'Smart Analytics', 'Personal Insights'],
            'icon' => 'sparkles',
            'featured' => true,
            'spanClass' => 'sm:col-span-2 lg:col-span-2',
          ],
          [
            'title' => 'Capture via Chat',
            'description' => 'Send a quick message or receipt photo in WhatsApp, Telegram, or Slack — AI parses and logs every transaction to your ledger in real time.',
            'highlights' => ['Real-time', 'AI Parsing'],
            'icon' => 'send',
            'featured' => false,
            'spanClass' => '',
          ],
          [
            'title' => 'Voice Note → Transaction',
            'description' => 'Just send a short voice note on the go. Finva transcribes your speech and records the entry automatically — as effortless as saying "team lunch forty-five dollars".',
            'highlights' => ['Voice AI', 'Auto-Entry'],
            'icon' => 'mic',
            'featured' => false,
            'spanClass' => '',
          ],
          [
            'title' => 'Dashboard & Analytics',
            'description' => 'Complete visual clarity across your business: monthly cash flow charts, category breakdowns, net margins, and real-time spending trends.',
            'highlights' => ['Visual Reports', 'Live Trends'],
            'icon' => 'bar-chart-3',
            'featured' => false,
            'spanClass' => '',
          ],
          [
            'title' => 'Budgets & Targets',
            'description' => 'Set monthly budgets by category or department, monitor burn rate against milestones, and stay ahead of unexpected overspending.',
            'highlights' => ['Milestone Tracking', 'Alerts'],
            'icon' => 'target',
            'featured' => false,
            'spanClass' => '',
          ],
          [
            'title' => 'Payables & Installments',
            'description' => 'Manage vendor payables, recurring installment schedules, and client receivables with automated due-date reminders.',
            'highlights' => ['Due Reminders', 'Payables Log'],
            'icon' => 'credit-card',
            'featured' => false,
            'spanClass' => '',
          ],
          [
            'title' => 'Recurring Transactions',
            'description' => 'Automate monthly software subscriptions, payroll runs, rent, and routine operational bills so nothing gets missed or entered twice.',
            'highlights' => ['Automated', 'Zero Effort'],
            'icon' => 'repeat',
            'featured' => false,
            'spanClass' => '',
          ],
          [
            'title' => 'Google Sheets & Tax Ready',
            'description' => 'Native two-way Google Sheets sync, multi-currency conversion, and clean tax-ready categorization built for founders and bookkeepers.',
            'highlights' => ['Sheets Sync', 'Tax Ready'],
            'icon' => 'file-spreadsheet',
            'featured' => false,
            'spanClass' => 'sm:col-span-2 lg:col-span-1',
          ],
        ];
      @endphp

      <section id="platform-features" class="w-full bg-white py-16 sm:py-24 border-t border-gray-100/80">
        <div class="max-w-[1240px] mx-auto px-6 sm:px-8 lg:px-12">
          <div class="text-center max-w-[660px] mx-auto mb-14 sm:mb-16">
            <span class="text-xs sm:text-[13px] font-medium text-[#6B8E6F] block mb-2 sm:mb-3">Complete Features</span>
            <h2 class="text-3xl sm:text-4xl lg:text-[46px] font-extrabold text-[#142316] tracking-tight leading-[1.12] mb-4 sm:mb-5 text-balance">
              Everything you need <span class="text-[#6B8E6F] block sm:inline">in one platform</span>
            </h2>
            <p class="text-[#6B7280] text-sm sm:text-base font-normal leading-relaxed max-w-[540px] mx-auto">
              From instant chat capture to deep AI financial analytics and Google Sheets sync — Finva is your complete business finance companion.
            </p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-7">
            @foreach($platformFeatures as $item)
              <div class="rounded-3xl p-6 sm:p-7 flex flex-col justify-between transition-all duration-300 {{ $item['spanClass'] }} {{ $item['featured'] ? 'bg-[#F8FAF8] border border-[#6B8E6F]/30 shadow-[0_8px_30px_rgba(20,35,22,0.05)] hover:shadow-[0_12px_35px_rgba(20,35,22,0.07)]' : 'bg-white border border-gray-100 shadow-[0_4px_25px_rgba(0,0,0,0.03)] hover:shadow-[0_10px_35px_rgba(0,0,0,0.06)]' }}">
                <div>
                  <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-5 {{ $item['featured'] ? 'bg-[#6B8E6F] text-white shadow-xs' : 'bg-[#ECF5EE] text-[#5A7E5E]' }}">
                    <i data-lucide="{{ $item['icon'] }}" class="w-5 h-5"></i>
                  </div>
                  <h3 class="text-lg sm:text-[19px] font-bold text-[#142316] leading-snug mb-2.5">{{ $item['title'] }}</h3>
                  <p class="text-sm text-[#6B7280] leading-relaxed {{ $item['featured'] ? 'max-w-[580px]' : '' }}">{{ $item['description'] }}</p>
                </div>

                <div class="pt-4 mt-6 border-t border-gray-200/70 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs font-medium text-[#5A7E5E]">
                  @foreach($item['highlights'] as $idx => $label)
                    @if($idx > 0)
                      <span class="text-gray-300" aria-hidden="true">·</span>
                    @endif
                    <span>{{ $label }}</span>
                  @endforeach
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </section>

      <!-- ===================== HOW IT WORKS SECTION ===================== -->
      <section id="how-it-works" class="w-full bg-white py-16 sm:py-24 border-t border-gray-100/70">
        <div class="max-w-[1240px] mx-auto px-6 sm:px-8 lg:px-12">
          <div class="text-center max-w-[620px] mx-auto mb-14 sm:mb-16">
            <span class="text-xs sm:text-[13px] font-medium text-[#6B8E6F] block mb-2 sm:mb-3">How it works</span>
            <h2 class="text-3xl sm:text-4xl lg:text-[46px] font-extrabold text-[#142316] tracking-tight leading-tight mb-4 sm:mb-5">How It Works?</h2>
            <p class="text-[#6B7280] text-sm sm:text-base font-normal leading-relaxed max-w-[540px] mx-auto">
              From receipt capture to Google Sheets sync, every step is designed to feel effortless, automated, and visually polished.
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
            <!-- Card 01 -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-gray-100 shadow-[0_4px_25px_rgba(0,0,0,0.03)] hover:shadow-[0_10px_35px_rgba(0,0,0,0.06)] transition-all duration-300 flex flex-col justify-between">
              <div>
                <div class="flex items-center justify-between mb-4">
                  <span class="text-xs font-semibold text-[#6B8E6F]">01</span>
                  <div class="w-7 h-7 rounded-full bg-[#ECF5EE] flex items-center justify-center text-[#5A7E5E]">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                  </div>
                </div>
                <h3 class="text-lg font-bold text-[#142316] leading-snug mb-6">AI-powered automated financial workflows &amp; syncs.</h3>
              </div>

              <div class="bg-[#F8FAF8] rounded-2xl p-4 border border-gray-100/80">
                <div class="flex items-center justify-between mb-4 pb-1">
                  <div className="flex items-center gap-1.5">
                    <span class="inline-block w-1.5 h-1.5 rounded-full bg-gray-300"></span>
                    <span class="inline-block w-1.5 h-1.5 rounded-full bg-gray-300"></span>
                    <span class="inline-block w-1.5 h-1.5 rounded-full bg-gray-300"></span>
                  </div>
                  <i data-lucide="search" class="w-3.5 h-3.5 text-gray-400"></i>
                </div>

                <div class="bg-white rounded-xl p-3 border border-gray-100 shadow-2xs flex items-center gap-3 mb-2.5">
                  <div class="w-7 h-7 rounded-lg bg-[#EBF5ED] flex items-center justify-center shrink-0 text-[#5A7E5E]">
                    <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                  </div>
                  <div>
                    <div class="text-xs font-bold text-[#142316]">Office Supplies</div>
                    <div class="text-[10px] text-gray-400 font-medium">02/14 · $124.50</div>
                  </div>
                </div>

                <div class="bg-white rounded-xl p-3 border border-gray-100 shadow-2xs flex items-center gap-3 mb-2.5">
                  <div class="w-7 h-7 rounded-lg bg-[#EBF5ED] flex items-center justify-center shrink-0 text-[#5A7E5E]">
                    <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                  </div>
                  <div>
                    <div class="text-xs font-bold text-[#142316]">Software License</div>
                    <div class="text-[10px] text-gray-400 font-medium">02/12 · $89.00</div>
                  </div>
                </div>

                <div class="bg-white rounded-xl p-3 border border-gray-100 shadow-2xs flex items-center gap-3">
                  <div class="w-7 h-7 rounded-lg bg-[#EBF5ED] flex items-center justify-center shrink-0 text-[#5A7E5E]">
                    <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                  </div>
                  <div>
                    <div class="text-xs font-bold text-[#142316]">Travel Reimbursement</div>
                    <div class="text-[10px] text-gray-400 font-medium">02/09 · $342.75</div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Card 02 -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-gray-100 shadow-[0_4px_25px_rgba(0,0,0,0.03)] hover:shadow-[0_10px_35px_rgba(0,0,0,0.06)] transition-all duration-300 flex flex-col justify-between">
              <div>
                <div class="flex items-center justify-between mb-4">
                  <span class="text-xs font-semibold text-[#6B8E6F]">02</span>
                  <div class="w-7 h-7 rounded-full bg-[#ECF5EE] flex items-center justify-center text-[#5A7E5E]">
                    <i data-lucide="message-circle" class="w-3.5 h-3.5"></i>
                  </div>
                </div>
                <h3 class="text-lg font-bold text-[#142316] leading-snug mb-6">AI assists in sales conversations &amp; closes deals.</h3>
              </div>

              <div class="bg-[#F8FAF8] rounded-2xl p-4 border border-gray-100/80">
                <div class="flex items-center justify-between mb-4 pb-1">
                  <div class="flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-gray-300"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-gray-300"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-gray-300"></span>
                  </div>
                  <i data-lucide="search" class="w-3.5 h-3.5 text-gray-400"></i>
                </div>

                <div class="flex items-center justify-between mb-3.5">
                  <div class="w-8 h-8 rounded-full bg-[#EBF5ED] flex items-center justify-center text-[#5A7E5E] shrink-0">
                    <i data-lucide="send" class="w-3.5 h-3.5 -rotate-12 translate-x-0.5"></i>
                  </div>
                  <div class="bg-white rounded-xl px-3.5 py-2.5 border border-gray-100 shadow-2xs flex-1 mx-2">
                    <div class="text-xs font-bold text-[#142316] mb-1.5">New Chat</div>
                    <div class="h-1.5 bg-gray-200/80 rounded-full w-24 mb-1"></div>
                    <div class="h-1.5 bg-gray-200/80 rounded-full w-14"></div>
                  </div>
                  <div class="flex items-center gap-1.5 shrink-0">
                    <div class="w-7 h-7 rounded-full bg-[#EBF5ED] flex items-center justify-center text-[#5A7E5E]">
                      <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    </div>
                    <div class="w-7 h-7 rounded-full bg-[#EBF5ED] flex items-center justify-center text-[#5A7E5E]">
                      <i data-lucide="message-circle" class="w-3.5 h-3.5"></i>
                    </div>
                  </div>
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                  <div class="bg-white rounded-xl p-3 border border-gray-100 shadow-2xs">
                    <div class="h-1.5 bg-gray-200/80 rounded-full w-16 mb-1.5"></div>
                    <div class="h-1.5 bg-gray-200/80 rounded-full w-10"></div>
                  </div>
                  <div class="bg-white rounded-xl p-3 border border-gray-100 shadow-2xs">
                    <div class="h-1.5 bg-gray-200/80 rounded-full w-16 mb-1.5"></div>
                    <div class="h-1.5 bg-gray-200/80 rounded-full w-12"></div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Card 03 -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-gray-100 shadow-[0_4px_25px_rgba(0,0,0,0.03)] hover:shadow-[0_10px_35px_rgba(0,0,0,0.06)] transition-all duration-300 flex flex-col justify-between">
              <div>
                <div class="flex items-center justify-between mb-4">
                  <span class="text-xs font-semibold text-[#6B8E6F]">03</span>
                  <div class="w-7 h-7 rounded-full bg-[#ECF5EE] flex items-center justify-center text-[#5A7E5E]">
                    <i data-lucide="zap" class="w-3.5 h-3.5"></i>
                  </div>
                </div>
                <h3 class="text-lg font-bold text-[#142316] leading-snug mb-6">AI integrations for ultimate database automation.</h3>
              </div>

              <div class="bg-[#F8FAF8] rounded-2xl p-4 border border-gray-100/80 min-h-[196px] flex flex-col justify-between">
                <div class="flex items-center justify-between mb-2">
                  <div class="flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-gray-300"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-gray-300"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-gray-300"></span>
                  </div>
                  <i data-lucide="search" class="w-3.5 h-3.5 text-gray-400"></i>
                </div>

                <div class="flex items-center justify-between py-2">
                  <div class="w-10 h-10 rounded-xl bg-[#0070D2] flex items-center justify-center text-white shadow-xs shrink-0">
                    <i data-lucide="cloud" class="w-5 h-5"></i>
                  </div>

                  <div class="bg-white rounded-xl p-3 border border-gray-100 shadow-2xs flex-1 mx-2.5">
                    <div class="space-y-2">
                      <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#78C3D8] shrink-0"></span>
                        <div class="h-1.5 bg-gray-200/80 rounded-full w-14"></div>
                      </div>
                      <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#F3B775] shrink-0"></span>
                        <div class="h-1.5 bg-gray-200/80 rounded-full w-10"></div>
                      </div>
                      <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#C2B2D8] shrink-0"></span>
                        <div class="h-1.5 bg-gray-200/80 rounded-full w-12"></div>
                      </div>
                    </div>
                  </div>

                  <div class="w-10 h-10 rounded-xl bg-[#FF5A36] flex items-center justify-center text-white shadow-xs shrink-0">
                    <i data-lucide="zap" class="w-5 h-5"></i>
                  </div>
                </div>
                <div class="h-1"></div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ===================== BENEFITS SECTION ===================== -->
      @php
        $sheetPreviewRows = [
          ['date' => '02/18', 'vendor' => 'Notion Labs', 'category' => 'Software', 'amount' => '$48.00'],
          ['date' => '02/17', 'vendor' => 'FedEx Office', 'category' => 'Office supplies', 'amount' => '$124.50'],
          ['date' => '02/15', 'vendor' => 'Delta Airlines', 'category' => 'Travel', 'amount' => '$342.75'],
        ];
      @endphp

      <section id="benefits" class="w-full bg-white py-16 sm:py-24 border-t border-gray-100/80">
        <div class="max-w-[1240px] mx-auto px-6 sm:px-8 lg:px-12">
          <div class="text-center max-w-[640px] mx-auto mb-14 sm:mb-16">
            <span class="text-xs sm:text-[13px] font-medium text-[#6B8E6F] block mb-2 sm:mb-3">Benefits</span>
            <h2 class="text-3xl sm:text-4xl lg:text-[46px] font-extrabold text-[#142316] tracking-tight leading-tight mb-4 sm:mb-5 text-balance">
              Built to Eliminate Manual Bookkeeping
            </h2>
            <p class="text-[#6B7280] text-sm sm:text-base font-normal leading-relaxed max-w-[540px] mx-auto">
              Keep your numbers accurate, your team aligned, and your Google Sheets always up to date without copying a single receipt by hand.
            </p>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 mb-6 lg:mb-8">
            <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-[0_4px_25px_rgba(0,0,0,0.03)] hover:shadow-[0_10px_35px_rgba(0,0,0,0.06)] transition-all duration-300 flex flex-col justify-between">
              <div>
                <div class="flex items-center justify-between mb-4">
                  <span class="text-xs font-semibold text-[#6B8E6F]">01 · Automation</span>
                  <div class="w-8 h-8 rounded-full bg-[#ECF5EE] flex items-center justify-center text-[#5A7E5E]">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
                  </div>
                </div>

                <h3 class="text-xl sm:text-2xl font-bold text-[#142316] leading-snug mb-3">
                  Zero manual data entry — every receipt lands cleanly in Google Sheets.
                </h3>
                <p class="text-sm text-[#6B7280] leading-relaxed mb-6 max-w-[540px]">
                  Finva reads vendor names, line items, dates, and tax totals automatically, then structures each transaction into your spreadsheet columns in real time.
                </p>

                <div class="grid grid-cols-3 gap-4 py-4 mb-6 border-y border-gray-100">
                  <div>
                    <div class="text-xl sm:text-2xl font-extrabold text-[#142316] tabular-nums">12 hrs</div>
                    <div class="text-xs text-gray-500 mt-0.5">Saved per week</div>
                  </div>
                  <div>
                    <div class="text-xl sm:text-2xl font-extrabold text-[#142316] tabular-nums">99.4%</div>
                    <div class="text-xs text-gray-500 mt-0.5">Extraction accuracy</div>
                  </div>
                  <div>
                    <div class="text-xl sm:text-2xl font-extrabold text-[#5A7E5E] tabular-nums">&lt; 3 sec</div>
                    <div class="text-xs text-gray-500 mt-0.5">Sheet sync speed</div>
                  </div>
                </div>
              </div>

              <div class="bg-[#F8FAF8] rounded-2xl p-4 border border-gray-100/80 overflow-x-auto">
                <div class="flex items-center justify-between mb-3">
                  <span class="text-xs font-semibold text-[#142316]">Finva_Expenses_2026.xlsx</span>
                  <span class="text-[11px] text-[#5A7E5E] font-medium">Auto-sync active</span>
                </div>

                <div class="space-y-2 min-w-[420px]">
                  @foreach($sheetPreviewRows as $row)
                    <div class="bg-white rounded-xl px-3.5 py-2.5 border border-gray-100 grid grid-cols-12 items-center text-xs">
                      <span class="col-span-2 text-gray-400 tabular-nums">{{ $row['date'] }}</span>
                      <span class="col-span-4 font-semibold text-[#142316] truncate pr-2">{{ $row['vendor'] }}</span>
                      <span class="col-span-3 text-gray-500 truncate">{{ $row['category'] }}</span>
                      <span class="col-span-2 font-bold text-[#142316] text-right tabular-nums">{{ $row['amount'] }}</span>
                      <span class="col-span-1 flex justify-end text-[#5A7E5E]">
                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                      </span>
                    </div>
                  @endforeach
                </div>
              </div>
            </div>

            <div class="lg:col-span-5 flex flex-col gap-6 lg:gap-8">
              <div class="flex-1 bg-white rounded-3xl p-6 sm:p-7 border border-gray-100 shadow-[0_4px_25px_rgba(0,0,0,0.03)] hover:shadow-[0_10px_35px_rgba(0,0,0,0.06)] transition-all duration-300 flex flex-col justify-between">
                <div>
                  <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-semibold text-[#6B8E6F]">02 · Onboarding</span>
                    <div class="w-8 h-8 rounded-full bg-[#ECF5EE] flex items-center justify-center text-[#5A7E5E]">
                      <i data-lucide="clock" class="w-4 h-4"></i>
                    </div>
                  </div>
                  <h3 class="text-lg font-bold text-[#142316] leading-snug mb-2.5">100% done-for-you setup in under 24 hours.</h3>
                  <p class="text-sm text-[#6B7280] leading-relaxed">
                    Skip complicated scripts and spreadsheet formulas. We configure your workspace, categories, and Google Sheets template end-to-end.
                  </p>
                </div>

                <div class="mt-5 pt-4 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                  <span>Custom sheet mapping</span>
                  <span class="font-semibold text-[#5A7E5E]">Included free</span>
                </div>
              </div>

              <div class="flex-1 bg-white rounded-3xl p-6 sm:p-7 border border-gray-100 shadow-[0_4px_25px_rgba(0,0,0,0.03)] hover:shadow-[0_10px_35px_rgba(0,0,0,0.06)] transition-all duration-300 flex flex-col justify-between">
                <div>
                  <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-semibold text-[#6B8E6F]">03 · Visibility</span>
                    <div class="w-8 h-8 rounded-full bg-[#ECF5EE] flex items-center justify-center text-[#5A7E5E]">
                      <i data-lucide="trending-up" class="w-4 h-4"></i>
                    </div>
                  </div>
                  <h3 class="text-lg font-bold text-[#142316] leading-snug mb-2.5">Real-time cash flow &amp; category breakdown.</h3>
                  <p class="text-sm text-[#6B7280] leading-relaxed">
                    Spot rising software or operational costs early with live monthly comparisons instead of waiting for end-of-quarter spreadsheets.
                  </p>
                </div>

                <div class="mt-5 bg-[#F8FAF8] rounded-2xl p-3.5 border border-gray-100/80 space-y-2.5">
                  <div class="flex items-center justify-between text-xs">
                    <span class="text-gray-600 font-medium">Monthly budget used</span>
                    <span class="font-bold text-[#142316] tabular-nums">68%</span>
                  </div>
                  <div class="w-full bg-[#E5E7EB] h-2 rounded-full overflow-hidden">
                    <div class="bg-[#6B8E6F] h-full w-[68%] rounded-full"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-gray-100 shadow-[0_4px_25px_rgba(0,0,0,0.03)] hover:shadow-[0_10px_35px_rgba(0,0,0,0.06)] transition-all duration-300">
              <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-semibold text-[#6B8E6F]">04 · Chat Capture</span>
                <div class="w-8 h-8 rounded-full bg-[#ECF5EE] flex items-center justify-center text-[#5A7E5E]">
                  <i data-lucide="message-square-text" class="w-4 h-4"></i>
                </div>
              </div>
              <h3 class="text-lg font-bold text-[#142316] leading-snug mb-2">Submit expenses directly from chat in seconds.</h3>
              <p class="text-sm text-[#6B7280] leading-relaxed">
                Your team simply sends a photo of a paper receipt or forwards a PDF invoice—no extra accounting apps or logins required for employees.
              </p>
            </div>

            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-gray-100 shadow-[0_4px_25px_rgba(0,0,0,0.03)] hover:shadow-[0_10px_35px_rgba(0,0,0,0.06)] transition-all duration-300">
              <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-semibold text-[#6B8E6F]">05 · Compliance</span>
                <div class="w-8 h-8 rounded-full bg-[#ECF5EE] flex items-center justify-center text-[#5A7E5E]">
                  <i data-lucide="shield-check" class="w-4 h-4"></i>
                </div>
              </div>
              <h3 class="text-lg font-bold text-[#142316] leading-snug mb-2">Audit-ready records and verified digital trails.</h3>
              <p class="text-sm text-[#6B7280] leading-relaxed">
                Every synced row links back to its original timestamped receipt, keeping tax preparation, reimbursements, and investor reporting organized.
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- ===================== PRICING SECTION ===================== -->
      @php
        $plans = [
          [
            'id' => 'free-trial',
            'name' => 'Free Trial',
            'tagline' => 'Try Finva risk-free for 7 days before picking a paid plan.',
            'monthlyPrice' => 0,
            'annualPrice' => 0,
            'isTrial' => true,
            'popular' => false,
            'ctaLabel' => 'Start 7-Day Free Trial',
            'features' => [
              '7 days full workspace access',
              'Up to 30 receipts & voice entries',
              '1 connected Google Sheets workbook',
              'No credit card required to start',
            ],
          ],
          [
            'id' => 'starter',
            'name' => 'Starter',
            'tagline' => 'For solo founders & freelancers automating basic expenses.',
            'monthlyPrice' => 19,
            'annualPrice' => 15,
            'isTrial' => false,
            'popular' => false,
            'ctaLabel' => 'Start Starter Plan',
            'features' => [
              'Up to 150 receipts & invoices / month',
              '1 connected Google Sheets workbook',
              'AI vendor, date & tax extraction',
              'Standard email support',
            ],
          ],
          [
            'id' => 'growth',
            'name' => 'Growth',
            'tagline' => 'For growing businesses that want done-for-you automation.',
            'monthlyPrice' => 49,
            'annualPrice' => 39,
            'isTrial' => false,
            'popular' => true,
            'ctaLabel' => 'Start Growth Plan',
            'features' => [
              'Unlimited receipts & invoice capture',
              'Up to 5 Google Sheets & team members',
              '100% done-for-you workspace setup',
              'Chat & Telegram receipt submission bot',
              'Real-time monthly budget alerts',
            ],
          ],
          [
            'id' => 'scale',
            'name' => 'Scale',
            'tagline' => 'For multi-entity businesses & finance teams at volume.',
            'monthlyPrice' => 129,
            'annualPrice' => 99,
            'isTrial' => false,
            'popular' => false,
            'ctaLabel' => 'Start Scale Plan',
            'features' => [
              'Unlimited workspaces & team seats',
              'Multi-currency expense normalization',
              'Custom database & webhook integrations',
              'Dedicated onboarding & priority support',
            ],
          ],
        ];
      @endphp

      <section id="pricing" class="w-full bg-white py-16 sm:py-24 border-t border-gray-100/80">
        <div class="max-w-[1240px] mx-auto px-6 sm:px-8 lg:px-12">
          <div class="text-center max-w-[620px] mx-auto mb-10 sm:mb-12">
            <span class="text-xs sm:text-[13px] font-medium text-[#6B8E6F] block mb-2 sm:mb-3">Pricing</span>
            <h2 class="text-3xl sm:text-4xl lg:text-[46px] font-extrabold text-[#142316] tracking-tight leading-tight mb-4 sm:mb-5 text-balance">
              Simple, Transparent Pricing
            </h2>
            <p class="text-[#6B7280] text-sm sm:text-base font-normal leading-relaxed max-w-[520px] mx-auto">
              Start with a 7-day free trial, then choose the plan that fits your team. Switch or cancel anytime.
            </p>

            <div class="inline-flex items-center bg-[#F3F5F2] p-1.5 rounded-full mt-8">
              <button
                type="button"
                id="pricing-toggle-monthly"
                class="px-5 py-2 text-xs sm:text-sm font-semibold rounded-full transition-all duration-150 cursor-pointer whitespace-nowrap shrink-0 text-gray-500 hover:text-gray-900"
              >
                Monthly
              </button>
              <button
                type="button"
                id="pricing-toggle-annual"
                class="px-5 py-2 text-xs sm:text-sm font-semibold rounded-full transition-all duration-150 cursor-pointer whitespace-nowrap shrink-0 flex items-center gap-1.5 bg-white text-[#142316] shadow-xs"
              >
                <span>Annual</span>
                <span class="text-[11px] font-semibold text-[#5A7E5E]">· Save 20%</span>
              </button>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 items-stretch">
            @foreach($plans as $plan)
              <div class="rounded-3xl p-6 sm:p-7 flex flex-col justify-between transition-all duration-300 {{ $plan['popular'] ? 'bg-[#F8FAF8] border border-[#6B8E6F]/45 shadow-[0_12px_35px_rgba(20,35,22,0.06)]' : 'bg-white border border-gray-100 shadow-[0_4px_25px_rgba(0,0,0,0.03)] hover:shadow-[0_10px_35px_rgba(0,0,0,0.06)]' }}">
                <div>
                  <div class="flex items-center justify-between gap-2 mb-3">
                    <h3 class="text-lg font-bold text-[#142316] whitespace-nowrap">{{ $plan['name'] }}</h3>
                    @if($plan['popular'])
                      <span class="text-xs font-semibold text-[#5A7E5E] whitespace-nowrap">Most Popular</span>
                    @endif
                    @if($plan['isTrial'])
                      <span class="text-xs font-semibold text-[#5A7E5E] whitespace-nowrap">7 Days Free</span>
                    @endif
                  </div>

                  <p class="text-sm text-[#6B7280] leading-relaxed min-h-[44px] mb-6">{{ $plan['tagline'] }}</p>

                  <div class="flex items-baseline gap-1.5 pb-6 mb-6 border-b border-gray-200/70">
                    <span
                      class="plan-price text-4xl font-extrabold text-[#142316] tracking-tight tabular-nums"
                      data-monthly="{{ $plan['monthlyPrice'] }}"
                      data-annual="{{ $plan['annualPrice'] }}"
                    >
                      ${{ $plan['annualPrice'] }}
                    </span>
                    <span
                      class="plan-period text-xs text-gray-500"
                      data-is-trial="{{ $plan['isTrial'] ? '1' : '0' }}"
                    >
                      {{ $plan['isTrial'] ? '/ 7 days · no card' : '/ mo · billed yearly' }}
                    </span>
                  </div>

                  <ul class="space-y-3.5 mb-8">
                    @foreach($plan['features'] as $feature)
                      <li class="flex items-start gap-2.5 text-sm text-[#1F2937]">
                        <span class="w-5 h-5 rounded-full bg-[#EBF5ED] text-[#5A7E5E] flex items-center justify-center shrink-0 mt-0.5">
                          <i data-lucide="check" class="w-3 h-3 stroke-[2.5]"></i>
                        </span>
                        <span class="leading-snug">{{ $feature }}</span>
                      </li>
                    @endforeach
                  </ul>
                </div>

                <button
                  type="button"
                  class="pricing-cta-btn w-full py-3 px-5 rounded-full text-sm font-semibold transition-all duration-150 flex items-center justify-center gap-2 cursor-pointer whitespace-nowrap {{ $plan['popular'] ? 'bg-[#6B8E6F] hover:bg-[#5C7E60] text-white shadow-xs active:scale-[0.99]' : 'bg-white hover:bg-gray-50 text-[#142316] border border-gray-200/90 shadow-2xs active:scale-[0.99]' }}"
                  data-plan-id="{{ $plan['id'] }}"
                  data-plan-name="{{ $plan['name'] }}"
                  data-monthly="{{ $plan['monthlyPrice'] }}"
                  data-annual="{{ $plan['annualPrice'] }}"
                  data-is-trial="{{ $plan['isTrial'] ? '1' : '0' }}"
                >
                  <span>{{ $plan['ctaLabel'] }}</span>
                  <i data-lucide="arrow-right" class="w-4 h-4 shrink-0"></i>
                </button>
              </div>
            @endforeach
          </div>
        </div>

        <!-- Confirmation Modal for Already-Signed-In Users -->
        <div id="plan-modal" class="hidden fixed inset-0 z-50 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4">
          <div class="bg-white rounded-3xl p-6 sm:p-7 max-w-sm w-full shadow-2xl border border-gray-100">
            <div class="flex items-center justify-between mb-4">
              <div class="w-10 h-10 rounded-xl bg-[#EBF5ED] flex items-center justify-center text-[#5A7E5E]">
                <i data-lucide="check-circle-2" class="w-5 h-5"></i>
              </div>
              <button type="button" id="plan-modal-close" class="p-1 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 cursor-pointer" aria-label="Close">
                <i data-lucide="x" class="w-5 h-5"></i>
              </button>
            </div>
            <h3 id="plan-modal-title" class="text-lg font-bold text-[#142316] mb-1.5">Plan Selected</h3>
            <p id="plan-modal-desc" class="text-xs sm:text-sm text-gray-500 leading-relaxed mb-5"></p>
            <div class="flex flex-col gap-2">
              <a href="{{ route('workspace') }}" class="w-full py-2.5 rounded-full bg-[#6B8E6F] hover:bg-[#5C7E60] text-white text-sm font-semibold flex items-center justify-center gap-2">
                <span>Open Workspace &amp; Connect Bot</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
              </a>
              <button type="button" id="plan-modal-stay" class="w-full py-2 rounded-full text-gray-500 hover:text-[#142316] text-xs font-medium cursor-pointer">
                Stay on Landing Page
              </button>
            </div>
          </div>
        </div>
      </section>

      <!-- ===================== FOOTER ===================== -->
      <footer class="w-full bg-white border-t border-gray-100 py-10">
        <div class="max-w-[1240px] mx-auto px-6 sm:px-8 lg:px-12 flex flex-col sm:flex-row items-center justify-between gap-6">
          <a href="#home" class="flex items-center gap-2.5 focus:outline-hidden">
            @include('partials.logo', ['class' => 'w-7 h-7'])
            <span class="text-lg font-bold tracking-tight text-[#142316]">Finva</span>
          </a>

          <nav class="flex flex-wrap items-center justify-center gap-6 sm:gap-8 text-sm text-[#64748B]">
            <a href="#home" class="hover:text-[#142316] transition-colors">Home</a>
            <a href="#how-it-works" class="hover:text-[#142316] transition-colors">How it Works</a>
            <a href="#benefits" class="hover:text-[#142316] transition-colors">Benefits</a>
            <a href="#pricing" class="hover:text-[#142316] transition-colors">Pricing</a>
          </nav>

          <p class="text-xs text-gray-400">© {{ date('Y') }} Finva Inc. All rights reserved.</p>
        </div>
      </footer>
    </div>
  </main>
</div>
@endsection

@push('scripts')
<script>
  // Navbar Profile Dropdown & Mobile Menu
  (function () {
    const profileBtn = document.getElementById('navbar-profile-btn');
    const profileMenu = document.getElementById('navbar-profile-menu');
    const chevronIcon = document.getElementById('navbar-chevron-icon');
    const profileWrap = document.getElementById('navbar-profile-dropdown');

    if (profileBtn && profileMenu) {
      profileBtn.addEventListener('click', function () {
        const isHidden = profileMenu.classList.toggle('hidden');
        if (chevronIcon) chevronIcon.classList.toggle('rotate-180', !isHidden);
      });
      document.addEventListener('mousedown', function (e) {
        if (profileWrap && !profileWrap.contains(e.target)) {
          profileMenu.classList.add('hidden');
          if (chevronIcon) chevronIcon.classList.remove('rotate-180');
        }
      });
    }

    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu-dropdown');
    const iconOpen = document.getElementById('mobile-icon-open');
    const iconClose = document.getElementById('mobile-icon-close');

    if (mobileToggle && mobileMenu) {
      mobileToggle.addEventListener('click', function () {
        const closed = mobileMenu.classList.toggle('hidden');
        iconOpen.classList.toggle('hidden', !closed);
        iconClose.classList.toggle('hidden', closed);
      });
      document.querySelectorAll('.mobile-nav-link').forEach(function (link) {
        link.addEventListener('click', function () {
          mobileMenu.classList.add('hidden');
          iconOpen.classList.remove('hidden');
          iconClose.classList.add('hidden');
        });
      });
    }

    // Pricing Billing Toggle + Plan Selection
    let billing = 'annual';
    const isAuthenticated = @json((bool) $user);
    const btnMonthly = document.getElementById('pricing-toggle-monthly');
    const btnAnnual = document.getElementById('pricing-toggle-annual');
    const modal = document.getElementById('plan-modal');
    const modalTitle = document.getElementById('plan-modal-title');
    const modalDesc = document.getElementById('plan-modal-desc');

    function updatePrices() {
      document.querySelectorAll('.plan-price').forEach(function (el) {
        el.textContent = '$' + (billing === 'annual' ? el.dataset.annual : el.dataset.monthly);
      });
      document.querySelectorAll('.plan-period').forEach(function (el) {
        if (el.dataset.isTrial === '1') {
          el.textContent = '/ 7 days · no card';
        } else {
          el.textContent = '/ mo ' + (billing === 'annual' ? '· billed yearly' : '');
        }
      });

      if (billing === 'monthly') {
        btnMonthly.className = 'px-5 py-2 text-xs sm:text-sm font-semibold rounded-full transition-all duration-150 cursor-pointer whitespace-nowrap shrink-0 bg-white text-[#142316] shadow-xs';
        btnAnnual.className = 'px-5 py-2 text-xs sm:text-sm font-semibold rounded-full transition-all duration-150 cursor-pointer whitespace-nowrap shrink-0 flex items-center gap-1.5 text-gray-500 hover:text-gray-900';
      } else {
        btnMonthly.className = 'px-5 py-2 text-xs sm:text-sm font-semibold rounded-full transition-all duration-150 cursor-pointer whitespace-nowrap shrink-0 text-gray-500 hover:text-gray-900';
        btnAnnual.className = 'px-5 py-2 text-xs sm:text-sm font-semibold rounded-full transition-all duration-150 cursor-pointer whitespace-nowrap shrink-0 flex items-center gap-1.5 bg-white text-[#142316] shadow-xs';
      }
    }

    if (btnMonthly && btnAnnual) {
      btnMonthly.addEventListener('click', function () { billing = 'monthly'; updatePrices(); });
      btnAnnual.addEventListener('click', function () { billing = 'annual'; updatePrices(); });
    }

    document.querySelectorAll('.pricing-cta-btn').forEach(function (btn) {
      btn.addEventListener('click', async function () {
        const planId = btn.dataset.planId;
        const planName = btn.dataset.planName;
        const isTrial = btn.dataset.isTrial === '1';
        const activePrice = billing === 'annual' ? btn.dataset.annual : btn.dataset.monthly;

        if (!isAuthenticated) {
          window.location.href = "{{ route('auth', ['mode' => 'signup']) }}&plan=" + encodeURIComponent(planId) + "&billing=" + encodeURIComponent(billing);
          return;
        }
        if (!isTrial) {
          window.location.href = "{{ route('checkout') }}?plan=" + encodeURIComponent(planId) + "&billing=" + encodeURIComponent(billing);
          return;
        }

        const csrf = document.querySelector('meta[name="csrf-token"]').content;
        try {
          await fetch("{{ route('workspace.plan') }}", {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': csrf,
              'Accept': 'application/json',
            },
            body: JSON.stringify({ planId: planId, billing: billing }),
          });
        } catch (err) {}

        modalTitle.textContent = planName + (isTrial ? ' Activated' : ' Plan Selected');
        if (isTrial) {
          modalDesc.innerHTML = 'Your <span class="font-semibold text-[#142316]">7-day Free Trial</span> at <span class="font-semibold text-[#142316] tabular-nums">$0</span> is ready—no credit card required.';
        } else {
          modalDesc.innerHTML = 'You chose the <span class="font-semibold text-[#142316]">' + planName + '</span> plan at <span class="font-semibold text-[#142316] tabular-nums">$' + activePrice + '/mo</span> (' + billing + '). Your Finva workspace onboarding is ready.';
        }
        modal.classList.remove('hidden');
      });
    });

    ['plan-modal-close', 'plan-modal-stay'].forEach(function (id) {
      const el = document.getElementById(id);
      if (el) el.addEventListener('click', function () { modal.classList.add('hidden'); });
    });
  })();
</script>
@endpush