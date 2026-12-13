<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Workspace;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class BotApiController extends Controller
{
    /**
     * Endpoint bot wajib memakai secret. Kalau secret belum diisi di .env, API ditutup
     * (bukan dibuka untuk umum), supaya data workspace tidak bisa diintip siapa pun.
     */
    private function rejectIfUnauthorized(Request $request): ?JsonResponse
    {
        $configured = trim((string) config('services.telegram.webhook_secret', ''));
        if ($configured === '') {
            return response()->json(['error' => 'TELEGRAM_WEBHOOK_SECRET belum diisi di server.'], 503);
        }

        $given = trim((string) $request->header('x-webhook-secret', ''));
        if (!hash_equals($configured, $given)) {
            return response()->json(['error' => 'Invalid webhook secret.'], 401);
        }

        return null;
    }

    /** Data yang dipakai bot untuk whitelist dan untuk mengambil link spreadsheet. */
    private function workspacePayload(Workspace $workspace): array
    {
        // Free trial aktif sampai trial_ends_at. Paket berbayar dianggap aktif
        // (belum ada sistem pembayaran; nanti diganti status langganan).
        $active = $workspace->plan_id === 'free-trial'
            ? $workspace->trial_ends_at !== null && $workspace->trial_ends_at->isFuture()
            : true;

        return [
            'userId' => $workspace->user_id,
            'planId' => $workspace->plan_id,
            'planName' => $workspace->plan_name,
            'active' => $active,
            'trialEndsAt' => $workspace->trial_ends_at?->toIso8601String(),
            'telegramUserId' => $workspace->telegram_user_id,
            'googleSheetUrl' => $workspace->google_sheet_url,
            'googleSheetName' => $workspace->google_sheet_name,
            'googleSheetAutoSync' => $workspace->google_sheet_auto_sync,
        ];
    }

    public function login(Request $request)
    {
        if ($error = $this->rejectIfUnauthorized($request)) {
            return $error;
        }

        $email = strtolower(trim((string) ($request->input('email') ?? $request->input('username', ''))));
        $password = (string) $request->input('password', '');
        $telegramUserId = trim((string) $request->input('telegramUserId', ''));

        if ($email === '' || $password === '') {
            return response()->json(['error' => 'Email and password are required.'], 422);
        }

        $user = User::where('email', $email)->first();
        if (!$user || !$user->password || !Hash::check($password, $user->password)) {
            return response()->json(['error' => 'Invalid Finva account email or password.'], 401);
        }

        $workspace = Workspace::firstOrCreate(
            ['user_id' => $user->id],
            [
                'plan_id' => 'free-trial',
                'plan_name' => 'Free Trial',
                'billing' => 'trial',
                'trial_ends_at' => now()->addDays(7),
                'bot_username' => ltrim(trim((string) config('services.telegram.bot_username', 'FinvaBot')), '@') ?: 'FinvaBot',
            ]
        );

        if ($telegramUserId !== '' && preg_match('/^\d{4,20}$/', $telegramUserId)) {
            $owner = Workspace::where('telegram_user_id', $telegramUserId)->first();
            if (!$owner || $owner->user_id === $user->id) {
                if ($workspace->telegram_user_id !== $telegramUserId) {
                    $workspace->update([
                        'telegram_user_id' => $telegramUserId,
                        'telegram_connected' => true,
                        'telegram_connected_at' => now(),
                    ]);
                }
            }
        }

        return response()->json(['ok' => true, 'email' => $user->email] + $this->workspacePayload($workspace));
    }

    public function lookupByTelegramId(Request $request, string $telegramUserId)
    {
        if ($error = $this->rejectIfUnauthorized($request)) {
            return $error;
        }

        $workspace = Workspace::where('telegram_user_id', trim($telegramUserId))
            ->where('telegram_connected', true)
            ->first();

        if (!$workspace) {
            return response()->json(['error' => 'Telegram User ID is not linked to any Finva workspace.'], 404);
        }

        return response()->json($this->workspacePayload($workspace));
    }
}