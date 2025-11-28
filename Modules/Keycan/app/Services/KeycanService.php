<?php

namespace Modules\Keycan\Services;

use Modules\Keycan\Models\PostTag;

class KeycanService
{
    public static function fetchWebsites()
    {
        $user = auth()->user();

        // refresh if needed
        $token = $user->google_token;
        if (!$token) {
            return redirect('/dashboard')->with('error', 'Please connect your Google account first.');
        }

        $response = Http::withToken($token)
            ->get(env('GOOGLE_URL').'/sites');

        if ($response->status() === 401) {
            // token expired — refresh
            $newToken = GoogleService::refreshToken($user->google_refresh_token);
            $user->google_token = $newToken['access_token'];
            $user->save();

            $response = Http::withToken($user->google_token)
                ->get(env('GOOGLE_URL').'/sites');
        }

        return $sites = $response->json()['siteEntry'] ?? [];
    }

    public static function fetchWebsitesData($encodedSiteUrl)
    {
        $user = auth()->user();
        $token = $user->google_token;
        
        if (!$token) {
            return redirect('/dashboard')->with('error', 'Please connect Google first.');
        }

        // decode the site url (Google requires the exact siteUrl format)
        $siteUrl = urldecode($encodedSiteUrl);

        $body = [
            'startDate' => now()->subDays(30)->toDateString(),
            'endDate' => now()->toDateString(),
            'dimensions' => ['query', 'page'],
            'rowLimit' => 1000
        ];

        $response = Http::withToken($token)
            ->post(env('GOOGLE_URL')."/sites/{$siteUrl}/searchAnalytics/query", $body);

        if ($response->status() === 401) {
            // refresh and retry
            $newToken = GoogleService::refreshToken($user->google_refresh_token);
            $user->google_token = $newToken['access_token'];
            $user->save();

            $response = Http::withToken($user->google_token)
                ->post(env('GOOGLE_URL')."/sites/{$siteUrl}/searchAnalytics/query", $body);
        }

        return $rows = $response->json()['rows'] ?? [];
    }
}