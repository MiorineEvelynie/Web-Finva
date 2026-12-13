<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    private function getBotUsername(): string
    {
        $bot = trim((string) config('services.telegram.bot_username', 'FinvaBot'));
        return ltrim($bot, '@') ?: 'FinvaBot';
    }

    private function ensureWorkspace(User $user): Workspace
    {
        return Workspace::firstOrCreate(
            ['user_id' => $user->id],
            [
                'plan_id' => 'free-trial',
                'plan_name' => 'Free Trial',
                'billing' => 'trial',
                'trial_ends_at' => now()->addDays(7),
                'bot_username' => $this->getBotUsername(),
                'google_sheet_url' => '',
                'google_sheet_name' => 'Finva_Expenses_2026',
                'google_sheet_auto_sync' => true,
            ]
        );
    }

    public function showAuth(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('workspace');
        }

        $mode = $request->query('mode', 'signup');
        if (!in_array($mode, ['signin', 'signup'], true)) {
            $mode = 'signup';
        }

        if ($request->filled('plan')) {
            session([
                'pending_plan' => [
                    'plan_id' => $request->query('plan'),
                    'billing' => $request->query('billing', 'annual'),
                ],
            ]);
        }

        return view('auth', ['initialMode' => $mode]);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'confirmed',
            ],
        ], [
            'name.required' => 'Nama lengkap wajib diisi (2-120 karakter).',
            'email.unique' => 'Email ini sudah terdaftar. Silakan pindah ke tab Sign In untuk masuk.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.regex' => 'Password wajib memiliki minimal 1 huruf besar dan 1 angka.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'password' => $validated['password'],
            'provider' => 'password',
        ]);

        $this->ensureWorkspace($user);

        return redirect()
            ->route('auth', ['mode' => 'signin'])
            ->with('auth_success', "Akun atas nama \"{$user->name}\" berhasil dibuat! Silakan Sign In menggunakan email dan password Anda.")
            ->withInput(['email' => $user->email]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Mohon isi email dan password Anda.',
            'password.required' => 'Mohon isi email dan password Anda.',
        ]);

        $email = strtolower(trim($request->input('email')));
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()
                ->with('auth_error', 'Email belum terdaftar atau password salah.')
                ->withInput(['email' => $email]);
        }

        if (!$user->password) {
            return back()
                ->with('auth_error', 'Akun ini terdaftar menggunakan Google. Silakan klik "Continue with Google".')
                ->withInput(['email' => $email]);
        }

        if (!Hash::check($request->input('password'), $user->password)) {
            return back()
                ->with('auth_error', 'Email atau password salah.')
                ->withInput(['email' => $email]);
        }

        $remember = $request->boolean('remember');
        Auth::login($user, $remember);
        $request->session()->regenerate();

        $workspace = $this->ensureWorkspace($user);
        $this->applyPendingPlan($workspace);

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function redirectToGoogle()
    {
        if (!config('services.google.client_id') || !config('services.google.client_secret')) {
            return redirect()
                ->route('auth', ['mode' => 'signin'])
                ->with('auth_error', 'GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET belum diisi di file .env.');
        }

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()
                ->route('auth', ['mode' => 'signin'])
                ->with('auth_error', 'Login Google dibatalkan atau gagal: ' . $e->getMessage());
        }

        $email = strtolower(trim($googleUser->getEmail()));
        $name = trim($googleUser->getName() ?: explode('@', $email)[0]);

        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $email)
            ->first();

        if ($user) {
            $user->update([
                'name' => $name,
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'provider' => 'google',
            ]);
        } else {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => null,
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'provider' => 'google',
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        $workspace = $this->ensureWorkspace($user);
        $this->applyPendingPlan($workspace);

        return redirect()->route('home');
    }

    public function setBotPassword(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('auth', ['mode' => 'signin']);
        }

        $request->validate([
            'password' => ['required', 'string', 'min:8', 'regex:/[A-Z]/', 'regex:/[0-9]/'],
        ], [
            'password.min' => 'Password bot minimal 8 karakter.',
            'password.regex' => 'Password bot wajib memiliki minimal 1 huruf besar serta 1 angka.',
        ]);

        $user->update([
            'password' => $request->input('password'),
        ]);

        return back()->with('workspace_success', 'Password saved. Use your email and this password when signing into the Telegram bot.');
    }

    private function applyPendingPlan(Workspace $workspace): void
    {
        $pending = session()->pull('pending_plan');
        if (!$pending || empty($pending['plan_id'])) {
            return;
        }

        $planNames = [
            'free-trial' => 'Free Trial',
            'starter' => 'Starter',
            'growth' => 'Growth',
            'scale' => 'Scale',
        ];

        $planId = $pending['plan_id'];
        if (isset($planNames[$planId])) {
            $workspace->update([
                'plan_id' => $planId,
                'plan_name' => $planNames[$planId],
                'billing' => $planId === 'free-trial' ? 'trial' : ($pending['billing'] === 'monthly' ? 'monthly' : 'annual'),
            ]);
        }
    }
}