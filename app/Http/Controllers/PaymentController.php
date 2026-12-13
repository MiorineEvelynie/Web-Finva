<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Checkout simulasi: belum ada payment gateway, jadi pembayaran langsung dianggap berhasil.
 * Saat nanti memakai gateway (mis. Midtrans), cukup ganti bagian di store() yang
 * menandai pembayaran "paid" dengan callback/webhook dari gateway.
 */
class PaymentController extends Controller
{
    /** Paket yang bisa dibeli (selain free trial). */
    private function paidPlans(): array
    {
        return array_filter(config('plans'), fn ($plan, $id) => $id !== 'free-trial', ARRAY_FILTER_USE_BOTH);
    }

    private function workspace(): Workspace
    {
        return Workspace::firstOrCreate(
            ['user_id' => Auth::id()],
            [
                'plan_id' => 'free-trial',
                'plan_name' => 'Free Trial',
                'billing' => 'trial',
                'trial_ends_at' => now()->addDays(7),
                'bot_username' => ltrim((string) config('services.telegram.bot_username', 'FinvaBot'), '@') ?: 'FinvaBot',
            ]
        );
    }

    public function show(Request $request)
    {
        $plans = $this->paidPlans();
        $workspace = $this->workspace();

        $planId = (string) $request->query('plan', $workspace->isTrial() ? 'growth' : $workspace->plan_id);
        if (!isset($plans[$planId])) {
            $planId = 'growth';
        }
        $billing = $request->query('billing') === 'monthly' ? 'monthly' : 'annual';

        return view('checkout', [
            'plans' => $plans,
            'selectedPlan' => $planId,
            'billing' => $billing,
            'methods' => Payment::METHODS,
            'workspace' => $workspace,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'plan_id' => ['required', Rule::in(array_keys($this->paidPlans()))],
            'billing' => ['required', Rule::in(['monthly', 'annual'])],
            'method' => ['required', Rule::in(array_keys(Payment::METHODS))],
        ], [
            'method.required' => 'Pilih metode pembayaran terlebih dahulu.',
        ]);

        $plan = config("plans.{$validated['plan_id']}");
        $months = $validated['billing'] === 'annual' ? 12 : 1;
        $amount = $plan[$validated['billing']] * $months;

        $payment = DB::transaction(function () use ($validated, $plan, $months, $amount) {
            $workspace = $this->workspace();

            // Perpanjang paket yang sama dari tanggal berakhirnya; selain itu mulai hari ini.
            $start = ($workspace->plan_id === $validated['plan_id'] && $workspace->isActive())
                ? $workspace->plan_ends_at->copy()
                : now();
            $end = $start->copy()->addMonthsNoOverflow($months);

            $payment = Payment::create([
                'user_id' => Auth::id(),
                'reference' => 'FNV-'.now()->format('ymd').'-'.strtoupper(Str::random(6)),
                'plan_id' => $validated['plan_id'],
                'billing' => $validated['billing'],
                'amount' => $amount,
                'method' => $validated['method'],
                'status' => 'paid',
                'period_starts_at' => $start,
                'period_ends_at' => $end,
            ]);

            $workspace->update([
                'plan_id' => $validated['plan_id'],
                'plan_name' => $plan['name'],
                'billing' => $validated['billing'],
                'plan_ends_at' => $end,
            ]);

            return $payment;
        });

        return redirect()->route('checkout.receipt', $payment->reference);
    }

    public function receipt(string $reference)
    {
        $payment = Payment::where('reference', $reference)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('receipt', ['payment' => $payment]);
    }
}