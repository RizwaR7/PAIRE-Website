<?php

namespace App\Listeners;

use App\Helpers\JwtHelper;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Log;

class GenerateJwtOnLogin
{
    public function handle(Login $event): void
    {
        $user = $event->user;

        try {
            $token = JwtHelper::generate(
                (int) $user->id,
                (string) $user->name,
                (string) ($user->role ?? 'user')
            );

            session(['jwt_token' => $token]);
            Log::info('JWT generated for user', [
                'user_id' => $user->id,
                'token_length' => strlen($token),
            ]);
        } catch (\Exception $e) {
            Log::error('JWT generation failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}