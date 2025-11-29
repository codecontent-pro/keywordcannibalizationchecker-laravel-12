<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')
            ->stateless() // required for SPA / any custom scopes
            ->scopes([
                // 'profile',
                // 'email',
                'https://www.googleapis.com/auth/webmasters.readonly'
            ])
            ->with([
                'access_type' => 'offline',
                'prompt' => 'consent select_account'
            ])
            ->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')
                ->stateless() // MUST BE HERE
                ->user();

            // Debug token availability
            Log::info('Google User', (array) $googleUser);

            $user = User::updateOrCreate(
                ['email' => $googleUser->getEmail()],
                [
                    'name' => $googleUser->getName(),
                    'google_id' => $googleUser->getId(),
                    'google_token' => $googleUser->token,
                    'google_refresh_token' => $googleUser->refreshToken, // only returned if prompt=consent
                    'profile_img' => $googleUser->avatar,
                ]
            );

            Auth::login($user);
            return redirect()->intended('/dashboard');

        } catch(Exception $e){
            Log::error('Google Auth failed: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Authentication failed.');
        }
    }
}
