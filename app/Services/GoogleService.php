<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GoogleService
{
    /**
     * Refresh Google OAuth access token using refresh token
     *
     * @param string $refreshToken
     * @return array
     * @throws \Exception
     */
    public static function refreshToken(string $refreshToken): array
    {
        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'refresh_token' => $refreshToken,
            'grant_type' => 'refresh_token',
        ]);

        if (!$response->successful()) {
            throw new \Exception('Failed to refresh Google token: ' . $response->body());
        }

        return $response->json();
    }
}

