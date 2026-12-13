<?php

namespace App\Http\Controllers;

use App\Models\Workspace;
use Illuminate\Support\Facades\Auth;

class LandingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $savedSheetUrl = null;

        if ($user) {
            $workspace = Workspace::where('user_id', $user->id)->first();
            $savedSheetUrl = $workspace?->google_sheet_url ?: null;
        }

        return view('landing', [
            'user' => $user,
            'savedSheetUrl' => $savedSheetUrl,
        ]);
    }
}