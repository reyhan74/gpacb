<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\CandidateRegistration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required'],
        ]);

        $loginInput = trim($data['email']);
        // Batasi berdasarkan IP agar pergantian email/NIA tidak menghindari limit.
        $throttleKey = 'gpa-login-'.sha1($request->ip());
        $lockKey = $throttleKey.'-lock';

        if (RateLimiter::tooManyAttempts($lockKey, 1)) {
            $seconds = RateLimiter::availableIn($lockKey);

            return back()->withErrors([
                'email' => 'Terlalu banyak percobaan login. Coba lagi dalam '.gmdate('i\\m s\\d', $seconds).'.',
            ])->with('login_lock_seconds', $seconds)
                ->with('login_remaining_attempts', 0)
                ->onlyInput('email');
        }

        $candidate = CandidateRegistration::where('registration_code', strtoupper($loginInput))
            ->where('no_hp', $data['password'])
            ->first();
        $user = $candidate?->user ?: User::query()
            ->where('email', $loginInput)
            ->orWhere('email', $loginInput.'@gpa.local')
            ->orWhere('email', strtolower($loginInput).'@calon.gpa.local')
            ->orWhere('nia', $loginInput)
            ->orWhere('name', $loginInput)
            ->first();

        if ($user === null || ! $user->is_active || ! Hash::check($data['password'], $user->password)) {
            $failedAttempts = RateLimiter::hit($throttleKey, 3600);
            $lockSeconds = match (true) {
                $failedAttempts >= 20 => 3600,
                $failedAttempts >= 15 => 900,
                $failedAttempts >= 10 => 300,
                $failedAttempts >= 5 => 60,
                default => 0,
            };

            if ($lockSeconds > 0) {
                RateLimiter::hit($lockKey, $lockSeconds);

                return back()->withErrors(['email' => 'Terlalu banyak percobaan login. Coba lagi dalam '.gmdate('i\\m s\\d', $lockSeconds).'.'])
                    ->with('login_lock_seconds', $lockSeconds)
                    ->with('login_remaining_attempts', 0)
                    ->onlyInput('email');
            }

            return back()->withErrors(['email' => 'Nomor NIA, email, atau kata sandi tidak sesuai.'])
                ->with('login_remaining_attempts', 5 - ($failedAttempts % 5))
                ->onlyInput('email');
        }

        RateLimiter::clear($throttleKey);
        RateLimiter::clear($lockKey);
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        if ($user->must_change_password) {
            return redirect()->route('member.password.change');
        }

        if ($user->isCalon()) {
            return redirect()->route('candidate.dashboard');
        }

        if ($user->isAnggota()) {
            return redirect()->route('member.dashboard');
        }

        // Pengurus, superadmin, admin, dan Sie Dokumentasi masuk ke panel pengelolaan.
        return redirect()->route('manage.dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
