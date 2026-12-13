@extends('layouts.app')

@section('title', 'Payment Successful - Finva')

@section('content')
<div class="min-h-screen bg-[#FAFBF9] text-[#142316] flex flex-col selection:bg-[#EBF5ED]">
  <header class="w-full bg-white border-b border-gray-100 print:hidden">
    <div class="max-w-[960px] mx-auto px-6 sm:px-8 h-20 flex items-center justify-between gap-4">
      <div class="flex items-center gap-3 min-w-0">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0">
          @include('partials.logo', ['class' => 'w-8 h-8 transition-transform group-hover:scale-105'])
          <span class="text-[20px] font-bold tracking-tight text-[#142617]">Finva</span>
        </a>
        <span class="text-gray-300 hidden sm:inline">/</span>
        <span class="text-sm font-medium text-gray-500 hidden sm:inline">Receipt</span>
      </div>
    </div>
  </header>

  <main class="flex-1 max-w-[560px] w-full mx-auto px-6 sm:px-8 py-10 sm:py-14">
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-[0_4px_25px_rgba(0,0,0,0.03)] space-y-6">
      <div class="flex flex-col items-center text-center gap-3">
        <div class="w-14 h-14 rounded-full bg-[#EBF5ED] text-[#5A7E5E] flex items-center justify-center">
          <i data-lucide="check-circle-2" class="w-7 h-7"></i>
        </div>
        <div>
          <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight">Payment Successful</h1>
          <p class="text-sm text-[#6B7280] mt-1">
            Your <span class="font-semibold text-[#142316]">{{ $payment->planName() }}</span> plan is now active.
          </p>
        </div>
        <span class="text-3xl font-extrabold tracking-tight tabular-nums">${{ number_format($payment->amount) }}</span>
      </div>

      @php
        $rows = [
          'Reference' => $payment->reference,
          'Plan' => $payment->planName(),
          'Billing' => ucfirst($payment->billing),
          'Method' => $payment->methodName(),
          'Paid on' => $payment->created_at->format('d M Y, H:i'),
          'Active period' => $payment->period_starts_at->format('d M Y').' – '.$payment->period_ends_at->format('d M Y'),
        ];
      @endphp
      <dl class="rounded-2xl bg-[#FAFBF9] border border-gray-100 divide-y divide-gray-100 text-sm">
        @foreach($rows as $label => $value)
          <div class="flex justify-between gap-4 px-4 py-3">
            <dt class="text-[#6B7280] shrink-0">{{ $label }}</dt>
            <dd class="font-semibold text-[#142316] text-right {{ $label === 'Reference' ? 'font-mono text-xs sm:text-sm' : '' }}">{{ $value }}</dd>
          </div>
        @endforeach
      </dl>

      <p class="text-[11px] text-gray-400 text-center">Demo transaction · no real charge was made.</p>

      <div class="flex flex-col sm:flex-row gap-2.5 print:hidden">
        <a
          href="{{ route('workspace') }}"
          class="flex-1 inline-flex items-center justify-center gap-2 py-3 px-5 rounded-full bg-[#6B8E6F] hover:bg-[#5C7E60] text-white text-sm font-semibold transition-colors"
        >
          <span>Open Workspace</span>
          <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
        <button
          type="button"
          onclick="window.print()"
          class="inline-flex items-center justify-center gap-1.5 py-3 px-5 rounded-full border border-gray-200 bg-white hover:bg-gray-50 text-sm font-semibold text-[#142316] cursor-pointer"
        >
          <i data-lucide="printer" class="w-4 h-4"></i>
          <span>Print</span>
        </button>
      </div>
    </div>
  </main>
</div>
@endsection