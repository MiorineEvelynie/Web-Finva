<?php

namespace App\Http\Controllers;

use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkspaceController extends Controller
{
    private function getBotUsername(): string
    {
        $bot = trim((string) config('services.telegram.bot_username', 'FinvaBot'));
        return ltrim($bot, '@') ?: 'FinvaBot';
    }

    private function getOrCreateWorkspace(): Workspace
    {
        $user = Auth::user();
        $botUsername = $this->getBotUsername();

        $workspace = Workspace::firstOrCreate(
            ['user_id' => $user->id],
            [
                'plan_id' => 'free-trial',
                'plan_name' => 'Free Trial',
                'billing' => 'trial',
                'trial_ends_at' => now()->addDays(7),
                'bot_username' => $botUsername,
                'google_sheet_url' => '',
                'google_sheet_name' => 'Finva_Expenses_2026',
                'google_sheet_auto_sync' => true,
            ]
        );

        if ($workspace->bot_username !== $botUsername) {
            $workspace->update(['bot_username' => $botUsername]);
        }

        return $workspace;
    }

    public function index()
    {
        $user = Auth::user();
        $workspace = $this->getOrCreateWorkspace();

        return view('workspace', [
            'user' => $user,
            'workspace' => $workspace,
            'botHandle' => $workspace->bot_username ?: $this->getBotUsername(),
        ]);
    }

    public function updatePlan(Request $request)
    {
        $planNames = [
            'free-trial' => 'Free Trial',
            'starter' => 'Starter',
            'growth' => 'Growth',
            'scale' => 'Scale',
        ];

        $planId = (string) $request->input('planId', '');
        $billing = (string) $request->input('billing', 'annual');

        if (!isset($planNames[$planId])) {
            return response()->json(['error' => 'Paket tidak valid.'], 422);
        }

        $workspace = $this->getOrCreateWorkspace();
        $workspace->update([
            'plan_id' => $planId,
            'plan_name' => $planNames[$planId],
            'billing' => $planId === 'free-trial' ? 'trial' : ($billing === 'monthly' ? 'monthly' : 'annual'),
        ]);

        return response()->json(['workspace' => $workspace]);
    }

    public function saveTelegramId(Request $request)
    {
        $rawId = trim((string) $request->input('telegramUserId', ''));

        if ($rawId === '') {
            return $this->disconnectTelegram();
        }

        if (!preg_match('/^\d{4,20}$/', $rawId)) {
            return back()
                ->with('workspace_error', 'Telegram User ID harus berupa angka (contoh: 123456789). Cek ID Anda lewat @userinfobot di Telegram.')
                ->withInput();
        }

        $user = Auth::user();
        $existingOwner = Workspace::where('telegram_user_id', $rawId)
            ->where('user_id', '!=', $user->id)
            ->first();

        if ($existingOwner) {
            return back()
                ->with('workspace_error', 'Telegram User ID ini sudah terhubung dengan akun Finva lain.')
                ->withInput();
        }

        $workspace = $this->getOrCreateWorkspace();
        $workspace->update([
            'telegram_user_id' => $rawId,
            'telegram_connected' => true,
            'telegram_connected_at' => now(),
        ]);

        return back()->with('workspace_success', "Telegram User ID {$rawId} saved.");
    }

    public function disconnectTelegram()
    {
        $workspace = $this->getOrCreateWorkspace();
        $workspace->update([
            'telegram_user_id' => null,
            'telegram_connected' => false,
            'telegram_connected_at' => null,
        ]);

        return back()->with('workspace_success', 'Telegram User ID cleared.');
    }

    public function saveSheet(Request $request)
    {
        $url = trim((string) $request->input('googleSheetUrl', ''));

        if ($url !== '' && !preg_match('/^https:\/\/docs\.google\.com\/spreadsheets\/d\/[a-zA-Z0-9_-]+/i', $url)) {
            return back()
                ->with('workspace_error', 'Format URL Google Sheets tidak valid (harus diawali https://docs.google.com/spreadsheets/d/...).')
                ->withInput();
        }

        $workspace = $this->getOrCreateWorkspace();
        $sheetLabel = 'Finva_Expenses_2026';
        if (preg_match('/\/spreadsheets\/d\/([a-zA-Z0-9_-]+)/i', $url, $matches)) {
            $sheetLabel = 'Finva_Sheet_' . substr($matches[1], 0, 6);
        }

        $workspace->update([
            'google_sheet_url' => $url,
            'google_sheet_name' => $sheetLabel,
        ]);

        return back()->with('workspace_success', 'Spreadsheet link saved.');
    }
}