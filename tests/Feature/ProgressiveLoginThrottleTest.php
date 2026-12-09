<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class ProgressiveLoginThrottleTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_is_progressively_limited_after_failed_attempts(): void
    {
        User::factory()->create([
            'email' => 'admin@gpa.local',
            'password' => Hash::make('correct-password'),
        ]);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post('/login', [
                'email' => 'admin@gpa.local',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $this->post('/login', [
            'email' => 'admin@gpa.local',
            'password' => 'correct-password',
        ])->assertSessionHasErrors('email');

        RateLimiter::clear('gpa-login-lock|'.$this->app['request']->ip().'|admin@gpa.local');
        RateLimiter::clear('gpa-login-fail|'.$this->app['request']->ip().'|admin@gpa.local');
    }
}
