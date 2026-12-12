<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OnboardingController extends Controller
{
    public function next(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isCalon() || $user->isAnggota(), 403);

        $step = (int) ($user->onboarding_step ?? 0);
        $routes = $user->isCalon()
            ? [
                'candidate.profile',
                'candidate.nia-form',
                'candidate.weekly-log',
                'candidate.agenda',
                'member.password.change',
                'candidate.dashboard',
            ]
            : ['member.kta.preview', 'member.profile', 'member.contents.index', 'member.password.change'];

        if ($step >= count($routes)) {
            $user->update(['onboarding_step' => null, 'onboarding_completed_at' => now()]);
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');
        }

        $user->update(['onboarding_step' => $step + 1]);

        return redirect()->route($routes[$step]);
    }
}
