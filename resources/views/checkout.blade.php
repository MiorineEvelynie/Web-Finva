@extends('layouts.app')

@section('title', 'Checkout - Finva')

@section('content')
@php
  $accessEndsAt = $workspace->accessEndsAt();
@endphp

<div class="min-h-screen bg-[#FAFBF9] text-[#142316] flex flex-col selection:bg-[#EBF5ED]">
  <!-- Header (sama dengan Workspace) -->
  <header class="w-full bg-white border-b border-gray-100 sticky top-0 z-30">
    <div class="max-w-[960px] mx-auto px-6 sm:px-8 h-20 flex items-center justify-between gap-4">
      <div class="flex items-center gap-3 min-w-0">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0">
          @include('partials.logo', ['class' => 'w-8 h-8 transition-transform group-hover:scale-105'])
          <span class="text-[20px] font-bold tracking-tight text-[#142617]">Finva</span>
        </a>
        <span class="text-gray-300 hidden sm:inline">/</span>
        <span class="text-sm font-medium text-gray-500 hidden sm:inline">Checkout</span>
      </div>

      <a
        href="{{ route('workspace') }}"
        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full border border-gray-200/90 bg-white hover:bg-gray-50 text-xs sm:text-sm font-medium text-[#142316] transition-colors whitespace-nowrap"
      >
        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
        <span>Workspace</span>
      </a>
    </div>
  </header>

  <main class="flex-1 max-w-[960px] w-full mx-auto px-6 sm:px-8 py-8 sm:py-12 space-y-6">
    <div>
      <h1 class="text-2xl sm:text-3xl font-extrabold text-[#142316] tracking-tight">Choose Your Plan</h1>
      <p class="text-sm text-[#6B7280] mt-1">
        Current plan:
        <span class="font-semibold text-[#142316]">{{ $workspace->plan_name }}</span>
        @if($accessEndsAt)
          · {{ $workspace->isActive() ? 'active until' : 'ended on' }}
          <span class="font-semibold text-[#142316]">{{ $accessEndsAt->format('d M Y') }}</span>
        @endif
      </p>
    </div>

    <!-- Demo notice -->
    <div class="rounded-2xl bg-amber-50 border border-amber-200 px-4 py-3 flex items-center gap-2.5 text-sm text-amber-800">
      <i data-lucide="info" class="w-4 h-4 shrink-0"></i>
      <span>Demo checkout: no real charge is made. The payment is marked as successful right away.</span>
    </div>

    @if($errors->any())
      <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 flex items-center gap-2.5 text-sm text-rose-700">
        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
        <span>{{ $errors->first() }}</span>
      </div>
    @endif

    <form id="checkout-form" method="POST" action="{{ route('checkout.pay') }}" class="grid grid-cols-1 md:grid-cols-5 gap-6 items-start">
      @csrf

      <!-- Left: plan, billing, method -->
      <div class="md:col-span-3 space-y-6">
        <!-- 1. Plan -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 border border-gray-100 shadow-[0_4px_25px_rgba(0,0,0,0.03)] space-y-4">
          <div class="flex items-center justify-between gap-2">
            <h2 class="text-base font-bold text-[#142316]">1. Plan</h2>

            <!-- Billing toggle -->
            <div class="inline-flex items-center bg-[#F3F5F2] p-1 rounded-full">
              @foreach(['monthly' => 'Monthly', 'annual' => 'Annual'] as $value => $label)
                <label class="cursor-pointer">
                  <input type="radio" name="billing" value="{{ $value }}" class="sr-only peer" @checked(old('billing', $billing) === $value)>
                  <span class="block px-4 py-1.5 text-xs font-semibold rounded-full text-gray-500 hover:text-gray-900 transition-all peer-checked:bg-white peer-checked:text-[#142316] peer-checked:shadow-xs whitespace-nowrap">
                    {{ $label }}
                    @if($value === 'annual')<span class="text-[11px] text-[#5A7E5E]">· -20%</span>@endif
                  </span>
                </label>
              @endforeach
            </div>
          </div>

          <div class="space-y-3">
            @foreach($plans as $id => $plan)
              <label class="block cursor-pointer">
                <input
                  type="radio"
                  name="plan_id"
                  value="{{ $id }}"
                  class="sr-only peer plan-radio"
                  data-name="{{ $plan['name'] }}"
                  data-monthly="{{ $plan['monthly'] }}"
                  data-annual="{{ $plan['annual'] }}"
                  @checked(old('plan_id', $selectedPlan) === $id)
                >
                <div class="rounded-2xl border border-gray-200 bg-[#FAFBF9] p-4 transition-all hover:border-[#6B8E6F]/50 peer-checked:border-[#6B8E6F] peer-checked:bg-[#F8FAF8] peer-checked:ring-2 peer-checked:ring-[#6B8E6F]/20">
                  <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                      <span class="text-sm font-bold text-[#142316]">{{ $plan['name'] }}</span>
                      @if(!empty($plan['popular']))
                        <span class="text-[11px] font-semibold text-[#5A7E5E] bg-[#EBF5ED] px-2 py-0.5 rounded-full">Most Popular</span>
                      @endif
                    </div>
                    <div class="text-right">
                      <span class="plan-card-price text-lg font-extrabold text-[#142316] tabular-nums" data-monthly="{{ $plan['monthly'] }}" data-annual="{{ $plan['annual'] }}">
                        ${{ $plan[$billing] }}
                      </span>
                      <span class="text-xs text-gray-500">/ mo</span>
                    </div>
                  </div>
                  <ul class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-1">
                    @foreach($plan['features'] as $feature)
                      <li class="flex items-start gap-1.5 text-xs text-[#6B7280]">
                        <i data-lucide="check" class="w-3.5 h-3.5 text-[#5A7E5E] shrink-0 mt-0.5"></i>
                        <span>{{ $feature }}</span>
                      </li>
                    @endforeach
                  </ul>
                </div>
              </label>
            @endforeach
          </div>
        </div>

        <!-- 2. Payment method -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 border border-gray-100 shadow-[0_4px_25px_rgba(0,0,0,0.03)] space-y-4">
          <h2 class="text-base font-bold text-[#142316]">2. Payment Method</h2>

          @php
            $methodIcons = ['card' => 'credit-card', 'bank_transfer' => 'landmark', 'ewallet' => 'wallet'];
          @endphp

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            @foreach($methods as $value => $label)
              <label class="block cursor-pointer">
                <input type="radio" name="method" value="{{ $value }}" class="sr-only peer method-radio" data-label="{{ $label }}" @checked(old('method') === $value)>
                <div class="h-full rounded-2xl border border-gray-200 bg-[#FAFBF9] p-4 flex flex-col items-start gap-2 transition-all hover:border-[#6B8E6F]/50 peer-checked:border-[#6B8E6F] peer-checked:bg-[#F8FAF8] peer-checked:ring-2 peer-checked:ring-[#6B8E6F]/20">
                  <div class="w-9 h-9 rounded-xl bg-[#ECF5EE] text-[#5A7E5E] flex items-center justify-center">
                    <i data-lucide="{{ $methodIcons[$value] ?? 'wallet' }}" class="w-4.5 h-4.5"></i>
                  </div>
                  <span class="text-xs font-semibold text-[#142316] leading-snug">{{ $label }}</span>
                </div>
              </label>
            @endforeach
          </div>
        </div>
      </div>

      <!-- Right: order summary -->
      <div class="md:col-span-2 md:sticky md:top-28">
        <div class="bg-[#F8FAF8] rounded-3xl p-6 border border-[#6B8E6F]/25 shadow-[0_4px_25px_rgba(0,0,0,0.02)] space-y-5">
          <div class="flex items-center gap-2 text-sm font-bold text-[#142316]">
            <i data-lucide="receipt" class="w-4 h-4 text-[#5A7E5E]"></i>
            <span>Order Summary</span>
          </div>

          <dl class="space-y-3 text-sm">
            <div class="flex justify-between gap-3">
              <dt class="text-[#6B7280]">Plan</dt>
              <dd id="sum-plan" class="font-semibold text-[#142316]">-</dd>
            </div>
            <div class="flex justify-between gap-3">
              <dt class="text-[#6B7280]">Billing</dt>
              <dd id="sum-billing" class="font-semibold text-[#142316] text-right">-</dd>
            </div>
            <div class="flex justify-between gap-3">
              <dt class="text-[#6B7280]">Method</dt>
              <dd id="sum-method" class="font-semibold text-[#142316] text-right">Not selected</dd>
            </div>
          </dl>

          <div class="pt-4 border-t border-gray-200/70 flex items-baseline justify-between gap-3">
            <span class="text-sm font-semibold text-[#142316]">Total</span>
            <span id="sum-total" class="text-3xl font-extrabold text-[#142316] tracking-tight tabular-nums">$0</span>
          </div>

          <button
            id="pay-btn"
            type="submit"
            class="w-full py-3 px-5 rounded-full bg-[#6B8E6F] hover:bg-[#5C7E60] text-white text-sm font-semibold shadow-xs transition-colors cursor-pointer flex items-center justify-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed"
          >
            <i data-lucide="lock" class="w-4 h-4"></i>
            <span id="pay-btn-text">Pay Now</span>
          </button>

          <p class="text-[11px] text-gray-500 leading-relaxed">
            Your plan becomes active immediately and the Telegram bot unlocks for your linked account.
          </p>
        </div>
      </div>
    </form>
  </main>
</div>
@endsection

@push('scripts')
<script>
  (function () {
    const form = document.getElementById('checkout-form');
    const sumPlan = document.getElementById('sum-plan');
    const sumBilling = document.getElementById('sum-billing');
    const sumMethod = document.getElementById('sum-method');
    const sumTotal = document.getElementById('sum-total');
    const payBtn = document.getElementById('pay-btn');
    const payBtnText = document.getElementById('pay-btn-text');

    function checked(name) {
      return form.querySelector('input[name="' + name + '"]:checked');
    }

    function refresh() {
      const billing = checked('billing') ? checked('billing').value : 'annual';
      const plan = checked('plan_id');
      const method = checked('method');

      document.querySelectorAll('.plan-card-price').forEach(function (el) {
        el.textContent = '$' + el.dataset[billing];
      });

      if (plan) {
        const perMonth = Number(plan.dataset[billing]);
        const months = billing === 'annual' ? 12 : 1;
        sumPlan.textContent = plan.dataset.name;
        sumBilling.textContent = billing === 'annual'
          ? 'Annual · $' + perMonth + '/mo × 12'
          : 'Monthly · 1 month';
        sumTotal.textContent = '$' + (perMonth * months).toLocaleString('en-US');
      }
      sumMethod.textContent = method ? method.dataset.label : 'Not selected';
    }

    form.addEventListener('change', refresh);
    form.addEventListener('submit', function (e) {
      if (!checked('method')) {
        e.preventDefault();
        sumMethod.textContent = 'Please choose a method';
        sumMethod.classList.add('text-rose-600');
        return;
      }
      payBtn.disabled = true;               // cegah klik dua kali = bayar dua kali
      payBtnText.textContent = 'Processing...';
    });

    refresh();
  })();
</script>
@endpush