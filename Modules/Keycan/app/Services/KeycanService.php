<?php

namespace Modules\Keycan\Services;

use App\Services\GoogleService;
use Illuminate\Support\Facades\Http;
// use Modules\Keycan\Models\PostTag;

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

        // dd($response->json());
        return $rows = $response->json()['rows'] ?? [];
    }

    public static function fetchSearchAnalytics($encodedSiteUrl)
    {
        $user = auth()->user();
        $token = $user->google_token;
        $siteUrl = urldecode($encodedSiteUrl);

        $response = Http::withToken($token)->post(
            env('GOOGLE_URL')."/sites/{$siteUrl}/searchAnalytics/query",
            [
                'startDate' => now()->subDays(90)->toDateString(),
                'endDate' => now()->toDateString(),
                'dimensions' => ['query', 'page'],
                'rowLimit' => 25000
            ]
        );

        return $response->json()['rows'] ?? [];
    }

    public static function calculateTrend(array $rows)
    {
        // Format: ["2024-01-03" => ["query1" => [url1, url2], ...]]
        $daily = [];

        foreach ($rows as $row) {
            $date  = $row['keys'][0] ?? null;
            $query = $row['keys'][1] ?? null;
            $url   = $row['keys'][2] ?? null;

            if (!$date || !$query || !$url) {
                continue;
            }

            $daily[$date][$query][] = $url;
        }

        // Build trend array
        $trend = [];

        foreach ($daily as $date => $queries) {
            $cannibalizedCount = 0;

            foreach ($queries as $query => $urls) {
                if (count(array_unique($urls)) > 1) {
                    $cannibalizedCount++;
                }
            }

            $trend[] = [
                'date' => $date,
                'cannibalizedCount' => $cannibalizedCount
            ];
        }

        // Sort by date ASC
        usort($trend, fn ($a, $b) => strtotime($a['date']) - strtotime($b['date']));

        return $trend;
    }
}