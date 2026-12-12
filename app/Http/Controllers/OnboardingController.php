<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OnboardingController extends Controller
{
    public function complete(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user->isCalon() || $user->isAnggota(), 403);

        $user->update(['onboarding_completed_at' => now()]);

        return redirect()->route($user->isCalon() ? 'candidate.dashboard' : 'member.dashboard');
    }
}
